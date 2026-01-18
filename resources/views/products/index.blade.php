 <!DOCTYPE html>
 <html lang="en">

 <head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>@yield('title', 'My E-Commerce')</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
 </head>

 <body>

     {{-- Navbar --}}
     @include('components.navbar')

     {{-- Page Content --}}
     <main class="py-4">
         <div class="container">
             <h1 class="mb-4 text-center">All Products</h1>

             <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
                 @forelse($products as $product)
                 <div class="col">
                     <div class="shadow-sm card h-100">
                         {{-- Optional: Add product image here if exists --}}
                         <div class="card-body d-flex flex-column">
                             <h5 class="card-title">{{ $product->name }}</h5>
                             <p class="mb-1 card-text"><strong>Price:</strong> ${{ $product->price }}</p>
                             <p class="mb-1 card-text"><strong>Stock:</strong> {{ $product->stock }}</p>
                             <p class="mb-1 card-text"><strong>Category:</strong> {{ $product->category->name ?? 'N/A' }}</p>
                             <p class="mb-3 card-text"><strong>Seller:</strong> {{ $product->seller->name ?? 'N/A' }}</p>

                             <a href="{{ route('products.show', $product->id) }}" class="mt-auto btn btn-primary">View
                                 Product</a>
                         </div>
                     </div>
                 </div>
                 @empty
                 <p class="text-center">No products found.</p>
                 @endforelse
             </div>
         </div>
     </main>

     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
 </body>

 </html>