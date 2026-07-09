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

---

## Diagrama 1 — Arquitectura del Sistema

### Capas del sistema

| Capa | Componentes | Descripción |
|------|-------------|-------------|
| **🌐 Frontend** | Páginas Blade, Chat Widget (Alpine.js) | Widget embebido se comunica vía HTTP JSON con el backend |
| **⚙️ Backend** | ChatBotController, ChatBotService | Recibe peticiones `POST /chatbot/ask`, orquesta la lógica |
| **🧠 Motor de Inteligencia** | Intent Classifier, Keyword Matcher, Context Manager, Response Selector, Embeddings, AI Fallback | Procesa el mensaje: clasifica intención, busca match en DB, embeddings semánticos, o IA externa |
| **🗄️ Base de Datos** | chatbot_responses, chatbot_messages, chatbot_conversations, chatbot_embeddings + tablas existentes | Almacena respuestas predefinidas, historial, vectores semánticos |

### Flujo entre capas

```
Frontend (Chat Widget)
    ↓ POST /chatbot/ask
Backend (Controller → Service)
    ↓
Motor de Inteligencia
    ├── Intent Classifier → detecta intención
    ├── Keyword Matcher → busca en chatbot_responses
    ├── Response Selector → elige mejor respuesta
    │   ├── Match en DB → respuesta inmediata
    │   ├── Match parcial → embeddings + búsqueda semántica
    │   └── Sin match → AI Fallback (OpenAI)
    └── Context Manager → mantiene estado de la conversación
    ↓
Base de Datos → guarda histórico + consulta datos existentes
    ↓
Backend → devuelve JSON al Frontend
```

---

## Diagrama 2 — Interacción Usuario-ChatBot

### Escenario 1: Respuesta desde Base de Datos (costo $0)

```
Usuario                 Chat Widget              ChatBotService          Keyword Matcher         DB
   │                         │                        │                       │                   │
   │ "¿Cómo cancelo una      │                        │                       │                   │
   │  reserva?"              │                        │                       │                   │
   │────────────────────────>│                        │                       │                   │
   │                         │ POST /chatbot/ask      │                       │                   │
   │                         │───────────────────────>│                       │                   │
   │                         │                        │ clasificar intención  │                   │
   │                         │                        │──────────────────────>│                   │
   │                         │                        │ intent = booking_cancel│                   │
   │                         │                        │<──────────────────────│                   │
   │                         │                        │ buscar respuesta      │                   │
   │                         │                        │───────────────────────────────────────────>│
   │                         │                        │ SELECT chatbot_responses                 │
   │                         │                        │<───────────────────────────────────────────│
   │                         │                        │ respuesta predefinida │                   │
   │                         │ <── JSON response ──── │                       │                   │
   │ <── muestra respuesta ── │                        │                       │                   │
```

**Cuándo ocurre:** Preguntas frecuentes y comunes (FAQ, políticas, contactos, saludos).
**Ventaja:** Respuesta inmediata, sin consumo de API externa.

### Escenario 2: Sin match → AI Fallback (costo $$$)

```
Usuario                 Chat Widget              ChatBotService          AI Fallback (OpenAI)
   │                         │                        │                       │
   │ "Hoteles con piscina    │                        │                       │
   │  y jacuzzi cerca de la  │                        │                       │
   │  playa"                 │                        │                       │
   │────────────────────────>│                        │                       │
   │                         │ POST /chatbot/ask      │                       │
   │                         │───────────────────────>│                       │
   │                         │                        │ intent = hotel_info   │
   │                         │                        │ sin match en DB       │
   │                         │                        │ intentar embeddings    │
   │                         │                        │ sin match semántico   │
   │                         │                        │──────────────────────>│
   │                         │                        │ generar respuesta     │
   │                         │                        │ (contexto + historial)│
   │                         │                        │<──────────────────────│
   │                         │                        │ respuesta generada    │
   │                         │ <── JSON response ──── │                       │
   │ <── muestra respuesta ── │                        │                       │
   │    + botón feedback      │                        │                       │
```

**Cuándo ocurre:** Consultas específicas, combinaciones de filtros, preguntas no cubiertas en FAQ.
**Ventaja:** Flexibilidad total para responder cualquier consulta.
**Desventaja:** Costo por llamada a API externa.

### Criterio de selección de ruta

```
                            ┌──────────────────┐
                            │  Mensaje usuario  │
                            └────────┬─────────┘
                                     ↓
                            ┌──────────────────┐
                            │ Intent Classifier │
                            └────────┬─────────┘
                                     ↓
                            ┌──────────────────┐
                            │ Keyword Matcher   │
                            └────────┬─────────┘
                                     ↓
                          ┌──────────┴──────────┐
                          ▼                     ▼
                 ┌──────────────┐     ┌──────────────────┐
                 │ Match en DB  │     │ Sin match en DB  │
                 │ confidence≥0.7│     │ confidence<0.7   │
                 └──────┬───────┘     └────────┬─────────┘
                        ▼                      ▼
                 ┌──────────────┐     ┌──────────────────┐
                 │ Respuesta DB │     │ Embeddings Search│
                 │ (Tier 1-2)   │     │ (Tier 3)         │
                 └──────────────┘     └────────┬─────────┘
                                               ▼
                                     ┌──────────────────┐
                                     │ ¿Similitud ≥0.6? │
                                     └──┬───────┬───────┘
                                        ▼       ▼
                                ┌────────┐ ┌────────────┐
                                │Respuesta│ │ AI Fallback│
                                │Semántica│ │ (Tier 4)   │
                                └────────┘ └────────────┘
```
