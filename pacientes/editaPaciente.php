<?php
require_once __DIR__ . '/../protect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/../css/formDeleta.css">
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

        $mensagem = '';
        $classeAviso = '';

        $id = $_POST['id'];
        $nome = $_POST['nome'];
        $cpf = $_POST['cpf'];
        $data_nascimento = $_POST['data_nascimento'];
        $telefone = $_POST['telefone'];
        $email = $_POST['email'];
        $endereco = $_POST['endereco'];

        if (editaRegistroNoBanco($id, $nome, $cpf, $data_nascimento, $telefone, $email, $endereco)) {
            $mensagem = 'Dados do paciente editado!';
            $classeAviso = 'aviso-sucesso';
        } else {
            $mensagem = 'Falha ao editar dados do paciente!';
            $classeAviso = 'aviso-erro';
        }
        ?>
        <div class="aviso <?php echo $classeAviso; ?>">
            <?php echo $mensagem; ?>
        </div>

        <div class="acoes">
            <a href="./lista_paciente.php">Listar pacientes</a>
            <a href="./form.php">Cadastrar pacientes</a>
        </div>

    </main>
    <footer class="rodape">
        <div>
            <p>Clínica +Saúde © 2026 — Gestão de Pacientes, Médicos e Consultas</p>
        </div>
    </footer>
</body>
</html>