<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

 
    <h1>Add Product</h1>
        <h1>Add Product</h1>

    @if($errors->any())
        <ul style="color:red;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('products.store') }}" method="POST">
        @csrf

        <label>Product Name:</label><br>
        <input type="text" name="productname"><br><br>

        <label>Price:</label><br>
        <input type="number" step="0.01" name="price"><br><br>

        <label>Quantity:</label><br>
        <input type="number" name="quantity"><br><br>

        <button type="submit">Save</button>
    </form>

    <br>
    <a href="{{ route('products.index') }}">Back</a>

</body>
</html>