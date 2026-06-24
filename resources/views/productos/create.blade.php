<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo Producto</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

    <h1>Registrar Producto</h1>

    <form action="{{ route('productos.store') }}" method="POST">

        @csrf

        <div class="mb-3">
            <label>Producto</label>
            <input type="text"
                   name="producto"
                   class="form-control"
                   value="{{ old('producto') }}">
        </div>

        <div class="mb-3">
            <label>Descripción</label>
            <textarea name="descripcion"
                      class="form-control">{{ old('descripcion') }}</textarea>
        </div>

        <div class="mb-3">
            <label>Unidades</label>
            <input type="number"
                   name="unidades"
                   class="form-control"
                   value="{{ old('unidades') }}">
        </div>

        <div class="mb-3">
            <label>Precio</label>
            <input type="number"
                   step="0.01"
                   name="precio"
                   class="form-control"
                   value="{{ old('precio') }}">
        </div>

        <button type="submit"
                class="btn btn-success">

            Guardar

        </button>

        <a href="{{ route('productos.index') }}"
           class="btn btn-secondary">

            Regresar

        </a>

    </form>

</div>

</body>
</html>
