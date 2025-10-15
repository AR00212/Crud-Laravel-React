<div class="container mx-auto w-1/2">
  <!-- Contenedor centrado con ancho de 1/2 -->

  <!-- Encabezado -->
  <div class="px-4 sm:px-0">
    <h3 class="text-base font-semibold leading-7 text-gray-900">CARACTERÍSTICAS DEL PRODUCTO</h3>
    <p class="mt-1 max-w-2xl text-sm leading-6 text-gray-500">
      Aquí se muestran todos los detalles del producto.
    </p>
  </div>

  <!-- Detalles del producto -->
  <div class="mt-6 border-t border-gray-100">
    <dl class="divide-y divide-gray-100">
      
      <!-- ID del producto -->
      <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
        <dt class="text-sm font-medium leading-6 text-gray-900">ID del producto:</dt>
        <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">{{ $producto->id }}</dd>
      </div>

      <!-- Nombre del producto -->
      <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
        <dt class="text-sm font-medium leading-6 text-gray-900">Producto:</dt>
        <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">{{ $producto->nombre }}</dd>
      </div>

      <!-- Categoría -->
      <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
        <dt class="text-sm font-medium leading-6 text-gray-900">Categoría:</dt>
        <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">{{ $producto->categoria }}</dd>
      </div>

      <!-- Descripción -->
      <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
        <dt class="text-sm font-medium leading-6 text-gray-900">Descripción:</dt>
        <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">{{ $producto->descripcion }}</dd>
      </div>
    </dl>

    <!-- Botones -->
    <div class="p-5">
      <div class="flex justify-end items-baseline flex-wrap gap-2">
        
        <!-- Botón Atrás -->
        <a href="{{ route('producto.index') }}">
          <button class="text-base hover:scale-110 focus:outline-none flex items-center px-4 py-2 rounded font-bold cursor-pointer hover:bg-gray-200 bg-gray-100 text-gray-700 border border-gray-600 transition duration-200 ease-in-out">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <polyline points="15 18 9 12 15 6" />
            </svg>
            Atrás
          </button>
        </a>

        <!-- Botón Editar -->
        <a href="{{ route('producto.edit', $producto) }}">
          <button class="text-base hover:scale-110 focus:outline-none flex items-center px-4 py-2 rounded font-bold cursor-pointer hover:bg-teal-700 hover:text-teal-100 bg-teal-100 text-teal-700 border border-teal-600 transition duration-200 ease-in-out">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
              <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
            </svg>
            Editar
          </button>
        </a>
      </div>
    </div>
  </div>
</div>
