<?php
  require_once  'negocio/negFormulario.php';

  $bodegas = negFormulario::get_bodegas();
  $monedas = negFormulario::get_monedas();
  $materiales = negFormulario::get_materiales();
?>
<html>
<div id="cargando" style="display:none;position: fixed;top:0; left:0; right:0; bottom:0;background: rgba(0,0,0,0.5);color: white;font-size: 24px;text-align: center;padding-top: 20%;z-index: 9999;">Cargando...</div>
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="css/estilo.css">
  <script src="js/util.js"></script>
  <title>Formulario</title>
</head>

<body>
  <div class="container">
    <div class="form-box">
      <h2>Formulario de Producto</h2>
      <form id="formulario">

        <div class="form-row">
          <div class="form-group">
            <label for="codigo">Código</label>
            <input type="text" id="codigo" name="codigo" autocomplete="off">
          </div>
          <div class="form-group">
            <label for="nombre">Nombre</label>
            <input type="text" id="nombre" name="nombre" autocomplete="off">
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label for="bodega">Bodega</label>
            <select id="bodega" name="bodega" onchange="buscar_sucursal(this.value);">
              <option value=""></option>
              <?php foreach ($bodegas as $bodega): ?>
                <option value="<?= htmlspecialchars($bodega['bodegaid']) ?>">
                  <?= htmlspecialchars($bodega['bodega']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label for="sucursal">Sucursal</label>
            <select id="sucursal" name="sucursal">
              <option value=""></option>
            </select>
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label for="moneda">Moneda</label>
            <select id="moneda" name="moneda">
              <option value=""></option>
              <?php foreach ($monedas as $moneda): ?>
                <option value="<?= htmlspecialchars($moneda['monedaid']) ?>">
                  <?= htmlspecialchars($moneda['moneda']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label for="precio">Precio</label>
            <input type="text" id="precio" name="precio" onchange="convertir_comas(this)"  autocomplete="off">
          </div>
        </div>

        <div class="form-group">
          <label>Material del Producto</label>
          <div class="materiales">
            <?php foreach ($materiales as $material): ?>
              <label>
                <input type="checkbox" name="material[]" value="<?= htmlspecialchars($material['materialid']) ?>">
                <?= htmlspecialchars($material['material']) ?>
              </label>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="form-group">
          <label for="descripcion">Descripción</label>
          <textarea id="descripcion" name="descripcion" rows="4"  autocomplete="off"></textarea>
        </div>

        <div class="btn-center">
          <button type="submit" class="btn-guardar">Guardar Producto</button>
        </div>

      </form>
    </div>
  </div>
</body>

</html>

<script src="js/formulario.js"></script>