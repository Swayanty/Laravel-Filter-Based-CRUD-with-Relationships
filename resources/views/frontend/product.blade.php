<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  </head>
  <body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">Navbar</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="#">Home</a>
                    </li>
                    <li class="nav-item">
                    <a class="nav-link" href="#">Link</a>
                    </li>
                    <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Dropdown
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item" href="#">Add Product</a></li>
                        <li><a class="dropdown-item" href="#">Another action</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="#">Something else here</a></li>
                    </ul>
                    </li>
                </ul>
                <form class="d-flex">
                    <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
                    <button class="btn btn-outline-warning" type="submit">Search</button>
                </form>
                </div>
            </div>
    </nav>


<div class="container mt-4">
    <div class="row g-3">

        <!-- LEFT FILTERS -->
        <div class="col-md-3">
            <form method="GET" action="{{ route('product.front') }}">
                <h5>Filters</h5>

                <h6>Category</h6>
                @foreach($categories as $cat)
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="category_id" value="{{ $cat->id }}">
                    <label class="form-check-label">{{ $cat->name }}</label>
                </div>
                @endforeach

                <hr>

                <h6>Size</h6>
                <div class="mb-3">
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($sizes as $size)
                            <input type="checkbox" class="btn-check" name="sizes[]" id="size{{ $size->id }}" value="{{ $size->id }}">
                            <label class="btn btn-outline-primary" for="size{{ $size->id }}">
                                {{ $size->size }}
                            </label>
                        @endforeach
                    </div>
                </div>
                <hr>

                <h6>Color</h6>
<div class="mb-3">
    <label class="form-label">Colors</label>

    <div class="d-flex flex-column gap-2">
        @foreach($colors as $color)
            <div class="d-flex align-items-center gap-2">
                
                <input type="checkbox"
                       class="btn-check"
                       name="colors[]"
                       id="color{{ $color->id }}"
                       value="{{ $color->id }}">

                <label for="color{{ $color->id }}"
                       class="d-flex align-items-center gap-2"
                       style="cursor:pointer;">

                    <!-- Color box -->
                    <span style="
                        width: 20px;
                        height: 20px;
                        background-color: {{ $color->color }};
                        border-radius: 4px;
                        border: 1px solid #ccc;
                        display: inline-block;">
                    </span>

                    <!-- Color name -->
                    <span>{{ ucfirst($color->color) }}</span>
                </label>

            </div>
        @endforeach
    </div>
</div>

                <hr>

                <h6>Price</h6>
                <div><input type="radio" name="price_range" value="100-500"> 100–500</div>
                <div><input type="radio" name="price_range" value="500-1000"> 500–1000</div>
                <div><input type="radio" name="price_range" value="1000-1500"> 1000–1500</div>
                <div><input type="radio" name="price_range" value="1500-2500"> 1500–2500</div>

                <button class="btn btn-primary mt-3 w-100">Apply</button>
            </form>
        </div>

        <!-- RIGHT PRODUCT GRID -->
        <div class="col-md-9">
            <h5>Products</h5>

            <div class="row g-3">
                @foreach($products as $p)
                <div class="col-md-4">
                    <div class="card">
                        <img src="{{ $p->image }}" class="card-img-top">
                        <div class="card-body">
                            <h6 class="card-title">{{ $p->name }}</h6>
                            <p class="card-text">₹{{ $p->price }}</p>

                            <a href="{{ route('product.edit', $p->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <a href="{{ route('product.delete', $p->id) }}" class="btn btn-danger btn-sm">Delete</a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

        </div>

    </div>
</div>

   <!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>