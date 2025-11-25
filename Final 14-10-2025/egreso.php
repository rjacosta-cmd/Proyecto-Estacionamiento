<?php
session_start();
if (empty($_SESSION['usuario'])) {
    header("Location: index.php");
    exit();
}
require_once 'conexion.php';
$usuario = $_SESSION['usuario'];
$error = '';

// Obtener vehículos activos (sin fecha_egreso) del usuario
$stmt = $conn->prepare("SELECT id, marca, modelo, patente, fecha_ingreso FROM vehiculos WHERE usuario = ? AND fecha_egreso IS NULL ORDER BY fecha_ingreso ASC");
$stmt->bind_param("s", $usuario);
$stmt->execute();
$result = $stmt->get_result();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $vehiculo_id = intval($_POST['vehiculo_id'] ?? 0);
    $fecha = $_POST['fecha_egreso'] ?? '';
    $hora  = $_POST['hora_egreso'] ?? '';

    if ($vehiculo_id <= 0 || !$fecha || !$hora) {
        $error = "Seleccioná vehículo y completá fecha/hora de egreso.";
    } else {
        $fecha_egreso = date('Y-m-d H:i:s', strtotime("$fecha $hora"));
        $upd = $conn->prepare("UPDATE vehiculos SET fecha_egreso = ? WHERE id = ? AND usuario = ?");
        $upd->bind_param("sis", $fecha_egreso, $vehiculo_id, $usuario);
        if ($upd->execute()) {
            header("Location: pago.php?id=$vehiculo_id");
            exit();
        } else {
            $error = "Error al actualizar egreso: " . $upd->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Egreso - Estacionamiento</title>
<style>
body{font-family:Arial, sans-serif; background:linear-gradient(120deg,#38ef7d,#11998e); height:100vh; display:flex; align-items:center; justify-content:center; margin:0;}
.form{background:#f7f7f7; padding:24px; border-radius:12px; width:420px; box-shadow:0 6px 18px rgba(0,0,0,0.12);}
label{display:block; margin-top:8px; font-weight:600;}
select,input{width:100%; padding:9px; margin-top:6px; border-radius:8px; border:1px solid #ccc;}
button{margin-top:14px; width:100%; padding:10px; border-radius:8px; border:none; background:#2a5298; color:#fff; font-weight:bold; cursor:pointer;}
.error{color:#b00020; margin-top:10px;}
.note{font-size:0.9em; color:#555; margin-top:8px;}
</style>
</head>
<body>
<div class="form">
  <h2>Retirar vehículo (usuario: <?=htmlspecialchars($usuario)?>)</h2>
  <?php if($error): ?><div class="error"><?=htmlspecialchars($error)?></div><?php endif; ?>

  <?php if ($result->num_rows === 0): ?>
      <p>No hay vehículos activos registrados para este usuario.</p>
      <p><a href="index.php">Volver al inicio</a></p>
  <?php else: ?>
    <form method="post">
      <label>Seleccioná vehículo</label>
      <select name="vehiculo_id" required>
        <option value="">-- Elegir --</option>
        <?php while($r = $result->fetch_assoc()): ?>
          <option value="<?= $r['id'] ?>">
            <?= htmlspecialchars($r['marca'] . ' ' . $r['modelo'] . ' - ' . $r['patente'] . ' (Ingreso: ' . $r['fecha_ingreso'] . ')') ?>
          </option>
        <?php endwhile; ?>
      </select>

      <label>Fecha de egreso</label>
      <input type="date" name="fecha_egreso" required>

      <label>Hora de egreso</label>
      <input type="time" name="hora_egreso" required>

      <div class="note">Asegurate de usar la fecha y hora reales del retiro.</div>

      <button type="submit">Retirar</button>
    </form>
  <?php endif; ?>
</div>
</body>
</html>
