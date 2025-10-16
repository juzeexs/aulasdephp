<?php

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = htmlspecialchars($_POST['nome']);
    $email = htmlspecialchars($_POST['email']);
    if (!empty($nome) && !empty($email)) {
        echo "Bem vindo $nome";
        echo '<h2> dados do usuario</h2>';
        echo "<p>Nome: $nome</p>";
        echo "<p>Email: $email</p>";
    }

    if ($nome == 'admin' && $email == 'admin@admin.com.br') {
        echo '<h3> Bem vindo Admin</h3>';
    }
    echo "Bem vindo $nome, seu email é $email";
} elseif ($nome == 'aluno' && $email == 'aluno@aluno.com.br') {
    echo '<h3> Bem vindo Aluno</h3>';
} else {
    echo 'Formulário não enviado';
}


?>