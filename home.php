<div class="container is-fluid">
    
    <!-- Título principal -->
    <section class="hero is-primary is-bold">
        <div class="hero-body">
            <p class="title">
                Panel Principal
            </p>
            <p class="subtitle">
                ¡Bienvenido <?php echo $_SESSION['nombre']." ".$_SESSION['apellido']; ?>!
            </p>
        </div>
    </section>

    <!-- Información general -->
    <section class="section">
        <h2 class="title is-4">Información General</h2>
        <p>
            En este panel encontrarás una visión general del sistema, acceso rápido a las funciones más utilizadas  
            y un resumen de la actividad reciente. Si necesitas ayuda, puedes dirigirte al área de soporte 
            o revisar los manuales dentro del menú.
        </p>
    </section>

    <!-- Dashboard de estadísticas -->
    <section class="section">
        <h2 class="title is-4">Estadísticas del Sistema</h2>
        <div class="columns is-multiline">

            <!-- Usuarios -->
            <div class="column is-one-quarter">
                <div class="box has-text-centered">
                    <h3 class="title is-5">Usuarios Registrados</h3>
                    <p class="title is-2 has-text-primary">154</p>
                    <p class="subtitle is-6">Última actualización: hoy</p>
                </div>
            </div>

            <!-- Inventario -->
            <div class="column is-one-quarter">
                <div class="box has-text-centered">
                    <h3 class="title is-5">Artículos en Inventario</h3>
                    <p class="title is-2 has-text-info">842</p>
                    <p class="subtitle is-6">Incluye productos nuevos</p>
                </div>
            </div>

            <!-- Reportes -->
            <div class="column is-one-quarter">
                <div class="box has-text-centered">
                    <h3 class="title is-5">Reportes Generados</h3>
                    <p class="title is-2 has-text-warning">27</p>
                    <p class="subtitle is-6">Este mes</p>
                </div>
            </div>

            <!-- Notificaciones -->
            <div class="column is-one-quarter">
                <div class="box has-text-centered">
                    <h3 class="title is-5">Notificaciones</h3>
                    <p class="title is-2 has-text-danger">3</p>
                    <p class="subtitle is-6">Pendientes por revisar</p>
                </div>
            </div>

        </div>
    </section>

    <!-- Accesos rápidos con diseño -->
    <section class="section">
        <h2 class="title is-4">Accesos Rápidos</h2>

        <div class="columns">
            <div class="column">
                <a href="perfil.php">
                    <div class="card hover-shadow">
                        <header class="card-header has-background-link">
                            <p class="card-header-title has-text-white">Mi Perfil</p>
                        </header>
                        <div class="card-content">
                            <p>Actualiza tus datos personales, contraseña y preferencias del sistema.</p>
                        </div>
                    </div>
                </a>
            </div>

            <div class="column">
                <a href="inventario.php">
                    <div class="card hover-shadow">
                        <header class="card-header has-background-info">
                            <p class="card-header-title has-text-white">Inventario</p>
                        </header>
                        <div class="card-content">
                            <p>Consulta, agrega y edita artículos del inventario.</p>
                        </div>
                    </div>
                </a>
            </div>

            <div class="column">
                <a href="usuarios.php">
                    <div class="card hover-shadow">
                        <header class="card-header has-background-primary">
                            <p class="card-header-title has-text-white">Usuarios</p>
                        </header>
                        <div class="card-content">
                            <p>Administra a todos los usuarios registrados en el sistema.</p>
                        </div>
                    </div>
                </a>
            </div>

            <div class="column">
                <a href="reportes.php">
                    <div class="card hover-shadow">
                        <header class="card-header has-background-warning">
                            <p class="card-header-title has-text-white">Reportes</p>
                        </header>
                        <div class="card-content">
                            <p>Genera reportes personalizados y consulta el historial.</p>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <!-- Actividad reciente -->
    <section class="section">
        <h2 class="title is-4">Actividad Reciente</h2>

        <table class="table is-fullwidth is-striped">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Actividad</th>
                    <th>Usuario</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>04/12/2025</td>
                    <td>Actualizó el inventario</td>
                    <td>Administrador</td>
                    <td><span class="tag is-success">Completado</span></td>
                </tr>

                <tr>
                    <td>03/12/2025</td>
                    <td>Creó un nuevo usuario</td>
                    <td>Administrador</td>
                    <td><span class="tag is-info">Procesado</span></td>
                </tr>

                <tr>
                    <td>03/12/2025</td>
                    <td>Intento de acceso fallido</td>
                    <td>Desconocido</td>
                    <td><span class="tag is-danger">Alerta</span></td>
                </tr>
            </tbody>
        </table>
    </section>

    <!-- Aviso importante -->
    <section class="section">
        <article class="message is-info">
            <div class="message-header">
                <p>Aviso Importante</p>
            </div>
            <div class="message-body">
                Para garantizar la seguridad del sistema, revisa tu información de perfil y actualiza tu contraseña 
                si no lo has hecho en los últimos 90 días.
            </div>
        </article>
    </section>

    <!-- Footer -->
    <footer class="footer has-background-light">
        <div class="content has-text-centered">
            <p><strong>Sistema de Gestión</strong> — Todos los derechos reservados © 2025</p>
        </div>
    </footer>

</div>

<style>
/* Efecto hover suave en las tarjetas */
.hover-shadow {
    transition: 0.3s;
}
.hover-shadow:hover {
    transform: translateY(-5px);
    box-shadow: 0px 6px 16px rgba(0,0,0,0.2);
}
</style>
