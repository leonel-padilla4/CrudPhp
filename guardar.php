<?php
include('db.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $correo         = trim($_POST['correo']);
    $nombre_usuario = trim($_POST['nombre_usuario']);
    $contrasena     = $_POST['contrasena'];
    $repit          = $_POST['repit_contrasena'];

    if (empty($correo) || empty($nombre_usuario) || empty($contrasena)) {
        $_SESSION['mensaje']      = 'Todos los campos son obligatorios';
        $_SESSION['mensaje_tipo'] = 'danger';
        header('Location: index.php');
        exit();
    }

    if ($contrasena !== $repit) {
        $_SESSION['mensaje']      = 'Las contraseñas no coinciden';
        $_SESSION['mensaje_tipo'] = 'danger';
        header('Location: index.php');
        exit();
    }

    if (strlen($contrasena) <= 4) {
        $_SESSION['mensaje']      = 'La contraseña debe tener más de 4 caracteres';
        $_SESSION['mensaje_tipo'] = 'danger';
        header('Location: index.php');
        exit();
    }

    $correo_esc = mysqli_real_escape_string($conexion, $correo);
    $nombre_esc = mysqli_real_escape_string($conexion, $nombre_usuario);

    $check = mysqli_query($conexion, "SELECT id FROM usuarios WHERE correo='$correo_esc' OR nombre_usuario='$nombre_esc'");
    if (mysqli_num_rows($check) > 0) {
        $_SESSION['mensaje']      = 'El correo o nombre de usuario ya existe';
        $_SESSION['mensaje_tipo'] = 'danger';
        header('Location: index.php');
        exit();
    }

    $query = "INSERT INTO usuarios (correo, nombre_usuario, contrasena) VALUES ('$correo_esc', '$nombre_esc', '$contrasena')";

    if (mysqli_query($conexion, $query)) {
        $_SESSION['mensaje']      = 'Usuario registrado correctamente';
        $_SESSION['mensaje_tipo'] = 'success';
    } else {
        $_SESSION['mensaje']      = 'Error al guardar: ' . mysqli_error($conexion);
        $_SESSION['mensaje_tipo'] = 'danger';
    }

    header('Location: index.php');
    exit();
}