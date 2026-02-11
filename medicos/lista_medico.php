<?php
require_once __DIR__ . '/../protect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/../css/lista.css">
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
        <h1 class="titulo-painel">Lista dos Médicos</h1>
        <div class="cartao-tabela">
            <table class="tabela">
                <thead>
                    <tr>
                        <th>NOME</th>
                        <th>CRM</th>
                        <th>ESPECIALIDADE</th>
                        <th>TELEFONE</th>
                        <th>E-MAIL</th>
                        <th class="coluna-acoes">Ações</th>
                    </tr>
                </thead>
                <tbody>
    
                <?php
                require_once __DIR__ . '/medicoDAO.php';
                $lista = buscaListaDoBanco();
                foreach ($lista as $medico) {
                ?>
                <tr>
                    <td><?=$medico['nome']?></td>
                    <td><?=$medico['crm']?></td>
                    <td><?=$medico['especialidade']?></td>
                    <td><?=$medico['telefone']?></td>
                    <td><?=$medico['email']?></td>

                    <td class="acoes-linha">
                        <form action="./form_editaMedico.php" method="post">
                            <input type="hidden" id="id" name="id" value="<?=$medico['id']?>">
                            <button class="botao-tabela botao-editar">Editar</button>
                        </form>
                    
                    
                        <form action="./deletaMedico.php" method="post">
                            <input type="hidden" id="id" name="id" value="<?=$medico['id']?>">
                            <button class="botao-tabela botao-excluir">Excluir</button>
                        </form>
                    </td>
                </tr>
                <?php
                }
                ?>
                </tbody>
            </table>    
        </div>
        <a href="../index1.php" class="link-voltar">Voltar para o início</a>    
    </main>
    <footer class="rodape">
        <div>
            <p>Clínica +Saúde © 2026 — Gestão de Pacientes, Médicos e Consultas</p>
        </div>
    </footer>
</body>
</html>