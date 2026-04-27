<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id_usuario']) ? intval($_POST['id_usuario']) : 0;
    
    if ($id > 0) {
        $sql = "DELETE FROM usuarios WHERE Id_usuario = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
    }
}

// Redirigir de vuelta al panel de control
header('Location: adminControl.php');
exit;
?>
