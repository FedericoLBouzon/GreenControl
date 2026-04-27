<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $nombreUsuario = $_POST['nombreUsuario'];
    $invernadero = $_POST['invernadero'];
    $contraseña = $_POST['contraseña'];

    // Hash de la contraseña
    $hashed_password = password_hash($contraseña, PASSWORD_DEFAULT);

    // Insertar el usuario en la base de datos
    $sql = "INSERT INTO usuarios (Nombre, Email, NombreUsuario, invernadero, Contraseña) VALUES (?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);

    try {
        $stmt->execute([$nombre, $email, $nombreUsuario, $invernadero, $hashed_password]);
        echo'<script type="text/javascript">
    alert("Registro realizado con éxito");
    </script>';
        header("Location: login.html");
    } catch (PDOException $e) {
        echo "Error en el registro: " . $e->getMessage();
    }
}
?>