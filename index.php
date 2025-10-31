<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Estancia Turística Rincón Oasis</title>
<style>
    /* --- ESTILOS GENERALES --- */
    body {
        font-family: 'Poppins', sans-serif;
        margin: 0;
        background-color: #f9f9f6;
        color: #333;
        line-height: 1.6;
        scroll-behavior: smooth;
    }

    h1, h2, h3 {
        font-family: 'Playfair Display', serif;
    }

    /* --- ENCABEZADO --- */
    header {
        background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)),
                    url('hotel.jpeg') center/cover no-repeat;
        height: 420px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        text-align: center;
        position: relative;
    }

    header h1 {
        background: rgba(0, 0, 0, 0.55);
        padding: 20px 35px;
        border-radius: 12px;
        font-size: 2.5rem;
        letter-spacing: 1px;
    }

    .admin-btn {
        position: absolute;
        top: 15px;
        right: 20px;
        background-color: #5c8a48;
        color: white;
        padding: 10px 18px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: bold;
        transition: all 0.3s ease;
        font-size: 0.9rem;
    }

    .admin-btn:hover {
        background-color: #446d38;
        transform: scale(1.05);
    }

    /* --- NAVEGACIÓN --- */
    nav {
        background-color: #5c8a48;
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 20px;
        padding: 14px 0;
        box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        position: sticky;
        top: 0;
        z-index: 999;
    }

    nav a {
        color: white;
        text-decoration: none;
        font-weight: 600;
        letter-spacing: 0.5px;
        transition: 0.3s;
        font-size: 1rem;
    }

    nav a:hover {
        text-decoration: underline;
        color: #dfffd6;
    }

    /* --- SECCIONES --- */
    section {
        padding: 60px 10%;
    }

    h2 {
        color: #3c5a33;
        text-align: center;
        margin-bottom: 40px;
        font-size: 2rem;
        position: relative;
    }

    h2::after {
        content: "";
        width: 80px;
        height: 3px;
        background: #5c8a48;
        display: block;
        margin: 10px auto 0;
        border-radius: 2px;
    }

    /* --- SECCIÓN INICIO --- */
    #inicio p {
        text-align: center;
        max-width: 700px;
        margin: 0 auto;
        font-size: 1.1rem;
        color: #444;
    }

    /* --- ACTIVIDADES MEJORADAS --- */
    .actividades {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 35px;
        justify-items: center;
    }

    .actividad {
        background-color: #fff;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        transition: all 0.4s ease;
        display: flex;
        flex-direction: column;
        text-align: center;
        position: relative;
    }

    .actividad:hover {
        transform: translateY(-8px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.18);
    }

    .actividad img {
        width: 100%;
        height: 220px;
        object-fit: cover;
        transition: transform 0.4s ease;
    }

    .actividad:hover img {
        transform: scale(1.08);
    }

    .actividad-content {
        padding: 20px 18px;
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .actividad h3 {
        color: #3c5a33;
        margin-top: 10px;
        margin-bottom: 10px;
        font-size: 1.3rem;
    }

    .actividad p {
        font-size: 0.95rem;
        color: #555;
        text-align: justify;
    }

    .actividad button {
        margin-top: 18px;
        background-color: #5c8a48;
        color: white;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: bold;
        padding: 12px;
        font-size: 1rem;
        transition: all 0.3s ease;
    }

    .actividad button:hover {
        background-color: #446d38;
        transform: scale(1.05);
    }

    /* --- PRECIOS --- */
    .precios table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 25px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        background: white;
        border-radius: 10px;
        overflow: hidden;
    }

    .precios th, .precios td {
        border-bottom: 1px solid #ddd;
        padding: 14px;
        text-align: center;
        font-size: 1rem;
    }

    .precios th {
        background-color: #e8f5e9;
        color: #3c5a33;
    }

    .precios tr:hover {
        background-color: #f3fbf3;
    }

    /* --- FORMULARIO DE RESERVAS --- */
    form {
        background-color: white;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        max-width: 500px;
        margin: 0 auto;
    }

    label {
        font-weight: 600;
        color: #3c5a33;
    }

    input, select {
        width: 100%;
        padding: 12px;
        margin-top: 8px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 1rem;
    }

    input:focus, select:focus {
        border-color: #5c8a48;
        outline: none;
        box-shadow: 0 0 5px rgba(92,138,72,0.4);
    }

    button[type="submit"] {
        margin-top: 15px;
        background-color: #5c8a48;
        color: white;
        font-weight: bold;
        cursor: pointer;
        border: none;
        border-radius: 6px;
        padding: 12px;
        font-size: 1rem;
        transition: 0.3s;
    }

    button[type="submit"]:hover {
        background-color: #446d38;
    }

    /* --- FOOTER --- */
    footer {
        background-color: #3c5a33;
        color: white;
        text-align: center;
        padding: 25px;
        font-size: 0.9rem;
    }

    footer p {
        margin: 0;
    }

    /* --- MEDIA QUERIES --- */
    @media (max-width: 600px) {
        header {
            height: 280px;
        }

        header h1 {
            font-size: 1.8rem;
            padding: 12px 18px;
        }

        form {
            padding: 20px;
        }
    }
</style>
</head>

<body>

<header>
    <h1>Estancia Turística "Rincón Oasis"</h1>
    <a href="login.php" class="admin-btn">Admin</a>
</header>

<nav>
    <a href="#inicio">Inicio</a>
    <a href="#actividades">Actividades</a>
    <a href="#precios">Precios</a>
    <a href="#reservas">Reservas</a>
</nav>

<section id="inicio">
    <h2>Bienvenidos</h2>
    <p>Rincón Oasis es una estancia turística que ofrece una experiencia de descanso y conexión con la naturaleza, combinando el confort de un hotel con actividades rurales, de bienestar y un buffet incluido para el desayuno. Los huéspedes pueden disfrutar de cabalgatas, piscinas, spa, yoga, gastronomía variada y espacios para mascotas. El objetivo es que cada visitante viva momentos únicos, cree recuerdos duraderos y quiera regresar.</p>
</section>

<section id="actividades">
    <h2>Actividades</h2>
    <div class="actividades">
        <div class="actividad">
            <img src="cabalgata.jpeg" alt="Cabalgatas">
            <div class="actividad-content">
                <h3>Cabalgatas</h3>
                <p>Montar a caballo es una de las actividades más destacadas. Disfrutá paseos guiados con expertos por senderos únicos que te conectan con la naturaleza.</p>
                <button onclick="reservarActividad(1)">Reservar actividad</button>
            </div>
        </div>

        <div class="actividad">
            <img src="piscina.jpeg" alt="Piscina climatizada">
            <div class="actividad-content">
                <h3>Piscina climatizada</h3>
                <p>Relajate en nuestra piscina climatizada, un oasis de confort y frescura diseñado para disfrutar durante todo el año.</p>
                <button onclick="reservarActividad(2)">Reservar actividad</button>
            </div>
        </div>

        <div class="actividad">
            <img src="yoga.jpeg" alt="Clases de yoga y meditación">
            <div class="actividad-content">
                <h3>Yoga y Meditación</h3>
                <p>Conectá cuerpo y mente con nuestras clases al aire libre. Ideal para comenzar o finalizar el día con serenidad y equilibrio.</p>
                <button onclick="reservarActividad(3)">Reservar actividad</button>
            </div>
        </div>

        <div class="actividad">
            <img src="spa.jpeg" alt="Spa oasis">
            <div class="actividad-content">
                <h3>Spa Oasis</h3>
                <p>Descubrí el placer de un spa en plena naturaleza. Masajes, sauna y tratamientos diseñados para renovar tu energía.</p>
                <button onclick="reservarActividad(4)">Reservar actividad</button>
            </div>
        </div>
    </div>
</section>

<section id="precios" class="precios">
    <h2>Precios</h2>
    <table>
        <tr><th>Tipo de Habitación</th><th>Precio por Noche</th><th>Temporada</th></tr>
        <tr><td>Habitación Doble (Fines de semana) - temporada baja</td><td>$6.000 UYU</td><td>Baja</td></tr>
        <tr><td>Habitación Doble (Fines de semana) - temporada alta</td><td>$8.000 UYU</td><td>Alta</td></tr>
        <tr><td>Habitación Doble (Lunes a Jueves) - temporada baja</td><td>$4.900 UYU</td><td>Baja</td></tr>
        <tr><td>Habitación Doble (Lunes a Jueves) - temporada alta</td><td>$8.000 UYU</td><td>Alta</td></tr>
        <tr><td>Habitación Familiar (Fines de semana) - temporada baja</td><td>$11.000 UYU</td><td>Baja</td></tr>
        <tr><td>Habitación Familiar (Fines de semana) - temporada alta</td><td>$13.000 UYU</td><td>Alta</td></tr>
        <tr><td>Habitación Familiar (Lunes a Jueves) - temporada baja</td><td>$9.900 UYU</td><td>Baja</td></tr>
        <tr><td>Habitación Familiar (Lunes a Jueves) - temporada alta</td><td>$13.000 UYU</td><td>Alta</td></tr>
    </table>
</section>

<section id="reservas">
    <h2>Reserva tu Estancia</h2>
    <form action="reservar.php" method="POST" id="formReserva">
        <label for="nombre">Nombre Completo:</label>
        <input type="text" id="nombre" name="nombre" required>
        <label for="email">Correo Electrónico:</label>
        <input type="email" id="email" name="email" required>
        <label for="telefono">Teléfono:</label>
        <input type="text" id="telefono" name="telefono" required>
        <label for="fechaEntrada">Fecha de Entrada:</label>
        <input type="date" id="fechaEntrada" name="fechaEntrada" required>
        <label for="fechaSalida">Fecha de Salida:</label>
        <input type="date" id="fechaSalida" name="fechaSalida" required>
        <label for="habitacion">Tipo de Habitación:</label>
        <select id="habitacion" name="habitacion" required>
            <option value="1">Habitación Doble</option>
            <option value="2">Habitación Familiar</option>
        </select>
        <button type="submit">Reservar</button>
    </form>
</section>

<footer>
    <p>📞 4364-2060 | 📍 Flores, Uruguay - Ruta 57 km 60</p>
</footer>

<script>
function reservarActividad(idHabitacion) {
    document.getElementById('habitacion').value = idHabitacion;
    window.location.href = "#reservas";
}
</script>
</body>
</html>

