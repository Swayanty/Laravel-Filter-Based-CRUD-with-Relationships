<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  </head>
  <body>

<div class="container mt-4">
    <div class="d-flex justify-content-between">
        <h2>Categories</h2>
        <a href="{{ route('category.create') }}" class="btn btn-primary">Add Category</a>
    </div>

    <table class="table table-bordered mt-3">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Action</th>
        </tr>

        @foreach($categories as $cat)
        <tr>
            <td>{{ $cat->id }}</td>
            <td>{{ $cat->name }}</td>
            <td>
                <a href="{{ route('category.edit', $cat->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <a href="{{ route('category.delete', $cat->id) }}" class="btn btn-danger btn-sm">Delete</a>
                <a href="{{ route('category.product.create', $cat->id) }}" class="btn btn-success btn-sm">Add Product</a>
            </td>
        </tr>

            <!-- Products list -->
    <tr>
        <td colspan="3">
            <ul>
                @foreach($cat->products as $product)
                    <li>{{ $product->name }} - ₹{{ $product->price }}</li>
                @endforeach
            </ul>
        </td>
    </tr>
        @endforeach
    </table>
</div>
   <!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>