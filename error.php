<?php
$mensaje = "Ha ocurrido un error.";

if (isset($_GET['error'])) {
    $mensaje = $_GET['error'];
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Error</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            margin-top: 120px;
        }
        h2 {
            font-size: 22px;
        }
        form {
            margin-top: 15px;
        }
        input[type="submit"] {
            padding: 6px 14px;
            border: 1px solid #000;
            background-color: #fff;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>

    <h2>ERROR</h2>
    <p><?php echo $mensaje; ?></p>
    <form action="login.php" method="post">
        <input type="submit" value="VOLVER">
    </form>

</body>
</html>
