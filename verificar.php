<?php
$conexion = mysqli_connect('localhost', 'root', '', 'bd_sistema_usuarios');

$tipo   = $_GET['tipo']  ?? '';
$valor  = $_GET['valor'] ?? '';
$existe = false;

if (in_array($tipo, ['correo', 'nombre_usuario'])) {
    $valor_esc = mysqli_real_escape_string($conexion, $valor);
    $sql       = "SELECT id FROM usuarios WHERE $tipo = '$valor_esc'";

    if (isset($_GET['id_excluir']) && is_numeric($_GET['id_excluir'])) {
        $sql .= " AND id != " . (int)$_GET['id_excluir'];
    }

    $result = mysqli_query($conexion, $sql);
    $existe = mysqli_num_rows($result) > 0;
}

header('Content-Type: application/json');
echo json_encode(['existe' => $existe]);