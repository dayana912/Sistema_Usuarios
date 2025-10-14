<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">
    <title>Lista de Usuarios</title>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="table-container">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2>
                            <i class="bi bi-people"></i> Lista de Usuarios
                        </h2>
                        <a href="registro.php" class="btn btn-primary btn-add">
                            <i class="bi bi-person-plus"></i> Nuevo Usuario
                        </a>
                    </div>
                    
                    <?php if(isset($_GET['mensaje'])): ?>
                        <div class="alert alert-<?php echo $_GET['tipo'] ?? 'success'; ?> alert-dismissible fade show" role="alert">
                            <?php echo htmlspecialchars($_GET['mensaje']); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php
                    require_once '../config/database.php';
                    require_once '../models/Usuario.php';

                    try {
                        $database = new Database();
                        $db = $database->getConnection();

                        $usuario = new Usuario($db);

                        $stmt = $usuario->listar();
                        $num = $stmt->rowCount();

                        if ($num > 0) {
                            echo "<div class='table-responsive'>";
                            echo "<table class='table table-hover'>";
                            echo "<thead>";
                            echo "<tr>";
                            echo "<th>ID</th>";
                            echo "<th>Nombre</th>";
                            echo "<th>Apellido</th>";
                            echo "<th>Email</th>";
                            echo "<th>Teléfono</th>";
                            echo "<th>Fecha Nacimiento</th>";
                            echo "<th>Dirección</th>";
                            echo "<th>Acciones</th>";
                            echo "</tr>";
                            echo "</thead>";
                            echo "<tbody>";

                            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                extract($row);
                                
                                echo "<tr>";
                                echo "<td>{$id}</td>";
                                echo "<td>{$nombre}</td>";
                                echo "<td>{$apellido}</td>";
                                echo "<td>{$email}</td>";
                                echo "<td>{$telefono}</td>";
                                echo "<td>" . date('d/m/Y', strtotime($fecha_nacimiento)) . "</td>";
                                echo "<td>" . (strlen($direccion) > 30 ? substr($direccion, 0, 30) . '...' : $direccion) . "</td>";
                                echo "<td>";
                                echo "<div class='btn-group' role='group'>";
                                echo "<a href='editar.php?id={$id}' class='btn btn-edit btn-custom me-1'>";
                                echo "<i class='bi bi-pencil'></i> Editar";
                                echo "</a>";
                                echo "<a href='#' onclick='confirmarEliminacion({$id})' class='btn btn-delete btn-custom'>";
                                echo "<i class='bi bi-trash'></i> Eliminar";
                                echo "</a>";
                                echo "</div>";
                                echo "</td>";
                                echo "</tr>";
                            }

                            echo "</tbody>";
                            echo "</table>";
                            echo "</div>";
                        } else {
                            echo "<div class='no-data'>";
                            echo "<i class='bi bi-inbox' style='font-size: 3rem;'></i>";
                            echo "<h4 class='mt-3'>No hay usuarios registrados</h4>";
                            echo "<p>Comienza agregando tu primer usuario.</p>";
                            echo "<a href='registro.php' class='btn btn-primary btn-add'>";
                            echo "<i class='bi bi-person-plus'></i> Registrar Usuario";
                            echo "</a>";
                            echo "</div>";
                        }
                    } catch (Exception $e) {
                        echo "<div class='alert alert-danger' role='alert'>";
                        echo "<strong>Error:</strong> " . $e->getMessage();
                        echo "</div>";
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function confirmarEliminacion(id) {
            if (confirm('¿Está seguro de que desea eliminar este usuario? Esta acción no se puede deshacer.')) {
                window.location.href = 'procesar.php?accion=eliminar&id=' + id;
            }
        }

        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    </script>

    <style>
        body {
            background-color: #f8f9fa;
        }
        .table-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            padding: 30px;
            margin-top: 30px;
        }
        .btn-custom {
            border-radius: 20px;
            padding: 8px 16px;
            font-size: 0.9em;
        }
        .btn-edit {
            background: linear-gradient(45deg, #28a745, #20c997);
            border: none;
            color: white;
        }
        .btn-edit:hover {
            background: linear-gradient(45deg, #20c997, #17a2b8);
            color: white;
            transform: translateY(-1px);
        }
        .btn-delete {
            background: linear-gradient(45deg, #dc3545, #c82333);
            border: none;
            color: white;
        }
        .btn-delete:hover {
            background: linear-gradient(45deg, #c82333, #bd2130);
            color: white;
            transform: translateY(-1px);
        }
        .btn-add {
            background: linear-gradient(45deg, #007bff, #0056b3);
            border: none;
            border-radius: 25px;
            padding: 12px 30px;
            font-weight: 600;
        }
        .btn-add:hover {
            background: linear-gradient(45deg, #0056b3, #004085);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,123,255,0.3);
        }
        .table th {
            background-color: #f8f9fa;
            border-top: none;
            font-weight: 600;
            color: #495057;
        }
        .table td {
            vertical-align: middle;
        }
        .no-data {
            text-align: center;
            padding: 50px;
            color: #6c757d;
        }
    </style>

</body>
</html>
