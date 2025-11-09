<?php
session_start();
$servername = "localhost:3307";
$username = "root";
$password = "";
$dbname = "db_login_java";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Error de conexión a la base de datos: " . $conn->connect_error);
}
if ($_SERVER["REQUEST_METHOD"] != "POST" || !isset($_POST['email'], $_POST['password'])) {
    header("Location: ../vista/login.html?error=Petición inválida.");
    exit();
}
$email = $_POST['email'];
$password = $_POST['password'];
$stmt = $conn->prepare("SELECT identificacion, password_hash, nombres, apellidos FROM USUARIOS WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
    $hashedPassword = $user['password_hash'];
    if (password_verify($password, $hashedPassword)) {
        $_SESSION = array();
        $_SESSION['loggedin'] = true;
        $_SESSION['identificacion'] = $user['identificacion'];
        $_SESSION['nombres'] = $user['nombres'];
        $_SESSION['apellidos'] = $user['apellidos'];
        $_SESSION['email'] = $email;
        $stmt->close();
        $conn->close();
        header("Location: ../vista/main.php");
        exit();
    } else {
        $stmt->close();
        $conn->close();
        header("Location: ../vista/login.html?error=Credenciales incorrectas.");
        exit();
    }
} else {
    $stmt->close();
    $conn->close();
    header("Location: ../vista/login.html?error=Credenciales incorrectas.");
    exit();
}