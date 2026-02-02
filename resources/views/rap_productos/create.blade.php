<!-- resources/views/rap_productos/create.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <title>Agregar Producto</title>
</head>
<body>
    <h1>Agregar Producto</h1>

    @if($errors->any())
        <div style="color:red;">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('productos.store') }}" method="POST">
        @csrf
        <label>Nombre:</label>
        <input type="text" name="nombre" value="{{ old('nombre') }}"><br><br>

        <label>Precio:</label>
        <input type="number" step="0.01" name="precio" value="{{ old('precio') }}"><br><br>

        <label>Stock:</label>
        <input type="number" name="stock" value="{{ old('stock') }}"><br><br>

        <button type="submit">Guardar</button>
    </form>

    <br>
    <a href="{{ route('productos.index') }}">Volver a la lista</a>
</body>
</html>
