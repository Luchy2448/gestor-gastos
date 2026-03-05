# ⚡ Referencia Rápida - Senior Fullstack Context

## 🚀 Invocación Rápida

```bash
# ETAPA 1: Fundación
@senior-fullstack-laravel ETAPA 1: Crea BD para blog (users, posts, comments)

# ETAPA 2: API
@senior-fullstack-laravel ETAPA 2: API REST CRUD para posts

# ETAPA 3: UI
@senior-fullstack-laravel ETAPA 3: Componentes Blade + React dashboard

# ETAPA 4: Testing
@senior-fullstack-laravel ETAPA 4: Tests + optimizaciones + deployment
```

---

## 📋 Las 4 Etapas en 1 Página

| Etapa | Duración | Qué Hacemos | Entregables |
|-------|----------|-----------|------------|
| **1: Fundación** | 30-60 min | Diseño BD, Modelos, Factories | Migrations, Models, DB setup |
| **2: Lógica de Negocio** | 60-120 min | Controllers, Validations, Services, API | REST API completa, Tests |
| **3: UI/Componentes** | 60-90 min | Blade components, Vistas, React islas | Frontend completo, Registro |
| **4: Testing & Deploy** | 30-60 min | Tests, Optimizaciones, Docs | Suite de tests, Deployment |

---

## 🎯 Solicitud Ideal - Plantilla

```
@senior-fullstack-laravel

ETAPA [N]: [Nombre Etapa]

Proyecto: [Nombre del proyecto]
Descripción: [Qué hace el proyecto]

Requisitos:
- [Requisito 1]
- [Requisito 2]
- [Requisito 3]

Tecnologías especiales (si aplica):
- [Tech 1]
- [Tech 2]

Notas:
- [Nota 1]
- [Nota 2]
```

---

## 📦 Componentes Típicos por Etapa

### ETAPA 3: Componentes Blade Comunes

```blade
<!-- Formularios -->
<x-input name="email" label="Email" type="email" />
<x-textarea name="bio" label="Bio" rows="4" />
<x-select name="role" label="Rol" :options="$roles" />
<x-checkbox name="terms" label="Acepto términos" />
<x-button type="submit" size="lg">Enviar</x-button>

<!-- UI Básica -->
<x-card title="Título" subtitle="Subtítulo">Contenido</x-card>
<x-alert type="success">¡Éxito!</x-alert>
<x-badge text="Nuevo" variant="blue" />
<x-divider />

<!-- Layout -->
<x-header />
<x-sidebar :items="$menuItems" />
<x-footer />

<!-- Tabla -->
<x-table :headers="['Nombre', 'Email', 'Rol']" :data="$users">
  @foreach($users as $user)
    <tr>
      <td>{{ $user->name }}</td>
      <td>{{ $user->email }}</td>
      <td>{{ $user->role }}</td>
    </tr>
  @endforeach
</x-table>
```

---

## 📊 Estructura de Carpetas Rápida

```
app/
├── Http/Controllers/Api/      → API Controllers
├── Http/Controllers/Web/      → Web Controllers
├── Http/Requests/             → Validadores
├── Http/Resources/            → API Resources
├── Models/                    → Eloquent Models
├── Services/                  → Lógica negocio
└── Policies/                  → Autorización

resources/
├── views/components/form/     → Input, Select, etc
├── views/components/ui/       → Button, Card, Modal
├── views/pages/               → Vistas principales
├── js/components/             → React components
└── css/                        → Styling
```

---

## 🔧 Comandos Esenciales

```bash
# Setup inicial
composer create-project laravel/laravel proyecto
cd proyecto
npm install

# Migrations
php artisan make:model User -m
php artisan migrate

# Controladores
php artisan make:controller Api/UserController --api
php artisan make:request StoreUserRequest

# Componentes
php artisan make:component button
php artisan make:component form/input

# Testing
php artisan test
npm run dev / npm run build
```

---

## ✅ Al Finalizar Cada Sesión

Recibirás:
1. ✅ **Qué se completó** (lista detallada)
2. ⏳ **Qué falta** en la etapa actual
3. 📦 **Componentes registrados** (tabla con invocación)
4. 📝 **Dependencias añadidas** (si las hay)
5. 🎯 **Próximos pasos** (acciones siguientes)

---

## 📞 Ejemplos de Uso Real

### Ejemplo 1: Sistema de Tickets
```
@senior-fullstack-laravel ETAPA 1

Proyecto: Sistema de Tickets IT
- Users (empleados)
- Tickets (con status, priority, assigned_to)
- Comments en tickets
- Attachments en tickets
```

### Ejemplo 2: Continuar con API
```
@senior-fullstack-laravel ETAPA 2

Proyecto: Sistema de Tickets (continuación)

Necesito:
- API REST para gestionar tickets
- Filtrado por status, prioridad, asignado
- Autorización: solo se pueden ver propios o asignados
- Notificaciones por email cuando se asigna ticket
```

### Ejemplo 3: Frontend
```
@senior-fullstack-laravel ETAPA 3

Necesito:
- Página de listado de tickets (filtrable, paginado)
- Detalle de ticket con comments
- Dashboard con estadísticas (React)
- Formulario de crear/editar ticket
```

---

## 🎯 Checklist de Solicitud

Antes de invocar:
- [ ] Indicar etapa (1, 2, 3 o 4)
- [ ] Describir qué se necesita
- [ ] Si es proyecto nuevo o continuación
- [ ] Requisitos específicos
- [ ] Solicitar documentación de estado

---

## 📖 Para Más Información

Consulta:
- `senior-fullstack-laravel.md` → Especificación completa
- `GUIA_CONTEXTO.md` → Guía detallada con ejemplos
- `PLANTILLAS_RESPUESTA.md` → Cómo estructuraré las respuestas

---

**Versión**: 1.0  
**Última Actualización**: 2024  
**Estado**: ✅ Listo para Usar
