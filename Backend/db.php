<?php
    $connection = mysqli_connect('localhost', 'root', 'contraseña', 'test');
   echo (!$connection) ? "Connection Failed" : "";
?>
