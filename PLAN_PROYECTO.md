# Plan Proyecto: Gestor de Gastos Compartidos Familiares

## Visión General

**"Gestor de Gastos Compartidos Familiares"** es una aplicación web moderna que permite a parejas y familias registrar, categorizar y sincronizar gastos en tiempo real. El objetivo es proporcionar una solución auditable, intuitiva y escalable para la administración colaborativa de finanzas compartidas.

### Objetivos Principales
1. **Registro de Gastos**: Capturar gastos con detalles completos (categoría, subcategoría, monto, fecha, descripción)
2. **Categorización Inteligente**: Organizar gastos en 7 categorías principales con 31 subcategorías
3. **Sincronización en Tiempo Real**: Notificaciones inmediatas por email cuando se crean/actualizan gastos
4. **Análisis y Reportes**: Visualizar gastos consolidados con gráficos y estadísticas
5. **Auditoría Completa**: Registro de cada operación para trazabilidad total

---

## Estructura de Categorías

### 7 Categorías Principales con 31 Subcategorías

#### 🍽️ **Comida** (6 subcategorías)
- Carnicería
- Verdulería
- Kiosko
- Supermercado
- Restaurante
- Delivery

#### 👕 **Ropa** (3 subcategorías)
- Prendas
- Accesorios
- Calzado

#### 🧹 **Artículos de Limpieza** (3 subcategorías)
- Productos
- Desinfectantes
- Papel

#### 🎉 **Salidas** (4 subcategorías)
- Cine
- Eventos
- Viajes
- Entretenimiento

#### 🏠 **Bazar** (3 subcategorías)
- Artículos del hogar
- Decoración
- Cocina

#### 💡 **Servicios** (5 subcategorías)
- Electricidad
- Agua
- Internet
- Teléfono
- Otros

#### 🐾 **Mascotas** (4 subcategorías)
- Alimentos
- Veterinario
- Accesorios
- Higiene

---

## Stack Tecnológico

### Backend
- **Laravel 10.x** - Framework PHP moderno
- **PHP 8.2+** - Lenguaje de programación
- **MySQL 8.0+** - Base de datos
- **Eloquent ORM** - Modelado de datos
- **Sanctum** - Autenticación API
- **Mailables** - Sistema de notificaciones por email

### Frontend
- **Blade Templates** - Motor de vistas de Laravel
- **Alpine.js / React** - Interactividad sin compilación (Alpine) o con (React)
- **TailwindCSS** - Estilos utilitarios modernos
- **Vite** - Bundler rápido

### Herramientas y Servicios
- **Git** - Control de versiones
- **Composer** - Gestor de dependencias PHP
- **NPM** - Gestor de dependencias JavaScript
- **PHPUnit** - Testing unitario
- **Pest** - Testing moderno (opcional)

---

## Roadmap: 4 Etapas

### ETAPA 1: Fundación (✅ COMPLETADA)
**Objetivo**: Establecer la base sólida del proyecto
- Estructura de carpetas y configuración
- Database design con migrations
- Modelos Eloquent con relaciones
- Seeders y factories para datos de prueba
- Configuración de autenticación

**Deliverables**:
- ✅ 5 Migrations: categories, subcategories, expenses, shared_expenses, sync_logs
- ✅ 5 Models: Category, Subcategory, Expense, SharedExpense, SyncLog
- ✅ 3 Factories: CategoryFactory, SubcategoryFactory, ExpenseFactory
- ✅ 2 Seeders: CategorySeeder, UserSeeder
- ✅ Database poblada: 7 categorías, 31 subcategorías, 5 usuarios de prueba

---

### ETAPA 2: Lógica de Negocio (⏳ PRÓXIMA)
**Objetivo**: Implementar operaciones CRUD y lógica principal
- Controllers para CRUD de gastos
- Form Requests para validación
- Resources para APIs JSON
- Services para lógica reutilizable
- Routes API bien organizadas

**Tareas**:
- [ ] ExpenseController (store, update, destroy, index, show)
- [ ] CategoryController (index, show)
- [ ] UserController (profile, update, preferences)
- [ ] StoreExpenseRequest, UpdateExpenseRequest
- [ ] ExpenseResource, CategoryResource, UserResource
- [ ] ExpenseService, CategoryService
- [ ] Rutas API /api/v1/expenses, /api/v1/categories

**Estimación**: 15-20 horas

---

### ETAPA 3: Componentes y UI
**Objetivo**: Crear interfaz visual completa y responsiva
- Blade components reutilizables
- Vistas para autenticación
- Dashboard con resumen de gastos
- Formularios para crear/editar gastos
- Tablas con filtros y paginación
- Estilos TailwindCSS responsivos

**Tareas**:
- [ ] Auth views (login, register, forgot-password)
- [ ] Dashboard view con estadísticas
- [ ] Expense CRUD views
- [ ] Modal components para confirmaciones
- [ ] Form components con validación en cliente
- [ ] Responsive design para móvil

**Estimación**: 20-25 horas

---

### ETAPA 4: Sincronización y Testing
**Objetivo**: Sincronización en tiempo real y cobertura de tests
- Sistema de eventos para notificaciones
- Mailables para envío de emails
- Workflow de compartir gastos
- Tests unitarios y funcionales
- Performance optimization
- Documentación final

**Tareas**:
- [ ] ExpenseCreated, ExpenseUpdated, SharedExpenseCreated events
- [ ] Mailables: ExpenseNotification, SharedExpenseNotification
- [ ] SharedExpenseController para workflow de pairing
- [ ] Feature tests para casos principales
- [ ] Unit tests para modelos y servicios
- [ ] Performance tests y optimización
- [ ] Documentación de API (OpenAPI/Swagger)

**Estimación**: 25-30 horas

---

## Total Estimación

- **ETAPA 1**: 10 horas (✅ Completada)
- **ETAPA 2**: 15-20 horas
- **ETAPA 3**: 20-25 horas
- **ETAPA 4**: 25-30 horas

**Total**: 70-85 horas de desarrollo

---

## Principios de Arquitectura

### 1. Separación de Responsabilidades
- Controllers: Manejo de requests/responses
- Services: Lógica de negocio
- Models: Acceso a datos
- Resources: Transformación de datos

### 2. DRY (Don't Repeat Yourself)
- Reutilizar servicios en múltiples endpoints
- Components Blade para UI repetitiva
- Helpers y utilidades centralizadas

### 3. SOLID Principles
- Single Responsibility: Cada clase tiene una razón para cambiar
- Open/Closed: Abierto para extensión, cerrado para modificación
- Liskov Substitution: Interfaces polimórficas
- Interface Segregation: Interfaces específicas
- Dependency Inversion: Inyección de dependencias

### 4. Testing First
- Escribir tests antes o junto con el código
- Coverage mínimo del 80%
- Tests funcionales para happy path

### 5. Security First
- Validación en todos los inputs
- Autorización en cada endpoint
- CSRF protection
- Rate limiting

---

## Convenciones de Código

### Nombres
- **Modelos**: Singular (User, Expense, Category)
- **Controllers**: Singular + "Controller" (ExpenseController)
- **Migrations**: Plural, timestamp (2026_03_05_210550_create_expenses_table)
- **Seeders**: Singular + "Seeder" (CategorySeeder)
- **Routes**: Plural resource routes (/expenses, /categories)
- **Methods**: camelCase (getActiveExpenses, shareWithUser)

### Estructura de Carpetas
```
app/
├── Http/
│   ├── Controllers/
│   ├── Requests/
│   └── Resources/
├── Models/
├── Services/
├── Events/
├── Mail/
└── Notifications/

database/
├── migrations/
├── seeders/
└── factories/

routes/
├── api.php
├── web.php
└── auth.php
```

---

## Próximos Pasos Inmediatos

1. ✅ **ETAPA 1 Completada**: Database y modelos listos
2. ⏳ **ETAPA 2 A Iniciar**: Controllers y APIs
3. 📅 Comenzar con ExpenseController (CRUD completo)
4. 📅 Crear Form Requests para validación
5. 📅 Implementar Services para lógica compartida

---

## Repositorio y Documentación

- **Ubicación**: `/c/laragon/www/gestor-gastos`
- **Git Remote**: Configurado en proyecto
- **Documentación Context**: `.opencode/contexts/senior-fullstack-laravel.md`
- **Docs Proyecto**: 
  - `PLAN_PROYECTO.md` (este archivo)
  - `ARQUITECTURA.md` (diseño del sistema)
  - `GUIA_ETAPAS.md` (detalles por etapa)
  - `ESTADO_ETAPA_X.md` (progreso actual)

---

## Contacto y Actualizaciones

Este documento se actualiza al finalizar cada ETAPA. La versión actual es **v1.0 - ETAPA 1 COMPLETADA**.
