<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Control</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="login-page">
<div class="login-form-container" style="text-align: left; padding: 40px; margin: 20px;">
<?php
include 'db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Consulta para obtener los detalles del usuario junto con el nombre del invernadero asociado
    $sql = "SELECT usuarios.Nombre, usuarios.NombreUsuario, usuarios.Email, invernaderos.Nombre AS Invernadero
            FROM usuarios
            LEFT JOIN invernaderos ON usuarios.Invernadero = invernaderos.Id_invernadero
            WHERE usuarios.Id_usuario = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    $usuario = $stmt->fetch();

    if ($usuario) {
        echo "<h2 style='text-align:center; color:#333; font-size: 24px; margin-bottom: 20px;'>Detalles del Usuario</h2>";
        echo "<p style='font-size: 18px; margin-bottom:10px;'><strong>Nombre:</strong> " . htmlspecialchars($usuario['Nombre']) . "</p>";
        echo "<p style='font-size: 18px; margin-bottom:10px;'><strong>Usuario:</strong> " . htmlspecialchars($usuario['NombreUsuario']) . "</p>";
        echo "<p style='font-size: 18px; margin-bottom:10px;'><strong>Email:</strong> " . htmlspecialchars($usuario['Email']) . "</p>";
        
        // Verificamos si el usuario tiene un invernadero asociado
        if ($usuario['Invernadero']) {
            echo "<p style='font-size: 18px; margin-bottom:10px;'><strong>Invernadero:</strong> " . htmlspecialchars($usuario['Invernadero']) . "</p>";
        } else {
            echo "<p style='font-size: 18px; margin-bottom:10px;'><strong>Invernadero:</strong> No asignado</p>";
        }
    } else {
        echo "<p style='text-align:center; font-size:18px;'>Usuario no encontrado.</p>";
    }
} else {
    echo "<p style='text-align:center; font-size:18px;'>ID de usuario no especificado.</p>";
}
?>
<div style="text-align: center; margin-top: 20px;">
  <a href="adminControl.php" style="display:inline-block; background-color:#4CAF50; color:white; padding:10px 20px; border-radius:5px; text-decoration:none; font-size:16px;">Volver a la lista de usuarios</a>
</div>
</div>
</body>
</html>