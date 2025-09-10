<?php
session_start();
require_once("../../coneccion/coneccion.php");
$db = new database;
$con = $db->conectar();


if (isset($_POST['guardar'])){
    $doc_us = $_POST['documento'];
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo']; 
    $usuario = $_POST['usuario'];
    $f1 = $_POST['f1'];

    $sql = $con ->prepare("UPDATE user SET nombre, correo, usuario, f1 where doc_us = '$doc_us' VALUES (?,?,?,?)");
    $sql -> execute();
} 

echo $f1;

?>


