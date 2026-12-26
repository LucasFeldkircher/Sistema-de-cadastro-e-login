<?php
// index.php

// 1. Impede o "Erro 500" silencioso e força o PHP a mostrar qualquer erro na tela
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
mysqli_report(MYSQLI_REPORT_OFF);

require_once 'config.php';

// 2. Usa SELECT * para não travar caso alguma coluna tenha nome diferente
$sql = "SELECT * FROM usuario WHERE nivel = '0'";
$resultado = mysqli_query($conexao, $sql);

// Se a consulta falhar (ex: coluna 'nivel' ainda não foi criada no MySQL), busca todos sem filtro
if (!$resultado) {
    $erro_sql = mysqli_error($conexao);
    $sql = "SELECT * FROM usuario";
    $resultado = mysqli_query($conexao, $sql);
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema da 21 - Início</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark mb-5">
        <div class="container">
            <span class="navbar-brand fw-bold">Sistema da 21</span>
            <!-- <a href="login.php" class="btn btn-outline-light btn-sm fw-bold">Entrar</a>-->
        </div>
    </nav>

    <div class="container">

        <?php if (isset($erro_sql)): ?>
            <div class="alert alert-warning border-dark">
                <strong>Aviso do Banco de Dados:</strong> <?php echo $erro_sql; ?><br>
                <small>Verifique no phpMyAdmin se você executou o comando <code>ALTER TABLE</code> para criar as colunas <strong>nivel</strong> e <strong>foto</strong>.</small>
            </div>
        <?php endif; ?>

        <div class="row">
            <?php
            if ($resultado && mysqli_num_rows($resultado) > 0) {
                while ($dados = mysqli_fetch_assoc($resultado)) {
                    
                    // Verifica se a coluna 'foto' existe no banco e se tem algum arquivo salvo
                    $nome_foto = isset($dados['foto']) ? $dados['foto'] : '';
                    $caminho_foto = "img/" . $nome_foto;

                    
            ?>
                    <div class="col-md-3 mb-4">
                        <div class="card border-dark h-100 text-center shadow-sm">
                            
                            <img src="<?php echo $caminho_foto; ?>" 
                                 class="card-img-top border-bottom border-dark" 
                                 alt="Foto"
                                 style="height: 220px; object-fit: cover;">
                            
                            <div class="card-body bg-white">
                                <h3 class="card-title fw-bold text-dark mb-0">
                                    <?php echo $dados['nome']; ?>
                                </h3>
                                <p class="card-text text-secondary fs-6 mt-1">
                                    <?php echo $dados['sobrenome']; ?>
                                </p>
                            </div>

                        </div>
                    </div>
            <?php 
                } 
            } else {
                echo "<p class='text-center text-muted'>Nenhum usuário encontrado no banco de dados.</p>";
            }
            ?>
        </div>
    </div>

</body>
</html>