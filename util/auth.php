<?php
session_start();

require_once(__DIR__ . "/config.php");

if (!isset($_SESSION['usuario'])) {
  header("Location: " . BASE_URL . "/view/login/login.php");
  exit;
}