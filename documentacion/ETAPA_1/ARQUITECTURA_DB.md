# Arquitectura de Base de Datos
## Gestor de Gastos Compartidos Familiares - ETAPA 1

---

## Introducción

Este documento explica en detalle las 9 migraciones de base de datos que forman la columna vertebral de ETAPA 1. Cada migración se analiza desde tres perspectivas:

1. **Qué se creó** - Estructura técnica
2. **Por qué se creó así** - Justificación de diseño
3. **Cómo se usa** - Ejemplos prácticos

---

## 1. Migración: Users Table
**Archivo:** `2014_10_12_000000_create_users_table.php`

### Estructura

```php
Schema::create('users', function (Blueprint $table) {
    $table->id();                                    // Primary key (BIGINT AUTO_INCREMENT)
    $table->string('name');                          // VARCHAR(255) - Nombre del usuario
    $table->string('email')->unique();               // VARCHAR(255) UNIQUE - Email único
    $table->timestamp('email_verified_at')->nullable();  // TIMESTAMP NULL - Para verificación
    $table->string('password');                      // VARCHAR(255) - Password hasheado
    $table->rememberToken();                         // VARCHAR(100) NULL - Token remember-me
    $table->timestamps();                            // created_at y updated_at
});
```

### Columnas Explicadas

| Columna | Tipo | ¿Por qué? |
|---------|------|----------|
| `id` | BIGINT | PK autoincremental - Identificador único |
| `name` | VARCHAR(255) | Almacena nombre completo del usuario |
| `email` | VARCHAR(255) UNIQUE | Email único para login y contacto |
| `email_verified_at` | TIMESTAMP NULL | Soporte para verificación de email |
| `password` | VARCHAR(255) | Password haseada (bcrypt) - NUNCA plaintext |
| `remember_token` | VARCHAR(100) | Token para "recuérdame" en web |
| `created_at` | TIMESTAMP | Auditoría - cuándo se creó |
| `updated_at` | TIMESTAMP | Auditoría - última modificación |

### Indexes

```
PRIMARY KEY: id (implícito)
UNIQUE: email (garantiza un email por usuario)
```

**¿Por qué estos indexes?**
- `UNIQUE email`: Previene duplicados, acelera búsquedas por email en login
- Sin index adicional: La tabla es pequeña (~5-100 usuarios típicamente)

### Foreign Keys

Ninguna en esta tabla - es la tabla raíz del sistema.

### Datos de Ejemplo

```sql
INSERT INTO users (name, email, password, created_at, updated_at) VALUES
('Juan Pérez', 'juan@example.com', '$2y$12$...hasheado...', NOW(), NOW()),
('María García', 'maria@example.com', '$2y$12$...hasheado...', NOW(), NOW());
```

### Relaciones Definidas en Modelo

```php
// User.php
public function expenses(): HasMany {
    return $this->hasMany(Expense::class);
}
public function sharedExpenses(): HasMany {
    return $this->hasMany(SharedExpense::class);
}
public function syncLogs(): HasMany {
    return $this->hasMany(SyncLog::class, 'from_user_id');
}
```

---

## 2. Migración: Categories Table
**Archivo:** `2026_03_05_210550_create_categories_table.php`

### Estructura

```php
Schema::create('categories', function (Blueprint $table) {
    $table->id();                                    // BIGINT AUTO_INCREMENT
    $table->string('name')->unique();                // VARCHAR(255) UNIQUE
    $table->string('icon')->nullable();              // VARCHAR(255) NULL - Emoji o URL
    $table->text('description')->nullable();         // TEXT NULL - Descripción larga
    $table->boolean('active')->default(true)->index();  // TINYINT, indexed
    $table->timestamps();                            // created_at, updated_at
});
```

### Columnas Explicadas

| Columna | Tipo | ¿Por qué? |
|---------|------|----------|
| `id` | BIGINT | PK - Identificador único de categoría |
| `name` | VARCHAR(255) UNIQUE | Nombre único (ej: "Comida", "Ropa") |
| `icon` | VARCHAR(255) NULL | Emoji (🍽️) o URL de icono para UI |
| `description` | TEXT | Descripción larga de la categoría |
| `active` | TINYINT (default 1) | Soft flag - permite deshabilitar sin perder historial |
| `created_at`, `updated_at` | TIMESTAMP | Auditoría estándar |

### Indexes

```
PRIMARY KEY: id
UNIQUE: name (garantiza nombres únicos)
INDEX: active (búsquedas por estado)
```

**¿Por qué estos indexes?**
- `UNIQUE name`: Previene categorías duplicadas
- `INDEX active`: Query frecuente: "mostrar todas las categorías activas"

### Datos de Ejemplo

```sql
INSERT INTO categories (name, icon, description, active) VALUES
('Comida', '🍽️', 'Gastos relacionados con alimentación', true),
('Ropa', '👕', 'Prendas de vestir y complementos', true),
('Servicios', '💡', 'Servicios y utilidades', true);
```

### Relaciones Definidas en Modelo

```php
// Category.php
public function subcategories(): HasMany {
    return $this->hasMany(Subcategory::class);
}
public function expenses() {
    return $this->hasManyThrough(Expense::class, Subcategory::class);
}
```

---

## 3. Migración: Subcategories Table
**Archivo:** `2026_03_05_210551_create_subcategories_table.php`

### Estructura

```php
Schema::create('subcategories', function (Blueprint $table) {
    $table->id();                                    // BIGINT AUTO_INCREMENT
    $table->foreignId('category_id')                 // BIGINT - FK a categories
        ->constrained('categories')
        ->cascadeOnDelete();
    $table->string('name');                          // VARCHAR(255)
    $table->string('icon')->nullable();              // VARCHAR(255) NULL
    $table->text('description')->nullable();         // TEXT NULL
    $table->boolean('active')->default(true)->index();  // TINYINT, indexed
    $table->timestamps();                            // created_at, updated_at
    
    $table->unique(['category_id', 'name']);         // Composite unique
});
```

### Columnas Explicadas

| Columna | Tipo | ¿Por qué? |
|---------|------|----------|
| `id` | BIGINT | PK - Identificador único |
| `category_id` | BIGINT FK | Relación parent - qué categoría pertenece |
| `name` | VARCHAR(255) | Nombre de subcategoría |
| `icon` | VARCHAR(255) NULL | Icono específico de subcategoría |
| `description` | TEXT NULL | Descripción detallada |
| `active` | TINYINT (default 1) | Soft flag para deshabilitar |
| `created_at`, `updated_at` | TIMESTAMP | Auditoría |

### Indexes

```
PRIMARY KEY: id
FOREIGN KEY: category_id (indexado automáticamente)
INDEX: active (búsquedas por estado)
UNIQUE: (category_id, name) - Composite
```

**¿Por qué estos indexes?**
- `FK category_id`: Acelera JOINs con categories
- `UNIQUE (category_id, name)`: Garantiza que dentro de una categoría, no hay subcategorías con el mismo nombre (pero diferentes categorías pueden tener "Otros")
- `INDEX active`: Filtra subcategorías activas frecuentemente

### Foreign Keys

```
category_id REFERENCES categories(id) ON DELETE CASCADE
```

**¿Por qué CASCADE?**
Si se elimina una categoría, sus subcategorías se eliminan automáticamente. Es una decisión correcta - no tiene sentido tener subcategorías sin categoría.

### Datos de Ejemplo

```sql
INSERT INTO subcategories (category_id, name, icon, active) VALUES
(1, 'Carnicería', '🥩', true),           -- Dentro de "Comida" (id=1)
(1, 'Verdulería', '🥬', true),           -- Dentro de "Comida"
(1, 'Kiosko', '🛒', true),               -- Dentro de "Comida"
(2, 'Prendas', '👔', true),              -- Dentro de "Ropa" (id=2)
(2, 'Accesorios', '⌚', true),            -- Dentro de "Ropa"
(2, 'Calzado', '👟', true);              -- Dentro de "Ropa"
```

### Relaciones Definidas en Modelo

```php
// Subcategory.php
public function category(): BelongsTo {
    return $this->belongsTo(Category::class);
}
public function expenses(): HasMany {
    return $this->hasMany(Expense::class);
}
```

---

## 4. Migración: Expenses Table
**Archivo:** `2026_03_05_210552_create_expenses_table.php`

### Estructura

```php
Schema::create('expenses', function (Blueprint $table) {
    $table->id();                                    // BIGINT AUTO_INCREMENT
    $table->foreignId('user_id')                     // BIGINT FK - quién creó
        ->constrained('users')
        ->cascadeOnDelete();
    $table->foreignId('subcategory_id')              // BIGINT FK - categorización
        ->constrained('subcategories')
        ->cascadeOnDelete();
    $table->decimal('amount', 10, 2);                // DECIMAL - monto exacto
    $table->string('description')->nullable();       // Descripción opcional
    $table->dateTime('date');                        // DATETIME - cuándo ocurrió
    $table->enum('status', ['pending', 'completed', 'disputed'])
        ->default('completed');                      // Estado del gasto
    $table->string('receipt_url')->nullable();       // URL del recibo (para fotos)
    $table->string('payment_method')->nullable();    // Forma de pago
    $table->json('tags')->nullable();                // Tags JSON para flexible categorización
    $table->timestamps();                            // created_at, updated_at
    $table->softDeletes();                           // deleted_at para soft delete
    
    // Indexes para performance
    $table->index('user_id');
    $table->index('subcategory_id');
    $table->index('date');
    $table->index('status');
    $table->index(['user_id', 'date']);              // Composite: usuario + mes
    $table->index(['user_id', 'status']);            // Composite: usuario + estado
});
```

### Columnas Explicadas

| Columna | Tipo | ¿Por qué? |
|---------|------|----------|
| `id` | BIGINT | PK - Identificador único |
| `user_id` | BIGINT FK | Quién registró el gasto |
| `subcategory_id` | BIGINT FK | Categorización del gasto |
| `amount` | DECIMAL(10,2) | NUNCA float - precisión financiera exacta |
| `description` | VARCHAR(255) NULL | Qué fue el gasto ("compra semanal") |
| `date` | DATETIME | Cuándo ocurrió el gasto (no created_at) |
| `status` | ENUM | pending/completed/disputed - estado de aprobación |
| `receipt_url` | VARCHAR(255) NULL | URL del comprobante/recibo |
| `payment_method` | VARCHAR(255) NULL | Cash/Card/Bank Transfer |
| `tags` | JSON NULL | Tags arbitrarias ["urgente", "compartido"] |
| `created_at`, `updated_at` | TIMESTAMP | Auditoría de registro |
| `deleted_at` | TIMESTAMP NULL | Soft delete - permite recuperar |

### Indexes Explicados

```
PRIMARY KEY: id
FOREIGN KEY: user_id (automático)
FOREIGN KEY: subcategory_id (automático)

INDEX: date
  ¿Por qué? Queries como "gastos del mes" filtran por date

INDEX: status
  ¿Por qué? "Mostrar solo gastos completados"

INDEX COMPUESTO: (user_id, date)
  ¿Por qué? Query frecuente: "Gastos de Juan en Marzo"
  Mucho más rápido que dos indexes separados

INDEX COMPUESTO: (user_id, status)
  ¿Por qué? Query: "Gastos pendientes de Juan"
  Optimización crítica
```

### Foreign Keys

```
user_id REFERENCES users(id) ON DELETE CASCADE
subcategory_id REFERENCES subcategories(id) ON DELETE CASCADE
```

**¿Por qué CASCADE?**
- Si usuario se elimina → sus gastos se eliminan (correcto)
- Si subcategoría se elimina → sus gastos se eliminan (debatible, pero mantiene integridad)

### Datos de Ejemplo

```sql
INSERT INTO expenses (user_id, subcategory_id, amount, description, date, status) VALUES
(1, 1, 250.50, 'Compra en carnicería', '2026-03-05 10:30:00', 'completed'),
(1, 2, 100.00, 'Verduras del mercado', '2026-03-05 11:15:00', 'completed'),
(2, 4, 450.00, 'Compra de vestido', '2026-03-04 14:00:00', 'pending');
```

### Relaciones Definidas en Modelo

```php
// Expense.php
public function user(): BelongsTo {
    return $this->belongsTo(User::class);
}
public function subcategory(): BelongsTo {
    return $this->belongsTo(Subcategory::class);
}
public function sharedExpenses(): HasMany {
    return $this->hasMany(SharedExpense::class);
}
```

### Scopes Disponibles

```php
// Filtra por usuario
$expenses = Expense::byUser(1)->get();

// Filtra por mes/año
$expenses = Expense::byMonth(3, 2026)->get();

// Filtra por rango de fechas
$expenses = Expense::byDateRange('2026-03-01', '2026-03-31')->get();

// Solo gastos completados
$expenses = Expense::completed()->get();

// Combinables:
$expenses = Expense::byUser(1)
    ->byMonth(3, 2026)
    ->completed()
    ->get();
```

---

## 5. Migración: Shared Expenses Table
**Archivo:** `2026_03_05_210553_create_shared_expenses_table.php`

### Estructura

```php
Schema::create('shared_expenses', function (Blueprint $table) {
    $table->id();                                    // BIGINT AUTO_INCREMENT
    $table->foreignId('expense_id')                  // BIGINT FK - qué gasto compartir
        ->constrained('expenses')
        ->cascadeOnDelete();
    $table->foreignId('user_id')                     // BIGINT FK - con quién compartir
        ->constrained('users')
        ->cascadeOnDelete();
    $table->decimal('share_amount', 10, 2);          // Monto a pagar
    $table->decimal('share_percentage', 5, 2)->nullable();  // % alternativo
    $table->enum('split_type', ['amount', 'percentage'])    // Cómo se calcula
        ->default('amount');
    $table->enum('status', ['pending', 'acknowledged', 'paid', 'rejected'])
        ->default('pending');                        // Estado de aprobación
    $table->dateTime('acknowledged_at')->nullable();  // Cuándo se acknowledgeó
    $table->text('notes')->nullable();                // Notas/comentarios
    $table->timestamps();                            // created_at, updated_at
    
    // Constraints
    $table->unique(['expense_id', 'user_id']);       // No duplicar compartición
    $table->index('user_id');
    $table->index('status');
});
```

### Columnas Explicadas

| Columna | Tipo | ¿Por qué? |
|---------|------|----------|
| `id` | BIGINT | PK - Identificador único de compartición |
| `expense_id` | BIGINT FK | Referencia al gasto compartido |
| `user_id` | BIGINT FK | Usuario con quien se comparte |
| `share_amount` | DECIMAL(10,2) | Cuánto debe pagar (si split_type='amount') |
| `share_percentage` | DECIMAL(5,2) | Qué % del gasto (si split_type='percentage') |
| `split_type` | ENUM | amount o percentage - cómo se calcula |
| `status` | ENUM | pending/acknowledged/paid/rejected |
| `acknowledged_at` | DATETIME NULL | Cuándo aceptó el usuario |
| `notes` | TEXT NULL | Comentarios sobre la compartición |
| `created_at`, `updated_at` | TIMESTAMP | Auditoría |

### Indexes

```
PRIMARY KEY: id
FOREIGN KEY: expense_id (automático)
FOREIGN KEY: user_id (automático)

UNIQUE: (expense_id, user_id)
  ¿Por qué? No puede compartirse un gasto dos veces con la misma persona

INDEX: user_id
  ¿Por qué? Query: "Mostrar todos los gastos compartidos conmigo"

INDEX: status
  ¿Por qué? Query: "Gastos compartidos pendientes de aprobación"
```

### Foreign Keys

```
expense_id REFERENCES expenses(id) ON DELETE CASCADE
user_id REFERENCES users(id) ON DELETE CASCADE
```

### Datos de Ejemplo

```sql
-- Juan creó un gasto de 300 y lo compartió con María
INSERT INTO expenses (user_id, subcategory_id, amount, date, status) VALUES
(1, 1, 300, '2026-03-05', 'completed');  -- ID=1

INSERT INTO shared_expenses (expense_id, user_id, share_amount, split_type, status) VALUES
(1, 2, 150, 'amount', 'pending');  -- María debe pagar 150

-- María lo acknowledgeó
UPDATE shared_expenses SET status='acknowledged', acknowledged_at=NOW() 
WHERE expense_id=1 AND user_id=2;
```

### Relaciones Definidas en Modelo

```php
// SharedExpense.php
public function expense(): BelongsTo {
    return $this->belongsTo(Expense::class);
}
public function sharedWithUser(): BelongsTo {
    return $this->belongsTo(User::class, 'user_id');
}
```

---

## 6. Migración: Sync Logs Table
**Archivo:** `2026_03_05_210554_create_sync_logs_table.php`

### Estructura

```php
Schema::create('sync_logs', function (Blueprint $table) {
    $table->id();                                    // BIGINT AUTO_INCREMENT
    $table->foreignId('from_user_id')                // BIGINT FK - quién inició
        ->constrained('users')
        ->cascadeOnDelete();
    $table->foreignId('to_user_id')                  // BIGINT FK - quién afectado
        ->constrained('users')
        ->cascadeOnDelete();
    $table->foreignId('expense_id')->nullable()      // BIGINT FK NULL - si aplica
        ->constrained('expenses')
        ->cascadeOnDelete();
    $table->enum('action', ['created', 'updated', 'deleted', 'shared', 'acknowledged']);
    $table->enum('status', ['pending', 'completed', 'failed'])
        ->default('pending');
    $table->json('payload')->nullable();             // Datos completos del evento
    $table->text('error_message')->nullable();       // Si falló, por qué
    $table->timestamps();                            // created_at, updated_at
    
    // Indexes
    $table->index('from_user_id');
    $table->index('to_user_id');
    $table->index('action');
    $table->index('status');
    $table->index('created_at');
});
```

### Columnas Explicadas

| Columna | Tipo | ¿Por qué? |
|---------|------|----------|
| `id` | BIGINT | PK - Identificador único del log |
| `from_user_id` | BIGINT FK | Usuario que realizó la acción |
| `to_user_id` | BIGINT FK | Usuario afectado por la acción |
| `expense_id` | BIGINT FK NULL | Gasto relacionado (si aplica) |
| `action` | ENUM | created/updated/deleted/shared/acknowledged |
| `status` | ENUM | pending/completed/failed - fue exitoso? |
| `payload` | JSON NULL | Datos completos: antes/después |
| `error_message` | TEXT NULL | Mensaje de error si falló |
| `created_at`, `updated_at` | TIMESTAMP | Auditoría completa |

### ¿Por qué JSON para Payload?

```php
// Ejemplo de payload
$payload = [
    'old_data' => [
        'status' => 'pending',
        'amount' => 100
    ],
    'new_data' => [
        'status' => 'completed',
        'amount' => 100
    ],
    'updated_fields' => ['status'],
    'timestamp' => '2026-03-05 10:30:00',
    'ip_address' => '192.168.1.100'
];

// Ventajas:
// - Flexible: diferentes acciones tienen diferentes payloads
// - Auditoría completa: sabes exactamente qué cambió
// - Debugging: tienes todos los datos para entender qué pasó
// - Sin migración: agregar campos no requiere ALTER TABLE
```

### Indexes Explicados

```
PRIMARY KEY: id

INDEX: from_user_id
  ¿Por qué? Query: "Mostrar todas las acciones que hizo Juan"

INDEX: to_user_id
  ¿Por qué? Query: "Mostrar cambios que me afectaron a mí"

INDEX: action
  ¿Por qué? Query: "Mostrar todos los gastos que se compartieron"

INDEX: status
  ¿Por qué? Query: "Mostrar logs pendientes de procesar"

INDEX: created_at
  ¿Por qué? Query: "Mostrar logs de hoy"
             Importante para paginación por fecha
```

### Foreign Keys

```
from_user_id REFERENCES users(id) ON DELETE CASCADE
to_user_id REFERENCES users(id) ON DELETE CASCADE
expense_id REFERENCES expenses(id) ON DELETE CASCADE (nullable)
```

**¿Por qué nullable expense_id?**
Algunas acciones (ej: actualizar perfil) no están ligadas a un gasto específico.

### Datos de Ejemplo

```sql
INSERT INTO sync_logs (from_user_id, to_user_id, expense_id, action, status, payload) VALUES
(1, 2, 1, 'shared', 'completed', 
 '{"expense_id": 1, "share_amount": 150, "split_type": "amount"}'),
(2, 2, 1, 'acknowledged', 'completed',
 '{"old_status": "pending", "new_status": "acknowledged"}');

-- Log de error
INSERT INTO sync_logs (from_user_id, to_user_id, expense_id, action, status, error_message) VALUES
(1, 2, NULL, 'created', 'failed',
 'User with ID 999 not found');
```

### Relaciones Definidas en Modelo

```php
// SyncLog.php
public function fromUser(): BelongsTo {
    return $this->belongsTo(User::class, 'from_user_id');
}
public function toUser(): BelongsTo {
    return $this->belongsTo(User::class, 'to_user_id');
}
public function expense(): BelongsTo {
    return $this->belongsTo(Expense::class);
}
```

---

## Filosofía de Indexación

### ¿Por qué tantos indexes?

En ETAPA 1 hemos seguido una estrategia de **"índices para performance"**:

```
1. Foreign Keys: Siempre indexadas (automático en Laravel)
   - Acelera JOINs
   - Acelera filtros por FK

2. Status/Enum fields: Siempre indexadas
   - Queries por estado son muy frecuentes
   - El índice reduce IO dramáticamente

3. Campos de filtrado común: Indexados
   - date: Muchas queries por rango de fechas
   - user_id: Muchas queries filtradas por usuario

4. Índices compuestos: Donde hay combinaciones frecuentes
   - (user_id, date): Query típica "mis gastos en marzo"
   - (user_id, status): Query típica "mis gastos pendientes"
   - (expense_id, user_id): Ya es UNIQUE en shared_expenses
```

### Trade-off: Storage vs Speed

```
Indexes CONSUMEN:
- Espacio en disco (~10-20% más que sin indexes)
- Tiempo en INSERT/UPDATE (mantener indexes)

Indexes AHORRAN:
- Tiempo en SELECT (lo más frecuente)
- Puede ser 10-100x más rápido

DECISIÓN EN ETAPA 1:
Speed > Storage (correcta decisión para aplicación de usuario final)
```

---

## Por Qué Este Diseño

### 1. Normalización 3NF

```
VENTAJAS:
✅ No hay redundancia de datos
✅ Cambios en categoría se propagan automáticamente
✅ Mantiene integridad referencial

DESVENTAJAS:
❌ Requiere JOINs para queries complejas
❌ Requiere múltiples indexes

TRADEOFF: En ETAPA 2 podemos desnormalizar si es necesario (vistas, caches)
```

### 2. Soft Deletes (SoftDeletes en Expense)

```php
// ¿Por qué? Expense usa softDeletes pero Category no

EXPENSES tiene Soft Deletes PORQUE:
- Son datos del usuario (puede querer recuperar)
- Son auditados (historial importante)
- Pueden estar referenciados en SharedExpenses

CATEGORIES NO tiene Soft Deletes PORQUE:
- Son datos del sistema (no del usuario)
- Si se elimina, es una decisión de administrador
- No necesita historial para usuarios finales
```

### 3. Enum vs String

```php
// ¿Por qué ENUM en lugar de VARCHAR?

$table->enum('status', ['pending', 'completed', 'disputed'])

VENTAJAS ENUM:
✅ Validación en base de datos
✅ Menos espacio (1 byte vs múltiples)
✅ Más rápido en comparaciones

DESVENTAJAS ENUM:
❌ Difícil de modificar (ALTER TABLE)
❌ Menos flexible que LOOKUP TABLE

TRADEOFF: ENUM es mejor para valores que NO CAMBIAN
En ETAPA 2, si necesitamos valores dinámicos, migraremos a LOOKUP TABLE
```

### 4. DECIMAL(10,2) para Dinero

```sql
❌ INCORRECTO: amount FLOAT
  Razón: 0.1 + 0.2 ≠ 0.3 en float (problema de punto flotante)
  
❌ INCORRECTO: amount INT (guardar en centavos)
  Razón: Confuso, fácil de olvidar la división
  
✅ CORRECTO: amount DECIMAL(10,2)
  Razón: Precisión exacta, representación clara
  
TRADEOFF: DECIMAL es más lento que INT, pero la precisión es crítica en finanzas
```

### 5. JSON para Tags y Payload

```php
$table->json('tags')->nullable();           // En Expense
$table->json('payload')->nullable();        // En SyncLog

¿POR QUÉ NO LOOKUP TABLE?

Lookup Table:
- Si cada gasto puede tener 0-10 tags
- Sería 10 filas extra para cada fila de expense
- JOINs complejos
- Lento para queries

JSON:
- Todo en una columna
- Flexible: cada gasto puede tener diferentes tags
- Rápido: no requiere JOIN
- Indexable en MySQL 5.7+

TRADEOFF: JSON es menos queryable (no podemos hacer WHERE tags.name = 'urgente')
En ETAPA 2, si necesitamos queries por tags, desnormalizaremos
```

---

## Diagrama de Migraciones

```
Fase 0 (Laravel Default):
  users (siempre existe)
  password_reset_tokens
  failed_jobs
  personal_access_tokens

Fase 1 (ETAPA 1 - Estructura Base):
  categories
    ↓ (1:N)
  subcategories
    ↓ (1:N)
  expenses (1:N con users)
    ↓ (1:N)
  shared_expenses (1:N con users)
    ↓ (N:1)
  sync_logs (tracking de todo)

Dependencias:
  users → (por defecto existe)
  categories → sin dependencias
  subcategories → requiere categories
  expenses → requiere users, subcategories
  shared_expenses → requiere expenses, users
  sync_logs → requiere users, expenses
```

---

## Resumen de Columnas y Tipos

### DECIMAL vs INT vs FLOAT

```php
// SIEMPRE usa DECIMAL para dinero
$table->decimal('amount', 10, 2);  // 10 dígitos totales, 2 decimales = $99,999,999.99

// Nunca FLOAT:
$table->float('amount');  // ❌ 0.1 + 0.2 ≠ 0.3

// Nunca INT (centavos):
$table->integer('amount_cents');  // ❌ Confuso, fácil error
```

### JSON vs VARCHAR vs TEXT

```php
// JSON para datos semi-estructurados
$table->json('tags');      // ✅ Flexible, indexable
$table->json('payload');   // ✅ Almacena cualquier cosa

// VARCHAR para strings cortos
$table->string('name');    // VARCHAR(255) - email, nombre, etc
$table->string('icon');    // VARCHAR(255) - emoji o URL

// TEXT para strings largos
$table->text('description');  // TEXT - notas, descripciones
$table->text('error_message'); // TEXT - mensajes de error
```

### ENUM vs LOOKUP TABLE

```php
// ENUM para valores fijos (no cambian)
$table->enum('status', ['pending', 'completed', 'disputed']);

// Lookup table para valores dinámicos (en ETAPA 2):
Schema::create('payment_methods', function (Blueprint $table) {
    $table->id();
    $table->string('name');  // 'Cash', 'Card', 'Bank Transfer'
    $table->timestamps();
});
$table->foreignId('payment_method_id')->constrained();
```

---

## Performance Considerations

### Query Típicas y Speed

```php
// RÁPIDO (con indexes)
// Query: "Mostrar gastos de Juan en Marzo"
Expense::byUser(1)->byMonth(3, 2026)->get();
// Indexes: (user_id, date) - muy rápido
// Estimated: < 1ms

// LENTO SIN INDEX (rápido CON INDEX)
// Query: "Gastos por estado"
Expense::where('status', 'completed')->get();
// Index: status - ahora es muy rápido
// Estimated: < 1ms (con index), 100ms+ (sin)

// RÁPIDO (composite index)
// Query: "Mis gastos pendientes"
Expense::byUser(1)->where('status', 'pending')->get();
// Indexes: (user_id, status) - muy rápido
// Estimated: < 1ms

// LENTO SIN INDEX COMPUESTO
// Sin (user_id, status) = toma uno u otro index
// Estimated: 10ms+ (less optimal)
```

---

## Conclusión

Las 9 migraciones crean una base de datos:
- **Normalizada**: Correcta estructura relacional
- **Performante**: Indexes estratégicamente colocados
- **Auditada**: SyncLog y timestamps en todas partes
- **Flexible**: JSON fields para datos semi-estructurados
- **Segura**: FK constraints con cascada adecuada
- **Escalable**: Estructura permite crecimiento

Todas las decisiones de diseño han sido tomadas con la perspectiva de ETAPA 1-2, manteniendo flexibilidad para evolucionar según necesidades.
