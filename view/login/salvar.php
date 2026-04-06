<?php
require_once(__DIR__ . "/../../util/Connection.php");

$email = $_POST['email'];
$senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

$conn = (new Connection())->getConnection();

// Verifica se já existe
$sql = "SELECT * FROM usuarios WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$email]);

if ($stmt->rowCount() > 0) {
  echo "Email já cadastrado!";
  exit;
}

// Insere usuário
$sql = "INSERT INTO usuarios (email, senha) VALUES (?, ?)";
$stmt = $conn->prepare($sql);
$stmt->execute([$email, $senha]);

header("Location: login.php");
exit;