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

$upload_dir = "uploads/";
$foto = !empty($emp['foto']) ? $upload_dir . $emp['foto'] : 'uploads/default-user.png';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ver Empleado — <?php echo htmlspecialchars($emp['nombre'] . ' ' . $emp['apellido']); ?></title>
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
            letter-spacing: .04em;
        }

        .wrapper {
            max-width: 860px;
            margin: 3rem auto;
            padding: 0 1.5rem;
        }

        .profile-card {
            background: var(--card);
            border-radius: 4px;
            overflow: hidden;
            box-shadow: 0 2px 24px rgba(0,0,0,.07);
        }

        .profile-header {
            background: var(--text);
            padding: 2.5rem;
            display: flex;
            align-items: center;
            gap: 2rem;
        }
        .profile-header img {
            width: 110px;
            height: 110px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--accent);
        }
        .profile-header .info h1 {
            font-family: 'DM Serif Display', serif;
            font-size: 1.9rem;
            color: #fff;
            line-height: 1.1;
        }
        .profile-header .info .puesto {
            color: var(--accent);
            font-size: .9rem;
            letter-spacing: .08em;
            text-transform: uppercase;
            margin-top: .3rem;
        }
        .badge-id {
            margin-left: auto;
            background: rgba(200,169,126,.15);
            border: 1px solid var(--accent);
            color: var(--accent);
            padding: .4rem .9rem;
            border-radius: 2px;
            font-size: .8rem;
            letter-spacing: .1em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .profile-body {
            padding: 2.5rem;
        }
        .section-title {
            font-size: .7rem;
            letter-spacing: .15em;
            text-transform: uppercase;
            color: var(--accent);
            margin-bottom: 1.2rem;
            padding-bottom: .5rem;
            border-bottom: 1px solid var(--border);
        }
        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem 3rem;
            margin-bottom: 2.5rem;
        }
        .field label {
            font-size: .72rem;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: var(--muted);
            display: block;
            margin-bottom: .25rem;
        }
        .field span {
            font-size: 1rem;
            font-weight: 500;
            color: var(--text);
        }
        .field span.empty {
            color: var(--muted);
            font-weight: 300;
            font-style: italic;
        }

        .actions {
            display: flex;
            gap: 1rem;
            padding: 1.5rem 2.5rem;
            border-top: 1px solid var(--border);
            background: #faf8f5;
        }
        .btn-edit {
            background: var(--accent);
            color: #fff;
            border: none;
            padding: .65rem 1.8rem;
            border-radius: 2px;
            font-family: 'DM Sans', sans-serif;
            font-size: .85rem;
            letter-spacing: .06em;
            text-transform: uppercase;
            text-decoration: none;
            cursor: pointer;
            transition: background .2s;
        }
        .btn-edit:hover { background: #b8966a; color: #fff; }
        .btn-delete {
            background: transparent;
            color: #c0392b;
            border: 1px solid #c0392b;
            padding: .65rem 1.8rem;
            border-radius: 2px;
            font-family: 'DM Sans', sans-serif;
            font-size: .85rem;
            letter-spacing: .06em;
            text-transform: uppercase;
            text-decoration: none;
            cursor: pointer;
            transition: all .2s;
        }
        .btn-delete:hover { background: #c0392b; color: #fff; }
        .btn-back {
            background: transparent;
            color: var(--muted);
            border: 1px solid var(--border);
            padding: .65rem 1.8rem;
            border-radius: 2px;
            font-family: 'DM Sans', sans-serif;
            font-size: .85rem;
            letter-spacing: .06em;
            text-transform: uppercase;
            text-decoration: none;
            margin-left: auto;
            transition: all .2s;
        }
        .btn-back:hover { color: var(--text); border-color: var(--text); }

        @media(max-width: 600px){
            .grid { grid-template-columns: 1fr; }
            .profile-header { flex-direction: column; text-align: center; }
            .badge-id { margin-left: 0; }
        }
    </style>
</head>
<body>

<div class="topbar">
    <span>Gestión de Empleados</span>
    <a href="exito.php">← Volver al listado</a>
</div>

<div class="wrapper">
    <div class="profile-card">

        <div class="profile-header">
            <img src="<?php echo htmlspecialchars($foto); ?>" alt="Foto de <?php echo htmlspecialchars($emp['nombre']); ?>">
            <div class="info">
                <h1><?php echo htmlspecialchars($emp['nombre'] . ' ' . $emp['apellido']); ?></h1>
                <div class="puesto"><?php echo htmlspecialchars($emp['puesto'] ?? 'Sin puesto asignado'); ?></div>
            </div>
            <div class="badge-id">ID #<?php echo $emp['id']; ?></div>
        </div>

        <div class="profile-body">

            <div class="section-title">Información de Contacto</div>
            <div class="grid">
                <div class="field">
                    <label>Correo Electrónico</label>
                    <span><?php echo htmlspecialchars($emp['email']); ?></span>
                </div>
                <div class="field">
                    <label>Teléfono</label>
                    <span><?php echo !empty($emp['telefono']) ? htmlspecialchars($emp['telefono']) : '<span class="empty">No registrado</span>'; ?></span>
                </div>
                <div class="field" style="grid-column: 1 / -1;">
                    <label>Dirección</label>
                    <span><?php echo !empty($emp['direccion']) ? htmlspecialchars($emp['direccion']) : '<span class="empty">No registrada</span>'; ?></span>
                </div>
            </div>

            <div class="section-title">Información Laboral</div>
            <div class="grid">
                <div class="field">
                    <label>Puesto</label>
                    <span><?php echo !empty($emp['puesto']) ? htmlspecialchars($emp['puesto']) : '<span class="empty">No asignado</span>'; ?></span>
                </div>
                <div class="field">
                    <label>Salario</label>
                    <span><?php echo !empty($emp['salario']) ? '$' . number_format($emp['salario'], 2) : '<span class="empty">No registrado</span>'; ?></span>
                </div>
                <div class="field">
                    <label>Fecha de Contratación</label>
                    <span><?php echo !empty($emp['fecha_contratacion']) ? date('d/m/Y', strtotime($emp['fecha_contratacion'])) : '<span class="empty">No registrada</span>'; ?></span>
                </div>
                <div class="field">
                    <label>Registrado el</label>
                    <span><?php echo date('d/m/Y H:i', strtotime($emp['created_at'])); ?></span>
                </div>
            </div>

        </div>

        <div class="actions">
            <a href="editar.php?id=<?php echo $emp['id']; ?>" class="btn-edit">Editar</a>
            <a href="eliminar.php?id=<?php echo $emp['id']; ?>" class="btn-delete"
               onclick="return confirm('¿Estás seguro de eliminar a <?php echo htmlspecialchars($emp['nombre']); ?>?')">Eliminar</a>
            <a href="exito.php" class="btn-back">Volver</a>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>