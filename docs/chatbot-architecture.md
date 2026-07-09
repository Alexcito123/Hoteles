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
    │ Clasificador de     │  ← Detecta intención (saludo, reserva, FAQ...)
    │ Intenciones         │
    └─────────┬───────────┘
              ↓
    ┌─────────────────────┐
    │ Coincidencia de     │  ← Busca en chatbot_responses por palabras clave
    │ Palabras Clave      │
    └─────────┬───────────┘
              ↓
    ┌─────────────────────┐
    │ Selector de         │
    │ Respuesta           │
    └─────────┬───────────┘
              ├── ¿Coincidencia en DB? → Responde con respuesta predefinida
              ├── ¿Coincidencia parcial? → Embeddings + búsqueda semántica
              └── ¿Sin coincidencia? → Respaldo IA (OpenAI / LLM local)
              ↓
         Guarda en chatbot_messages
              ↓
         Responde JSON al widget
```

### Estrategia de costos (Tiers)

| Tier | Método | Costo | % Consultas |
|------|--------|-------|-------------|
| 1 | Respuestas predefinidas (DB) | $0 | ~50% |
| 2 | Coincidencia de Palabras Clave | $0 | ~25% |
| 3 | Embeddings + búsqueda semántica | Bajo | ~15% |
| 4 | Respaldo IA (OpenAI) | $$$ | ~10% |

> **85-90% de consultas resueltas sin llamar a una API externa.**

### Tablas necesarias

| Tabla | Propósito |
|-------|-----------|
| `chatbot_conversations` | Sesiones de conversación por usuario |
| `chatbot_messages` | Historial de mensajes (user/bot) |
| `chatbot_responses` | Respuestas predefinidas por intención + palabras clave |
| `chatbot_feedback` | Retroalimentación del usuario (útil/no útil) |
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
| **🧠 Motor de Inteligencia** | Clasificador de Intenciones, Coincidencia de Palabras Clave, Gestor de Contexto, Selector de Respuesta, Embeddings, Respaldo IA | Procesa el mensaje: clasifica intención, busca coincidencia en DB, embeddings semánticos, o IA externa |
| **🗄️ Base de Datos** | chatbot_responses, chatbot_messages, chatbot_conversations, chatbot_embeddings + tablas existentes | Almacena respuestas predefinidas, historial, vectores semánticos |

### Flujo entre capas

```
Frontend (Chat Widget)
    ↓ POST /chatbot/ask
Backend (Controller → Service)
    ↓
Motor de Inteligencia
    ├── Clasificador de Intenciones → detecta intención
    ├── Coincidencia de Palabras Clave → busca en chatbot_responses
    ├── Selector de Respuesta → elige mejor respuesta
    │   ├── Coincidencia en DB → respuesta inmediata
    │   ├── Coincidencia parcial → embeddings + búsqueda semántica
    │   └── Sin coincidencia → Respaldo IA (OpenAI)
    └── Gestor de Contexto → mantiene estado de la conversación
    ↓
Base de Datos → guarda histórico + consulta datos existentes
    ↓
Backend → devuelve JSON al Frontend
```

---

## Diagrama 2 — Interacción Usuario-ChatBot

### Escenario 1: Respuesta desde Base de Datos (costo $0)

```
Usuario                 Chat Widget           ChatBotService       Coincidencia de        DB
                                                                   Palabras Clave
   │                         │                        │                       │                   │
   │ "¿Cómo cancelo una      │                        │                       │                   │
   │  reserva?"              │                        │                       │                   │
   │────────────────────────>│                        │                       │                   │
   │                         │ POST /chatbot/ask      │                       │                   │
   │                         │───────────────────────>│                       │                   │
   │                         │                        │ clasificar intención  │                   │
   │                         │                        │──────────────────────>│                   │
   │                         │                        │ intención = booking_cancel                 │
   │                         │                        │<──────────────────────│                   │
   │                         │                        │ buscar respuesta      │                   │
   │                         │                        │───────────────────────────────────────────>│
   │                         │                        │ SELECT chatbot_responses                 │
   │                         │                        │<───────────────────────────────────────────│
   │                         │                        │ respuesta predefinida │                   │
   │                         │ <── JSON con respuesta │                       │                   │
   │ <── muestra respuesta ── │                        │                       │                   │
```

**Cuándo ocurre:** Preguntas frecuentes y comunes (FAQ, políticas, contactos, saludos).
**Ventaja:** Respuesta inmediata, sin consumo de API externa.

### Escenario 2: Sin coincidencia → Respaldo IA (costo $$$)

```
Usuario                 Chat Widget           ChatBotService        Respaldo IA (OpenAI)
   │                         │                        │                       │
   │ "Hoteles con piscina    │                        │                       │
   │  y jacuzzi cerca de la  │                        │                       │
   │  playa"                 │                        │                       │
   │────────────────────────>│                        │                       │
   │                         │ POST /chatbot/ask      │                       │
   │                         │───────────────────────>│                       │
   │                         │                        │ intención = hotel_info│
   │                         │                        │ sin coincidencia en DB│
   │                         │                        │ intentar embeddings    │
   │                         │                        │ sin coincidencia      │
   │                         │                        │ semántica             │
   │                         │                        │──────────────────────>│
   │                         │                        │ generar respuesta     │
   │                         │                        │ (contexto + historial)│
   │                         │                        │<──────────────────────│
   │                         │                        │ respuesta generada    │
   │                         │ <── JSON con respuesta │                       │
   │ <── muestra respuesta ── │                        │                       │
   │    + botón de feedback   │                        │                       │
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
                             ┌──────────────────────┐
                             │ Clasificador de      │
                             │ Intenciones          │
                             └────────┬─────────────┘
                                      ↓
                             ┌──────────────────────────┐
                             │ Coincidencia de Palabras │
                             │ Clave                    │
                             └────────┬─────────────────┘
                                      ↓
                           ┌──────────┴──────────┐
                           ▼                     ▼
                  ┌──────────────────┐     ┌──────────────────┐
                  │ Coincidencia DB  │     │ Sin coincidencia │
                  │ confianza ≥ 0.7  │     │ confianza < 0.7  │
                  └──────┬───────────┘     └────────┬─────────┘
                         ▼                         ▼
                  ┌──────────────────┐     ┌──────────────────┐
                  │ Respuesta DB     │     │ Búsqueda de      │
                  │ (Tier 1-2)       │     │ Embeddings       │
                  └──────────────────┘     │ (Tier 3)         │
                                           └────────┬─────────┘
                                                    ▼
                                          ┌──────────────────┐
                                          │ ¿Similitud ≥ 0.6?│
                                          └──┬───────┬───────┘
                                             ▼       ▼
                                     ┌────────┐ ┌────────────┐
                                     │Respuesta│ │ Respaldo IA│
                                     │Semántica│ │ (Tier 4)   │
                                     └────────┘ └────────────┘
```
