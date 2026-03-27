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

// Cargar datos del empleado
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

// Confirmar eliminación
if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['confirmar'])){
    // Borrar foto del servidor si existe
    if(!empty($emp['foto']) && $emp['foto'] !== 'default-user.png'){
        $ruta_foto = 'uploads/' . $emp['foto'];
        if(file_exists($ruta_foto)){
            unlink($ruta_foto);
        }
    }

    $sql_del = "DELETE FROM empleados WHERE id = ?";
    $stmt_del = mysqli_prepare($conn, $sql_del);
    mysqli_stmt_bind_param($stmt_del, "i", $id);

    if(mysqli_stmt_execute($stmt_del)){
        header("location: exito.php?deleted=1");
        exit();
    } else {
        $error = "Error al eliminar: " . mysqli_error($conn);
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
    <title>Eliminar Empleado</title>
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
            --danger: #c0392b;
            --danger-bg: #fdf0ee;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            background: var(--bg);
            font-family: 'DM Sans', sans-serif;
            color: var(--text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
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
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1.5rem;
        }

        .confirm-card {
            background: var(--card);
            border-radius: 4px;
            box-shadow: 0 2px 32px rgba(0,0,0,.1);
            width: 100%;
            max-width: 480px;
            overflow: hidden;
        }

        .danger-banner {
            background: var(--danger);
            padding: 1.5rem 2rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .danger-icon {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: rgba(255,255,255,.15);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 1.3rem;
        }
        .danger-banner h2 {
            font-family: 'DM Serif Display', serif;
            color: #fff;
            font-size: 1.3rem;
            line-height: 1.2;
        }
        .danger-banner p {
            color: rgba(255,255,255,.75);
            font-size: .82rem;
            margin-top: .2rem;
        }

        .emp-preview {
            padding: 1.5rem 2rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            border-bottom: 1px solid var(--border);
        }
        .emp-preview img {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--border);
        }
        .emp-preview .emp-name {
            font-weight: 500;
            font-size: 1.05rem;
        }
        .emp-preview .emp-meta {
            font-size: .82rem;
            color: var(--muted);
            margin-top: .15rem;
        }
        .emp-preview .emp-id {
            margin-left: auto;
            font-size: .75rem;
            color: var(--muted);
            letter-spacing: .08em;
        }

        .warning-box {
            background: var(--danger-bg);
            border-left: 3px solid var(--danger);
            margin: 1.5rem 2rem;
            padding: .9rem 1.1rem;
            border-radius: 0 2px 2px 0;
            font-size: .85rem;
            color: var(--danger);
        }
        .warning-box strong { display: block; margin-bottom: .2rem; }

        .card-body { padding: 0 2rem 1.5rem; }

        <?php if(isset($error)): ?>
        .error-msg {
            background: var(--danger-bg);
            border-left: 3px solid var(--danger);
            padding: .8rem 1rem;
            color: var(--danger);
            font-size: .85rem;
            margin-bottom: 1rem;
            border-radius: 0 2px 2px 0;
        }
        <?php endif; ?>

        .btn-group-actions {
            display: flex;
            gap: .8rem;
        }
        .btn-delete {
            flex: 1;
            background: var(--danger);
            color: #fff;
            border: none;
            padding: .75rem 1.5rem;
            border-radius: 2px;
            font-family: 'DM Sans', sans-serif;
            font-size: .85rem;
            letter-spacing: .07em;
            text-transform: uppercase;
            cursor: pointer;
            transition: background .2s;
        }
        .btn-delete:hover { background: #a93226; }
        .btn-cancel {
            flex: 1;
            background: transparent;
            color: var(--muted);
            border: 1px solid var(--border);
            padding: .75rem 1.5rem;
            border-radius: 2px;
            font-family: 'DM Sans', sans-serif;
            font-size: .85rem;
            letter-spacing: .07em;
            text-transform: uppercase;
            text-decoration: none;
            text-align: center;
            transition: all .2s;
        }
        .btn-cancel:hover { color: var(--text); border-color: var(--text); }
    </style>
</head>
<body>

<div class="topbar">
    <span>Gestión de Empleados</span>
    <a href="exito.php">← Volver al listado</a>
</div>

<div class="wrapper">
    <div class="confirm-card">

        <div class="danger-banner">
            <div class="danger-icon">⚠️</div>
            <div>
                <h2>Confirmar Eliminación</h2>
                <p>Esta acción no se puede deshacer</p>
            </div>
        </div>

        <div class="emp-preview">
            <img src="<?php echo htmlspecialchars($foto); ?>" alt="Foto">
            <div>
                <div class="emp-name"><?php echo htmlspecialchars($emp['nombre'] . ' ' . $emp['apellido']); ?></div>
                <div class="emp-meta">
                    <?php echo htmlspecialchars($emp['email']); ?>
                    <?php if(!empty($emp['puesto'])): ?> · <?php echo htmlspecialchars($emp['puesto']); ?><?php endif; ?>
                </div>
            </div>
            <div class="emp-id">ID #<?php echo $emp['id']; ?></div>
        </div>

        <div class="warning-box">
            <strong>¿Estás completamente seguro?</strong>
            Se eliminarán todos los datos de este empleado, incluyendo su foto. Esta operación es permanente.
        </div>

        <div class="card-body">
            <?php if(isset($error)): ?>
                <div class="error-msg"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form action="" method="post">
                <div class="btn-group-actions">
                    <button type="submit" name="confirmar" value="1" class="btn-delete">Sí, eliminar</button>
                    <a href="ver.php?id=<?php echo $emp['id']; ?>" class="btn-cancel">Cancelar</a>
                </div>
            </form>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>