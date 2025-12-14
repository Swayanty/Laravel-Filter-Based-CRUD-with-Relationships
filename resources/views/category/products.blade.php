<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <h2>Add Product</h2>

    <form action="{{ route('category.product.store', $category_id) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label class="form-label">Product Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Price</label>
            <input type="number" name="price" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Sizes</label>
            @foreach($sizes as $size)
                <div class="form-check">
                    <input type="checkbox" name="sizes[]" value="{{ $size->id }}" class="form-check-input">
                    <label class="form-check-label">{{ $size->size }}</label>
                </div>
            @endforeach
        </div>

        <div class="mb-3">
            <label class="form-label">Colors</label>
            @foreach($colors as $color)
                <div class="form-check">
                    <input type="checkbox" name="colors[]" value="{{ $color->id }}" class="form-check-input">
                    <label class="form-check-label">{{ $color->color }}</label>
                </div>
            @endforeach
        </div>

        <div class="mb-3">
            <label class="form-label">Image</label>
            <input type="file" name="image" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control"></textarea>
        </div>

        <button class="btn btn-success">Add Product</button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
