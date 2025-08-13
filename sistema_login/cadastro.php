<?php
include('conexao.php');

if (isset($_POST['nome']) && isset($_POST['email']) && isset($_POST['senha'])) {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha_hash = password_hash($_POST['senha'], PASSWORD_DEFAULT);     

    $sql = "SELECT * FROM usuarios WHERE email = '$email'";
    $resultado = mysqli_query($conexao, $sql);

    if (mysqli_num_rows($resultado) > 0) {
        echo "E-mail já cadastrado!";
    } else {
        $sql = "INSERT INTO usuarios (nome, email, senha_hash) VALUES ('$nome', '$email', '$senha_hash')";
        if (mysqli_query($conexao, $sql)) {
            echo "<p>✅ Cadastro realizado com sucesso!</p>";
            echo '<p><a href="login.php">Clique aqui para fazer login</a></p>';
            exit; 
        } else {
            echo "Erro ao cadastrar: " . mysqli_error($conexao);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro</title>

    <!-- Style -->
     <link rel="stylesheet" href="assets/style/style_cadastro.css">
</head>
<body> 
    <div>
        <form action="" method="POST">
            <h1>Cadastro</h1>
            <input type="text" name="nome" class="input_insert" placeholder="Nome">

            <input type="text" name="email" class="input_insert" placeholder="Email">

            <input type="password" name="senha" class="input_insert" placeholder="Senha">

            <input class="button" type="submit" name="submit" value="Enviar">
        </form>
    </div>
</body>
</html>

