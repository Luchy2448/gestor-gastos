# Flujo de Ejecución ETAPA 1

## Descripción General

ETAPA 1 establece la base de datos y la estructura del modelo de datos para el sistema de gestión de gastos compartidos familiares. El flujo de ejecución comprende 6 pasos principales que transforman un proyecto Laravel vacío en una aplicación con datos de prueba estructurados y relaciones complejas.

## 6 Pasos del Flujo ETAPA 1

### Paso 1: Inicialización de Base de Datos

**Objetivo**: Crear todas las tablas necesarias en la base de datos MySQL.

**Comando**:
```bash
php artisan migrate
```

**Proceso**:
1. Laravel lee todas las migraciones en `database/migrations/`
2. Ejecuta las migraciones en orden cronológico (por timestamp)
3. Crea 9 tablas en la base de datos

**Orden de Creación de Tablas**:

```
1. users (2014_10_12_000000)
   ├─ id (PK)
   ├─ name
   ├─ email (UNIQUE)
   └─ password (hashed)

2. password_reset_tokens (2014_10_12_100000) - Laravel default
   └─ Para reset de contraseña

3. sessions (2014_09_12_000000) - Laravel default
   └─ Para manejo de sesiones

4. categories (2026_03_05_210550)
   ├─ id (PK)
   ├─ name (UNIQUE)
   └─ description

5. subcategories (2026_03_05_210551)
   ├─ id (PK)
   ├─ category_id (FK → categories)
   ├─ name
   └─ description

6. expenses (2026_03_05_210552)
   ├─ id (PK)
   ├─ user_id (FK → users)
   ├─ subcategory_id (FK → subcategories)
   ├─ amount (DECIMAL 10,2)
   ├─ date
   ├─ description
   ├─ status (ENUM)
   ├─ tags (JSON)
   ├─ deleted_at (SoftDelete)
   └─ timestamps

7. shared_expenses (2026_03_05_210553)
   ├─ id (PK)
   ├─ expense_id (FK → expenses)
   ├─ user_id (FK → users)
   ├─ status (ENUM)
   └─ timestamps

8. sync_logs (2026_03_05_210554)
   ├─ id (PK)
   ├─ from_user_id (FK → users)
   ├─ to_user_id (FK → users)
   ├─ type
   ├─ status (ENUM)
   ├─ payload (JSON)
   └─ timestamps
```

**SQL Generado (ejemplo de 1 tabla)**:
```sql
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

**Por qué este orden**:
- Las tablas padre (users, categories) se crean primero
- Las tablas con FK se crean después de sus padres
- Las migraciones de Laravel se crean antes de las custom
- El timestamp asegura consistencia

---

### Paso 2: Creación de Datos Maestros (Categorías)

**Objetivo**: Poblar las 7 categorías y sus 31 subcategorías en las tablas `categories` y `subcategories`.

**Comando**:
```bash
php artisan db:seed --class=CategorySeeder
```

**Proceso**:
```php
// CategorySeeder.php - Lógica de ejecución
public function run(): void
{
    // Array maestro con estructura anidada
    $categories = [
        ['name' => 'Comida', 'subcategories' => [...]],
        ['name' => 'Ropa', 'subcategories' => [...]],
        // ... más categorías
    ];
    
    // Cada categoría:
    foreach ($categories as $categoryData) {
        // 1. Crear categoría
        $category = Category::create([
            'name' => $categoryData['name'],
            'description' => $categoryData['description']
        ]);
        
        // 2. Crear subcategorías asociadas
        foreach ($categoryData['subcategories'] as $subcategoryName) {
            Subcategory::create([
                'category_id' => $category->id,
                'name' => $subcategoryName,
                'description' => null
            ]);
        }
    }
}
```

**Datos Creados**:

| Categoría | Subcategorías | Total |
|-----------|---------------|-------|
| Comida | Supermercado, Frutas/Verduras, Carnes, Restaurante | 4 |
| Ropa | Ropa, Zapatos, Accesorios | 3 |
| Limpieza | Productos Limpieza, Higiene Personal, Papel/Desechables | 3 |
| Salidas | Cine/Entretenimiento, Viajes, Parques | 3 |
| Bazar | Utensilios, Cortinas/Alfombras, Decoración, Iluminación | 4 |
| Servicios | Internet, Electricidad, Agua, Gas, Telefonía | 5 |
| Mascotas | Comida Mascotas, Veterinario, Accesorios | 3 |
| | | **31** |

**SQL Generado (ejemplo)**:
```sql
INSERT INTO `categories` (`name`, `description`, `created_at`, `updated_at`) 
VALUES ('Comida', 'Gastos de alimentación de la familia', NOW(), NOW());

-- Luego, para cada subcategoría:
INSERT INTO `subcategories` (`category_id`, `name`, `description`, `created_at`, `updated_at`) 
VALUES (1, 'Supermercado', NULL, NOW(), NOW());
```

**State de Base de Datos Después**:
- `categories`: 7 filas
- `subcategories`: 31 filas
- `users`: Aún vacía (paso siguiente)
- `expenses`: Aún vacía
- `shared_expenses`: Aún vacía

**Por qué separar esto**:
- Los datos maestros son estáticos y nunca cambian
- Es más limpio que mezclarlos en DatabaseSeeder
- Permite reseedear solo categorías sin afectar usuarios
- Las categorías son los "pilares" del sistema

---

### Paso 3: Creación de Usuarios de Prueba

**Objetivo**: Crear 5 usuarios de prueba para desarrollo y testing.

**Comando**:
```bash
php artisan db:seed --class=UserSeeder
```

**Proceso**:
```php
// UserSeeder.php - Lógica de ejecución
public function run(): void
{
    // Paso 3a: Crear 2 usuarios nombrados (credenciales conocidas)
    User::create([
        'name' => 'Juan Pérez',
        'email' => 'juan@example.com',
        'password' => Hash::make('password123') // bcrypt
    ]);
    
    User::create([
        'name' => 'María García',
        'email' => 'maria@example.com',
        'password' => Hash::make('password123')
    ]);
    
    // Paso 3b: Crear 3 usuarios aleatorios usando factory
    User::factory(3)->create();
}
```

**Usuarios Creados**:

| ID | Nombre | Email | Contraseña |
|-----|--------|-------|-----------|
| 1 | Juan Pérez | juan@example.com | password123 |
| 2 | María García | maria@example.com | password123 |
| 3 | [Aleatorio] | [fake email] | password |
| 4 | [Aleatorio] | [fake email] | password |
| 5 | [Aleatorio] | [fake email] | password |

**Credenciales de Prueba**:
```
Usuario 1:
Email: juan@example.com
Contraseña: password123

Usuario 2:
Email: maria@example.com
Contraseña: password123

Usuarios 3-5:
Generados aleatoriamente por Faker
Contraseña por defecto: password (sin hasheado en factory)
```

**SQL Generado**:
```sql
INSERT INTO `users` (`name`, `email`, `password`, `created_at`, `updated_at`) 
VALUES (
    'Juan Pérez', 
    'juan@example.com', 
    '$2y$12$...[bcrypt hash]...', 
    NOW(), 
    NOW()
);
```

**State de Base de Datos Después**:
- `users`: 5 filas
- `categories`: 7 filas (sin cambios)
- `subcategories`: 31 filas (sin cambios)
- `expenses`: Aún vacía

**Por qué estos 5 usuarios**:
- 2 con nombres y contraseñas conocidas para login manual
- 3 aleatorios para simular múltiples usuarios del sistema
- Total de 5 permite probar compartición entre usuarios
- Naming realista (Juan Pérez, María García) para casos de uso

---

### Paso 4: Creación de Gastos (Expenses)

**Objetivo**: Generar gastos de prueba con relaciones a usuarios y subcategorías.

**Status Actual**: En ETAPA 1, este paso está **PREPARADO pero NO EJECUTADO**.

**Por qué no se ejecuta en ETAPA 1**:
- La factory `ExpenseFactory` está vacía
- Los gastos requieren lógica de negocio compleja
- Los controladores no están listos (ETAPA 2)
- El seed manual es mejor para validar flujos

**Comando (cuando esté listo en ETAPA 2)**:
```bash
php artisan db:seed --class=ExpenseSeeder
```

**Estructura de la Factory (cuando se implemente)**:
```php
// database/factories/ExpenseFactory.php (futuro)
public function definition(): array
{
    return [
        'user_id' => User::inRandomOrder()->first()->id,
        'subcategory_id' => Subcategory::inRandomOrder()->first()->id,
        'amount' => $this->faker->randomFloat(2, 10, 1000),
        'date' => $this->faker->dateTimeBetween('-30 days', 'now'),
        'description' => $this->faker->sentence(),
        'status' => $this->faker->randomElement(['pending', 'completed', 'disputed']),
        'tags' => json_encode(['test' => true])
    ];
}
```

**Por qué se pospone**:
- Debe hacerse a través de controladores (validación)
- Requiere interacción con la API
- Mejor aprender en ETAPA 2 con formularios reales
- Los seeders no son para datos complejos de negocio

---

### Paso 5: Creación de Gastos Compartidos (SharedExpenses)

**Objetivo**: Compartir gastos entre usuarios para simular relaciones familiares.

**Status Actual**: En ETAPA 1, este paso está **PREPARADO pero NO EJECUTADO**.

**Proceso (cuando se implemente)**:
```php
// Pseudocódigo - Se implementará en ETAPA 2
foreach (Expense::all() as $expense) {
    // 1. Obtener otros usuarios
    $otherUsers = User::where('id', '!=', $expense->user_id)
                       ->take(2)
                       ->get();
    
    // 2. Crear SharedExpense para cada usuario
    foreach ($otherUsers as $user) {
        SharedExpense::create([
            'expense_id' => $expense->id,
            'user_id' => $user->id,
            'status' => 'pending'
        ]);
    }
}
```

**Datos Esperados** (cuando se implemente):
- Cada gasto se comparte con 2-3 otros usuarios
- Estado inicial: `pending` (pendiente de reconocimiento)
- Simula deuda entre familiares

**Por qué se pospone**:
- Requiere gastos existentes (Paso 4)
- Mejor entender negocio primero
- Puede hacerse manualmente para probar

---

### Paso 6: Creación de Logs de Sincronización (SyncLogs)

**Objetivo**: Registrar transacciones de sincronización entre usuarios.

**Status Actual**: En ETAPA 1, este paso está **PREPARADO pero NO EJECUTADO**.

**Propósito de SyncLogs**:
- Auditoría de quién pagó a quién
- Confirmación de pagos
- Historial de transacciones
- Recuperación ante desincronización

**Estructura (cuando se implemente)**:
```php
// Pseudocódigo - Se implementará en ETAPA 2
SyncLog::create([
    'from_user_id' => 1,        // Juan pagó
    'to_user_id' => 2,          // a María
    'type' => 'payment',
    'status' => 'acknowledged',
    'payload' => json_encode([
        'amount' => 150.50,
        'concept' => 'Supermercado',
        'date' => '2026-03-05'
    ])
]);
```

**Datos Esperados**:
- 1 log por pago realizado
- Bidireccional: una persona paga, otra recibe
- Estado tracking: pending → acknowledged → paid

**Por qué se pospone**:
- Depende de SharedExpenses resueltos
- Requiere lógica de cálculo de deudas (ETAPA 2)
- Mejor implementar con API completa

---

## Flujos Específicos de Negocio

### Flujo A: Creación y Registro de Gasto

**Escenario**: Juan compra en supermercado y registra el gasto.

**Pasos**:

```
1. Acceder a aplicación
   Juan → Login con juan@example.com / password123
   
2. Crear nuevo gasto
   Pantalla: Nuevo Gasto
   Inputs:
   - Categoría: "Comida"
   - Subcategoría: "Supermercado"
   - Monto: $450.80
   - Fecha: 2026-03-05
   - Descripción: "Compra semanal en Carrefour"
   - Etiquetas: ["semanal", "esencial"]
   
3. Validación en servidor
   - Monto > 0
   - Subcategoría existe
   - Usuario existe
   - Fecha válida
   
4. Inserción en BD
   INSERT INTO expenses (user_id, subcategory_id, amount, date, description, status, tags, created_at, updated_at)
   VALUES (1, 1, 450.80, '2026-03-05', 'Compra semanal en Carrefour', 'pending', '[\"semanal\", \"esencial\"]', NOW(), NOW())
   
5. Respuesta
   Status: 201 Created
   Gasto creado con ID: 1
```

**SQL Resultante**:
```sql
SELECT e.*, s.name as subcategory_name, c.name as category_name
FROM expenses e
JOIN subcategories s ON e.subcategory_id = s.id
JOIN categories c ON s.category_id = c.id
WHERE e.user_id = 1
ORDER BY e.date DESC;

-- Resultado: 1 fila con el gasto de Juan
```

**Código Laravel (cuando esté implementado)**:
```php
// Controller
public function store(StoreExpenseRequest $request)
{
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

---

### Flujo B: Compartir Gasto

**Escenario**: Juan comparte su gasto de supermercado con María (50% cada uno).

**Pasos**:

```
1. Ver gasto creado
   Pantalla: Detalle Gasto #1
   - Creado por: Juan Pérez
   - Monto: $450.80
   - Subcategoría: Supermercado
   
2. Opción de compartir
   Juan → Click "Compartir Gasto"
   
3. Seleccionar participantes
   Seleccionar: María García
   Porcentaje: 50%
   Concepto: "Contribución al gasto compartido"
   
4. Confirmación
   - Monto a cobrar a María: $225.40 (50%)
   - Estado: pending (esperando confirmación de María)
   
5. Inserción en BD
   INSERT INTO shared_expenses (expense_id, user_id, status, created_at, updated_at)
   VALUES (1, 2, 'pending', NOW(), NOW())
   
6. Respuesta
   Status: 201 Created
   SharedExpense creada con ID: 1
```

**SQL Resultante**:
```sql
SELECT * FROM shared_expenses WHERE expense_id = 1;

-- Resultado: 1 fila (María debe al gasto de Juan)
```

**Vista desde María**:
```sql
SELECT e.id, e.amount, e.date, u.name as created_by, c.name as category
FROM shared_expenses se
JOIN expenses e ON se.expense_id = e.id
JOIN users u ON e.user_id = u.id
JOIN subcategories sub ON e.subcategory_id = sub.id
JOIN categories c ON sub.category_id = c.id
WHERE se.user_id = 2 AND se.status = 'pending';

-- Resultado: 1 fila (gasto de Juan pendiente de confirmación)
```

---

### Flujo C: Reconocer Compartición

**Escenario**: María reconoce que debe pagar su parte del gasto.

**Pasos**:

```
1. Ver gastos compartidos
   Pantalla: Mis Gastos Pendientes
   - Gasto de Juan: $225.40
   - Estado: Pendiente
   
2. Reconocer gasto
   María → Click "Reconocer Gasto" en fila
   
3. Confirmación
   Diálogo: "¿Reconoces que debes $225.40 a Juan?"
   Respuesta: "Sí"
   
4. Actualización en BD
   UPDATE shared_expenses 
   SET status = 'acknowledged', updated_at = NOW()
   WHERE id = 1;
   
5. Respuesta
   Status: 200 OK
   Gasto reconocido
   
6. Crear log de sincronización
   INSERT INTO sync_logs (from_user_id, to_user_id, type, status, payload, created_at, updated_at)
   VALUES (2, 1, 'acknowledgement', 'pending', '[...]', NOW(), NOW())
```

**SQL Resultante**:
```sql
-- Ver estado actualizado
SELECT * FROM shared_expenses WHERE id = 1;
-- status: 'acknowledged' (ahora confirmado)

-- Ver log creado
SELECT * FROM sync_logs WHERE from_user_id = 2 AND to_user_id = 1 ORDER BY created_at DESC LIMIT 1;
-- type: 'acknowledgement'
```

---

### Flujo D: Registrar Pago

**Escenario**: María paga a Juan $225.40.

**Pasos**:

```
1. Realizar pago
   Pantalla: Registrar Pago
   Inputs:
   - A quién: Juan Pérez
   - Monto: $225.40
   - Concepto: Gasto compartido supermercado
   - Fecha: 2026-03-06
   
2. Validación
   - María tiene saldo pendiente = $225.40 ✓
   - Monto coincide ✓
   
3. Transacciones en BD
   a) Actualizar SharedExpense
      UPDATE shared_expenses 
      SET status = 'paid'
      WHERE id = 1;
   
   b) Crear SyncLog
      INSERT INTO sync_logs (from_user_id, to_user_id, type, status, payload, created_at, updated_at)
      VALUES (2, 1, 'payment', 'acknowledged', '{\"amount\": 225.40, ...}', NOW(), NOW())
      
4. Respuesta
   Status: 200 OK
   Pago registrado
```

**SQL Resultante**:
```sql
-- Gasto completamente pagado
SELECT se.status FROM shared_expenses se WHERE se.id = 1;
-- status: 'paid'

-- Log de transacción
SELECT * FROM sync_logs WHERE type = 'payment' ORDER BY created_at DESC LIMIT 1;
-- Registro del pago
```

---

### Flujo E: Reporte Mensual

**Escenario**: Ver gastos de marzo por categoría.

**Pasos**:

```
1. Acceder a reporte
   Pantalla: Reportes
   Parámetro: Mes = marzo 2026
   
2. Ejecutar query agregada
   CALL user_expenses_by_category(1, '2026-03-01', '2026-03-31')
   
3. Proceso en servidor
   a) Obtener datos del usuario
   b) Filtrar por rango de fechas
   c) Agrupar por categoría
   d) Sumar montos
   
4. SQL generado (User::expensesByCategory scope + aggregation)
   SELECT 
       c.id,
       c.name,
       COUNT(e.id) as count,
       SUM(e.amount) as total
   FROM categories c
   LEFT JOIN subcategories s ON c.id = s.category_id
   LEFT JOIN expenses e ON s.id = e.subcategory_id
   WHERE e.user_id = 1 
       AND DATE(e.date) BETWEEN '2026-03-01' AND '2026-03-31'
       AND e.deleted_at IS NULL
   GROUP BY c.id, c.name
   ORDER BY total DESC;
   
5. Respuesta
   | Categoría | Cantidad | Total |
   |-----------|----------|-------|
   | Comida | 5 | $2,150.80 |
   | Servicios | 2 | $850.00 |
   | Ropa | 1 | $350.00 |
   
6. Presentación
   Gráfico de barras
   Tabla detallada
```

---

### Flujo F: Borrado Suave (SoftDelete)

**Escenario**: Juan elimina accidentalmente un gasto, pero lo recupera.

**Pasos**:

```
1. Ver gasto
   Pantalla: Detalle Gasto #1
   Juan → Click "Eliminar"
   
2. Confirmación
   Diálogo: "¿Estás seguro? No se puede deshacer."
   Respuesta: "Sí, eliminar"
   
3. Borrado suave en BD
   UPDATE expenses
   SET deleted_at = NOW()
   WHERE id = 1;
   
   -- El registro sigue en BD, solo marcado como eliminado
   
4. Vista posterior
   SELECT * FROM expenses WHERE id = 1 AND deleted_at IS NULL;
   -- Retorna 0 filas (eliminado lógicamente)
   
5. Recuperación
   Pantalla: Papelera
   Juan → Ver gasto eliminado #1
   Juan → Click "Restaurar"
   
   UPDATE expenses
   SET deleted_at = NULL
   WHERE id = 1;
   
6. Resultado
   El gasto vuelve a aparecer en la lista normal
```

**Por qué SoftDelete en Expenses**:
- Los datos financieros son críticos
- Auditoría: necesitamos saber qué se eliminó
- Recuperación: el usuario podría cambiar de opinión
- Legal: posible requisito de compliance

**Por qué NO SoftDelete en Categories/SharedExpenses**:
- Categorías son maestros, eliminar requiere migración
- SharedExpenses son estados transitorios

---

## Validaciones en Cada Paso

### Paso 1: Migraciones
✓ Conectividad MySQL
✓ Permisos de creación de tablas
✓ Sintaxis SQL correcta

### Paso 2: Categories
✓ No hay duplicados de nombre
✓ 7 categorías exactas
✓ 31 subcategorías totales

### Paso 3: Usuarios
✓ Email único
✓ Contraseña hasheada con bcrypt
✓ 5 usuarios creados

### Paso 4-6: Datos Complejos
⚠️ Se valida cuando se implemente en ETAPA 2

---

## Comandos de Ejecución ETAPA 1

**Ejecución Completa (Opción A - Recomendada)**:
```bash
# Preparar BD
php artisan migrate:fresh        # Borra todo y ejecuta migraciones
php artisan db:seed             # Ejecuta DatabaseSeeder que llama otros

# Resultado: BD completamente poblada con categorías, subcategorías y usuarios
```

**Ejecución Paso a Paso (Opción B - Para Debugging)**:
```bash
# Paso 1: Migraciones
php artisan migrate

# Paso 2: Categorías
php artisan db:seed --class=CategorySeeder

# Paso 3: Usuarios
php artisan db:seed --class=UserSeeder

# Verificar
php artisan tinker
>>> User::count()           # Debe ser 5
>>> Category::count()       # Debe ser 7
>>> Subcategory::count()    # Debe ser 31
```

**Ejecución Desde Cero (Opción C - Limpieza Total)**:
```bash
# Elimina todo y recrea
php artisan migrate:refresh

# O más agresivo, elimina migraciones también
php artisan migrate:reset
php artisan migrate

# Luego seed
php artisan db:seed
```

---

## Estado de BD Después de ETAPA 1

### Tablas Pobladas
```
users              5 registros (2 nombrados + 3 aleatorios)
categories         7 registros (maestros estáticos)
subcategories     31 registros (anidadas bajo categorías)
expenses           0 registros (esperando ETAPA 2)
shared_expenses    0 registros (esperando ETAPA 2)
sync_logs          0 registros (esperando ETAPA 2)
```

### Relaciones Verificables
```bash
# En artisan tinker
>>> $juan = User::find(1);
>>> $juan->expenses()->count()      # 0 (esperando ETAPA 2)

>>> $comida = Category::where('name', 'Comida')->first();
>>> $comida->subcategories()->count() # 4

>>> $supermercado = Subcategory::where('name', 'Supermercado')->first();
>>> $supermercado->category->name   # 'Comida'
```

### Integridad de Datos
```sql
-- Verificar FK constraints
SELECT CONSTRAINT_NAME, TABLE_NAME, COLUMN_NAME 
FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE 
WHERE TABLE_NAME IN ('expenses', 'shared_expenses', 'subcategories', 'sync_logs')
AND REFERENCED_TABLE_NAME IS NOT NULL;

-- Verificar índices
SHOW INDEX FROM expenses;
SHOW INDEX FROM shared_expenses;
SHOW INDEX FROM sync_logs;
```

---

## Próximos Pasos (Vista a ETAPA 2)

ETAPA 1 completa prepara la base para ETAPA 2:

1. **Controllers**: Implementar CRUD para Expenses
2. **Routes**: Definir endpoints REST
3. **Validation**: Rules para crear/actualizar gastos
4. **APIs**: Endpoints para compartir, reconocer, pagar
5. **Factories**: Implementar ExpenseFactory con datos realistas
6. **Seeders**: Crear ExpenseSeeder, SharedExpenseSeeder, SyncLogSeeder

Con esta base en ETAPA 1, ETAPA 2 puede enfocarse puramente en lógica de negocio sin preocuparse por estructura de datos.

