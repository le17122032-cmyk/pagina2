<div class="container is-fluid mb-6">
    <h1 class="title has-text-centered">Usuarios</h1>
    <h2 class="subtitle has-text-centered">Lista de usuarios</h2>
</div>

<div class="container pb-6 pt-6">  

    <div class="card" style="border-radius:18px; box-shadow:0 4px 15px rgba(0,0,0,.12);">
        <div class="card-content">

            <?php
                require_once "./php/main.php";

                # Eliminar usuario #
                if(isset($_GET['user_id_del'])){
                    echo '<div class="notification is-danger is-light has-text-centered mb-4" style="border-radius:12px">';
                    require_once "./php/usuario_eliminar.php";
                    echo '</div>';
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
                $url="index.php?vista=user_list&page=";
                $registros=15;
                $busqueda="";

                echo '<div class="box" style="border-radius:15px;">';
                require_once "./php/usuario_lista.php";
                echo '</div>';
            ?>

        </div>
    </div>

</div>
