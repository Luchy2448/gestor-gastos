# NEXT_STEPS - Vista a ETAPA 2

## Introducción

ETAPA 1 está completa ✅. La base de datos, modelos y relaciones están listos y probados.

ETAPA 2 transformará esta base en una **API REST funcional** que permita:
- Crear, leer, actualizar y eliminar gastos
- Compartir gastos entre usuarios
- Registrar pagos y sincronización
- Generar reportes

Este documento es una **vista previa** de lo que viene en ETAPA 2.

---

## Diferencia entre ETAPA 1 y ETAPA 2

### ETAPA 1 (Completada ✅)
```
✓ Base de datos con 9 migraciones
✓ 6 modelos Eloquent con 15 relaciones
✓ 7 categorías + 31 subcategorías
✓ 5 usuarios de prueba
✓ Tipos y validaciones en BD (ENUM, NOT NULL, UNIQUE, FK)
✗ SIN controllers
✗ SIN routes
✗ SIN HTTP endpoints
✗ SIN validación en application layer
```

### ETAPA 2 (Próxima)
```
✓ TODO lo de ETAPA 1 + ...
✓ 5 Controllers (ExpenseController, SharedExpenseController, etc.)
✓ Routes REST (GET, POST, PATCH, DELETE)
✓ Request validation (FormRequest)
✓ HTTP responses estructuradas
✓ Error handling
✓ Middleware (auth, etc.)
✓ Services para lógica de negocio
✓ Tests (Unit + Feature)
```

---

## Arquitectura Propuesta para ETAPA 2

### Capas de la Aplicación

```
┌─────────────────────────────────────────────────────┐
│                   HTTP CLIENTS                      │
│          (Browser, Mobile, Postman, etc.)           │
└──────────────────────┬──────────────────────────────┘
                       │ HTTP Request
                       ▼
┌─────────────────────────────────────────────────────┐
│                     ROUTES                          │
│          (API endpoints: /expenses, etc.)           │
└──────────────────────┬──────────────────────────────┘
                       │ Match + Dispatch
                       ▼
┌─────────────────────────────────────────────────────┐
│                   MIDDLEWARE                        │
│         (Auth, CORS, Rate Limit, Log, etc.)        │
└──────────────────────┬──────────────────────────────┘
                       │ Process request
                       ▼
┌─────────────────────────────────────────────────────┐
│                  CONTROLLERS                        │
│      (ExpenseController, SharedExpenseController)   │
│      - Validate input (FormRequest)                 │
│      - Call services                                │
│      - Return HTTP response                         │
└──────────────────────┬──────────────────────────────┘
                       │ Delegate business logic
                       ▼
┌─────────────────────────────────────────────────────┐
│                   SERVICES                          │
│       (ExpenseService, SyncService, etc.)           │
│      - Business logic                               │
│      - DB operations via models                     │
│      - Transaction management                       │
└──────────────────────┬──────────────────────────────┘
                       │ Use models + execute queries
                       ▼
┌─────────────────────────────────────────────────────┐
│                    MODELS                           │
│    (User, Expense, SharedExpense, SyncLog, etc.)    │
│    (Ya implementados en ETAPA 1 ✓)                  │
└──────────────────────┬──────────────────────────────┘
                       │ Query builder
                       ▼
┌─────────────────────────────────────────────────────┐
│                   DATABASE                          │
│                  (MySQL 8.0)                        │
│            (Ya con tablas de ETAPA 1 ✓)             │
└─────────────────────────────────────────────────────┘
```

---

## Componentes a Crear en ETAPA 2

### 1. Controllers (5 archivos)

#### ExpenseController
**Responsabilidad**: CRUD de gastos

**Métodos a implementar**:
```php
class ExpenseController extends Controller {
    public function index()                  // GET /expenses - Listar gastos del usuario
    public function store(StoreExpenseRequest)     // POST /expenses - Crear gasto
    public function show($id)               // GET /expenses/{id} - Ver detalle
    public function update(UpdateExpenseRequest)   // PATCH /expenses/{id} - Editar
    public function destroy($id)            // DELETE /expenses/{id} - Eliminar
}
```

**Ejemplo de `store()`**:
```php
public function store(StoreExpenseRequest $request)
{
    // Request ya validado automáticamente por FormRequest
    $expense = Expense::create([
        'user_id' => auth()->id(),
        'subcategory_id' => $request->subcategory_id,
        'amount' => $request->amount,
        'date' => $request->date,
        'description' => $request->description,
        'tags' => $request->tags,
        'status' => 'pending'
    ]);
    
    return response()->json($expense, 201);
}
```

#### SharedExpenseController
**Responsabilidad**: Compartir gastos y gestionar participantes

**Métodos**:
```php
public function shareExpense(ShareExpenseRequest)  // POST /expenses/{id}/share
public function acknowledge($id)                   // PATCH /shared-expenses/{id}/acknowledge
public function reject($id)                        // PATCH /shared-expenses/{id}/reject
public function getMyShares()                      // GET /shared-expenses - Ver gastos compartidos
```

#### PaymentController
**Responsabilidad**: Registrar pagos entre usuarios

**Métodos**:
```php
public function recordPayment(RecordPaymentRequest)  // POST /payments
public function getPaymentHistory()                  // GET /payments
public function getBalance()                         // GET /balance - Quién debe cuánto
```

#### ReportController
**Responsabilidad**: Reportes y análisis

**Métodos**:
```php
public function expensesByCategory()              // GET /reports/by-category
public function expensesByMonth()                 // GET /reports/by-month
public function expensesByUser()                  // GET /reports/by-user
public function getTotalDebts()                   // GET /reports/debts
```

#### SyncLogController
**Responsabilidad**: Auditoría y sincronización

**Métodos**:
```php
public function getSyncHistory()                  // GET /sync-logs
public function resyncWithUser($userId)          // POST /sync-logs/resync
```

---

### 2. FormRequest Validation (5 archivos)

#### StoreExpenseRequest
```php
class StoreExpenseRequest extends FormRequest {
    public function rules() {
        return [
            'subcategory_id' => 'required|exists:subcategories,id',
            'amount' => 'required|numeric|min:0.01|max:999999.99',
            'date' => 'required|date|before_or_equal:today',
            'description' => 'required|string|max:255',
            'tags' => 'nullable|array',
        ];
    }
}
```

**Por qué FormRequest**:
- Validación centralizada
- Reusable en múltiples controllers
- Autorización (can user update?)
- Limpieza de datos

#### ShareExpenseRequest
```php
class ShareExpenseRequest extends FormRequest {
    public function rules() {
        return [
            'user_ids' => 'required|array',
            'user_ids.*' => 'exists:users,id|different:' . auth()->id(),
            'split_equally' => 'boolean',
            'amounts' => 'required_if:split_equally,false|array',
        ];
    }
}
```

#### RecordPaymentRequest
```php
class RecordPaymentRequest extends FormRequest {
    public function rules() {
        return [
            'to_user_id' => 'required|exists:users,id|different:' . auth()->id(),
            'amount' => 'required|numeric|min:0.01',
            'description' => 'nullable|string|max:255',
        ];
    }
}
```

---

### 3. Services (3 archivos)

Services encapsulan lógica de negocio compleja que va más allá de un modelo.

#### ExpenseService
```php
class ExpenseService {
    /**
     * Crear un gasto con validaciones de negocio
     */
    public function createExpense(array $data): Expense {
        // Validar que la subcategoría existe
        // Crear el gasto
        // Crear audit log
        // Retornar
    }
    
    /**
     * Eliminar gasto y cascada
     */
    public function deleteExpense($expenseId): void {
        // Verificar que no está ya compartido y pagado
        // Eliminar shared expenses
        // Soft delete expense
    }
}
```

#### SyncService
```php
class SyncService {
    /**
     * Compartir un gasto con múltiples usuarios
     */
    public function shareExpense(Expense $expense, array $userIds): void {
        // Crear SharedExpense para cada usuario
        // Crear SyncLog para auditoria
        // Notificar a usuarios
    }
    
    /**
     * Calcular deudas totales
     */
    public function calculateDebts(User $user): array {
        // Para cada SharedExpense del usuario
        // Sumar montos
        // Retornar desglose
    }
}
```

#### ReportService
```php
class ReportService {
    /**
     * Gastos agrupados por categoría
     */
    public function expensesByCategory(User $user, DateRange $range): array {
        // Usar Category::expenses() HasManyThrough
        // Filtrar por rango de fechas
        // Agrupar y sumar
        // Retornar
    }
}
```

---

### 4. Routes (1 archivo)

**File**: `routes/api.php`

```php
Route::middleware('auth:sanctum')->group(function () {
    
    // Expenses CRUD
    Route::get('/expenses', [ExpenseController::class, 'index']);
    Route::post('/expenses', [ExpenseController::class, 'store']);
    Route::get('/expenses/{expense}', [ExpenseController::class, 'show']);
    Route::patch('/expenses/{expense}', [ExpenseController::class, 'update']);
    Route::delete('/expenses/{expense}', [ExpenseController::class, 'destroy']);
    
    // Sharing
    Route::post('/expenses/{expense}/share', [SharedExpenseController::class, 'shareExpense']);
    Route::get('/shared-expenses', [SharedExpenseController::class, 'getMyShares']);
    Route::patch('/shared-expenses/{shared}/acknowledge', [SharedExpenseController::class, 'acknowledge']);
    Route::patch('/shared-expenses/{shared}/reject', [SharedExpenseController::class, 'reject']);
    
    // Payments
    Route::post('/payments', [PaymentController::class, 'recordPayment']);
    Route::get('/payments', [PaymentController::class, 'getPaymentHistory']);
    Route::get('/balance', [PaymentController::class, 'getBalance']);
    
    // Reports
    Route::get('/reports/by-category', [ReportController::class, 'expensesByCategory']);
    Route::get('/reports/by-month', [ReportController::class, 'expensesByMonth']);
    Route::get('/reports/by-user', [ReportController::class, 'expensesByUser']);
    Route::get('/reports/debts', [ReportController::class, 'getTotalDebts']);
    
    // Audit
    Route::get('/sync-logs', [SyncLogController::class, 'getSyncHistory']);
    Route::post('/sync-logs/resync/{user}', [SyncLogController::class, 'resyncWithUser']);
});
```

---

### 5. Tests (Múltiples archivos)

#### Unit Tests para Modelos
```php
class ExpenseTest extends TestCase {
    public function test_expense_belongs_to_user() { }
    public function test_expense_belongs_to_subcategory() { }
    public function test_expense_soft_deletes() { }
    public function test_expense_scopes() { }
}
```

#### Feature Tests para API
```php
class ExpenseApiTest extends TestCase {
    public function test_user_can_create_expense() { }
    public function test_user_can_list_own_expenses() { }
    public function test_user_cannot_create_expense_in_future() { }
    public function test_user_cannot_delete_paid_expense() { }
}
```

---

## Plan de Implementación

### Timeline Estimado

**Semana 1**: Controllers + Validation
- [ ] Crear 5 controllers
- [ ] Crear 3 FormRequests básicas
- [ ] Testear endpoints con Postman

**Semana 2**: Services + Business Logic
- [ ] Crear 3 services
- [ ] Implementar compartir gastos
- [ ] Implementar registro de pagos

**Semana 3**: Reports + Advanced
- [ ] Reports service
- [ ] Tests completos
- [ ] Documentation

**Semana 4**: Polish + Deployment
- [ ] Error handling
- [ ] Rate limiting
- [ ] CORS
- [ ] Production deployment

### Prioridad de Implementación

**Priority 1 (Crítico)**:
1. ExpenseController - CRUD básico
2. ExpenseRequest validation
3. ExpenseService - crear/editar/eliminar

**Priority 2 (Importante)**:
1. SharedExpenseController - compartir
2. SyncService - lógica de sincronización
3. PaymentController - registrar pagos

**Priority 3 (Nice to have)**:
1. ReportController - analytics
2. Advanced queries
3. Export (CSV, PDF)

---

## Patrones y Mejores Prácticas para ETAPA 2

### 1. Controller Pattern

**Responsabilidad del Controller**:
- ✓ Recibir HTTP request
- ✓ Validar con FormRequest
- ✓ Delegar a service
- ✓ Retornar HTTP response

**NO hacer en Controller**:
- ✗ Lógica de negocio complicada
- ✗ Queries directas a BD
- ✗ Decisiones de negocio

**Ejemplo correcto**:
```php
public function shareExpense(ShareExpenseRequest $request, Expense $expense)
{
    // $request ya validada
    
    // Delegar a service
    $this->syncService->shareExpense($expense, $request->user_ids);
    
    // Retornar respuesta
    return response()->json([
        'message' => 'Gasto compartido exitosamente',
        'shared_with' => count($request->user_ids) . ' usuarios'
    ], 201);
}
```

### 2. Error Handling

**Usar HTTP status codes correctamente**:
```php
// 200 OK - Success
// 201 Created - Resource created
// 400 Bad Request - Client error in request
// 401 Unauthorized - Not authenticated
// 403 Forbidden - Authenticated but not allowed
// 404 Not Found - Resource doesn't exist
// 422 Unprocessable Entity - Validation failed
// 500 Server Error - Server issue
```

**Ejemplo**:
```php
public function show($id)
{
    $expense = Expense::find($id);
    
    if (!$expense) {
        return response()->json(['error' => 'Gasto no encontrado'], 404);
    }
    
    if ($expense->user_id !== auth()->id()) {
        return response()->json(['error' => 'No tienes permiso'], 403);
    }
    
    return response()->json($expense, 200);
}
```

### 3. Validation

**Usar FormRequest para centralizar**:
```php
class StoreExpenseRequest extends FormRequest {
    public function rules() {
        return [
            'amount' => 'required|numeric|min:0.01',
            // ...
        ];
    }
    
    public function messages() {
        return [
            'amount.required' => 'El monto es requerido',
            'amount.numeric' => 'El monto debe ser un número',
            'amount.min' => 'El monto debe ser mayor a 0',
        ];
    }
}
```

### 4. Resource Response

**Usar Resources para serializar modelos**:
```php
class ExpenseResource extends JsonResource {
    public function toArray($request) {
        return [
            'id' => $this->id,
            'amount' => (float) $this->amount,
            'date' => $this->date->format('Y-m-d'),
            'category' => $this->subcategory->category->name,
            'subcategory' => $this->subcategory->name,
            'status' => $this->status,
            'created_by' => $this->user->name,
            'links' => [
                'self' => route('expenses.show', $this->id),
            ]
        ];
    }
}
```

### 5. Transactions

**Para operaciones multi-paso, usar transacciones**:
```php
public function shareExpense(Expense $expense, array $userIds)
{
    return DB::transaction(function () use ($expense, $userIds) {
        // Paso 1: Crear SharedExpenses
        foreach ($userIds as $userId) {
            SharedExpense::create([
                'expense_id' => $expense->id,
                'user_id' => $userId,
                'status' => 'pending'
            ]);
        }
        
        // Paso 2: Crear SyncLog
        SyncLog::create([
            'from_user_id' => auth()->id(),
            'to_user_id' => null, // Broadcast a todos
            'type' => 'share',
            'status' => 'acknowledged',
            'payload' => json_encode(['users' => $userIds])
        ]);
        
        // Si algo falla, TODO se revierte
        return $expense;
    });
}
```

---

## Ejemplos de Flujo Completo

### Flujo: Crear y Compartir Gasto

**1. Cliente hace request**:
```http
POST /api/expenses
Content-Type: application/json
Authorization: Bearer {token}

{
    "subcategory_id": 1,
    "amount": 450.80,
    "date": "2026-03-05",
    "description": "Compra en Carrefour",
    "tags": ["semanal"]
}
```

**2. Framework procesa**:
- Routes: Matching `POST /expenses` → `ExpenseController@store`
- Middleware: Verificar autenticación
- FormRequest: Validar datos
- Controller: Recibir request validada

**3. ExpenseController::store() ejecuta**:
```php
public function store(StoreExpenseRequest $request)
{
    // $request ya validada automáticamente
    
    $expense = $this->expenseService->createExpense(
        $request->validated()
    );
    
    return response()->json(
        new ExpenseResource($expense),
        201
    );
}
```

**4. ExpenseService::createExpense() hace negocio**:
```php
public function createExpense(array $data): Expense
{
    return DB::transaction(function () use ($data) {
        $expense = Expense::create([
            'user_id' => auth()->id(),
            'subcategory_id' => $data['subcategory_id'],
            'amount' => $data['amount'],
            'date' => $data['date'],
            'description' => $data['description'],
            'tags' => $data['tags'],
            'status' => 'pending'
        ]);
        
        // Crear log de auditoría
        SyncLog::create([
            'from_user_id' => auth()->id(),
            'type' => 'expense_created',
            'status' => 'acknowledged',
            'payload' => json_encode(['expense_id' => $expense->id])
        ]);
        
        return $expense;
    });
}
```

**5. Base de datos actualizada**:
```sql
INSERT INTO expenses (...) VALUES (1, 1, 450.80, ...)
INSERT INTO sync_logs (...) VALUES (1, null, 'expense_created', ...)
```

**6. Framework retorna**:
```json
HTTP/1.1 201 Created
Content-Type: application/json

{
    "id": 1,
    "amount": 450.80,
    "date": "2026-03-05",
    "category": "Comida",
    "subcategory": "Supermercado",
    "status": "pending",
    "created_by": "Juan Pérez",
    "links": {
        "self": "/api/expenses/1"
    }
}
```

---

### Flujo: Compartir Gasto

**1. Request HTTP**:
```http
POST /api/expenses/1/share
Content-Type: application/json
Authorization: Bearer {token}

{
    "user_ids": [2, 3],
    "split_equally": true
}
```

**2. Controllers y Services**:
```php
// SharedExpenseController::shareExpense
public function shareExpense(ShareExpenseRequest $request, Expense $expense)
{
    $this->syncService->shareExpense($expense, $request->user_ids);
    return response()->json(['message' => 'Compartido'], 201);
}

// SyncService::shareExpense
public function shareExpense(Expense $expense, array $userIds)
{
    DB::transaction(function () use ($expense, $userIds) {
        foreach ($userIds as $userId) {
            SharedExpense::create([
                'expense_id' => $expense->id,
                'user_id' => $userId,
                'status' => 'pending'
            ]);
        }
        
        SyncLog::create([
            'from_user_id' => auth()->id(),
            'type' => 'expense_shared',
            'payload' => json_encode(['users' => $userIds, 'amount' => $expense->amount])
        ]);
    });
}
```

**3. Base de datos**:
```sql
INSERT INTO shared_expenses VALUES (1, 1, 2, 'pending', ...)
INSERT INTO shared_expenses VALUES (2, 1, 3, 'pending', ...)
INSERT INTO sync_logs VALUES (..., 'expense_shared', ...)
```

**4. Resultado**: María (user 2) ve que debe pagar $225.40 (50% de $450.80)

---

## Metricas de Éxito para ETAPA 2

### Cobertura

- [ ] 100% de endpoints tienen tests
- [ ] 80%+ de código está cubierto por tests
- [ ] 0 bugs críticos reportados

### Performance

- [ ] Listar gastos: < 200ms
- [ ] Crear gasto: < 500ms
- [ ] Compartir gasto: < 1000ms
- [ ] Reportes: < 2000ms

### Seguridad

- [ ] Authentication required en todos los endpoints
- [ ] Authorization checks por usuario
- [ ] SQL injection prevention
- [ ] CSRF protection

### Documentation

- [ ] API documentation completa
- [ ] Ejemplos de requests/responses
- [ ] Error codes documentados

---

## Riesgos y Mitigaciones

| Riesgo | Impacto | Mitigación |
|--------|---------|-----------|
| N+1 queries en reports | Lentitud | Eager loading con `with()` |
| Race conditions al compartir | Datos duplicados | Transacciones y DB locks |
| Validación insuficiente | Datos inválidos | FormRequest + BD constraints |
| Falta de tests | Bugs en producción | TDD, 80%+ cobertura |
| Relaciones circulares | Loops infinitos | Validation y rate limiting |

---

## Tecnologías Adicionales para Considerar en ETAPA 2

### Autenticación
- Laravel Sanctum (Token-based auth)
- O Laravel Passport (OAuth2)

### API Documentation
- OpenAPI/Swagger
- Postman collections

### Monitoring
- Laravel Telescope
- Sentry (error tracking)

### Caching
- Redis para reportes
- Query caching

### Queue/Jobs
- Para operaciones asincrónicas
- Email notifications

---

## Conclusión

ETAPA 1 proporcionó:
✅ Base de datos sólida con 9 migraciones
✅ 6 modelos con 15 relaciones
✅ Datos de prueba (categorías, usuarios)
✅ Documentación completa

ETAPA 2 construirá:
✅ API REST funcional
✅ Lógica de negocio en controllers/services
✅ Validación en application layer
✅ Tests completos
✅ Error handling robusto

Con la base de ETAPA 1 sólida, ETAPA 2 puede enfocarse completamente en exponer funcionalidad a través de APIs limpia y bien probada.

---

## Roadmap Futuro (ETAPA 3+)

### ETAPA 3 - Frontend
- React / Vue frontend
- Dashboard interactivo
- Gráficos de gastos

### ETAPA 4 - Mobile
- React Native app
- Sincronización push

### ETAPA 5 - Advanced
- Recurrent expenses
- Budget planning
- Notifications
- Multi-family support

---

## Referencias

- Laravel Controllers: https://laravel.com/docs/11.x/controllers
- Form Requests: https://laravel.com/docs/11.x/validation#form-request-validation
- Service Layer Pattern: [S.O.L.I.D. principles](https://en.wikipedia.org/wiki/SOLID)
- API Best Practices: https://restfulapi.net/

---

**¡ETAPA 1 está completa! 🎉**

Próxima parada: **ETAPA 2 - API REST**

