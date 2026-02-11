<?php
require_once __DIR__ . '/acessaBanco.php';
session_start();

$email = $_POST['email'] ?? '';
$senha = $_POST['senha'] ?? '';

$con = conecta();
$res = $con->query("SELECT * FROM usuarios WHERE email = '$email' LIMIT 1");
$u = $res->fetch(PDO::FETCH_ASSOC);

if ($u && password_verify($senha, $u['senha_hash'])) {
  $_SESSION['admin_id'] = $u['id'];
  $_SESSION['admin_email'] = $u['email'];

  header('Location: index1.php');
  exit;
}
else{
  header('Location: index.html');
  exit;
}

