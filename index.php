<?php
$con = new mysqli("localhost", "root", "", "formulario", 3306);

if ($con->connect_error) {
    die("Error de conexión: " . $con->connect_error);
}

$msgFinal = "";

if (isset($_POST['enviar'])) {

    $nombre  = $con->real_escape_string($_POST['nombre']);
    $numero  = $con->real_escape_string($_POST['numero']);
    $correo  = $con->real_escape_string($_POST['correo']);
    $asunto  = $con->real_escape_string($_POST['asunto']);
    $mensaje = $con->real_escape_string($_POST['mensaje']);
    $fecha   = $con->real_escape_string($_POST['fecha']);

    $sql = "INSERT INTO formulario (nombre, numero, correo, asunto, mensaje, fecha)
            VALUES ('$nombre', '$numero', '$correo', '$asunto', '$mensaje','$fecha')";

    if ($con->query($sql)) {
        $msgFinal = "<div>Mensaje enviado correctamente</div>";
    } else {
        $msgFinal = "<div>Error al enviar mensaje: " . $con->error . "</div>";
    }
}
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css&quot; rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <title>Formulario</title>
</head>
<body>
    <body class="bg-light">
    <div class="container mt-5">
    <div class="card shadow-lg p-4">
    <h2 class="text-center text-primary mb-4">Formulario de Contacto</h2>
        <form method="POST" action="">
        <div class="row mb-3">
        <div class="col-md-6">
          <label for="nombre" class="form-label">Nombre completo</label>
          <input type="text" name="nombre" id="nombre" class="form-control" required>
        </div>

        <div class="col-md-6">
          <label for="numero" class="form-label">Número de teléfono</label>
          <input type="tel" name="numero" id="numero" class="form-control" required>
        </div>
      </div>

      <div class="row mb-3">
        <div class="col-md-6">
          <label for="correo" class="form-label">Correo electrónico</label>
          <input type="email" name="correo" id="correo" class="form-control" required>
        </div>

        <div class="col-md-6">
          <label for="asunto" class="form-label">Asunto</label>
          <input type="text" name="asunto" id="asunto" class="form-control" required>
        </div>
      </div>

      <div class="mb-3">
        <label for="mensaje" class="form-label">Mensaje</label>
        <textarea name="mensaje" id="mensaje" rows="5" class="form-control" required></textarea>
      </div>

      <div class="mb-3">
        <label for="fecha" class="form-label">Fecha</label>
        <input type="date" name="fecha" id="fecha" class="form-control" required>
      </div>

      <div class="text-center">
        <button type="submit" name="enviar" class="btn btn-primary px-5">Enviar</button>
      </div>
    </form>
</body>
</html>