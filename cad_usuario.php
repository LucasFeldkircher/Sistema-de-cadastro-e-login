<?php
// cad_usuario.php

// 1. Trazer a conexão com o banco
require_once 'config.php';

// Verifica se os dados necessários chegaram via POST
if (isset($_POST['nome']) && isset($_POST['sobrenome']) && isset($_POST['email']) && isset($_POST['senha']) && isset($_POST['confirma_senha'])) {
    
    $senha_digitada = $_POST['senha'];
    $confirma_senha = $_POST['confirma_senha'];

    // Validação de senhas idêntica
    if ($senha_digitada !== $confirma_senha) {
        echo "<script>
                alert('As senhas não conferem! Por favor, digite senhas iguais.');
                window.location.href = 'form_cad_usuario.php';
              </script>";
        exit();
    }

    $nome = mysqli_real_escape_string($conexao, $_POST['nome']);
    $sobrenome = mysqli_real_escape_string($conexao, $_POST['sobrenome']);
    $email = mysqli_real_escape_string($conexao, $_POST['email']);
    $senha_md5 = md5($senha_digitada);

    // Verifica se o e-mail já existe
    $sql_verifica = "SELECT id FROM usuario WHERE email = '$email'";
    $resultado_verifica = mysqli_query($conexao, $sql_verifica);
    
    if (mysqli_num_rows($resultado_verifica) > 0) {
        echo "<script>
                alert('Este e-mail já está cadastrado no sistema!');
                window.location.href = 'form_cad_usuario.php';
              </script>";
        exit();
    }

    
    //UPLOAD DA FOTO

    $nome_da_foto_bd = NULL; // Valor padrão no BD caso o usuário não envie foto, pode ser usado depois para por exemplo usar alguma oimagem especifica se o usuario nao ter enviado alguma imagem.

    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        
        $foto_nome_original = $_FILES['foto']['name'];
        $foto_tamanho = $_FILES['foto']['size'];
        $foto_tmp = $_FILES['foto']['tmp_name'];
        
        // Pega a extensão do arquivo e converte para minúsculo
        $extensao = strtolower(pathinfo($foto_nome_original, PATHINFO_EXTENSION));
        
        // Validação da Extensão (.jpg, .jpeg, .png)
        $extensoes_permitidas = array('jpg', 'jpeg', 'png');
        if (!in_array($extensao, $extensoes_permitidas)) {
            echo "<script>
                    alert('Erro: Apenas arquivos nas extensões .jpg, .jpeg ou .png são aceitos!');
                    window.location.href = 'form_cad_usuario.php';
                  </script>";
            exit();
        }

        // Validação do tamanho da imagem (Max: 10 MB = 10 * 2048 * 2048 Bytes)
        $tamanho_maximo = 10 * 2048 * 2048; 
        if ($foto_tamanho > $tamanho_maximo) {
            echo "<script>
                    alert('Erro: A imagem excede o tamanho máximo permitido de 10 MB!');
                    window.location.href = 'form_cad_usuario.php';
                  </script>";
            exit();
        }

        // Cria a subpasta "img/" se ela não existir
        $pasta_destino = 'img/';
        if (!is_dir($pasta_destino)) {
            mkdir($pasta_destino, 0777, true);
        }

        // Gera um nome exclusivo usando RAND() concatenado com timestamp para evitar conflitos
        $novo_nome_foto = rand(100000, 999999) . "_" . time() . "." . $extensao;
        
        // Caminho final do arquivo no servidor
        $destino_completo = $pasta_destino . $novo_nome_foto;

        // Move o arquivo temporário para a pasta física final 'img/'
        if (move_uploaded_file($foto_tmp, $destino_completo)) {
            // Guardamos apenas o NOME do arquivo para salvar na tabela do banco de dados no campo foto!
            $nome_da_foto_bd = $novo_nome_foto; 
        } else {
            echo "<script>
                    alert('Houve um erro técnico ao tentar salvar a sua foto. Tente novamente.');
                    window.location.href = 'form_cad_usuario.php';
                  </script>";
            exit();
        }
    }

$nivel = "0";

    // Salva o usuário no banco de dados incluindo apenas o nome do arquivo da foto
echo    $sql_insert = "INSERT INTO usuario (nome, sobrenome, email, senha, nivel, foto) 
                   VALUES ('$nome', '$sobrenome', '$email', '$senha_md5', '$nivel', '$nome_da_foto_bd')";




    if (mysqli_query($conexao, $sql_insert)) {
        echo "<script>
                alert('Cadastro realizado com sucesso! Faça login para entrar.');
                window.location.href = 'login.php';
              </script>";
    } else {
        echo "<script>
                alert('Erro interno ao salvar os dados no banco de dados.');
                window.location.href = 'form_cad_usuario.php';
              </script>";
    }

} else {
    // Se o arquivo for acessado via URL direta
    header("Location: form_cad_usuario.php");
    exit();
}
?>