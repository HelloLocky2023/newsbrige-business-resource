# Newsbrige AI Assist (server-side, optional)

## Design

`App\Services\AIService` provides optional editorial assistance to an
**authenticated admin** at `/admin/ai`: polish, quality check, SEO metadata,
summary and category suggestion. It is a suggestion tool only.

- The API key is read from the server `.env` (`AI_API_KEY`) and is never sent
  to the browser, logged, or committed to Git.
- `AI_ENABLED=false` by default. When disabled, every method returns `null`
  and the admin page reports "AI assist is not configured".
- All calls have `connectTimeout(8)` / `timeout(30)` and are wrapped in
  `try/catch`; a gateway failure returns `null`. No public page depends on AI,
  so an outage cannot affect site availability.
- Results are displayed as drafts/suggestions for a human editor. Nothing is
  auto-published and no AI output is written to the database by the AI
  controller.
- Admin AI actions are rate-limited (`throttle:20,1`) and recorded by the
  admin operation log middleware.

## Gateway format

The configured gateway is OpenAI-*compatible* in authentication (Bearer token)
but uses the DashScope text-generation wire format. `AI_DRIVER` selects the
format:

`AI_DRIVER=native` (default):

```
POST {AI_BASE_URL}/services/aigc/text-generation/generation
Authorization: Bearer <AI_API_KEY>

{
  "model": "qwen-plus",
  "input": { "messages": [
      {"role": "system", "content": "..."},
      {"role": "user",   "content": "..."}
  ]},
  "parameters": { "max_tokens": 1200, "temperature": 0.4 }
}
```

Response text is read from `output.text`.

`AI_DRIVER=openai` uses the standard `/chat/completions` endpoint with
`messages` / `max_tokens`, reading `choices.0.message.content`.

`AI_BASE_URL` should be the API root (for example `https://<host>/api/v1`);
`AIService` appends the correct path and avoids double-suffixing when the path
is already included. `GET {AI_BASE_URL}/models` was used to confirm gateway
availability, and the generation endpoint was verified with a test request
returning `output.text`.

## Configuration

```env
AI_DRIVER=native
AI_BASE_URL=https://<host>/api/v1
AI_API_KEY=<server-only>
AI_MODEL=qwen-plus
AI_ENABLED=true
```

`.env.example` ships with `AI_ENABLED=false` and placeholder values. Real
credentials live only in the production `.env` on the server.

## Content safety

The AI prompts explicitly instruct the model not to invent statistics,
studies, customer quotes, company results, prices or sources, and to avoid AI
clichés and keyword stuffing. Authored content in `content/` is checked by
`scripts/python/check_content.py` for clichés and unsupported-claim hints
before seeding. AI output is never published without review.
