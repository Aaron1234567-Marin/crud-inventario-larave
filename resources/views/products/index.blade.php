<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Productos</title></head>
<body>
<h1>Productos</h1>
<p><a href="{{ route('products.create') }}">Nuevo producto</a></p>
@if (session('success')) <p>{{ session('success') }}</p> @endif
<table border="1" cellpadding="7" cellspacing="0">
  <thead><tr><th>ID</th><th>Nombre</th><th>Categoría</th>
    <th>Precio</th><th>Stock</th><th>Acciones</th></tr></thead>
  <tbody>
  @forelse ($products as $product)
    <tr>
      <td>{{ $product->product_id }}</td>
      <td>{{ $product->name }}</td>
      <td>{{ $product->category?->name }}</td>
      <td>{{ $product->price }}</td>
      <td>{{ $product->stock }}</td>
      <td>
        <a href="{{ route('products.edit', $product) }}">Editar</a>
        <form action="{{ route('products.destroy', $product) }}" method="POST" style="display:inline" onsubmit="return confirm('¿Eliminar producto?')">
          @csrf
          @method('DELETE')
          <button type="submit">Eliminar</button>
        </form>
      </td>
    </tr>
  @empty
    <tr><td colspan="6">No hay productos registrados.</td></tr>
  @endforelse
  </tbody>
</table>
</body></html>