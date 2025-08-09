<?php

class DBConnection {
    function Connect() {
        $servername = "localhost";
        $username = "root";
        $password = "root";
        $database = "prueba";

        try {
            $conn = new PDO("mysql:host=$servername;dbname=$database;charset=utf8mb4", $username, $password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $conn;
        } catch(PDOException $e) {
            error_log("Error de conexión: " . $e->getMessage());
            echo "Error de conexión a la base de datos.";
            return null;
        }
    }
}

?>