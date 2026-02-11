<?php
require_once __DIR__ . '/../protect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/../css/formPaciente.css">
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

        <?php
        require_once __DIR__ . '/pacienteDAO.php';
        $id = $_POST['id'];
        $p = buscaDoBancoPoiId($id);
        ?>

        <h1 class="titulo-painel">Editar dados do paciente</h1>

        <form class="formulario" action="./editaPaciente.php" method="post">
            <input type="hidden" id = "id" name = "id" value = "<?= $p['id']?>">

            <div class="grid-formulario">
                <div class="campo-grupo">
                     <label for="nome">Nome</label>
                     <input type="text" id="nome" name="nome" value = "<?= $p['nome']?>" required>
                </div>

                <div class="campo-grupo">
                    <label for="cpf">CPF</label>
                    <input type="text" id="cpf" name="cpf" value = "<?= $p['cpf']?>" required>
                </div>

                <div class="campo-grupo">
                    <label for="data_nascimento">Data de nascimento</label>
                    <input type="date" id="data_nascimento" name="data_nascimento" value = "<?= $p['data_nascimento']?>" required>
                </div>

                <div class="campo-grupo">
                    <label for="telefone">Telefone</label>
                    <input type="tel" id="telefone" name="telefone" value = "<?= $p['telefone']?>" required>
                </div>

                <div class="campo-grupo">
                    <label for="email">E-mail</label>
                    <input type="email" id="email" name="email" value = "<?= $p['email']?>" required>
                </div>

                <div class="campo-grupo">
                    <label for="endereco">Endereco</label>
                    <input type="endereco" id="endereco" name="endereco" value = "<?= $p['endereco']?>" required>
                </div>
            </div>

            <div class="acoes-formulario">
                <button type="submit">Alterar</button>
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