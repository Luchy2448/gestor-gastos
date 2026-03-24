# Feature Test Plan (FTP) - SX-860
## User Story: GestorGastosMVP : AUTH : Completar un formulario con mis datos básicos

---

## HAPPY PATH - Funcionalidad Positiva

- **SX-860: TC1: Registro de usuario con datos válidos**
  - Parametrización/Contexto: email=usuario@ejemplo.com, contraseña=Segura123, confirma=Segura123

---

## NEGATIVOS - Validación de Campos Requeridos

- **SX-860: TC2: Rechazo de registro cuando email está vacío**
  - Parametrización/Contexto: email="", contraseña=Segura123, confirmación=Segura123

- **SX-860: TC3: Rechazo de registro cuando contraseña está vacía**
  - Parametrización/Contexto: email=usuario@ejemplo.com, contraseña="", confirmación=""

- **SX-860: TC4: Rechazo de registro cuando confirmación de contraseña está vacía**
  - Parametrización/Contexto: email=usuario@ejemplo.com, contraseña=Segura123, confirmación=""

- **SX-860: TC5: Rechazo de registro cuando todos los campos están vacíos**
  - Parametrización/Contexto: email="", contraseña="", confirmación=""

---

## NEGATIVOS - Validación de Formato de Email

- **SX-860: TC6: Rechazo de email sin símbolo @**
  - Parametrización/Contexto: email=usuarioejemplo.com

- **SX-860: TC7: Rechazo de email con @ pero sin dominio**
  - Parametrización/Contexto: email=usuario@

- **SX-860: TC8: Rechazo de email con @ pero sin usuario local**
  - Parametrización/Contexto: email=@ejemplo.com

- **SX-860: TC9: Rechazo de email con espacio en blanco**
  - Parametrización/Contexto: email=usuario @dominio.com

- **SX-860: TC10: Rechazo de email sin extensión de dominio**
  - Parametrización/Contexto: email=usuario@dominio

---

## NEGATIVOS - Validación de Email Duplicado

- **SX-860: TC11: Rechazo de registro cuando email ya existe en el sistema**
  - Parametrización/Contexto: email=existente@ejemplo.com (previamente registrado), contraseña=Segura123, muestra enlace a Login

---

## NEGATIVOS - Validación de Requisitos de Contraseña

- **SX-860: TC12: Rechazo de contraseña menor a 8 caracteres**
  - Parametrización/Contexto: contraseña=pass

- **SX-860: TC13: Rechazo de contraseña sin mayúscula**
  - Parametrización/Contexto: contraseña=password

- **SX-860: TC14: Rechazo de contraseña sin número**
  - Parametrización/Contexto: contraseña=12345678

- **SX-860: TC15: Rechazo de contraseña con solo 4 caracteres**
  - Parametrización/Contexto: contraseña=Pass1

- **SX-860: TC16: Rechazo de contraseña con 7 caracteres y requisitos parciales**
  - Parametrización/Contexto: contraseña=passwor1

---

## NEGATIVOS - Validación de Coincidencia de Contraseña

- **SX-860: TC17: Rechazo cuando contraseñas no coinciden**
  - Parametrización/Contexto: contraseña=Segura123, confirmación=Segura124, campos se limpian post-error

---

## CASOS LÍMITE - Edge Cases

- **SX-860: TC18: Registro exitoso con email muy corto (mínimo válido)**
  - Parametrización/Contexto: email=a@b.co, contraseña=Segura123

- **SX-860: TC19: Registro exitoso con email con caracteres especiales válidos**
  - Parametrización/Contexto: email=usuario.123+tag@ejemplo.com, contraseña=Segura123

- **SX-860: TC20: Registro exitoso con email de dominio de dos niveles**
  - Parametrización/Contexto: email=usuario@ejemplo.co.uk, contraseña=Segura123

- **SX-860: TC21: Registro exitoso con email muy largo (cercano a límite de 254 caracteres)**
  - Parametrización/Contexto: email=aaaa...aaaa@ejemplo.com (254 caracteres), contraseña=Segura123

- **SX-860: TC22: Registro exitoso con contraseña que incluye caracteres especiales y acentos**
  - Parametrización/Contexto: email=usuario@ejemplo.com, contraseña=P@ssw0rd#á

---

## NO FUNCIONALES - Seguridad

- **SX-860: TC23: Campo de contraseña muestra caracteres enmascarados [NF]**
  - Parametrización/Contexto: ingreso de caracteres en campo contraseña, debe mostrar asteriscos

- **SX-860: TC24: Campo de confirmación de contraseña muestra caracteres enmascarados [NF]**
  - Parametrización/Contexto: ingreso de caracteres en campo confirmación, debe mostrar asteriscos

---

## NO FUNCIONALES - Usabilidad e Interacción

- **SX-860: TC25: Botón Registrar está deshabilitado en carga inicial [NF]**
  - Parametrización/Contexto: pantalla carga, botón visible pero deshabilitado hasta que campos sean válidos

- **SX-860: TC26: Retención de email válido tras error de validación [NF]**
  - Parametrización/Contexto: email válido, contraseña inválida, email permanece en campo, contraseña se limpia

---

## RESUMEN DE COBERTURA

| Categoría | Cantidad | Descripción |
| :--- | :--- | :--- |
| Happy Path | 1 | Registro exitoso con datos válidos |
| Campos Requeridos | 4 | Validación de campos obligatorios vacíos |
| Formato de Email | 5 | Validación de estructura de email |
| Email Duplicado | 1 | Validación de email único |
| Requisitos de Contraseña | 5 | Validación de políticas de contraseña |
| Coincidencia de Contraseña | 1 | Validación de confirmación |
| Casos Límite | 5 | Edge cases con límites de entrada |
| No Funcionales | 4 | Seguridad y Usabilidad |
| **TOTAL** | **26 Casos de Prueba** | Cobertura exhaustiva |

