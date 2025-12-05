<!-- ====== DISEÑO EXTRA ====== -->
<style>
/* Tarjeta contenedora */
.card-container {
    background: #ffffff;
    padding: 30px;
    border-radius: 14px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    transition: .3s;
}
.card-container:hover {
    box-shadow: 0 8px 26px rgba(0,0,0,0.12);
}

/* Inputs */
.input {
    border-radius: 10px !important;
    height: 2.7em;
    box-shadow: none !important;
}

/* Botones */
.button {
    padding-left: 25px !important;
    padding-right: 25px !important;
    border-radius: 30px !important;
}

/* Texto */
.title { font-weight: 800; }
.subtitle { color: #6a6a6a; }

/* Espaciado */
.pb-6 { padding-bottom: 3rem !important; }
.pt-6 { padding-top: 3rem !important; }
.mb-6 { margin-bottom: 3rem !important; }
.mt-6 { margin-top: 3rem !important; }
</style>


<!-- ====== CONTENIDO ORIGINAL + DISEÑO ====== -->
<?php
	require_once "./php/main.php";

    $id = (isset($_GET['user_id_up'])) ? $_GET['user_id_up'] : 0;
    $id=limpiar_cadena($id);
?>
<div class="container is-fluid mb-6">
	<?php if($id==$_SESSION['id']){ ?>
		<h1 class="title">Mi cuenta</h1>
		<h2 class="subtitle">Actualizar datos de cuenta</h2>
	<?php }else{ ?>
		<h1 class="title">Usuarios</h1>
		<h2 class="subtitle">Actualizar usuario</h2>
	<?php } ?>
</div>

<div class="container pb-6 pt-6">
	<?php
		include "./inc/btn_back.php";

        /*== Verificando usuario ==*/
    	$check_usuario=conexion();
    	$check_usuario=$check_usuario->query("SELECT * FROM usuario WHERE usuario_id='$id'");

        if($check_usuario->rowCount()>0){
        	$datos=$check_usuario->fetch();
	?>

	<div class="form-rest mb-6 mt-6"></div>

	<div class="card-container">
	<form action="./php/usuario_actualizar.php" method="POST" class="FormularioAjax" autocomplete="off">

		<input type="hidden" name="usuario_id" value="<?php echo $datos['usuario_id']; ?>" required >
		
		<div class="columns">
		  	<div class="column">
		    	<div class="control">
					<label><strong>Nombres</strong></label>
				  	<input class="input" type="text" name="usuario_nombre" pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ ]{3,40}" maxlength="40" required value="<?php echo $datos['usuario_nombre']; ?>">
				</div>
		  	</div>
		  	<div class="column">
		    	<div class="control">
					<label><strong>Apellidos</strong></label>
				  	<input class="input" type="text" name="usuario_apellido" pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ ]{3,40}" maxlength="40" required value="<?php echo $datos['usuario_apellido']; ?>">
				</div>
		  	</div>
		</div>

		<div class="columns">
		  	<div class="column">
		    	<div class="control">
					<label><strong>Usuario</strong></label>
				  	<input class="input" type="text" name="usuario_usuario" pattern="[a-zA-Z0-9]{4,20}" maxlength="20" required value="<?php echo $datos['usuario_usuario']; ?>">
				</div>
		  	</div>
		  	<div class="column">
		    	<div class="control">
					<label><strong>Email</strong></label>
				  	<input class="input" type="email" name="usuario_email" maxlength="70" value="<?php echo $datos['usuario_email']; ?>">
				</div>
		  	</div>
		</div>

		<br>
		<p class="has-text-centered">
			Si deseas actualizar la clave, llena los dos campos siguientes.  
			Si no, déjalos vacíos.
		</p>

		<div class="columns mt-4">
			<div class="column">
		    	<div class="control">
					<label><strong>Nueva clave</strong></label>
				  	<input class="input" type="password" name="usuario_clave_1" pattern="[a-zA-Z0-9$@.-]{7,100}" maxlength="100">
				</div>
		  	</div>
		  	<div class="column">
		    	<div class="control">
					<label><strong>Repetir clave</strong></label>
				  	<input class="input" type="password" name="usuario_clave_2" pattern="[a-zA-Z0-9$@.-]{7,100}" maxlength="100">
				</div>
		  	</div>
		</div>

		<br><br>
		<p class="has-text-centered">
			Para guardar los cambios ingresa tu usuario y clave de administrador.
		</p>

		<div class="columns mt-4">
		  	<div class="column">
		    	<div class="control">
					<label><strong>Usuario administrador</strong></label>
				  	<input class="input" type="text" name="administrador_usuario" pattern="[a-zA-Z0-9]{4,20}" maxlength="20" required>
				</div>
		  	</div>
		  	<div class="column">
		    	<div class="control">
					<label><strong>Clave administrador</strong></label>
				  	<input class="input" type="password" name="administrador_clave" pattern="[a-zA-Z0-9$@.-]{7,100}" maxlength="100" required>
				</div>
		  	</div>
		</div>

		<p class="has-text-centered mt-5">
			<button type="submit" class="button is-success is-rounded">Actualizar</button>
		</p>

	</form>
	</div>

	<?php 
		}else{
			include "./inc/error_alert.php";
		}
		$check_usuario=null;
	?>
</div>
