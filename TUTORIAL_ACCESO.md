# Tutorial de Acceso y Visualización de Proyectos

Este tutorial explica detalladamente cómo acceder a los dos proyectos en los que estamos trabajando (`lanzarote.lan` y `cifpzonzamas.lan`) y qué esperar al visualizarlos en pantalla.

---

## 1. Proyecto: lanzarote.lan (PHP Custom)

Este es un proyecto realizado con PHP puro siguiendo una arquitectura personalizada de "Controladores" y "Templates".

### Cómo acceder
Para acceder a este proyecto, normalmente utilizas una URL base (configurada en tu Apache local como `http://lanzarote.lan`). El sistema utiliza parámetros en la URL para saber qué mostar.

#### Estructura de Enlaces:
Los enlaces se construyen usando el parámetro `seccion`. Por ejemplo:
- **Página Principal**: `http://lanzarote.lan/`
- **Gestión de Usuarios**: `http://lanzarote.lan/?seccion=usuarios`
- **Operaciones Específicas**: Se añade el parámetro `oper`.
    - Alta: `/?seccion=usuarios&oper=alta`
    - Consulta: `/?seccion=usuarios&oper=cons&id=1`
    - Baja: `/?seccion=usuarios&oper=baja&id=1`

### Cómo se ve en pantalla
El sistema tiene dos formas de mostrarse:
1.  **Vista Completa**: Carga la página entera con cabecera (`header`), navegación (`nav`) y pie de página (`footer`).
2.  **Vista AJAX (Modales)**: Si la URL incluye `&modo=ajax`, el servidor responde con un JSON. JavaScript captura esta respuesta y la inyecta dentro de una **ventana modal** (Bootstrap) sin recargar la página.

---

## 2. Proyecto: cifpzonzamas.lan (Laravel)

Este proyecto utiliza el framework Laravel, que es mucho más moderno y utiliza "Rutas Amigables".

### Cómo acceder
Para este proyecto, necesitas iniciar el servidor de desarrollo de PHP:
1.  Abre una terminal en la carpeta del proyecto.
2.  Ejecuta: `php artisan serve`
3.  Accede a: `http://127.0.0.1:8000`

#### Estructura de Enlaces:
Laravel no usa `?seccion=`. Usa rutas limpias:
- **Página de Bienvenida**: `/`
- **Panel de Control (Dashboard)**: `/dashboard` (requiere login)
- **Gestión de Libros**: `/libro`
- **Familias Profesionales**: `/familias_profesionales`

---

## Comparativa de Acceso

| Característica | lanzarote.lan | cifpzonzamas.lan |
| :--- | :--- | :--- |
| **Estilo de URL** | `?seccion=nombre` | `/nombre` |
| **Configuración** | Archivo `.env` y cargador propio | Archivo `.env` nativo de Laravel |
| **Servidor** | Apache / Nginx | PHP Artisan Serve |

---

## 3. Arquitectura Interna: ¿Dónde va el código?

### Proyecto: lanzarote.lan (Arquitectura Custom)

Si quieres añadir nueva información o cambiar cómo se ve algo, este es el flujo:

1.  **La Base de Datos**: Los datos viven en MariaDB/MySQL.
2.  **El Modelo (`includes/modelos/`)**: Aquí se definen las clases que hablan con la tabla.
    - Ejemplo: `Usuario.php` sabe que debe usar la tabla `usuarios`. Hereda de `Base.php` funciones como `recuperar()` o `insertar()`.
3.  **El Controlador (`includes/paginas/`)**: Es el "cerebro".
    - Archivo: `usuario.controller.php`.
    - Función: `pintar()`. Aquí es donde se decide qué HTML generar. Si quieres cambiar una tabla o un formulario de usuarios, se hace **aquí**.
4.  **El Sistema de Rutas (`includes/template.php`)**:
    - Si añades una sección nueva, debes registrarla en el `switch` de la función `static function seccion($seccion)`.
5.  **La Visualización Final**:
    - `index.php` llama a `Template::seccion()`, que a su vez llama al Controlador, y el resultado se imprime entre el `header` y el `footer`.

### Proyecto: cifpzonzamas.lan (Laravel MVC)

Laravel es más estricto y organizado. Sigue el patrón **MVC**:

1.  **Rutas (`routes/web.php`)**: Es el primer sitio donde se mira. Aquí se define qué URL corresponde a qué función de qué controlador.
    - Ejemplo: `Route::get('/libro', [LibroController::class, 'index']);`
2.  **Controlador (`app/Http/Controllers/`)**: Contiene la lógica.
    - Ejemplo: `LibroController.php`. Consulta al modelo y pasa los datos a la vista.
3.  **Modelo (`app/Models/`)**: Representa la tabla en la base de datos de forma elegante (Eloquent).
4.  **Vista (`resources/views/`)**: Aquí es donde se pone el HTML. Son archivos `.blade.php`.
    - Ejemplo: `resources/views/libros/index.blade.php`.
    - Para mostrar información, usas llaves dobles: `{{ $libro->titulo }}`.
5.  **Assets (`resources/css/` y `resources/js/`)**: Aquí va el diseño. Se compila con Vite (`npm run build`).

---

## Resumen de archivos clave por tarea

| Si quieres... | En lanzarote.lan ve a... | En cifpzonzamas.lan ve a... |
| :--- | :--- | :--- |
| **Cambiar el Menú** | `includes/menu.php` | `resources/views/layouts/navigation.blade.php` |
| **Añadir una página** | `includes/paginas/nuevo.controller.php` | `routes/web.php` + Nuevo Controller + Nueva View |
| **Modificar la DB** | `tablas/*.sql` | `database/migrations/` |
| **Cambiar el Pie** | `tpl/footer.tpl` | `resources/views/layouts/app.blade.php` |
