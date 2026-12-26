<?php
// logout.php
session_start();      // Retoma a sessão atual
session_unset();      // Limpa as variáveis da sessão
session_destroy();    // Destrói a sessão no servidor

// Redireciona de volta para o login
header("Location: login.php");
exit();
?>