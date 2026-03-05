import os
import re
import time
import logging
import asyncio
import traceback
from typing import Optional

from fastapi import FastAPI, HTTPException
from pydantic import BaseModel
from fastapi.middleware.cors import CORSMiddleware

import torch
from transformers import AutoTokenizer, AutoModelForSeq2SeqLM

# Configuration
MODEL_NAME = os.environ.get("MODEL_NAME", "t5-small")
MAX_INPUT_TOKENS = int(os.environ.get("MAX_INPUT_TOKENS", "512"))
NUM_BEAMS = int(os.environ.get("NUM_BEAMS", "4"))
MAX_OUTPUT_LENGTH = int(os.environ.get("MAX_OUTPUT_LENGTH", "128"))
MIN_OUTPUT_LENGTH = int(os.environ.get("MIN_OUTPUT_LENGTH", "12"))
NO_REPEAT_NGRAM_SIZE = int(os.environ.get("NO_REPEAT_NGRAM_SIZE", "3"))
TORCH_NUM_THREADS = int(os.environ.get("TORCH_NUM_THREADS", "2"))

# Logging
logging.basicConfig(level=logging.INFO)
logger = logging.getLogger("nlp_simplify")

app = FastAPI(
    title="Text Simplification API",
    description="Local CPU-friendly text simplification using HuggingFace seq2seq models",
    version="1.0.0",
)

# Allow CORS from all origins for local/LAN usage. Adjust in production.
app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_credentials=True,
    allow_methods=["POST", "OPTIONS"],
    allow_headers=["*"],
)

# Request body
class SimplifyRequest(BaseModel):
    text: str
    model_name: Optional[str] = None  # optional override (not recommended concurrent)
    num_beams: Optional[int] = None

# Inference semaphore to limit concurrency (CPU-bound)
_infer_semaphore = asyncio.Semaphore(1)

# Synchronous model references (initialized on startup)
tokenizer = None
model = None

def clean_text(text: str) -> str:
    # Basic preprocessing: strip, collapse whitespace, remove HTML tags, remove stray newlines
    text = re.sub(r"<[^>]+>", " ", text)
    text = text.replace("\r", " ").replace("\n", " ")
    text = re.sub(r"\s+", " ", text)
    text = text.strip()
    return text


@app.on_event("startup")
def load_model():
    global tokenizer, model
    try:
        logger.info(f"Loading tokenizer and model: {MODEL_NAME}")
        # Limit torch threads for CPU predictability
        torch.set_num_threads(TORCH_NUM_THREADS)
        tokenizer = AutoTokenizer.from_pretrained(MODEL_NAME)
        model = AutoModelForSeq2SeqLM.from_pretrained(MODEL_NAME)
        model.to("cpu")
        model.eval()
        logger.info("Model loaded successfully")
    except Exception as e:
        logger.exception("Failed to load model at startup: %s", e)
        raise


def _generate_sync(
    input_ids,
    attention_mask,
    num_beams: int,
    max_length: int,
    min_length: int,
    no_repeat_ngram_size: int,
):
    # Synchronous generation helper (runs in threadpool)
    with torch.no_grad():
        outputs = model.generate(
            input_ids=input_ids,
            attention_mask=attention_mask,
            num_beams=num_beams,
            max_length=max_length,
            min_length=min_length,
            early_stopping=True,
            no_repeat_ngram_size=no_repeat_ngram_size,
            length_penalty=1.0,
            do_sample=False,
        )
    return outputs


@app.post("/simplify")
async def simplify(req: SimplifyRequest):
    """
    Simplify the provided `text` and return JSON with `simplified_text`.
    POST body: { "text": "...", "model_name": "optional", "num_beams": 4 }
    """
    if not req.text or not req.text.strip():
        raise HTTPException(status_code=400, detail="Field 'text' is required and cannot be empty.")

    text_in = clean_text(req.text)
    # Prefix instruction for T5-style models; for bart-based models the raw text may work well too.
    input_prefix = "simplify: "
    input_text = input_prefix + text_in

    # Tokenize with truncation
    try:
        tok = tokenizer(
            input_text,
            return_tensors="pt",
            truncation=True,
            max_length=MAX_INPUT_TOKENS,
        )
    except Exception:
        logger.exception("Tokenization failed")
        raise HTTPException(status_code=500, detail="Tokenization error")

    input_ids = tok["input_ids"]
    attention_mask = tok.get("attention_mask", None)

    # Respect request overrides but keep within safe limits
    num_beams = req.num_beams if (req.num_beams and req.num_beams > 0 and req.num_beams <= 8) else NUM_BEAMS

    # Run generation in background executor because it's CPU-heavy and blocking
    start = time.time()
    async with _infer_semaphore:
        loop = asyncio.get_running_loop()
        try:
            outputs = await loop.run_in_executor(
                None,
                _generate_sync,
                input_ids,
                attention_mask,
                num_beams,
                MAX_OUTPUT_LENGTH,
                MIN_OUTPUT_LENGTH,
                NO_REPEAT_NGRAM_SIZE,
            )
        except Exception as e:
            logger.error("Generation failed: %s", e)
            traceback.print_exc()
            raise HTTPException(status_code=500, detail="Model generation error")

    # Decode first sequence
    try:
        simplified = tokenizer.decode(outputs[0], skip_special_tokens=True, clean_up_tokenization_spaces=True)
    except Exception:
        logger.exception("Decoding failed")
        raise HTTPException(status_code=500, detail="Decoding error")

    duration_ms = int((time.time() - start) * 1000)
    return {
        "original_text": req.text,
        "simplified_text": simplified,
        "model": MODEL_NAME,
        "duration_ms": duration_ms,
    }
