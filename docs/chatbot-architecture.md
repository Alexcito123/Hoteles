# Arquitectura del Chatbot — TravelEasy

## Diagrama visual

Abrir `chatbot-diagram.html` en el navegador para ver el diagrama interactivo.

---

## Resumen de la arquitectura

Sistema **híbrido** que combina respuestas predefinidas en base de datos con inteligencia artificial:

### Flujo de procesamiento

```
Usuario → Chat Widget (Alpine.js)
              ↓ POST /chatbot/ask
         ChatBotController
              ↓
         ChatBotService
              ↓
    ┌─────────────────────┐
    │  Intent Classifier   │  ← Detecta intención (saludo, reserva, FAQ...)
    └─────────┬───────────┘
              ↓
    ┌─────────────────────┐
    │   Keyword Matcher   │  ← Busca en chatbot_responses por keywords
    └─────────┬───────────┘
              ↓
    ┌─────────────────────┐
    │  Response Selector  │
    └─────────┬───────────┘
              ├── ¿Match en DB? → Responde con respuesta predefinida
              ├── ¿Match parcial? → Embeddings + búsqueda semántica
              └── ¿Sin match? → AI Fallback (OpenAI / LLM local)
              ↓
         Guarda en chatbot_messages
              ↓
         Responde JSON al widget
```

### Estrategia de costos (Tiers)

| Tier | Método | Costo | % Consultas |
|------|--------|-------|-------------|
| 1 | Respuestas predefinidas (DB) | $0 | ~50% |
| 2 | Keyword Matching | $0 | ~25% |
| 3 | Embeddings + búsqueda semántica | Bajo | ~15% |
| 4 | AI Fallback (OpenAI) | $$$ | ~10% |

> **85-90% de consultas resueltas sin llamar a una API externa.**

### Tablas necesarias

| Tabla | Propósito |
|-------|-----------|
| `chatbot_conversations` | Sesiones de conversación por usuario |
| `chatbot_messages` | Historial de mensajes (user/bot) |
| `chatbot_responses` | Respuestas predefinidas por intent + keywords |
| `chatbot_feedback` | Feedback del usuario (útil/no útil) |
| `chatbot_embeddings` | Vectores semánticos para búsqueda por similitud |

### Intenciones principales

- `hotel_info`, `room_info` — Información de hoteles y habitaciones
- `booking_create`, `booking_status`, `booking_cancel` — Gestión de reservas
- `flight_info`, `car_rental` — Servicios adicionales
- `packages` — Paquetes turísticos
- `faq_payment`, `faq_policy` — Preguntas frecuentes
- `contact` — Contacto y soporte
- `greeting` — Saludos y presentación
