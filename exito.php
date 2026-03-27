<?php
session_start();
if(!isset($_SESSION['usuario'])){
    header("location: ingreso.php");
    exit();
}
$usuario = $_SESSION['usuario'];

include 'db.php'; // 
$upload_dir = "uploads/";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Empleados</title>
    <link rel="stylesheet" href="./assets/css/estilos2.css">
    <link rel="stylesheet" href="./assets/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>
    <div class="container">
        <h2>Bienvenido(a), <?php echo htmlspecialchars($usuario) ?></h2>
        <h1 class="my-4">Gestión de Empleados</h1>
        <a href="create.php" class="btn btn-primary mb-4">Agregar Nuevo Empleado</a>

        <div class="table-responsive">
            <table class="table table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Foto</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Puesto</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT * FROM empleados ORDER BY id DESC";
                    $result = mysqli_query($conn, $sql);

                    if(mysqli_num_rows($result) > 0){
                        while($row = mysqli_fetch_assoc($result)){
                            $foto = !empty($row['foto']) ? $row['foto'] : 'default-user.png';
                    ?>
                        <tr>
                            <td><?php echo $row['id'] ?></td>
                            <td>
                                <img src="<?php echo $upload_dir . $foto; ?>" alt="foto" class="img-thumbnail" width="60">
                            </td>
                            <td><?php echo htmlspecialchars($row['nombre'] . ' ' . $row['apellido']) ?></td>
                            <td><?php echo htmlspecialchars($row['email']) ?></td>
                            <td><?php echo htmlspecialchars($row['puesto']) ?></td>
                            <td>
                                <a href="ver.php?id=<?php echo $row['id']; ?>" class="btn btn-info btn-sm">Ver</a>
                                <a href="editar.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Editar</a>
                                <a href="eliminar.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm"
                                   onclick="return confirm('¿Estás seguro de querer eliminar este empleado?')">Eliminar</a>
                            </td>
                        </tr>
                    <?php
                        } 
                    } else { 
                        echo "<tr><td colspan='6'>No hay empleados registrados</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <a href="./cerrarsesion.php">
            <button type="button" style="background-color:black; color:white; border-radius:10px;">Cerrar Sesión</button>
        </a>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>