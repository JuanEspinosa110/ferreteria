<?php

$host = 'localhost';
$dbname = 'ferreteria';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql-host=$host;dbname=$dbname;charset-utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER['REQUES_METHOD'] === 'POST') {
        $cedula = trim($_POST['cedula']);
        $nombre = trim($_POST['nombre']);
        $direccion = trim($_POST['direccion']); 
        $celular = trim($_POST['celular']);

        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
            $fileTmpPath = $_FILES['imagen']['tmp_name'];
            $fileName = $_FILES['imagen']['name'];
            $fileSize = $_FILES['imagen']['size'];
            $fileType = $_FILES['imagen']['type'];
         
            
        }
}


?>