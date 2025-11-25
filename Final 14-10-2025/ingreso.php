<?php
session_start();
if (empty($_SESSION['usuario'])) {
    header("Location: index.php");
    exit();
}
require_once 'conexion.php';

$usuario = $_SESSION['usuario'];
$mensaje = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Usamos input date y time (o fallback)
    $fecha = $_POST['fecha_ingreso'] ?? '';
    $hora  = $_POST['hora_ingreso'] ?? '';
    $marca = trim($_POST['marca'] ?? '');
    $modelo= trim($_POST['modelo'] ?? '');
    $patente= trim($_POST['patente'] ?? '');
    $telefono= trim($_POST['telefono'] ?? '');

    if (!$fecha || !$hora || !$marca || !$modelo || !$patente || !$telefono) {
        $error = "Completa todos los campos.";
    } else {
        // construir DATETIME YYYY-MM-DD HH:MM:SS
        $fecha_ingreso = date('Y-m-d H:i:s', strtotime("$fecha $hora"));

        $stmt = $conn->prepare("INSERT INTO vehiculos (usuario, marca, modelo, patente, telefono, fecha_ingreso) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $usuario, $marca, $modelo, $patente, $telefono, $fecha_ingreso);

        if ($stmt->execute()) {
            // redirigir a index
            echo "<script>alert('Vehículo registrado correctamente.'); window.location.href='index.php';</script>";
            exit();
        } else {
            $error = "Error al registrar: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Ingreso - Estacionamiento</title>
<style>
body{font-family:Arial, sans-serif; background:linear-gradient(120deg,#00c6ff,#0072ff); height:100vh; display:flex; align-items:center; justify-content:center; margin:0;}
.form{background:#f7f7f7; padding:24px; border-radius:12px; width:380px; box-shadow:0 6px 18px rgba(0,0,0,0.12);}
label{display:block; margin-top:8px; font-weight:600;}
input, select{width:100%; padding:9px; margin-top:6px; border-radius:8px; border:1px solid #ccc;}
.info{background:#e8f5e9; color:#2e7d32; padding:10px; border-radius:8px; margin-top:10px; font-weight:bold;}
button{margin-top:14px; width:100%; padding:10px; border-radius:8px; border:none; background:#1abc9c; color:#fff; font-weight:bold; cursor:pointer;}
.error{color:#b00020; margin-top:10px;}
</style>
</head>
<body>
<div class="form">
  <h2>Registrar Ingreso (usuario: <?=htmlspecialchars($usuario)?>)</h2>

  <?php if($error): ?><div class="error"><?=htmlspecialchars($error)?></div><?php endif; ?>

  <form method="post">
    <label>Fecha de ingreso</label>
    <input type="date" name="fecha_ingreso" required>

    <label>Hora de ingreso</label>
    <input type="time" name="hora_ingreso" required>

    <div class="info">Precio por hora: $4500</div>

    <label>Marca</label>
    <input type="text" name="marca" required>

    <label>Modelo</label>
    <input type="text" name="modelo" required>

    <label>Patente</label>
    <input type="text" name="patente" required>

    <label>Teléfono</label>
    <input type="text" name="telefono" required>

    <button type="submit">Registrar</button>
  </form>
</div>
</body>
</html>
