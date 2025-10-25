<?php
class Book{

    public $conn;
    public $table ='libro';
    //función para conectar con la base de datos
    public function __construct($db_connection) {
        $this->conn = $db_connection;
    }
    //recibir todos los libros
    //recibir todos los libros
    public function getAll() {
        try {
            $sql = "SELECT * FROM " . $this->table;
            $result = $this->conn->query($sql);

            // --- ¡ESTA ES LA CORRECCIÓN! ---
            // Convertimos el resultado de mysqli en un array asociativo
            // que la vista SÍ puede leer.
            $rows = $result->fetch_all(MYSQLI_ASSOC);
            return $rows;
            // ---------------------------------

        } catch (Exception $e) {
            echo "Error al consultar: " . $e->getMessage();
            return false;
        }
    }

    public function insert($id, $titulo, $autor, $anho){
        $sql = "INSERT INTO libro (id, titulo, autor, anho) VALUES (?, ?, ?, ?)";
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param('issi', $id, $titulo, $autor, $anho);
            if ($stmt->execute()) {
                echo "Usuario insertado correctamente";
                return $this->conn->insert_id; // Devuelve el ID del nuevo usuario
            } else {
                echo "Error al insertar usuario: " . $stmt->error;
                return false;
            }
        } catch (Exception $e) {
            echo "Error al añadir: " . $e->getMessage();
        }
    }

    public function update($id, $titulo, $autor, $anho){
        $sql = "UPDATE libro SET titulo = ?, autor = ?, anho = ? WHERE id = ?";
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param('ssii', $titulo, $autor, $anho, $id);
            if ($stmt->execute()) {
                return $stmt->affected_rows;
            } else {
                return false;
            }
        } catch (Exception $e) {
            echo "Error al actualizar: " . $e->getMessage();
        }
    }
    public function delete($id){
        $sql = "DELETE from $this->table where id = ?";
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param('i', $id);
            if ($stmt->execute()) {
                return $stmt->affected_rows;
            } else {
                return false;
            }
        } catch (Exception $e) {
            echo "Error al eliminar: " . $e->getMessage();
        }
    }
}
?>