<?php
$id = $_POST['id'];

include("conexao.php");
	
$delete_usuario = mysqli_query($conn, 
"DELETE FROM usuarios WHERE id = '$id'");

if(mysqli_affected_rows($conn)){
	//echo mysqli_affected_rows($conn);
	header('Location: listar_usuarios.php?process_usuario=true');
}else{
	header('Location: listar_usuarios.php?process_usuario=false');
}
?>