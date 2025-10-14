<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/styles.css">
    <title>Editar Usuario</title>
</head>

<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="form-container">
                    <h2 class="text-center mb-4">
                        <i class="bi bi-pencil-square"></i> Editar Usuario
                    </h2>

                    <?php if (isset($_GET['mensaje'])): ?>
                        <div class="alert alert-<?php echo $_GET['tipo'] ?? 'success'; ?> alert-dismissible fade show"
                            role="alert">
                            <?php echo htmlspecialchars($_GET['mensaje']); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php
                    require_once '../config/database.php';
                    require_once '../models/Usuario.php';

                    if (!isset($_GET['id']) || empty($_GET['id'])) {
                        header("Location: listar.php?mensaje=ID de usuario no válido&tipo=danger");
                        exit();
                    }

                    try {
                        $database = new Database();
                        $db = $database->getConnection();
                        $usuario = new Usuario($db);
                        $usuario->id = $_GET['id'];

                        if (!$usuario->obtenerPorId()) {
                            header("Location: listar.php?mensaje=Usuario no encontrado&tipo=danger");
                            exit();
                        }
                    } catch (Exception $e) {
                        header("Location: listar.php?mensaje=Error al cargar el usuario: " . $e->getMessage() . "&tipo=danger");
                        exit();
                    }
                    ?>

                    <form action="procesar.php" method="POST">
                        <input type="hidden" name="accion" value="modificar">
                        <input type="hidden" name="id" value="<?php echo htmlspecialchars($usuario->id); ?>">

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nombre" class="form-label">Nombre *</label>
                                <input type="text" class="form-control" id="nombre" name="nombre"
                                    value="<?php echo htmlspecialchars($usuario->nombre); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="apellido" class="form-label">Apellido *</label>
                                <input type="text" class="form-control" id="apellido" name="apellido"
                                    value="<?php echo htmlspecialchars($usuario->apellido); ?>" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email *</label>
                            <input type="email" class="form-control" id="email" name="email"
                                value="<?php echo htmlspecialchars($usuario->email); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="telefono" class="form-label">Teléfono *</label>
                            <input type="tel" class="form-control" id="telefono" name="telefono"
                                value="<?php echo htmlspecialchars($usuario->telefono); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="fecha_nacimiento" class="form-label">Fecha de Nacimiento *</label>
                            <input type="date" class="form-control" id="fecha_nacimiento" name="fecha_nacimiento"
                                value="<?php echo htmlspecialchars($usuario->fecha_nacimiento); ?>" required>
                        </div>

                        <div class="mb-4">
                            <label for="direccion" class="form-label">Dirección *</label>
                            <textarea class="form-control" id="direccion" name="direccion" rows="3"
                                required><?php echo htmlspecialchars($usuario->direccion); ?></textarea>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-between">
                            <button type="submit" class="btn btn-success btn-custom">
                                <i class="bi bi-check-circle"></i> Actualizar Usuario
                            </button>
                            <a href="listar.php" class="btn btn-secondary btn-secondary-custom">
                                <i class="bi bi-arrow-left"></i> Volver a la Lista
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.querySelector('form').addEventListener('submit', function (e) {
            const nombre = document.getElementById('nombre').value.trim();
            const apellido = document.getElementById('apellido').value.trim();
            const email = document.getElementById('email').value.trim();
            const telefono = document.getElementById('telefono').value.trim();
            const fechaNacimiento = document.getElementById('fecha_nacimiento').value;
            const direccion = document.getElementById('direccion').value.trim();

            if (!nombre || !apellido || !email || !telefono || !fechaNacimiento || !direccion) {
                e.preventDefault();
                alert('Por favor, complete todos los campos obligatorios.');
                return false;
            }

            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                e.preventDefault();
                alert('Por favor, ingrese un email válido.');
                return false;
            }

            const telefonoRegex = /^[0-9]+$/;
            if (!telefonoRegex.test(telefono)) {
                e.preventDefault();
                alert('El teléfono debe contener solo números.');
                return false;
            }
        });

        setTimeout(function () {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function (alert) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    </script>
</body>

</html>