<style>
/* ====== ESTILOS GENERALES ====== */
body {
    background: #f2f4f8;
    font-family: "Segoe UI", sans-serif;
}

/* Contenedor principal */
.form-card {
    background: #ffffff;
    padding: 30px;
    margin: 20px auto;
    border-radius: 15px;
    max-width: 950px;
    box-shadow: 0px 4px 16px rgba(0,0,0,0.1);
}

/* Títulos */
.title {
    font-size: 32px;
    font-weight: 700;
    color: #363636;
}

.subtitle {
    font-size: 20px;
    margin-bottom: 15px;
    color: #4a4a4a;
}

/* Inputs */
.input {
    border-radius: 8px !important;
    border: 1px solid #d0d0d0 !important;
    height: 42px;
    transition: 0.3s;
}

.input:focus {
    border-color: #3273dc !important;
    box-shadow: 0px 0px 6px rgba(50,115,220,0.3);
}

/* Select */
.select select {
    border-radius: 8px;
    border: 1px solid #d0d0d0;
    height: 42px;
}

.select select:focus {
    border-color: #3273dc !important;
    box-shadow: 0px 0px 6px rgba(50,115,220,0.3);
}

/* File input */
.file {
    margin-top: 5px;
}

.file-cta {
    background: #3273dc !important;
    color: white !important;
    border-radius: 8px !important;
}

.file-name {
    font-size: 13px;
    color: #555;
}

/* Botón */
.button.is-info {
    padding: 12px 28px;
    font-size: 16px;
    font-weight: 600;
    background: #3273dc;
    border-radius: 10px;
}

.button.is-info:hover {
    background: #275bb5;
}

/* Etiquetas */
label {
    font-weight: 600;
}

/* Espaciado entre columnas */
.columns {
    margin-bottom: 15px;
}

</style>

<div class="container is-fluid mb-6">
	<h1 class="title">Productos</h1>
	<h2 class="subtitle">Nuevo producto</h2>
</div>

<div class="container pb-6 pt-6 form-card">
	<?php
		require_once "./php/main.php";
	?>

	<div class="form-rest mb-6 mt-6"></div>

	<form action="./php/producto_guardar.php" method="POST" class="FormularioAjax" autocomplete="off" enctype="multipart/form-data" >
		<div class="columns">
		  	<div class="column">
		    	<div class="control">
					<label>Código de barra</label>
				  	<input class="input" type="text" name="producto_codigo" pattern="[a-zA-Z0-9- ]{1,70}" maxlength="70" required >
				</div>
		  	</div>
		  	<div class="column">
		    	<div class="control">
					<label>Nombre</label>
				  	<input class="input" type="text" name="producto_nombre" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚñÑ().,$#\-\/ ]{1,70}" maxlength="70" required >
				</div>
		  	</div>
		</div>

		<div class="columns">
		  	<div class="column">
		    	<div class="control">
					<label>Precio</label>
				  	<input class="input" type="text" name="producto_precio" pattern="[0-9.]{1,25}" maxlength="25" required >
				</div>
		  	</div>
		  	<div class="column">
		    	<div class="control">
					<label>Stock</label>
				  	<input class="input" type="text" name="producto_stock" pattern="[0-9]{1,25}" maxlength="25" required >
				</div>
		  	</div>
		  	<div class="column">
				<label>Categoría</label><br>
		    	<div class="select is-rounded">
				  	<select name="producto_categoria" >
				    	<option value="" selected="" >Seleccione una opción</option>
				    	<?php
    						$categorias=conexion();
    						$categorias=$categorias->query("SELECT * FROM categoria");
    						if($categorias->rowCount()>0){
    							$categorias=$categorias->fetchAll();
    							foreach($categorias as $row){
    								echo '<option value="'.$row['categoria_id'].'" >'.$row['categoria_nombre'].'</option>';
				    			}
				   			}
				   			$categorias=null;
				    	?>
				  	</select>
				</div>
		  	</div>
		</div>

		<div class="columns">
			<div class="column">
				<label>Foto o imagen del producto</label><br>
				<div class="file is-small has-name">
				  	<label class="file-label">
				    	<input class="file-input" type="file" name="producto_foto" accept=".jpg, .png, .jpeg" >
				    	<span class="file-cta">
				      		<span class="file-label">Imagen</span>
				    	</span>
				    	<span class="file-name">JPG, JPEG, PNG. (MAX 3MB)</span>
				  	</label>
				</div>
			</div>
		</div>

		<p class="has-text-centered">
			<button type="submit" class="button is-info is-rounded">Guardar</button>
		</p>
	</form>
</div>
