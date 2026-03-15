<?php include('db.php'); ?>
<?php include('includes/header.php'); ?>

<main class="container-fluid main-wrapper">

    <?php if (isset($_SESSION['mensaje'])): ?>
        <div class="alert alert-<?= $_SESSION['mensaje_tipo'] ?> alert-dismissible fade show mb-3">
            <?= $_SESSION['mensaje'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['mensaje'], $_SESSION['mensaje_tipo']); ?>
    <?php endif; ?>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="card-form">
                <h5><i class="fas fa-user-plus me-2"></i>Registrar Usuario</h5>
                <form action="guardar.php" method="POST">

                    <div class="mb-3">
                        <label class="form-label">Correo</label>
                        <input type="text" name="correo" id="correo"
                               class="form-control" placeholder="ejemplo@correo.com" autocomplete="off">
                        <span class="error-msg" id="error-correo"></span>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nombre de Usuario</label>
                        <input type="text" name="nombre_usuario" id="nombre_usuario"
                               class="form-control" placeholder="Nombre de usuario" autocomplete="off">
                        <span class="error-msg" id="error-nombre"></span>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Contraseña</label>
                        <input type="password" name="contrasena" id="contrasena"
                               class="form-control" placeholder="Mínimo 5 caracteres">
                        <span class="error-msg" id="error-contrasena"></span>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Repetir Contraseña</label>
                        <input type="password" name="repit_contrasena" id="repit_contrasena"
                               class="form-control" placeholder="Repite la contraseña">
                        <span class="error-msg" id="error-repit"></span>
                    </div>

                    <button type="submit" id="btn-guardar" class="btn btn-success" disabled>
                        <i class="fas fa-save me-2"></i>Guardar
                    </button>

                </form>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card-tabla">
                <h5><i class="fas fa-table me-2"></i>Lista de Usuarios</h5>
                <div class="table-responsive">
                    <table class="table table-dark table-striped-columns">
                        <thead>
                            <tr>
                                <th>Correo</th>
                                <th>Nombre Usuario</th>
                                <th>Contraseña</th>
                                <th>Fecha Creación</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query  = "SELECT * FROM usuarios ORDER BY fecha_creacion DESC";
                            $result = mysqli_query($conexion, $query);

                            if (mysqli_num_rows($result) === 0): ?>
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">
                                        <i class="fas fa-inbox fa-2x d-block mb-2"></i>
                                        No hay usuarios registrados
                                    </td>
                                </tr>
                            <?php else:
                                while ($row = mysqli_fetch_assoc($result)): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($row['correo']) ?></td>
                                        <td><?= htmlspecialchars($row['nombre_usuario']) ?></td>
                                        <td><i class="fas fa-lock me-1"></i>••••••••</td>
                                        <td><?= $row['fecha_creacion'] ?></td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                <a href="editar.php?id=<?= $row['id'] ?>" class="btn btn-secondary btn-accion">
                                                    <i class="fas fa-marker"></i>
                                                </a>
                                                <a href="eliminar.php?id=<?= $row['id'] ?>"
                                                   class="btn btn-danger btn-accion"
                                                   onclick="return confirm('¿Eliminar este usuario?')">
                                                    <i class="far fa-trash-alt"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile;
                            endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</main>

<script src="js/validar.js"></script>
<?php include('includes/footer.php'); ?>