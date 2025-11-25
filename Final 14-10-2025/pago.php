<?php
session_start();
if (empty($_SESSION['usuario'])) {
    header("Location: index.php");
    exit();
}
require_once 'conexion.php';

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    die("ID de vehículo inválido.");
}

// Obtener registro
$stmt = $conn->prepare("SELECT id, usuario, marca, modelo, patente, telefono, fecha_ingreso, fecha_egreso FROM vehiculos WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
if (!$res) die("Error en consulta: " . $conn->error);

$veh = $res->fetch_assoc();
if (!$veh) die("Vehículo no encontrado.");

if (empty($veh['fecha_egreso'])) {
    die("El vehículo no tiene fecha de egreso registrada. Volvé a egreso.php e intentá nuevamente.");
}

// Cálculo de horas (redondeo hacia arriba si hay minutos)
$inicio = new DateTime($veh['fecha_ingreso']);
$fin    = new DateTime($veh['fecha_egreso']);
$segundos = $fin->getTimestamp() - $inicio->getTimestamp();
if ($segundos < 0) $segundos = 0; // seguridad
$horas = (int) ceil($segundos / 3600.0);

// Tarifas
$precio_hora = 4500;          // pesos por hora
$plastico_por_hora = 9;      // botellas plástico por hora
$vidrio_por_hora = 6;        // botellas vidrio por hora
$carton_por_hora = 15;       // cajas cartón por hora

$total_pesos = $horas * $precio_hora;
$total_plastico = $horas * $plastico_por_hora;
$total_vidrio = $horas * $vidrio_por_hora;
$total_carton = $horas * $carton_por_hora;

// Si se envía el método de pago, podemos (opcional) registrar o mostrar confirmación y redirigir a final.php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $metodo = $_POST['metodo'] ?? '';
    // Podríamos guardar el método en otra tabla; por ahora simplemente redirigimos a final.php
    // (si querés guardar: INSERT en tabla pagos con id_vehiculo, metodo, fecha)
    header("Location: final.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Elegir medio de pago</title>
<style>
body{font-family:Arial, sans-serif; background:linear-gradient(120deg,#43cea2,#185a9d); height:100vh; display:flex; align-items:center; justify-content:center; margin:0;}
.card{width:480px; background:#fff; padding:24px; border-radius:12px; box-shadow:0 8px 24px rgba(0,0,0,0.12);}
h2{margin-top:0;}
.op{background:#eaf6ff; padding:12px; border-radius:8px; margin-top:10px;}
button{margin-top:14px; width:100%; padding:10px; border-radius:8px; border:none; background:#2a5298; color:#fff; cursor:pointer;}
.info{font-weight:600;}
</style>
</head>
<body>
<div class="card">
  <h2>Elegir medio de pago</h2>
  <p class="info">Vehículo: <?=htmlspecialchars($veh['marca'] . ' ' . $veh['modelo'] . ' - ' . $veh['patente'])?></p>
  <p><strong>Horas estacionado:</strong> <?= $horas ?> hora(s)</p>
  <p><strong>Total en pesos:</strong> $<?= number_format($total_pesos,0,',','.') ?></p>

  <form method="post">
    <div class="op">
      <label><input type="radio" name="metodo" value="pesos" required> En pesos ($<?= number_format($total_pesos,0,',','.') ?>)</label>
    </div>
    <div class="op">
      <label><input type="radio" name="metodo" value="plastico"> Con <?= $total_plastico ?> botellas de plástico (<?= $plastico_por_hora ?> por hora)</label>
    </div>
    <div class="op">
      <label><input type="radio" name="metodo" value="vidrio"> Con <?= $total_vidrio ?> botellas de vidrio (<?= $vidrio_por_hora ?> por hora)</label>
    </div>
    <div class="op">
      <label><input type="radio" name="metodo" value="carton"> Con <?= $total_carton ?> cajas de cartón (<?= $carton_por_hora ?> por hora)</label>
    </div>

    <button type="submit">Confirmar pago</button>
  </form>
</div>
</body>
</html>
