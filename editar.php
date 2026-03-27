<?php
session_start();
if(!isset($_SESSION['usuario'])){
    header("location: ingreso.php");
    exit();
}

require 'db.php';

if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
    header("location: exito.php");
    exit();
}

$id = (int)$_GET['id'];
$mensaje = "";
$tipo_msg = "";

// Cargar datos actuales
$sql = "SELECT * FROM empleados WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$emp = mysqli_fetch_assoc($result);

if(!$emp){
    header("location: exito.php");
    exit();
}

// Procesar formulario
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $nombre           = trim($_POST['nombre']);
    $apellido         = trim($_POST['apellido']);
    $email            = trim($_POST['email']);
    $telefono         = trim($_POST['telefono']);
    $direccion        = trim($_POST['direccion']);
    $puesto           = trim($_POST['puesto']);
    $salario          = trim($_POST['salario']);
    $fecha_contratacion = trim($_POST['fecha_contratacion']);
    $foto_actual      = $emp['foto'];

    // Manejo de foto
    $nueva_foto = $foto_actual;
    if(isset($_FILES['foto']) && $_FILES['foto']['error'] === 0){
        $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','gif'];
        if(in_array($ext, $allowed) && $_FILES['foto']['size'] <= 5*1024*1024){
            $nombre_foto = 'emp_' . $id . '_' . time() . '.' . $ext;
            $destino = 'uploads/' . $nombre_foto;
            if(move_uploaded_file($_FILES['foto']['tmp_name'], $destino)){
                // Borrar foto anterior si existe y no es la default
                if(!empty($foto_actual) && $foto_actual !== 'default-user.png' && file_exists('uploads/' . $foto_actual)){
                    unlink('uploads/' . $foto_actual);
                }
                $nueva_foto = $nombre_foto;
            }
        } else {
            $mensaje = "La foto debe ser JPG, PNG o GIF y pesar menos de 5MB.";
            $tipo_msg = "error";
        }
    }

    if(empty($mensaje)){
        $sql_update = "UPDATE empleados SET nombre=?, apellido=?, email=?, telefono=?, direccion=?, puesto=?, salario=?, fecha_contratacion=?, foto=? WHERE id=?";
        $stmt_up = mysqli_prepare($conn, $sql_update);
        $salario_val = !empty($salario) ? $salario : null;
        $fecha_val   = !empty($fecha_contratacion) ? $fecha_contratacion : null;
        mysqli_stmt_bind_param($stmt_up, "sssssssssi",
            $nombre, $apellido, $email, $telefono, $direccion,
            $puesto, $salario_val, $fecha_val, $nueva_foto, $id
        );

        if(mysqli_stmt_execute($stmt_up)){
            $mensaje = "Empleado actualizado correctamente.";
            $tipo_msg = "success";
            // Refrescar datos
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            // Re-ejecutar la consulta de lectura
            $sql2 = "SELECT * FROM empleados WHERE id = ?";
            $stmt2 = mysqli_prepare($conn, $sql2);
            mysqli_stmt_bind_param($stmt2, "i", $id);
            mysqli_stmt_execute($stmt2);
            $emp = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt2));
        } else {
            $mensaje = "Error al actualizar: " . mysqli_error($conn);
            $tipo_msg = "error";
        }
    }
}

$upload_dir = "uploads/";
$foto = !empty($emp['foto']) ? $upload_dir . $emp['foto'] : $upload_dir . 'default-user.png';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Empleado — <?php echo htmlspecialchars($emp['nombre'] . ' ' . $emp['apellido']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #f5f2ee;
            --card: #ffffff;
            --accent: #c8a97e;
            --text: #1a1612;
            --muted: #7a7168;
            --border: #e8e2d9;
            --success: #2d6a4f;
            --error: #c0392b;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            background: var(--bg);
            font-family: 'DM Sans', sans-serif;
            color: var(--text);
            min-height: 100vh;
        }
        .topbar {
            background: var(--text);
            padding: 1rem 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .topbar a {
            color: var(--accent);
            text-decoration: none;
            font-size: .85rem;
            letter-spacing: .05em;
            text-transform: uppercase;
        }
        .topbar a:hover { color: #fff; }
        .topbar span {
            color: #fff;
            font-family: 'DM Serif Display', serif;
            font-size: 1.1rem;
        }

        .wrapper {
            max-width: 760px;
            margin: 3rem auto;
            padding: 0 1.5rem;
        }

        .page-title {
            font-family: 'DM Serif Display', serif;
            font-size: 1.8rem;
            margin-bottom: .3rem;
        }
        .page-sub {
            color: var(--muted);
            font-size: .9rem;
            margin-bottom: 2rem;
        }

        .alert {
            padding: .9rem 1.2rem;
            border-radius: 2px;
            font-size: .9rem;
            margin-bottom: 1.5rem;
        }
        .alert.success { background: #eaf4ef; border-left: 3px solid var(--success); color: var(--success); }
        .alert.error   { background: #fdf0ee; border-left: 3px solid var(--error);   color: var(--error); }

        .card {
            background: var(--card);
            border-radius: 4px;
            box-shadow: 0 2px 24px rgba(0,0,0,.07);
            overflow: hidden;
        }

        .foto-section {
            background: var(--text);
            padding: 2rem;
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }
        .foto-section img {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--accent);
        }
        .foto-section .foto-info h3 {
            font-family: 'DM Serif Display', serif;
            color: #fff;
            font-size: 1.3rem;
        }
        .foto-section .foto-info p {
            color: var(--muted);
            font-size: .82rem;
            margin-top: .2rem;
        }
        .foto-upload-label {
            display: inline-block;
            margin-top: .7rem;
            background: transparent;
            border: 1px solid var(--accent);
            color: var(--accent);
            padding: .4rem 1rem;
            border-radius: 2px;
            font-size: .78rem;
            letter-spacing: .07em;
            text-transform: uppercase;
            cursor: pointer;
            transition: all .2s;
        }
        .foto-upload-label:hover { background: var(--accent); color: #fff; }
        #foto { display: none; }

        .form-body { padding: 2rem; }

        .section-label {
            font-size: .68rem;
            letter-spacing: .15em;
            text-transform: uppercase;
            color: var(--accent);
            margin-bottom: 1rem;
            padding-bottom: .4rem;
            border-bottom: 1px solid var(--border);
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.2rem 2rem;
            margin-bottom: 2rem;
        }
        .form-group { display: flex; flex-direction: column; }
        .form-group.full { grid-column: 1 / -1; }
        .form-group label {
            font-size: .72rem;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: .3rem;
        }
        .form-group input,
        .form-group textarea {
            border: 1px solid var(--border);
            border-radius: 2px;
            padding: .6rem .85rem;
            font-family: 'DM Sans', sans-serif;
            font-size: .95rem;
            color: var(--text);
            background: #faf8f5;
            transition: border-color .2s;
            outline: none;
        }
        .form-group input:focus,
        .form-group textarea:focus {
            border-color: var(--accent);
            background: #fff;
        }
        .form-group textarea { resize: vertical; min-height: 80px; }

        .form-actions {
            display: flex;
            gap: 1rem;
            padding-top: 1.5rem;
            border-top: 1px solid var(--border);
        }
        .btn-save {
            background: var(--accent);
            color: #fff;
            border: none;
            padding: .7rem 2rem;
            border-radius: 2px;
            font-family: 'DM Sans', sans-serif;
            font-size: .85rem;
            letter-spacing: .07em;
            text-transform: uppercase;
            cursor: pointer;
            transition: background .2s;
        }
        .btn-save:hover { background: #b8966a; }
        .btn-cancel {
            background: transparent;
            color: var(--muted);
            border: 1px solid var(--border);
            padding: .7rem 2rem;
            border-radius: 2px;
            font-family: 'DM Sans', sans-serif;
            font-size: .85rem;
            letter-spacing: .07em;
            text-transform: uppercase;
            text-decoration: none;
            transition: all .2s;
        }
        .btn-cancel:hover { color: var(--text); border-color: var(--text); }

        @media(max-width: 600px){
            .form-grid { grid-template-columns: 1fr; }
            .foto-section { flex-direction: column; text-align: center; }
        }
    </style>
</head>
<body>

<div class="topbar">
    <span>Gestión de Empleados</span>
    <a href="exito.php">← Volver al listado</a>
</div>

<div class="wrapper">
    <div class="page-title">Editar Empleado</div>
    <div class="page-sub">ID #<?php echo $emp['id']; ?> · Modifica los campos que necesites y guarda los cambios.</div>

    <?php if($mensaje): ?>
        <div class="alert <?php echo $tipo_msg; ?>"><?php echo htmlspecialchars($mensaje); ?></div>
    <?php endif; ?>

    <div class="card">
        <form action="" method="post" enctype="multipart/form-data">

            <!-- Sección foto -->
            <div class="foto-section">
                <img src="<?php echo htmlspecialchars($foto); ?>" alt="Foto empleado" id="preview">
                <div class="foto-info">
                    <h3><?php echo htmlspecialchars($emp['nombre'] . ' ' . $emp['apellido']); ?></h3>
                    <p>JPG, PNG o GIF · Máx. 5MB</p>
                    <label for="foto" class="foto-upload-label">Cambiar foto</label>
                    <input type="file" name="foto" id="foto" accept="image/*">
                </div>
            </div>

            <div class="form-body">

                <div class="section-label">Datos Personales</div>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Nombre *</label>
                        <input type="text" name="nombre" value="<?php echo htmlspecialchars($emp['nombre']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Apellido *</label>
                        <input type="text" name="apellido" value="<?php echo htmlspecialchars($emp['apellido']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Correo Electrónico *</label>
                        <input type="email" name="email" value="<?php echo htmlspecialchars($emp['email']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Teléfono</label>
                        <input type="text" name="telefono" value="<?php echo htmlspecialchars($emp['telefono'] ?? ''); ?>">
                    </div>
                    <div class="form-group full">
                        <label>Dirección</label>
                        <textarea name="direccion"><?php echo htmlspecialchars($emp['direccion'] ?? ''); ?></textarea>
                    </div>
                </div>

                <div class="section-label">Datos Laborales</div>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Puesto</label>
                        <input type="text" name="puesto" value="<?php echo htmlspecialchars($emp['puesto'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label>Salario</label>
                        <input type="number" step="0.01" name="salario" value="<?php echo htmlspecialchars($emp['salario'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label>Fecha de Contratación</label>
                        <input type="date" name="fecha_contratacion" value="<?php echo htmlspecialchars($emp['fecha_contratacion'] ?? ''); ?>">
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-save">Guardar Cambios</button>
                    <a href="ver.php?id=<?php echo $emp['id']; ?>" class="btn-cancel">Cancelar</a>
                </div>

            </div>
        </form>
    </div>
</div>

<script>
    // Preview de foto antes de subir
    document.getElementById('foto').addEventListener('change', function(){
        const file = this.files[0];
        if(file){
            const reader = new FileReader();
            reader.onload = e => document.getElementById('preview').src = e.target.result;
            reader.readAsDataURL(file);
        }
    });
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>