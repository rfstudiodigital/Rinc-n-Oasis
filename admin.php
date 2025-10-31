<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include("conexion.php");

// Aumentar límite de GROUP_CONCAT
$conn->query("SET SESSION group_concat_max_len = 10000;");

// Consulta: reservas + clientes + habitaciones + actividades asociadas
$sql = "
SELECT 
    r.id_reserva,
    c.nombre_completo,
    c.email,
    c.telefono,
    h.tipo AS habitacion,
    r.fecha_entrada,
    r.fecha_salida,
    r.total,
    IFNULL(GROUP_CONCAT(a.nombre ORDER BY a.nombre SEPARATOR ', '), 'Sin actividades') AS actividades
FROM reservas r
INNER JOIN clientes c ON r.id_cliente = c.id_cliente
INNER JOIN habitaciones h ON r.id_habitacion = h.id_habitacion
LEFT JOIN reservas_actividades ra ON r.id_reserva = ra.id_reserva
LEFT JOIN actividades a ON ra.id_actividad = a.id_actividad
GROUP BY r.id_reserva
ORDER BY r.fecha_reserva DESC;
";

$result = $conn->query($sql);
if(!$result){
    die("Error en la consulta: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reservas - Hotel El Amanecer</title>
<style>
body { font-family:'Segoe UI',sans-serif; background:#f9f9f9; color:#333; margin:0; }
header { background:#557a46; color:white; text-align:center; padding:20px; }
header h1 { margin:0; }
table { width:95%; margin:30px auto; border-collapse:collapse; background:#fff; box-shadow:0 2px 6px rgba(0,0,0,0.1); }
th, td { border:1px solid #ddd; padding:10px; text-align:center; }
th { background:#e8f5e9; color:#3c5a33; }
tr:nth-child(even){background:#f2f2f2;}
footer { background:#3c5a33; color:white; text-align:center; padding:10px; }
a.back-home{ display:inline-block; margin:20px; color:#557a46; text-decoration:none; font-weight:bold; }
a.back-home:hover{ text-decoration:underline; }
.logout{ color:white; text-decoration:none; font-weight:bold; }
.logout:hover{ text-decoration:underline; }
@media (max-width:768px){ table{ font-size:12px;} th,td{ padding:8px; } }
</style>
</head>
<body>

<header>
    <h1>Reservas con Actividades</h1>
    <p>Bienvenido, <?= htmlspecialchars($_SESSION['admin']); ?> |
        <a href="logout.php" class="logout">Cerrar sesión</a></p>
</header>

<a class="back-home" href="hotel_campo.html">← Volver al panel principal</a>

<table>
    <tr>
        <th>ID Reserva</th>
        <th>Cliente</th>
        <th>Email</th>
        <th>Teléfono</th>
        <th>Habitación</th>
        <th>Fechas</th>
        <th>Total ($)</th>
        <th>Acciones</th> <!-- Nueva columna -->
    </tr>

<?php if ($result->num_rows > 0): ?>
    <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id_reserva'] ?></td>
            <td><?= htmlspecialchars($row['nombre_completo']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars($row['telefono']) ?></td>
            <td><?= htmlspecialchars($row['habitacion']) ?></td>
            <td><?= $row['fecha_entrada'] ?> → <?= $row['fecha_salida'] ?></td>
            <td>$<?= number_format($row['total'],2) ?></td>
            <td>
                <form action="eliminar_reserva.php" method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar esta reserva?');">
                    <input type="hidden" name="id_reserva" value="<?= $row['id_reserva'] ?>">
                    <button type="submit" style="background:#d9534f;color:white;border:none;padding:6px 12px;border-radius:4px;cursor:pointer;">Eliminar</button>
                </form>
            </td>
        </tr>
    <?php endwhile; ?>
<?php else: ?>
    <tr><td colspan="8">No hay reservas registradas.</td></tr>
<?php endif; ?>
</table>



<footer>
<p>Panel de administración - Estancia Turística "Rincón Oasis"</p>
</footer>
</body>
</html>
