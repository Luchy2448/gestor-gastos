# ⚡ Quick Start - Agente Laravel

## 🚀 Uso Inmediato

```bash
@laravel-senior-backend-developer [Tu solicitud aquí]
```

---

## 📋 Plantillas de Solicitudes

### Template 1: CRUD Básico
```
@laravel-senior-backend-developer

Crea un Controller para [ENTIDAD] con:
- Métodos: index, show, store, update, destroy
- Form Requests para validación
- Resource para respuestas JSON
- Validaciones: [TUS REGLAS]
- Test cases para Notion
```

**Ejemplo Completo:**
```
@laravel-senior-backend-developer

Crea un Controller para Clientes con:
- Métodos: index, show, store, update, destroy
- Form Requests para validación
- Resource para respuestas JSON
- Validaciones: email único, nombre requerido (min 3), teléfono válido
- Test cases para Notion
```

---

### Template 2: Con Relaciones
```
@laravel-senior-backend-developer

Crea un Controller para [ENTIDAD] que:
- Pertenece a: [ENTIDAD_PADRE]
- Tiene muchos: [ENTIDAD_HIJO]
- Métodos: [LISTA DE MÉTODOS]
- Validaciones: [REGLAS]
- Solo autorizado a: [PERMISOS]
- Test cases para Notion
```

**Ejemplo Completo:**
```
@laravel-senior-backend-developer

Crea un Controller para Órdenes que:
- Pertenece a Usuario (1 a N)
- Tiene muchos OrderItems (1 a N)
- Métodos: index (solo usuario propios), show, store, cancel
- Validaciones: cliente existe, items tienen stock
- Solo autorizado a: ver propias órdenes o ser admin
- Soft deletes
- Test cases para Notion
```

---

### Template 3: Con Lógica Compleja
```
@laravel-senior-backend-developer

Crea un Service para [FUNCIONALIDAD] que:
- [REQUISITO 1]
- [REQUISITO 2]
- [REQUISITO 3]
- Manejo de errores: [ESTRATEGIA]
- Logging de: [QUÉ LOGUEAR]
- Transacciones: [DÓNDE USAR]
- Test cases para Notion
```

**Ejemplo Completo:**
```
@laravel-senior-backend-developer

Crea un Service para procesar pagos que:
- Valide datos de tarjeta (números, CVV, fecha)
- Integre con API de Stripe (simulada)
- Guarde auditoría de cada intento
- Reintente 3 veces en caso de error temporal
- Manejo de errores: excepciones custom
- Logging de: inicio, intentos, éxito, fallos
- Transacciones: desde validación hasta guardado
- Test cases para Notion
```

---

## 📖 Formatos de Respuesta

Cada respuesta incluye 3 partes:

### 1. Código PHP
```php
<?php
// Archivo: app/Http/Controllers/...

// Tu código aquí
```

**Características:**
- Ruta completa del archivo
- Type hints obligatorios
- Comentarios en español
- PSR-12 standards

### 2. Explicación Técnica
```
## Explicación Técnica

### Flujo General
[Explicación de qué hace]

### Métodos Principales
[Detalle de cada método]

### Interacciones BD
[Queries Eloquent]

### Validaciones
[Reglas aplicadas]
```

### 3. Test Cases para Notion
```markdown
| ID | TITLE | DESCRIPTION | PRECONDITION | STEPS | DATA | EXPECTED RESULT | ACTUAL RESULT | PASO? |
|TC001|...|...|...|...|...|...|[VACÍO]|[VACÍO]|
```

**Importante:** Columnas `ACTUAL RESULT` y `PASO?` quedan vacías para que las completes.

---

## 🎯 Copiar Test Cases a Notion

1. **Selecciona la tabla Markdown** generada por el agente
2. **Copia** (Ctrl+C)
3. **Abre Notion** y crea una página nueva
4. **Pega** (Ctrl+V)
5. **Notion convierte automáticamente** a tabla nativa
6. **Completa las columnas:**
   - ACTUAL RESULT: Qué pasó realmente
   - PASO?: SI/NO o PASS/FAIL

---

## 💻 Archivos Generados - Dónde Copiar

| Componente | Archivo Generado | Ubicación en Proyecto |
|-----------|------------------|----------------------|
| Controller | UserController.php | `app/Http/Controllers/` |
| Form Request (Store) | StoreUserRequest.php | `app/Http/Requests/` |
| Form Request (Update) | UpdateUserRequest.php | `app/Http/Requests/` |
| Resource | UserResource.php | `app/Http/Resources/` |
| Model | User.php | `app/Models/` |
| Migration | create_users_table.php | `database/migrations/` |

---

## 🔧 Después de Copiar el Código

```bash
# Si hay migrations
php artisan migrate

# Si hay cambios en rutas
# Edita routes/api.php

# Ejecuta tests (si usas TDD)
php artisan test

# Verifica el código
php artisan tinker
```

---

## 📚 Documentación Completa

Archivo | Uso
--------|----
`laravel-senior-backend-developer.md` | Especificación completa del agente
`SETUP.md` | Cómo instalar y primeros pasos
`EJEMPLO_COMPLETO.md` | Ejemplo real end-to-end con 15+ test cases
`README.md` | Documentación general
`config.json` | Configuración en formato JSON

---

## ✨ Tips Pro

### ✅ Obtén Mejores Resultados
1. Sé específico en tus solicitudes
2. Incluye contexto de relaciones
3. Menciona validaciones complejas
4. Pide explicación adicional si es necesario

### ✅ Reutiliza Código
- El agente genera código modular
- Puedes adaptar patterns a otros Controllers
- Copiar Form Requests existentes

### ✅ Versiona en Git
```bash
# Después de copiar código
git add .
git commit -m "feat: Agregar módulo de [Entidad]"
```

---

## 🆘 Errores Comunes

### ❌ "Archivo no existe"
```
Solución: Asegúrate de copiar el archivo en la ruta correcta
```

### ❌ "Class not found"
```
Solución: Verifica el namespace coincida con la ruta
```

### ❌ "Table not found"
```
Solución: Ejecuta: php artisan migrate
```

### ❌ "Validation failed"
```
Solución: Revisa los datos enviados contra las reglas de validación
```

---

## 📞 Pedir Ayuda

Si el código generado necesita cambios:

```
@laravel-senior-backend-developer

Modificar el Controller generado anteriormente:
- Cambiar: [QUÉ CAMBIAR]
- Agregar: [QUÉ AGREGAR]
- Remover: [QUÉ REMOVER]
- Mantener: test cases actualizados
```

---

## 🎓 Ejemplos Reales

### Ejemplo 1: Simple
```
@laravel-senior-backend-developer

CRUD de Categorías:
- Validaciones: nombre único, máximo 100 caracteres
- Soft delete
- Test cases
```

### Ejemplo 2: Intermedio
```
@laravel-senior-backend-developer

Módulo de Productos:
- Pertenece a Categoría
- Validaciones: nombre, precio > 0, stock >= 0, SKU único
- Relación con Reviews
- Scopes: inStock(), byCategory()
- Test cases completos
```

### Ejemplo 3: Avanzado
```
@laravel-senior-backend-developer

Sistema de Permisos:
- Roles y Permisos (RBAC)
- Policies para autorización
- Gates para permisos específicos
- Auditoría de cambios
- Rate limiting
- Test cases para Notion
```

---

## 🚀 ¡Comienza Ahora!

```
@laravel-senior-backend-developer Crea tu primer CRUD
```

---

**Versión**: 1.0  
**Última Actualización**: 2024  
**Estado**: ✅ Listo para usar
