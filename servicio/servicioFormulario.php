<?php
include('../negocio/negFormulario.php');

$json = file_get_contents('php://input');
$data = json_decode($json, true);

$acc = $data['acc'] ?? '';

if ($acc === "GETSUCURSALESBYBODEGA") {
    $bodegaid = $data['bodegaid'] ?? null;
    $salida = negFormulario::get_sucursales_bodega($bodegaid);
    echo json_encode($salida);
}

if ($acc === "GUARDARPRODUCTO") {
    $codigo      = $data['codigo'];
    $nombre      = $data['nombre'];
    $bodegaid    = $data['bodega'];
    $sucursalid  = $data['sucursal'];
    $monedaid    = $data['moneda'];
    $precio      = $data['precio'];
    $materiales  = $data['material'];
    $descripcion = $data['descripcion'];

    $producto = [
        'codigo'      => $codigo,
        'nombre'      => $nombre,
        'bodegaid'    => $bodegaid,
        'sucursalid'  => $sucursalid,
        'monedaid'    => $monedaid,
        'precio'      => $precio,
        'materiales'  => $materiales,
        'descripcion' => $descripcion
    ];

    $salida = negFormulario::guardar_producto($producto);

    echo json_encode($salida);
}


