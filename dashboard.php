<?php
session_start(); // Inicia la sesión

include 'db.php'; // Asegúrate de que esto esté configurado correctamente

$NombreUsuario = isset($_SESSION['usuario']) ? htmlspecialchars($_SESSION['usuario']) : 'Usuario no logueado';

$id = isset($_GET['id']) ? intval($_GET['id']) : null;

$invernaderoNombre = ''; // Variable para almacenar el nombre del invernadero
$videoURL = ''; // Variable para almacenar la URL del video

if ($id) {
    // Consulta para obtener el nombre del invernadero correspondiente al ID
    $sql = "SELECT Nombre FROM invernaderos WHERE Id_invernadero = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id]);
    $invernadero = $stmt->fetch();

    if ($invernadero) {
        $invernaderoNombre = htmlspecialchars($invernadero['Nombre']);
        $videoURL = 'https://images.unsplash.com/photo-1592424001807-6c84c30bf5e2?auto=format&fit=crop&w=560&q=80'; // Imagen de muestra para las cámaras
    } else {
        echo "Invernadero no encontrado.";
    }
} else {
    // ID no proporcionado
}

// Obtener información de todos los invernaderos para mostrar en el dashboard
$sqlAll = "SELECT Id_invernadero, Nombre FROM invernaderos"; // Solo obtenemos el nombre y el ID
$stmtAll = $pdo->prepare($sqlAll);
$stmtAll->execute();
$invernaderos = $stmtAll->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cámaras Invernadero</title>
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
</head>
<body class="dashboard-page">
    <div class="navbar">
        <div class="navbar-left">
            <span id="greenhouse-number">Invernadero <?php echo $invernaderoNombre; ?></span>
        </div>
        <div class="navbar-center">
            <h1>GreenControl</h1>
        </div>
        <div class="navbar-right">
            <a href="adminControl.php"><span id="greenhouse-user"><?php echo $NombreUsuario; ?></span></a>
            <a href="logout.php" class="logout-icon"><i class="fa fa-sign-out-alt"></i></a>
        </div>
    </div>

    <div class="dashboard">
        <div class="dashboard-camera-container">
            <?php
            // Mostrar el video del invernadero seleccionado 4 veces
            if ($videoURL) {
                for ($i = 0; $i < 4; $i++) {
                    // Verificamos si es una imagen en base a la url para usar la etiqueta <img>
                    if (preg_match('/\.(jpg|jpeg|png|gif)$/i', $videoURL) || strpos($videoURL, 'unsplash.com') !== false) {
                        echo "<img src='$videoURL' style='width: 100%; height: auto; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.2);' alt='Cámara " . ($i+1) . "'>";
                    } else {
                        echo "<video src='$videoURL' controls autoplay loop muted style='width: 100%; height: auto; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.2);'></video>";
                    }
                }
            } else {
                echo "<p>No hay video disponible para este invernadero.</p>";
            }
            ?>
        </div>
        <!-- Panel de información y modificación -->
        <div class="sidebar-panels">
            <div class="greenhouse-info-panel">
                <h2>Datos del Invernadero</h2>
                <ul>
                    <li>Temperatura: <span id="temp-value">25°C</span></li>
                    <li>Humedad: <span id="humidity-value">60%</span></li>
                    <li>Luminosidad: <span id="light-value">500 lux</span></li>
                </ul>
            </div>

            <div class="greenhouse-modify-panel" id="modify-panel" >
                <h2>Modificar Invernadero</h2>
                <label for="temperature">Temperatura:</label>
                <input type="text" id="temperature" name="temperature" placeholder="Temperatura">

                <label for="humidity">Humedad:</label>
                <input type="text" id="humidity" name="humidity" placeholder="Humedad">

                <label for="luminosity">Luminosidad:</label>
                <input type="text" id="luminosity" name="luminosity" placeholder="Luminosidad">

                <button type="button">Guardar Cambios</button>
            </div>
        </div>
    </div>
</body>
</html>
