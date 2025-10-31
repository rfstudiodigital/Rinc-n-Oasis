<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Validar campos obligatorios
    $campos = ['nombre', 'email', 'telefono', 'fechaEntrada', 'fechaSalida', 'habitacion'];
    foreach ($campos as $campo) {
        if (empty($_POST[$campo])) {
            die("<p style='color:red; font-weight:bold;'>❌ Por favor completa todos los campos obligatorios.</p>");
        }
    }

    // Limpiar y preparar datos
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $telefono = trim($_POST['telefono']);
    $fechaEntrada = $_POST['fechaEntrada'];
    $fechaSalida = $_POST['fechaSalida'];
    $idHabitacion = (int)$_POST['habitacion'];
    $actividadesSeleccionadas = isset($_POST['actividades']) ? $_POST['actividades'] : [];

    // Validar fechas
    $entrada = DateTime::createFromFormat('Y-m-d', $fechaEntrada);
    $salida = DateTime::createFromFormat('Y-m-d', $fechaSalida);
    if (!$entrada || !$salida) {
        die("<p style='color:red;'>⚠️ Formato de fecha inválido.</p>");
    }

    $noches = $entrada->diff($salida)->days;
    if ($noches <= 0) {
        die("<p style='color:red; font-weight:bold;'>⚠️ La fecha de salida debe ser posterior a la de entrada.</p>");
    }

    // Funciones para temporada y fin de semana
    function esTemporadaAlta($fecha) {
        $mes = (int)$fecha->format('n');
        return in_array($mes, [12,1,2,7]);
    }
    function esFinDeSemana($fecha) {
        $dia = (int)$fecha->format('N');
        return $dia >= 5;
    }

    // Obtener tipo de habitación
    $stmtHab = $conn->prepare("SELECT tipo FROM habitaciones WHERE id_habitacion = ?");
    $stmtHab->bind_param("i", $idHabitacion);
    $stmtHab->execute();
    $resHab = $stmtHab->get_result();
    if ($resHab->num_rows === 0) die("<p style='color:red;'>❌ Habitación no encontrada.</p>");
    $tipoHabitacion = $resHab->fetch_assoc()['tipo'];
    $stmtHab->close();

    // Precios
    $precios = [
        'doble' => [
            'baja' => ['semana' => 4900, 'finDeSemana' => 6000],
            'alta' => ['semana' => 8000, 'finDeSemana' => 8000]
        ],
        'familiar' => [
            'baja' => ['semana' => 9900, 'finDeSemana' => 11000],
            'alta' => ['semana' => 13000, 'finDeSemana' => 13000]
        ]
    ];

    // Calcular total de noches
    $total = 0;
    $fechaActual = clone $entrada;
    for ($i = 0; $i < $noches; $i++) {
        $temporada = esTemporadaAlta($fechaActual) ? 'alta' : 'baja';
        $diaTipo = esFinDeSemana($fechaActual) ? 'finDeSemana' : 'semana';
        $total += $precios[$tipoHabitacion][$temporada][$diaTipo];
        $fechaActual->modify('+1 day');
    }

    // Costo actividades
    $costoActividades = 0;
    if (!empty($actividadesSeleccionadas)) {
        $ids = array_map('intval', $actividadesSeleccionadas);
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $types = str_repeat('i', count($ids));
        $stmtAct = $conn->prepare("SELECT SUM(precio) AS total_acts FROM actividades WHERE id_actividad IN ($placeholders)");
        $stmtAct->bind_param($types, ...$ids);
        $stmtAct->execute();
        $resAct = $stmtAct->get_result()->fetch_assoc();
        $costoActividades = (float)$resAct['total_acts'];
        $total += $costoActividades;
        $stmtAct->close();
    }

    // Buscar o crear cliente
    $stmtCli = $conn->prepare("SELECT id_cliente FROM clientes WHERE email = ?");
    $stmtCli->bind_param("s", $email);
    $stmtCli->execute();
    $resCli = $stmtCli->get_result();
    if ($resCli->num_rows > 0) {
        $idCliente = $resCli->fetch_assoc()['id_cliente'];
    } else {
        $stmtInsert = $conn->prepare("INSERT INTO clientes (nombre_completo,email,telefono) VALUES (?,?,?)");
        $stmtInsert->bind_param("sss",$nombre,$email,$telefono);
        $stmtInsert->execute();
        $idCliente = $stmtInsert->insert_id;
        $stmtInsert->close();
    }
    $stmtCli->close();

    // Insertar reserva
    $stmtRes = $conn->prepare("INSERT INTO reservas (id_cliente,id_habitacion,fecha_entrada,fecha_salida,total) VALUES (?,?,?,?,?)");
    $stmtRes->bind_param("iissd", $idCliente, $idHabitacion, $fechaEntrada, $fechaSalida, $total);
    $stmtRes->execute();
    $idReserva = $stmtRes->insert_id;
    $stmtRes->close();

    // Guardar actividades
    if (!empty($actividadesSeleccionadas)) {
        $stmtRA = $conn->prepare("INSERT INTO reservas_actividades (id_reserva,id_actividad) VALUES (?,?)");
        foreach ($actividadesSeleccionadas as $idAct) {
            $idAct = (int)$idAct;
            $stmtRA->bind_param("ii", $idReserva, $idAct);
            $stmtRA->execute();
        }
        $stmtRA->close();
    }

    // ✅ Mensaje de confirmación con signo $
    echo "<!DOCTYPE html>
    <html lang='es'>
    <head>
        <meta charset='UTF-8'>
        <title>Reserva Exitosa</title>
        <style>
            body { font-family: Arial,sans-serif; background:#e9f5e1; display:flex; justify-content:center; align-items:center; height:100vh; margin:0; }
            .mensaje { text-align:center; background:#fff; padding:30px; border-radius:10px; box-shadow:0 2px 10px rgba(0,0,0,0.2); max-width:400px; }
            a { display:inline-block; margin-top:20px; text-decoration:none; color:#557a46; font-weight:bold; padding:10px 20px; border:1px solid #557a46; border-radius:5px; }
            a:hover { background:#557a46; color:white; }
        </style>
    </head>
    <body>
        <div class='mensaje'>
            <h1>✅ ¡Reserva Exitosa!</h1>
            <p>Gracias, ".htmlspecialchars($nombre).". Tu reserva ha sido registrada correctamente.</p>
            <p><strong>Total: $".number_format($total,2,',','.')."</strong> por $noches noche(s).</p>";

    if (!empty($actividadesSeleccionadas)) {
        $stmtActNames = $conn->prepare("SELECT nombre FROM actividades WHERE id_actividad IN (".implode(',', array_fill(0,count($actividadesSeleccionadas),'?')).")");
        $stmtActNames->bind_param(str_repeat('i', count($actividadesSeleccionadas)), ...array_map('intval',$actividadesSeleccionadas));
        $stmtActNames->execute();
        $resNames = $stmtActNames->get_result();
        echo "<p>Incluye las siguientes actividades:</p><ul style='text-align:left;'>";
        while ($fila = $resNames->fetch_assoc()) {
            echo "<li>• ".htmlspecialchars($fila['nombre'])."</li>";
        }
        echo "</ul>";
        $stmtActNames->close();
    }

    echo "<a href='hotel_campo.html'>Volver al inicio</a>
        </div>
    </body>
    </html>";

    $conn->close();

} else {
    header("Location: hotel_campo.html");
    exit;
}
?>
