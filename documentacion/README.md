# Documentación - Gestor de Gastos Compartidos Familiares

## Bienvenida

Bienvenido a la documentación completa del **Gestor de Gastos Compartidos Familiares**. Este proyecto es un sistema Laravel moderno para gestionar gastos compartidos en contextos familiares, con seguimiento de deudas, sincronización entre usuarios y auditoría completa.

---

## Visión General

### Propósito del Proyecto

El Gestor de Gastos Compartidos Familiares resuelve un problema común en familia: **¿quién debe cuánto a quién?**

**Escenario Típico**:
- Juan compra comida en el supermercado: $450
- María compra ropa: $200
- El papá paga servicios: $300
- ¿Cómo se liquida? ¿Quién debe cuánto?

Este sistema:
1. ✓ Registra cada gasto realizado
2. ✓ Marca qué gastos son compartidos
3. ✓ Calcula automáticamente las deudas
4. ✓ Registra pagos entre miembros
5. ✓ Mantiene auditoría completa (quién pagó, cuándo, cuánto)

### Stack Tecnológico

```
Backend:    Laravel 11 (PHP Framework)
Database:   MySQL 8.0 (Relational)
ORM:        Eloquent (Laravel ORM)
Language:   PHP 8.2+, SQL
Version:    ETAPA 1 (Base de Datos + Modelos)
```

### Estructura del Proyecto

```
C:\laragon\www\gestor-gastos\
├── app/
│   ├── Models/              ← 6 Modelos Eloquent
│   │   ├── User.php
│   │   ├── Category.php
│   │   ├── Subcategory.php
│   │   ├── Expense.php
│   │   ├── SharedExpense.php
│   │   └── SyncLog.php
│   ├── Http/                ← Controllers (ETAPA 2)
│   └── Services/            ← Business Logic (ETAPA 2)
│
├── database/
│   ├── migrations/          ← 9 Migraciones
│   ├── seeders/             ← 3 Seeders (Poblamiento)
│   └── factories/           ← 4 Factories (Datos ficticios)
│
├── documentacion/           ← TÚ ESTÁS AQUÍ
│   ├── README.md            (Este archivo)
│   └── ETAPA_1/
│       ├── RESUMEN.md
│       ├── ARQUITECTURA_DB.md
│       ├── MODELOS_DETALLADO.md
│       ├── RELACIONES.md
│       ├── CODIGO_COMPLEJO.md
│       ├── SEEDERS_Y_FACTORIES.md
│       ├── FLUJO_ETAPA_1.md
│       └── DIAGRAMA_ER.md
│
└── routes/                  ← API Routes (ETAPA 2)
```

---

## ETAPA 1: Base de Datos y Modelos

### ¿Qué es ETAPA 1?

ETAPA 1 establece la **estructura fundamental** del proyecto:
- 9 migraciones de base de datos
- 6 modelos Eloquent con 15 relaciones
- Datos maestros (7 categorías, 31 subcategorías)
- 5 usuarios de prueba

**No incluye**:
- Controllers (implementados en ETAPA 2)
- Routes/API endpoints (ETAPA 2)
- Lógica de negocio en controladores (ETAPA 2)

### Archivos de Documentación ETAPA 1

#### 1. **RESUMEN.md**
**Para quién**: Directivos, Project Managers, Overview rápida

**Contiene**:
- Resumen ejecutivo de ETAPA 1
- Métricas clave (9 migraciones, 6 modelos, 15 relaciones)
- Estado de la base de datos
- Próximos pasos a ETAPA 2
- **Lectura**: 5 minutos

#### 2. **ARQUITECTURA_DB.md**
**Para quién**: Backend developers, DBAs

**Contiene**:
- Análisis detallado de las 9 migraciones
- Definición de cada columna con tipos SQL
- Explicación de decisiones de diseño (DECIMAL vs FLOAT, JSON fields, etc.)
- Índices y su propósito (performance)
- Ejemplos SQL completos
- **Lectura**: 30-40 minutos

#### 3. **MODELOS_DETALLADO.md**
**Para quién**: Backend developers, Laravel developers

**Contiene**:
- Análisis profundo de 6 modelos
- Cada modelo:
  - Atributos y tipos
  - Casts (conversión de datos)
  - Relaciones definidas
  - Métodos y scopes
  - Ejemplos de uso
- SoftDeletes en Expenses explicado
- **Lectura**: 45-60 minutos

#### 4. **RELACIONES.md**
**Para quién**: Backend developers, Database designers

**Contiene**:
- Todas las 15 relaciones Eloquent explicadas
- Para cada relación:
  - Tipo (HasMany, BelongsTo, etc.)
  - SQL generado
  - Código Laravel
  - Casos de uso
- Diagrama ASCII de relaciones
- Problemas N+1 y soluciones
- HasManyThrough complejo explicado
- **Lectura**: 40-50 minutos

#### 5. **CODIGO_COMPLEJO.md**
**Para quién**: Backend developers, Code reviewers

**Contiene**:
- Análisis de código complicado:
  - User::expensesByCategory() - SQL aggregation
  - Category::expenses() - HasManyThrough
  - Expense scopes - Composición de queries
  - Expense::shareWith() - Business logic
  - SharedExpense::acknowledge() - State transitions
- Ejemplos de uso
- Explicación de WHY (por qué se hace así)
- **Lectura**: 35-45 minutos

#### 6. **SEEDERS_Y_FACTORIES.md**
**Para quién**: Backend developers, QA, testers

**Contiene**:
- Explicación completa de data generation
- UserSeeder: 2 usuarios nombrados + 3 aleatorios
- CategorySeeder: 7 categorías + 31 subcategorías
- DatabaseSeeder: Orquestador
- UserFactory: Implementación completa con Faker
- Otros factories (vacías para ETAPA 2)
- Comandos de ejecución
- **Lectura**: 25-35 minutos

#### 7. **FLUJO_ETAPA_1.md**
**Para quién**: Backend developers, Testers, Business analysts

**Contiene**:
- 6 pasos de ejecución ETAPA 1:
  1. Inicialización de BD (migraciones)
  2. Creación de categorías
  3. Creación de usuarios
  4. Creación de gastos (preparado, no ejecutado)
  5. Creación de gastos compartidos (preparado)
  6. Creación de sync logs (preparado)
- 5 flujos de negocio completos:
  - Crear y registrar gasto
  - Compartir gasto
  - Reconocer deuda
  - Registrar pago
  - Ver reportes mensuales
- Borrado suave (SoftDelete)
- Comandos de ejecución
- **Lectura**: 50-60 minutos

#### 8. **DIAGRAMA_ER.md**
**Para quién**: Visual learners, Architects, Designers

**Contiene**:
- Diagrama Entity-Relationship ASCII art
- Tabla de relaciones (15 en total)
- Diagramas detallados de:
  - Flujo de gasto compartido
  - Relaciones complejas (HasManyThrough, múltiples FKs)
  - SoftDelete behavior
  - Estados (ENUM values)
  - Índices de performance
  - Integridad referencial (FK constraints)
  - Normalización 3NF
- **Lectura**: 30-40 minutos

---

## Guía de Lectura por Rol

### 👨‍💼 Project Manager / Directivo

**Lectura recomendada**: 30 minutos

1. Este README (sección Overview)
2. ETAPA_1/RESUMEN.md (5 min)
3. ETAPA_1/DIAGRAMA_ER.md - Solo los diagramas principales (10 min)
4. ETAPA_1/FLUJO_ETAPA_1.md - Solo sección "6 Pasos" (10 min)

**Resultado**: Comprenderás qué se hizo en ETAPA 1 y por qué.

---

### 👨‍💻 Backend Developer (Nueva al proyecto)

**Lectura recomendada**: 3-4 horas

**Semana 1**:
1. Este README (10 min)
2. ARQUITECTURA_DB.md (40 min)
3. MODELOS_DETALLADO.md (60 min)
4. RELACIONES.md (50 min)

**Semana 2**:
1. CODIGO_COMPLEJO.md (40 min)
2. SEEDERS_Y_FACTORIES.md (30 min)
3. FLUJO_ETAPA_1.md (60 min)
4. DIAGRAMA_ER.md (40 min)

**Práctica**:
- Ejecutar `php artisan migrate:fresh && php artisan db:seed`
- Explorar en `php artisan tinker`
- Escribir queries complejas
- Ver código de relaciones en action

---

### 👨‍💻 DBA / Database Administrator

**Lectura recomendada**: 2-3 horas

1. ARQUITECTURA_DB.md (40 min)
2. DIAGRAMA_ER.md (50 min)
3. FLUJO_ETAPA_1.md - Secciones "Migraciones" y "Validaciones" (30 min)
4. CODIGO_COMPLEJO.md - Secciones de queries complejas (30 min)

**Focus**:
- Índices y performance
- Foreign keys y constraints
- Normalización
- Growth projections

---

### 👨‍🔬 QA / Tester

**Lectura recomendada**: 2-3 horas

1. FLUJO_ETAPA_1.md - 5 flujos de negocio completos (60 min)
2. SEEDERS_Y_FACTORIES.md (30 min)
3. DIAGRAMA_ER.md - Estados y transiciones (40 min)
4. CODIGO_COMPLEJO.md - Métodos de negocio (30 min)

**Casos de Prueba a Crear**:
- Crear gasto normal
- Compartir gasto
- Reconocer deuda
- Registrar pago
- Ver reportes
- Eliminar y restaurar gasto

---

### 📚 Estudiante / Aprendiendo Backend

**Lectura recomendada**: 5-6 horas (orden recomendado)

1. Este README - Overview (15 min)
2. DIAGRAMA_ER.md - Primero visual (40 min)
3. RESUMEN.md - Context (10 min)
4. MODELOS_DETALLADO.md - Entender modelos (60 min)
5. RELACIONES.md - Cómo se conectan (50 min)
6. ARQUITECTURA_DB.md - Bajo qué descansan (40 min)
7. CODIGO_COMPLEJO.md - Queries reales (40 min)
8. FLUJO_ETAPA_1.md - De punta a punta (60 min)

**Práctica paralela**:
- Ejecutar cada comando mencionado
- Ver el SQL generado con `DB::listen()`
- Modificar queries
- Crear nuevos seeders

---

## Requisitos Previos

Para trabajar con esta documentación, necesitas:

### Software
```
✓ PHP 8.2+
✓ MySQL 8.0+
✓ Laravel 11
✓ Composer
✓ Git
```

### Conocimientos
```
✓ PHP orientado a objetos (clases, traits)
✓ SQL básico (SELECT, JOIN, WHERE)
✓ Conceptos de base de datos (PK, FK, índices)
✓ Migraciones y seeders de Laravel
✓ Modelos Eloquent y relaciones básicas
```

### Entorno Local
```bash
# Clonar proyecto
git clone <repo> gestor-gastos
cd gestor-gastos

# Instalar dependencias
composer install

# Configurar .env
cp .env.example .env
php artisan key:generate

# Base de datos
php artisan migrate
php artisan db:seed

# Verificar
php artisan tinker
>>> User::count()     # Debería ser 5
>>> Category::count() # Debería ser 7
```

---

## Tabla de Contenidos ETAPA 1

| Documento | Páginas | Minutos | Enfoque |
|-----------|---------|---------|---------|
| RESUMEN.md | 3-4 | 5-10 | Executive Summary |
| ARQUITECTURA_DB.md | 15-18 | 30-40 | Database Design |
| MODELOS_DETALLADO.md | 20-25 | 45-60 | Code Analysis |
| RELACIONES.md | 15-18 | 40-50 | Relationships |
| CODIGO_COMPLEJO.md | 12-15 | 35-45 | Complex Code |
| SEEDERS_Y_FACTORIES.md | 10-12 | 25-35 | Data Generation |
| FLUJO_ETAPA_1.md | 30-35 | 50-60 | Execution Flows |
| DIAGRAMA_ER.md | 20-25 | 30-40 | Visual Design |
| **TOTAL** | **125-152** | **260-340** | Complete ETAPA 1 |

---

## Referencia Rápida: Conceptos Clave

### Datos

**Categorías**: 7
- Comida, Ropa, Limpieza, Salidas, Bazar, Servicios, Mascotas

**Subcategorías**: 31
- Distributed across 7 categories (e.g., Comida → Supermercado, Frutas/Verduras, etc.)

**Usuarios**: 5
- 2 Named (Juan, María) con contraseña "password123"
- 3 Random generados por factory

### Relaciones (15 total)

**HasMany** (7):
- User → Expenses, SharedExpenses, SyncLogs (from), SyncLogs (to)
- Category → Subcategories
- Subcategory → Expenses
- Expense → SharedExpenses

**BelongsTo** (6):
- Expense → User, Subcategory
- Subcategory → Category
- SharedExpense → Expense, User
- SyncLog → User (from), User (to)

**HasManyThrough** (1):
- Category → Expenses (via Subcategories)

### Enums

**Expense::status**:
- `pending` - Registrado pero no procesado
- `completed` - Completado
- `disputed` - En disputa

**SharedExpense::status**:
- `pending` - Esperando reconocimiento
- `acknowledged` - Usuario reconoce que debe
- `paid` - Pagado
- `rejected` - Usuario rechaza

**SyncLog::status**:
- `pending` - En proceso
- `acknowledged` - Confirmado

### Tipos Especiales

**DECIMAL(10,2)** - Dinero (precisión crítica)
**JSON** - tags en Expense, payload en SyncLog
**SoftDeletes** - Solo en Expense (para recuperación)

---

## FAQ

### ¿Por qué ETAPA 1 no tiene controllers/routes?

**Respuesta**: ETAPA 1 se enfoca en arquitectura de datos. Los controllers y routes se implementan en ETAPA 2 una vez que la base de datos y modelos están establecidos y probados.

**Beneficio**: Separación de preocupaciones. Primero hacemos bien la base, luego las capas superiores.

---

### ¿Cómo ejecuto ETAPA 1?

**Respuesta**:
```bash
php artisan migrate:fresh        # Borra y recrea BD
php artisan db:seed             # Siembra categorías y usuarios
```

Ver FLUJO_ETAPA_1.md para detalles paso a paso.

---

### ¿Puedo eliminar un usuario?

**Respuesta**: No en ETAPA 1. Hay Foreign Keys con RESTRICT, lo que previene eliminar usuarios que tienen datos.

Esto es seguro (no pierdes datos) pero poco práctico. En ETAPA 2, se implementará soft delete en Users.

---

### ¿Por qué DECIMAL y no FLOAT?

**Respuesta**: DECIMAL es exacto (almacena décimas exactas). FLOAT es aproximado (errores de redondeo).

Con FLOAT: 0.1 + 0.2 = 0.30000000000000004 ❌
Con DECIMAL: 0.1 + 0.2 = 0.30 ✓

Para dinero, necesitas exactitud.

Ver ARQUITECTURA_DB.md para profundidad.

---

### ¿Qué es HasManyThrough?

**Respuesta**: Una relación a través de una tabla intermedia.

```
Category → Subcategories → Expenses

User.expensesbyCategory():
- Obtiene categoría
- Encuentra sus subcategorías
- Obtiene sus gastos

Sin HasManyThrough, tendrías que hacer 2 queries.
Con HasManyThrough, Laravel hace 1 query eficiente.
```

Ver RELACIONES.md y CODIGO_COMPLEJO.md para ejemplos.

---

### ¿Cómo veo el SQL generado?

**Respuesta**:
```php
DB::listen(function ($query) {
    echo $query->sql . "\n";
    echo json_encode($query->bindings) . "\n\n";
});

// Luego ejecuta tu query
```

O en `php artisan tinker`:
```php
>>> $juan = User::find(1);
>>> print_r($juan->expenses()->toSql());
```

---

## Contribuciones y Cambios Futuros

### ETAPA 2 (Próxima fase)

```
Controllers:
├─ ExpenseController
├─ SharedExpenseController
├─ SyncLogController
└─ ReportController

Routes:
├─ /api/expenses (CRUD)
├─ /api/expenses/{id}/share (POST)
├─ /api/shared-expenses/{id}/acknowledge (PATCH)
└─ /api/payments (POST)

Services:
├─ ExpenseService
├─ SyncService
└─ ReportService

Factories:
├─ ExpenseFactory (implementar)
├─ SubcategoryFactory (implementar)
└─ SharedExpenseFactory (crear)

Tests:
├─ Unit tests para modelos
├─ Feature tests para API
└─ Integration tests
```

### Prioridades de ETAPA 2
1. CRUD endpoints for Expenses
2. Sharing logic
3. Payment recording
4. Report generation
5. API documentation

---

## Recursos Útiles

### Laravel Documentation
- [Eloquent Relationships](https://laravel.com/docs/11.x/eloquent-relationships)
- [Database Migrations](https://laravel.com/docs/11.x/migrations)
- [Seeding](https://laravel.com/docs/11.x/seeding)

### SQL/Database
- [MySQL Documentation](https://dev.mysql.com/doc/)
- [Database Normalization](https://en.wikipedia.org/wiki/Database_normalization)
- [SQL Query Performance](https://use-the-index-luke.com/)

### PHP/OOP
- [PHP OOP](https://www.php.net/manual/en/language.oop5.php)
- [PSR Standards](https://www.php-fig.org/psr/)

---

## Soporte y Contacto

### Dudas sobre la documentación

Revisa primero:
1. Este README
2. El archivo específico (FAQ o tabla de contenidos)
3. Ejemplos de código en el documento

### Errores en el código

1. Ejecuta `php artisan tinker` y prueba manualmente
2. Activa query logging (ver FAQ)
3. Verifica migration status: `php artisan migrate:status`

### Preguntas técnicas

Consulta con:
- Documentación del archivo específico
- Laravel docs (enlaces arriba)
- Stack Overflow con tags: [laravel] [eloquent] [mysql]

---

## Licencia

Este proyecto es educativo. Usa libremente como referencia para tus proyectos.

---

## Última Actualización

- **Fecha**: Marzo 2026
- **Versión**: ETAPA 1 Completa
- **Estado**: ✅ Production Ready
- **Próxima**: ETAPA 2 (Controllers & API)

---

## Navegación Rápida

**Para empezar ahora mismo**:

1. Primero visita: [`RESUMEN.md`](./ETAPA_1/RESUMEN.md) (5 min overview)
2. Luego examina: [`DIAGRAMA_ER.md`](./ETAPA_1/DIAGRAMA_ER.md) (visual design)
3. Profundiza en: [`MODELOS_DETALLADO.md`](./ETAPA_1/MODELOS_DETALLADO.md) (cómo funciona)
4. Aprende flujos: [`FLUJO_ETAPA_1.md`](./ETAPA_1/FLUJO_ETAPA_1.md) (casos de uso)
5. Domina todo: [`ARQUITECTURA_DB.md`](./ETAPA_1/ARQUITECTURA_DB.md) (detalles completos)

**Para saltar a un tema específico**:

- 🏗️ **Arquitectura**: [`ARQUITECTURA_DB.md`](./ETAPA_1/ARQUITECTURA_DB.md)
- 🔗 **Relaciones**: [`RELACIONES.md`](./ETAPA_1/RELACIONES.md)
- 💻 **Código**: [`CODIGO_COMPLEJO.md`](./ETAPA_1/CODIGO_COMPLEJO.md)
- 📊 **Diagrama**: [`DIAGRAMA_ER.md`](./ETAPA_1/DIAGRAMA_ER.md)
- 🎯 **Flujos**: [`FLUJO_ETAPA_1.md`](./ETAPA_1/FLUJO_ETAPA_1.md)
- 📝 **Data**: [`SEEDERS_Y_FACTORIES.md`](./ETAPA_1/SEEDERS_Y_FACTORIES.md)

---

**¡Bienvenido! Esperamos que encuentres esta documentación útil para entender y trabajar con el Gestor de Gastos Compartidos Familiares.**

