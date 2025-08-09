<?php

require_once __DIR__ . '/../datos/dtFormulario.php';

class negFormulario
{
    public static function get_bodegas()
    {
        $bodegas = dtFormulario::get_bodegas();
        return $bodegas;
    }

    public static function get_monedas()
    {
        $monedas = dtFormulario::get_monedas();
        return $monedas;
    }

    public static function get_materiales()
    {
        $materiales = dtFormulario::get_materiales();
        return $materiales;
    }

    public static function get_sucursales_bodega($bodegaid)
    {
        $sucursales = dtFormulario::get_sucursales_bodega($bodegaid);
        return $sucursales;
    }

    public static function guardar_producto($producto)
    {
        $codigo_comparar = strtoupper(trim($producto['codigo']));

        if (dtFormulario::existe_codigo($codigo_comparar)) {
            return ['success' => false, 'error' => 'El código del producto ya está registrado.'];
        }

        $productoid = dtFormulario::guardar_producto($producto);
        dtFormulario::guardar_materiales_producto($productoid, $producto['materiales']);

        return ['success' => true, 'productoid' => $productoid];
    }
}
