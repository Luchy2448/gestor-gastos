# 📑 Guía de Uso - Senior Fullstack Developer Context

## ⚡ Quick Start

### Paso 1: Invocar el Contexto
```
@senior-fullstack-laravel [Tu solicitud]
```

### Paso 2: Indicar Etapa
```
Voy a comenzar con la ETAPA 1: Fundación

O si continúas:

Continuamos con la ETAPA 2: Lógica de Negocio
```

### Paso 3: Obtener Documentación
Al finalizar cada intervención, recibirás:
- ✅ Qué se completó
- ⏳ Qué falta
- 📦 Componentes registrados
- 🎯 Próximos pasos

---

## 📋 Las 4 Etapas Principales

### ETAPA 1: Fundación (DB & Modelos)
**Duración**: 30-60 min  
**Entregables**: BD, Modelos, Factories

**Solicitud Típica**:
```
@senior-fullstack-laravel ETAPA 1: Fundación

Necesito:
- Tabla users (name, email, password, role)
- Tabla posts (user_id, title, content)
- Tabla comments (post_id, user_id, content)

Con relaciones y soft deletes en posts.
```

**Resultado Esperado**:
- Migrations creadas
- Models con relaciones
- Factories para testing
- Documentación de estado

---

### ETAPA 2: Lógica de Negocio (API & Backend)
**Duración**: 60-120 min  
**Entregables**: Controllers, Requests, Resources, Services

**Solicitud Típica**:
```
@senior-fullstack-laravel ETAPA 2: Lógica de Negocio

Implementa la API REST completa para:
- Users (CRUD)
- Posts (CRUD + paginated list)
- Comments (CRUD on posts)

Con validaciones, autorizaciones (Policies) y test cases.
```

**Resultado Esperado**:
- Controllers RESTful
- Form Requests validadores
- API Resources
- Routes API
- Tests feature

---

### ETAPA 3: Componentes & UI (Frontend)
**Duración**: 60-90 min  
**Entregables**: Componentes Blade, React, Vistas

**Solicitud Típica**:
```
@senior-fullstack-laravel ETAPA 3: Componentes & UI

Necesito:
1. Componentes Blade base:
   - Button (tipos: submit, reset, danger)
   - Input (text, email, password)
   - Card container
   - Modal

2. Página de users (listado + crear/editar)
3. Dashboard con React (stats, charts)
```

**Resultado Esperado**:
- Componentes registrados en librería
- Vistas Blade con componentes
- Islas React integradas
- Styling con TailwindCSS

---

### ETAPA 4: Testing & Deployment
**Duración**: 30-60 min  
**Entregables**: Tests, Optimizaciones, Docs

**Solicitud Típica**:
```
@senior-fullstack-laravel ETAPA 4: Testing & Deployment

Implementa:
- Tests unitarios para Models
- Tests feature para APIs
- Optimizaciones (N+1 queries)
- Documentación de API
```

**Resultado Esperado**:
- Suite de tests completa
- Queries optimizadas
- API documentation
- Deployment checklist

---

## 🎯 Ejemplos de Solicitudes Reales

### Ejemplo 1: Proyecto Completo desde Cero
```
@senior-fullstack-laravel

Quiero crear una aplicación de Blog con:

ETAPA 1 - DB:
- Users (autores y lectores)
- Posts (con slug, published_at)
- Categories
- Comments (anidados)

ETAPA 2 - API:
- REST API para gestionar posts y comments
- Autenticación con Sanctum
- Autorización (solo autor puede editar)

ETAPA 3 - UI:
- Página de listado de posts
- Detalle de post con comments
- Dashboard de autor (crear/editar posts)
- Componentes React para comentarios interactivos

ETAPA 4 - Testing:
- Tests para API
- Tests para Models
- Deployment docs
```

---

### Ejemplo 2: Continuar Proyecto Existente
```
@senior-fullstack-laravel

Continuamos con el Blog. Actualmente tenemos:
- ETAPA 1 ✅ Completada
- ETAPA 2 ✅ Completada

Necesito ETAPA 3: Componentes & UI

Requisitos:
- Componentes Blade para formularios
- Página de listado de posts (paginado)
- Página de detalle con comments anidados
- React Component para editor de posts con preview en vivo
```

---

### Ejemplo 3: Crear Componente Específico
```
@senior-fullstack-laravel

Crea un componente Blade de tabla con:
- Columnas dinámicas
- Sorting en headers
- Paginación integrada
- Acciones (edit, delete)

Registra en librería y muestra cómo invocarlo.
```

---

## 📦 Cómo Usar la Librería de Componentes

### Registración Automática
Cada componente creado se registrará así:

```markdown
### 📦 Componente: Button

**Ubicación**: `resources/views/components/ui/button.blade.php`

**Invocación**:
```blade
<x-button type="submit" size="lg" variant="primary">
  Guardar
</x-button>
```

**Props**:
| Nombre | Tipo | Obligatorio | Default | Descripción |
|--------|------|-----------|---------|------------|
| type | string | No | button | button, submit, reset, link |
| size | string | No | md | sm, md, lg, xl |
| variant | string | No | primary | primary, secondary, danger, success |
| disabled | bool | No | false | Desabilitar botón |
| class | string | No | - | Clases CSS adicionales |

**Uso en Formulario**:
```blade
<form method="POST" action="/users">
  @csrf
  <x-input name="email" label="Email" type="email" />
  <x-input name="password" label="Contraseña" type="password" />
  <x-button type="submit">Ingresar</x-button>
</form>
```

**Dependencias**: TailwindCSS
**Estado**: ✅ Completado
```

### Referencia Rápida de Componentes

Una vez creados, puedes invocar así:

```blade
<!-- Formularios -->
<x-input name="email" label="Email" type="email" />
<x-textarea name="bio" label="Biografía" />
<x-select name="role" label="Rol" :options="['user' => 'Usuario', 'admin' => 'Admin']" />
<x-button type="submit">Enviar</x-button>

<!-- UI -->
<x-card title="Título">Contenido</x-card>
<x-alert type="success">Mensaje de éxito</x-alert>
<x-modal title="Confirmar">¿Estás seguro?</x-modal>

<!-- Layout -->
<x-header />
<x-sidebar />
<x-footer />
```

---

## 📊 Documentación de Estado: Plantilla

Al finalizar cada sesión, recibirás esto:

```markdown
## 📊 Estado Actual - ETAPA 2: Lógica de Negocio

### ✅ Completado en Esta Sesión

**Modelos:**
- [x] UserController (CRUD REST)
- [x] PostController (CRUD + paginate)
- [x] CommentController (CRUD)

**Validación:**
- [x] StoreUserRequest
- [x] UpdateUserRequest
- [x] StorePostRequest
- [x] UpdatePostRequest

**Resources:**
- [x] UserResource
- [x] PostResource
- [x] CommentResource

**API Routes:**
- [x] POST /api/users (create)
- [x] GET /api/users (list, paginated)
- [x] GET /api/users/{id} (show)
- [x] PUT /api/users/{id} (update)
- [x] DELETE /api/users/{id} (delete)
- [x] (similar para posts y comments)

**Autenticación & Autorización:**
- [x] Sanctum setup
- [x] User Policy (can edit own posts)
- [x] Post Policy
- [x] Comment Policy

**Testing:**
- [x] Feature tests para User API
- [x] Feature tests para Post API

### ⏳ Por Completar en Esta Etapa

- [ ] Soft deletes en Posts y Comments
- [ ] Restore endpoint para soft deleted items
- [ ] Advanced filtering (date range, category)
- [ ] Rate limiting en endpoints
- [ ] Caching de listados frecuentes
- [ ] Email notifications on new comment

### 📦 Componentes Registrados

| Nombre | Ubicación | Invocación | Descripción |
|--------|-----------|-----------|------------|
| Button | `resources/views/components/ui/button.blade.php` | `<x-button type="submit">Enviar</x-button>` | Botón reutilizable |
| Input | `resources/views/components/form/input.blade.php` | `<x-input name="email" type="email" />` | Input de formulario |
| Card | `resources/views/components/ui/card.blade.php` | `<x-card title="Título">Contenido</x-card>` | Contenedor |

### 🔧 Dependencias Externas

- laravel/sanctum ^3.0
- spatie/laravel-permission ^6.0

### 📝 Decisiones de Arquitectura

- Controllers delgados (lógica en Services)
- Form Requests para todas las validaciones
- Policies para autorización granular
- Resources para transformación consistente

### 🎯 Próxima Etapa

**ETAPA 3: Componentes & UI (Frontend)**

Tareas:
1. Crear componentes Blade base
2. Implementar vistas para CRUD
3. Integrar React para dashboard
4. Styling con TailwindCSS
5. Responsive design
```

---

## 🛠️ Workflow Recomendado

### Día 1: ETAPA 1
```
Mañana:
@senior-fullstack-laravel ETAPA 1: Fundación

Necesito diseñar la BD para un e-commerce simple:
- Products, Categories, Orders, OrderItems, Users
```

**Entregables**: BD diseñada, Modelos creados

---

### Día 2: ETAPA 2
```
@senior-fullstack-laravel ETAPA 2: Lógica de Negocio

Implementa la API REST para:
- Products CRUD
- Orders CRUD
- Shopping cart

Con validaciones y autorizaciones.
```

**Entregables**: API completa, Tests feature

---

### Día 3: ETAPA 3
```
@senior-fullstack-laravel ETAPA 3: Componentes & UI

Necesito:
1. Componentes Blade para shop:
   - ProductCard
   - CartItem
   - OrderForm

2. Páginas:
   - Product listing (con filtros React)
   - Shopping cart
   - Checkout

3. Dashboard de admin con React
```

**Entregables**: Frontend completo, Componentes registrados

---

### Día 4: ETAPA 4 + Polish
```
@senior-fullstack-laravel ETAPA 4: Testing & Deployment

- Tests unitarios y feature
- Optimizaciones (queries, cache)
- API documentation
- Deployment checklist
```

**Entregables**: Suite completa, Listo para producción

---

## 📝 Notas Importantes

### ✅ Usa Blade como Base
- Blade es la tecnología principal
- React solo para islas interactivas complejas
- No crear SPAs innecesarias

### ✅ Registra Todo
- Cada componente creado → Tabla de registro
- Cada página → Documentada
- Cada cambio importante → Resumen estado

### ✅ Sigue el Stack
- PHP 8.2+, Laravel 10/11
- Eloquent, Controllers, Requests, Resources
- Blade + React (cuando sea necesario)
- TailwindCSS para styling
- Vite para bundling

### ✅ Testing desde el Inicio
- Tests unitarios para Models y Services
- Feature tests para APIs
- Browser tests para UI crítica

### ✅ Documentación Viva
- Mantén estado actualizado
- Componentes registrados
- Decisiones arquitectónicas documentadas

---

## 🎯 Checklist para Invocar el Contexto

Antes de hacer una solicitud, verifica:

- [ ] Indico la etapa (1, 2, 3 o 4)
- [ ] Describo los requisitos claramente
- [ ] Mencionó si es proyecto nuevo o continuación
- [ ] Especifico stack (debería ser el del contexto)
- [ ] Solicito documentación de estado al finalizar

---

## 📞 Ejemplos de Invocación

**Mal**:
```
@senior-fullstack-laravel Crea un proyecto
```

**Bien**:
```
@senior-fullstack-laravel

ETAPA 1: Fundación

Necesito crear la BD para una aplicación de Tareas:
- Tabla users (name, email, password)
- Tabla tasks (user_id, title, description, status)
- Tabla tags (name, color)
- Tabla task_tags (relación many-to-many)

Incluye modelos, factories y migrations.
```

---

**Versión**: 1.0  
**Especialización**: Laravel Fullstack  
**Estado**: ✅ Listo para Usar
