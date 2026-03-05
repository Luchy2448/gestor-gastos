# 🚀 Setup del Agente Laravel Senior Backend Developer

## ✅ Instalación

El agente ha sido creado en:
```
.opencode/agents/laravel-senior-backend-developer.md
```

### Paso 1: Verificar Instalación
```bash
# El archivo debe existir en tu proyecto
ls -la .opencode/agents/laravel-senior-backend-developer.md
```

### Paso 2: Usar el Agente

Desde OpenCode, invoca el agente con:

```
@laravel-senior-backend-developer [Tu solicitud aquí]
```

---

## 📝 Ejemplos de Solicitudes

### Ejemplo 1: CRUD Completo
```
@laravel-senior-backend-developer

Necesito un módulo completo de Clientes:
- Crear Controller con métodos: index, show, store, update, destroy
- Form Request para validación centralizada
- Resource para transformar respuestas
- Relación: Cliente tiene muchas Órdenes
- Validaciones: 
  * Email único
  * Nombre requerido (min 3 caracteres)
  * Teléfono formato válido
- Incluir test cases para Notion
```

### Ejemplo 2: Operaciones Complejas
```
@laravel-senior-backend-developer

Crea un Service para procesar pagos:
- Validar datos de tarjeta
- Comunicar con API externa (simulada)
- Guardar transacción en BD
- Manejar errores y reintentos
- Logging de operaciones
- Incluye test cases para Notion
```

### Ejemplo 3: Autorización y Seguridad
```
@laravel-senior-backend-developer

Implementa un Controller de Admin que:
- Solo administradores pueden acceder (verificar rol)
- Listar, editar, eliminar usuarios
- Cambiar roles de usuarios
- Log de cambios en auditoria
- Rate limiting: máx 100 requests/hora
- Test cases para Notion
```

---

## 🎯 Estructura de Respuesta Esperada

Cada respuesta del agente incluirá:

### 1. 📄 Código PHP Limpio
- Archivo con ruta completa
- Type hints completos
- Comentarios en español
- Siguiendo PSR-12

### 2. 📖 Explicación Técnica
- Flujo del código
- Métodos principales
- Interacciones BD (Eloquent)
- Validaciones aplicadas
- Middlewares/Autenticación

### 3. ✅ Tabla Test Cases para Notion
Markdown con 9 columnas:
```
| ID | TITLE | DESCRIPTION | PRECONDITION | STEPS | DATA | EXPECTED RESULT | ACTUAL RESULT | PASO? |
|TC001|...|...|...|...|...|...|[vacío]|[vacío]|
```

---

## 💡 Tips Importantes

1. **Columnas Vacías**: `ACTUAL RESULT` y `PASO?` quedarán vacías para que TÚ las completes en Notion.

2. **Copiar a Notion**: 
   - Selecciona la tabla Markdown
   - Copia y pega en Notion
   - Notion auto-convertirá a tabla nativa

3. **Reutilizar Código**: El agente genera código modular y reutilizable

4. **Consultar Dudas**: Puedes pedir explicaciones adicionales en cualquier momento

---

## 🔧 Configuración Avanzada (Opcional)

Si necesitas customizar el agente, edita el archivo:
```
.opencode/agents/laravel-senior-backend-developer.md
```

---

## ✨ Características Principales

✅ Generación de código PHP con Laravel best practices  
✅ Controllers, Form Requests, Resources, Migrations, Models  
✅ Explicaciones técnicas detalladas en español  
✅ Tablas de test cases listas para Notion  
✅ SOLID principles y arquitectura limpia  
✅ Seguridad: SQL injection safe, validaciones robustas  
✅ Optimización: Eager loading, índices sugeridos  
✅ Manejo de errores y excepciones  

---

## 🎓 Próximos Pasos

1. Prueba el agente con una solicitud simple
2. Revisa la tabla de test cases generada
3. Copia y pega los test cases a Notion
4. Completa las columnas ACTUAL RESULT y PASO? mientras haces testing

¡Estás listo para generar código Laravel limpio y profesional! 🚀
