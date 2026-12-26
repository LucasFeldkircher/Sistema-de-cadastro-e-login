<?php
// verifica.php

// 1. Sempre iniciar a sessão antes de qualquer coisa
session_start();

// 2. Trazer a conexão com o banco
require_once 'config.php';

// Verifica se os dados estão chegando via POST
if (isset($_POST['email']) && isset($_POST['senha'])) {
    
    // Limpa o e-mail contra SQL Injection básico
    $email_digitado = mysqli_real_escape_string($conexao, $_POST['email']);
    
    // Criptografa a senha digitada em MD5 para comparar com o banco
    $senha_digitada = md5($_POST['senha']); 

    // Monta a SQL 
    $sql = "SELECT id, nome, email FROM usuario WHERE email = '$email_digitado' AND senha = '$senha_digitada'";
            
    // Executa a query
    $resultado = mysqli_query($conexao, $sql);

    // Se encontrou 1 linha, o usuário e senha estão corretos!
    if (mysqli_num_rows($resultado) == 1) {
        
       
        // Aqui podemos verificar a variável de sessão que irá armazenar o email do nosso usuário, essa é a cereja do bolo!
        $_SESSION['email_logado'] = $email_digitado;
        
        // agora direcionamos o usuário para a página protegida, ou seja, para a area restrita
        header("Location: restrito.php");
        exit();
        
    } else {
        // Caso o usuário ou senha estejam incorretos, nao existindo no banco de dados, o usuário será novamente direcionado para a tela de login com mensagem via JS
        echo "<script>
                alert('E-mail ou senha inválidos!');
                window.location.href = 'login.php';
              </script>";
        exit();
    }
} else {
    // Se tentarem acessar a página diretamente sem passar pelo form do login o usuario também será direcionado para a página de login
    header("Location: login.php");
    exit();
}
?>