<?php
// restrito.php

// Inicia a sessão para poder ler os dados de quem logou
session_start();

// Validação de Sessão
if (!isset($_SESSION['email_logado'])) {
    header("Location: login.php");
    exit();
}

require_once 'config.php';

$email_do_usuario = $_SESSION['email_logado'];
$email_seguro = mysqli_real_escape_string($conexao, $email_do_usuario);

// Trazemos o Nome e a Foto da tabela usuario
$sql = "SELECT nome, foto FROM usuario WHERE email = '$email_seguro'";
$resultado = mysqli_query($conexao, $sql);

if (mysqli_num_rows($resultado) == 1) {
    $dados = mysqli_fetch_assoc($resultado);
    $nome_do_usuario = $dados['nome'];
    $foto_do_usuario = $dados['foto']; // Armazena apenas o nome (ex: 123456_time.jpg)
} else {
    $nome_do_usuario = "Visitante";
    $foto_do_usuario = null;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Área Restrita - Sistema da 21</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card border-dark shadow-sm">
                    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center py-3">
                        <h5 class="mb-0">Área Restrita</h5>
                        <div>
                            <a href="form_edita_cad_usuario.php" class="btn btn-sm btn-outline-light fw-bold me-2">Meu Perfil</a>
                            <a href="logout.php" class="btn btn-sm btn-outline-light fw-bold">Sair do Sistema</a>
                        </div>
                    </div>
                    <div class="card-body text-center py-5 bg-white text-dark">
                        
                        <!-- Lógica de visualização da foto com fallback B&W -->
                        <div class="mb-4">
                            <?php
                            $pasta_imagens = "img/"; // Subpasta física de fotos do sistema
                            
                            // Verifica se há registro da foto no BD E se o arquivo existe na pasta física img/
                            if (!empty($foto_do_usuario) && file_exists($pasta_imagens . $foto_do_usuario)) {
                                $src_foto = $pasta_imagens . $foto_do_usuario;
                            } else {
                                // Fallback em B&W do gerador de avatares caso não tenha foto cadastrada
                                $src_foto = "https://ui-avatars.com/api/?name=" . urlencode($nome_do_usuario) . "&background=333&color=fff&size=150";
                            }
                            ?>
                            <img src="<?php echo $src_foto; ?>" 
                                 alt="Foto de <?php echo $nome_do_usuario; ?>" 
                                 class="rounded-circle border border-dark img-thumbnail shadow-sm" 
                                 style="width: 150px; height: 150px; object-fit: cover;">
                        </div>

                        <h2 class="fw-bold">Olá, <?php echo $nome_do_usuario; ?>!</h2>
                        <p class="lead mt-3">
                            Você está conectado ao sistema usando o e-mail:<br>
                            <strong><?php echo $email_do_usuario; ?></strong>
                        </p>
                        
                        <div class="alert alert-secondary mt-4 border-dark text-dark" role="alert">
                            Você está autenticado em uma sessão segura. Suas preferências de conta e foto de perfil foram carregadas do banco de dados.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>