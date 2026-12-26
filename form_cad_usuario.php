<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema da 21 - Cadastro</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6"> <!-- Um pouco mais largo para acomodar os campos lado a lado -->
                <div class="card border-dark shadow-sm mt-4">
                    <div class="card-header bg-dark text-white text-center py-3">
                        <h4 class="mb-0">Novo Cadastro</h4>
                    </div>
                    <div class="card-body p-4 bg-white">
                        
                        <!-- IMPORTANTE: enctype="multipart/form-data" para permitir envio de arquivos -->
                        <form action="cad_usuario.php" method="POST" enctype="multipart/form-data">
                            
                            <!-- Nome e Sobrenome lado a lado -->
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="nome" class="form-label fw-bold">Nome</label>
                                    <input type="text" class="form-control border-dark" id="nome" name="nome" required placeholder="Seu nome">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="sobrenome" class="form-label fw-bold">Sobrenome</label>
                                    <input type="text" class="form-control border-dark" id="sobrenome" name="sobrenome" required placeholder="Seu sobrenome">
                                </div>
                            </div>
                            <!-- E-mail -->
                            <div class="mb-3">
                                <label for="email" class="form-label fw-bold">E-mail de Usuário</label>
                                <input type="email" class="form-control border-dark" id="email" name="email" required placeholder="Digite um e-mail válido">
                            </div>
                            <!-- Novo Campo: Foto de Perfil (Opcional ou Obrigatória - optei por deixar amigável) -->
                            <div class="mb-3">
                                <label for="foto" class="form-label fw-bold">Foto de Perfil</label>
                                <input type="file" class="form-control border-dark" id="foto" name="foto" accept=".jpg, .jpeg, .png">
                                <div class="form-text text-muted">Apenas arquivos .jpg ou .png com no máximo 10 MB.</div>
                            </div>
                            <!-- Senha e Confirmação de Senha -->
                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label for="senha" class="form-label fw-bold">Senha</label>
                                    <input type="password" class="form-control border-dark" id="senha" name="senha" required placeholder="Crie uma senha">
                                </div>
                                <div class="col-md-6 mb-4">
                                    <label for="confirma_senha" class="form-label fw-bold">Confirmar Senha</label>
                                    <input type="password" class="form-control border-dark" id="confirma_senha" name="confirma_senha" required placeholder="Repita a senha">
                                </div>
                            </div>
                            <button type="submit" class="btn btn-dark w-100 fw-bold mb-2">CADASTRAR</button>
                            <a href="login.php" class="btn btn-outline-dark w-100 fw-bold">VOLTAR PARA O LOGIN</a>
                        </form>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>