<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema da 21 - Login</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card border-dark shadow-sm mt-5">
                    <div class="card-header bg-dark text-white text-center py-3">
                        <h4 class="mb-0">Sistema da 21</h4>
                    </div>
                    <div class="card-body p-4 bg-white">
                        
                        <!-- Formulário de Login -->
                        <form action="verifica.php" method="POST">
                            <div class="mb-3">
                                <label for="email" class="form-label fw-bold">E-mail</label>
                                <input type="email" class="form-control border-dark" id="email" name="email" required placeholder="Digite seu e-mail">
                            </div>
                            <div class="mb-4">
                                <label for="senha" class="form-label fw-bold">Senha</label>
                                <input type="password" class="form-control border-dark" id="senha" name="senha" required placeholder="Sua senha secreta">
                            </div>
                            <button type="submit" class="btn btn-dark w-100 fw-bold">ENTRAR</button>
                        </form>
                        
                        <!-- Divisor e Botão de Cadastro -->
                        <hr class="mt-4 mb-4 border-dark">
                        <div class="text-center">
                            <p class="mb-2 text-muted">Ainda não possui conta?</p>
                            <a href="form_cad_usuario.php" class="btn btn-outline-dark w-100 fw-bold">CADASTRAR-SE</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>