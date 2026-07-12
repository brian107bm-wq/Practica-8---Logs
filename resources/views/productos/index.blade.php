<!DOCTYPE html>
<html>
<head>
    <title>Administración de Productos</title>
</head>
<body>
    <h1>Administración de Productos</h1>
    <a href="{{ route('admin.productos.create') }}">Nuevo producto</a>
    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Precio</th>
            <th>Stock</th>
            <th>Acciones</th>
        </tr>

        @foreach($productos as $producto)
            <tr>
                <td>{{ $producto->id }}</td>
                <td>{{ $producto->nombre }}</td>
                <td>${{ $producto->precio }}</td>
                <td>{{ $producto->stock }}</td>
                <td>
                    <a href="{{ route('admin.productos.edit',$producto->id) }}">Editar</a>
                    <form method="POST" action="{{ route('admin.productos.destroy',$producto->id) }}" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Eliminar</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
    <br>
    <a href="/perfil">Inicio</a>
</body>
</html>