<!-- ======== ESTILO EXTRA PARA MEJOR DISEÑO ======== -->
<style>
    .card-custom {
        border-radius: 15px;
        padding: 25px;
        background: #ffffff;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        transition: .3s;
    }

    .card-custom:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 16px rgba(0,0,0,0.12);
    }

    .title-page {
        font-weight: 700;
        color: #363636;
    }

    .subtitle-page {
        color: #4a4a4a;
        margin-bottom: 25px;
    }

    .search-box {
        background: #f5f7fa;
        padding: 20px;
        border-radius: 12px;
        border: 1px solid #e5e5e5;
    }

    .pill {
        background: #3273dc;
        color: white;
        padding: 6px 15px;
        border-radius: 50px;
        font-size: 14px;
    }
</style>

<div class="container is-fluid mb-6">
    <h1 class="title title-page">Usuarios</h1>
    <h2 class="subtitle subtitle-page">Buscar usuario</h2>
</div>

<div class="container pb-6 pt-6">

    <?php
        require_once "./php/main.php";

        if(isset($_POST['modulo_buscador'])){
            require_once "./php/buscador.php";
        }

        if(!isset($_SESSION['busqueda_usuario']) && empty($_SESSION['busqueda_usuario'])){
    ?>

    <!-- ======== TARJETA DE BUSQUEDA ======== -->
    <div class="columns is-centered">
        <div class="column is-8">
            <div class="card-custom">
                <h3 class="title is-5 has-text-centered">Ingresa el nombre del usuario</h3>
                <form action="" method="POST" autocomplete="off">

                    <input type="hidden" name="modulo_buscador" value="usuario">

                    <div class="field is-grouped mt-5">
                        <p class="control is-expanded">
                            <input class="input is-rounded" 
                                   type="text" 
                                   name="txt_buscador" 
                                   placeholder="¿Qué estás buscando?"
                                   pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚñÑ ]{1,30}" 
                                   maxlength="30">
                        </p>
                        <p class="control">
                            <button class="button is-info is-rounded">Buscar</button>
                        </p>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <?php } else { ?>

    <!-- ======== TARJETA MOSTRANDO RESULTADO ======== -->
    <div class="columns is-centered">
        <div class="column is-8">
            <div class="card-custom has-text-centered">

                <p>Estás buscando:</p>
                <p class="pill mt-2">“<?php echo $_SESSION['busqueda_usuario']; ?>”</p>

                <form action="" method="POST" autocomplete="off" class="mt-5">
                    <input type="hidden" name="modulo_buscador" value="usuario"> 
                    <input type="hidden" name="eliminar_buscador" value="usuario">

                    <button type="submit" class="button is-danger is-rounded mt-3">
                        Eliminar búsqueda
                    </button>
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
