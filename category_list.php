<div class="container is-fluid mb-6">
    <h1 class="title has-text-info-dark">Categorías</h1>
    <h2 class="subtitle has-text-grey">Lista de categoría</h2>
</div>

<style>
/* Tarjeta general */
.box-custom {
    background: #ffffff;
    border-radius: 12px;
    padding: 25px;
    box-shadow: 0 4px 18px rgba(0,0,0,0.08);
    transition: 0.3s ease-in-out;
}
.box-custom:hover {
    box-shadow: 0 6px 22px rgba(0,0,0,0.12);
}

/* Tabla */
.table-custom {
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 3px 16px rgba(0,0,0,0.06);
}
.table thead {
    background: #00b6ff;
    color: white;
}
.table td, .table th {
    vertical-align: middle !important;
}

/* Botones */
.button.is-rounded {
    border-radius: 25px;
}

/* Encabezado del módulo */
.section-header {
    background: linear-gradient(90deg, #00c4ff, #008cff);
    padding: 18px;
    border-radius: 12px;
    color: #fff;
    text-align: center;
    margin-bottom: 20px;
    font-size: 1.2rem;
}
</style>

<div class="container pb-6 pt-6">

    <div class="box-custom">

        <?php
            require_once "./php/main.php";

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
            $url="index.php?vista=category_list&page="; /* <== */
            $registros=15;
            $busqueda="";

            echo '<div class="section-header">Listado de Categorías Registradas</div>';

            # Paginador categoria #
            require_once "./php/categoria_lista.php";
        ?>

    </div>

</div>
