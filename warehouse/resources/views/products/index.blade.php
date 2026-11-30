<!DOCTYPE html>
<html>
<head><title>Warehouse System</title></head>
<body>
<h1>Warehouse Management System</h1>
<p>Andrii Kochkodan | KN-41 | Variant 6</p>
@foreach ($products as $product)
<h3>{{ $product->name }}</h3>
<p>{{ $product->price }}</p>
@auth
<form method="POST" action="{{ route('products.update',$product) }}">
    @csrf
    @method('PUT')
    <input name="name" value="{{ $product->name }}">
    <input name="sku" value="{{ $product->sku }}">
    <input name="price" value="{{ $product->price }}">
    <button type="submit">Update</button>
</form>
@endauth
@endforeach
</body>
</html>
