<?php 

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../../controller/css/estilos.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>
<body>
    
        <main class="container">
        <form class="login-box" action="update.php" method="POST">
            <h2>FORMULARIO</h2>

            <label for="documento">Documento</label>
            <input type="int" id="documento" name="documento" placeholder="ingrese su documento" required>
            
            <label for="nombre">usuario</label>
            <input type="text" id="nombre" name="nombre" placeholder="Ingrese su nombre" required>

            <label for="correo">correo</label>
            <input type="email" id="correo" name="correo" placeholder="Ingrese su correo" required>

            <label for="usuario">usuario</label>
            <input type="text" id="usuario" name="usuario" placeholder="Ingrese su usuario" required>

            
            <label for="f1">ARCHIVO</label>
            <input type="file" id="f1" name="f1" required>
            

            <input type="submit" name="guardar" id="guardar" value="guardar" classs="btn-login">

        </form>
    </main>

</body>
</html>