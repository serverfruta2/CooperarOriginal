# 🧾 Proyecto Cooperadora

## 🏫 Descripción general

El **Proyecto Cooperadora** es un sistema web desarrollado para la **gestión integral de cooperadoras escolares e institucionales**, orientado a modernizar los procesos administrativos, centralizar la información y facilitar el control de inscripciones, cursos y pagos.

Su principal objetivo es **digitalizar las tareas de administración** que comúnmente se realizan en papel o planillas, brindando una herramienta práctica, eficiente y segura para el personal administrativo y los equipos directivos.

El sistema permite registrar personas, asignarlas a instituciones, gestionar cursos (como talleres o capacitaciones) e inscribir participantes, todo dentro de un entorno intuitivo, centralizado y accesible desde cualquier navegador.

---

## 🎯 Objetivos principales

- Simplificar la **gestión de personas, instituciones y cursos** dentro de la cooperadora.  
- Permitir el **registro rápido y seguro** de inscripciones y pagos.  
- Generar **estadísticas y reportes automáticos** para mejorar la toma de decisiones.  
- Reducir la carga administrativa y los errores asociados al manejo manual de datos.  
- Promover la **transparencia y trazabilidad** de la información institucional.

---

## 💡 Propósito del sistema

El sistema busca ser una **plataforma de apoyo administrativo** para las instituciones que trabajan con cooperadoras, permitiendo:

- Mantener actualizada la base de datos de socios, alumnos o beneficiarios.  
- Asociar personas a una o más instituciones de manera flexible.  
- Administrar cursos y turnos con claridad.  
- Llevar un seguimiento detallado de las inscripciones y los pagos.  
- Visualizar información resumida mediante un **panel de estadísticas interactivas**.  

De esta manera, el sistema no solo agiliza las tareas cotidianas, sino que también contribuye a una mejor **organización institucional y control financiero**.

---

## ⚙️ Principales funcionalidades

### 👥 Gestión de personas
Permite registrar, modificar y consultar los datos personales de cada individuo asociado a la cooperadora (nombre, apellido, DNI, domicilio, etc.).  
Cada persona puede estar vinculada a una o más instituciones.

### 🏫 Gestión de instituciones
Ofrece la posibilidad de registrar instituciones y vincularlas con las personas que forman parte de ellas.  
Esto permite llevar un control claro de los integrantes y facilitar la organización por establecimiento.

### 🗓️ Cursos y turnos
El sistema gestiona los **cursos** o **talleres** que organiza la cooperadora, permitiendo programarlos con turno, institución y estado.  
Los cursos se pueden filtrar por institución o turno para facilitar la búsqueda.

### 🧾 Inscripciones
Cada persona registrada puede inscribirse en un curso programado.  
El sistema guía el flujo de inscripción: primero se registra la persona y luego se le ofrece la posibilidad de inscribirla en un curso.  
Toda inscripción queda registrada en la base de datos, garantizando trazabilidad.

### 💰 Control de pagos
El módulo de pagos (en desarrollo) permitirá registrar los aportes o cuotas abonadas por cada persona, vincularlos con los cursos y generar reportes de seguimiento.

### 📊 Panel de estadísticas
El sistema incluye un **panel de estadísticas dinámico** que presenta información consolidada, como:
- Cantidad de inscriptos por curso o institución.  
- Total de cursos activos.  
- Resumen de pagos y cuotas abonadas.  

Se utiliza la librería **DataTables** para facilitar la búsqueda, el ordenamiento y la visualización de los datos.

---

## 🧰 Herramientas y tecnologías utilizadas

El proyecto fue desarrollado utilizando tecnologías modernas y ampliamente soportadas, con el objetivo de garantizar **estabilidad, compatibilidad y mantenimiento a largo plazo**.

- **Lenguaje:** PHP 8.x  
- **Base de datos:** MySQL / MariaDB  
- **Frontend:** HTML5, CSS3, Bootstrap, jQuery  
- **Librerías:** DataTables.js para las tablas interactivas  
- **Arquitectura:** MVC (Modelo - Vista - Controlador)  
- **Servidor:** Apache (entorno local o Docker)  
- **Control de sesiones:** PHP Session + validación de roles  
- **Gestión de acceso:** diferenciación entre usuarios administradores y operativos  

---

## 🔒 Seguridad y control de acceso

El sistema cuenta con un **módulo de autenticación** y validación de sesión, garantizando que solo usuarios autorizados puedan acceder a las secciones administrativas.  

Los roles definidos son:
- **Administrador:** acceso completo al sistema (personas, cursos, estadísticas, configuración).  
- **Usuario operativo:** acceso restringido a carga y consulta de datos.

---

## 📈 Beneficios del sistema

- Centraliza toda la información de la cooperadora en una sola base de datos.  
- Elimina el uso de planillas manuales.  
- Reduce el margen de error en la carga y gestión de datos.  
- Facilita la comunicación y el trabajo colaborativo dentro de la institución.  
- Brinda acceso rápido a estadísticas actualizadas.  
- Escalable: puede adaptarse a diferentes instituciones o niveles educativos.

---

## 🚀 Estado actual del proyecto

✅ Módulo de registro y edición de personas.  
✅ Asociación entre personas e instituciones.  
✅ Gestión completa de cursos y turnos.  
✅ Inscripción guiada de personas a cursos.  
✅ Panel de estadísticas dinámico con DataTables.  
✅ Módulo de pagos y generación de reportes PDF. 

---

## 👨‍💻 Autores

**Sierra, Cinthia Marina**  
**Gómez, Ángel Ezequiel**  
**Mollica, Gabriel Alberto**  

Proyecto desarrollado en 2025 como parte de la práctica de **Desarrollo Web / Proyecto Cooperadora**  
Instituto Superior de Formación Técnica N° 177  
Argentina 🇦🇷  

