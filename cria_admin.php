<?php
require_once __DIR__ . '/acessaBanco.php';

$email = 'admin@clinica.com';
$senha = 'admin123'; // depois você troca

$hash = password_hash($senha, PASSWORD_DEFAULT);

$con = conecta();
$n = $con->exec("INSERT INTO usuarios (email, senha_hash) VALUES ('$email', '$hash')");

echo $n ? "Admin criado: $email / $senha" : "Não inseriu (talvez já exista).";
