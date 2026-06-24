<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle del Producto</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

    <h1>Detalle del Producto</h1>

    <div class="card">

        <div class="card-body">

            <p>
                <strong>ID:</strong>
                {{ $producto->id }}
            </p>

            <p>
                <strong>Producto:</strong>
                {{ $producto->producto }}
            </p>

            <p>
                <strong>Descripción:</strong>
                {{ $producto->descripcion }}
            </p>

            <p>
                <strong>Unidades:</strong>
                {{ $producto->unidades }}
            </p>

            <p>
                <strong>Precio:</strong>
                ${{ $producto->precio }}
            </p>

            <a href="{{ route('productos.index') }}"
               class="btn btn-secondary">

                Regresar

            </a>

        </div>

    </div>

</div>

</body>
</html>