<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Calculadora Steam</title>
  <link rel="stylesheet" href="./styles.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
</head>
<body>
  <h1>Calculadora Steam</h1>
  <h2>Obtenga el valor final de su compra en Steam</h2>
  <form action="" method="get">
    <label for="precio">Ingrese el precio:</label>
    <input id="precio" type="number" name="precio" placeholder="USD" step="any" required>
    <button id="convertir" type="submit">Convertir</button>
  </form>

  <?php
  $precioEnDolares = 0;
  $precioEnPesos = 0;
  $cotizacion = 1595.39;
  DEFINE('IVA', 0.21);

  if (isset($_GET)) {
    $precioEnDolares = round($_GET['precio'], 2);
    $precioEnPesos = round($precioEnDolares * $cotizacion * (1 + $IVA), 2);
  }
  ?>
  <h3><?php echo $precioEnDolares ?> USD en Steam cuestan: </h3>
  <div id="precio-final">$ <?php echo $precioEnPesos ?></div>
  <p>Dólar oficial + 21% IVA: $<?php echo $precioEnPesos ?></p>


</body>
</html>