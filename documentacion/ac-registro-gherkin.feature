Feature: Registro de usuario nuevo
  Como usuario nuevo
  Quiero completar un formulario de registro con email y contraseña
  Para crear una cuenta en la aplicación

  Background:
    Given que estoy en la pantalla de Registro

  # HAPPY PATH
  Scenario: Usuario nuevo se registra exitosamente con datos válidos
    When ingreso un email válido no registrado (ej: usuario@ejemplo.com)
    And ingreso una contraseña que cumple requisitos (mín. 8 caracteres, con mayúscula y número)
    And confirmo la misma contraseña en el campo de confirmación
    And hago clic en el botón 'Registrar'
    Then mi cuenta es creada exitosamente en el sistema
    And soy redirigido a la pantalla de Login
    And veo un mensaje de bienvenida "Registro exitoso. Por favor inicia sesión"

  # VALIDACIÓN DE CAMPOS VACÍOS - NEGATIVOS
  Scenario Outline: Validación de campos requeridos vacíos
    When ingreso "<email>" en el campo de email
    And ingreso "<contraseña>" en el campo de contraseña
    And confirmo "<confirmacion>" en el campo de confirmación
    And hago clic en 'Registrar'
    Then veo un mensaje de error "<mensaje_error>"
    And la cuenta NO es creada

    Examples:
      | email                | contraseña   | confirmacion | mensaje_error                          |
      |                      | Segura123    | Segura123    | El email es requerido                  |
      | usuario@ejemplo.com  |              |              | La contraseña es requerida             |
      | usuario@ejemplo.com  | Segura123    |              | Debes confirmar tu contraseña          |
      |                      |              |              | El email es requerido                  |

  # VALIDACIÓN DE EMAIL - NEGATIVOS
  Scenario Outline: Validación de formato de email inválido
    When ingreso un email con formato inválido "<email_invalido>"
    And ingreso una contraseña válida
    And confirmo la contraseña
    And hago clic en 'Registrar'
    Then veo un mensaje de error "Por favor ingresa un email válido"
    And la cuenta NO es creada
    And el foco regresa al campo de email

    Examples:
      | email_invalido      |
      | usuarioejemplo.com  |
      | usuario@            |
      | @ejemplo.com        |
      | usuario @dominio.com |
      | usuario@dominio     |

  Scenario: Email ya registrado en el sistema
    When ingreso un email que ya existe en la base de datos (ej: existente@ejemplo.com)
    And ingreso una contraseña válida
    And confirmo la contraseña
    And hago clic en 'Registrar'
    Then veo un mensaje de error "Este email ya está registrado. ¿Deseas iniciar sesión?"
    And la cuenta NO es creada
    And se muestra un enlace para ir al Login

  # VALIDACIÓN DE CONTRASEÑA - NEGATIVOS
  Scenario Outline: Validación de contraseña insuficiente
    When ingreso un email válido
    And ingreso una contraseña que NO cumple requisitos "<contraseña_invalida>"
    And confirmo la contraseña
    And hago clic en 'Registrar'
    Then veo un mensaje de error "La contraseña debe tener mínimo 8 caracteres, incluir mayúscula y número"
    And la cuenta NO es creada

    Examples:
      | contraseña_invalida |
      | pass                |
      | password            |
      | 12345678            |
      | Pass1               |
      | passwor1            |

  Scenario: Las contraseñas no coinciden
    When ingreso un email válido
    And ingreso una contraseña válida en el campo de contraseña (ej: Segura123)
    And ingreso una contraseña diferente en el campo de confirmación (ej: Segura124)
    And hago clic en 'Registrar'
    Then veo un mensaje de error "Las contraseñas no coinciden"
    And la cuenta NO es creada
    And los campos de contraseña se limpian por seguridad

  # CASOS LÍMITE - EDGE CASES
  Scenario Outline: Manejo de casos límite de entrada
    When ingreso "<email_test>" en el campo de email
    And ingreso "<contraseña_test>" en el campo de contraseña
    And confirmo "<confirmacion_test>" en el campo de confirmación
    And hago clic en 'Registrar'
    Then "<resultado>"

    Examples:
      | email_test                                                                                                                                                                                                  | contraseña_test    | confirmacion_test  | resultado                                                  |
      | a@b.co                                                                                                                                                                                                      | Segura123          | Segura123          | mi cuenta es creada exitosamente                           |
      | usuario.123+tag@ejemplo.com                                                                                                                                                                                 | Segura123          | Segura123          | mi cuenta es creada exitosamente                           |
      | usuario@ejemplo.co.uk                                                                                                                                                                                       | P@ssw0rd#á         | P@ssw0rd#á         | mi cuenta es creada exitosamente                           |
      | aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa@ejemplo.com | Segura123          | Segura123          | mi cuenta es creada exitosamente                           |

  # ASPECTOS NO FUNCIONALES - SEGURIDAD Y UX
  Scenario: Campo de contraseña se muestra enmascarado
    When ingreso caracteres en el campo de contraseña
    Then todos los caracteres se muestran como asteriscos (*)
    And los caracteres ingresados NO son visibles en pantalla

  Scenario: Campo de confirmación de contraseña también está enmascarado
    When ingreso caracteres en el campo de confirmación de contraseña
    Then todos los caracteres se muestran como asteriscos (*)
    And los caracteres ingresados NO son visibles en pantalla

  Scenario: Botón Registrar está deshabilitado inicialmente
    When la pantalla carga
    Then el botón 'Registrar' está visible pero deshabilitado
    And se habilita solo cuando todos los campos tienen contenido válido

  Scenario: El email no se pierde si hay error de validación
    When ingreso un email válido
    And ingreso una contraseña inválida
    And confirmo y el sistema rechaza el registro
    Then el email sigue visible en el campo de email
    And los campos de contraseña se limpian por seguridad
