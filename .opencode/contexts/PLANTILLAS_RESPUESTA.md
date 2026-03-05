# 📝 Plantillas de Respuesta - Senior Fullstack Context

## 🎯 Plantilla: Documentación de Estado (General)

```markdown
## 📊 Estado Actual - ETAPA [N]: [Nombre Etapa]

### ✅ Completado en Esta Sesión

**Base de Datos & Modelos:**
- [x] Migration `create_[tabla]_table`
- [x] Model `[Modelo]` con relaciones
- [x] Factories para testing

**Backend / API:**
- [x] `[Modelo]Controller` con métodos CRUD/REST
- [x] Form Requests para validación
- [x] API Resources para transformación
- [x] Routes en `routes/api.php`
- [x] Feature tests

**Frontend:**
- [x] Componentes Blade creados
- [x] Vistas principales
- [x] Componentes React (islas)
- [x] Styling con TailwindCSS

**Autenticación & Autorización:**
- [x] Policies configuradas
- [x] Middleware personalizado (si aplica)
- [x] Authorization checks

### ⏳ Por Completar en Esta Etapa

- [ ] [Item 1]
- [ ] [Item 2]
- [ ] [Item 3]

### 📦 Componentes Registrados (Librería)

| Componente | Ubicación | Invocación | Props | Estado |
|-----------|-----------|-----------|-------|--------|
| Button | `resources/views/components/ui/button.blade.php` | `<x-button type="submit">` | type, size, variant, disabled | ✅ |
| Input | `resources/views/components/form/input.blade.php` | `<x-input name="email" />` | name, label, type, required | ✅ |
| [Más...] | ... | ... | ... | ... |

### 🔗 Dependencias Externas Añadidas

```json
{
  "require": {
    "laravel/sanctum": "^3.0",
    "spatie/laravel-permission": "^6.0"
  },
  "require-dev": {
    "pestphp/pest": "^2.0"
  }
}
```

Instalar con:
```bash
composer install
npm install
```

### 📁 Archivos Generados

**Modelos:**
- `app/Models/User.php`
- `app/Models/Post.php`

**Controllers:**
- `app/Http/Controllers/Api/UserController.php`
- `app/Http/Controllers/Api/PostController.php`

**Requests:**
- `app/Http/Requests/StoreUserRequest.php`
- `app/Http/Requests/UpdateUserRequest.php`

**Resources:**
- `app/Http/Resources/UserResource.php`
- `app/Http/Resources/PostResource.php`

**Componentes Blade:**
- `resources/views/components/ui/button.blade.php`
- `resources/views/components/form/input.blade.php`

**Vistas:**
- `resources/views/pages/users/index.blade.php`
- `resources/views/pages/users/create.blade.php`
- `resources/views/pages/users/edit.blade.php`

**React:**
- `resources/js/components/Dashboard/StatCard.jsx`
- `resources/js/components/Dashboard/Chart.jsx`

### 📝 Decisiones de Arquitectura

**Separación de capas:**
- Controllers: Ligeros, solo enrutamiento/response
- Services: Lógica de negocio compleja
- Repositories: Acceso a datos (si aplica)

**Validación:**
- Form Requests centralizadas
- Validación del lado del cliente con Alpine.js
- Validación con React hooks (para componentes complejos)

**Performance:**
- Eager loading en todas las queries
- Paginación: 15 items por página por defecto
- Índices en columnas foreign keys

**Seguridad:**
- CSRF protection automático
- Authorization checks en todos los endpoints
- Soft deletes donde aplica

### 🎯 Próxima Etapa

**ETAPA [N+1]: [Nombre Siguiente]**

Tareas a realizar:
1. [Tarea 1]
2. [Tarea 2]
3. [Tarea 3]

Tiempo estimado: [XX] minutos

Solicitud sugerida:
```
@senior-fullstack-laravel ETAPA [N+1]: [Descripción]

Requisitos:
- [Req 1]
- [Req 2]
```
```

---

## 🎯 Plantilla: Registro de Componente

```markdown
### 📦 Componente: [Nombre Componente]

**Tipo**: Blade / React  
**Ubicación**: `resources/views/components/[tipo]/[nombre].blade.php`  
**Namespace**: `components.[tipo].[nombre]`

---

### 📌 Invocación

```blade
<x-[nombre] prop1="value" prop2="value">
  Contenido del slot
</x-[nombre]>
```

---

### 📋 Props / Parámetros

| Parámetro | Tipo | Obligatorio | Default | Descripción |
|-----------|------|-----------|---------|------------|
| prop1 | string | Sí | - | Descripción de prop1 |
| prop2 | string / array | No | null | Descripción de prop2 |
| class | string | No | - | Clases CSS adicionales |

---

### 💡 Ejemplos de Uso

**Uso básico:**
```blade
<x-button type="submit">
  Guardar cambios
</x-button>
```

**Con props:**
```blade
<x-button 
  type="submit" 
  size="lg" 
  variant="primary"
  disabled="false"
>
  Guardar cambios
</x-button>
```

**En formulario completo:**
```blade
<form method="POST" action="/users" class="space-y-4">
  @csrf
  
  <x-input 
    name="name" 
    label="Nombre" 
    type="text" 
    required 
    :value="old('name')"
  />
  
  <x-input 
    name="email" 
    label="Email" 
    type="email" 
    required 
    :value="old('email')"
  />
  
  <x-input 
    name="password" 
    label="Contraseña" 
    type="password" 
    required
  />
  
  <x-button type="submit" size="lg">
    Crear usuario
  </x-button>
</form>
```

---

### 🎨 Slots (si aplica)

| Slot | Descripción | Obligatorio |
|------|------------|-----------|
| default | Contenido principal | Sí |
| header | Contenido del header (cards) | No |
| footer | Contenido del footer | No |

Ejemplo de uso con slots:
```blade
<x-card>
  <x-slot:header>
    Título de la Card
  </x-slot:header>
  
  Contenido principal
  
  <x-slot:footer>
    Pie de página
  </x-slot:footer>
</x-card>
```

---

### 🔗 Dependencias

- **CSS Framework**: TailwindCSS
- **JS**: Alpine.js (para interactividad)
- **Icons** (si aplica): Heroicons

---

### 📄 Código Fuente

```blade
<!-- resources/views/components/[tipo]/[nombre].blade.php -->

@props([
    'prop1' => null,
    'prop2' => 'default_value',
])

<div {{ $attributes->merge(['class' => 'base-classes']) }}>
    <!-- Contenido del componente -->
    {{ $slot }}
</div>
```

---

### ✅ Estado

- **Creado**: [Fecha]
- **Última actualización**: [Fecha]
- **Status**: ✅ Completado
- **Testing**: ✅ Testeado manualmente

---

### 🔄 Relacionados

- Componente relacionado 1: `<x-related1 />`
- Componente relacionado 2: `<x-related2 />`

---

### 📝 Notas

- [Nota 1 sobre el componente]
- [Nota 2 sobre el componente]
```

---

## 📊 Plantilla: Resumen de Etapa Completada

```markdown
## ✅ ETAPA [N]: [Nombre] - COMPLETADA

### 📈 Resumen de Entregables

**Total de horas de trabajo**: [X.X] horas  
**Archivos creados**: [X] archivos  
**Líneas de código**: [XXX] líneas  
**Componentes creados**: [X] componentes  
**Tests escritos**: [X] tests  

---

### 📦 Entregables Finales

#### Base de Datos
- [x] Tablas creadas (X tablas)
- [x] Relaciones configuradas
- [x] Índices optimizados
- [x] Seeders para datos iniciales

#### Backend
- [x] Controllers creados (X controllers)
- [x] Validations (Form Requests)
- [x] Transformations (Resources)
- [x] Services para lógica compleja
- [x] Routes API configuradas
- [x] Autenticación implementada
- [x] Autorización (Policies) configurada

#### Frontend
- [x] Componentes Blade (X componentes)
- [x] Vistas HTML (X vistas)
- [x] React Islas (X componentes React)
- [x] Styling con TailwindCSS
- [x] Responsive Design
- [x] Validación del lado del cliente

#### Testing & Documentación
- [x] Feature tests para API (X tests)
- [x] Unit tests para Models (X tests)
- [x] API documentation
- [x] Code comments

---

### 📊 Métricas

| Métrica | Valor |
|---------|-------|
| Controllers creados | X |
| Models creados | X |
| Componentes Blade | X |
| Componentes React | X |
| Tests feature | X |
| Tests unit | X |
| Coverage | XX% |

---

### 📚 Librería de Componentes (Actualizada)

[Incluir tabla de todos los componentes creados]

---

### 🎯 Próxima Etapa

La siguiente etapa es: **ETAPA [N+1]: [Nombre]**

Se espera iniciar con:
```
@senior-fullstack-laravel ETAPA [N+1]: [Descripción breve]

Requisitos:
- [Item 1]
- [Item 2]
```

---

### 📋 Checklist para Antes de Continuar

- [ ] Código commiteado a Git
- [ ] Migrations ejecutadas
- [ ] Tests pasando (100% ✅)
- [ ] No hay warnings o errores
- [ ] Documentación actualizada
- [ ] Componentes registrados
- [ ] Stack implementado correctamente

---

### 🔄 Cambios Importantes

- Decisión arquitectónica 1: [Explicación]
- Decisión arquitectónica 2: [Explicación]
- Tech stack change (si aplica): [Explicación]

---

### 📝 Notas Finales

- [Nota importante 1]
- [Nota importante 2]
- [Recomendación 1]
```

---

## 🚀 Plantilla: Inicio Nuevo Proyecto (ETAPA 1)

```markdown
## 🚀 Nuevo Proyecto - ETAPA 1: Fundación

### 📋 Resumen de Requerimientos

**Nombre del proyecto**: [Nombre]  
**Descripción**: [Descripción breve]  
**Tipo**: Web application / SPA / API / Etc  

---

### 📊 Diseño de Base de Datos

**Tabla 1: [nombre_tabla]**

| Columna | Tipo | Null | Default | Índice | Descripción |
|---------|------|------|---------|--------|------------|
| id | bigint | No | - | PRIMARY | Identificador único |
| [col1] | [type] | [null] | [default] | [idx] | [descripción] |

**Tabla 2: [nombre_tabla]**
[Similar a arriba]

---

### 🔗 Relaciones

```
[Tabla 1] → (1:N) → [Tabla 2]
[Tabla 2] → (N:M) → [Tabla 3]
```

---

### ✅ Completado

- [x] Migrations creadas
- [x] Models con relaciones
- [x] Factories para testing
- [x] Seeders básicos
- [x] `php artisan migrate` ejecutado

---

### 📦 Archivos Generados

- Migrations: [X] archivo(s)
- Models: [X] archivo(s)
- Factories: [X] archivo(s)
- Seeders: [X] archivo(s)

---

### 🎯 Próximo Paso

ETAPA 2: Implementar API REST
```

---

**Versión**: 1.0  
**Última Actualización**: 2024  
**Estado**: ✅ Listo para Usar
