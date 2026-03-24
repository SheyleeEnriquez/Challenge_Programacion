# Challenge de programación

## 1. Descripción General

Se desarrolló una aplicación web orientada a la gestión de empleados.
Permite registrar, listar, buscar, editar y eliminar empleados de forma lógica, además de manejar flujos de aprobación y generar reportes generales.

El sistema está diseñado siguiendo buenas prácticas de arquitectura y separación de responsabilidades.

### Arquitectura del sistema

* **Backend:** PHP 8.2 utilizando patrón MVC con capa de servicios
* **Frontend:** AngularJS 1.8 + Bootstrap 4
* **Base de datos:** MySQL / MariaDB con acceso mediante PDO

---

## 2. Descarga del Proyecto

Puede clonar o descargar el proyecto desde el siguiente repositorio:

👉 https://github.com/SheyleeEnriquez/Challenge_Programacion.git

```bash
git clone https://github.com/SheyleeEnriquez/Challenge_Programacion.git
```

---

## 3. Requisitos Previos

Asegúrese de contar con lo siguiente:

* PHP 8.2 instalado
* MySQL o MariaDB activo
* XAMPP (recomendado para entorno local en Windows)
* Editor de código (Visual Studio Code recomendado)

---

## 4. Configuración del Backend

Antes de ejecutar el sistema, verifique el archivo:

```
backend/Config/config.php
```

Confirme que los parámetros de conexión a base de datos coincidan con su entorno local:

```php
'database' => [
    'host' => '127.0.0.1',
    'dbname' => 'employee_challenge',
    'username' => 'root',
    'password' => '',
]
```

---

## 5. Instalación y Ejecución

### En Windows (XAMPP)

#### Paso 1: Importar la Base de Datos

Abra **CMD (no PowerShell)** y ejecute:

```bash
cd /d D:\ChallengeProgramacion

C:\xampp\mysql\bin\mysql.exe -u root -p < database\schema.sql
C:\xampp\mysql\bin\mysql.exe -u root -p employee_challenge < database\seed_provinces.sql
```

---

#### Paso 2: Levantar el servidor backend

```bash
C:\xampp\php\php.exe -S localhost:8000 -t public
```

---

### En Linux (Ubuntu / Debian)

#### Paso 1: Importar la Base de Datos

```bash
cd /ruta/hacia/el/proyecto

mysql -u root -p < database/schema.sql
mysql -u root -p employee_challenge < database/seed_provinces.sql
```

---

#### Paso 2: Levantar el servidor

```bash
php -S localhost:8000 -t public
```

---

## 6. Acceso al Sistema

Una vez levantado el servidor, acceda desde su navegador:

👉 http://localhost:8000

---

### Verificación de la API

* Estado general:
  http://localhost:8000/api

* Conexión a base de datos:
  http://localhost:8000/api/health

---

## 7. Funcionalidades Principales

* Registro de empleados
* Edición de información
* Eliminación lógica (soft delete)
* Búsqueda por nombre y código
* Gestión de estado de aprobación
* Reporte general con ordenamiento

---

## 8. Validaciones Implementadas

* Edad mínima de 18 años
* Validación de correo electrónico
* Validación de teléfono (solo números)
* Validación de nombre y apellido (solo letras)
* Prevención de duplicados (cédula y correo)
* Validaciones tanto en frontend como backend

---

## 9. Consideraciones Técnicas

* Eliminación lógica mediante campo `deleted_at`
* Arquitectura MVC en backend
* Uso de PDO para consultas seguras
* Separación de capas: Controller, Service, Model
* AngularJS estructurado por módulos

---

## 10. Solución de Problemas

### Error: mysql no reconocido

Use la ruta completa:

```bash
C:\xampp\mysql\bin\mysql.exe
```

---

### Error en PowerShell con "<"

Use CMD o Git Bash en lugar de PowerShell

---

### Error de conexión a base de datos

Verifique:

* credenciales en `config.php`
* puerto de MySQL
* servicio activo en XAMPP

---
