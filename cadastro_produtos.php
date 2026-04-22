<?php
$nome = $_POST['nome'];
$descricao = $_POST['descricao'];

include("conexao.php");

$insert_produto = mysqli_query($conn, "INSERT INTO PRODUTOS 
(nome,descricao) VALUES ('$nome','$descricaos');");

if(mysqli_insert_id($conn)){
	//echo mysqli_insert_id($conn);
	header('Location: dashboard.php?insert_produto=true');
}else{
	header('Location: dashboard.php?insert_produto=false');
}
?>


