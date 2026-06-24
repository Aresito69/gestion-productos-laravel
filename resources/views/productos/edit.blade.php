<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Producto</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

    <h1>Editar Producto</h1>

    <form action="{{ route('productos.update', $producto->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="mb-3">

            <label>Producto</label>

            <input type="text"
                   name="producto"
                   class="form-control"
                   value="{{ $producto->producto }}">

        </div>

        <div class="mb-3">

            <label>Descripción</label>

            <textarea name="descripcion"
                      class="form-control">{{ $producto->descripcion }}</textarea>

        </div>

        <div class="mb-3">

            <label>Unidades</label>

            <input type="number"
                   name="unidades"
                   class="form-control"
                   value="{{ $producto->unidades }}">

        </div>

        <div class="mb-3">

            <label>Precio</label>

            <input type="number"
                   step="0.01"
                   name="precio"
                   class="form-control"
                   value="{{ $producto->precio }}">

        </div>

        <button type="submit"
                class="btn btn-success">

            Actualizar

        </button>

        <a href="{{ route('productos.index') }}"
           class="btn btn-secondary">

            Regresar

        </a>

    </form>

</div>

</body>
</html>