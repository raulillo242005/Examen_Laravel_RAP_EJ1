<!-- resources/views/rap_productos/edit.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <title>Editar Producto</title>
</head>
<body>
    <h1>Editar Producto</h1>

    @if($errors->any())
        <div style="color:red;">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('productos.update', $producto) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nombre:</label>
        <input type="text" name="nombre" value="{{ old('nombre', $producto->nombre) }}"><br><br>

        <label>Precio:</label>
        <input type="number" step="0.01" name="precio" value="{{ old('precio', $producto->precio) }}"><br><br>

        <label>Stock:</label>
        <input type="number" name="stock" value="{{ old('stock', $producto->stock) }}"><br><br>

        <button type="submit">Actualizar</button>
    </form>

    <br>
    <a href="{{ route('productos.index') }}">Volver a la lista</a>
</body>
</html>
