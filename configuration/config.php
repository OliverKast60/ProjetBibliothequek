
<!-- ce bout de code nous permet d'acceder a la base de donnee -->
<?php
$dsn = 'mysql:host=localhost;dbname=bibliotheque';
$login = 'root';
$password = '';
$db = new PDO($dsn,$login,$password);//
?>

