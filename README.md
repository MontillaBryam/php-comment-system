# Sistema de Comentarios en PHP

**Deja tu comentario** es un proyecto grupal desarrollado con PHP, HTML y Bootstrap. Consiste en una tienda de demostración que incluye una página de comentarios y un formulario donde el usuario escribe su nombre y su comentario. El sistema permite publicar, almacenar y visualizar los comentarios de los usuarios.

El proyecto parte del repositorio base de Bryam Montilla ([MontillaBryam/php-comment-system](https://github.com/MontillaBryam/php-comment-system)), del cual se hizo un fork para el despliegue y la documentación.

**Demo en Railway:** _[completar con el enlace de la aplicación]_

## Tabla de contenidos

- [Tecnologías y herramientas](#tecnologías-y-herramientas)
- [Estructura del proyecto](#estructura-del-proyecto)
- [Instalación y ejecución local](#instalación-y-ejecución-local)
- [Desarrollo del proyecto por fases](#desarrollo-del-proyecto-por-fases)
- [Paleta de colores](#paleta-de-colores)
- [Despliegue en Railway](#despliegue-en-railway)
- [Trabajo en equipo con Git](#trabajo-en-equipo-con-git)
- [Equipo y roles](#equipo-y-roles)

## Tecnologías y herramientas

| Herramienta | Uso |
| --- | --- |
| PHP 8.2 o superior | Lenguaje del servidor y lógica de comentarios |
| HTML y Bootstrap | Estructura y estilos de la interfaz (Bootstrap requiere conexión a internet) |
| Laragon | Servidor local de desarrollo |
| Git y GitHub | Control de versiones y trabajo en equipo mediante ramas y Pull Requests |
| VS Code | Editor de código |
| Archivo de texto (txt) | Almacenamiento de los comentarios |
| Railway | Plataforma donde se desplegó el proyecto |

## Estructura del proyecto

| Ruta | Contenido |
| --- | --- |
| `index.php` | Página principal de la tienda |
| `comentarios.php` | Muestra el formulario y llama al método que recibe el envío |
| `app/comentarios_bk.php` | Clase que recibe y procesa los datos del formulario |
| `template/` | Encabezado, menú, productos y pie de página reutilizables |
| `template/form_comentarios.php` | Formulario para enviar el nombre y el comentario |
| `assets/css/` | Hojas de estilo del proyecto |
| `data/` | Datos de los comentarios |
| `router.php` | Permite abrir las páginas durante el desarrollo local con el servidor integrado de PHP |

## Instalación y ejecución local

### Requisitos

PHP 8.2 o superior, Git, VS Code y un navegador. PHP se puede usar desde Laragon o XAMPP.

### Descargar el proyecto

```bash
git clone https://github.com/CarlosPerezGonzalez/php-comment-system.git
cd php-comment-system
```

### Opción 1: servidor integrado de PHP

1. Abre la terminal en la carpeta donde está `router.php`.
2. Comprueba que PHP está instalado con `php -v`.
3. Inicia el servidor:

   ```bash
   php -S localhost:8000 router.php
   ```

4. Abre <http://localhost:8000> en el navegador.

### Opción 2: Laragon (la usada en el proyecto)

1. Coloca la carpeta `php-comment-system` en `C:\laragon\www`.
2. Abre Laragon y pulsa **Start All**.
3. Abre <http://localhost/php-comment-system/> en el navegador.

Una vez abierto, entra a **Comentarios**, escribe un nombre y un comentario y pulsa **Publicar comentarios**.

## Desarrollo del proyecto por fases

El trabajo se dividió en cuatro áreas, cada una a cargo de uno o más integrantes del equipo.

### 1. Plantilla base del proyecto

Se creó la plantilla de la tienda con PHP, HTML y Bootstrap, separada en partes reutilizables (encabezado, menú, productos y pie de página) dentro de la carpeta `template/`. Se trabajó con Laragon como entorno local.

**Responsable:** Bryam Montilla.

### 2. Apariencia y código de comentarios

Se mejoró el aspecto visual de la plantilla y se hicieron retoques al código que recibe los comentarios del formulario.

**Responsable:** Alexis Dawry Encarnación.

### 3. Almacenamiento de los comentarios

Siguiendo lo explicado por el profesor en el video «Mejorar código PHP», los comentarios se guardan en un archivo de texto (txt). Así cada comentario enviado queda almacenado y puede leerse de nuevo.

**Responsable:** Diolys Samuel.

### 4. Mostrar los datos y contador

Se implementó la visualización de los comentarios guardados y un contador de comentarios.

**Responsable:** Hadi Eugene Makhlouf Adrian.

### 5. Despliegue y documentación

Se desplegó el proyecto en Railway y se redactó esta documentación.

**Responsable:** Carlos Pérez González.

## Paleta de colores

| Nombre | Código | Uso sugerido |
| --- | --- | --- |
| Midnight | `#122C4F` | Azul oscuro: encabezados y fondos principales |
| Pearl Perfect | `#FBF9E4` | Crema: fondos claros y áreas de contenido |
| Noir | `#000000` | Negro: textos y contrastes |
| Ocean | `#5B88B2` | Azul medio: botones y acentos |

## Despliegue en Railway

El proyecto fue subido a Railway desde el repositorio de GitHub.

**URL de la aplicación:** _[completar con el enlace de Railway]_

> **Nota:** en Railway el sistema de archivos del contenedor puede reiniciarse cuando se vuelve a desplegar la aplicación. Si los comentarios se guardan en un archivo txt dentro del proyecto, podrían perderse en cada nuevo despliegue, salvo que se use un volumen persistente.

## Trabajo en equipo con Git

El equipo trabajó con ramas por tarea y Pull Requests hacia `main`:

1. Crear una rama para la tarea:

   ```bash
   git switch main
   git pull --ff-only origin main
   git switch -c feat/formulario
   ```

2. Guardar y subir los cambios:

   ```bash
   git add <archivos>
   git commit -m "feat: agregar formulario de comentarios"
   git push -u origin feat/formulario
   ```

3. Abrir un Pull Request hacia `main`, que otro integrante revisa antes de hacer el Merge.

## Equipo y roles

| Integrante | Matrícula | Rol |
| --- | --- | --- |
| Bryam Montilla | 2024-1287 | Encargado de la plantilla del proyecto (Laragon) |
| Alexis Dawry Encarnación | 2024-2437 | Mejora de la apariencia de la plantilla y retoques del código de comentarios |
| Carlos Pérez González | 2025-1180 | Despliegue del proyecto y documentación |
| Hadi Eugene Makhlouf Adrian | 2023-0981 | Mostrar datos y contador |
| Diolys Samuel | 2025-2105 | Mejora del almacenamiento y datos de los comentarios |
