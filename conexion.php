<?php 
define('localhost', 'localhost');
define('db_name', 'gestion_usuarios');
define('db_user', 'root');
define('db_pass', '');

$dsn = "mysql:host=". localhost .";dbname=". db_name .";charset=utf8mb4";

try {
    $gbd = new PDO($dsn, db_user, db_pass);

} catch (\Throwable $e) {
    echo "Falló la conexión:".$e->getMessage();
}

?>