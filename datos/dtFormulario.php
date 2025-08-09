<?php

require_once('DBFactory.php');

class dtFormulario
{
    public static function get_bodegas()
    {
        $sql = "SELECT bodegaid,bodega FROM tbl_bodega";
        return DBFactory::ExecuteSQL($sql);
    }

    public static function get_monedas()
    {
        $sql = "SELECT monedaid,moneda FROM tbl_moneda";
        return DBFactory::ExecuteSQL($sql);
    }

    public static function get_materiales()
    {
        $sql = "SELECT materialid,material FROM tbl_material";
        return DBFactory::ExecuteSQL($sql);
    }

    public static function get_sucursales_bodega($bodegaid)
    {
        $sql = "SELECT sucursalid,sucursal FROM tbl_sucursal WHERE bodegaid=?";
        return DBFactory::ExecuteSQL($sql, [$bodegaid]);
    }

    public static function guardar_producto($producto)
    {
        $sql = "INSERT INTO tbl_producto (codigo, producto, bodegaid, sucursalid, monedaid, precio, descripcion) VALUES(?,?,?,?,?,?,?)";
        return DBFactory::ExecuteGetId($sql, [$producto["codigo"], $producto["nombre"], $producto["bodegaid"], $producto["sucursalid"], $producto["monedaid"], $producto["precio"], $producto["descripcion"]]);
    }

    public static function guardar_materiales_producto($productoid, $materiales)
    {
        $sql = "INSERT INTO tbl_producto_material (productoid, materialid) VALUES (?, ?)";

        foreach ($materiales as $materialid) {
            DBFactory::ExecuteNonQuery($sql, [$productoid, $materialid]);
        }

        return true;
    }

    public static function existe_codigo($codigo)
    {
        $codigo = strtoupper(trim($codigo));

        $sql = "SELECT COUNT(*) AS total FROM tbl_producto WHERE UPPER(TRIM(codigo)) = ?";
        $result = DBFactory::ExecuteSQL($sql, [$codigo]);
        return $result[0]['total'] > 0;
    }
}
