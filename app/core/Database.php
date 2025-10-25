<?php
class Database {

    private $conn; // Almacena la conexión

    // Se conecta a la base de datos
    public function connect() {

        $this->conn = null;

        try {
            // Usamos las constantes definidas en config.php
            $this->conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

            if ($this->conn->connect_error) {
                throw new Exception("Error de conexión: " . $this->conn->connect_error);
            }

        } catch (Exception $e) {
            echo $e->getMessage();
        }
        // Devuelve la conexión para que el Modelo la use
        return $this->conn;
    }
}
?>