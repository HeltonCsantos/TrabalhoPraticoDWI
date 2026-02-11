<?php
require_once __DIR__ . '/../acessaBanco.php';

function insereRegistroNoBanco($nome, $cpf, $data_nascimento, $telefone, $email, $endereco) {
    $con = conecta();
    $n = $con->exec("insert into pacientes(nome, cpf, data_nascimento, telefone, email, endereco) 
        values('$nome', '$cpf', '$data_nascimento', '$telefone', '$email', '$endereco');");
    return $n;
}

function editaRegistroNoBanco($id, $nome, $cpf, $data_nascimento, $telefone, $email, $endereco) {
    $con = conecta();
    $n = $con->exec("update pacientes set nome = '$nome', cpf = '$cpf', data_nascimento = '$data_nascimento',
        telefone = '$telefone', email = '$email', endereco = '$endereco'  where id = '$id';");
    return $n;
}

function deletaRegistroNoBanco($id) {
    $con = conecta();
    $n = $con->exec("delete from pacientes where id = '$id';");
    return $n;
}

function buscaListaDoBanco() {
    $con = conecta();
    $res = $con->query('select * from pacientes;');
    $lista = $res->fetchAll(PDO::FETCH_ASSOC);
    return $lista;
}


function buscaDoBancoPoiId($id) {
    $con = conecta();
    $res = $con->query("select * from pacientes where id = '$id';");
    $p = $res->fetch(PDO::FETCH_ASSOC);
    return $p;
} 
