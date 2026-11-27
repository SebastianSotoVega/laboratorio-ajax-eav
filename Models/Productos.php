<?php

class Productos extends Model
{
    protected $table = "productos";

    // lista de categorias para el select de la vista
    public function listarCategorias()
    {
        $sql = "SELECT id, nombre FROM categorias ORDER BY nombre";
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // atributos y valores unicos que tienen los productos de una categoria
    public function filtrosPorCategoria($idCategoria)
    {
        $sql = "SELECT DISTINCT a.id AS atributo_id, a.nombre AS atributo, v.valor
                FROM valores_productos v
                INNER JOIN productos p ON v.producto_id = p.id
                INNER JOIN atributos a ON v.atributo_id = a.id
                WHERE p.id_categoria = :id_categoria
                ORDER BY a.id, v.valor";

        $stmt = $this->connect()->prepare($sql);
        $stmt->bindParam(":id_categoria", $idCategoria, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // busqueda de productos por texto, categoria y filtros (atributo => valor)
    public function buscar($idCategoria, $texto, $filtros)
    {
        $sql = "SELECT p.id, p.nombre, c.nombre AS categoria,
                       GROUP_CONCAT(CONCAT(a.nombre, ': ', v.valor) ORDER BY a.id SEPARATOR ' | ') AS caracteristicas
                FROM productos p
                INNER JOIN categorias c ON p.id_categoria = c.id
                LEFT JOIN valores_productos v ON v.producto_id = p.id
                LEFT JOIN atributos a ON v.atributo_id = a.id
                WHERE 1 = 1";

        $parametros = [];

        if ($idCategoria > 0) {
            $sql .= " AND p.id_categoria = :id_categoria";
            $parametros[":id_categoria"] = $idCategoria;
        }

        // el texto se busca en el nombre del producto o en cualquiera de sus valores
        if ($texto != "") {
            $sql .= " AND (p.nombre LIKE :texto1
                      OR p.id IN (SELECT producto_id FROM valores_productos WHERE valor LIKE :texto2))";
            $parametros[":texto1"] = "%" . $texto . "%";
            $parametros[":texto2"] = "%" . $texto . "%";
        }

        // cada filtro elegido agrega una condicion (el producto debe tener ese atributo con ese valor)
        $i = 0;
        foreach ($filtros as $idAtributo => $valor) {
            $sql .= " AND p.id IN (SELECT producto_id FROM valores_productos
                                   WHERE atributo_id = :atr{$i} AND valor = :val{$i})";
            $parametros[":atr{$i}"] = $idAtributo;
            $parametros[":val{$i}"] = $valor;
            $i++;
        }

        $sql .= " GROUP BY p.id, p.nombre, c.nombre ORDER BY p.id";

        $stmt = $this->connect()->prepare($sql);
        $stmt->execute($parametros);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
