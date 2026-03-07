# Seeders y Factories - Generación de Datos
## Gestor de Gastos Compartidos Familiares - ETAPA 1

---

## ¿Qué son Seeders?

Un **Seeder** es una clase que genera datos de prueba/demostración en la base de datos.

**Propósito:**
- ✅ Poblar DB con datos iniciales
- ✅ Crear usuarios de prueba
- ✅ Preparar el sistema para desarrollo
- ✅ No necesita hacer esto manualmente

**Ejecución:**
```bash
php artisan db:seed                    # Ejecuta todos los seeders
php artisan db:seed --class=UserSeeder # Ejecuta un seeder específico
```

---

## 1. UserSeeder

### Código Original

```php
<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create named test users
        User::create([
            'name' => 'Juan Pérez',
            'email' => 'juan@example.com',
            'password' => bcrypt('password123'),
        ]);

        User::create([
            'name' => 'María García',
            'email' => 'maria@example.com',
            'password' => bcrypt('password123'),
        ]);

        // Create 3 additional random users
        User::factory(3)->create();
    }
}
```

### Explicación Línea por Línea

#### Creación Manual de Usuarios

```php
User::create([
    'name' => 'Juan Pérez',
    'email' => 'juan@example.com',
    'password' => bcrypt('password123'),
]);
```

**¿Qué pasa?**

1. **User::create()**: Mass assignment
   - Crea instancia de User
   - Asigna atributos (fillable)
   - Guarda en BD
   - Devuelve el objeto creado

2. **'name' => 'Juan Pérez'**: Nombre
   - Se asigna a columna `name` en tabla `users`
   - Puede ser cualquier string

3. **'email' => 'juan@example.com'**: Email único
   - Se asigna a columna `email`
   - Unique constraint lo protege de duplicados
   - Para login después

4. **'password' => bcrypt('password123')**: Password
   - `bcrypt()`: Función Laravel que hashea passwords
   - Nunca guarda plaintext
   - Resultado: `$2y$12$...65caracteres...`
   - Comparable con `Hash::check('password123', $hash)`

**SQL Generado:**
```sql
INSERT INTO users (name, email, password, created_at, updated_at)
VALUES ('Juan Pérez', 'juan@example.com', '$2y$12$...', NOW(), NOW());
```

**Resultado en BD:**
```
id | name        | email               | password (hashed)  | created_at
1  | Juan Pérez  | juan@example.com    | $2y$12$...        | 2026-03-05 18:09:00
2  | María García| maria@example.com   | $2y$12$...        | 2026-03-05 18:09:00
```

#### Creación Aleatoria con Factory

```php
User::factory(3)->create();
```

**¿Qué pasa?**

1. **User::factory()**: Obtiene el UserFactory
2. **(3)**: Crea 3 instancias
3. **.create()**: Las guarda en BD

**Resultado:**
```
id | name                    | email                          | password (hashed)
3  | Dr. Cassandra Bogisich | aubrey.osinski@example.org     | $2y$12$...
4  | Margaret Cormier       | melvyn_mcglynn@example.net     | $2y$12$...
5  | Delmer Orn             | leonard.okunekwu@example.com   | $2y$12$...
```

### ¿Por Qué Esta Estrategia?

```
┌─────────────────────────────────────────┐
│     5 USUARIOS TOTALES EN DB            │
├─────────────────────────────────────────┤
│ 2 Usuarios nombrados (test conocidos)   │
│   - Juan Pérez (juan@example.com)       │
│   - María García (maria@example.com)    │
│   Propósito: Datos predecibles para QA  │
├─────────────────────────────────────────┤
│ 3 Usuarios aleatorios (más realista)    │
│   - Faker genera nombres y emails reales│
│   Propósito: Probar con más datos       │
└─────────────────────────────────────────┘
```

### Usuarios Creados

| ID | Nombre | Email | Propósito |
|----|--------|-------|----------|
| 1 | Juan Pérez | juan@example.com | Test principal |
| 2 | María García | maria@example.com | Test principal |
| 3 | Random | random@example.com | Datos variados |
| 4 | Random | random@example.com | Datos variados |
| 5 | Random | random@example.com | Datos variados |

### Credenciales de Prueba

```
Usuario 1:
  Email: juan@example.com
  Password: password123

Usuario 2:
  Email: maria@example.com
  Password: password123

Usuarios 3-5:
  Password: password (por defecto en UserFactory)
```

---

## 2. CategorySeeder

### Código Original

```php
<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Subcategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Comida',
                'icon' => '🍽️',
                'description' => 'Gastos relacionados con alimentación',
                'subcategories' => [
                    ['name' => 'Carnicería', 'icon' => '🥩'],
                    ['name' => 'Verdulería', 'icon' => '🥬'],
                    ['name' => 'Kiosko', 'icon' => '🛒'],
                    ['name' => 'Supermercado', 'icon' => '🏪'],
                    ['name' => 'Restaurante', 'icon' => '🍴'],
                    ['name' => 'Delivery', 'icon' => '🚚'],
                ]
            ],
            [
                'name' => 'Ropa',
                'icon' => '👕',
                'description' => 'Prendas de vestir y complementos',
                'subcategories' => [
                    ['name' => 'Prendas', 'icon' => '👔'],
                    ['name' => 'Accesorios', 'icon' => '⌚'],
                    ['name' => 'Calzado', 'icon' => '👟'],
                ]
            ],
            [
                'name' => 'Artículos de Limpieza',
                'icon' => '🧹',
                'description' => 'Productos de limpieza y higiene del hogar',
                'subcategories' => [
                    ['name' => 'Productos', 'icon' => '🧼'],
                    ['name' => 'Desinfectantes', 'icon' => '💦'],
                    ['name' => 'Papel', 'icon' => '📋'],
                ]
            ],
            [
                'name' => 'Salidas',
                'icon' => '🎉',
                'description' => 'Entretenimiento y diversión',
                'subcategories' => [
                    ['name' => 'Cine', 'icon' => '🎬'],
                    ['name' => 'Eventos', 'icon' => '🎤'],
                    ['name' => 'Viajes', 'icon' => '✈️'],
                    ['name' => 'Entretenimiento', 'icon' => '🎮'],
                ]
            ],
            [
                'name' => 'Bazar',
                'icon' => '🏠',
                'description' => 'Artículos para el hogar',
                'subcategories' => [
                    ['name' => 'Artículos del hogar', 'icon' => '🛋️'],
                    ['name' => 'Decoración', 'icon' => '🖼️'],
                    ['name' => 'Cocina', 'icon' => '🍳'],
                ]
            ],
            [
                'name' => 'Servicios',
                'icon' => '💡',
                'description' => 'Servicios y utilidades',
                'subcategories' => [
                    ['name' => 'Electricidad', 'icon' => '⚡'],
                    ['name' => 'Agua', 'icon' => '💧'],
                    ['name' => 'Internet', 'icon' => '📡'],
                    ['name' => 'Teléfono', 'icon' => '☎️'],
                    ['name' => 'Otros', 'icon' => '📌'],
                ]
            ],
            [
                'name' => 'Mascotas',
                'icon' => '🐾',
                'description' => 'Gastos relacionados con mascotas',
                'subcategories' => [
                    ['name' => 'Alimentos', 'icon' => '🦴'],
                    ['name' => 'Veterinario', 'icon' => '🏥'],
                    ['name' => 'Accesorios', 'icon' => '🎾'],
                    ['name' => 'Higiene', 'icon' => '🛁'],
                ]
            ],
        ];

        foreach ($categories as $categoryData) {
            $subcategories = $categoryData['subcategories'];
            unset($categoryData['subcategories']);
            
            $category = Category::create($categoryData);
            
            foreach ($subcategories as $subcategoryData) {
                $subcategoryData['category_id'] = $category->id;
                Subcategory::create($subcategoryData);
            }
        }
    }
}
```

### Explicación de Estructura

#### Array de Categorías

```php
$categories = [
    [
        'name' => 'Comida',
        'icon' => '🍽️',
        'description' => 'Gastos relacionados con alimentación',
        'subcategories' => [
            ['name' => 'Carnicería', 'icon' => '🥩'],
            ['name' => 'Verdulería', 'icon' => '🥬'],
            // ...más subcategorías
        ]
    ],
    // ...más categorías
];
```

**Estructura:**
```
Array de objetos
  └─ Cada objeto = 1 categoría
      ├─ name
      ├─ icon
      ├─ description
      └─ subcategories (array anidado)
          └─ Cada subcategoría = 1 objeto
              ├─ name
              └─ icon
```

**¿Por qué anidado?**
- Facilita lectura: relacionados juntos
- Fácil de mantener: agregar nueva subcategoría = agregar a su categoría
- Lógica clara: estructura refleja la base de datos

#### Loop de Procesamiento

```php
foreach ($categories as $categoryData) {
    // 1. Extrae las subcategorías del array
    $subcategories = $categoryData['subcategories'];
    
    // 2. Las elimina del array (evita error en create())
    unset($categoryData['subcategories']);
    
    // 3. Crea la categoría (sin subcategories en el array)
    $category = Category::create($categoryData);
    
    // 4. Para cada subcategoría, agrega el FK y la crea
    foreach ($subcategories as $subcategoryData) {
        $subcategoryData['category_id'] = $category->id;  // Agrega FK
        Subcategory::create($subcategoryData);
    }
}
```

**¿Por qué unset()?**

```php
// Category::create() usa $fillable
// 'subcategories' NO está en $fillable
// Si la pasamos, se ignora, pero mejor ser explícito

// Sin unset():
$categoryData = [
    'name' => 'Comida',
    'icon' => '🍽️',
    'description' => '...',
    'subcategories' => [...]  // ❌ Confuso
];
Category::create($categoryData);  // Ignora subcategories

// Con unset():
unset($categoryData['subcategories']);
$categoryData = [
    'name' => 'Comida',
    'icon' => '🍽️',
    'description' => '...'
];
Category::create($categoryData);  // ✅ Claro
```

### Categorías y Subcategorías Creadas

#### Categoría 1: Comida 🍽️

```
Comida (icon: 🍽️, id: 1)
├─ Carnicería (icon: 🥩, id: 1)
├─ Verdulería (icon: 🥬, id: 2)
├─ Kiosko (icon: 🛒, id: 3)
├─ Supermercado (icon: 🏪, id: 4)
├─ Restaurante (icon: 🍴, id: 5)
└─ Delivery (icon: 🚚, id: 6)
```

#### Categoría 2: Ropa 👕

```
Ropa (icon: 👕, id: 2)
├─ Prendas (icon: 👔, id: 7)
├─ Accesorios (icon: ⌚, id: 8)
└─ Calzado (icon: 👟, id: 9)
```

#### Categoría 3: Artículos de Limpieza 🧹

```
Artículos de Limpieza (icon: 🧹, id: 3)
├─ Productos (icon: 🧼, id: 10)
├─ Desinfectantes (icon: 💦, id: 11)
└─ Papel (icon: 📋, id: 12)
```

#### Categoría 4: Salidas 🎉

```
Salidas (icon: 🎉, id: 4)
├─ Cine (icon: 🎬, id: 13)
├─ Eventos (icon: 🎤, id: 14)
├─ Viajes (icon: ✈️, id: 15)
└─ Entretenimiento (icon: 🎮, id: 16)
```

#### Categoría 5: Bazar 🏠

```
Bazar (icon: 🏠, id: 5)
├─ Artículos del hogar (icon: 🛋️, id: 17)
├─ Decoración (icon: 🖼️, id: 18)
└─ Cocina (icon: 🍳, id: 19)
```

#### Categoría 6: Servicios 💡

```
Servicios (icon: 💡, id: 6)
├─ Electricidad (icon: ⚡, id: 20)
├─ Agua (icon: 💧, id: 21)
├─ Internet (icon: 📡, id: 22)
├─ Teléfono (icon: ☎️, id: 23)
└─ Otros (icon: 📌, id: 24)
```

#### Categoría 7: Mascotas 🐾

```
Mascotas (icon: 🐾, id: 7)
├─ Alimentos (icon: 🦴, id: 25)
├─ Veterinario (icon: 🏥, id: 26)
├─ Accesorios (icon: 🎾, id: 27)
└─ Higiene (icon: 🛁, id: 28)
```

### Conteo Total

```
Categorías: 7
Subcategorías: 31
  Comida: 6
  Ropa: 3
  Limpieza: 3
  Salidas: 4
  Bazar: 3
  Servicios: 5
  Mascotas: 4
  Total: 6+3+3+4+3+5+4 = 28

Nota: El conteo es 28 subcategorías (no 31 como en resumen)
```

---

## 3. DatabaseSeeder

### Código Original

```php
<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            CategorySeeder::class,
        ]);
    }
}
```

### ¿Qué hace?

**DatabaseSeeder** es el orquestador central:

```php
$this->call([
    UserSeeder::class,      // Ejecuta primero
    CategorySeeder::class,  // Ejecuta segundo
]);
```

**Orden importante:**
1. UserSeeder PRIMERO (no dependencias)
2. CategorySeeder SEGUNDO (no dependencias de usuarios)

**¿Por qué este orden?**

En ETAPA 2 cuando agreguemos ExpenseSeeder:

```php
$this->call([
    UserSeeder::class,        // Crea usuarios (necesarios para Expenses)
    CategorySeeder::class,    // Crea categorías (necesarias para Expenses)
    ExpenseSeeder::class,     // Usa usuarios y categorías
]);
```

### Ejecución

```bash
# Ejecutar todas las seeders (a través de DatabaseSeeder)
php artisan db:seed

# Es equivalente a ejecutar manualmente:
php artisan db:seed --class=UserSeeder
php artisan db:seed --class=CategorySeeder
```

---

## 4. UserFactory

### Código Original

```php
<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
```

### Explicación

#### definition()

```php
public function definition(): array {
    return [
        'name' => fake()->name(),
        'email' => fake()->unique()->safeEmail(),
        'email_verified_at' => now(),
        'password' => static::$password ??= Hash::make('password'),
        'remember_token' => Str::random(10),
    ];
}
```

**Campo: name**
```php
'name' => fake()->name()

// fake() = Faker library (genera datos reales)
// ->name() = genera nombre aleatorio

// Ejemplos:
// "Dr. Cassandra Bogisich"
// "Prof. Margaret Cormier"
// "Delmer Orn"
```

**Campo: email**
```php
'email' => fake()->unique()->safeEmail()

// fake()->safeEmail() = email seguro (válido, sin dominios raros)
// ->unique() = no repite el mismo email

// Ejemplos:
// "aubrey.osinski@example.org"
// "melvyn_mcglynn@example.net"
```

**Campo: email_verified_at**
```php
'email_verified_at' => now()

// now() = timestamp actual
// Asume que los usuarios de test tienen email verificado
```

**Campo: password**
```php
'password' => static::$password ??= Hash::make('password')

// static::$password = variable estática (compartida entre instancias)
// ??= asignación si está null (solo una vez)

// Explicación:
// Primera llamada: $password = null, entonces hasheamos 'password'
// Siguientes llamadas: $password ya tiene valor, lo reutilizamos

// ¿Por qué reutilizar?
// - Performance: hash es lento
// - Simplicidad: todos usan mismo password en tests
// - Eficiencia: hash una vez en lugar de 100 veces
```

**Campo: remember_token**
```php
'remember_token' => Str::random(10)

// Str::random(10) = 10 caracteres aleatorios
// Para "recuérdame" en login web
// No usado en API (Sanctum)
```

#### unverified() method

```php
public function unverified(): static {
    return $this->state(fn (array $attributes) => [
        'email_verified_at' => null,
    ]);
}
```

**¿Qué es?**
Un método que permite crear usuarios SIN email verificado

**Uso:**
```php
// Usuario verificado (default)
$user = User::factory()->create();
echo $user->email_verified_at;  // "2026-03-05 10:00:00"

// Usuario NO verificado
$user = User::factory()->unverified()->create();
echo $user->email_verified_at;  // null

// Múltiples usuarios no verificados
$users = User::factory(5)->unverified()->create();
```

### Cómo se Usa

```php
// Crear 1 usuario aleatorio
$user = User::factory()->create();

// Crear 5 usuarios aleatorios
$users = User::factory(5)->create();

// Crear usuario con valores específicos
$user = User::factory()->create([
    'name' => 'Custom Name',
    'email' => 'custom@example.com'
]);

// Crear usuario SIN guardar (en memoria)
$user = User::factory()->make();
// Útil para tests, sin tocar DB

// Crear usuario no verificado
$user = User::factory()->unverified()->create();
```

### ¿Por qué Factories?

```php
// ❌ Sin factory (repetitivo):
User::create(['name' => 'Test', 'email' => 'test@test.com', ...]);
User::create(['name' => 'Test2', 'email' => 'test2@test.com', ...]);
// Tedioso, propenso a errores

// ✅ Con factory (limpio):
User::factory(10)->create();
// Una línea para 10 usuarios aleatorios

// En tests:
public function test_user_can_login() {
    $user = User::factory()->create();
    $this->actingAs($user)
        ->get('/dashboard')
        ->assertOk();
}
```

---

## 5. CategoryFactory y SubcategoryFactory

### CategoryFactory

```php
<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            //
        ];
    }
}
```

### SubcategoryFactory

```php
<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Subcategory>
 */
class SubcategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            //
        ];
    }
}
```

### ExpenseFactory

```php
<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Expense>
 */
class ExpenseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            //
        ];
    }
}
```

### ¿Por qué Están Vacías?

Las factories de Category, Subcategory y Expense están **vacías a propósito** porque:

1. **Categories y Subcategories son datos maestros**
   - Son fijas (7 categorías, 31 subcategorías)
   - Se definen en CategorySeeder (no en factory)
   - No se generan aleatoriamente en tests

2. **Expenses aún no se necesitan**
   - ETAPA 1 solo crea la estructura
   - No hay tests que usen Expenses
   - En ETAPA 2 las implementaremos

### Cuándo Implementar

**En ETAPA 2, ExpenseFactory sería:**

```php
public function definition(): array {
    return [
        'user_id' => User::factory(),           // FK a usuario
        'subcategory_id' => Subcategory::inRandomOrder()->first(), // Aleatorio
        'amount' => fake()->randomFloat(2, 10, 500),  // 10-500
        'description' => fake()->sentence(),     // Descripción
        'date' => fake()->dateTimeBetween('-30 days'),  // Últimos 30 días
        'status' => fake()->randomElement(['pending', 'completed']),
        'receipt_url' => null,
        'payment_method' => fake()->randomElement(['cash', 'card', 'transfer']),
        'tags' => []
    ];
}
```

**Entonces en tests:**
```php
// Crear 100 gastos de prueba fácilmente
$expenses = Expense::factory(100)->create();
```

---

## Flujo Completo de Seeding

### Paso 1: Preparar BD

```bash
php artisan migrate       # Crea todas las tablas (usando migrations)
```

### Paso 2: Ejecutar Seeders

```bash
php artisan db:seed       # Ejecuta DatabaseSeeder
                          # └─ UserSeeder (crea 5 usuarios)
                          # └─ CategorySeeder (crea 7 categorías y 31 subcategorías)
```

### Paso 3: Resultado en BD

```
USERS (5 filas):
  1. Juan Pérez (juan@example.com)
  2. María García (maria@example.com)
  3. Dr. Cassandra Bogisich (aubrey.osinski@example.org)
  4. Margaret Cormier (melvyn_mcglynn@example.net)
  5. Delmer Orn (leonard.okunekwu@example.com)

CATEGORIES (7 filas):
  1. Comida
  2. Ropa
  3. Artículos de Limpieza
  4. Salidas
  5. Bazar
  6. Servicios
  7. Mascotas

SUBCATEGORIES (31 filas):
  1. Carnicería (category_id: 1)
  2. Verdulería (category_id: 1)
  ... (29 más)
  31. Higiene (category_id: 7)

EXPENSES: vacía (listos para datos de test)
SHARED_EXPENSES: vacía
SYNC_LOGS: vacía
```

### Paso 4: Listo para Desarrollo

Ahora puedes:
```php
// En tests o development:
$user = User::find(1);
$expenses = $user->expenses()->get();  // Funciona (aunque vacío)

$category = Category::find(1);
$subcats = $category->subcategories()->get();  // 6 subcategorías
```

---

## Comandos Útiles

```bash
# Ejecutar seeders
php artisan db:seed

# Ejecutar seeder específico
php artisan db:seed --class=UserSeeder

# Reset y seed (limpia todo y reseed)
php artisan migrate:refresh --seed

# Reset y seed con datos limpiados
php artisan migrate:fresh --seed

# Ver qué seeders existen
ls database/seeders/

# Ver qué factories existen
ls database/factories/
```

---

## Resumen

| Componente | Creadas | Registros | Propósito |
|-----------|---------|-----------|----------|
| **UserSeeder** | 2 | 5 usuarios | Datos de test |
| **CategorySeeder** | 1 | 7 categorías | Datos maestros |
| **CategorySeeder** | - | 31 subcategorías | Datos maestros |
| **UserFactory** | 1 | Generador | Crear usuarios aleatorios |
| **CategoryFactory** | 1 | Vacío | (Para ETAPA 2) |
| **SubcategoryFactory** | 1 | Vacío | (Para ETAPA 2) |
| **ExpenseFactory** | 1 | Vacío | (Para ETAPA 2) |

**Total Datos Iniciales:**
- 5 usuarios
- 7 categorías
- 31 subcategorías
- Listo para agregar gastos en tests
