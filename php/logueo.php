<?php

	require_once'conexion.php';

	if (!empty($_POST['username']) && !empty($_POST['password'])){ 

		$conexion = conectar();
		if($conexion){
			$usuario = $_POST['username'];
			$clave = sha1($_POST['password']);
			$consulta = 'SELECT usuario, pass, foto FROM usuario WHERE usuario = ? AND pass = ? ';
			$sentencia = mysqli_prepare ($conexion, $consulta);//preparo la consulta
			mysqli_stmt_bind_param($sentencia, 'ss', $usuario, $clave);//vincular variables de entrada, agrega variables a una sentencia preparada
			$q=mysqli_stmt_execute ($sentencia); //tengo las respuestas
			mysqli_stmt_bind_result($sentencia, $usu, $cla, $fotoBD);
			mysqli_stmt_fetch($sentencia);
			if($usu == $usuario && $cla == $clave){
				header('refresh:2;url=articulo_listado.php?usu='.$usu .'&'.'cla='.$cla .'&'.'foto='.$fotoBD);
			}else{
				echo "<p>logeo incorrecto </p>";
				header('refresh:3;url=../index.php');
			}
			desconectar($conexion);
		}
	}else{
		header('refresh:3;url=../index.php');
	}

?>