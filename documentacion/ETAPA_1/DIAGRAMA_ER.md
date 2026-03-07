# Diagrama Entity-Relationship (ER) ETAPA 1

## Diagrama ER - Vista Completa

```
┌─────────────────────────────────────────────────────────────────────────────────┐
│                    SISTEMA DE GESTIÓN DE GASTOS COMPARTIDOS                     │
│                              ETAPA 1 - Base de Datos                             │
└─────────────────────────────────────────────────────────────────────────────────┘


                            ┌──────────────────────┐
                            │       USERS          │
                            ├──────────────────────┤
                            │ id (PK)              │
                            │ name                 │
                            │ email (UNIQUE)       │
                            │ password             │
                            │ remember_token       │
                            │ created_at           │
                            │ updated_at           │
                            └──────────────────────┘
                                      △
                                      │ (1:N)
                    ┌─────────────────┼──────────────────────┐
                    │                 │                      │
          ┌─────────┴────────┐  ┌─────┴────────┐    ┌────────┴────────┐
          │                  │  │               │    │                 │
          ▼                  ▼  ▼               ▼    ▼                 ▼

    ┌──────────────┐  ┌──────────────────┐  ┌──────────────────┐
    │   EXPENSES   │  │ SHARED_EXPENSES  │  │   SYNC_LOGS      │
    ├──────────────┤  ├──────────────────┤  ├──────────────────┤
    │ id (PK)      │  │ id (PK)          │  │ id (PK)          │
    │ user_id (FK) │  │ expense_id (FK)  │  │ from_user_id(FK) │
    │ subc_id (FK) │  │ user_id (FK)     │  │ to_user_id (FK)  │
    │ amount       │  │ status           │  │ type             │
    │ date         │  │ created_at       │  │ status           │
    │ description  │  │ updated_at       │  │ payload (JSON)   │
    │ status       │  │                  │  │ created_at       │
    │ tags (JSON)  │  │                  │  │ updated_at       │
    │ deleted_at   │  │                  │  │                  │
    │ timestamps   │  │                  │  │                  │
    └──────┬───────┘  └────────┬─────────┘  └──────────────────┘
           │                   │
           │ (N:1)             │ (N:1)
           │                   │
           └────────┬──────────┘
                    │
           ┌────────▼─────────┐
           │                  │
           ▼                  ▼

    ┌──────────────────────┐  (N:1)
    │  SUBCATEGORIES       │         ┌──────────────────────┐
    ├──────────────────────┤─────────│    CATEGORIES        │
    │ id (PK)              │         ├──────────────────────┤
    │ category_id (FK)     │         │ id (PK)              │
    │ name                 │         │ name (UNIQUE)        │
    │ description          │         │ description          │
    │ created_at           │         │ created_at           │
    │ updated_at           │         │ updated_at           │
    └──────────────────────┘         └──────────────────────┘


Legend:
┌─ ─ ─ ─ ─ ─ ─ ┐
│   TABLE       │
├─ ─ ─ ─ ─ ─ ─ ┤
│ Column        │  ← Column definition
│ (PK)          │     Primary Key
│ (FK)          │     Foreign Key
│ (UNIQUE)      │     Unique constraint
└─ ─ ─ ─ ─ ─ ─ ┘

Relationships:
  ▼  ─── ─── ▼
  1           N     One to Many (1:N)

```

---

## Tabla Resumen de Relaciones

| Desde | Hacia | Tipo | Cardinalidad | Descripción |
|-------|-------|------|--------------|-------------|
| users | expenses | HasMany | 1:N | Un usuario crea muchos gastos |
| users | shared_expenses | HasMany | 1:N | Un usuario debe pagar muchos gastos compartidos |
| users | sync_logs (from) | HasMany | 1:N | Un usuario inicia muchas sincronizaciones |
| users | sync_logs (to) | HasMany | 1:N | Un usuario recibe muchas sincronizaciones |
| categories | subcategories | HasMany | 1:N | Una categoría tiene muchas subcategorías |
| subcategories | expenses | HasMany | 1:N | Una subcategoría tiene muchos gastos |
| subcategories | categories | BelongsTo | N:1 | Una subcategoría pertenece a una categoría |
| expenses | users | BelongsTo | N:1 | Un gasto fue creado por un usuario |
| expenses | subcategories | BelongsTo | N:1 | Un gasto pertenece a una subcategoría |
| expenses | shared_expenses | HasMany | 1:N | Un gasto puede ser compartido con muchos usuarios |
| shared_expenses | expenses | BelongsTo | N:1 | Un gasto compartido referencia un gasto |
| shared_expenses | users | BelongsTo | N:1 | Un gasto compartido está asignado a un usuario |
| sync_logs | users (from) | BelongsTo | N:1 | Un log de sync viene de un usuario |
| sync_logs | users (to) | BelongsTo | N:1 | Un log de sync va hacia un usuario |

**Total Relaciones**: 15 (7 HasMany + 6 BelongsTo + 1 HasManyThrough no mostrado en tabla)

---

## Diagrama Detallado: Flujo de Gasto Compartido

```
┌─────────────────────────────────────────────────────────────────────────┐
│                    SECUENCIA: UN GASTO COMPARTIDO                       │
└─────────────────────────────────────────────────────────────────────────┘

   Paso 1: Juan crea un gasto
   ──────────────────────────

        USER: Juan (id=1)
        │
        └─→ CREATE EXPENSE
            ├─ user_id: 1 ✓
            ├─ subcategory_id: 1 (Supermercado)
            ├─ amount: 450.80
            ├─ date: 2026-03-05
            └─ status: pending
            
        DB: expenses
        [1, 1, 1, 450.80, ..., pending, NULL (not deleted)]


   Paso 2: Juan comparte con María
   ────────────────────────────────

        EXPENSE #1 (Juan)
        │
        └─→ SHARE WITH USER #2 (María)
            └─→ CREATE SHARED_EXPENSE
                ├─ expense_id: 1
                ├─ user_id: 2
                └─ status: pending
                
        DB: shared_expenses
        [1, 1, 2, pending, ...]


   Paso 3: María reconoce el gasto
   ────────────────────────────────

        USER: María (id=2)
        │
        └─→ VIEW shared_expenses WHERE user_id=2
            └─→ ACKNOWLEDGE shared_expense #1
                └─→ UPDATE shared_expenses SET status='acknowledged'
                
        DB: shared_expenses
        [1, 1, 2, acknowledged, ...]
        
        DB: sync_logs (NEW)
        [1, 2, 1, acknowledgement, pending, {...}, ...]


   Paso 4: María paga a Juan
   ────────────────────────

        USER: María (id=2)
        │
        └─→ REGISTER PAYMENT
            ├─ from_user: 2 (María)
            ├─ to_user: 1 (Juan)
            ├─ amount: 225.40 (50% of 450.80)
            └─→ UPDATE shared_expenses SET status='paid'
                & INSERT sync_logs (type='payment')
                
        DB: shared_expenses
        [1, 1, 2, paid, ...]
        
        DB: sync_logs (NEW)
        [2, 2, 1, payment, acknowledged, {...amount: 225.40...}, ...]

```

---

## Diagrama Detallado: Relaciones Complejas

### 1. Relación HasManyThrough: Category → Expenses

```
CATEGORIES (1 registro)
│
│ (HasMany)
│
├─→ SUBCATEGORIES (múltiples)
│   │
│   │ (HasMany)
│   │
│   └─→ EXPENSES (múltiples)


Ejemplo Concreto:
─────────────────

Category: "Comida" (id=1)
  │
  ├─→ Subcategory: "Supermercado" (id=1)
  │   ├─→ Expense: Juan compró (id=1, amount=450.80)
  │   └─→ Expense: María compró (id=5, amount=320.00)
  │
  ├─→ Subcategory: "Frutas/Verduras" (id=2)
  │   └─→ Expense: Juan compró (id=7, amount=85.50)
  │
  └─→ Subcategory: "Restaurante" (id=4)
      └─→ Expense: María compró (id=12, amount=250.00)


SQL Equivalent:
───────────────
SELECT 
    e.id, 
    e.description, 
    e.amount,
    s.name as subcategory,
    c.name as category
FROM expenses e
JOIN subcategories s ON e.subcategory_id = s.id
JOIN categories c ON s.category_id = c.id
WHERE c.id = 1
ORDER BY e.date DESC;

Result:
id | description | amount | subcategory | category
───┼─────────────┼────────┼─────────────┼─────────
1  | Compra juan | 450.80 | Supermercado| Comida
5  | Compra maria| 320.00 | Supermercado| Comida
7  | Verduras    | 85.50  | Frutas/Veg  | Comida
12 | Cena out    | 250.00 | Restaurante | Comida


Laravel Equivalent:
──────────────────
$comida = Category::find(1);
$gastos = $comida->expenses()->get();
// Retorna 4 gastos usando HasManyThrough internamente
```

---

### 2. Relación Múltiple FK: SyncLog ↔ Users

```
┌──────────────────────────────────────┐
│          users                       │
│  id=1: Juan                          │
│  id=2: María                         │
└──────────────────────────────────────┘
         ▲              ▲
         │              │
    (from)          (to)
         │              │
         └─────┬────────┘
              │
    ┌─────────▼──────────┐
    │    sync_logs       │
    │  [id, from_user,   │
    │   to_user, ...]    │
    └────────────────────┘


Ejemplo: María pagó a Juan
────────────────────────────

sync_log:
  id: 1
  from_user_id: 2  ─────────→ Juan (recibió)
  to_user_id: 1    ─────────→ María (pagó)
  type: payment
  amount: 225.40


SQL Result:
──────────
SELECT 
    sl.id,
    u_from.name as 'who paid',
    u_to.name as 'received from',
    sl.amount
FROM sync_logs sl
JOIN users u_from ON sl.from_user_id = u_from.id
JOIN users u_to ON sl.to_user_id = u_to.id
WHERE sl.type = 'payment';

Result:
id | who_paid | received_from | amount
───┼──────────┼───────────────┼────────
1  | María    | Juan          | 225.40


Laravel Equivalent:
──────────────────
$syncLog = SyncLog::find(1);
$fromUser = $syncLog->fromUser;    // María (who paid)
$toUser = $syncLog->toUser;        // Juan (received)
```

---

### 3. Relación SoftDelete: Expenses

```
Normal SELECT vs SoftDelete:
───────────────────────────

Scenario: Juan crea gasto id=1, luego lo elimina

┌─────────────────────────────────────────┐
│ SELECT * FROM expenses WHERE id = 1;    │
│ BEFORE DELETE:                          │
│ id | user_id | amount | deleted_at      │
│ ───┼─────────┼────────┼──────────       │
│ 1  | 1       | 450.80 | NULL ✓         │
└─────────────────────────────────────────┘

Juan clicks DELETE
           ↓

┌─────────────────────────────────────────┐
│ UPDATE expenses                         │
│ SET deleted_at = NOW()                  │
│ WHERE id = 1;                           │
└─────────────────────────────────────────┘

           ↓

┌─────────────────────────────────────────┐
│ SELECT * FROM expenses WHERE id = 1;    │
│ AFTER DELETE (without withTrashed):     │
│ (0 rows) ✗ - Gasto no visible           │
│                                         │
│ BUT in DB (raw query):                  │
│ id | user_id | amount | deleted_at      │
│ ───┼─────────┼────────┼──────────       │
│ 1  | 1       | 450.80 | 2026-03-06...✓ │
└─────────────────────────────────────────┘

Juan clicks RESTORE
           ↓

┌─────────────────────────────────────────┐
│ UPDATE expenses                         │
│ SET deleted_at = NULL                   │
│ WHERE id = 1;                           │
└─────────────────────────────────────────┘

           ↓

┌─────────────────────────────────────────┐
│ SELECT * FROM expenses WHERE id = 1;    │
│ AFTER RESTORE:                          │
│ id | user_id | amount | deleted_at      │
│ ───┼─────────┼────────┼──────────       │
│ 1  | 1       | 450.80 | NULL ✓         │
└─────────────────────────────────────────┘


Laravel Methods:
────────────────
$expense = Expense::find(1);           // Normal query - exclude deleted
$expense = Expense::withTrashed()->find(1);  // Include deleted
$expense = Expense::onlyTrashed()->find(1);  // Only deleted
$expense->delete();                    // Soft delete (delete_at = NOW())
$expense->restore();                   // Restore (delete_at = NULL)
$expense->forceDelete();               // Permanently delete
```

---

## Diagrama: Estado de Compartición de Gastos

```
┌─────────────────────────────────────────────────────────────────┐
│              ESTADOS DE SHARED_EXPENSE                          │
└─────────────────────────────────────────────────────────────────┘

                           START (Created)
                                 │
                                 ▼
                    ┌────────────────────────┐
                    │  PENDING               │
                    │  (Waiting for other    │
                    │   user acknowledgement)│
                    └────────────────────────┘
                      △                  │
                      │                  │ User recognizes
                      │                  │ they owe money
                      │                  ▼
                    ┌────────────────────────┐
                    │  ACKNOWLEDGED          │
                    │  (User confirmed they  │
                    │   owe money)           │
                    └────────────────────────┘
                              │
                 ┌────────────┼────────────┐
                 │            │            │
         Pays    │            │  Disputes  │
                 ▼            ▼            ▼
            ┌────────┐  ┌──────────────┐
            │  PAID  │  │  REJECTED    │
            │        │  │              │
            │ (Done) │  │ (No longer   │
            │        │  │  owes money) │
            └────────┘  └──────────────┘


Database ENUM Values:
─────────────────────
pending
acknowledged
paid
rejected

```

---

## Diagrama: Estado de Sincronización

```
┌─────────────────────────────────────────────────────────────────┐
│              ESTADOS DE SYNC_LOG                                │
└─────────────────────────────────────────────────────────────────┘

TYPE: acknowledgement
──────────────────────────

START (Log created when user recognizes)
  │
  └─→ pending
       │
       └─→ (Acknowledged automatically or by system)

TYPE: payment
──────────────────────────

START (Log created when payment made)
  │
  └─→ acknowledged  (Payment confirmed by receiver)
       │
       └─→ (Marked as complete)

TYPE: sync_request
──────────────────────────

START (Sync request initiated)
  │
  ├─→ pending (waiting for response)
  │
  └─→ acknowledged (sync completed)


Status Flow Matrix:
───────────────────
╔═══════════════╦═════════════╦══════════════╦═════════════╗
║ Type          ║ Initial     ║ Transition   ║ Final       ║
╠═══════════════╬═════════════╬══════════════╬═════════════╣
║ acknowledgement║ pending     ║ (auto)       ║ acknowledged║
║ payment       ║ acknowledged║ (immediate)  ║ acknowledged║
║ sync_request  ║ pending     ║ (if success) ║ acknowledged║
╚═══════════════╩═════════════╩══════════════╩═════════════╝

```

---

## Diagrama: Índices para Performance

```
┌─────────────────────────────────────────────────────────────────┐
│              ÍNDICES ESTRATÉGICOS                               │
└─────────────────────────────────────────────────────────────────┘

EXPENSES TABLE:
───────────────

Index: user_id
└─→ WHERE user_id = 1
    Rápido: O(log n) en lugar de O(n)

Index: (user_id, date)  [COMPOSITE]
└─→ WHERE user_id = 1 AND date BETWEEN '2026-03-01' AND '2026-03-31'
    Muy rápido: ambas condiciones en índice

Index: status
└─→ WHERE status = 'pending'
    Rápido para buscar gastos pendientes

Index: created_at
└─→ ORDER BY created_at DESC
    Rápido para ordenamientos


SHARED_EXPENSES TABLE:
──────────────────────

Index: user_id
└─→ WHERE user_id = 2
    Rápido: obtener gastos compartidos de un usuario

Index: expense_id
└─→ WHERE expense_id = 1
    Rápido: verificar con quién se compartió un gasto


SYNC_LOGS TABLE:
────────────────

Index: (from_user_id, to_user_id)  [COMPOSITE]
└─→ WHERE from_user_id = 2 AND to_user_id = 1
    Muy rápido: historia de transacciones entre dos usuarios

Index: status
└─→ WHERE status = 'pending'
    Rápido: encontrar sincronizaciones pendientes


Performance Impact:
───────────────────

WITHOUT indexes:
  Query: SELECT * FROM expenses WHERE user_id = 1 AND date > '2026-03-01'
  Time: O(n) ~ 1000ms para 100,000 filas

WITH indexes:
  Query: SELECT * FROM expenses WHERE user_id = 1 AND date > '2026-03-01'
  Time: O(log n) ~ 1ms para 100,000 filas

Result: 1000x más rápido ✓

```

---

## Diagrama: Integridad Referencial

```
┌─────────────────────────────────────────────────────────────────┐
│              FOREIGN KEY CONSTRAINTS                            │
└─────────────────────────────────────────────────────────────────┘

CASCADE vs RESTRICT:
───────────────────

Scenario: Alguien intenta eliminar un usuario

IF FK is RESTRICT:
├─ User#2 (María) tiene shared_expenses
├─ Sistema: "No puedes eliminar usuario, tiene datos relacionados"
└─ Result: ✗ DELETE BLOCKED

IF FK is CASCADE:
├─ User#2 (María) tiene shared_expenses
├─ Sistema: "Eliminando usuario..."
├─ Elimina user#2
├─ Automáticamente elimina shared_expenses de María
└─ Result: ✓ DELETE OK pero datos huérfanos


Current Schema (ETAPA 1):
─────────────────────────

✓ subcategories → categories: RESTRICT
  (No puedes eliminar categoría si tiene subcategorías)

✓ expenses → users: RESTRICT
  (No puedes eliminar usuario si tiene gastos)

✓ expenses → subcategories: RESTRICT
  (No puedes eliminar subcategoría si tiene gastos)

✓ shared_expenses → expenses: RESTRICT
  (No puedes eliminar gasto compartido sin gasto)

✓ sync_logs → users: RESTRICT
  (No puedes eliminar usuario si tiene logs)


Implication:
───────────
Borrar un usuario es imposible en ETAPA 1 si tiene datos.
Esto es SEGURO pero NO práctico para producción.
En ETAPA 2, se puede implementar soft delete en Users.

```

---

## Vista de Normalización

```
┌─────────────────────────────────────────────────────────────────┐
│              NORMALIZACIÓN - 3NF (Tercera Forma Normal)         │
└─────────────────────────────────────────────────────────────────┘

1NF - First Normal Form:
────────────────────────
✓ No hay atributos multivaluados
✓ Cada celda contiene valor atómico

CUMPLE:
expenses.tags es JSON (normalmente sería problema)
RAZÓN: Los tags son metadatos, no datos transaccionales
JUSTIFICACIÓN: Flecha, facilidad de modificación sin migración


2NF - Second Normal Form:
─────────────────────────
✓ Cumple 1NF
✓ No hay dependencias parciales de clave primaria

CUMPLE:
expenses(user_id, subcategory_id, amount, ...)
- user_id determina el creador ✓
- subcategory_id determina la categoría ✓
- amount depende del gasto ✓


3NF - Third Normal Form:
────────────────────────
✓ Cumple 2NF
✓ No hay dependencias transitivas

CUMPLE:
expenses → subcategories → categories
No hay transitividad; cada FK es directo

VERIFICACIÓN:
┌─────────────────────────────────────────┐
│ expenses                                │
│ - No contiene category_id               │
│ - Obtiene categoría a través de         │
│   subcategory_id → subcategories.id     │
│   → subcategories.category_id           │
│ - CORRECTO: 3NF ✓                       │
└─────────────────────────────────────────┘

```

---

## Resumen de Complejidad de Relaciones

```
COMPLEJIDAD POR TABLA:

users
├─ HasMany expenses
├─ HasMany shared_expenses
├─ HasMany sync_logs (como from_user)
└─ HasMany sync_logs (como to_user)
Complejidad: ALTA (4 relaciones)

categories
├─ HasMany subcategories
└─ HasManyThrough expenses (vía subcategories)
Complejidad: MEDIA (2 relaciones, 1 compleja)

subcategories
├─ BelongsTo categories
├─ HasMany expenses
└─ (Implícitamente en HasManyThrough de categories)
Complejidad: MEDIA (2 relaciones)

expenses
├─ BelongsTo users
├─ BelongsTo subcategories
├─ HasMany shared_expenses
└─ Trait SoftDeletes
Complejidad: MEDIA (3 relaciones + trait especial)

shared_expenses
├─ BelongsTo expenses
└─ BelongsTo users
Complejidad: BAJA (2 relaciones, simple join)

sync_logs
├─ BelongsTo users (como from_user)
└─ BelongsTo users (como to_user)
Complejidad: MEDIA (2 relaciones al mismo modelo)


TOTAL GRAFO:
───────────
Nodos: 6 modelos
Aristas: 15 relaciones
Ciclos: Ninguno (DAG - Directed Acyclic Graph)
Profundidad máxima: 3 niveles (categories → subcategories → expenses)
```

---

## Guía de Lectura del Diagrama

**Notación Utilizada**:
- `┌─ ─ ┐` = Tabla (Entity)
- `│ FK │` = Foreign Key (relación saliente)
- `(1:N)` = Cardinalidad 1 a N
- `△` = Punta de relación (hacia tabla padre)
- `▼` = Punta de relación (hacia tabla hija)

**Cómo Leer**:
1. Empezar desde `users` (raíz)
2. Seguir las flechas `▼` para ver tablas relacionadas
3. Ver cardinalidad `(1:N)` para entender cantidad de registros
4. Las tablas con `(PK)` son puntos de entrada
5. Las tablas con `(FK)` son puntos de salida

**Análisis de Rutas**:
- users → expenses → shared_expenses
- users → shared_expenses (directo)
- users → sync_logs (bidireccional)
- categories → subcategories → expenses

