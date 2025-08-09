<?php

include('DBConnection.php');

class DBFactory
{

    public static function ExecuteSQL($SQLQuery, $params = [], $Conexion = null)
    {
        $Conexion = new DBConnection;
        $Conexion = $Conexion->Connect();

        if (!empty($params)) {
            $stmt = $Conexion->prepare($SQLQuery);
            $stmt->execute($params);
        } else {
            $stmt = $Conexion->query($SQLQuery);
        }

        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $Conexion = null;
        return $result;
    }

    public static function ExecuteNonQuery($SQLQuery, $params = [], $Conexion = null)
    {
        $Conexion = new DBConnection;
        $Conexion = $Conexion->Connect();
        $stmt = $Conexion->prepare($SQLQuery);
        $stmt->execute($params);
        $Conexion = null;
    }

    public static function ExecuteGetId($SQLQuery, $params = [], $Conexion = null)
    {
        $Conexion = new DBConnection;
        $Conexion = $Conexion->Connect();
        $stmt = $Conexion->prepare($SQLQuery);
        $stmt->execute($params);
        $lastId = $Conexion->lastInsertId();
        $Conexion = null;
        return $lastId;
    }
}
