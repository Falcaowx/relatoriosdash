<?php
$usuario = $_POST['usuario'];
$senha = $_POST['senha'];

include("conexao.php");

$senha_hash = password_hash($senha, PASSWORD_DEFAULT);

$insert_usuario = mysqli_query($conn, "INSERT INTO USUARIOS 
(usuario,senha) VALUES ('$usuario','$senha_hash');");

if(mysqli_insert_id($conn)){
	//echo mysqli_insert_id($conn);
	header('Location: dashboard.php?insert_usuario=true');
}else{
	header('Location: dashboard.php?insert_usuario=false');
}
?>


