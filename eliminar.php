<?php
include('db.php');

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id    = (int)$_GET['id'];
    $query = "DELETE FROM usuarios WHERE id = $id";

    if (mysqli_query($conexion, $query)) {
        $_SESSION['mensaje']      = 'Usuario eliminado correctamente';
        $_SESSION['mensaje_tipo'] = 'danger';
    } else {
        $_SESSION['mensaje']      = 'Error al eliminar: ' . mysqli_error($conexion);
        $_SESSION['mensaje_tipo'] = 'danger';
    }
}

header('Location: index.php');
exit();