<!-- ====== DISEÑO EXTRA ====== -->
<style>
/* Tarjeta contenedora */
.card-container {
    background: #ffffff;
    padding: 25px;
    border-radius: 14px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    transition: .3s;
}

.card-container:hover {
    box-shadow: 0 6px 22px rgba(0,0,0,0.12);
}

/* Botones */
.button.is-info, 
.button.is-danger {
    border-radius: 30px;
    padding-left: 25px !important;
    padding-right: 25px !important;
}

/* Input search */
.input.is-rounded {
    border-radius: 30px !important;
    height: 2.8em;
}

/* Títulos */
.title {
    font-weight: 700;
}

.subtitle {
    color: #5a5a5a;
}

/* Espaciado */
.pb-6 { padding-bottom: 3rem !important; }
.pt-6 { padding-top: 3rem !important; }
.mt-6 { margin-top: 3rem !important; }
.mb-6 { margin-bottom: 3rem !important; }

</style>



<!-- ====== CONTENIDO ORIGINAL + DISEÑO ====== -->

<div class="container is-fluid mb-6">
    <h1 class="title">Usuarios</h1>
    <h2 class="subtitle">Buscar usuario</h2>
</div>

<div class="container pb-6 pt-6">
    <?php
        require_once "./php/main.php";

        if(isset($_POST['modulo_buscador'])){
            require_once "./php/buscador.php";
        }

        if(!isset($_SESSION['busqueda_usuario']) && empty($_SESSION['busqueda_usuario'])){
    ?>

    <div class="columns">
        <div class="column">
            <div class="card-container">
                <form action="" method="POST" autocomplete="off">
                    <input type="hidden" name="modulo_buscador" value="usuario">

                    <div class="field is-grouped">
                        <p class="control is-expanded">
                            <input class="input is-rounded" 
                                   type="text" 
                                   name="txt_buscador" 
                                   placeholder="¿Qué estás buscando?"
                                   pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚñÑ ]{1,30}" 
                                   maxlength="30">
                        </p>
                        <p class="control">
                            <button class="button is-info" type="submit">Buscar</button>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php }else{ ?>

    <div class="columns">
        <div class="column">
            <div class="card-container has-text-centered">
                <form class="mt-6 mb-6" action="" method="POST" autocomplete="off">

                    <input type="hidden" name="modulo_buscador" value="usuario"> 
                    <input type="hidden" name="eliminar_buscador" value="usuario">

                    <p>Estás buscando <strong>“<?php echo $_SESSION['busqueda_usuario']; ?>”</strong></p>
                    <br>

                    <button type="submit" class="button is-danger">Eliminar búsqueda</button>
                </form>
            </div>
        </div>
    </div>

    <?php
            # Eliminar usuario #
            if(isset($_GET['user_id_del'])){
                require_once "./php/usuario_eliminar.php";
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
            $url="index.php?vista=user_search&page=";
            $registros=15;
            $busqueda=$_SESSION['busqueda_usuario'];

            # Paginador usuario #
            require_once "./php/usuario_lista.php";
        } 
    ?>
</div>
