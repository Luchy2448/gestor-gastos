# Relaciones Eloquent - Análisis Completo
## Gestor de Gastos Compartidos Familiares - ETAPA 1

---

## Diagrama Entidad-Relación en ASCII

```
┌──────────────────────────────────────────────────────────────┐
│                        USERS                                 │
│  PK: id                                                       │
│  - name (string)                                              │
│  - email (string unique)                                      │
│  - password (string hashed)                                   │
│  - email_verified_at (datetime nullable)                      │
│  - remember_token (string nullable)                           │
└──────────────────────────────────────────────────────────────┘
         │                    │                    │
         │ 1:N                │ 1:N                │ 1:N
         │                    │                    │
         ▼                    ▼                    ▼
    ┌─────────────┐   ┌──────────────────┐  ┌──────────────┐
    │  EXPENSES   │   │SHAREDEXPENSES    │  │  SYNC_LOGS   │
    │  PK: id     │   │  PK: id          │  │  PK: id      │
    │  FK: user_id├──▶│  FK: user_id     │  │ FK: from_user│
    │            │   │  FK: expense_id  │  │ FK: to_user  │
    │            │   │  (pending→ack→   │  │ (audit trail)│
    │            │   │   paid→rejected) │  │              │
    └─────────────┘   └──────────────────┘  └──────────────┘
         │
         │ 1:N
         │
         ▼
    ┌──────────────────┐
    │ SUBCATEGORIES    │
    │ PK: id           │
    │ FK: category_id  │
    └──────────────────┘
         │
         │ N:1
         │
         ▼
    ┌──────────────────┐
    │  CATEGORIES      │
    │  PK: id          │
    │  (7 categorías)  │
    └──────────────────┘

Relaciones totales: 15
  - HasMany: 7
  - BelongsTo: 6
  - HasManyThrough: 1
  - ManyToMany implícita: 1 (vía SharedExpense)
```

---

## Las 15 Relaciones Explicadas

### GROUP 1: User → Expenses

#### Relación 1: User HasMany Expenses

**Definición:**
```php
// app/Models/User.php
public function expenses(): HasMany {
    return $this->hasMany(Expense::class);
}
```

**Tipo:** HasMany (1:N)

**SQL Generado:**
```sql
SELECT * FROM expenses WHERE user_id = 1;
```

**Explicación:**
Un usuario (1) puede tener muchos gastos (N)

**Cómo usar en código:**

```php
// Obtener todos los gastos del usuario
$user = User::find(1);
$expenses = $user->expenses;

// O lazy load
$expenses = $user->expenses()->get();

// Con filtros
$march_expenses = $user->expenses()
    ->byMonth(3, 2026)
    ->get();

// Contar
$count = $user->expenses()->count();

// Suma total
$total = $user->expenses()->sum('amount');
```

**Cuando NO usar:**
```php
// ❌ No hacer (N+1 query problem):
foreach ($users as $user) {
    $expenses = $user->expenses;  // Query por cada usuario
}

// ✅ Hacer (eager load):
$users = User::with('expenses')->get();
foreach ($users as $user) {
    $expenses = $user->expenses;  // Ya cargado
}
```

**Caso de uso real:**
```php
// Dashboard: "Mostrar todos mis gastos este mes"
$user = Auth::user();
$thisMonthExpenses = $user->expenses()
    ->byMonth(now()->month, now()->year)
    ->get();
```

---

### GROUP 2: User → SharedExpenses

#### Relación 2: User HasMany SharedExpenses

**Definición:**
```php
// app/Models/User.php
public function sharedExpenses(): HasMany {
    return $this->hasMany(SharedExpense::class);
}
```

**Tipo:** HasMany (1:N)

**SQL Generado:**
```sql
SELECT * FROM shared_expenses WHERE user_id = 1;
```

**Explicación:**
Un usuario (1) puede tener muchos gastos compartidos CON él (N)

**Nota importante:**
```
user_id en SharedExpense = usuario a quien se LE COMPARTE el gasto
NO es quien lo creó (ese es via expense.user_id)

Ejemplo:
- Juan (user_id=1) crea gasto de $300
- Juan comparte con María (user_id=2)

SharedExpense registro:
  expense_id: 1
  user_id: 2  ← María (quien debe pagarlo)
```

**Cómo usar:**

```php
$user = User::find(2);  // María

// Todos los gastos que le compartieron a María
$sharedWithMe = $user->sharedExpenses;

// Gastos que debo pagar (pendientes)
$myDebts = $user->sharedExpenses()
    ->where('status', 'pending')
    ->get();

// Total que debo
$totalOwed = $user->sharedExpenses()
    ->where('status', 'pending')
    ->sum('share_amount');  // $450.00

// Gastos que reconocí
$acknowledged = $user->sharedExpenses()
    ->where('status', 'acknowledged')
    ->get();
```

**Relación con Expense:**

```php
$share = SharedExpense::first();

// El gasto original
$expense = $share->expense;
echo $expense->amount;  // 300 (total)

// Lo que debo pagar
echo $share->share_amount;  // 150 (mi parte)

// Quién lo gastó
echo $expense->user->name;  // "Juan Pérez"
```

**Caso de uso real:**
```php
// Interfaz: "Mis deudas pendientes"
$currentUser = Auth::user();
$myDebts = $currentUser->sharedExpenses()
    ->pending()
    ->with('expense')  // Eager load el gasto
    ->get();

foreach ($myDebts as $debt) {
    echo sprintf(
        "Debo %.2f a %s por: %s",
        $debt->share_amount,
        $debt->expense->user->name,
        $debt->expense->description
    );
}
```

---

### GROUP 3: User → SyncLogs

#### Relación 3: User HasMany SyncLogs (Custom FK)

**Definición:**
```php
// app/Models/User.php
public function syncLogs(): HasMany {
    return $this->hasMany(SyncLog::class, 'from_user_id');
}
```

**Tipo:** HasMany (1:N) con Foreign Key custom

**SQL Generado:**
```sql
SELECT * FROM sync_logs WHERE from_user_id = 1;
```

**¿Por qué 'from_user_id'?**
```
SyncLog tiene DOS relaciones a User:
- from_user_id: Quién realizó la acción
- to_user_id: Quién fue afectado

Sin especificar el FK, Laravel asumiría 'user_id'
Especificamos 'from_user_id' para ser explícito
```

**Cómo usar:**

```php
$user = User::find(1);  // Juan

// Todas las acciones que Juan realizó
$juanActions = $user->syncLogs;

// Acciones de compartición que hizo Juan
$juanSharedExpenses = $user->syncLogs()
    ->where('action', 'shared')
    ->get();

// Errores en acciones de Juan
$juanErrors = $user->syncLogs()
    ->where('status', 'failed')
    ->get();
```

**Acceso a datos:**

```php
$log = SyncLog::first();

// Quién realizó la acción
$actor = $log->fromUser;
echo $actor->name;  // "Juan Pérez"

// Quién fue afectado
$affected = $log->toUser;
echo $affected->name;  // "María García"

// Qué fue (si es gasto)
if ($log->expense_id) {
    echo $log->expense->description;
}

// Datos completos
echo json_encode($log->payload, JSON_PRETTY_PRINT);
```

**Caso de uso real:**
```php
// Admin: "¿Qué hizo Juan hoy?"
$user = User::find(1);
$todayActions = $user->syncLogs()
    ->whereDate('created_at', now())
    ->get();

foreach ($todayActions as $action) {
    echo sprintf(
        "[%s] %s → %s (%s)",
        $action->created_at,
        $action->action,
        $action->toUser->name,
        $action->status
    );
}
```

---

### GROUP 4: Expense → User

#### Relación 4: Expense BelongsTo User

**Definición:**
```php
// app/Models/Expense.php
public function user(): BelongsTo {
    return $this->belongsTo(User::class);
}
```

**Tipo:** BelongsTo (N:1)

**SQL Generado:**
```sql
SELECT * FROM users WHERE id = (SELECT user_id FROM expenses WHERE id = 1);
```

**Explicación:**
Cada gasto pertenece a exactamente un usuario

**Cómo usar:**

```php
$expense = Expense::find(1);

// El usuario que creó el gasto
$creator = $expense->user;
echo $creator->name;  // "Juan Pérez"

// Información del creador
echo $expense->user->email;
echo $expense->user->id;
```

**Con Eager Loading:**

```php
// ❌ Sin eager load (N+1 problem)
$expenses = Expense::all();
foreach ($expenses as $expense) {
    echo $expense->user->name;  // 100 queries si hay 100 gastos
}

// ✅ Con eager load
$expenses = Expense::with('user')->get();
foreach ($expenses as $expense) {
    echo $expense->user->name;  // 2 queries total
}
```

---

### GROUP 5: Expense → Subcategory

#### Relación 5: Expense BelongsTo Subcategory

**Definición:**
```php
// app/Models/Expense.php
public function subcategory(): BelongsTo {
    return $this->belongsTo(Subcategory::class);
}
```

**Tipo:** BelongsTo (N:1)

**SQL Generado:**
```sql
SELECT * FROM subcategories WHERE id = (SELECT subcategory_id FROM expenses WHERE id = 1);
```

**Cómo usar:**

```php
$expense = Expense::find(1);

// La subcategoría del gasto
$subcat = $expense->subcategory;
echo $subcat->name;  // "Carnicería"

// Acceso en cascada
echo $expense->subcategory->category->name;  // "Comida"
```

**Categorización completa:**

```php
$expense = Expense::with('subcategory.category')->first();

echo $expense->subcategory->category->name;  // "Comida"
echo $expense->subcategory->name;            // "Carnicería"
echo $expense->amount;                       // 250.50
```

---

### GROUP 6: Expense → SharedExpenses

#### Relación 6: Expense HasMany SharedExpenses

**Definición:**
```php
// app/Models/Expense.php
public function sharedExpenses(): HasMany {
    return $this->hasMany(SharedExpense::class);
}
```

**Tipo:** HasMany (1:N)

**SQL Generado:**
```sql
SELECT * FROM shared_expenses WHERE expense_id = 1;
```

**Explicación:**
Un gasto puede ser compartido con múltiples usuarios

**Cómo usar:**

```php
$expense = Expense::find(1);  // Gasto de Juan por $300

// Cuántas personas lo comparten
echo $expense->sharedExpenses()->count();  // 2

// Quiénes deben pagarlo
foreach ($expense->sharedExpenses as $share) {
    echo $share->sharedWithUser->name;  // "María", "Pedro"
}

// Total compartido vs total del gasto
$shared = $expense->sharedExpenses()
    ->sum('share_amount');  // 250

$remaining = $expense->amount - $shared;  // 50 (asumido por Juan)
```

**Estados de compartición:**

```php
// Gastos pendientes de aprobación
$pending = $expense->sharedExpenses()
    ->where('status', 'pending')
    ->get();

// Ya reconocidos
$acknowledged = $expense->sharedExpenses()
    ->where('status', 'acknowledged')
    ->get();

// Pagados
$paid = $expense->sharedExpenses()
    ->where('status', 'paid')
    ->get();
```

---

### GROUP 7: Category → Subcategories

#### Relación 7: Category HasMany Subcategories

**Definición:**
```php
// app/Models/Category.php
public function subcategories(): HasMany {
    return $this->hasMany(Subcategory::class);
}
```

**Tipo:** HasMany (1:N)

**SQL Generado:**
```sql
SELECT * FROM subcategories WHERE category_id = 1;
```

**Cómo usar:**

```php
$category = Category::find(1);  // Comida

// Todas las subcategorías
$subcat = $category->subcategories;

// Resultado:
[
    { id: 1, name: 'Carnicería', icon: '🥩' },
    { id: 2, name: 'Verdulería', icon: '🥬' },
    { id: 3, name: 'Kiosko', icon: '🛒' },
    { id: 4, name: 'Supermercado', icon: '🏪' },
    { id: 5, name: 'Restaurante', icon: '🍴' },
    { id: 6, name: 'Delivery', icon: '🚚' }
]

// Subcategorías activas
$active = $category->subcategories()
    ->active()
    ->get();
```

**Caso de uso real:**
```php
// UI: Dropdown de subcategorías al seleccionar categoría
$category = Category::find($request->category_id);
$subcategories = $category->subcategories()
    ->active()
    ->get();

return response()->json($subcategories);
```

---

### GROUP 8: Category → Expenses (HasManyThrough)

#### Relación 8: Category HasManyThrough Expenses

**Definición:**
```php
// app/Models/Category.php
public function expenses() {
    return $this->hasManyThrough(Expense::class, Subcategory::class);
}
```

**Tipo:** HasManyThrough (1:N:N)

**SQL Generado:**
```sql
SELECT expenses.*
FROM expenses
INNER JOIN subcategories ON expenses.subcategory_id = subcategories.id
WHERE subcategories.category_id = 1;
```

**Explicación:**
Una categoría tiene muchos gastos a TRAVÉS de subcategorías

```
Categoría "Comida" (1)
  ├─ Subcategoría "Carnicería" (N)
  │   ├─ Gasto $100
  │   └─ Gasto $150
  └─ Subcategoría "Verdulería" (N)
      ├─ Gasto $50
      └─ Gasto $75

Category.expenses() devuelve TODOS los 4 gastos
```

**Cómo usar:**

```php
$category = Category::find(1);  // Comida

// TODOS los gastos en Comida (cualquier subcategoría)
$allFoodExpenses = $category->expenses;

// Total gastado en Comida
$totalSpent = $category->expenses()->sum('amount');  // 375.00

// Comida este mes
$thisMonth = $category->expenses()
    ->byMonth(3, 2026)
    ->sum('amount');

// Gastos completados en Comida
$completed = $category->expenses()
    ->completed()
    ->get();
```

**Ventaja vs Alternativa:**

```php
// ❌ Sin HasManyThrough (tedioso):
$subcats = $category->subcategories()->pluck('id');
$expenses = Expense::whereIn('subcategory_id', $subcats)->get();

// ✅ Con HasManyThrough (elegante):
$expenses = $category->expenses;
```

**Parámetros de HasManyThrough:**
```php
$this->hasManyThrough(
    Expense::class,         // Tabla final
    Subcategory::class,     // Tabla intermedia
    'category_id',          // FK en tabla intermedia (opcional)
    'subcategory_id'        // FK en tabla final (opcional)
);
```

---

### GROUP 9: Subcategory → Category

#### Relación 9: Subcategory BelongsTo Category

**Definición:**
```php
// app/Models/Subcategory.php
public function category(): BelongsTo {
    return $this->belongsTo(Category::class);
}
```

**Tipo:** BelongsTo (N:1)

**SQL Generado:**
```sql
SELECT * FROM categories WHERE id = (SELECT category_id FROM subcategories WHERE id = 1);
```

**Cómo usar:**

```php
$subcat = Subcategory::find(1);  // Carnicería

// Su categoría
$category = $subcat->category;
echo $category->name;  // "Comida"
```

---

### GROUP 10: Subcategory → Expenses

#### Relación 10: Subcategory HasMany Expenses

**Definición:**
```php
// app/Models/Subcategory.php
public function expenses(): HasMany {
    return $this->hasMany(Expense::class);
}
```

**Tipo:** HasMany (1:N)

**SQL Generado:**
```sql
SELECT * FROM expenses WHERE subcategory_id = 1;
```

**Cómo usar:**

```php
$subcat = Subcategory::find(1);  // Carnicería

// Todos los gastos en Carnicería
$expenses = $subcat->expenses;

// Total en Carnicería
$total = $subcat->expenses()->sum('amount');
```

---

### GROUP 11: SharedExpense → Expense

#### Relación 11: SharedExpense BelongsTo Expense

**Definición:**
```php
// app/Models/SharedExpense.php
public function expense(): BelongsTo {
    return $this->belongsTo(Expense::class);
}
```

**Tipo:** BelongsTo (N:1)

**SQL Generado:**
```sql
SELECT * FROM expenses WHERE id = (SELECT expense_id FROM shared_expenses WHERE id = 1);
```

**Cómo usar:**

```php
$share = SharedExpense::find(1);

// El gasto original
$expense = $share->expense;
echo $expense->amount;       // 300 (total)
echo $expense->description;  // "Compra en carnicería"

// Quién lo gastó
echo $expense->user->name;   // "Juan Pérez"
```

---

### GROUP 12: SharedExpense → User

#### Relación 12: SharedExpense BelongsTo User

**Definición:**
```php
// app/Models/SharedExpense.php
public function sharedWithUser(): BelongsTo {
    return $this->belongsTo(User::class, 'user_id');
}
```

**Tipo:** BelongsTo (N:1) con Custom FK

**SQL Generado:**
```sql
SELECT * FROM users WHERE id = (SELECT user_id FROM shared_expenses WHERE id = 1);
```

**¿Por qué custom FK?**
Sin especificar, Laravel buscaría `shared_expense_id` (no existe)

**Cómo usar:**

```php
$share = SharedExpense::find(1);

// El usuario a quien se comparte
$user = $share->sharedWithUser;
echo $user->name;   // "María García"
echo $user->email;  // "maria@example.com"

// Cuánto debe pagar
echo $share->share_amount;  // 150
```

---

### GROUP 13 & 14: SyncLog → Users (Doble FK)

#### Relación 13: SyncLog BelongsTo fromUser

**Definición:**
```php
// app/Models/SyncLog.php
public function fromUser(): BelongsTo {
    return $this->belongsTo(User::class, 'from_user_id');
}
```

**Tipo:** BelongsTo (N:1) Custom FK

**Explicación:**
Quién realizó la acción

**Cómo usar:**

```php
$log = SyncLog::find(1);
$actor = $log->fromUser;
echo $actor->name;  // "Juan Pérez" (quien realizó)
```

#### Relación 14: SyncLog BelongsTo toUser

**Definición:**
```php
// app/Models/SyncLog.php
public function toUser(): BelongsTo {
    return $this->belongsTo(User::class, 'to_user_id');
}
```

**Tipo:** BelongsTo (N:1) Custom FK

**Explicación:**
Quién fue afectado por la acción

**Cómo usar:**

```php
$log = SyncLog::find(1);
$affected = $log->toUser;
echo $affected->name;  // "María García" (quien fue afectada)

// Interpretación del log:
// Juan (from) compartió un gasto
// María (to) fue afectada (debe pagar)
```

**Ambas relaciones en contexto:**

```php
$log = SyncLog::first();

// Log: Juan compartió gasto con María
echo sprintf(
    "%s (%s) %s → %s (%s)",
    $log->fromUser->name,      // Juan
    $log->fromUser->email,
    $log->action,              // 'shared'
    $log->toUser->name,        // María
    $log->toUser->email
);

// Output: "Juan Pérez (juan@example.com) shared → María García (maria@example.com)"
```

---

### GROUP 15: SyncLog → Expense

#### Relación 15: SyncLog BelongsTo Expense

**Definición:**
```php
// app/Models/SyncLog.php
public function expense(): BelongsTo {
    return $this->belongsTo(Expense::class);
}
```

**Tipo:** BelongsTo (N:1) Nullable

**SQL Generado:**
```sql
SELECT * FROM expenses WHERE id = (SELECT expense_id FROM sync_logs WHERE id = 1);
```

**¿Por qué nullable?**
No todos los logs están relacionados con un gasto
Ejemplo: actualizar perfil de usuario (sin gasto)

**Cómo usar:**

```php
$log = SyncLog::find(1);

// Solo si hay gasto relacionado
if ($log->expense_id) {
    $expense = $log->expense;
    echo $expense->description;
    echo $expense->amount;
}

// Acceso seguro:
$expense = $log->expense;  // null si no hay
if ($expense) {
    // Procesar
}
```

---

## La Relación Compleja: HasManyThrough

### ¿Cómo funciona?

```php
// Category.expenses() = HasManyThrough

// SQL:
SELECT expenses.*
FROM expenses
INNER JOIN subcategories ON expenses.subcategory_id = subcategories.id
WHERE subcategories.category_id = 1;
```

### Camino de relación:

```
Category (id=1)
  ↓ (category_id en subcategories)
Subcategory
  ↓ (subcategory_id en expenses)
Expense
```

### Parámetros:

```php
$this->hasManyThrough(
    Expense::class,          // 1. Modelo final
    Subcategory::class,      // 2. Modelo intermedio
    'category_id',           // 3. FK en modelo intermedio
    'subcategory_id',        // 4. FK en modelo final
    'id',                    // 5. PK en modelo original (default: id)
    'id'                     // 6. PK en modelo intermedio (default: id)
);
```

### Ventajas:

```php
// ✅ Sintaxis limpia
$category->expenses;

// ✅ Queries optimizadas
$category->expenses()
    ->where('status', 'completed')
    ->sum('amount');

// ✅ Eager loading
$categories = Category::with('expenses')->get();
```

---

## Las Dos Relaciones hacia User

### Problema: ¿Cuál es la "relación" principal?

SyncLog tiene DOS relaciones al mismo modelo:

```php
public function fromUser(): BelongsTo {
    return $this->belongsTo(User::class, 'from_user_id');
}

public function toUser(): BelongsTo {
    return $this->belongsTo(User::class, 'to_user_id');
}
```

### Solución: Custom Foreign Keys

Sin especificar:
```php
public function fromUser() {
    return $this->belongsTo(User::class);  // ❌ Busca 'user_id'
}
```

Con custom FK:
```php
public function fromUser() {
    return $this->belongsTo(User::class, 'from_user_id');  // ✅ Correcto
}
```

### Cuando usar Custom FKs:

1. **Múltiples relaciones al mismo modelo**
   - SyncLog → User (from y to)
   - SharedExpense puede tener si tuviera "created_by" y "modified_by"

2. **FK no sigue convención user_id**
   - FK es: from_user_id, to_user_id, moderator_id, etc.

3. **Usar siempre para claridad**
   ```php
   // Siempre mejor ser explícito:
   public function author(): BelongsTo {
       return $this->belongsTo(User::class, 'user_id');
   }
   
   // En lugar de solo belongsTo
   ```

---

## ManyToMany Implícita

En este proyecto NO hay relación HasMany Through (tabla pivote tradicional).

Sin embargo, existe una relación muchos-a-muchos IMPLÍCITA:

```
Users ←→ Users (a través de SharedExpense)

User A crea gasto
User B se comparte (compartición)

Si quisiéramos un método "relatedUsers()" que devuelva
todos los usuarios con los que ha tenido comparticiones:

// No está implementado en ETAPA 1, pero sería:
public function relatedUsers() {
    return $this->hasManyThrough(
        User::class,
        SharedExpense::class,
        'user_id',           // FK en shared_expenses
        'id',                // PK en users
        'id',                // PK en users
        'expense_id'         // Necesitaría lógica compleja
    );
}

// Más simple: query manual en ETAPA 2
```

---

## Matriz de Relaciones

| De | Método | A | Tipo | SQL Simple |
|----|--------|---|------|-----------|
| User | expenses() | Expense | HasMany | WHERE user_id = ? |
| User | sharedExpenses() | SharedExpense | HasMany | WHERE user_id = ? |
| User | syncLogs() | SyncLog | HasMany | WHERE from_user_id = ? |
| Expense | user() | User | BelongsTo | WHERE id = ? |
| Expense | subcategory() | Subcategory | BelongsTo | WHERE id = ? |
| Expense | sharedExpenses() | SharedExpense | HasMany | WHERE expense_id = ? |
| Category | subcategories() | Subcategory | HasMany | WHERE category_id = ? |
| Category | expenses() | Expense | HasManyThrough | JOIN + WHERE |
| Subcategory | category() | Category | BelongsTo | WHERE id = ? |
| Subcategory | expenses() | Expense | HasMany | WHERE subcategory_id = ? |
| SharedExpense | expense() | Expense | BelongsTo | WHERE id = ? |
| SharedExpense | sharedWithUser() | User | BelongsTo | WHERE id = ? |
| SyncLog | fromUser() | User | BelongsTo | WHERE id = ? |
| SyncLog | toUser() | User | BelongsTo | WHERE id = ? |
| SyncLog | expense() | Expense | BelongsTo | WHERE id = ? |

---

## Casos de Uso Prácticos

### Caso 1: "Mostrar todos mis gastos con detalles"

```php
$user = Auth::user();

$expenses = $user->expenses()
    ->with([
        'subcategory.category',
        'sharedExpenses.sharedWithUser'
    ])
    ->latest()
    ->get();

foreach ($expenses as $expense) {
    echo sprintf(
        "%s | %s → %s | $%.2f",
        $expense->date,
        $expense->subcategory->category->name,
        $expense->subcategory->name,
        $expense->amount
    );
    
    if ($expense->sharedExpenses->count()) {
        foreach ($expense->sharedExpenses as $share) {
            echo " → Compartido con " . $share->sharedWithUser->name;
        }
    }
}
```

### Caso 2: "¿Cuánto debo en total?"

```php
$user = Auth::user();

$totalOwed = $user->sharedExpenses()
    ->pending()
    ->sum('share_amount');

echo "Debes: $" . number_format($totalOwed, 2);
```

### Caso 3: "Gastos de Comida este mes"

```php
$category = Category::find(1);  // Comida

$total = $category->expenses()
    ->byMonth(3, 2026)
    ->sum('amount');

echo "Total en Comida (Marzo): $" . number_format($total, 2);
```

### Caso 4: "Auditoría: ¿Qué hizo Juan?"

```php
$user = User::find(1);

$logs = $user->syncLogs()
    ->whereDate('created_at', '2026-03-05')
    ->with(['toUser', 'expense'])
    ->get();

foreach ($logs as $log) {
    echo sprintf(
        "[%s] %s: %s → %s (%s)",
        $log->created_at,
        $log->action,
        $log->fromUser->name,
        $log->toUser->name,
        $log->status
    );
}
```

---

## N+1 Query Problem

### ¿Qué es?

Cuando haces queries en loops, generando múltiples queries innecesarias.

### Ejemplo Problema:

```php
// ❌ PROBLEMA: N+1 queries
$expenses = Expense::all();  // 1 query

foreach ($expenses as $expense) {
    echo $expense->user->name;  // +1 query POR GASTO
}

// Total: 1 + 100 = 101 queries (si hay 100 gastos)
```

### Solución: Eager Loading

```php
// ✅ CORRECTO: 2 queries total
$expenses = Expense::with('user')->get();  // 1 query para expenses, 1 para users

foreach ($expenses as $expense) {
    echo $expense->user->name;  // Ya cargado, sin query
}

// Total: 2 queries
```

### Relaciones Profundas:

```php
// ✅ Eager load múltiples niveles
$expenses = Expense::with([
    'user',
    'subcategory.category',
    'sharedExpenses.sharedWithUser'
])->get();

// Ahora todo está disponible sin queries adicionales
```

---

## Resumen: Las 15 Relaciones

```
📊 Distribución:
  - HasMany: 7 (usuarios tienen gastos, etc)
  - BelongsTo: 6 (gastos pertenecen a usuario, etc)
  - HasManyThrough: 1 (categoría tiene gastos via subcategorías)
  - Custom FKs: 5 (relaciones no convencionales)
  - Nullable: 1 (expense_id en SyncLog)
  
🎯 Propósito:
  Crear un grafo de relaciones donde cada entidad
  está correctamente relacionada con las otras,
  permitiendo navegar los datos de múltiples formas.

✅ Beneficios:
  - Código limpio y reutilizable
  - Queries optimizadas con eager loading
  - Integridad referencial automática
  - Documentación viva del modelo de datos
```
