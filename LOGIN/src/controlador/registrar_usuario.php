<?php
$servername = "localhost:3307";
$username = "root";
$password = "";
$dbname = "db_login_java";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Error de conexión a la base de datos: " . $conn->connect_error);
}
if ($_SERVER["REQUEST_METHOD"] != "POST" || !isset($_POST['identificacion'], $_POST['email'], $_POST['password'], $_POST['confirmar_password'])) {
    die("Petición inválida o datos faltantes.");
}
$identificacion = $_POST['identificacion'];
$nombres = $_POST['nombres'];
$apellidos = $_POST['apellidos'];
$email = $_POST['email'];
$password = $_POST['password'];
$confirmarPassword = $_POST['confirmar_password'];
if ($password !== $confirmarPassword) {
    header("Location: ../vista/registro.html?error=Las contraseñas no coinciden.");
    exit();
}
$passwordHash = password_hash($password, PASSWORD_BCRYPT);
$stmt_check = $conn->prepare("SELECT identificacion FROM USUARIOS WHERE email = ? OR identificacion = ?");
$stmt_check->bind_param("ss", $email, $identificacion);
$stmt_check->execute();
$stmt_check->store_result();
if ($stmt_check->num_rows > 0) {
    $stmt_check->close();
    $conn->close();
    header("Location: ../vista/registro.html?error=Usuario ya existe.");
    exit();
}
$stmt_check->close();
$sql = "INSERT INTO USUARIOS (identificacion, nombres, apellidos, email, password_hash) VALUES (?, ?, ?, ?, ?)";
$stmt_insert = $conn->prepare($sql);
$stmt_insert->bind_param("sssss", $identificacion, $nombres, $apellidos, $email, $passwordHash);
if ($stmt_insert->execute()) {
    $stmt_insert->close();
    $conn->close();
    header("Location: ../vista/login.html?registro=exitoso");
} else {
    $stmt_insert->close();
    $conn->close();
    header("Location: ../vista/registro.html?error=Fallo en la BD: " . $conn->error);
}
?>