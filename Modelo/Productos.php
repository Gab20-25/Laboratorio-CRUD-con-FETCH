<?php
require_once 'conexion.php';

/**
 * Clase Producto - Operaciones CRUD sobre la tabla productos
 */
class Producto {
    private $db;

    // Propiedades del producto
    public $id;
    public $codigo;
    public $producto;
    public $precio;
    public $cantidad;

    // Errores de validación
    public $errors = [];

    public function __construct() {
        $this->db = DB::getInstance();
    }

    // Validar campos antes de guardar o editar
    public function validar(): bool {
        $this->errors = [];

        if (empty(trim($this->codigo)))
            $this->errors[] = "El código es obligatorio.";

        if (empty(trim($this->producto)))
            $this->errors[] = "El nombre del producto es obligatorio.";

        if (!is_numeric($this->precio) || $this->precio <= 0)
            $this->errors[] = "El precio debe ser un número mayor a 0.";

        if (!is_numeric($this->cantidad) || $this->cantidad < 1)
            $this->errors[] = "La cantidad debe ser al menos 1.";

        return empty($this->errors);
    }

    // Guardar nuevo producto
    public function guardar(): array {
        if (!$this->validar()) {
            return ["success" => false, "message" => "Errores de validación.", "errors" => $this->errors, "accion" => "Guardar"];
        }

        try {
            $sql = "INSERT INTO productos (codigo, producto, precio, cantidad) VALUES (?, ?, ?, ?)";
            $id = $this->db->insertSeguro($sql, [
                trim($this->codigo),
                trim($this->producto),
                $this->precio,
                $this->cantidad
            ]);

            return ["success" => true, "message" => "Producto guardado correctamente.", "id" => $id, "accion" => "Guardar"];
        } catch (Exception $e) {
            return ["success" => false, "message" => "Error al guardar: " . $e->getMessage(), "errors" => [], "accion" => "Guardar"];
        }
    }

    // Editar producto existente
    public function editar(): array {
        if (empty($this->id) || !is_numeric($this->id)) {
            return ["success" => false, "message" => "ID inválido.", "errors" => ["ID requerido para editar."], "accion" => "Modificar"];
        }

        // Para editar, cantidad puede ser 0 (producto agotado)
        $this->errors = [];
        if (empty(trim($this->codigo)))   $this->errors[] = "El código es obligatorio.";
        if (empty(trim($this->producto))) $this->errors[] = "El nombre del producto es obligatorio.";
        if (!is_numeric($this->precio) || $this->precio <= 0) $this->errors[] = "El precio debe ser mayor a 0.";
        if (!is_numeric($this->cantidad) || $this->cantidad < 0) $this->errors[] = "La cantidad no puede ser negativa.";

        if (!empty($this->errors)) {
            return ["success" => false, "message" => "Errores de validación.", "errors" => $this->errors, "accion" => "Modificar"];
        }

        try {
            $sql = "UPDATE productos SET codigo=?, producto=?, precio=?, cantidad=? WHERE id=?";
            $filas = $this->db->updateSeguro($sql, [
                trim($this->codigo),
                trim($this->producto),
                $this->precio,
                $this->cantidad,
                $this->id
            ]);

            if ($filas > 0) {
                return ["success" => true, "message" => "Producto actualizado correctamente.", "accion" => "Modificar"];
            } else {
                return ["success" => false, "message" => "No se encontró el producto o no hubo cambios.", "errors" => [], "accion" => "Modificar"];
            }
        } catch (Exception $e) {
            return ["success" => false, "message" => "Error al editar: " . $e->getMessage(), "errors" => [], "accion" => "Modificar"];
        }
    }

    // Buscar producto por código o nombre
    public function buscar(string $termino): array {
        $termino = trim($termino);
        if (empty($termino)) {
            return $this->db->query("SELECT * FROM productos ORDER BY id DESC");
        }
        $like = "%{$termino}%";
        return $this->db->query(
            "SELECT * FROM productos WHERE codigo LIKE ? OR producto LIKE ?",
            [$like, $like]
        );
    }

    // Listar todos los productos
    public function listar(): array {
        return $this->db->query("SELECT * FROM productos ORDER BY id DESC");
    }
}
?>