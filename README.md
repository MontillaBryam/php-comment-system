# php-comment-system

**Deja tu comentario** es un proyecto grupal con PHP, HTML y Bootstrap. La tienda de demostración incluye una página de comentarios y un formulario para que el equipo implemente el CRUD con un archivo de texto.

## Requisitos

PHP 8.2 o superior, Git, VS Code y un navegador. Puedes usar PHP desde Laragon o XAMPP. Los estilos de Bootstrap requieren conexión a internet.

## Descargar el proyecto

En PowerShell o en la terminal de VS Code, clona el repositorio y entra a la carpeta del proyecto.

```powershell
git clone https://github.com/MontillaBryam/php-comment-system.git
cd php-comment-system
```

Si ya clonaste el repositorio, abre esa carpeta en VS Code. Para iniciar el proyecto en Windows, elige uno de estos métodos.

### Método 1. Desde la consola

1. Abre PowerShell o la terminal de VS Code en la carpeta donde está `router.php`.
2. Comprueba que la consola reconoce PHP con `php -v`. Si el comando no aparece, agrega la carpeta de tu instalación de PHP al `PATH` de Windows, vuelve a abrir la terminal y repite la comprobación.
3. Inicia el servidor de PHP.

   ```powershell
   php -S localhost:8000 router.php
   ```

4. Abre [http://localhost:8000](http://localhost:8000) en el navegador. Deja la terminal abierta mientras trabajas. Para detener el servidor, pulsa `Ctrl + C`.

### Método 2. Desde Laragon

1. Coloca la carpeta completa `php-comment-system` en `C:\laragon\www` o en la carpeta `www` de tu instalación de Laragon. El archivo principal debe quedar en `C:\laragon\www\php-comment-system\index.php`. Si todavía no has clonado el repositorio, puedes ejecutar `git clone` desde esa carpeta `www`.
2. Abre Laragon y pulsa **Start All** para arrancar el servidor web.
3. Abre [http://localhost/php-comment-system/](http://localhost/php-comment-system/). Si configuraste otro puerto en Laragon, inclúyelo después de `localhost`.
4. Si trabajas desde VS Code, abre la copia que está en `www` para que el navegador muestre tus cambios. Para detener los servicios, pulsa **Stop** en Laragon.

Con cualquiera de los dos métodos, entra a **Comentarios**, escribe un nombre y un comentario y pulsa **Publicar comentarios**. Debajo del formulario aparecerán los datos recibidos por PHP.

## Estructura

| Ruta | Contenido |
| --- | --- |
| `index.php` | Página principal de la tienda. |
| comentarios.php | Muestra el formulario y llama al método que recibe el envío. |
| app/comentarios_bk.php | Clase que recibe los datos del formulario y muestra la salida de prueba. |
| `template/form_comentarios.php` | Formulario para enviar el nombre y el comentario. |
| `template/` | Encabezado, menú, productos y pie reutilizables. |
| `router.php` | Permite abrir las dos páginas durante el desarrollo local. |

La validación, el guardado, la lectura, la edición y la eliminación quedan a cargo del equipo. Cuando implementen el almacenamiento, pueden usar `comments.txt`, que ya está incluido en `.gitignore`.


## Trabajo en equipo

### 1. Crear una rama para tu tarea

Antes de comenzar, actualiza `main` y crea una rama. Usa un nombre relacionado con tu tarea; `feat/formulario` es un ejemplo.

```sh
git switch main
git pull --ff-only origin main
git switch -c feat/formulario
```

### 2. Guardar y subir tus cambios

Después de guardar los archivos y probar tu trabajo:

```sh
git status
git add comentarios.php
git commit -m "feat: agregar formulario de comentarios"
git push -u origin feat/formulario
```

Cambia la ruta de ejemplo en `git add` por la de los archivos que editaste. Usa el nombre de tu rama y un mensaje que describa tu cambio. `commit` registra los cambios en tu computadora; `push` los sube a GitHub. Después del primer push de esa rama, puedes utilizar solamente `git push`.

### 3. Integrar el trabajo

Abre un **Pull Request** en GitHub desde tu rama hacia `main`. Otro integrante debe revisar los cambios antes de integrarlos con **Merge**.

Después de integrar el Pull Request, vuelve a `main` y actualiza tu copia:

```sh
git switch main
git pull --ff-only origin main
```
