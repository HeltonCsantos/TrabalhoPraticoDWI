<?php
require_once __DIR__ . '/protect.php';
?> 

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/index1.css">
    <link rel="icon" type="image/x-icon" href="./img/Logo+saude.png">
    <title>Clínica +Saúde</title>
</head>
<body>
    <header class="barra-topo">
        <div class = "marca">
            <img src="./img/Logo+saude1.png" alt="icone-marca">
            <span class="nome-marca">Clínica +Saúde</span>
        </div>
        <a href="logout.php" class="botao-sair">Sair</a>
    </header>

    <main class="pagina">
        <h1 class="titulo-painel">Painel Administrativo</h1>
        <section class="grade">

          <div class="card">
              <h2>Pacientes</h2>
              <a href="./pacientes/form.php">Cadastrar paciente</a>
              <a href="./pacientes/lista_paciente.php">Pacientes cadastrados</a>
          </div>

          <div class="card">
              <h2>Médicos</h2>
              <a href="./medicos/form.php">Cadastrar médico</a>
              <a href="./medicos/lista_medico.php">Médicos cadastrados</a>
          </div>

          <div class="card">
              <h2>Consultas</h2>
              <a href="./consultas/form_consulta.php">Marcar consulta</a>
              <a href="./consultas/lista_consulta.php">Consultas Marcadas</a>
          </div>

        </section>
        </main>
        
        <footer class="rodape">
          <div>
            <p>Clínica +Saúde © 2026 — Gestão de Pacientes, Médicos e Consultas</p>
          </div>
        </footer>
</body>
</html>
