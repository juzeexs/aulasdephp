<?php
// 1. Configuração e Definição de Variáveis
date_default_timezone_set('America/Sao_Paulo');
$arquivo_dados = 'registros.txt';
$mensagem_status = "";

// 2. Coleta e Validação dos Dados (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['salvar_registro'])) {
    $nome = filter_input(INPUT_POST, 'nome_usuario', FILTER_SANITIZE_SPECIAL_CHARS);
    $nota = filter_input(INPUT_POST, 'nota', FILTER_SANITIZE_NUMBER_INT);
    $data_coletada = filter_input(INPUT_POST, 'data_coletada', FILTER_SANITIZE_STRING);
    $data_envio = date('d/m/Y H:i:s');

    if ($nome && $nota && $data_coletada) {
        // 3. Armazenamento de Dados
        $linha = "{$data_envio} | {$nome} | {$nota} | {$data_coletada}" . PHP_EOL;
        
        if (file_put_contents($arquivo_dados, $linha, FILE_APPEND)) {
            $mensagem_status = "<p style='color: green;'>Registro salvo com sucesso!</p>";
        } else {
            $mensagem_status = "<p style='color: red;'>Erro ao salvar no arquivo.</p>";
        }
    } else {
        $mensagem_status = "<p style='color: orange;'>Por favor, preencha todos os campos corretamente.</p>";
    }
}

// 5. Leitura e Visualização (Função exibirDados)
function exibirDados($arquivo) {
    if (!file_exists($arquivo) || filesize($arquivo) == 0) {
        echo "<p>Nenhum registro encontrado.</p>";
        return;
    }

    $linhas = file($arquivo, FILE_IGNORE_NEW_LINES);
    echo "<table border='1' style='width:100%; border-collapse: collapse; margin-top: 20px;'>
            <tr>
                <th>Data Registro</th>
                <th>Usuário</th>
                <th>Nota</th>
                <th>Data Coleta</th>
            </tr>";
    
    foreach ($linhas as $linha) {
        $colunas = explode(' | ', $linha);
        echo "<tr>";
        foreach ($colunas as $coluna) {
            echo "<td style='padding: 8px; text-align: center;'>{$coluna}</td>";
        }
        echo "</tr>";
    }
    echo "</table>";
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Registros</title>
</head>
<body>
    <h2>Cadastro de Notas</h2>
    <?php echo $mensagem_status; ?>

    <form method="POST">
        <label>Data da Coleta:</label><br>
        <input type="date" name="data_coletada" required><br><br>

        <label>Nota (0-10):</label><br>
        <input type="number" name="nota" min="0" max="10" required><br><br>

        <label>Nome do Usuário:</label><br>
        <input type="text" name="nome_usuario" required><br><br>

        <button type="submit" name="salvar_registro">Salvar Registro</button>
        <button type="submit" name="mostrar_dados">Mostrar Todos os Dados Salvos</button>
    </form>

    <?php
    if (isset($_POST['mostrar_dados'])) {
        echo "<h3>Registros Armazenados</h3>";
        exibirDados($arquivo_dados);
    }
    ?>
</body>
</html>