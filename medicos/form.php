<?php
require_once __DIR__ . '/../protect.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/../css/formMedico.css">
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
        <h1 class="titulo-painel">Cadastrar novo médico</h1>
        <form class="formulario" action="./recebe_medico.php" method="post">

            <div class="grid-formulario">
                <div class="campo-grupo">
                    <label for="nome">Nome</label>
                    <input type="text" id="nome" name="nome" required>
                </div>

                <div class="campo-grupo">
                    <label for="crm">CRM</label>
                    <input type="text" id="crm" name="crm" required>
                </div>

                <div class="campo-grupo">
                    <label for="especialidade">Especialidade</label>
                    <input type="text" id="especialidade" name="especialidade" required>
                </div>

                <div class="campo-grupo">
                    <label for="telefone">Telefone</label>
                    <input type="tel" id="telefone" name="telefone" required>
                </div>

                <div class="campo-grupo">
                    <label for="email">E-mail</label>
                    <input type="email" id="email" name="email" required>
                </div>
            </div>

            <div class="acoes-formulario">
                <button type="button" onclick="location.href='./lista_medico.php'">Lista</button>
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