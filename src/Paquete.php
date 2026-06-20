<?php
class Paquete {
    private $conn;
    private $table_name = "paquetes";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Registrar nueva entrada de ropa
    public function registrarEntrada($cliente, $descripcion, $peso, $precio, $color_colgador, $usuario_id) {
        $query = "INSERT INTO " . $this->table_name . " (cliente, descripcion, peso_kg, precio, color_colgador, usuario_registro_id) VALUES (:cliente, :descripcion, :peso, :precio, :color_colgador, :usuario_id)";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":cliente", $cliente);
        $stmt->bindParam(":descripcion", $descripcion);
        $stmt->bindParam(":peso", $peso);
        $stmt->bindParam(":precio", $precio);
        $stmt->bindParam(":color_colgador", $color_colgador);
        $stmt->bindParam(":usuario_id", $usuario_id);

        return $stmt->execute();
    }

    // Registrar salida / entrega de ropa
    public function registrarSalida($id) {
        $query = "UPDATE " . $this->table_name . " SET estado = 'Entregado', fecha_salida = NOW() WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }

    // Actualizar una entrada existente
    public function actualizarEntrada($id, $cliente, $descripcion, $peso, $precio, $color_colgador) {
        $query = "UPDATE " . $this->table_name . " SET cliente = :cliente, descripcion = :descripcion, peso_kg = :peso, precio = :precio, color_colgador = :color_colgador WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":cliente", $cliente);
        $stmt->bindParam(":descripcion", $descripcion);
        $stmt->bindParam(":peso", $peso);
        $stmt->bindParam(":precio", $precio);
        $stmt->bindParam(":color_colgador", $color_colgador);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }

    // Obtener un paquete por su id
    public function obtenerPorId($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Eliminar un paquete
    public function eliminar($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }

    // Listar todos los paquetes para el monitor principal
    public function listarTodos() {
        $query = "SELECT p.*, u.nombre as registrado_por FROM " . $this->table_name . " p LEFT JOIN usuarios u ON p.usuario_registro_id = u.id ORDER BY p.fecha_entrada DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}