<?php
require_once __DIR__ . '/../acessaBanco.php';

function insereRegistroNoBanco($paciente_cpf, $medico_crm, $data_hora, $status, $observacoes) {
    $con = conecta();
    $n = $con->exec("insert into consultas(paciente_cpf, medico_crm, data_hora, status, observacoes)
        values('$paciente_cpf', '$medico_crm', '$data_hora', '$status', '$observacoes');");
    return $n;
}

function deletaRegistroNoBanco($id) {
    $con = conecta();
    $n = $con->exec("delete from consultas where id = '$id';");
    return $n;
}

function buscaListaDoBanco() {
    $con = conecta();
    $res = $con->query("
        SELECT
            c.id,
            c.paciente_cpf,
            c.medico_crm,
            c.data_hora,
            c.status,
            c.observacoes,
            m.id AS medico_encontrado,
            COALESCE(m.especialidade, 'SEM ESPECIALIDADE') AS especialidade
        FROM consultas c
        LEFT JOIN medicos m ON m.id = c.medico_crm
        ORDER BY c.data_hora DESC;
    ");
    return $res->fetchAll(PDO::FETCH_ASSOC);
}

function buscaDoBancoPoiId($id) {
    $con = conecta();
    $res = $con->query("select * from consultas where id = '$id';");
    $c = $res->fetch(PDO::FETCH_ASSOC);
    return $c;
}
