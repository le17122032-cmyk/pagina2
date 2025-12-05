<!-- Encabezado con estilo -->
<div class="container is-fluid mb-6">
    <section class="hero is-link is-bold">
        <div class="hero-body">
            <p class="title">
                Gestión de Usuarios
            </p>
            <p class="subtitle">
                Registrar nuevo usuario
            </p>
        </div>
    </section>
</div>

<!-- Contenedor principal -->
<div class="container pb-6 pt-6">
    
    <div class="form-rest mb-6 mt-6"></div>

    <!-- Tarjeta elegante -->
    <div class="card shadow-card">
        <header class="card-header">
            <p class="card-header-title">
                Información del usuario
            </p>
        </header>

        <div class="card-content">
            <form action="./php/usuario_guardar.php" method="POST" class="FormularioAjax" autocomplete="off">

                <!-- Nombres y Apellidos -->
                <div class="columns">
                    <div class="column">
                        <label class="label">Nombres</label>
                        <div class="control has-icons-left">
                            <input class="input is-rounded" type="text" name="usuario_nombre" 
                                   pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ ]{3,40}" maxlength="40" required>
                            <span class="icon is-small is-left">
                                <i class="fas fa-user"></i>
                            </span>
                        </div>
                    </div>

                    <div class="column">
                        <label class="label">Apellidos</label>
                        <div class="control has-icons-left">
                            <input class="input is-rounded" type="text" name="usuario_apellido" 
                                   pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ ]{3,40}" maxlength="40" required>
                            <span class="icon is-small is-left">
                                <i class="fas fa-user-tag"></i>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Usuario y Email -->
                <div class="columns">
                    <div class="column">
                        <label class="label">Usuario</label>
                        <div class="control has-icons-left">
                            <input class="input is-rounded" type="text" name="usuario_usuario" 
                                   pattern="[a-zA-Z0-9]{4,20}" maxlength="20" required>
                            <span class="icon is-small is-left">
                                <i class="fas fa-id-card"></i>
                            </span>
                        </div>
                    </div>

                    <div class="column">
                        <label class="label">Email</label>
                        <div class="control has-icons-left">
                            <input class="input is-rounded" type="email" name="usuario_email" maxlength="70">
                            <span class="icon is-small is-left">
