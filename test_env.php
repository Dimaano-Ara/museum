<?php
// Quick environment check (does not reveal secret values)
echo 'OPENAI_API_KEY: ' . (getenv('OPENAI_API_KEY') ? 'SET' : 'NOT SET') . "<br>\n";
echo 'APP_API_SECRET: ' . (getenv('APP_API_SECRET') ? 'SET' : 'NOT SET') . "<br>\n";

// Remove this file after verifying environment variables to avoid exposing debug endpoints.