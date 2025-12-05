<!-- ==================== LOGIN DISEÑO MODERNO ==================== -->

<style>
    body {
        background: linear-gradient(135deg, #4c6ef5, #15aabf);
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        font-family: "Segoe UI", sans-serif;
    }

    .login-container {
        width: 100%;
        max-width: 380px;
        padding: 20px;
    }

    .login-box {
        background: white;
        padding: 35px 30px;
        border-radius: 18px;
        box-shadow: 0px 10px 25px rgba(0, 0, 0, 0.2);
        animation: fadeIn .8s ease;
    }

    .login-box h5 {
        font-weight: 700;
        letter-spacing: 1px;
        color: #364fc7;
    }

    .input {
        border-radius: 10px !important;
        border: 1px solid #b7d0f7 !important;
        transition: .25s;
    }

    .input:focus {
        border-color: #4c6ef5 !important;
        box-shadow: 0 0 10px rgba(76,110,245,.3) !important;
    }

    .button.is-info {
        width: 100%;
        height: 45px;
        font-size: 1rem;
        font-weight: bold;
        border-radius: 12px;
        background: linear-gradient(135deg, #4c6ef5, #228be6);
        transition: .3s;
    }

    .button.is-info:hover {
        transform: translateY(-2px);
        box-shadow: 0px 10px 20px rgba(0,0,0,0.2);
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to   { opacity: 1; transform: translateY(0); }
    }
</style>

<div class="login-container">

    <form class="login-box" action="" method="POST" autocomplete="off">

        <h5 class="title is-5 has-text-centered is-uppercase">
            Sistema de Inventario
        </h5>

        <div class="field mt-5">
            <label class="label">Usuario</label>
            <div class="control">
                <input class="input" type="text" 
                       name="login_usuario" 
                       pattern="[a-zA-Z0-9]{4,20}" 
                       maxlength="20" 
                       required>
            </div>
        </div>

        <div class="field">
            <label class="label">Clave</label>
            <div class="control">
                <input class="input" type="password" 
                       name="login_clave" 
                       pattern="[a-zA-Z0-9$@.-]{7,100}" 
                       maxlength="100" 
                       required>
            </div>
        </div>

        <p class="has-text-centered mb-4 mt-4">
            <button type="submit" class="button is-info is-rounded">
                Iniciar sesión
            </button>
        </p>

        <?php
            if(isset($_POST['login_usuario']) && isset($_POST['login_clave'])){
                require_once "./php/main.php";
                require_once "./php/iniciar_sesion.php";
            }
        ?>
    </form>

</div>
