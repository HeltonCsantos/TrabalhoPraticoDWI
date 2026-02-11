<?php
require_once __DIR__ . '/../acessaBanco.php';

function insereRegistroNoBanco($nome, $crm, $especialidade, $telefone, $email) {
    $con = conecta();
    $n = $con->exec("insert into medicos(nome, crm, especialidade, telefone, email) 
        values('$nome', '$crm', '$especialidade', '$telefone', '$email');");
    return $n;
}

function editaRegistroNoBanco($id, $nome, $crm, $especialidade, $telefone, $email) {
    $con = conecta();
    $n = $con->exec("update medicos set nome = '$nome', crm = '$crm', especialidade = '$especialidade',
        telefone = '$telefone', email = '$email' where id = '$id';");
    return $n;
}

function deletaRegistroNoBanco($id) {
    $con = conecta();
    $n = $con->exec("delete from medicos where id = '$id';");
    return $n;
}

function buscaListaDoBanco() {
    $con = conecta();
    $res = $con->query('select * from medicos;');
    $lista = $res->fetchAll(PDO::FETCH_ASSOC);
    return $lista;
}


function buscaDoBancoPoiId($id) {
    $con = conecta();
    $res = $con->query("select * from medicos where id = '$id';");
    $p = $res->fetch(PDO::FETCH_ASSOC);
    return $p;
} 
