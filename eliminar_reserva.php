<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_POST['id_reserva'])) {
    header("Location: reservas.php");
    exit;
}

include("conexion.php");

$id_reserva = intval($_POST['id_reserva']);

// Primero eliminamos las actividades asociadas (si existen)
$conn->query("DELETE FROM reservas_actividades WHERE id_reserva = $id_reserva");

// Luego eliminamos la reserva
if ($conn->query("DELETE FROM reservas WHERE id_reserva = $id_reserva")) {
    $_SESSION['mensaje'] = "Reserva eliminada correctamente.";
} else {
    $_SESSION['mensaje'] = "Error al eliminar la reserva: " . $conn->error;
}

header("Location: admin.php");
exit;
?>
