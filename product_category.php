<style>
    /* ==== ESTILO ADICIONAL ==== */

    .category-card{
        margin-bottom: 10px;
        transition: 0.25s;
    }
    .category-card:hover{
        transform: translateX(5px);
        background: #eef6ff;
    }

    .product-box{
        padding: 20px;
        border-radius: 12px;
        background: white;
        box-shadow: 0 4px 10px rgba(0,0,0,0.09);
        margin-bottom: 25px;
    }

    .title-divider{
        width: 100px;
        height: 3px;
        background: #3273dc;
        margin: 10px auto 25px auto;
    }

    .scroll-categories{
        max-height: 450px;
        overflow-y: auto;
        padding-right: 8px;
    }
</style>

<div class="container is-fluid mb-6">
    <h1 class="title">Productos</h1>
    <h2 class="subtitle">Lista de productos por categoría</h2>
</div>

<div class="container pb-6 pt-6">

    <?php require_once "./php/main.php"; ?>

    <div class="columns">

        <!-- ====================== COLUMNA IZQUIERDA ====================== -->
        <div class="column is-one-third">
            <div class="product-box">

                <h2 class="title is-4 has-text-centered">Categorías</h2>
                <div class="title-divider"></div>

                <div class="scroll-categories">
                    <?php
                        $categorias=conexion();
                        $categorias=$categorias->query("SELECT * FROM categoria");

                        if($categorias->rowCount()>0){
                            $categorias=$categorias->fetchAll();
                            foreach($categorias as $row){
                                echo '
                                <a href="index.php?vista=product_category&category_id='.$row['categoria_id'].'" 
                                    class="button is-link is-light is-fullwidth category-card">
                                    '.$row['categoria_nombre'].'
                                </a>';
                            }
                        }else{
                            echo '<p class="has-text-centered has-text-grey">No hay categorías registradas</p>';
                        }
                        $categorias=null;
                    ?>
                </div>
            </div>
        </div>

        <!-- ====================== COLUMNA DERECHA ====================== -->
        <div class="column">

            <div class="product-box">
            <?php
                $categoria_id = (isset($_GET['category_id'])) ? $_GET['category_id'] : 0;

                /*== Verificando categoria ==*/
                $check_categoria=conexion();
                $check_categoria=$check_categoria->query("SELECT * FROM categoria WHERE categoria_id='$categoria_id'");

                if($check_categoria->rowCount()>0){

                    $check_categoria=$check_categoria->fetch();

                    echo '
                        <h2 class="title has-text-centered">'.$check_categoria['categoria_nombre'].'</h2>
                        <p class="has-text-centered pb-6 has-text-grey">'.$check_categoria['categoria_ubicacion'].'</p>
                        <div class="title-divider"></div>
                    ';

                    require_once "./php/main.php";

                    # Eliminar producto #
                    if(isset($_GET['product_id_del'])){
                        require_once "./php/producto_eliminar.php";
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
                    $url="index.php?vista=product_category&category_id=$categoria_id&page=";
                    $registros=15;
                    $busqueda="";

                    # Paginador producto #
                    require_once "./php/producto_lista.php";

                }else{
                    echo '
                        <h2 class="has-text-centered title">Seleccione una categoría para empezar</h2>
                        <p class="has-text-centered has-text-grey">Elija una categoría del panel izquierdo.</p>
                    ';
                }
                $check_categoria=null;
            ?>
            </div>

        </div>
    </div>
</div>
