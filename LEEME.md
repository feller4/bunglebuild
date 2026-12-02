# Bunglebuild - Gestor de tareas (Paso 1)

## 1. Instalar lo necesario (solo una vez)

1. **XAMPP** (si ya lo tienes, sáltalo). Tiene que ser con **PHP 8.2 o más**.
   Para verlo: abre una terminal (cmd) y escribe `php -v`.
   Si dice que no encuentra `php`, añade `C:\xampp\php` al PATH de Windows.
2. **Composer**: descarga `Composer-Setup.exe` de https://getcomposer.org/download/
   e instálalo. Cuando pregunte por PHP, elige `C:\xampp\php\php.exe`.
3. Cierra la terminal, abre una nueva y escribe `composer -V` para comprobar que funciona.

> Si Composer da error de **zip**, abre `C:\xampp\php\php.ini`, busca `;extension=zip`
> y quítale el `;` del principio. Haz lo mismo con `;extension=fileinfo`. Guarda y vuelve a probar.

## 2. Crear el proyecto Laravel

En la terminal, dentro de la carpeta donde quieras el proyecto:

```
composer create-project laravel/laravel:^12.0 bunglebuild
```

Tarda un rato. Cuando acabe, **copia todas las carpetas de este zip encima** del proyecto
`bunglebuild` (`app`, `config`, `database`, `resources`, `routes`). Si te pregunta, reemplaza.

## 3. Base de datos

1. Arranca **Apache** y **MySQL** en el panel de XAMPP.
2. Entra en http://localhost/phpmyadmin y crea una base de datos llamada `bunglebuild`
   (cotejamiento `utf8mb4_unicode_ci`).
3. Abre el archivo `.env` del proyecto y cambia estas líneas:

```
APP_TIMEZONE=Europe/Madrid
APP_LOCALE=es

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bunglebuild
DB_USERNAME=root
DB_PASSWORD=
```

(Si las líneas de `DB_` tienen `#` delante, quítaselo.)

4. En la terminal, dentro de la carpeta `bunglebuild`:

```
php artisan migrate
```

## 4. Arrancar la aplicación

```
php artisan serve
```

Abre http://127.0.0.1:8000 en el navegador.

## Qué hace cada archivo (para explicárselo al profe)

| Archivo | Qué hace |
|---|---|
| `routes/web.php` | Dice qué URL va a qué método del controlador. Todo entra por `public/index.php` (controlador frontal). |
| `app/Http/Controllers/TareaController.php` | El **controlador** (la C de MVC). Recibe la petición, usa el modelo y elige la vista. |
| `app/Models/Tarea.php` | El **modelo** (la M). Representa la tabla `tareas`. |
| `resources/views/...` | Las **vistas** con Blade (la V). Solo muestran datos, no tienen lógica. |
| `app/Http/Requests/TareaRequest.php` | Las validaciones del formulario. Sirve para añadir y para modificar, así no repito código. |
| `app/Rules/NifCif.php` | Mi regla para comprobar si un DNI, NIE o CIF es correcto (la letra de control). |
| `config/bunglebuild.php` | Las listas fijas: provincias con su código INE, operarios y estados. |
| `database/migrations/...` | Crea la tabla `tareas` en MySQL. |
| `resources/views/tareas/_campos.blade.php` | Los campos del formulario, separados para reutilizarlos. |

## Datos para probar

- DNI válido: `12345678Z` · NIE válido: `X1234567L` · CIF válido: `B12345674`
- Código postal de Huelva: empieza por `21` (por ejemplo, `21001`)
- Fecha: cualquier fecha posterior a hoy, por ejemplo `15/01/2027`
