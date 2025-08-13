<?php
$servidor = "localhost";
$usuario = "root"; 
$senha = "Nohby887069.";
$banco = "sistema_login_basico";

$conexao = mysqli_connect($servidor, $usuario, $senha, $banco);

if (!$conexao) {
    die("Falha na conexão: " . mysqli_connect_error());
}
?>
