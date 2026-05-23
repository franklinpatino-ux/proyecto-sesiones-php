<?php
session_start();

if(!isset($_SESSION['usuario'])){
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Panel Principal</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<div class="contenedor">
    <h2>Bienvenido</h2>

    <p>Usuario conectado: <strong>
        <?php echo $_SESSION['usuario']; ?>
    </strong></p>

    <a href="logout.php">
        <button>Cerrar Sesión</button>
    </a>
</div>

</body>
</html>