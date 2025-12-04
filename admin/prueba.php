<?php
// debug-test.php
echo "=== DEBUG TEST ===<br>";
echo "PHP está funcionando: Sí<br>";
echo "Método de request: " . $_SERVER['REQUEST_METHOD'] . "<br>";
echo "POST data: ";
print_r($_POST);
echo "<br>=== FIN DEBUG ===";
?>