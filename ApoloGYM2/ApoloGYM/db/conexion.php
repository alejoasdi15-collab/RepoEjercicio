<?php

function Conn()
{
    $host = "localhost";
    $user = "root";
    $password = "";
    $db = "apologym";

    $conn = new mysqli($host, $user, $password, $db);
    /* if ($conn->connect_error) {
        echo "No hay conexioon a la base de datos";
    } else {
        echo "Hay conexioon a la base de datos";
    } */

    return $conn;
}

conn();
