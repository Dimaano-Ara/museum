import os
import time
import torch
from transformers import AutoTokenizer, AutoModelForSeq2SeqLM

MODEL_NAME = os.environ.get("MODEL_NAME", "t5-small")

def simplify_text(text, num_beams=4, max_length=128, min_length=12):
    tokenizer = AutoTokenizer.from_pretrained(MODEL_NAME)
    model = AutoModelForSeq2SeqLM.from_pretrained(MODEL_NAME)
    model.to("cpu")
    model.eval()

    input_text = "simplify: " + " ".join(text.split())
    inputs = tokenizer(input_text, return_tensors="pt", truncation=True, max_length=512)
    with torch.no_grad():
        start = time.time()
        outputs = model.generate(
            inputs["input_ids"],
            attention_mask=inputs.get("attention_mask"),
            num_beams=num_beams,
            max_length=max_length,
            min_length=min_length,
            early_stopping=True,
            no_repeat_ngram_size=3,
            length_penalty=1.0,
            do_sample=False,
        )
        duration = (time.time() - start) * 1000

    simplified = tokenizer.decode(outputs[0], skip_special_tokens=True)
    return simplified, int(duration)

if __name__ == "__main__":
    sample = (
        "This finely crafted ceramic vessel dates to the 18th century and was used "
        "in ritual contexts. It displays complex painted motifs and inscriptions "
        "that indicate its role in community ceremonies."
    )
    s, ms = simplify_text(sample, num_beams=4, max_length=80, min_length=18)
    print(f"Simplified ({ms} ms): {s}")
