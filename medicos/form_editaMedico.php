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

        <?php
        require_once __DIR__ . '/medicoDAO.php';
        $id = $_POST['id'];
        $p = buscaDoBancoPoiId($id);
        ?>

        <h1 class="titulo-painel">Cadastrar novo médico</h1>
        <form class="formulario" action="./editaMedico.php" method="post">

            <div class="grid-formulario">
                <input type="hidden" name="id" value="<?php echo $id; ?>">
                <div class="campo-grupo">
                    <label for="nome">Nome</label>
                    <input type="text" id="nome" name="nome" value = "<?= $p['nome']?>" required>
                </div>

                <div class="campo-grupo">
                    <label for="crm">CRM</label>
                    <input type="text" id="crm" name="crm" value = "<?= $p['crm']?>" required>
                </div>

                <div class="campo-grupo">
                    <label for="especialidade">Especialidade</label>
                    <input type="text" id="especialidade" name="especialidade" value = "<?= $p['especialidade']?>" required>
                </div>

                <div class="campo-grupo">
                    <label for="telefone">Telefone</label>
                    <input type="tel" id="telefone" name="telefone" value = "<?= $p['telefone']?>" required>
                </div>

                <div class="campo-grupo">
                    <label for="email">E-mail</label>
                    <input type="email" id="email" name="email" value = "<?= $p['email']?>" required>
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