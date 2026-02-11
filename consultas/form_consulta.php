<?php
require_once __DIR__ . '/../protect.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/../css/formConsulta.css">
    <link rel="icon" type="image/x-icon" href="/../img/Logo+saude.png">
    <title>Clínica +Saúde</title>
</head>
<body>
    <header class="barra-topo">
        <div class="marca">
            <a href="/../index1.php" class="link-logo">
                <img src="/../img/Logo+saude1.png" alt="Clínica +Saúde">
                <span class="nome-marca">Clínica +Saúde</span>
            </a>
        </div>
        <a href="/../logout.php" class="botao-sair">Sair</a>
    </header>

    <main class="pagina">
        <h1 class="titulo-painel">Marcar consulta</h1>

        <form action="./recebe_consulta.php" method="post">

        <div class="grid-formulario">
            <div class="campo-grupo">
                <label>Paciente (cpf)</label>
                <input type="text" name="paciente_cpf" required>
            </div>

            <div class="campo-grupo">
                <label>Médico (crm)</label>
                <input type="text" name="medico_crm" required>    
            </div>

            <div class="campo-grupo">
                <label>Data e hora</label>
                <input type="datetime-local" name="data_hora" required>
            </div>

            <div class="campo-grupo">
                <label>Status</label>
                <select name="status" id="status" class="campo-select" required>
                    <option value="Marcada">Marcada</option>
                    <option value="Concluida">Concluída</option>
                    <option value="Cancelada">Cancelada</option>
                </select>
            </div>

            <div class="campo-grupo">
                <label>Observações</label>
                <textarea name="observacoes" required></textarea>
            </div>
        </div>

        <div class="acoes-formulario">
            <button type="button" onclick="location.href='./lista_consulta.php'">Listar consultas</button>
            <button type="button" onclick="location.href='/../medicos/lista_medico.php'">Listar médicos</button>
            <button type="button" onclick="location.href='/../pacientes/lista_paciente.php'">Listar pacientes</button>
            
            <button type="submit">Cadastrar</button>
        </div>

            
        </form>
    </main>

    <footer class="rodape">
        <div>
            <p>Clínica +Saúde © 2026 — Gestão de Pacientes, Médicos e Consultas</p>
        </div>
    </footer>
    <script src="/../js/mascaras.js"></script>
</body>
</html>
