<?php
$arquivo = "exemplo.txt";
$conteudo = "Olá bem vindo a matrix!";

$handle = fopen($arquivo, "w");

if($handle){
    fwrite($handle, $conteudo);
    fclose($handle);
    echo "Arquivo criado e escrito com sucesso!";
} else {
    echo "Erro ao criar o arquivo.";
}

?>
