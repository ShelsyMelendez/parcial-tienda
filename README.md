Nombre del estudiante: Shelsy Rubi Melendez Rodriguez 
Codigo: SMSS096724


🛒 Parcial Programación Computacional IV

Este proyecto es una aplicación web sencilla que simula una tienda en línea, donde se pueden gestionar productos utilizando PHP y MySQL.

⚙️ Tecnologías utilizadas
PHP
MySQL
XAMPP
HTML y CSS


🔌 Conexión a la base de datos
La conexión a la base de datos se realiza utilizando la extensión mysqli de PHP.
Se valida la conexión mediante la propiedad:
$conn->connect_error
Si ocurre un error en la conexión, el sistema muestra un mensaje y detiene la ejecución, evitando fallos en la aplicación.

🔄 Diferencia entre $_GET y $_POST
$_GET: Envía los datos a través de la URL, por lo que son visibles.
$_POST: Envía los datos de forma oculta, siendo más seguro.

En este proyecto se utilizó $_POST para:

El login de usuarios
El formulario de ingreso de productos

Esto se debe a que es más seguro para el manejo de datos sensibles.

🔐 Riesgos de seguridad
Riesgos identificados:
Inyección SQL
Robo de contraseñas
Acceso no autorizado
Medidas de mitigación:
Validación de datos ingresados
Uso de sesiones en PHP
Implementación de consultas preparadas (recomendado)

🗂️ Diccionario de datos

📋 Tabla: usuarios
| Columna  | Tipo     | Límite | Nulo | Descripción            |
|----------|----------|--------|------|------------------------|
| id       | INT      | -      | NO   | Identificador único    |
| usuario  | VARCHAR  | 50     | NO   | Nombre de usuario      |
| password | VARCHAR  | 100    | NO   | Contraseña             |
| correo   | VARCHAR  | 100    | SI   | Correo electrónico     |
| rol      | VARCHAR  | 20     | NO   | Rol del usuario        |



📋 Tabla: productos
| Columna     | Tipo     | Límite | Nulo | Descripción            |
|-------------|----------|--------|------|------------------------|
| id          | INT      | -      | NO   | Identificador único    |
| nombre      | VARCHAR  | 100    | NO   | Nombre del producto    |
| precio      | DECIMAL  | 10,2   | NO   | Precio                 |
| categoria   | VARCHAR  | 50     | NO   | Categoría              |
| disponible  | BOOLEAN  | -      | NO   | Disponibilidad         |

🚀 Funcionalidades del sistema
Inicio de sesión de usuarios
Validación de acceso mediante sesiones
Ingreso de productos a la base de datos
Visualización de productos
Uso de formularios con select y checkbox
Validación de campos obligatorios

📎 Instrucciones de uso
Iniciar Apache y MySQL en XAMPP
Importar la base de datos en phpMyAdmin
Ejecutar el proyecto en el navegador:

http://localhost/parcial_tienda/login.php

Iniciar sesión con un usuario registrado

