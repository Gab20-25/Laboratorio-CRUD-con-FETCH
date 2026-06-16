<?php
header("Content-Type: application/json");

require_once 'Modelo/Productos.php';

$accion = $_POST['Accion'] ?? '';

$producto = new Producto();

switch ($accion) {

    case 'Guardar':
        $producto->codigo   = $_POST['codigo']   ?? '';
        $producto->producto = $_POST['producto'] ?? '';
        $producto->precio   = $_POST['precio']   ?? '';
        $producto->cantidad = $_POST['cantidad'] ?? '';

        $response = $producto->guardar();
        break;

    case 'Modificar':
        $producto->id       = $_POST['id']       ?? '';
        $producto->codigo   = $_POST['codigo']   ?? '';
        $producto->producto = $_POST['producto'] ?? '';
        $producto->precio   = $_POST['precio']   ?? '';
        $producto->cantidad = $_POST['cantidad'] ?? '';

        $response = $producto->editar();
        break;

    case 'Buscar':
        $termino = $_POST['buscar'] ?? '';
        $lista   = $producto->buscar($termino);
        $response = ["success" => true, "data" => $lista, "accion" => "Buscar"];
        break;

    case 'Listar':
        $lista    = $producto->listar();
        $response = ["success" => true, "data" => $lista, "accion" => "Listar"];
        break;

    case 'Eliminar':
        $id = $_POST['id'] ?? '';

        if (empty($id) || !is_numeric($id)) {
            $response = ["success" => false, "message" => "ID inválido.", "errors" => [], "accion" => "Eliminar"];
            break;
        }

        try {
            $db    = DB::getInstance();
            $filas = $db->updateSeguro("DELETE FROM productos WHERE id = ?", [(int)$id]);

            if ($filas > 0) {
                $response = ["success" => true, "message" => "Producto eliminado correctamente.", "accion" => "Eliminar"];
            } else {
                $response = ["success" => false, "message" => "No se encontró el producto.", "errors" => [], "accion" => "Eliminar"];
            }
        } catch (Exception $e) {
            $response = ["success" => false, "message" => "Error al eliminar: " . $e->getMessage(), "errors" => [], "accion" => "Eliminar"];
        }
        break;

    default:
        $response = ["success" => false, "message" => "Acción no reconocida.", "errors" => [], "accion" => $accion];
        break;
}

echo json_encode($response);
exit;
?>