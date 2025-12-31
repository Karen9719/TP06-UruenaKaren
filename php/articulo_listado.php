<?php
    $ruta = '../';
    require('encabezado.php');
	require ('conexion.php');
	//codigo para traer datos de nombre de usuario y foto de la bd
	$nombreUsuario = "";
	$fotoUsuario = "";
	if(!empty($_GET['usu'])){
		$nombreUsuario = $_GET['usu'];
		
	}
	if(!empty($_GET['foto'])){
		$fotoUsuario = $_GET['foto'];
		
	}
	
?>
	<header class="w-100 bg-secondary d-flex justify-content-between align-items-center p-2 mb-4">
		<span class="text-white ms-3">Usuario</span>

		<section class="d-flex align-items-center me-3">
			<span class="text-white me-2"><?php echo $nombreUsuario; ?></span>
			<?php
			  
				if ($fotoUsuario != '') {
					// si el usuario tiene foto en la base de datos
				?>
					<img src="../img/usuarios/<?php echo $fotoUsuario; ?>" 
						 alt="Usuario" 
						 class="rounded-circle"
						 style="width:32px; height:32px; object-fit:cover;">
					<?php
				} else {
					// si no tiene foto cargada
					?>
					<img src="../img/usuarios/usuario_default.png" 
						 alt="Usuario" 
						 class="rounded-circle"
						 style="width:32px; height:32px; object-fit:cover;">
					<?php
				}
			?>
		</section>
	</header>

<?php	

	
?>

<main class="container">
    <section class="row">
        <form action="" method="get" class="p-5 d-flex justify-content-start align-items-center">
			<input type="hidden" name="usu" value="<?php echo $nombreUsuario; ?>"> 
			<input type="hidden" name="foto" value="<?php echo $fotoUsuario; ?>"> 

            <label for="categoria" class="form-label me-3">Filtrar por categoría:</label>
            <select id="categoria" name="categoria" class="form-select w-25 me-3">
                <option value="">Ninguna</option>
                <option value="Celulares">Celulares</option>
                <option value="Electrodomésticos">Electrodomésticos</option>
                <option value="Televisores">Televisores</option>
            </select>
            <input type="text" name="busqueda" placeholder="Buscar..." class="form-control w-25 me-3">
            <button type="submit" class="btn btn-primary">Buscar</button>
        </form>
    </section>
<?php
	$conexion = conectar();

	//capturar filtros
	$categoria = "";
	$busqueda  = "";

	if (!empty($_GET['categoria'])) {
		$categoria = $_GET['categoria'];
	}

	if (!empty($_GET['busqueda'])) {
		$busqueda = $_GET['busqueda'];
	}

	//armar consulta según filtros

	//sin filtros
	if ($categoria == "" && $busqueda == "") {
		$consulta = "SELECT nombre, categoria, precio, foto FROM articulo";
		$sentencia = mysqli_prepare($conexion, $consulta);
	}

	//solo categoría
	elseif ($categoria != "" && $busqueda == "") {
		$consulta = "SELECT nombre, categoria, precio, foto FROM articulo
					 WHERE categoria = ?";
		$sentencia = mysqli_prepare($conexion, $consulta);
		mysqli_stmt_bind_param($sentencia, "s", $categoria);
	}

	//solo búsqueda por nombre
	elseif ($categoria == "" && $busqueda != "") {
		$consulta = "SELECT nombre, categoria, precio, foto FROM articulo
					 WHERE nombre LIKE ?";//LIKE permite buscar un texto aunque no coincida exactamente, sino que contenga una parte del texto que escribio el usuario, ej 'tel', sale telefono, televisor
		$buscado = "%".$busqueda."%"; // % es un comodin, cualquier cosa antes o cualquier cosa despues
		$sentencia = mysqli_prepare($conexion, $consulta);
		mysqli_stmt_bind_param($sentencia, "s", $buscado);
	}

	//categoría + nombre
	else {
		$consulta = "SELECT nombre, categoria, precio, foto FROM articulo
					 WHERE categoria = ? AND nombre LIKE ?";
		$buscado = "%".$busqueda."%";
		$sentencia = mysqli_prepare($conexion, $consulta);
		mysqli_stmt_bind_param($sentencia, "ss", $categoria, $buscado);
	}

	mysqli_stmt_execute($sentencia);//ejecuta la consulta preparada anteriormente, le pide a mysql que procese el SELECT, ir a la base de datos y traer las filas que coinciden con la consulta (aun no da valores, solo los ejecuta)
	mysqli_stmt_bind_result($sentencia, $nombre, $categoria, $precio, $foto);//indica donde guardar los datos que mysql devuelve
	mysqli_stmt_fetch($sentencia);//avanza a la primera fila del resultado y copia los valores en las variables anteriores, en este caso como hay mas de una fila usamos do-while mas abajo para mostrar los resultados
?>

    <section>
        <article class="row text-center">
            <section class="d-flex justify-content-center pt-3">
                <table class="table table-bordered table-hover table-striped w-auto">
                    <caption class="caption-top text-center bg-dark text-white">Listado de articulos</caption>
                    <tr>
                        <th class="bg-secondary text-white">Foto</th>
                        <th class="bg-secondary text-white">Producto</th>
                        <th class="bg-secondary text-white">Categoria</th>
                        <th class="bg-secondary text-white">Precio</th>
                    </tr>
                    
                    <?php
						
                        if(!empty($nombre)){
							do{
								?>
								<tr>
									<th class="bg-secondary text-white">	
									<?php
										
										if ($foto != '') {
											// si el articulo tiene foto en la base de datos
										?>
											<img src="../img/articulos/<?php echo $foto;?>" 
												 alt="articulo" 
												 style="width:64px; height:64px; object-fit:cover;">
											<?php
										} else {
											// si no tiene foto cargada
											?>
											<img src="../img/articulos/sin_imagen.png" 
												 alt="articulo" 
												 style="width:64px; height:64px; object-fit:cover;">
											<?php
										}
									?></th>
									<th class="bg-secondary text-white"><?php echo $nombre ?></th>
									<th class="bg-secondary text-white"><?php echo $categoria ?></th>
									<th class="bg-secondary text-white"><?php echo $precio ?></th>
								</tr>
							<?php	
							}while(mysqli_stmt_fetch($sentencia));
							desconectar($conexion);
						}
                    ?>
                </table>
            </section>
        </article>
    </section>
</main>

<?php
    require("pie.php");
?>