<?php
    $connection = mysqli_connect('localhost', 'usuario', 'contraseña', 'test');
   echo (!$connection) ? "Connection Failed" : "";
?>