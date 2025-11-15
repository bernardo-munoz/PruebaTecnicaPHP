# Hospital Prueba - CRUD MVC en PHP (MySQL)

## Resumen
Proyecto de prueba técnica: base de datos `DB_hospital_prueba` con tablas `planes`, `pacientes`, `ingresos`, `cuentas`, `cuentas_detalle`.  
Implementación minimalista en PHP siguiendo patrón MVC para realizar CRUD sobre `cuentas` y `cuentas_detalle`. Código preparado con PDO y buenas prácticas (prepared statements, estructura modular).

## Requisitos
- PHP 8 +
- MySQL
- Servidor web (Apache)

## Instalación rápida
1. Clona el repo:

[git clone https://github.com/bernardo-munoz/Prueba_tecnica_hospital.git](https://github.com/bernardo-munoz/PruebaTecnicaPHP.git)
cd hospital_prueba

Luego ejecutar en consola : php -S localhost:8000 -t public

Ajusta credenciales en config/database.php.

## Importante BASE DE DATOS
Ejecuta el script SQL para crear BD y tablas

## Buenas prácticas incluidas

PDO con prepared statements

MVC y separación de responsabilidades

Post/Redirect/Get

Puntos de mejora: .env, validaciones más exhaustivas, autenticación, tests y manejo de errores más robusto.

## Contacto

Autor: Bernardo0430@gmail.com