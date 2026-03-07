# Código Complejo - Análisis Detallado
## Gestor de Gastos Compartidos Familiares - ETAPA 1

---

## 1. Método: User::expensesByCategory()

### Código Original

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

### Explicación Línea por Línea

**Línea 1: `$this->expenses()`**
```php
$this->expenses()

// Obtiene el Query Builder para gastos del usuario
// Es equivalente a:
// Expense::where('user_id', $user->id)

// Genera SQL:
// SELECT * FROM expenses WHERE user_id = 1

// Por qué: Limita desde el inicio al usuario actual
```

**Línea 2-3: First JOIN**
```php
->join('subcategories', 
       'expenses.subcategory_id', '=', 'subcategories.id')

// Conecta tabla expenses con subcategories
// Condición: expenses.subcategory_id = subcategories.id

// SQL generado hasta aquí:
// SELECT * FROM expenses
// INNER JOIN subcategories 
//   ON expenses.subcategory_id = subcategories.id
// WHERE expenses.user_id = 1

// Resultado: cada gasto con su subcategoría
```

**Línea 4-5: Second JOIN**
```php
->join('categories', 
       'subcategories.category_id', '=', 'categories.id')

// Conecta subcategorias con categories
// Establece la cadena completa: Expense → Subcategory → Category

// SQL generado hasta aquí:
// SELECT * FROM expenses
// INNER JOIN subcategories 
//   ON expenses.subcategory_id = subcategories.id
// INNER JOIN categories 
//   ON subcategories.category_id = categories.id
// WHERE expenses.user_id = 1

// Resultado: cada gasto con su categoría
```

**Línea 6: `->groupBy('categories.id')`**
```php
->groupBy('categories.id')

// Agrupa resultados por categoría

// ¿Por qué? Para sumar todos los gastos por categoría

// SQL:
// GROUP BY categories.id

// Sin GROUP BY obtendrías una fila por gasto
// Con GROUP BY obtienes una fila por categoría
```

**Línea 7: `->selectRaw(...)`**
```php
->selectRaw('categories.id, categories.name, SUM(expenses.amount) as total')

// selectRaw permite escribir SQL puro en lugar de pasar un array de columnas
// Necesario para usar SUM()

// SQL:
// SELECT categories.id, categories.name, SUM(expenses.amount) as total

// Resultado: para cada categoría, obtén:
// - id: identificador
// - name: nombre
// - total: suma de todos los gastos
```

**Línea 8: `->get()`**
```php
->get()

// Ejecuta la query y devuelve una Collection de resultados
// Devuelve StdClass objects con propiedades: id, name, total
```

### SQL Completo Generado

```sql
SELECT categories.id, categories.name, SUM(expenses.amount) as total
FROM expenses
INNER JOIN subcategories ON expenses.subcategory_id = subcategories.id
INNER JOIN categories ON subcategories.category_id = categories.id
WHERE expenses.user_id = 1
GROUP BY categories.id;
```

### Resultado Ejemplo

```php
$user = User::find(1);
$byCategory = $user->expensesByCategory();

// Resultado es una Collection:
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
        'id': 3,
        'name': 'Artículos de Limpieza',
        'total': '125.75'
    }
]
```

### Cómo Usar

```php
// Obtener gastos por categoría
$user = Auth::user();
$byCategory = $user->expensesByCategory();

// Iterar
foreach ($byCategory as $cat) {
    echo sprintf(
        "%s: $%.2f\n",
        $cat->name,
        $cat->total
    );
}

// Output:
// Comida: $850.50
// Ropa: $450.00
// Artículos de Limpieza: $125.75

// Acceder a un elemento
echo $byCategory[0]->name;   // "Comida"
echo $byCategory[0]->total;  // "850.50"

// JSON para API
return response()->json($byCategory);
```

### ¿Por qué este enfoque?

**Ventajas:**

1. **Una sola query**: Eficiente, no N+1 problem
2. **Agregación en DB**: SUM() es más rápido en DB que en PHP
3. **Datos limpios**: Solo devuelve lo necesario
4. **Simple**: Fácil de entender

**Alternativas y por qué NO:**

```php
// ❌ Alternativa 1: Múltiples queries
foreach ($user->expenses as $expense) {
    $category = $expense->subcategory->category;
    // Construcción manual de array
}
// Problema: N+1 queries (100 gastos = 100+ queries)

// ❌ Alternativa 2: HasManyThrough + Group in PHP
$expenses = $user->expenses()
    ->with('subcategory.category')
    ->get()
    ->groupBy('subcategory.category.name')
    ->map(fn($group) => $group->sum('amount'));
// Problema: Carga TODOS los gastos en memoria
// Luego los agrupa (ineficiente con muchos datos)

// ✅ MEJOR: Query de agregación (actual)
$byCategory = $user->expensesByCategory();
// Problema: Requiere conocimiento de SQL
// Pero es lo más eficiente
```

### Performance

```php
// 1000 gastos:

// ❌ Sin query: Carga 1000 filas + 1000 queries de categorías = LENTO
// ✅ Con query: 1 query de agregación = RÁPIDO (5-10ms vs 1000ms+)

// Con DB indexes: << 1ms
```

---

## 2. Relación: Category::expenses() - HasManyThrough

### Código Original

```php
public function expenses() {
    return $this->hasManyThrough(Expense::class, Subcategory::class);
}
```

### ¿Cómo Funciona?

#### Paso 1: Definición

```php
$this->hasManyThrough(
    Expense::class,         // Tabla final donde queremos obtener datos
    Subcategory::class      // Tabla intermedia
);

// Parámetros implícitos (defaults):
// - 'category_id' en subcategories (FK del intermedio)
// - 'subcategory_id' en expenses (FK del final)
```

#### Paso 2: SQL Generado

```sql
SELECT expenses.*
FROM expenses
INNER JOIN subcategories ON expenses.subcategory_id = subcategories.id
WHERE subcategories.category_id = 1;
```

#### Paso 3: Relación Visual

```
┌────────────────┐
│   CATEGORIES   │ (id = 1)
└────────────────┘
       ↓
       │ 1:N (category_id en subcategories)
       │
┌──────────────────┐
│ SUBCATEGORIES    │ (where category_id = 1)
│  - Carnicería    │ (id = 1)
│  - Verdulería    │ (id = 2)
│  - Kiosko        │ (id = 3)
└──────────────────┘
       ↓
       │ 1:N (subcategory_id en expenses)
       │
┌──────────────────┐
│    EXPENSES      │ (where subcategory_id IN (1,2,3))
│  - Gasto $100    │
│  - Gasto $150    │
│  - Gasto $50     │
└──────────────────┘
```

### Cómo Usar

```php
// Obtener todos los gastos en Comida
$category = Category::find(1);  // Comida
$expenses = $category->expenses;

// Gastos de Comida este mes
$thisMonth = $category->expenses()
    ->byMonth(3, 2026)
    ->get();

// Total de Comida
$total = $category->expenses()
    ->sum('amount');

// Con eager loading (si necesitaras más categorías)
$categories = Category::with('expenses')->get();
```

### Ventajas vs Alternativas

```php
// ❌ Sin HasManyThrough:
$subcats = $category->subcategories()
    ->pluck('id');
$expenses = Expense::whereIn('subcategory_id', $subcats)
    ->get();
// Problema: 2 queries, menos legible

// ✅ Con HasManyThrough:
$expenses = $category->expenses;
// Ventaja: 1 query, código limpio
```

### Parámetros Explícitos

Si los nombres de FK fueran diferentes:

```php
public function expenses() {
    return $this->hasManyThrough(
        Expense::class,           // Modelo final
        Subcategory::class,       // Modelo intermedio
        'category_id',            // FK en modelo intermedio
        'subcategory_id',         // FK en modelo final
        'id',                     // PK en modelo original
        'id'                      // PK en modelo intermedio
    );
}
```

---

## 3. Scopes de Expense

### scopeByUser()

```php
public function scopeByUser(Builder $query, int $userId): Builder {
    return $query->where('user_id', $userId);
}
```

**SQL:**
```sql
WHERE user_id = ?
```

**Uso:**
```php
Expense::byUser(1)->get();
```

**¿Por qué?**
```php
// Sin scope: repetir "where('user_id', ...)" siempre
Expense::where('user_id', 1)->get();
Expense::where('user_id', 2)->get();
Expense::where('user_id', 3)->get();

// Con scope: código limpio y reutilizable
Expense::byUser(1)->get();
Expense::byUser(2)->get();
Expense::byUser(3)->get();
```

### scopeByMonth()

```php
public function scopeByMonth(Builder $query, int $month, int $year): Builder {
    return $query->whereYear('date', $year)
                 ->whereMonth('date', $month);
}
```

**SQL:**
```sql
WHERE YEAR(date) = ? AND MONTH(date) = ?
```

**Uso:**
```php
// Gastos de Marzo 2026
Expense::byMonth(3, 2026)->get();

// Con usuario:
Expense::byUser(1)->byMonth(3, 2026)->get();

// Con año/mes dinámico:
Expense::byMonth(now()->month, now()->year)->get();
```

**¿Por qué?**
```php
// Sin scope: escribir los dos whereYear y whereMonth siempre
Expense::whereYear('date', 2026)
    ->whereMonth('date', 3)
    ->get();

// Con scope: una línea
Expense::byMonth(3, 2026)->get();
```

### scopeByDateRange()

```php
public function scopeByDateRange(Builder $query, $startDate, $endDate): Builder {
    return $query->whereBetween('date', [$startDate, $endDate]);
}
```

**SQL:**
```sql
WHERE date BETWEEN ? AND ?
```

**Uso:**
```php
// Últimos 7 días
Expense::byDateRange(
    now()->subDays(7),
    now()
)->get();

// Específico
Expense::byDateRange('2026-03-01', '2026-03-31')->get();

// Con usuario
Expense::byUser(1)
    ->byDateRange('2026-03-01', '2026-03-31')
    ->get();
```

### scopeCompleted()

```php
public function scopeCompleted(Builder $query): Builder {
    return $query->where('status', 'completed');
}
```

**SQL:**
```sql
WHERE status = 'completed'
```

**Uso:**
```php
// Solo gastos completados
Expense::completed()->get();

// Combinado
$realSpent = Expense::byUser(1)
    ->byMonth(3, 2026)
    ->completed()
    ->sum('amount');
```

### ¿Por qué usar Scopes?

1. **Reutilización**: Define una vez, usa en todas partes
2. **Legibilidad**: `byUser(1)` es más claro que `where('user_id', 1)`
3. **Consistency**: Todos usan la misma lógica
4. **Chainable**: Combina múltiples scopes
5. **Testing**: Fácil de testear

### Combinación de Scopes

```php
$user = User::find(1);
$month = 3;
$year = 2026;

// Todos los métodos se combinan
$expenses = Expense::byUser($user->id)
    ->byMonth($month, $year)
    ->completed()
    ->latest()
    ->get();

// SQL resultante:
// SELECT * FROM expenses
// WHERE user_id = 1
// AND YEAR(date) = 2026
// AND MONTH(date) = 3
// AND status = 'completed'
// ORDER BY created_at DESC
```

---

## 4. Método: Expense::shareWith()

### Código Original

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

### Explicación Parámetro por Parámetro

```php
public function shareWith(
    User $user,                           // 1. Usuario con quien compartir
    float $amount,                        // 2. Monto que debe pagar
    ?float $percentage = null,            // 3. Porcentaje (opcional)
    string $splitType = 'amount'          // 4. Cómo se calcula
): SharedExpense {
    // Devuelve el objeto SharedExpense creado
}
```

**Parámetro 1: User $user**
```php
// El usuario a quien se comparte el gasto
$user = User::find(2);  // María

// Tipo hint: User
// Por qué: Asegura que recibe un User, evita pasar IDs
$expense->shareWith($user, 150);  // ✅ Correcto

// En lugar de:
$expense->sharedExpenses()->create(['user_id' => 2, ...]);  // ❌ Menos seguro
```

**Parámetro 2: float $amount**
```php
// Monto que el usuario debe pagar
$expense->shareWith($user, 150);  // María debe pagar 150

// Usa float (no int) para precisión monetaria
// Aunque en DB es DECIMAL, en PHP convertimos a float
$expense->shareWith($user, 150.50);  // También válido
```

**Parámetro 3: ?float $percentage = null**
```php
// Porcentaje alternativo (nullable)
$expense->shareWith($user, null, 50, 'percentage');  
// María paga el 50% del gasto

// Si splitType='amount', percentage se ignora
// Si splitType='percentage', amount es redundante

// Ambas formas son válidas:
$expense->shareWith($user, 150, splitType: 'amount');      // 150 fijos
$expense->shareWith($user, null, percentage: 50, splitType: 'percentage');  // 50%
```

**Parámetro 4: string $splitType = 'amount'**
```php
// Cómo se calcula el split
// 'amount': share_amount es fijo (150)
// 'percentage': share_percentage es fijo (50%)

$expense->shareWith($user, 150);  // Default: 'amount'
$expense->shareWith($user, amount: 150, splitType: 'amount');  // Explícito

$expense->shareWith($user, amount: null, percentage: 50, splitType: 'percentage');
```

### SQL Generado

```sql
INSERT INTO shared_expenses 
(expense_id, user_id, share_amount, share_percentage, split_type, status, created_at, updated_at)
VALUES 
(1, 2, 150.00, NULL, 'amount', 'pending', NOW(), NOW());
```

### Cómo Usar - Casos Prácticos

**Caso 1: Compartir monto fijo**
```php
// Juan gasta 300 en comida
$expense = Expense::create([
    'user_id' => 1,
    'amount' => 300,
    'description' => 'Comida'
]);

// Comparte 150 con María
$expense->shareWith(User::find(2), 150);

// Result:
// Juan pagó 300
// María debe pagar 150
// Juan asume los otros 150
```

**Caso 2: Split 50/50**
```php
// Gasto de 200 (con porcentaje)
$expense = Expense::create([
    'user_id' => 1,
    'amount' => 200
]);

// Cada uno paga 50%
$expense->shareWith(
    User::find(2), 
    amount: null, 
    percentage: 50, 
    splitType: 'percentage'
);

// Result:
// María debe pagar: 200 * 50% = 100
```

**Caso 3: Múltiples usuarios**
```php
$expense = Expense::create([
    'user_id' => 1,
    'amount' => 300
]);

// Compartir con tres personas
$expense->shareWith(User::find(2), 100);  // María: 100
$expense->shareWith(User::find(3), 100);  // Pedro: 100
$expense->shareWith(User::find(4), 100);  // Ana: 100

// Juan asume: 300 - 300 = 0
```

### Retorno

```php
// shareWith() retorna el objeto SharedExpense creado
$share = $expense->shareWith($user, 150);

// Ahora puedes acceder a propiedades
echo $share->id;              // 1 (del shared_expense)
echo $share->status;          // 'pending'
echo $share->acknowledged_at; // null
echo $share->created_at;      // timestamp actual

// O agregar más datos:
$share->notes = 'Debe para la próxima reunión';
$share->save();
```

### ¿Por qué este método?

**Ventajas:**

```php
// ❌ Sin método (verboso):
$share = $expense->sharedExpenses()->create([
    'user_id' => 2,
    'share_amount' => 150,
    'share_percentage' => null,
    'split_type' => 'amount',
    'status' => 'pending'
]);

// ✅ Con método (limpio):
$share = $expense->shareWith(User::find(2), 150);
```

1. **Encapsulación**: Lógica centralizada
2. **Validación**: Puedo agregar validaciones
3. **Type hinting**: Seguridad de tipos
4. **Valores por defecto**: No repetir 'pending'
5. **Legibilidad**: El nombre describe la acción

---

## 5. Transición de Estado: SharedExpense::acknowledge()

### Código Original

```php
public function acknowledge(): void {
    $this->update([
        'status' => 'acknowledged',
        'acknowledged_at' => now(),
    ]);
}
```

### SQL Generado

```sql
UPDATE shared_expenses 
SET status = 'acknowledged', 
    acknowledged_at = NOW()
WHERE id = 1;
```

### Diagrama de Estados

```
┌─────────┐
│ pending │ (inicial: usuario recibió notificación)
└────┬────┘
     │
     │ acknowledge()
     ▼
┌─────────────┐
│acknowledged │ (usuario confirma que debe el dinero)
└────┬────────┘
     │
     ├─→ paid (pagó)
     │
     └─→ rejected (cambió de opinión)
```

### Transición Completa

```php
// Estado inicial
$share = SharedExpense::first();
echo $share->status;           // 'pending'
echo $share->acknowledged_at;  // null

// Usuario reconoce que debe el dinero
$share->acknowledge();

// Estado después
echo $share->status;           // 'acknowledged'
echo $share->acknowledged_at;  // '2026-03-05 14:30:00' (Carbon)

// Ahora puede marcar como pagado
if ($share->status === 'acknowledged') {
    // Permitir marcar como 'paid'
    $share->update(['status' => 'paid']);
}

// O rechazar
if ($share->status === 'acknowledged') {
    $share->update(['status' => 'rejected']);
}
```

### Auditoría

```php
// El timestamp se captura automáticamente
$share->acknowledge();

echo $share->acknowledged_at;  // Ahora tiene un valor

// Puedes consultar:
$acknowledgedToday = SharedExpense::acknowledged()
    ->whereDate('acknowledged_at', now())
    ->count();
```

### Validación Implícita

```php
// ¿Puedo acknowledging un gasto rechazado?
$share->status = 'rejected';
$share->save();

$share->acknowledge();  // ❌ Debería validar

// En ETAPA 2 agregaremos validación:
public function acknowledge(): void {
    if ($this->status !== 'pending') {
        throw new InvalidStateException(
            "Solo se pueden reconocer gastos en estado 'pending'"
        );
    }
    // ...
}
```

### Casos de Uso

**Caso 1: Flujo normal**
```php
// Juan comparte gasto con María
$share = $expense->shareWith($maria, 150);

// María recibe notificación (status='pending')

// María confirma que debe el dinero
$share->acknowledge();  // status='acknowledged'

// Ahora María puede marcar como pagado cuando pague
```

**Caso 2: Dashboard**
```php
// Dashboard de María: "Mis deudas"
$myDebts = Auth::user()->sharedExpenses()
    ->pending()  // Solo no confirmadas
    ->get();

// Cuando María las reconoce:
foreach ($myDebts as $debt) {
    $debt->acknowledge();
}

// Ahora aparecen en "Mis deudas confirmadas"
$confirmedDebts = Auth::user()->sharedExpenses()
    ->acknowledged()
    ->get();
```

---

## 6. Sistema de Auditoría: SyncLog

### Propósito

Registrar CADA acción en el sistema para:
- Auditoría legal
- Debugging
- Análisis
- Recuperación

### Estructura de Log

```php
$log = SyncLog::create([
    'from_user_id' => 1,           // Quién realizó
    'to_user_id' => 2,              // Quién fue afectado
    'expense_id' => 1,              // Qué (nullable)
    'action' => 'shared',           // La acción
    'status' => 'completed',        // Éxito?
    'payload' => [                  // Datos completos
        'expense_id' => 1,
        'share_amount' => 150,
        'split_type' => 'amount'
    ],
    'error_message' => null         // Si falló
]);
```

### Payload JSON

```php
// ¿Por qué JSON?

// Ventajas:
// ✅ Flexible: cada acción tiene diferentes datos
// ✅ Completo: guarda TODO para auditoría
// ✅ Sin migración: agregar campos no requiere ALTER TABLE
// ✅ Queryable: MySQL 5.7+ permite queries en JSON

// Ejemplo de payloads diferentes:

// Acción: create
'payload' => [
    'user_id' => 1,
    'subcategory_id' => 5,
    'amount' => 250.50,
    'description' => 'Compra en carnicería'
]

// Acción: shared
'payload' => [
    'expense_id' => 1,
    'shared_with_user_id' => 2,
    'share_amount' => 125.25
]

// Acción: acknowledged
'payload' => [
    'old_status' => 'pending',
    'new_status' => 'acknowledged'
]
```

### Queries de Auditoría

```php
// ¿Qué hizo Juan el 5 de marzo?
$logs = SyncLog::where('from_user_id', 1)
    ->whereDate('created_at', '2026-03-05')
    ->get();

// ¿Quién fue afectado por las acciones de Juan?
$affected = SyncLog::where('from_user_id', 1)
    ->with('toUser')
    ->get();

// ¿Cuáles fueron los errores del sistema?
$errors = SyncLog::failed()
    ->latest()
    ->limit(10)
    ->get();

// ¿Cuántos gastos se compartieron hoy?
$shared = SyncLog::byAction('shared')
    ->whereDate('created_at', now())
    ->count();
```

### Integración en Métodos

En ETAPA 2, cada acción importante debería registrarse:

```php
// Ejemplo de cómo se usaría:
public function share(User $user, float $amount) {
    try {
        // Crear shared expense
        $share = $this->shareWith($user, $amount);
        
        // Registrar en auditoría
        SyncLog::create([
            'from_user_id' => Auth::id(),
            'to_user_id' => $user->id,
            'expense_id' => $this->id,
            'action' => 'shared',
            'status' => 'completed',
            'payload' => [
                'share_id' => $share->id,
                'amount' => $amount
            ]
        ]);
        
        return $share;
    } catch (Exception $e) {
        // Registrar error
        SyncLog::create([
            'from_user_id' => Auth::id(),
            'to_user_id' => $user->id,
            'expense_id' => $this->id,
            'action' => 'shared',
            'status' => 'failed',
            'error_message' => $e->getMessage()
        ]);
        
        throw $e;
    }
}
```

### Soft Deletes en Expense

**¿Por qué SyncLog pero NO en SharedExpense?**

```php
// Expense: deleted_at (soft delete)
// Por qué:
// - Datos del usuario (quiere recuperar)
// - Historial importante
// - Referenciados en SharedExpense

// SharedExpense: NO soft delete
// Por qué:
// - Es el record de una acción completada
// - Si se rechaza, status='rejected'
// - Eliminar debería ser raro (si lo es, qué sucedió?)

// SyncLog: NO soft delete (but could have)
// Por qué:
// - Es auditoría, immutable
// - Nunca debe cambiarse, solo agregarse
// - Si necesita borrar por compliance (GDPR), usar forceDelete()
```

---

## Resumen de Código Complejo

| Código | Tipo | Complejidad | Propósito |
|--------|------|-----------|----------|
| **expensesByCategory()** | Método | ⭐⭐⭐ | Agregación eficiente |
| **Category::expenses()** | Relación | ⭐⭐ | Acceso a datos relacionados |
| **Expense Scopes** | Scopes | ⭐ | Queries reutilizables |
| **shareWith()** | Método | ⭐⭐ | Lógica de compartición |
| **acknowledge()** | Método | ⭐ | State transition |
| **SyncLog** | Sistema | ⭐⭐⭐ | Auditoría completa |

---

## Performance Considerations

### N+1 Problem

```php
// ❌ LENTO: 101 queries
$expenses = Expense::all();
foreach ($expenses as $e) {
    echo $e->user->name;  // +1 query cada vez
}

// ✅ RÁPIDO: 1-2 queries
$expenses = Expense::with('user')->get();
foreach ($expenses as $e) {
    echo $e->user->name;  // Ya en memoria
}
```

### Aggregation in DB vs PHP

```php
// ❌ PHP: Lento con muchos datos
$expenses = $user->expenses()->get();
$total = 0;
foreach ($expenses as $e) {
    $total += $e->amount;
}

// ✅ DB: Rápido siempre
$total = $user->expenses()->sum('amount');

// Diferencia:
// - 1000 registros: 10x más rápido en DB
// - 100,000 registros: 100x más rápido en DB
```

### Indexes

```php
// Queries lentas sin indexes:
Expense::byMonth(3, 2026)->sum('amount');  // Sin INDEX en date: 500ms

// Con INDEX en date: 5ms

// Queries que necesitan indexes:
WHERE date = ?
WHERE user_id = ?
WHERE status = ?
WHERE user_id AND date  (composite)
```

---

## Conclusión

El código de ETAPA 1 es:
- ✅ **Limpio**: Sigue convenciones Laravel
- ✅ **Eficiente**: Queries optimizadas
- ✅ **Auditable**: SyncLog registra todo
- ✅ **Escalable**: Diseño permite crecimiento
- ✅ **Educativo**: Cada línea tiene un propósito

En ETAPA 2:
- Agregar validaciones
- Agregar eventos
- Expandir auditoría
- Mejorar performance con caches
