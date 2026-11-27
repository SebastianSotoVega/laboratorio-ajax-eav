# Laboratorio: Filtrado de datos mediante AJAX aplicado a un modelo EAV

Curso: Desarrollo de Aplicaciones Web II - V ciclo (EPIS - UNTRM)
Docente: Mg. Eder N. Figueroa Piscoya

Proyecto hecho sobre el MVC trabajado en clase (PHP puro + ORM), con una base de datos EAV
para productos cuyos atributos cambian según la categoría.

## Instalación

1. Copiar la carpeta `laboratorio-ajax-eav` en `C:\xampp\htdocs\`.
2. Encender Apache y MySQL en XAMPP.
3. En phpMyAdmin, pestaña **Importar**, cargar `database/bd_eav_productos.sql` (crea la BD `bd_eav_productos` con datos).
4. Revisar `Config/Config.php` (BASE_URL, DB_HOST, DB_NAME).
5. Abrir `http://localhost/laboratorio-ajax-eav/Productos`.

## Qué tiene cada fase

| Fase | Archivo |
|------|---------|
| Base de datos EAV y datos de prueba | `database/bd_eav_productos.sql` |
| Modelo (consultas) | `Models/Productos.php` |
| Endpoints JSON (`apiGetFiltros`, `apiBuscar`) | `Controllers/ProductosController.php` |
| Vista | `Views/Productos/index.php` |
| Fetch, async/await, debounce, textContent | `Assets/js/productos.js` |

## Endpoints

- `GET Productos/apiGetFiltros?categoria_id=1` → atributos y valores únicos de la categoría.
- `GET Productos/apiBuscar?q=sam&categoria_id=2&filtros[5]=Android 15` → productos filtrados.

## Pruebas

- Al elegir **Ropa de Hombre** salen los filtros Marca, Color, Talla y Material.
- Al cambiar a **Teléfonos** desaparece **Talla** y aparece **Almacenamiento** (sin recargar la página).
- En el buscador, al escribir rápido solo se envía una petición (debounce de 400 ms). Se puede ver en F12 → Red (Network).
- Los resultados se pintan con `textContent`, así que si un dato trae HTML se muestra como texto (evita XSS).
