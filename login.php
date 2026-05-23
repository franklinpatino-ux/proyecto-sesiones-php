<?php
session_start();

$usuario = $_POST['usuario'];
$password = $_POST['password'];

// Usuario y contraseña de prueba
$userCorrecto = "admin";
$passCorrecta = "12345";

if($usuario == $userCorrecto && $password == $passCorrecta){

    $_SESSION['usuario'] = $usuario;

    header("Location: dashboard.php");
} else {
    echo "Usuario o contraseña incorrectos";
}
?>