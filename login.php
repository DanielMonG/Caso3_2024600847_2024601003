<?php
// Detectar si se quiere cerrar sesión
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['usuario'])) {
    // Eliminar las cookies de sesión activa
    setcookie("usuario", "", time() - 3600);
    setcookie("clave", "", time() - 3600);
    
    // Las cookies de "recordar" se mantienen si existen
    
    // Redirigir al login
    header("Location: login.php");
    exit;
}
$usuarioGuardado = isset($_COOKIE['usuario']) ? $_COOKIE['usuario'] : "";
$claveGuardada = isset($_COOKIE['clave']) ? $_COOKIE['clave'] : "";
// Si hay sesión activa, redirigir automáticamente a inicio
if ($usuarioGuardado != "" && $claveGuardada != "") {
    header("Location: inicio.php");
    exit;
}
// Si no hay sesión activa, cargar los datos recordados (si existen)
$usuarioRecordado = isset($_COOKIE['usuario_recordado']) ? $_COOKIE['usuario_recordado'] : "";
$claveRecordada = isset($_COOKIE['clave_recordada']) ? $_COOKIE['clave_recordada'] : "";
$marcado = ($usuarioRecordado != "") ? "checked" : "";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            margin-top: 120px;
            background-image: url('data:image/png;base64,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');
            background-size: 50% 100%;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }
        h2 {
            font-size: 24px;
            margin-bottom: 20px;
        }
        input {
            padding: 6px;
            width: 180px;
            margin: 5px 0;
            border: 1px solid #000;
            border-radius: 2px;
        }
        input[type="checkbox"] {
            width: auto;
        }
        input[type="submit"] {
            width: 120px;
            background: #fff;
            border: 1px solid #000;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background: #f2f2f2;
        }
        label {
            font-size: 14px;
        }
    </style>
</head>
<body>
<form action="inicio.php" method="post">
    <h2>LOGIN</h2>
    <label>
	Usuario:
	</label>
	<input type="text" name="usuario"  value="<?php echo $usuarioRecordado; ?>"><br>
    <label>
	Contraseña:
	</label>
	<input type="password" name="clave"  value="<?php echo $claveRecordada; ?>"><br>
    <label>
        <input type="checkbox" name="recordar" <?php echo $marcado; ?>> Recuérdame
    </label><br><br>
    <input type="submit" value="INGRESAR">
</form>
</body>
</html>