<?php
session_start();

require_once(__DIR__ . "/../../util/Connection.php");

$email = $_POST['email'];
$senha = $_POST['senha'];

$conn = (new Connection())->getConnection();

$sql = "SELECT * FROM usuarios WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$email]);

$usuario = $stmt->fetch();

if ($usuario && password_verify($senha, $usuario['senha'])) {
  $_SESSION['usuario'] = $usuario['email'];
  header("Location: ../../index.php");
  exit;
} else {
  header("Location: login.php?erro=1");
  exit;
}