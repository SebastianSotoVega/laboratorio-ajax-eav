<?php

class ProductosController extends Controller
{
    // vista principal (se renderiza una sola vez, lo demas se carga con fetch)
    public function index($params = null)
    {
        $categorias = $this->model->listarCategorias();

        $this->views->render($this, "index", [
            "categorias" => $categorias
        ]);
    }

    // FASE 4: endpoint JSON con los atributos y valores unicos de una categoria
    // uso: Productos/apiGetFiltros?categoria_id=1
    public function apiGetFiltros($params = null)
    {
        header("Content-Type: application/json; charset=utf-8");

        if ($_SERVER["REQUEST_METHOD"] != "GET") {
            http_response_code(405);
            echo json_encode(["ok" => false, "message" => "Metodo no permitido."]);
            return;
        }

        // se acepta por GET o como parametro de la url (Productos/apiGetFiltros/1)
        $categoriaId = (int)($_GET["categoria_id"] ?? $params);

        if ($categoriaId <= 0) {
            http_response_code(400);
            echo json_encode(["ok" => false, "message" => "Debe enviar un categoria_id valido."]);
            return;
        }

        $filas = $this->model->filtrosPorCategoria($categoriaId);

        // agrupamos las filas: un atributo con su lista de valores
        $filtros = [];
        foreach ($filas as $fila) {
            $id = $fila["atributo_id"];
            if (!isset($filtros[$id])) {
                $filtros[$id] = [
                    "id" => (int)$id,
                    "nombre" => $fila["atributo"],
                    "valores" => []
                ];
            }
            $filtros[$id]["valores"][] = $fila["valor"];
        }

        echo json_encode([
            "ok" => true,
            "categoria_id" => $categoriaId,
            "data" => array_values($filtros)
        ], JSON_UNESCAPED_UNICODE);
    }

    // PASO 5: busqueda y filtrado en tiempo real
    // uso: Productos/apiBuscar?q=sam&categoria_id=2&filtros[1]=Samsung
    public function apiBuscar($params = null)
    {
        header("Content-Type: application/json; charset=utf-8");

        if ($_SERVER["REQUEST_METHOD"] != "GET") {
            http_response_code(405);
            echo json_encode(["ok" => false, "message" => "Metodo no permitido."]);
            return;
        }

        $q = trim($_GET["q"] ?? "");
        $q = substr($q, 0, 100);
        $categoriaId = (int)($_GET["categoria_id"] ?? 0);

        // limpiamos los filtros: solo ids numericos y valores no vacios
        $filtros = [];
        if (isset($_GET["filtros"]) && is_array($_GET["filtros"])) {
            foreach ($_GET["filtros"] as $idAtributo => $valor) {
                $idAtributo = (int)$idAtributo;
                $valor = trim((string)$valor);
                if ($idAtributo > 0 && $valor != "") {
                    $filtros[$idAtributo] = $valor;
                }
            }
        }

        $productos = $this->model->buscar($categoriaId, $q, $filtros);

        echo json_encode([
            "ok" => true,
            "query" => $q,
            "total" => count($productos),
            "data" => $productos
        ], JSON_UNESCAPED_UNICODE);
    }
}
