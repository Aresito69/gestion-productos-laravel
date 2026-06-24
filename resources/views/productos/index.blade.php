<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Productos</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

    <h1>Gestión de Productos</h1>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('productos.create') }}" class="btn btn-primary mb-3">
        Nuevo Producto
    </a>

    <table class="table table-bordered table-striped">

        <thead>
            <tr>
                <th>ID</th>
                <th>Producto</th>
                <th>Descripción</th>
                <th>Unidades</th>
                <th>Precio</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>

        @forelse($productos as $producto)

            <tr>
                <td>{{ $producto->id }}</td>
                <td>{{ $producto->producto }}</td>
                <td>{{ $producto->descripcion }}</td>
                <td>{{ $producto->unidades }}</td>
                <td>${{ $producto->precio }}</td>

                <td>

                    <a href="{{ route('productos.show', $producto->id) }}"
                       class="btn btn-info btn-sm">
                        Ver
                    </a>

                    <a href="{{ route('productos.edit', $producto->id) }}"
                       class="btn btn-warning btn-sm">
                        Editar
                    </a>

                    <form action="{{ route('productos.destroy', $producto->id) }}"
                          method="POST"
                          style="display:inline">

                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="btn btn-danger btn-sm"
                            onclick="return confirm('¿Eliminar producto?')">

                            Eliminar

                        </button>

                    </form>

                </td>

            </tr>

        @empty

            <tr>
                <td colspan="6">
                    No existen productos registrados.
                </td>
            </tr>

        @endforelse

        </tbody>

    </table>

    {{ $productos->links() }}

</div>

</body>
</html>