# AI Content Generator

A Laravel 13 API for drafting e-commerce campaigns and qualifying project inquiries for AgentCognivo Technologies. It also exposes the company's service catalog and a plain-text knowledge file. The root page is Laravel's welcome screen. Use the JSON endpoints to access the application features.

## Local setup

Install PHP 8.3 or newer with PDO SQLite and Composer. Node.js and npm are needed if you want to build the Vite assets.

On a fresh checkout, run these commands from the project root. If you already have an `.env` file, keep your existing configuration and application key.

```sh
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
php artisan serve
```

The API is available at `http://127.0.0.1:8000`. Check that Laravel is running at `/up`. To build the welcome page's frontend assets, run `npm install` and `npm run build`.

## AI configuration

Campaign generation defaults to Ollama. Start Ollama and download the default model with `ollama pull llama3.2:3b`. Set these values in `.env` to override the defaults.

```dotenv
AI_PROVIDER=ollama
OLLAMA_URL=http://127.0.0.1:11434
OLLAMA_MODEL=llama3.2:3b
```

To use OpenAI for campaign generation, set the following values. Choose a Responses API model available to your account that supports structured outputs.

```dotenv
AI_PROVIDER=openai
OPENAI_API_KEY=your-api-key
OPENAI_MODEL=your-supported-model
```

If configuration is cached, run `php artisan config:clear` after changing provider settings.

Lead analysis uses Ollama at `http://127.0.0.1:11434` with `qwen2.5:3b`, as configured in the lead controller. Download it with `ollama pull qwen2.5:3b` before using that endpoint. Campaign provider settings apply only to campaign generation.

## API reference

Send JSON for POST requests with `Content-Type: application/json`. Both POST endpoints return HTTP 422 for invalid input and HTTP 502 if generation fails or the model response fails validation.

| Method and path | Result |
| --- | --- |
| `POST /api/ai/generate-content` | Email subject, email body, and social media post |
| `POST /api/ai/analyze-lead` | Lead score, category, inquiry summary, and follow-up draft |
| `GET /api/business/services` | Company name, service catalog, and consultation URL |
| `GET /api/knowledge` | Contents of `storage/app/knowledge/company.txt` and the source filename. Returns HTTP 404 when the file is missing. |

### Generate campaign content

Provide three required strings. The maximum lengths are 200 characters for `product`, 2,000 for `description`, and 200 for `audience`.

```sh
curl -sS http://127.0.0.1:8000/api/ai/generate-content \
  -H 'Content-Type: application/json' \
  -d '{"product":"Winter beanie","description":"Black wool beanie.","audience":"Online shoppers"}'
```

A successful response contains `success: true` and a `data` object with `subject`, `email_body`, and `social_post`.

### Analyze a lead

Provide `name`, `email`, `service`, and `requirements`. The optional fields are `company`, `budget`, and `timeline`.

```sh
curl -sS http://127.0.0.1:8000/api/ai/analyze-lead \
  -H 'Content-Type: application/json' \
  -d '{"name":"Jordan Lee","email":"jordan@example.com","service":"REST API Development","requirements":"Build a product catalog API.","timeline":"Six weeks"}'
```

The response includes a deterministic `lead_id`, a `lead_score` from 0 to 100, and a `lead_category` of Hot (80–100), Warm (50–79), or Cold (0–49). It also returns a `summary`, a `follow_up_email` draft, and a `fallback_used` flag. The endpoint returns the draft for human review with `approval_status: pending` and `email_status: not_sent`.

## Tests

```sh
composer test
```

The campaign feature test uses a mocked Ollama response, so the test suite runs without a live AI provider.
