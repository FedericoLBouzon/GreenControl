<?php
$host = 'localhost';
$db   = 'greencontrol'; // Asegúrate de que el nombre de la base de datos sea correcto
$user = 'root';         // Cambia esto si tu usuario es diferente
$pass = '';             // Coloca la contraseña aquí si tienes una; de lo contrario, déjalo vacío
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    throw new \PDOException($e->getMessage(), (int)$e->getCode());
}
?>
