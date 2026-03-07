# Modelos Eloquent - Análisis Detallado
## Gestor de Gastos Compartidos Familiares - ETAPA 1

---

## 1. Modelo: User
**Archivo:** `app/Models/User.php`

### Propósito

El modelo User representa a los usuarios del sistema. Extiende `Authenticatable` de Laravel para soporte de autenticación nativa. Es el centro del sistema - todos los datos están ligados a usuarios.

### Código Completo

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function expenses(): HasMany {
        return $this->hasMany(Expense::class);
    }

    public function sharedExpenses(): HasMany {
        return $this->hasMany(SharedExpense::class);
    }

    public function syncLogs(): HasMany {
        return $this->hasMany(SyncLog::class, 'from_user_id');
    }

    public function totalSpentThisMonth(): float {
        return $this->expenses()
            ->byMonth(now()->month, now()->year)
            ->completed()
            ->sum('amount');
    }

    public function expensesByCategory() {
        return $this->expenses()
            ->join('subcategories', 'expenses.subcategory_id', '=', 'subcategories.id')
            ->join('categories', 'subcategories.category_id', '=', 'categories.id')
            ->groupBy('categories.id')
            ->selectRaw('categories.id, categories.name, SUM(expenses.amount) as total')
            ->get();
    }
}
```

### Attributes (Fillable)

```php
protected $fillable = [
    'name',      // string - Nombre del usuario (ej: "Juan Pérez")
    'email',     // string - Email único para login
    'password',  // string - Password hasheado (nunca plaintext)
];
```

**¿Por qué estos?**
- Solo estos campos pueden ser mass-assigned (protección contra Mass Assignment Attack)
- `remember_token` se excluye porque no debería asignarse manualmente
- `email_verified_at` se excluye para evitar que usuarios falsifiquen verificación

**¿Qué pasa si intento asignar otros campos?**
```php
User::create([
    'name' => 'Juan',
    'email' => 'juan@example.com',
    'password' => bcrypt('123456'),
    'is_admin' => true  // ❌ IGNORA - no está en $fillable
]);
// is_admin no se guarda (protección de seguridad)
```

### Hidden Attributes

```php
protected $hidden = [
    'password',        // Nunca enviar password en JSON
    'remember_token',  // Token interno de Laravel
];
```

**¿Por qué?**
```php
$user = User::first()->toArray();
// Resultado NO incluye 'password' ni 'remember_token'

// Esto es crítico para API:
return response()->json($user);  // Password NUNCA se devuelve
```

**Sin $hidden:**
```php
// ❌ INSEGURO:
$user->toJson();
// {
//   "id": 1,
//   "name": "Juan",
//   "email": "juan@example.com",
//   "password": "$2y$12$...hasheado...",  // ¡Expuesto!
//   "remember_token": "...token..."      // ¡Expuesto!
// }
```

### Type Casting

```php
protected $casts = [
    'email_verified_at' => 'datetime',  // String DB → Carbon objeto
    'password' => 'hashed',              // Automáticamente hashea en set
];
```

**¿Cómo funciona?**

```php
// Sin casting:
$user->email_verified_at;  // Devuelve string "2026-03-05 10:30:00"

// Con casting 'datetime':
$user->email_verified_at;  // Devuelve objeto Carbon
$user->email_verified_at->format('d/m/Y');  // "05/03/2026"

// password hashing:
$user->password = 'plaintext123';
// Se hashea automáticamente al guardar
// Equivale a: $user->password = Hash::make('plaintext123');
```

### Relaciones

#### 1. expenses() - HasMany

```php
public function expenses(): HasMany {
    return $this->hasMany(Expense::class);
}
```

**Qué es:**
Un usuario tiene muchos gastos (relación 1:N)

**SQL generado:**
```sql
SELECT * FROM expenses WHERE user_id = 1
```

**Cómo usar:**
```php
$user = User::find(1);
$user->expenses;              // Todos los gastos de Juan
$user->expenses()->get();     // Equivalente

// Con filtros:
$user->expenses()
    ->where('status', 'completed')
    ->get();                  // Gastos completados

// Contar:
$user->expenses()->count();   // Cuántos gastos tiene
```

#### 2. sharedExpenses() - HasMany

```php
public function sharedExpenses(): HasMany {
    return $this->hasMany(SharedExpense::class);
}
```

**Qué es:**
Un usuario tiene muchos gastos compartidos CON él (relación 1:N)

**SQL generado:**
```sql
SELECT * FROM shared_expenses WHERE user_id = 1
```

**Importante:**
- `user_id` en SharedExpense = usuario a quien se LE COMPARTE el gasto
- NO es quien lo creó, sino quien debe pagarlo

**Cómo usar:**
```php
$user = User::find(2);  // María
$user->sharedExpenses;  // Todos los gastos que le compartieron

// Gastos pendientes a María:
$user->sharedExpenses()
    ->where('status', 'pending')
    ->get();

// Cuánto debe pagar María en total:
$totalOwed = $user->sharedExpenses()
    ->where('status', 'pending')
    ->sum('share_amount');
```

#### 3. syncLogs() - HasMany (Custom FK)

```php
public function syncLogs(): HasMany {
    return $this->hasMany(SyncLog::class, 'from_user_id');
}
```

**Qué es:**
Un usuario tiene muchos logs de sincronización que EL realizó

**¿Por qué custom 'from_user_id'?**
SyncLog tiene DOS FKs a users: `from_user_id` y `to_user_id`
- `from_user_id`: Quién hizo la acción
- `to_user_id`: Quién fue afectado

```php
// Sin especificar, Laravel asumiría:
public function syncLogs(): HasMany {
    return $this->hasMany(SyncLog::class);  // Buscaría 'user_id' (no existe)
}

// Con custom FK:
public function syncLogs(): HasMany {
    return $this->hasMany(SyncLog::class, 'from_user_id');  // ✅ Correcto
}
```

**Cómo usar:**
```php
$user = User::find(1);  // Juan
$user->syncLogs;        // Acciones que Juan realizó

// Acciones de creación de Juan:
$user->syncLogs()
    ->where('action', 'created')
    ->get();

// ¿Qué hizo Juan el 5 de Marzo?
$user->syncLogs()
    ->whereDate('created_at', '2026-03-05')
    ->get();
```

### Métodos

#### totalSpentThisMonth()

```php
public function totalSpentThisMonth(): float {
    return $this->expenses()
        ->byMonth(now()->month, now()->year)
        ->completed()
        ->sum('amount');
}
```

**Explicación línea por línea:**

```php
$this->expenses()                              // Obtiene el builder de gastos del usuario
    ->byMonth(now()->month, now()->year)      // Filtra por mes/año actual (scope)
    ->completed()                              // Solo gastos completados (scope)
    ->sum('amount');                          // Suma todos los amounts
```

**SQL generado:**
```sql
SELECT SUM(expenses.amount) as aggregate
FROM expenses
WHERE expenses.user_id = 1
  AND YEAR(expenses.date) = 2026
  AND MONTH(expenses.date) = 3
  AND expenses.status = 'completed';
```

**Cómo usar:**
```php
$user = User::find(1);
$spent = $user->totalSpentThisMonth();  // Devuelve float: 1250.50

// Si no hay gastos:
$spent = $user->totalSpentThisMonth();  // Devuelve: 0
```

**¿Por qué retorna float?**
```php
// sum() en Laravel devuelve:
// - float/int si encuentra registros
// - null si no encuentra registros
// - Cast a float es seguro para operaciones matemáticas
```

#### expensesByCategory()

```php
public function expensesByCategory() {
    return $this->expenses()
        ->join('subcategories', 'expenses.subcategory_id', '=', 'subcategories.id')
        ->join('categories', 'subcategories.category_id', '=', 'categories.id')
        ->groupBy('categories.id')
        ->selectRaw('categories.id, categories.name, SUM(expenses.amount) as total')
        ->get();
}
```

**Explicación línea por línea:**

```php
$this->expenses()  // Comienza con gastos del usuario

// Primera relación: gasto → subcategoría
->join('subcategories', 
       'expenses.subcategory_id', '=', 'subcategories.id')

// Segunda relación: subcategoría → categoría
->join('categories', 
       'subcategories.category_id', '=', 'categories.id')

// Agrupa por categoría
->groupBy('categories.id')

// Selecciona: ID, nombre, y suma por categoría
->selectRaw('categories.id, categories.name, SUM(expenses.amount) as total')

// Ejecuta y devuelve Collection
->get();
```

**SQL generado:**
```sql
SELECT categories.id, categories.name, SUM(expenses.amount) as total
FROM expenses
INNER JOIN subcategories ON expenses.subcategory_id = subcategories.id
INNER JOIN categories ON subcategories.category_id = categories.id
WHERE expenses.user_id = 1
GROUP BY categories.id;
```

**Cómo usar:**
```php
$user = User::find(1);
$byCategory = $user->expensesByCategory();

// Resultado:
[
    {
        'id': 1,
        'name': 'Comida',
        'total': '850.50'
    },
    {
        'id': 2,
        'name': 'Ropa',
        'total': '450.00'
    },
    {
        'id': 4,
        'name': 'Salidas',
        'total': '200.00'
    }
]

// Para iterar:
foreach ($byCategory as $category) {
    echo $category->name . ': $' . $category->total;
}
// Output:
// Comida: $850.50
// Ropa: $450.00
// Salidas: $200.00
```

**¿Por qué selectRaw?**
```php
// selectRaw permite SQL puro dentro de Eloquent
// Necesario porque SUM(expenses.amount) no es un campo que exista en DB

// Alternativa sin selectRaw:
->select('categories.id', 'categories.name')
->get();
// ❌ Falta el SUM, no funciona con GROUP BY

// Con selectRaw:
->selectRaw('categories.id, categories.name, SUM(expenses.amount) as total')
->get();
// ✅ Correcto, permite la agregación
```

---

## 2. Modelo: Category
**Archivo:** `app/Models/Category.php`

### Propósito

El modelo Category representa categorías de gastos (Comida, Ropa, etc.). Es una tabla maestra que organiza la taxonomía de gastos.

### Código Completo

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'icon', 'description', 'active'];

    public function subcategories(): HasMany {
        return $this->hasMany(Subcategory::class);
    }

    public function expenses() {
        return $this->hasManyThrough(Expense::class, Subcategory::class);
    }

    public function scopeActive(Builder $query): Builder {
        return $query->where('active', true);
    }
}
```

### Attributes (Fillable)

```php
protected $fillable = [
    'name',         // string - Nombre único: "Comida", "Ropa"
    'icon',         // string nullable - Emoji: "🍽️", "👕"
    'description',  // text nullable - Descripción: "Gastos relacionados con alimentación"
    'active',       // boolean - Si está activa (default true)
];
```

**Ejemplo:**
```php
$category = Category::create([
    'name' => 'Comida',
    'icon' => '🍽️',
    'description' => 'Gastos relacionados con alimentación',
    'active' => true
]);
// Se guarda en DB
```

### Relaciones

#### 1. subcategories() - HasMany

```php
public function subcategories(): HasMany {
    return $this->hasMany(Subcategory::class);
}
```

**Qué es:**
Una categoría tiene muchas subcategorías

**SQL generado:**
```sql
SELECT * FROM subcategories WHERE category_id = 1
```

**Cómo usar:**
```php
$category = Category::find(1);  // Comida
$subs = $category->subcategories;

// Resultado:
[
    { id: 1, name: 'Carnicería', icon: '🥩' },
    { id: 2, name: 'Verdulería', icon: '🥬' },
    { id: 3, name: 'Kiosko', icon: '🛒' },
    { id: 4, name: 'Supermercado', icon: '🏪' },
    { id: 5, name: 'Restaurante', icon: '🍴' },
    { id: 6, name: 'Delivery', icon: '🚚' }
]
```

#### 2. expenses() - HasManyThrough

```php
public function expenses() {
    return $this->hasManyThrough(Expense::class, Subcategory::class);
}
```

**Qué es:**
Una categoría tiene muchos gastos (a través de subcategorías)

**¿Por qué?**
```
Category "Comida"
    └─ Subcategory "Carnicería"
        └─ Expense: $100 (compra de carne)
    └─ Subcategory "Verdulería"
        └─ Expense: $50 (compra de verduras)

Category.expenses() devuelve AMBOS gastos
```

**SQL generado:**
```sql
SELECT expenses.*
FROM expenses
INNER JOIN subcategories ON expenses.subcategory_id = subcategories.id
WHERE subcategories.category_id = 1;
```

**Cómo usar:**
```php
$category = Category::find(1);  // Comida
$allFoodExpenses = $category->expenses;

// Total gastado en Comida:
$total = $category->expenses()->sum('amount');  // 1250.50

// Comida este mes:
$thisMonth = $category->expenses()
    ->byMonth(now()->month, now()->year)
    ->sum('amount');  // 350.00
```

**Ventaja de HasManyThrough:**
```php
// Sin HasManyThrough (manual):
$expenses = Expense::whereIn('subcategory_id',
    $category->subcategories()->pluck('id')
)->get();

// Con HasManyThrough (elegante):
$expenses = $category->expenses;
// ✅ Mucho más limpio y legible
```

### Scopes

#### scopeActive()

```php
public function scopeActive(Builder $query): Builder {
    return $query->where('active', true);
}
```

**Qué es:**
Un scope es un método de query reutilizable

**SQL generado:**
```sql
SELECT * FROM categories WHERE active = 1;
```

**Cómo usar:**
```php
// Sin scope (verboso):
$active = Category::where('active', true)->get();

// Con scope (limpio):
$active = Category::active()->get();

// Combinable con otros filters:
$active = Category::active()
    ->where('name', 'like', '%Comida%')
    ->get();

// En relaciones:
$user = User::find(1);
$user->expenses()
    ->join('subcategories', 'expenses.subcategory_id', '=', 'subcategories.id')
    ->whereHas('subcategory.category', function ($q) {
        $q->active();  // Usa el scope
    })
    ->get();
```

---

## 3. Modelo: Subcategory
**Archivo:** `app/Models/Subcategory.php`

### Propósito

El modelo Subcategory representa subcategorías de gastos. Es el nivel de granularidad donde se asocian los gastos reales.

### Código Completo

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subcategory extends Model
{
    use HasFactory;

    protected $fillable = ['category_id', 'name', 'icon', 'description', 'active'];

    public function category(): BelongsTo {
        return $this->belongsTo(Category::class);
    }

    public function expenses(): HasMany {
        return $this->hasMany(Expense::class);
    }

    public function scopeActive(Builder $query): Builder {
        return $query->where('active', true);
    }
}
```

### Attributes (Fillable)

```php
protected $fillable = [
    'category_id',  // bigint - FK a categoría padre
    'name',         // string - Nombre: "Carnicería", "Verdulería"
    'icon',         // string nullable - Emoji específico
    'description',  // text nullable - Descripción
    'active',       // boolean - Si está activa
];
```

### Relaciones

#### 1. category() - BelongsTo

```php
public function category(): BelongsTo {
    return $this->belongsTo(Category::class);
}
```

**Qué es:**
Una subcategoría pertenece a una categoría

**SQL generado:**
```sql
SELECT * FROM categories WHERE id = (SELECT category_id FROM subcategories WHERE id = 1)
```

**Cómo usar:**
```php
$subcat = Subcategory::find(1);  // Carnicería
$category = $subcat->category;   // Comida

echo $category->name;  // "Comida"
echo $category->icon;  // "🍽️"

// Acceso en cascada:
$expense = Expense::find(1);
$expense->subcategory->category->name;  // "Comida"
```

#### 2. expenses() - HasMany

```php
public function expenses(): HasMany {
    return $this->hasMany(Expense::class);
}
```

**Qué es:**
Una subcategoría tiene muchos gastos

**Cómo usar:**
```php
$subcat = Subcategory::find(1);  // Carnicería
$carneExpenses = $subcat->expenses;

// Gastos completados en Carnicería:
$completed = $subcat->expenses()
    ->where('status', 'completed')
    ->get();

// Total de gastos en Carnicería:
$total = $subcat->expenses()->sum('amount');
```

---

## 4. Modelo: Expense
**Archivo:** `app/Models/Expense.php`

### Propósito

El modelo Expense representa los gastos reales del sistema. Es donde se registran todos los movimientos de dinero.

### Código Completo

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Expense extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['user_id', 'subcategory_id', 'amount', 'description', 'date', 'status', 'receipt_url', 'payment_method', 'tags'];
    protected $casts = ['tags' => 'json', 'date' => 'datetime'];

    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }

    public function subcategory(): BelongsTo {
        return $this->belongsTo(Subcategory::class);
    }

    public function sharedExpenses(): HasMany {
        return $this->hasMany(SharedExpense::class);
    }

    public function scopeByUser(Builder $query, int $userId): Builder {
        return $query->where('user_id', $userId);
    }

    public function scopeByMonth(Builder $query, int $month, int $year): Builder {
        return $query->whereYear('date', $year)->whereMonth('date', $month);
    }

    public function scopeByDateRange(Builder $query, $startDate, $endDate): Builder {
        return $query->whereBetween('date', [$startDate, $endDate]);
    }

    public function scopeCompleted(Builder $query): Builder {
        return $query->where('status', 'completed');
    }

    public function shareWith(User $user, float $amount, ?float $percentage = null, string $splitType = 'amount'): SharedExpense {
        return $this->sharedExpenses()->create([
            'user_id' => $user->id,
            'share_amount' => $amount,
            'share_percentage' => $percentage,
            'split_type' => $splitType,
        ]);
    }
}
```

### Attributes (Fillable)

```php
protected $fillable = [
    'user_id',          // bigint FK - quién registró el gasto
    'subcategory_id',   // bigint FK - categorización
    'amount',           // decimal - monto exacto
    'description',      // string nullable - qué fue
    'date',             // datetime - cuándo ocurrió
    'status',           // enum - estado (pending/completed/disputed)
    'receipt_url',      // string nullable - URL del recibo
    'payment_method',   // string nullable - Cash/Card/Bank
    'tags',             // json nullable - tags arbitrarias
];
```

### Type Casting

```php
protected $casts = [
    'tags' => 'json',       // STRING en DB → ARRAY en PHP
    'date' => 'datetime',   // STRING en DB → Carbon en PHP
];
```

**Ejemplo:**
```php
$expense = Expense::create([
    'amount' => 250.50,
    'date' => '2026-03-05 10:30:00',
    'tags' => ['urgente', 'compartido']
]);

// En DB se guarda como:
// amount: "250.50" (DECIMAL)
// date: "2026-03-05 10:30:00" (DATETIME)
// tags: '["urgente","compartido"]' (JSON STRING)

// Al recuperar:
$expense->amount;      // float: 250.50
$expense->date;        // Carbon object
$expense->tags;        // array: ['urgente', 'compartido']

// Actualizar tags:
$expense->tags = array_merge($expense->tags, ['nuevo']);
$expense->save();
```

### SoftDeletes

```php
use SoftDeletes;
```

**Qué es:**
No elimina realmente, solo marca como eliminado

**Comportamiento:**
```php
$expense = Expense::find(1);
$expense->delete();

// Ahora deleted_at tiene un timestamp
// Pero el registro sigue en DB

// Por defecto, queries no incluyen eliminados:
Expense::all();  // NO incluye el eliminado

// Para incluir eliminados:
Expense::withTrashed()->all();  // Sí incluye

// Solo eliminados:
Expense::onlyTrashed()->all();

// Restaurar:
$expense->restore();

// Eliminación permanente:
$expense->forceDelete();
```

**¿Por qué SoftDeletes?**
```php
✅ Auditoría: Puedes ver qué se eliminó y cuándo
✅ Recuperación: Usuario puede "deshacer" accidentales
✅ Integridad: SharedExpenses pueden referenciar gastos eliminados
✅ Análisis: Datos históricos permanecen para reportes
```

### Relaciones

#### 1. user() - BelongsTo

```php
public function user(): BelongsTo {
    return $this->belongsTo(User::class);
}
```

**Qué es:**
Un gasto pertenece a un usuario (quien lo registró)

**Cómo usar:**
```php
$expense = Expense::find(1);
$user = $expense->user;  // Acceso a usuario que lo creó

echo $user->name;        // "Juan Pérez"
echo $user->email;       // "juan@example.com"
```

#### 2. subcategory() - BelongsTo

```php
public function subcategory(): BelongsTo {
    return $this->belongsTo(Subcategory::class);
}
```

**Qué es:**
Un gasto pertenece a una subcategoría

**Cómo usar:**
```php
$expense = Expense::find(1);
$subcat = $expense->subcategory;

echo $subcat->name;           // "Carnicería"
echo $subcat->category->name; // "Comida" (cascada)
```

#### 3. sharedExpenses() - HasMany

```php
public function sharedExpenses(): HasMany {
    return $this->hasMany(SharedExpense::class);
}
```

**Qué es:**
Un gasto puede ser compartido con múltiples usuarios

**Cómo usar:**
```php
$expense = Expense::find(1);
$shares = $expense->sharedExpenses;

// Cuántas personas lo comparten?
$expense->sharedExpenses()->count();  // 2

// Quiénes deben pagarlo?
foreach ($expense->sharedExpenses as $share) {
    echo $share->sharedWithUser->name;  // "María"
}

// Total compartido:
$totalShared = $expense->sharedExpenses()
    ->sum('share_amount');  // 150.00
```

### Scopes (Query Builders Reutilizables)

#### scopeByUser()

```php
public function scopeByUser(Builder $query, int $userId): Builder {
    return $query->where('user_id', $userId);
}
```

**SQL:** `WHERE user_id = ?`

**Cómo usar:**
```php
// Sin scope:
Expense::where('user_id', 1)->get();

// Con scope (más limpio):
Expense::byUser(1)->get();

// Combinable:
Expense::byUser(1)->byMonth(3, 2026)->get();
```

#### scopeByMonth()

```php
public function scopeByMonth(Builder $query, int $month, int $year): Builder {
    return $query->whereYear('date', $year)->whereMonth('date', $month);
}
```

**SQL:** `WHERE YEAR(date) = ? AND MONTH(date) = ?`

**Cómo usar:**
```php
// Gastos de Marzo 2026:
Expense::byMonth(3, 2026)->get();

// Gastos de Juan en Marzo 2026:
Expense::byUser(1)->byMonth(3, 2026)->get();

// Total de Marzo:
$total = Expense::byMonth(3, 2026)->sum('amount');  // 1250.50
```

#### scopeByDateRange()

```php
public function scopeByDateRange(Builder $query, $startDate, $endDate): Builder {
    return $query->whereBetween('date', [$startDate, $endDate]);
}
```

**SQL:** `WHERE date BETWEEN ? AND ?`

**Cómo usar:**
```php
// Últimos 7 días:
Expense::byDateRange(
    now()->subDays(7),
    now()
)->get();

// Entre dos fechas específicas:
Expense::byDateRange('2026-03-01', '2026-03-31')->get();
```

#### scopeCompleted()

```php
public function scopeCompleted(Builder $query): Builder {
    return $query->where('status', 'completed');
}
```

**SQL:** `WHERE status = 'completed'`

**Cómo usar:**
```php
// Gastos completados:
Expense::completed()->get();

// Gastos de Juan completados este mes:
Expense::byUser(1)
    ->byMonth(3, 2026)
    ->completed()
    ->get();

// Total que Juan realmente gastó (completado):
$realSpent = Expense::byUser(1)
    ->completed()
    ->sum('amount');
```

### Métodos

#### shareWith()

```php
public function shareWith(
    User $user, 
    float $amount, 
    ?float $percentage = null, 
    string $splitType = 'amount'
): SharedExpense {
    return $this->sharedExpenses()->create([
        'user_id' => $user->id,
        'share_amount' => $amount,
        'share_percentage' => $percentage,
        'split_type' => $splitType,
    ]);
}
```

**Qué hace:**
Crea un registro de SharedExpense para compartir el gasto

**Parámetros:**

| Param | Tipo | ¿Qué es? |
|-------|------|---------|
| `$user` | User | Usuario a quien compartir |
| `$amount` | float | Monto a pagar (si splitType='amount') |
| `$percentage` | float\|null | Porcentaje (si splitType='percentage') |
| `$splitType` | string | 'amount' o 'percentage' |

**Cómo usar:**

```php
$expense = Expense::find(1);  // Gasto de 300
$maria = User::find(2);

// Compartir 150 con María (split por monto)
$share1 = $expense->shareWith($maria, 150, splitType: 'amount');

// Compartir 50% del gasto con María
$share2 = $expense->shareWith($maria, 150, percentage: 50, splitType: 'percentage');

// SQL generado (primera llamada):
INSERT INTO shared_expenses 
(expense_id, user_id, share_amount, share_percentage, split_type, status)
VALUES (1, 2, 150, NULL, 'amount', 'pending');
```

**¿Por qué este método?**
```php
// Sin método (verboso):
$expense->sharedExpenses()->create([
    'user_id' => $maria->id,
    'share_amount' => 150,
    'split_type' => 'amount',
]);

// Con método (limpio y reutilizable):
$expense->shareWith($maria, 150);
```

---

## 5. Modelo: SharedExpense
**Archivo:** `app/Models/SharedExpense.php`

### Propósito

El modelo SharedExpense representa gastos que han sido compartidos entre usuarios. Es la tabla que conecta un gasto con los usuarios que deben pagarlo.

### Código Completo

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SharedExpense extends Model
{
    use HasFactory;

    protected $fillable = ['expense_id', 'user_id', 'share_amount', 'share_percentage', 'split_type', 'status', 'acknowledged_at', 'notes'];
    protected $casts = ['acknowledged_at' => 'datetime'];

    public function expense(): BelongsTo {
        return $this->belongsTo(Expense::class);
    }

    public function sharedWithUser(): BelongsTo {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scopePending(Builder $query): Builder {
        return $query->where('status', 'pending');
    }

    public function scopeAcknowledged(Builder $query): Builder {
        return $query->where('status', 'acknowledged');
    }

    public function acknowledge(): void {
        $this->update([
            'status' => 'acknowledged',
            'acknowledged_at' => now(),
        ]);
    }
}
```

### Attributes (Fillable)

```php
protected $fillable = [
    'expense_id',           // bigint FK - gasto original
    'user_id',              // bigint FK - usuario a quien se comparte
    'share_amount',         // decimal - monto a pagar
    'share_percentage',     // decimal nullable - porcentaje del gasto
    'split_type',           // enum - 'amount' o 'percentage'
    'status',               // enum - estado (pending/acknowledged/paid/rejected)
    'acknowledged_at',      // datetime nullable - cuándo se acknowledged
    'notes',                // text nullable - comentarios
];
```

### Type Casting

```php
protected $casts = [
    'acknowledged_at' => 'datetime',  // STRING → Carbon
];
```

### Relaciones

#### 1. expense() - BelongsTo

```php
public function expense(): BelongsTo {
    return $this->belongsTo(Expense::class);
}
```

**Acceso al gasto compartido:**
```php
$share = SharedExpense::find(1);
$expense = $share->expense;

echo $expense->amount;       // 300
echo $expense->description;  // "Compra en carnicería"
```

#### 2. sharedWithUser() - BelongsTo (Custom FK)

```php
public function sharedWithUser(): BelongsTo {
    return $this->belongsTo(User::class, 'user_id');
}
```

**¿Por qué custom FK?**
Sin especificar, Laravel buscaría `shared_expense_id` (no existe)

**Acceso al usuario:**
```php
$share = SharedExpense::find(1);
$user = $share->sharedWithUser;

echo $user->name;   // "María García"
echo $user->email;  // "maria@example.com"
```

### Scopes

#### scopePending()

```php
public function scopePending(Builder $query): Builder {
    return $query->where('status', 'pending');
}
```

**Cómo usar:**
```php
// Gastos compartidos pendientes:
SharedExpense::pending()->get();

// Cuánto debo aún (pendiente):
$totalOwed = SharedExpense::pending()
    ->sum('share_amount');  // 450.00
```

#### scopeAcknowledged()

```php
public function scopeAcknowledged(Builder $query): Builder {
    return $query->where('status', 'acknowledged');
}
```

**Cómo usar:**
```php
// Gastos acknowledgados:
SharedExpense::acknowledged()->get();
```

### Métodos

#### acknowledge()

```php
public function acknowledge(): void {
    $this->update([
        'status' => 'acknowledged',
        'acknowledged_at' => now(),
    ]);
}
```

**Qué hace:**
Marca un gasto compartido como reconocido/aceptado

**SQL generado:**
```sql
UPDATE shared_expenses 
SET status = 'acknowledged', acknowledged_at = NOW()
WHERE id = 1;
```

**Cómo usar:**
```php
$share = SharedExpense::find(1);

// Estado inicial: pending
echo $share->status;  // "pending"

// María confirma que debe el dinero
$share->acknowledge();

// Ahora:
echo $share->status;           // "acknowledged"
echo $share->acknowledged_at;  // Carbon object: 2026-03-05 14:30:00

// Secuencia de estados:
// pending → acknowledged → paid → (fin)
// pending → rejected (opción alternativa)
```

**Estado Transition Diagram:**
```
pending
   ├─→ acknowledged
   │      └─→ paid
   │      └─→ rejected (cambio de opinión)
   └─→ rejected (rechaza desde inicio)
```

---

## 6. Modelo: SyncLog
**Archivo:** `app/Models/SyncLog.php`

### Propósito

El modelo SyncLog es un sistema de auditoría completo. Registra TODAS las acciones en el sistema para auditoría, debugging y análisis.

### Código Completo

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SyncLog extends Model
{
    use HasFactory;

    protected $fillable = ['from_user_id', 'to_user_id', 'expense_id', 'action', 'status', 'payload', 'error_message'];
    protected $casts = ['payload' => 'json'];

    public function fromUser(): BelongsTo {
        return $this->belongsTo(User::class, 'from_user_id');
    }

    public function toUser(): BelongsTo {
        return $this->belongsTo(User::class, 'to_user_id');
    }

    public function expense(): BelongsTo {
        return $this->belongsTo(Expense::class);
    }

    public function scopePending(Builder $query): Builder {
        return $query->where('status', 'pending');
    }

    public function scopeCompleted(Builder $query): Builder {
        return $query->where('status', 'completed');
    }

    public function scopeFailed(Builder $query): Builder {
        return $query->where('status', 'failed');
    }

    public function scopeByAction(Builder $query, string $action): Builder {
        return $query->where('action', $action);
    }
}
```

### Attributes (Fillable)

```php
protected $fillable = [
    'from_user_id',    // bigint FK - quién realizó la acción
    'to_user_id',      // bigint FK - quién fue afectado
    'expense_id',      // bigint FK nullable - gasto relacionado
    'action',          // enum - created/updated/deleted/shared/acknowledged
    'status',          // enum - pending/completed/failed
    'payload',         // json nullable - datos de la acción
    'error_message',   // text nullable - si falló, por qué
];
```

### Type Casting

```php
protected $casts = [
    'payload' => 'json',  // STRING en DB → ARRAY en PHP
];
```

**Payload Examples:**

```php
// Acción: crear gasto
'payload' => [
    'user_id' => 1,
    'subcategory_id' => 1,
    'amount' => 250.50,
    'description' => 'Compra en carnicería',
    'date' => '2026-03-05',
]

// Acción: compartir gasto
'payload' => [
    'expense_id' => 1,
    'shared_with_user_id' => 2,
    'share_amount' => 150,
    'split_type' => 'amount',
]

// Acción: error
'payload' => [
    'attempted_action' => 'create_expense',
    'error_code' => 'INSUFFICIENT_BALANCE',
    'error_details' => 'User balance is insufficient',
]
```

### Relaciones (Dual FK a User)

#### 1. fromUser() - BelongsTo (Custom FK)

```php
public function fromUser(): BelongsTo {
    return $this->belongsTo(User::class, 'from_user_id');
}
```

**Quién realizó la acción:**
```php
$log = SyncLog::find(1);
$actor = $log->fromUser;  // Quién hizo algo

echo $actor->name;  // "Juan Pérez"
```

#### 2. toUser() - BelongsTo (Custom FK)

```php
public function toUser(): BelongsTo {
    return $this->belongsTo(User::class, 'to_user_id');
}
```

**Quién fue afectado:**
```php
$log = SyncLog::find(1);
$affected = $log->toUser;  // Quién fue afectado

echo $affected->name;  // "María García"

// Interpretación:
// Juan (from_user) compartió un gasto
// María (to_user) fue afectada (debe pagar)
```

#### 3. expense() - BelongsTo (Nullable)

```php
public function expense(): BelongsTo {
    return $this->belongsTo(Expense::class);
}
```

**Gasto relacionado (si aplica):**
```php
$log = SyncLog::find(1);

// Si es un log de gasto:
if ($log->expense_id) {
    $expense = $log->expense;
    echo $expense->amount;  // Acceso al gasto
}

// Algunos logs no tienen expense_id (ej: actualizar perfil)
```

### Scopes

#### scopePending()

```php
public function scopePending(Builder $query): Builder {
    return $query->where('status', 'pending');
}
```

**Cómo usar:**
```php
// Logs pendientes de procesamiento:
$pending = SyncLog::pending()->get();

// Cuántos logs esperando?
$count = SyncLog::pending()->count();
```

#### scopeCompleted()

```php
public function scopeCompleted(Builder $query): Builder {
    return $query->where('status', 'completed');
}
```

**Cómo usar:**
```php
// Acciones completadas exitosamente:
$successful = SyncLog::completed()->get();

// Acciones completadas hoy:
$today = SyncLog::completed()
    ->whereDate('created_at', now())
    ->get();
```

#### scopeFailed()

```php
public function scopeFailed(Builder $query): Builder {
    return $query->where('status', 'failed');
}
```

**Cómo usar:**
```php
// Acciones que fallaron:
$failed = SyncLog::failed()->get();

// Últimas 10 errores:
$recentErrors = SyncLog::failed()
    ->latest()
    ->limit(10)
    ->get();
```

#### scopeByAction()

```php
public function scopeByAction(Builder $query, string $action): Builder {
    return $query->where('action', $action);
}
```

**Cómo usar:**
```php
// Todos los gastos que se compartieron:
$shared = SyncLog::byAction('shared')->get();

// Cuántos gastos se crearon?
$created = SyncLog::byAction('created')->count();

// Últimas 5 acciones de delete:
$deleted = SyncLog::byAction('deleted')
    ->latest()
    ->limit(5)
    ->get();
```

---

## Comparativa de Relaciones

### Cuándo Usar Cada Tipo

| Tipo | Uso | Ejemplo |
|------|-----|---------|
| **HasMany** | Parent → Múltiples Children | User → Expenses |
| **BelongsTo** | Child → Parent (una relación) | Expense → User |
| **HasManyThrough** | Parent → Múltiples Children (a través de tabla intermedia) | Category → Expenses (vía Subcategory) |
| **BelongsToMany** | Múltiples a Múltiples (tabla pivote) | Users ↔ Roles |

```
En este proyecto:

HasMany:
  - User → Expenses (1 user, muchos gastos)
  - User → SharedExpenses (1 user, muchos compartidos)
  - Category → Subcategories (1 cat, muchas subcats)
  - Subcategory → Expenses (1 subcat, muchos gastos)
  - Expense → SharedExpenses (1 gasto, muchos compartidos)

BelongsTo:
  - Expense → User (cada gasto de un usuario)
  - Expense → Subcategory (cada gasto en una subcat)
  - Subcategory → Category (cada subcat en una cat)
  - SharedExpense → Expense (cada compartición de un gasto)
  - SharedExpense → User (cada compartición con un user)
  - SyncLog → User (from_user_id, to_user_id)
  - SyncLog → Expense

HasManyThrough:
  - Category → Expenses (a través de Subcategory)

Sin relación explícita pero aplicable:
  - User ↔ User (en SyncLog: dos FKs a users)
```

---

## Resumen de Modelos

| Modelo | Relaciones | Métodos | Propósito |
|--------|-----------|---------|----------|
| **User** | 3 HasMany | 2 custom | Usuario del sistema, root entity |
| **Category** | 1 HasMany, 1 HasManyThrough | 1 scope | Categorización top-level |
| **Subcategory** | 1 HasMany, 1 BelongsTo | 1 scope | Categorización de gastos |
| **Expense** | 2 BelongsTo, 1 HasMany | 4 scopes, 1 method | Registro de gastos |
| **SharedExpense** | 2 BelongsTo | 2 scopes, 1 method | Gastos compartidos |
| **SyncLog** | 3 BelongsTo | 4 scopes | Auditoría y tracking |

Todos los modelos siguen convenciones Laravel:
- ✅ Namespaces correctos
- ✅ Traits apropiados
- ✅ Mass assignment protegido
- ✅ Casting apropiado
- ✅ Relaciones tipo-hinted
- ✅ Scopes bien documentados
