<!-- El menú se incluye en la plantilla principal, se usa include para incluirlo en la plantilla -->
 <nav>
    <ul>
        <!-- el 'inicio' es el name de la ruta -->
        <li>
            <!-- Compruebo si estoy en la ruta y si es así, le añado la clase 'activo' del styles -->
            <a href="{{ route('inicio') }}" 
            class="{{ request()->routeIs('inicio') ? 'activo' : '' }}">Inicio
            </a>
        </li>
        <li>
            <a href="{{ route('libros') }}" 
            class="{{ request()->routeIs('libros') ? 'activo' : '' }}">Libros
            </a>
        </li>
        <li>
            <a href="{{ route('contacto') }}" 
            class="{{ request()->routeIs('contacto') ? 'activo' : '' }}">Contacto
            </a>
        </li>
    </ul>
 </nav>