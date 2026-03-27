<?php
require 'db.php';
$mensaje="";
if ($_SERVER["REQUEST_METHOD"]=="POST"){
    $usuario=trim($_POST['usuario']);
    $contraseña=password_hash($_POST['password'], PASSWORD_DEFAULT);
    $sql="INSERT INTO usuarios(usuario,contraseña) VALUES (?,?)";
    $stmt=mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt,"ss",$usuario,$contraseña);

    if(mysqli_stmt_execute($stmt)){
        header("location:ingreso.php");
        exit();
    }else{
        $mensaje="Error: El usuario ya existe 😒";
    }
}
?>

<!-- Sección de HTML -->
 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Ingreso</title>
    <link rel="stylesheet" href="./assets/css/estilos2.css">
    <link rel="stylesheet" href="./assets/css/style.css">
</head>
<body>
    <div class="form-container">
        <h2>Formulario de Registro</h2>
        <?php if($mensaje): ?>
            <p class="error"><?php echo $mensaje ?></p>
            <?php endif; ?>
            <form action="" method="post">
                <input type="text" name="usuario" placeholder="usuario" required>
                <input type="password" name="password" placeholder="contraseña" required>
                <button type="submit">REGISTRARSE</button>
            </form>
            <a href="./ingreso.php">Ya tienes cuenta? Inicia Sesion</a>
    </div>
</body>
</html>
