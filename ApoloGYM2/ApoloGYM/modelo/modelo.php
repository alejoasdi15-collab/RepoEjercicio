<?php
require_once "../db/conexion.php";

function insertarDB($documento, $nombre, $apellido, $sexo, $correo, $telefono)
{

    $conn = Conn();


    $stmt = $conn->prepare("INSERT INTO `usuarios` (`documento`, `nombres`, `apellidos`, `sexo`, `correo`, `tel`) VALUES (?, ?, ?, ?, ?, ?)");

    $stmt->bind_param("issssi", $documento, $nombre, $apellido, $sexo, $correo, $telefono);

    $resultado = $stmt->execute();


    return $resultado;
}

function listar()
{

    $conn = conn();

    $stmt = mysqli_query($conn, "SELECT * FROM  usuarios");

    $arreglo = [];
    //  el mysqli_fetch_assoc sirve para combertir los datos en un array asociativo (clave:valor)
    while ($fila = mysqli_fetch_assoc($stmt)) {
        $arreglo[] = $fila;
    }

    return $arreglo;
}

function eliminar_cliente($id)
{

    $conn = conn();

    $stmt = $conn->prepare("DELETE FROM `usuarios` WHERE id = ?");

    $stmt->bind_param("i", $id);

    $resultado = $stmt->execute();

    return $resultado;
}

function actualizar($documento, $nombre, $apellido, $sexo, $correo, $telefono, $id)
{
    $conn = conn();
    $stmt = $conn->prepare("UPDATE usuarios SET documento=?, nombres=?, apellidos=?, sexo=?, correo=?, tel=? WHERE id=?");

    $stmt->bind_param("ssssssi", $documento, $nombre, $apellido, $sexo, $correo, $telefono, $id);

    return $stmt->execute();

    $resultado = $stmt->execute();

    return $resultado;
}

function listar_id($id)
{
    $conn = conn();

    $stmt = $conn->prepare("SELECT * FROM usuarios WHERE id = ?");

    $stmt->bind_param('i', $id);

    $stmt->execute();

    //obtengo el resultado $stmt->get_result();

    $resultado = $stmt->get_result();

    //convierto el resultado en una variable de tipo  array asociativo
    $datos_persona = $resultado->fetch_assoc();

    return $datos_persona;
}
