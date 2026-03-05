# 🎯 Agente Laravel Senior Backend Developer - OpenCode

## ✨ ¿Qué es este Agente?

Un agente especializado a nivel OpenCode que actúa como **Senior Backend Developer en Laravel**, capaz de:

✅ Generar código PHP limpio y profesional  
✅ Crear Controllers, Form Requests, Resources, Migrations, Models  
✅ Explicar técnicamente cada implementación  
✅ Generar tablas de test cases automatizadas para Notion  
✅ Aplicar best practices y SOLID principles  
✅ Optimizar queries y seguridad  

---

## 📁 Archivos del Agente

```
.opencode/agents/
├── laravel-senior-backend-developer.md    # Configuración principal del agente
├── SETUP.md                               # Guía de instalación y uso
├── EJEMPLO_COMPLETO.md                    # Ejemplo end-to-end
└── README.md                              # Este archivo
```

---

## 🚀 Inicio Rápido

### 1. Verificar que el Agente está Instalado

```bash
ls -la .opencode/agents/laravel-senior-backend-developer.md
```

### 2. Usar el Agente en OpenCode

Desde la terminal de OpenCode, invoca:

```
@laravel-senior-backend-developer [Tu solicitud aquí]
```

### 3. Ejemplo Básico

```
@laravel-senior-backend-developer

Crea un Controller para gestionar Usuarios con CRUD, Form Requests, 
validaciones de email único y test cases para Notion.
```

---

## 📋 Formato de Respuesta del Agente

El agente siempre retorna:

### **1️⃣ Bloque de Código**
```php
<?php
// Archivo: app/Http/Controllers/UserController.php

namespace App\Http\Controllers;

// Tu código aquí...
```

**Características:**
- Ruta completa del archivo indicada
- Type hints en todos los parámetros
- Comentarios en español
- PSR-12 standards

### **2️⃣ Explicación Técnica**

```
## Explicación Técnica

### Flujo General
- Descripción del proceso paso a paso

### Métodos Principales
- método1(): Qué hace y por qué
- método2(): Qué hace y por qué

### Interacciones BD
- Query 1: Explicación
- Query 2: Explicación

### Validaciones
- Regla 1: Explicación
- Regla 2: Explicación
```

### **3️⃣ Tabla de Test Cases**

```markdown
| ID | TITLE | DESCRIPTION | PRECONDITION | STEPS | DATA | EXPECTED RESULT | ACTUAL RESULT | PASO? |
|TC001|Crear usuario|Verificar creación|BD vacía|1. POST /api/users|{...}|Status 201|[VACÍO]|[VACÍO]|
```

**Importante:** Las columnas `ACTUAL RESULT` y `PASO?` se dejan vacías para que TÚ las completes.

---

## 💡 Ejemplos de Solicitudes

### Ejemplo 1: CRUD Simple
```
@laravel-senior-backend-developer

Necesito un módulo de Categorías:
- Métodos: index, store, update, destroy
- Validaciones: nombre único, máximo 100 caracteres
- Soft deletes
- Test cases para Notion
```

### Ejemplo 2: Lógica Compleja
```
@laravel-senior-backend-developer

Crea un Service para procesar pagos que:
- Valide datos de tarjeta
- Integre con API externa
- Guarde auditoría
- Maneje reintentos y errores
- Incluya test cases
```

### Ejemplo 3: Autorización
```
@laravel-senior-backend-developer

Controller de Admin que:
- Solo administradores accedan (verificar rol)
- Listar, editar, eliminar usuarios
- Log de cambios
- Rate limiting
- Test cases para Notion
```

---

## 🎯 Características del Agente

### ✅ Generación de Código

| Componente | Descripción |
|-----------|------------|
| **Controllers** | Métodos bien estructurados con DRY |
| **Form Requests** | Validación centralizada y reutilizable |
| **Resources** | Transformación JSON consistente |
| **Migrations** | Esquemas con índices y relaciones |
| **Models** | Relaciones Eloquent y scopes |
| **Services** | Lógica de negocio separada |
| **Repositories** | Patrón Repository para persistencia |

### ✅ Explicación Técnica

- **Flujo**: Paso a paso del código
- **Métodos**: Qué hace cada uno
- **BD**: Queries Eloquent ejecutadas
- **Validaciones**: Reglas aplicadas
- **Seguridad**: Middlewares y protecciones
- **Performance**: Optimizaciones sugeridas

### ✅ Test Cases para Notion

| Columna | Contenido |
|---------|-----------|
| ID | TC001, TC002, etc. |
| TITLE | Nombre del test |
| DESCRIPTION | Qué se prueba |
| PRECONDITION | Estado inicial |
| STEPS | Pasos numerados |
| DATA | JSON/valores de entrada |
| EXPECTED RESULT | Resultado esperado |
| ACTUAL RESULT | **VACÍO para el usuario** |
| PASO? | **VACÍO para el usuario** |

---

## 📖 Guía de Uso

### Paso 1: Describe Tu Necesidad

Sé específico sobre:
- Qué funcionalidad necesitas
- Relaciones con otras entidades
- Validaciones requeridas
- Comportamientos especiales

**Ejemplo:**
```
@laravel-senior-backend-developer

Módulo de Pedidos que:
- Tiene relación con Usuario (1 a muchos)
- Tiene relación con Productos (muchos a muchos con cantidad)
- Solo se puede cancelar si está en estado "pending"
- Recalcular total cuando se actualiza cantidad
- Validaciones: email formato, direccion requerida
```

### Paso 2: Recibe el Código

El agente generará:
1. Archivo PHP con código completo
2. Explicación técnica detallada
3. Tabla de test cases

### Paso 3: Copia el Código

Coloca cada archivo en su ruta correcta:
```bash
# Controllers
cp /tmp/UserController.php app/Http/Controllers/

# Requests
cp /tmp/StoreUserRequest.php app/Http/Requests/

# Models
cp /tmp/User.php app/Models/
```

### Paso 4: Ejecuta Migraciones (si aplica)

```bash
php artisan migrate
```

### Paso 5: Copia Test Cases a Notion

1. Selecciona la tabla Markdown generada
2. Copia (Ctrl+C)
3. Abre Notion
4. Crea tabla nueva y pega
5. Completa las columnas vacías

### Paso 6: Realiza Testing Manual

Ejecuta los test cases manualmente y completa:
- **ACTUAL RESULT**: Qué pasó realmente
- **PASO?**: SI/NO, ✓/✗ o PASS/FAIL

---

## 🔒 Seguridad y Best Practices

### ✅ Validación
- Form Requests centralizadas
- Custom validation rules
- Type checking

### ✅ Autenticación
- Laravel's built-in auth
- Policies para autorización
- Gates para permisos

### ✅ Queries
- Prevención N+1 con eager loading
- Índices en columnas consultadas frecuentemente
- Prepared statements automáticas

### ✅ Errores
- Try-catch para operaciones críticas
- Excepciones custom si es necesario
- Logging de eventos importantes

---

## 📚 Documentación Disponible

| Archivo | Propósito |
|---------|-----------|
| `laravel-senior-backend-developer.md` | Especificación completa del agente |
| `SETUP.md` | Cómo instalar y usar el agente |
| `EJEMPLO_COMPLETO.md` | Ejemplo end-to-end con código real |
| `README.md` | Este archivo |

---

## 🤔 Preguntas Frecuentes

### ¿Puedo personalizar el agente?

Sí, edita `.opencode/agents/laravel-senior-backend-developer.md` para cambiar el comportamiento.

### ¿Qué versiones de Laravel soporta?

Oficialmente: Laravel 9.x, 10.x, 11.x (adapta si usas versiones diferentes).

### ¿Genera tests unitarios?

No, el agente se enfoca en **testing manual en Notion** y genera las tablas de casos de prueba.

### ¿Puedo pedir cambios al código generado?

Sí, solicita cambios y el agente generará el código modificado.

### ¿El agente maneja soft deletes?

Sí, implementa SoftDeletes cuando es apropiado y lo explica.

---

## 🚀 Tips y Trucos

### 💡 Solicitudes Efectivas

✅ **Bueno:**
```
@laravel-senior-backend-developer

Crea Controller de Órdenes con:
- Métodos: index (filtrar por usuario), store, cancel
- Validaciones: cantidad > 0, solo cancelar si pendiente
- Relaciones: User (n a 1), OrderItem (1 a n)
- Test cases con datos de ejemplo
```

❌ **No tan bueno:**
```
@laravel-senior-backend-developer

Necesito código de órdenes
```

### 💡 Reutilizar Código

El agente genera código modular y reutilizable. Puedes:
- Copiar patterns a otros Controllers
- Adaptar Form Requests existentes
- Extender Models con nuevos scopes

### 💡 Copiar a Notion

```
1. Selecciona la tabla Markdown
2. Ctrl+C
3. Abre Notion
4. Pega en página
5. Notion convierte automáticamente a tabla nativa
```

---

## 📞 Soporte y Feedback

### Si encuentras un problema:

1. Revisa la descripción del agente en `laravel-senior-backend-developer.md`
2. Consulta el archivo `EJEMPLO_COMPLETO.md`
3. Prueba con una solicitud más simple

### Para reportar bugs o sugerencias:

- Abre issue en el repositorio del proyecto
- Describe el comportamiento esperado vs actual
- Incluye ejemplo de solicitud

---

## 🎓 Próximos Pasos

1. **Prueba Simple**: Solicita un CRUD básico
2. **Revisa el Código**: Entiende la estructura generada
3. **Copia los Test Cases**: A Notion
4. **Haz Testing Manual**: Completa ACTUAL RESULT y PASO?
5. **Solicita Mejoras**: El agente se adapta a tus necesidades

---

## ✨ Características Principales

✅ Código PHP limpio y profesional  
✅ Controllers, Form Requests, Resources, Migrations  
✅ Type hints y PSR-12 standards  
✅ Explicaciones técnicas en español  
✅ Tablas de test cases para Notion  
✅ SOLID principles y clean architecture  
✅ Seguridad: SQL injection safe  
✅ Performance: Eager loading, índices  
✅ Manejo de errores robusto  
✅ Soft deletes y auditoría  

---

## 📝 Versión y Actualizaciones

**Versión**: 1.0  
**Última Actualización**: 2024  
**Laravel Soportado**: 9.x, 10.x, 11.x  
**PHP Mínimo**: 8.1  

---

## 🎉 ¡Estás Listo!

Usa el agente escribiendo:

```
@laravel-senior-backend-developer [Tu solicitud aquí]
```

¡A generar código Laravel limpio y profesional! 🚀
