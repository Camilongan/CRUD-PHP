# 🚀 CRUD PHP & MySQL

Un sistema CRUD (Crear, Leer, Actualizar, Eliminar) simple, limpio y responsivo desarrollado con **PHP** nativo, **MySQL** y estilizado con **Bootstrap 5** y **FontAwesome** para los iconos.

## 📋 Características
- **Registro de personas:** Formulario de entrada con validación de campos obligatorios.
- **Listado interactivo:** Visualización de registros en una tabla responsiva.
- **Modificación de registros:** Edición dinámica de la información existente.
- **Eliminación segura:** Alerta de confirmación con JavaScript antes de eliminar un registro.

---

## 🛠️ Tecnologías Utilizadas
- **Backend:** PHP (PHP 7.4 o superior)
- **Base de Datos:** MySQL
- **Frontend:** HTML5, CSS3, JavaScript
- **Framework CSS:** Bootstrap 5
- **Iconos:** FontAwesome 6

---

## ⚙️ Requisitos Previos
Necesitas un servidor local para ejecutar el proyecto. Se recomienda usar:
- [Laragon](https://laragon.org/) (Recomendado)
- [XAMPP](https://www.apachefriends.org/)
- [WampServer](https://www.wampserver.com/)

---

## 🚀 Instalación y Configuración

### 1. Clonar el repositorio
Clona este repositorio en la carpeta raíz de tu servidor local (ej. `C:/laragon/www/` o `C:/xampp/htdocs/`):
```bash
git clone https://github.com/TU-USUARIO/nombre-repositorio.git
```

### 2. Configurar la Base de Datos
1. Abre **phpMyAdmin** o tu gestor de base de datos preferido.
2. Crea una nueva base de datos llamada `crud_php`.
3. Ejecuta la siguiente consulta SQL para crear la tabla necesaria:

```sql
CREATE DATABASE IF NOT EXISTS crud_php CHARACTER SET utf8 COLLATE utf8_spanish_ci;
USE crud_php;

CREATE TABLE IF NOT EXISTS personas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,
    cedula VARCHAR(20) NOT NULL,
    fecha_nacimiento DATE NOT NULL,
    correo_electronico VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;
```

### 3. Configurar la Conexión en PHP
Si tienes una contraseña o puerto diferente para tu base de datos MySQL, puedes modificar los valores en el archivo [modelo/conexion.php](modelo/conexion.php):
```php
$conexion = new mysqli("localhost", "tu_usuario", "tu_contraseña", "crud_php");
```

### 4. Ejecutar el Proyecto
Abre tu navegador y accede al proyecto:
- Si usas Laragon: `http://crud_php.test` o `http://localhost/crud_php`
- Si usas XAMPP: `http://localhost/crud_php`

---

## 📂 Estructura del Proyecto
```text
crud_php/
├── controlador/
│   ├── registro_persona.php    # Lógica para registrar personas
│   ├── modificar_persona.php   # Lógica para editar personas
│   └── eliminar_persona.php    # Lógica para eliminar personas
├── modelo/
│   └── conexion.php            # Conexión a la base de datos MySQL
├── index.php                   # Vista principal y formulario de registro
├── modificar_persona.php       # Vista del formulario de edición
└── .gitignore                  # Archivos ignorados por Git
```
