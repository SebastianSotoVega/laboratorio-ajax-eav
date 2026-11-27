<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos - Filtros EAV con AJAX</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>Assets/css/estilos.css">
</head>

<body>
    <h1>Catálogo de Productos</h1>
    <p class="subtitulo">Filtrado de datos con Fetch API aplicado a un modelo EAV</p>
    <a href="<?= BASE_URL ?>">Volver al inicio</a>

    <div class="panel">
        <div class="campo">
            <label for="cboCategoria">Categoría:</label>
            <select id="cboCategoria">
                <option value="">-- Todas las categorías --</option>
                <?php foreach ($data["categorias"] as $c): ?>
                    <option value="<?= (int)$c["id"] ?>"><?= htmlspecialchars($c["nombre"]) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="campo">
            <label for="txtBuscar">Buscar:</label>
            <input type="text" id="txtBuscar" placeholder="Nombre, marca, color, talla...">
        </div>
    </div>

    <h3>Filtros de la categoría</h3>
    <!-- aqui JavaScript crea los select de cada atributo -->
    <div id="contenedorFiltros" class="filtros">
        <span class="nota">Seleccione una categoría para ver sus filtros.</span>
    </div>

    <p id="mensaje" class="mensaje"></p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Producto</th>
                <th>Categoría</th>
                <th>Características (EAV)</th>
            </tr>
        </thead>
        <tbody id="tbodyProductos">
            <!-- contenido cargado con Fetch -->
        </tbody>
    </table>

    <script>
        const BASE_URL = '<?= BASE_URL ?>';
    </script>
    <script src="<?= BASE_URL ?>Assets/js/productos.js"></script>
</body>

</html>
