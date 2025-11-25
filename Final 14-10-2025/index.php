<?php
session_start();

// Si se envió el formulario, guardamos el usuario en sesión y redirigimos según botón
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario'] ?? '');
    if ($usuario === '') {
        $error = "Ingrese un nombre de usuario.";
    } else {
        $_SESSION['usuario'] = $usuario;
        // El valor del botón nos dice a dónde ir
        $accion = $_POST['accion'] ?? 'ingresar';
        if ($accion === 'ingresar') {
            header("Location: ingreso.php");
            exit();
        } else {
            header("Location: egreso.php");
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Inicio - Estacionamiento</title>
<style>
body { font-family: Arial, sans-serif; background: linear-gradient(120deg,#b2f7ef,#5cdb95,#05386b); height:100vh; display:flex; align-items:center; justify-content:center; margin:0;}
.card { background:#fff; padding:24px; border-radius:12px; width:320px; box-shadow:0 6px 18px rgba(0,0,0,0.15); text-align:center; }
input[type=text]{ width:100%; padding:10px; margin:8px 0; border-radius:8px; border:1px solid #ccc;}
button{ padding:10px 16px; border-radius:8px; border:none; cursor:pointer; color:#fff; font-weight:bold; }
.btn-ingresar{ background: #2a5298; margin-right:6px; }
.btn-retirar{ background: #1abc9c; }
.error{ color:#b00020; margin-bottom:10px; }
</style>
</head>
<body>
<div class="card">
  <h2>Iniciar sesión</h2>
  <?php if(!empty($error)): ?>
    <div class="error"><?=htmlspecialchars($error)?></div>
  <?php endif; ?>
  <form method="post" novalidate>
    <input type="text" name="usuario" placeholder="Nombre de usuario" value="<?=htmlspecialchars($_SESSION['usuario'] ?? '')?>" required>
    <div style="display:flex; justify-content:center; gap:6px;">
      <button type="submit" name="accion" value="ingresar" class="btn-ingresar">Ingresar</button>
      <button type="submit" name="accion" value="retirar" class="btn-retirar">Retirar</button>
    </div>
  </form>
</div>
</body>
</html>
