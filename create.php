<?php
include 'db.php';

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre             = mysqli_real_escape_string($conn, $_POST['nombre']);
    $apellido           = mysqli_real_escape_string($conn, $_POST['apellido']);
    $email              = mysqli_real_escape_string($conn, $_POST['email']);
    $telefono           = mysqli_real_escape_string($conn, $_POST['telefono']);
    $puesto             = mysqli_real_escape_string($conn, $_POST['puesto']);
    $salario            = mysqli_real_escape_string($conn, $_POST['salario']);
    $fecha_contratacion = mysqli_real_escape_string($conn, $_POST['fecha_contratacion']);
    $direccion          = mysqli_real_escape_string($conn, $_POST['direccion']);

    // VALIDAR CAMPOS OBLIGATORIOS
    if (empty($nombre) || empty($apellido) || empty($email) || empty($puesto)) {
        $error = "Los campos nombre, apellido, email y puesto son obligatorios";
    } else {

        // Procesar la imagen
        $foto = '';
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
        $max_size = 5 * 1024 * 1024; 
        $upload_dir = "uploads/";

        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $file_name = $_FILES['foto']['name'];
            $file_tmp  = $_FILES['foto']['tmp_name'];
            $file_size = $_FILES['foto']['size'];
            $file_ext  = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

            if (in_array($file_ext, $allowed_types)) {
                if ($file_size <= $max_size) {
                    $foto = uniqid('emp_', true) . '.' . $file_ext;
                    move_uploaded_file($file_tmp, $upload_dir . $foto); 
                } else {
                    $error = "El archivo de imagen es demasiado grande (máximo 2MB)";
                }
            } else {
                $error = "El archivo debe ser una imagen (jpg, png, jpeg, gif)";
            }
        }

        // Insertar si no hay errores
        if (empty($error)) {
            $sql = "INSERT INTO empleados 
                    (nombre, apellido, email, telefono, direccion, puesto, salario, fecha_contratacion, foto) 
                    VALUES 
                    ('$nombre','$apellido','$email','$telefono','$direccion','$puesto','$salario','$fecha_contratacion','$foto')";

            if (mysqli_query($conn, $sql)) { 
                $success = "Empleado agregado exitosamente ✅";
                header("refresh:2; url=exito.php");
                exit(); 
            } else {
                $error = "Error al agregar empleado: " . mysqli_error($conn);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Empleado</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
          rel="stylesheet"
          integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC"
          crossorigin="anonymous">
</head>
<body>
    <div class="container">
        <h1 class="my-4">Agregar Nuevo Empleado</h1>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?php echo $error ?></div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success"><?php echo $success ?></div>
        <?php endif; ?>

        <form action="create.php" method="post">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre:</label>
                        <input type="text" name="nombre" id="nombre" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="apellido" class="form-label">Apellido:</label>
                        <!-- ✅ name="apellido", no "nombre" -->
                        <input type="text" name="apellido" id="apellido" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email:</label>
                        <!-- ✅ type="email" -->
                        <input type="email" name="email" id="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="telefono" class="form-label">Teléfono:</label>
                        <input type="number" name="telefono" id="telefono" class="form-control" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="puesto" class="form-label">Puesto:</label>
                        <input type="text" name="puesto" id="puesto" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="salario" class="form-label">Salario:</label>
                        <input type="number" name="salario" id="salario" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="fecha_contratacion" class="form-label">Fecha de Contratación:</label>
                        <input type="date" name="fecha_contratacion" id="fecha_contratacion" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="foto" class="form-label">Foto:</label>
                        <input type="file" name="foto" id="foto" class="form-control" accept="image/*">
                    </div>
                    <div class="mb-3">
                        <label for="direccion" class="form-label">Dirección:</label>
                        <input type="text" name="direccion" id="direccion" class="form-control" required>
                    </div>
                </div>

            </div>

            <button type="submit" class="btn btn-primary">Guardar Empleado</button>
            <a href="exito.php" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
            crossorigin="anonymous"></script>
</body>
</html>