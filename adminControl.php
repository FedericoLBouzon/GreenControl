
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Control</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="admin-page">

    <div class="navbar">
        <div class="navbar-left">
          <a href="dashboard.php">Volver</a>
        </div>
        <div class="navbar-center">
          <h1>Admin Panel - GreenControl</h1>
        </div>
        <div class="navbar-right">
          <a href="adminControl.php">Usuario</a>
        </div>
    </div>
    
    <!-- Contenedor de columnas centradas -->
    <div class="admin-container">
<div class="admin-column greenhouse-list">
  <h2>Lista de Invernaderos</h2>
  <ul>
    <?php
    include 'db.php';

    // Obtener la lista de invernaderos
    $sql = "SELECT * FROM invernaderos";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $invernaderos = $stmt->fetchAll();

    foreach ($invernaderos as $invernadero) {
        // Agregar enlace para redirigir a dashboard.php con el ID del invernadero
        echo "<li><a href='dashboard.php?id=" . urlencode($invernadero['Id_invernadero']) . "'>" . htmlspecialchars($invernadero['Nombre']) . "</a></li>";
    }
    ?>
  </ul>
</div>

    
        <!-- Columna 2: Lista de Usuarios -->
        <div class="admin-column user-list">
          <h2>Lista de Usuarios</h2>
          <ul>
  <?php
  $sql = "SELECT * FROM usuarios";
  $stmt = $pdo->prepare($sql);
  $stmt->execute();
  $usuarios = $stmt->fetchAll();

  foreach ($usuarios as $usuario) {
      echo "<li style='display: flex; justify-content: space-between; align-items: center; margin-bottom: 5px;'>";
      echo "  <a href='user-detail.php?id=" . urlencode($usuario['Id_usuario']) . "'>" . htmlspecialchars($usuario['NombreUsuario']) . "</a>";
      echo "  <form method='POST' action='delete_user.php' style='margin: 0;' onsubmit='return confirm(\"¿Estás seguro de que deseas eliminar este usuario?\");'>";
      echo "    <input type='hidden' name='id_usuario' value='" . htmlspecialchars($usuario['Id_usuario']) . "'>";
      echo "    <button type='submit' style='background-color: #ff4c4c; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer; transition: background 0.3s;' onmouseover='this.style.backgroundColor=\"#d32f2f\"' onmouseout='this.style.backgroundColor=\"#ff4c4c\"'>Eliminar</button>";
      echo "  </form>";
      echo "</li>";
  }
  ?>
</ul>

        </div>
    </div>

    <script src="/adminCsontrol.js"></script>
</body>
</html>
