
<section class="nav-row">
    <div class="search-box">
        <span class="search-icon">⌕</span>

        <input
            type="text"
            id="restaurant-search"
            placeholder="Buscar restaurantes"
            aria-label="Buscar restaurantes"
            autocomplete="off"
        />

        <div class="search-suggestions" id="search-suggestions"></div>
    </div>
</section>


<script>
document.addEventListener('DOMContentLoaded', function () {

    const input = document.getElementById('restaurant-search');
    const suggestions = document.getElementById('search-suggestions');

    if (!input || !suggestions) return;

    let timeout;
    let peticionActual = null;

    function buscarRestaurantes() {

        const texto = input.value.trim();

        if (texto.length < 1) {
            suggestions.innerHTML = '';
            suggestions.style.display = 'none';

            if (peticionActual) {
                peticionActual.abort();
            }

            return;
        }

        if (peticionActual) {
            peticionActual.abort();
        }

        peticionActual = new AbortController();

        fetch(`/buscar-restaurantes?q=${encodeURIComponent(texto)}`, {
            signal: peticionActual.signal
        })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Error en la búsqueda');
                }

                return response.json();
            })
            .then(restaurantes => {

                suggestions.innerHTML = '';

                if (restaurantes.length === 0) {

                    suggestions.innerHTML = `
                        <div class="search-no-results">
                            No encontramos restaurantes con ese nombre.
                        </div>
                    `;

                } else {

                    restaurantes.forEach(restaurante => {

                        const opcion = document.createElement('a');

                        opcion.href = restaurante.url;
                        opcion.textContent = restaurante.nombre;

                        opcion.classList.add('search-suggestion-item');

                        suggestions.appendChild(opcion);

                    });

                }

                suggestions.style.display = 'block';

            })
            .catch(error => {

                if (error.name !== 'AbortError') {
                    console.error('Error al buscar restaurantes:', error);
                }

            });
    }

    input.addEventListener('input', function () {

        clearTimeout(timeout);

        timeout = setTimeout(buscarRestaurantes, 150);

    });

    document.addEventListener('click', function (event) {

        if (!event.target.closest('.search-box')) {
            suggestions.style.display = 'none';
        }

    });

});</script>