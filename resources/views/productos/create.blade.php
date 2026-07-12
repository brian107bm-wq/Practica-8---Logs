<!DOCTYPE html>
<html>
<head>
    <title>Crear producto</title>
</head>
<body>
<h1>Nuevo producto</h1>
<form method="POST" action="{{ route('admin.productos.store') }}">
    @csrf
    <label>Nombre:</label>
    <input type="text" name="nombre">

    <br><br>
    <label>Descripción:</label>
    <textarea name="descripcion"></textarea>

    <br><br>
    <label>Precio:</label>
    <input type="number" step="0.01" name="precio">

    <br><br>
    <label>Stock:</label>
    <input type="number" name="stock">

    <br><br>
    <button type="submit">Guardar</button>
</form>
</body>
</html>