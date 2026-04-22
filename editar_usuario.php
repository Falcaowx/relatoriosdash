<?php
$id = $_POST['id'];
$usuario = $_POST['usuario'];
$senha = $_POST['senha'];

include("conexao.php");

if($senha == ""){
	
	$update_usuario = mysqli_query($conn, 
	"UPDATE usuarios SET usuario='$usuario' WHERE id='$id'");
	
}else{
	
	$senha_hash = password_hash($senha, PASSWORD_DEFAULT);
	
	$update_usuario = mysqli_query($conn, 
	"UPDATE usuarios SET usuario='$usuario', senha='$senha_hash' WHERE id='$id'");
	
}

if(mysqli_affected_rows($conn) == 1){
	//echo mysqli_affected_rows($conn);
	header('Location: listar_usuarios.php?process_usuario=true');
	
}else if(mysqli_affected_rows($conn) == 0){	
	//echo mysqli_affected_rows($conn);
	header('Location: listar_usuarios.php?process_usuario=true');
	
}else{
	header('Location: listar_usuarios.php?process_usuario=false');
}
?>