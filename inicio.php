<?php
// ------------------- LOGIN y COOKIES -------------------
if (!empty($_POST) && isset($_POST['usuario'])) {
    $usuario = $_POST['usuario'];
    $clave = $_POST['clave'];
    $recordar = isset($_POST['recordar']);

    $usuarioValido = "admin";
    $claveValida = "1234";

    if ($usuario === $usuarioValido && $clave === $claveValida) {
        if ($recordar) {
            $t = time() + (30 * 24 * 60 * 60);
            setcookie("usuario_recordado", $usuario, $t);
            setcookie("clave_recordada", $clave, $t);
        }
        $t = time() + (30 * 24 * 60 * 60);
        setcookie("usuario", $usuario, $t);
        setcookie("clave", $clave, $t);
    } else {
        header("Location: error.php?error=Usuario o contraseña incorrectos");
        exit;
    }
}

$usuarioGuardado = $_COOKIE['usuario'] ?? "";
$claveGuardada = $_COOKIE['clave'] ?? "";
if ($usuarioGuardado == "" || $claveGuardada == "") {
    header("Location: login.php");
    exit;
}

// ------------------ BD ------------------
include "conexion.php";

// Agregar producto
if (isset($_POST['agregar']) && !isset($_POST['usuario'])) {
    $conn->query("INSERT INTO productos (NOMBRE, PRECIO, DESCRIPCION) VALUES ('". $conn->real_escape_string($_POST['nombre']) ."', '". $conn->real_escape_string($_POST['precio']) ."', '". $conn->real_escape_string($_POST['descripcion']) ."')");
    header("Location: inicio.php");
    exit;
}

// Eliminar producto
if (isset($_GET['eliminar'])) {
    $idEliminar = intval($_GET['eliminar']);
    $conn->query("DELETE FROM productos WHERE ID=$idEliminar");
    header("Location: inicio.php");
    exit;
}

// Editar producto
if (isset($_POST['editar'])) {
    $id = intval($_POST['id']);
    $nombre = $conn->real_escape_string($_POST['nombre']);
    $precio = $conn->real_escape_string($_POST['precio']);
    $descripcion = $conn->real_escape_string($_POST['descripcion']);

    $conn->query("UPDATE productos SET NOMBRE='$nombre', PRECIO='$precio', DESCRIPCION='$descripcion' WHERE ID=$id");
    header("Location: inicio.php");
    exit;
}

// Obtener productos
$productos = $conn->query("SELECT * FROM productos");
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Inventario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <script>
        function seleccionar(id, nombre, precio, descripcion) {
            document.getElementById("id").value = id;
            document.getElementById("nombre").value = nombre;
            document.getElementById("precio").value = precio;
            document.getElementById("descripcion").value = descripcion;

            // Habilitar el fieldset de edición
            document.getElementById("formEditar").removeAttribute("disabled");
        }
    </script>
</head>

<body class="container mt-4">

    <h2 class="text-center">Bienvenido, <?php echo htmlspecialchars($usuarioGuardado); ?></h2>
    <form action="login.php" method="post" class="text-end mb-3"><input type="submit" value="Cerrar sesión" class="btn btn-danger"></form>
    <hr>

    <div class="row">
        <div class="col-md-6">
            <h3>Lista de productos</h3>

            <table class="table table-bordered text-center">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Precio</th>
                        <th>Descripción</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $productos->fetch_assoc()) { ?>
                        <tr>
                            <td><?php echo $row['ID']; ?></td>
                            <td><input class="form-control" type="text" value="<?php echo htmlspecialchars($row['NOMBRE']); ?>" disabled></td>
                            <td><input class="form-control" type="text" value="<?php echo htmlspecialchars($row['PRECIO']); ?>" disabled></td>
                            <td><textarea class="form-control" disabled><?php echo htmlspecialchars($row['DESCRIPCION']); ?></textarea></td>
                            <td>
                                <button type="button" class="btn btn-warning mb-1" onclick="seleccionar('<?php echo $row['ID']; ?>', '<?php echo addslashes($row['NOMBRE']); ?>', '<?php echo $row['PRECIO']; ?>', '<?php echo addslashes($row['DESCRIPCION']); ?>')">Seleccionar</button>
                                <a href="inicio.php?eliminar=<?php echo $row['ID']; ?>" onclick="return confirm('¿Eliminar producto?');" class="btn btn-danger">Eliminar</a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

        <div class="col-md-6">
            <h3>Agregar producto</h3>
            <form method="post" class="mb-4">
                <input class="form-control mb-2" type="text" name="nombre" placeholder="Nombre" required>
                <input class="form-control mb-2" type="number" step="0.01" name="precio" placeholder="Precio" required>
                <textarea class="form-control mb-2" name="descripcion" placeholder="Descripción"></textarea>
                <input type="submit" name="agregar" value="Agregar" class="btn btn-primary">
            </form>

            <h3>Editar producto seleccionado</h3>
            <form method="post">
                <fieldset id="formEditar" disabled class="border p-3 mb-4">
                    <legend>Editar producto</legend>
                    <input type="hidden" id="id" name="id">
                    <input class="form-control mb-2" type="text" id="nombre" name="nombre" placeholder="Nombre" required>
                    <input class="form-control mb-2" type="number" step="0.01" id="precio" name="precio" placeholder="Precio" required>
                    <textarea class="form-control mb-2" id="descripcion" name="descripcion" placeholder="Descripción"></textarea>
                    <button type="submit" name="editar" class="btn btn-success">Guardar Cambios</button>
                </fieldset>
            </form>
        </div>
    </div>

</body>
</html>