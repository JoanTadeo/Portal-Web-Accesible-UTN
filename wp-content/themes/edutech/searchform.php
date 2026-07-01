<div class="sidebar-search">
    <div class="box-wrapper">
        <form action="<?php echo esc_url(home_url('/')); ?>" method="get" role="search" aria-label="Formulario de búsqueda">
            
            <label for="search-field" class="screen-reader-text">
                Buscar en el sitio
            </label>

            <input 
                type="text" 
                id="search-field"
                name="s"
                placeholder="<?php esc_attr_e('Buscar', 'edutech');?>"
                aria-required="false"
            >

            <button type="submit" aria-label="Buscar">
                <i class="fa fa-search" aria-hidden="true"></i>
            </button>

        </form>
    </div>
</div>
