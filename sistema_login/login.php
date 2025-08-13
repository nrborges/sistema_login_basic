<?php

include('conexao.php');

if (isset($_POST['email']) && isset($_POST['senha'])) {
    $email = $_POST['email'] ?? '';
    $senha_hash = $_POST['senha'] ?? '';


    $sql = "SELECT * FROM usuarios WHERE email = '$email'";
    $resultado = mysqli_query($conexao, $sql);

    if (mysqli_num_rows($resultado) > 0) {
        $usuario = mysqli_fetch_assoc($resultado);
        if (password_verify($senha_hash, $usuario['senha_hash'])) {
            header("Location: sistem-in.html");
            exit;
        } else {
            echo "Senha incorreta!";
        }
    } else {
        echo "Usuário não encontrado!";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tela de Login</title>

    <!-- Style -->
     <link rel="stylesheet" href="assets/style/style_login.css">
</head>
<body>
    <div>
        <form action="" method="POST">
            <h1>Login</h1>
            <input type="email" name="email" class="input_insert" placeholder="Email">

            <input type="password" name="senha" class="input_insert" placeholder="Senha">

            <input class="button" type="submit" name="submit" value="Entrar">
        </form>
    </div>
</body>
</html>