<style>
/* --- DISEÑO PERSONALIZADO --- */
.box-shadow {
    box-shadow: 0 4px 15px rgba(0,0,0,0.12);
    border-radius: 12px;
}
.section-title {
    font-weight: 700;
    font-size: 26px;
}
.section-subtitle {
    font-size: 18px;
    color: #4a4a4a;
}
.search-box {
    padding: 30px;
    border-radius: 15px;
    background: #ffffff;
    box-shadow: 0 3px 10px rgba(0,0,0,0.10);
}
</style>

<div class="container is-fluid mb-6">
    <h1 class="title section-title">Categorías</h1>
    <h2 class="subtitle section-subtitle">Buscar categoría</h2>
</div>

<div class="container pb-6 pt-6">
    <?php
        require_once "./php/main.php";

        if(isset($_POST['modulo_buscador'])){
            require_once "./php/buscador.php";
        }

        if(!isset($_SESSION['busqueda_categoria']) && empty($_SESSION['busqueda_categoria'])){
    ?>

    <!-- CAJA DE BÚSQUEDA -->
    <div class="columns is-centered">
        <div class="column is-8">
            <div class="search-box box-shadow">
                <form action="" method="POST" autocomplete="off">
                    <input type="hidden" name="modulo_buscador" value="categoria">

                    <div class="field is-grouped">
                        <p class="control is-expanded">
                            <input class="input is-rounded is-medium" 
                                   type="text" 
                                   name="txt_buscador" 
                                   placeholder="🔎 ¿Qué estás buscando?"
                                   pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚñÑ ]{1,30}" 
                                   maxlength="30">
                        </p>
                        <p class="control">
                            <button class="button is-info is-medium is-rounded">
                                Buscar
                            </button>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php } else { ?>

    <!-- MOSTRAR RESULTADOS DE BÚSQUEDA -->
    <div class="columns is-centered">
        <div class="column is-8">
            <div class="notification is-link is-light has-text-centered box-shadow" style="border-radius: 15px;">
                <form action="" method="POST" autocomplete="off">
                    <input type="hidden" name="modulo_buscador" value="categoria">
                    <input type="hidden" name="eliminar_buscador" value="categoria">
                    
                    <p style="font-size: 18px;">
                        Estas buscando <strong>“<?php echo $_SESSION['busqueda_categoria']; ?>”</strong>
                    </p>
                    
                    <br>
                    <button type="submit" class="button is-danger is-rounded">
                        Eliminar búsqueda
                    </button>
                </form>
            </div>
        </div>
    </div>

    <?php
            # Eliminar categoria #
            if(isset($_GET['category_id_del'])){
                require_once "./php/categoria_eliminar.php";
            }

            if(!isset($_GET['page'])){
                $pagina=1;
            }else{
                $pagina=(int) $_GET['page'];
                if($pagina<=1){
                    $pagina=1;
                }
            }

            $pagina=limpiar_cadena($pagina);
            $url="index.php?vista=category_search&page=";
            $registros=15;
            $busqueda=$_SESSION['busqueda_categoria'];

            # Paginador categoria #
            require_once "./php/categoria_lista.php";
        } 
    ?>
</div>
