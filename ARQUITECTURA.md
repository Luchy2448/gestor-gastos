# Arquitectura: Gestor de Gastos Compartidos Familiares

## Visión Arquitectónica

Este documento describe la arquitectura del sistema **Gestor de Gastos Compartidos**, basada en patrones de **arquitectura en capas** (Layered Architecture) con énfasis en separación de responsabilidades y escalabilidad.

---

## Estructura de Directorios

```
gestor-gastos/
│
├── 📁 app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Api/
│   │   │   │   ├── ExpenseController.php
│   │   │   │   ├── CategoryController.php
│   │   │   │   ├── UserController.php
│   │   │   │   └── SharedExpenseController.php
│   │   │   ├── AuthController.php
│   │   │   └── DashboardController.php
│   │   ├── Requests/
│   │   │   ├── StoreExpenseRequest.php
│   │   │   ├── UpdateExpenseRequest.php
│   │   │   ├── RegisterRequest.php
│   │   │   └── LoginRequest.php
│   │   ├── Resources/
│   │   │   ├── ExpenseResource.php
│   │   │   ├── ExpenseCollection.php
│   │   │   ├── CategoryResource.php
│   │   │   └── UserResource.php
│   │   └── Middleware/
│   │       ├── ApiTokenMiddleware.php
│   │       └── RateLimit.php
│   │
│   ├── Models/
│   │   ├── User.php
│   │   ├── Category.php
│   │   ├── Subcategory.php
│   │   ├── Expense.php
│   │   ├── SharedExpense.php
│   │   └── SyncLog.php
│   │
│   ├── Services/
│   │   ├── ExpenseService.php
│   │   ├── CategoryService.php
│   │   ├── SharedExpenseService.php
│   │   └── SyncService.php
│   │
│   ├── Events/
│   │   ├── ExpenseCreated.php
│   │   ├── ExpenseUpdated.php
│   │   └── SharedExpenseCreated.php
│   │
│   ├── Mail/
│   │   ├── ExpenseNotification.php
│   │   └── SharedExpenseNotification.php
│   │
│   ├── Notifications/
│   │   └── ExpenseNotification.php
│   │
│   └── Exceptions/
│       ├── InvalidExpenseException.php
│       └── SharedExpenseException.php
│
├── 📁 database/
│   ├── migrations/
│   │   ├── 2014_10_12_000000_create_users_table.php
│   │   ├── 2026_03_05_210550_create_categories_table.php
│   │   ├── 2026_03_05_210551_create_subcategories_table.php
│   │   ├── 2026_03_05_210552_create_expenses_table.php
│   │   ├── 2026_03_05_210553_create_shared_expenses_table.php
│   │   └── 2026_03_05_210554_create_sync_logs_table.php
│   ├── seeders/
│   │   ├── DatabaseSeeder.php
│   │   ├── CategorySeeder.php
│   │   └── UserSeeder.php
│   └── factories/
│       ├── CategoryFactory.php
│       ├── SubcategoryFactory.php
│       └── ExpenseFactory.php
│
├── 📁 routes/
│   ├── api.php           # API endpoints /api/v1/*
│   ├── web.php           # Web routes
│   ├── auth.php          # Authentication
│   └── console.php       # Console commands
│
├── 📁 resources/
│   ├── views/
│   │   ├── auth/
│   │   │   ├── login.blade.php
│   │   │   └── register.blade.php
│   │   ├── dashboard/
│   │   │   ├── index.blade.php
│   │   │   └── stats.blade.php
│   │   ├── expenses/
│   │   │   ├── index.blade.php
│   │   │   ├── create.blade.php
│   │   │   ├── edit.blade.php
│   │   │   └── show.blade.php
│   │   ├── components/
│   │   │   ├── form-input.blade.php
│   │   │   ├── button.blade.php
│   │   │   └── modal.blade.php
│   │   └── layouts/
│   │       ├── app.blade.php
│   │       └── guest.blade.php
│   └── js/
│       └── app.js
│
├── 📁 tests/
│   ├── Feature/
│   │   ├── ExpenseControllerTest.php
│   │   ├── CategoryControllerTest.php
│   │   └── SharedExpenseTest.php
│   └── Unit/
│       ├── ExpenseModelTest.php
│       └── ExpenseServiceTest.php
│
├── 📁 config/
│   ├── app.php
│   ├── database.php
│   ├── queue.php
│   └── mail.php
│
├── .env                  # Variables de entorno
├── composer.json         # Dependencias PHP
├── package.json          # Dependencias JS
├── artisan              # CLI de Laravel
└── README.md            # Documentación inicial
```

---

## Flujo de Datos

### Arquitectura por Capas

```
┌─────────────────────────────────────────────────────────┐
│                   CLIENT LAYER                          │
│    (Frontend: Blade Views, Alpine.js, React)           │
└─────────────────────┬───────────────────────────────────┘
                      │
┌─────────────────────▼───────────────────────────────────┐
│              PRESENTATION LAYER                         │
│  Controllers, Form Requests, Resources, Middleware     │
├─────────────────────────────────────────────────────────┤
│  ExpenseController → Valida → Llama → ExpenseService   │
└─────────────────────┬───────────────────────────────────┘
                      │
┌─────────────────────▼───────────────────────────────────┐
│              BUSINESS LOGIC LAYER                       │
│  Services, Events, Notifications, Validations         │
├─────────────────────────────────────────────────────────┤
│  ExpenseService → Crea/Actualiza → Dispara Events     │
└─────────────────────┬───────────────────────────────────┘
                      │
┌─────────────────────▼───────────────────────────────────┐
│              DATA LAYER                                 │
│  Models (Eloquent), Factories, Migrations              │
├─────────────────────────────────────────────────────────┤
│  Expense Model → Interactúa con → Base de Datos       │
└─────────────────────┬───────────────────────────────────┘
                      │
┌─────────────────────▼───────────────────────────────────┐
│              DATABASE                                   │
│  MySQL 8.0: categories, expenses, shared_expenses...  │
└─────────────────────────────────────────────────────────┘
```

---

## Diagrama de Entidad-Relación (ER)

```
┌──────────────┐          ┌──────────────────┐
│    users     │          │   categories     │
├──────────────┤    1     ├──────────────────┤
│ id (PK)      │◄────────►│ id (PK)          │
│ name         │    many  │ name             │
│ email        │          │ icon             │
│ password     │          │ active           │
└──────────────┘          └────────┬─────────┘
      │ 1                          │ 1
      │                            │
      │ many                       │ many
      │                            │
      ▼                            ▼
┌──────────────┐          ┌──────────────────┐
│  expenses    │          │ subcategories    │
├──────────────┤          ├──────────────────┤
│ id (PK)      │          │ id (PK)          │
│ user_id (FK) ├──────────┤ category_id (FK) │
│ amount       │          │ name             │
│ date         │          │ icon             │
│ status       │          │ active           │
└──────┬───────┘          └──────────────────┘
       │ 1
       │
       │ many
       │
       ▼
┌──────────────────────┐
│ shared_expenses      │
├──────────────────────┤
│ id (PK)              │
│ expense_id (FK)      │
│ user_id (FK)         │
│ share_amount         │
│ status (pending...) │
└──────────────────────┘
```

---

## Patrones de Diseño Utilizados

### 1. MVC (Model-View-Controller)
- **Models**: Category, Subcategory, Expense, SharedExpense
- **Views**: Blade templates para interfaz web
- **Controllers**: ManejdePresentación y routing

### 2. Repository Pattern (Implícito)
- Models actúan como repositories mediante Eloquent
- Queries se abstraen en scopes del modelo

### 3. Service Layer Pattern
- Lógica de negocio centralizada en Services
- Controllers inyectan y usan Services
- Ejemplo: `ExpenseService::create($data)`

### 4. Event-Driven Architecture
- Eventos disparados en operaciones críticas
- Listeners ejecutan acciones (notificaciones, sync)
- Desacoplamiento entre componentes

### 5. DTO (Data Transfer Objects)
- Form Requests validan y transforman datos
- Resources transforman Models en JSON

### 6. Dependency Injection
- IoC Container de Laravel
- Constructores inyectan dependencias
- Testing facilitado mediante mocks

---

## Flujos Principales

### Flujo 1: Crear Gasto

```
1. Usuario envía formulario (POST /api/expenses)
   ↓
2. StoreExpenseRequest valida datos
   ↓
3. ExpenseController::store() recibe request validada
   ↓
4. ExpenseService::create($data) ejecuta lógica
   ↓
5. Expense::create() persiste en BD
   ↓
6. ExpenseCreated::dispatch() dispara evento
   ↓
7. Listener captura evento:
   - Crea SyncLog para auditoría
   - Envía email de notificación
   - Actualiza estadísticas en caché
   ↓
8. Respuesta JSON con Expense Resource
```

### Flujo 2: Compartir Gasto

```
1. Usuario comparte gasto con otro (POST /api/shared-expenses)
   ↓
2. SharedExpenseController::store() valida
   ↓
3. SharedExpenseService::create() ejecuta
   ↓
4. SharedExpense::create() persiste en BD
   ↓
5. SharedExpenseCreated::dispatch() dispara evento
   ↓
6. Listeners:
   - Envía notificación al usuario receptor
   - Log de sincronización
   ↓
7. Otro usuario recibe notificación y puede:
   - Aceptar (acknowledge)
   - Rechazar
   - Comentar
```

### Flujo 3: Sincronización en Tiempo Real

```
1. Evento creado (ExpenseCreated, etc.)
   ↓
2. SyncListener captura evento
   ↓
3. Crea registro en SyncLog (pending)
   ↓
4. Job encolado para procesar (Queue)
   ↓
5. Job ejecuta:
   - Obtiene datos del gasto
   - Envía a usuarios relevantes
   - Actualiza estado en SyncLog
   ↓
6. Si falla, reintentar N veces
   ↓
7. Marcar como completed o failed
```

---

## Base de Datos: Detalles Técnicos

### Tabla: categories
```sql
- id (BIGINT, PK, AI)
- name (VARCHAR, UNIQUE)
- icon (VARCHAR)
- description (TEXT)
- active (BOOLEAN, default: true)
- created_at, updated_at (TIMESTAMPS)
```

### Tabla: subcategories
```sql
- id (BIGINT, PK, AI)
- category_id (BIGINT, FK → categories)
- name (VARCHAR)
- icon (VARCHAR)
- description (TEXT)
- active (BOOLEAN, default: true)
- created_at, updated_at (TIMESTAMPS)
- UNIQUE(category_id, name)
- INDEX(category_id)
```

### Tabla: expenses
```sql
- id (BIGINT, PK, AI)
- user_id (BIGINT, FK → users, CASCADE)
- subcategory_id (BIGINT, FK → subcategories, CASCADE)
- amount (DECIMAL 10,2)
- description (VARCHAR)
- date (DATETIME) - INDEX
- status (ENUM: pending, completed, disputed)
- receipt_url (VARCHAR)
- payment_method (VARCHAR)
- tags (JSON)
- created_at, updated_at (TIMESTAMPS)
- deleted_at (TIMESTAMP, SOFT DELETES)
- INDEXES: user_id, subcategory_id, date, status, [user_id, date], [user_id, status]
```

### Tabla: shared_expenses
```sql
- id (BIGINT, PK, AI)
- expense_id (BIGINT, FK → expenses, CASCADE)
- user_id (BIGINT, FK → users, CASCADE)
- share_amount (DECIMAL 10,2)
- share_percentage (DECIMAL 5,2)
- split_type (ENUM: amount, percentage)
- status (ENUM: pending, acknowledged, paid, rejected)
- acknowledged_at (DATETIME)
- notes (TEXT)
- created_at, updated_at (TIMESTAMPS)
- UNIQUE(expense_id, user_id)
- INDEXES: user_id, status
```

### Tabla: sync_logs
```sql
- id (BIGINT, PK, AI)
- from_user_id (BIGINT, FK → users, CASCADE)
- to_user_id (BIGINT, FK → users, CASCADE)
- expense_id (BIGINT, FK → expenses, CASCADE, NULLABLE)
- action (ENUM: created, updated, deleted, shared, acknowledged)
- status (ENUM: pending, completed, failed)
- payload (JSON)
- error_message (TEXT)
- created_at, updated_at (TIMESTAMPS)
- INDEXES: from_user_id, to_user_id, status, created_at
```

---

## Autenticación y Autorización

### Autenticación
- **Laravel Sanctum**: Token-based authentication para APIs
- **Session-based**: Para web tradicional
- **Password hashing**: bcrypt

### Autorización
- **Policies**: ResourceCategoryPolicy, ExpensePolicy
- **Authorization Gates**: Validaciones adicionales

```php
// Autorizar que usuario solo vea sus propios gastos
authorize(Gate::allows('viewExpense', $expense));
```

---

## Seguridad

### 1. Validación de Inputs
- Form Requests validan en servidor
- Rules: required, numeric, date_format, etc.
- Custom rules para lógica específica

### 2. Protección CSRF
- Middleware VerifyCsrfToken
- @csrf token en formularios

### 3. Rate Limiting
- Middleware ThrottleRequests
- Límites por IP/usuario

### 4. Sanitización de Outputs
- Resources transforman datos
- HTML escaping automático en Blade

### 5. Soft Deletes
- Expenses nunca se eliminan (soft delete)
- Datos recuperables para auditoría

---

## Performance

### Optimizaciones

1. **Database Indexing**
   - Índices en columnas frecuentemente filtradas
   - Índices compuestos para queries complejas

2. **Lazy Loading Prevention**
   - Eager loading con `with()`
   - Selectear solo columnas necesarias

3. **Caching**
   - Caché de categorías (raramente cambian)
   - Caché de resúmenes mensuales

4. **Pagination**
   - API retorna datos paginados
   - Límite de 100 items por página

5. **API Response Compression**
   - Gzip en responses
   - Minificación de JSON

---

## Deployment Architecture

```
┌──────────────────────────────────────────────────────┐
│                 Load Balancer                        │
└──────────┬───────────────┬───────────────┬───────────┘
           │               │               │
    ┌──────▼──┐     ┌──────▼──┐     ┌──────▼──┐
    │ App 1   │     │ App 2   │     │ App 3   │
    │ :8000   │     │ :8001   │     │ :8002   │
    └──────┬──┘     └──────┬──┘     └──────┬──┘
           │               │               │
           └───────────────┼───────────────┘
                           │
                    ┌──────▼──────┐
                    │   MySQL     │
                    │  (Primary)  │
                    └─────────────┘
                           │
                           │ Replication
                           ▼
                    ┌─────────────┐
                    │   MySQL     │
                    │ (Replica)   │
                    └─────────────┘
```

---

## Documentación Adicional

- **PLAN_PROYECTO.md**: Roadmap y objetivos
- **GUIA_ETAPAS.md**: Detalles específicos de cada etapa
- **ESTADO_ETAPA_X.md**: Progreso actual
- **API.md**: Documentación de endpoints (generada después)

---

**Versión**: 1.0 - ETAPA 1 COMPLETADA
**Última Actualización**: Marzo 5, 2026
