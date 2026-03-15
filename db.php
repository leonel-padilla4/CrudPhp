<?php

session_start();

$conexion = mysqli_connect('localhost', 'root', '', 'bd_sistema_usuarios');

if (!$conexion) {
    die('Error de conexión: ' . mysqli_connect_error());
}