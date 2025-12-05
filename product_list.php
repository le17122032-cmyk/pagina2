<div class="container is-fluid mb-6">
    <h1 class="title">Productos</h1>
    <h2 class="subtitle">Lista de productos</h2>
</div>

<div class="container pb-6 pt-6 box" style="border-radius:15px; background:white;">

    <?php
        require_once "./php/main.php";

        # Eliminar producto #
        if(isset($_GET['product_id_del'])){
            echo '<div class="notification is-danger is-light">
                    <button class="delete"></button>';
            require_once "./php/producto_eliminar.php";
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

        $categoria_id = (isset($_GET['category_id'])) ? $_GET['category_id'] : 0;

        $pagina=limpiar_cadena($pagina);
        $url="index.php?vista=product_list&page="; 
        $registros=15;
        $busqueda="";

        # Paginador producto #
        require_once "./php/producto_lista.php";
    ?>

</div>

<style>
    .product-table thead {
        background: #3273dc;
        color: white;
    }
    .product-table th, .product-table td {
        vertical-align: middle !important;
        text-align: center;
    }
    .product-img {
        width: 55px;
        height: 55px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid #ddd;
    }
    .table-container {
        overflow-x: auto;
    }
</style>
