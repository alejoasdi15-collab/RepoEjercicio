<?php
require_once "../modelo/modelo.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['action']) && $_GET['action'] === 'ingresar') {

    $documento = $_POST['documento'];
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $sexo = $_POST['sexo'];
    $correo = $_POST['correo'];
    $telefono = $_POST['telefono'];

    $resultado = insertarDB($documento, $nombre, $apellido, $sexo, $correo, $telefono);

    if ($resultado) {
        echo json_encode(['estado' => 'ok', 'mensaje' => 'Registro exitoso en la DB']);
        exit;
    } else {
        echo json_encode(['estado' => 'error', 'mensaje' => 'No se inserto en la DB']);
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['idEliminar'])) {
     
    $id = $_POST['idEliminar'];

    $resultado = eliminar_cliente($id);

    if ($resultado) {
        echo json_encode(['estado' => 'ok', 'mensaje' => 'Eliminacion exitosa']);
        exit;
    } else {
        echo json_encode(['estado' => 'error', 'mensaje' => 'No se elimino correctamente']);
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['ident'])) {

    $id = $_GET['ident'];

    $datos_persona = listar_id($id);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['action']) && $_GET['action'] === 'actualizar') {

    $id = $_POST['id'];
    $documento = $_POST['documento'];
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $sexo = $_POST['sexo'];
    $correo = $_POST['correo'];
    $telefono = $_POST['tel'];

    $resultado = actualizar($documento, $nombre, $apellido, $sexo, $correo, $telefono, $id);

    if ($resultado) {
        echo json_encode(['estado' => 'ok', 'mensaje' => 'Actualizacion exitosa']);
        exit;
    } else {
        echo json_encode(['estado' => 'error', 'mensaje' => 'No se actualizo correctamente']);
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'listar') {
    $datos = listar();
    echo json_encode($datos);
    exit;
}

require_once "../vista/ingreso_clientes.php";