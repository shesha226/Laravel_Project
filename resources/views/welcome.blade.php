<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome - My E-Commerce</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <!-- Navbar -->
    <nav class="mb-5 bg-white shadow-sm navbar navbar-expand-lg navbar-light">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ url('/') }}">My E-Commerce</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    @guest
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Register</a></li>
                    @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('products.index') }}">Products</a></li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-link nav-link">Logout</button>
                        </form>
                    </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="container mb-5">
        <div class="p-5 text-center text-white shadow-sm bg-primary rounded-4">
            <h1 class="fw-bold">Welcome to My E-Commerce Site</h1>
            <p class="lead">Discover the latest products at unbeatable prices!</p>
            <a href="{{ route('products.index') }}" class="btn btn-light btn-lg">Shop Now</a>
        </div>
    </div>

    <!-- Latest Products -->
    <div class="container">
        <h3 class="mb-4">Latest Products</h3>
        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
            @forelse($products as $product)
            <div class="col">
                <div class="shadow-sm card h-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $product->name }}</h5>
                        <p class="mb-1 card-text">Price: ${{ $product->price }}</p>
                        <p class="mb-1 card-text">Stock: {{ $product->stock }}</p>
                        <p class="mb-3 card-text">Category: {{ $product->category->name ?? 'N/A' }}</p>
                        <a href="{{ route('products.show', $product->id) }}"
                            class="mt-auto btn btn-primary">View Product</a>
                    </div>
                </div>
            </div>
            @empty
            <p class="text-center">No products found.</p>
            @endforelse
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://js.pusher.com/beams/2.1.0/push-notifications-cdn.js"></script>
</body>

</html>