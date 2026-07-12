<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar producto</title>
</head>
<body>
    <h1>Editar producto</h1>
    @if ($errors->any())
        <div style="color:red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.productos.update', $producto->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nombre</label><br>
        <input type="text" name="nombre" value="{{ old('nombre', $producto->nombre) }}" required>
        <br><br>

        <label>Descripción</label><br>
        <textarea name="descripcion">{{ old('descripcion', $producto->descripcion) }}</textarea>
        <br><br>

        <label>Precio</label><br>
        <input type="number" step="0.01" name="precio" value="{{ old('precio', $producto->precio) }}" required>
        <br><br>

        <label>Stock</label><br>
        <input type="number" name="stock" value="{{ old('stock', $producto->stock) }}" required>
        <br><br>

        <button type="submit">Actualizar producto</button>
        <a href="{{ route('admin.productos.index') }}">Cancelar</a>
    </form>
</body>
</html>