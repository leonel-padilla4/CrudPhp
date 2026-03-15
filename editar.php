<?php
include('db.php');

$correo         = '';
$nombre_usuario = '';

if (isset($_GET['id'])) {
    $id     = (int)$_GET['id'];
    $query  = "SELECT * FROM usuarios WHERE id = $id";
    $result = mysqli_query($conexion, $query);

    if (mysqli_num_rows($result) == 1) {
        $row            = mysqli_fetch_assoc($result);
        $correo         = $row['correo'];
        $nombre_usuario = $row['nombre_usuario'];
    }
}

if (isset($_POST['actualizar'])) {
    $id             = (int)$_GET['id'];
    $correo         = trim($_POST['correo']);
    $nombre_usuario = trim($_POST['nombre_usuario']);
    $contrasena     = $_POST['contrasena'];
    $repit          = $_POST['repit_contrasena'];

    $correo_esc = mysqli_real_escape_string($conexion, $correo);
    $nombre_esc = mysqli_real_escape_string($conexion, $nombre_usuario);

    $check = mysqli_query($conexion,
        "SELECT id FROM usuarios WHERE (correo='$correo_esc' OR nombre_usuario='$nombre_esc') AND id != $id"
    );
    if (mysqli_num_rows($check) > 0) {
        $_SESSION['mensaje']      = 'El correo o nombre de usuario ya está en uso';
        $_SESSION['mensaje_tipo'] = 'danger';
        header("Location: editar.php?id=$id");
        exit();
    }

    if (!empty($contrasena)) {
        if (strlen($contrasena) <= 4) {
            $_SESSION['mensaje']      = 'La contraseña debe tener más de 4 caracteres';
            $_SESSION['mensaje_tipo'] = 'danger';
            header("Location: editar.php?id=$id");
            exit();
        }
        if ($contrasena !== $repit) {
            $_SESSION['mensaje']      = 'Las contraseñas no coinciden';
            $_SESSION['mensaje_tipo'] = 'danger';
            header("Location: editar.php?id=$id");
            exit();
        }
        $query = "UPDATE usuarios SET correo='$correo_esc', nombre_usuario='$nombre_esc', contrasena='$contrasena' WHERE id=$id";
    } else {
        $query = "UPDATE usuarios SET correo='$correo_esc', nombre_usuario='$nombre_esc' WHERE id=$id";
    }

    mysqli_query($conexion, $query);
    $_SESSION['mensaje']      = 'Usuario actualizado correctamente';
    $_SESSION['mensaje_tipo'] = 'warning';
    header('Location: index.php');
    exit();
}
?>

<?php include('includes/header.php'); ?>

<div class="container p-4">
    <div class="row">
        <div class="col-md-5 mx-auto">

            <?php if (isset($_SESSION['mensaje'])): ?>
                <div class="alert alert-<?= $_SESSION['mensaje_tipo'] ?> alert-dismissible fade show">
                    <?= $_SESSION['mensaje'] ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php unset($_SESSION['mensaje'], $_SESSION['mensaje_tipo']); ?>
            <?php endif; ?>

            <div class="card-editar">
                <h5><i class="fas fa-user-edit me-2"></i>Editar Usuario</h5>

                <form action="editar.php?id=<?= (int)$_GET['id'] ?>" method="POST">

                    <div class="mb-3">
                        <label class="form-label">Correo</label>
                        <input type="text" name="correo" id="correo"
                               class="form-control input-ok"
                               value="<?= htmlspecialchars($correo) ?>" autocomplete="off">
                        <span class="error-msg" id="error-correo"></span>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nombre de Usuario</label>
                        <input type="text" name="nombre_usuario" id="nombre_usuario"
                               class="form-control input-ok"
                               value="<?= htmlspecialchars($nombre_usuario) ?>" autocomplete="off">
                        <span class="error-msg" id="error-nombre"></span>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            Nueva Contraseña
                            <small class="text-muted fw-normal">(dejar vacío para no cambiar)</small>
                        </label>
                        <input type="password" name="contrasena" id="contrasena"
                               class="form-control" placeholder="Nueva contraseña">
                        <span class="error-msg" id="error-contrasena"></span>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Repetir Contraseña</label>
                        <input type="password" name="repit_contrasena" id="repit_contrasena"
                               class="form-control" placeholder="Repite la contraseña">
                        <span class="error-msg" id="error-repit"></span>
                    </div>

                    <div class="d-flex gap-2">
                        <button class="btn btn-success w-100" name="actualizar" id="btn-guardar">
                            <i class="fas fa-save me-1"></i>Actualizar
                        </button>
                        <a href="index.php" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left"></i>
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>


<script>const ID_USUARIO = <?= (int)$_GET['id'] ?>;</script>
<script src="js/validarEditar.js"></script>

<?php include('includes/footer.php'); ?>