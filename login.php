<?php
session_start();
include("conexion.php");

// Si ya hay sesión activa, redirigir al admin
if (isset($_SESSION['admin'])) {
    header("Location: admin.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $usuario = trim($_POST['usuario']);
    $password = trim($_POST['password']);

    if (empty($usuario) || empty($password)) {
        $error = "Por favor completa todos los campos.";
    } else {
        // Buscar usuario en la base de datos
        $sql = $conn->prepare("SELECT id_usuario, usuario, password, rol FROM usuarios WHERE usuario = ?");
        $sql->bind_param("s", $usuario);
        $sql->execute();
        $result = $sql->get_result();

        if ($result->num_rows === 1) {
            $row = $result->fetch_assoc();
            // Comparar contraseña usando MD5
            if ($row['password'] === md5($password) && $row['rol'] === 'admin') {
                $_SESSION['admin'] = $row['usuario'];
                header("Location: admin.php");
                exit;
            } else {
                $error = "Usuario o contraseña incorrectos.";
            }
        } else {
            $error = "Usuario o contraseña incorrectos.";
        }

        $sql->close();
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Administrador - Hotel El Amanecer</title>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
<style>
body {
    font-family: 'Roboto', sans-serif;
    background: linear-gradient(135deg, #6db96d, #e9f5e1);
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
}
.login-container {
    background: #fff;
    padding: 40px;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    width: 350px;
    text-align: center;
}
.login-container h2 {
    margin-bottom: 20px;
    color: #557a46;
}
input[type="text"], input[type="password"] {
    width: 90%;
    padding: 12px;
    margin: 12px 0;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-size: 16px;
}
button {
    width: 95%;
    padding: 12px;
    background: #557a46;
    color: white;
    border: none;
    border-radius: 8px;
    font-weight: bold;
    cursor: pointer;
    font-size: 16px;
    transition: 0.3s;
}
button:hover {
    background: #44623a;
}
.error {
    color: red;
    font-weight: bold;
    margin-bottom: 10px;
}
.show-password {
    margin: 10px 0;
    font-size: 14px;
    cursor: pointer;
    user-select: none;
    color: #557a46;
}
.show-password:hover {
    text-decoration: underline;
}
@media(max-width:400px){
    .login-container{ width:90%; padding:30px; }
    input, button{ font-size:14px; }
}
</style>
</head>
<body>

<div class="login-container">
    <h2>Login Administrador</h2>
    <?php if ($error) echo "<div class='error'>$error</div>"; ?>
    <form method="POST" action="">
        <input type="text" name="usuario" placeholder="Usuario" required>
        <input type="password" name="password" id="password" placeholder="Contraseña" required>
        <div class="show-password" onclick="togglePassword()">Mostrar contraseña</div>
        <button type="submit">Ingresar</button>
    </form>
</div>

<script>
function togglePassword(){
    const pass = document.getElementById('password');
    pass.type = pass.type === 'password' ? 'text' : 'password';
}
</script>

</body>
</html>
