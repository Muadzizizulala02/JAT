# Ollama Setup Guide for AI Resume Analyzer

## Step 1: Install Ollama

### Option A: Download Installer (Easiest)
1. Go to: https://ollama.ai/download
2. Download **Ollama for Windows**
3. Run the installer (`OllamaSetup.exe`)
4. Follow the installation wizard
5. Ollama will automatically start as a Windows service

### Option B: Using winget
Open PowerShell or Command Prompt as Administrator:
```bash
winget install Ollama.Ollama
```

## Step 2: Verify Installation

Open a new Command Prompt or PowerShell and check if Ollama is installed:
```bash
ollama --version
```

You should see something like: `ollama version is 0.x.x`

## Step 3: Start Ollama Server

Ollama should start automatically as a Windows service after installation. If it's not running:

1. Open **Services** (press `Win + R`, type `services.msc`)
2. Find **Ollama** service
3. Right-click and select **Start** (if it's stopped)

Or manually start it via command line:
```bash
ollama serve
```
*(Keep this window open if starting manually)*

## Step 4: Download an AI Model

You need to download at least one AI model. Here are recommended options:

### Option 1: Llama 2 (7B - ~4GB, Good balance)
```bash
ollama pull llama2
```

### Option 2: Llama 3 (8B - ~4.7GB, Better quality)
```bash
ollama pull llama3
```

### Option 3: Mistral (7B - ~4.1GB, Fast and efficient)
```bash
ollama pull mistral
```

### Option 4: Smaller model for testing (TinyLlama - ~700MB, Fast but less accurate)
```bash
ollama pull tinyllama
```

**Note:** The first download will take several minutes depending on your internet speed.

## Step 5: Configure Laravel

### Check/Update `.env` file

Open your `.env` file and ensure these lines are set (or add them):

```env
# Ollama Configuration
OLLAMA_API_URL=http://localhost:11434
OLLAMA_MODEL=llama2
```

**Important:** Change `OLLAMA_MODEL` to match the model you downloaded:
- If you pulled `llama2` → `OLLAMA_MODEL=llama2`
- If you pulled `llama3` → `OLLAMA_MODEL=llama3`
- If you pulled `mistral` → `OLLAMA_MODEL=mistral`

## Step 6: Test Ollama Connection

### Test 1: Test Ollama directly
Open Command Prompt and run:
```bash
ollama run llama2 "Hello, what is your name?"
```

If it responds, Ollama is working correctly!

### Test 2: Test via Laravel

You can test if Laravel can connect to Ollama by:

1. Start your Laravel server:
   ```bash
   php artisan serve
   ```

2. Upload a resume in your application

3. Click "Analyze Resume" - if Ollama is configured correctly, it should analyze the resume

4. Check Laravel logs for any connection errors:
   ```bash
   tail -f storage/logs/laravel.log
   ```

## Troubleshooting

### Issue: "AI service is currently unavailable"
**Solution:**
- Make sure Ollama service is running (check Services)
- Verify the model name in `.env` matches what you downloaded
- Check that Ollama is listening on port 11434:
  ```bash
  curl http://localhost:11434/api/tags
  ```

### Issue: Connection timeout
**Solution:**
- Ensure Ollama service is running
- Try restarting the Ollama service from Services
- Check Windows Firewall isn't blocking port 11434

### Issue: Model not found
**Solution:**
- List available models: `ollama list`
- Make sure the model name in `.env` exactly matches the model name
- Download the model again: `ollama pull [model-name]`

### Issue: Out of memory errors
**Solution:**
- Use a smaller model like `tinyllama` or `llama2:7b`
- Close other applications to free up RAM
- 8GB+ RAM is recommended for larger models

## Model Recommendations

| Model | Size | Speed | Quality | Best For |
|-------|------|-------|---------|----------|
| TinyLlama | ~700MB | Very Fast | Basic | Testing/Development |
| Llama 2 | ~4GB | Fast | Good | General Use (Recommended) |
| Llama 3 | ~4.7GB | Fast | Better | Best Quality |
| Mistral | ~4.1GB | Very Fast | Good | Speed Priority |

## What Happens When You Analyze a Resume?

1. Laravel extracts text from your uploaded PDF
2. Laravel sends the extracted text to Ollama
3. Ollama analyzes the resume using the AI model
4. Ollama returns structured feedback (strengths, improvements, skill gaps)
5. Laravel saves and displays the analysis

## Need Help?

- Ollama Documentation: https://ollama.ai/docs
- Ollama GitHub: https://github.com/ollama/ollama
- Check Laravel logs: `storage/logs/laravel.log`
