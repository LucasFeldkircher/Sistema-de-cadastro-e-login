<?php
// edita_cad_usuario.php
session_start();

// Por segurança: Só acessa essa página se estiver logado, do contrário manda pra login.php
if (!isset($_SESSION['email_logado'])) {
    header("Location: login.php");
    exit();
}

require_once 'config.php';

// Verificamos se os dados obrigatórios foram enviados
if (isset($_POST['nome']) && isset($_POST['sobrenome'])) {
    
    $email_sessao = $_SESSION['email_logado'];
    
    // Escapando dados para segurança
    $nome = mysqli_real_escape_string($conexao, $_POST['nome']);
    $sobrenome = mysqli_real_escape_string($conexao, $_POST['sobrenome']);
    $senha_digitada = $_POST['senha'];
    $confirma_senha = $_POST['confirma_senha'];

    // Vamos ter duas lógicas:
    
    // Lógica 1: O usuário digitou alguma senha nova?

    if (!empty($senha_digitada)) {
        
        // Se digitou, precisamos conferir se as duas senhas são iguais (já conhecemos esse código lá do cadastro!)
        if ($senha_digitada !== $confirma_senha) {
            echo "<script>
                    alert('As senhas não conferem! A atualização foi cancelada.');
                    window.location.href = 'form_edita_cad_usuario.php';
                  </script>";
            exit();
        }
        
        // Senhas iguais! Criptografa a nova senha e monta o SQL com a senha
        $senha_md5 = md5($senha_digitada);
        $sql_update = "UPDATE usuario 
                       SET nome = '$nome', sobrenome = '$sobrenome', senha = '$senha_md5' 
                       WHERE email = '$email_sessao'";
                       
    } else {
        // Lógica 2: Se deixou a senha em branco, atualiza apenas nome e sobrenome
        $sql_update = "UPDATE usuario 
                       SET nome = '$nome', sobrenome = '$sobrenome' 
                       WHERE email = '$email_sessao'";
    }

    // Executando o comando no banco de dados
    if (mysqli_query($conexao, $sql_update)) {
        echo "<script>
                alert('Cadastro atualizado com sucesso!');
                window.location.href = 'restrito.php';
              </script>";
    } else {
        echo "<script>
                alert('Erro ao tentar atualizar o cadastro.');
                window.location.href = 'form_edita_cad_usuario.php';
              </script>";
    }

} else {
    // Acesso direto ao arquivo sem POST
    header("Location: restrito.php");
    exit();
}
?>