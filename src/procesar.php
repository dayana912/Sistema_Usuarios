<?php
require_once '../config/database.php';
require_once '../models/Usuario.php';

$database = new Database();
$db = $database->getConnection();

$usuario = new Usuario($db);

if (!isset($_POST['accion']) && !isset($_GET['accion'])) {
    header("Location: registro.php?mensaje=Acción no válida&tipo=danger");
    exit();
}

$accion = $_POST['accion'] ?? $_GET['accion'];

switch ($accion) {
    case 'insertar':
        $campos_requeridos = ['nombre', 'apellido', 'email', 'telefono', 'fecha_nacimiento', 'direccion'];
        $campos_faltantes = [];
        
        foreach ($campos_requeridos as $campo) {
            if (empty($_POST[$campo])) {
                $campos_faltantes[] = $campo;
            }
        }
        
        if (!empty($campos_faltantes)) {
            header("Location: registro.php?mensaje=Por favor complete todos los campos: " . implode(', ', $campos_faltantes) . "&tipo=danger");
            exit();
        }
        
        $usuario->nombre = $_POST['nombre'];
        $usuario->apellido = $_POST['apellido'];
        $usuario->email = $_POST['email'];
        $usuario->telefono = $_POST['telefono'];
        $usuario->fecha_nacimiento = $_POST['fecha_nacimiento'];
        $usuario->direccion = $_POST['direccion'];
        
        if ($usuario->insertar()) {
            header("Location: listar.php?mensaje=Usuario registrado exitosamente&tipo=success");
        } else {
            header("Location: registro.php?mensaje=Error al registrar el usuario&tipo=danger");
        }
        break;
        
    case 'modificar':
        $campos_requeridos = ['id', 'nombre', 'apellido', 'email', 'telefono', 'fecha_nacimiento', 'direccion'];
        $campos_faltantes = [];
        
        foreach ($campos_requeridos as $campo) {
            if (empty($_POST[$campo])) {
                $campos_faltantes[] = $campo;
            }
        }
        
        if (!empty($campos_faltantes)) {
            header("Location: editar.php?id=" . $_POST['id'] . "&mensaje=Por favor complete todos los campos: " . implode(', ', $campos_faltantes) . "&tipo=danger");
            exit();
        }
        
        $usuario->id = $_POST['id'];
        $usuario->nombre = $_POST['nombre'];
        $usuario->apellido = $_POST['apellido'];
        $usuario->email = $_POST['email'];
        $usuario->telefono = $_POST['telefono'];
        $usuario->fecha_nacimiento = $_POST['fecha_nacimiento'];
        $usuario->direccion = $_POST['direccion'];
        
        if ($usuario->modificar()) {
            header("Location: listar.php?mensaje=Usuario actualizado exitosamente&tipo=success");
        } else {
            header("Location: editar.php?id=" . $_POST['id'] . "&mensaje=Error al actualizar el usuario&tipo=danger");
        }
        break;
        
    case 'eliminar':
        if (!isset($_GET['id']) || empty($_GET['id'])) {
            header("Location: listar.php?mensaje=ID de usuario no válido&tipo=danger");
            exit();
        }
        
        $usuario->id = $_GET['id'];
        
        if ($usuario->eliminar()) {
            header("Location: listar.php?mensaje=Usuario eliminado exitosamente&tipo=success");
        } else {
            header("Location: listar.php?mensaje=Error al eliminar el usuario&tipo=danger");
        }
        break;
        
    default:
        header("Location: registro.php?mensaje=Acción no válida&tipo=danger");
        break;
}
?>
