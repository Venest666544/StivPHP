<?php
session_start();

if(isset($_SESSION['usuario'])){
    header("location: exito.php");
    exit();
}

require 'db.php';

$mensaje="";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $usuario=trim($_POST['usuario']);
    $password= $_POST['password'];

    $sql="SELECT id, contraseña FROM usuarios WHERE usuario=?";
    $stmt=mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt,"s",$usuario);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt,$id,$hash);

    if(mysqli_stmt_fetch($stmt) && password_verify($password,$hash)){
        //Guardar la sesión
        $_SESSION['usuario']=$usuario;
        $_SESSION['id']=$id;
        header("location:exito.php"); // ir a la pagina Index
        exit();
    }else{
        $mensaje="Usuario o contraseña incorrectos";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Log In</title>
    <link rel="stylesheet" href="./assets/css/estilos2.css">
    <link rel="stylesheet" href="./assets/css/style.css">
</head>
<body>
    <div class="form-container">
        <h2>Formulario de Inicio de Sesion</h2>
        <?php if($mensaje): ?> <p class="error"><?php echo $mensaje; ?></p><?php endif; ?>
            <form action="" method="post">
                <input type="text" name="usuario" placeholder="usuario" required>
                <input type="password" name="password" placeholder="password" required>
                <button type="submit">INGRESAR</button>
            </form>
            <a href="./registro.php">No tienes cuenta? Registrate!</a>
    </div>
</body>
</html>
