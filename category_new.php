<style>
/* --- DISEÑO GLOBAL --- */
.card-form {
    background: #ffffff;
    padding: 2rem;
    border-radius: 15px;
    box-shadow: 0 4px 14px rgba(0,0,0,0.12);
}
.title, .subtitle {
    text-shadow: 0 1px 1px rgba(0,0,0,0.1);
}
.form-rest {
    margin-bottom: 20px;
}

/* Botones */
.button.is-info {
    transition: 0.25s;
}
.button.is-info:hover {
    transform: scale(1.05);
}

/* Inputs */
.input, .select select {
    border-radius: 10px !important;
}

/* File input */
.file-label {
    cursor: pointer !important;
}
</style>


<div class="container is-fluid mb-6">
    <h1 class="title has-text-centered">Categorías</h1>
    <h2 class="subtitle has-text-centered">Nueva categoría</h2>
</div>

<div class="container pb-6 pt-6" style="max-width: 900px;">
    
    <div class="card-form">

        <div class="form-rest mb-6 mt-6"></div>

        <form action="./php/categoria_guardar.php" method="POST" class="FormularioAjax" autocomplete="off" >

            <div class="columns">
                <div class="column">
                    <div class="control">
                        <label class="label">Nombre</label>
                        <input class="input" type="text" name="categoria_nombre" 
                        pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚñÑ ]{4,50}" maxlength="50" required >
                    </div>
                </div>

                <div class="column">
                    <div class="control">
                        <label class="label">Ubicación</label>
                        <input class="input" type="text" name="categoria_ubicacion" 
                        pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚñÑ ]{5,150}" maxlength="150" >
                    </div>
                </div>
            </div>

            <p class="has-text-centered mt-5">
                <button type="submit" class="button is-info is-rounded px-6 py-4">
                    Guardar
                </button>
            </p>

        </form>

    </div>
</div>
