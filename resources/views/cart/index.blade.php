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

     {{-- Page content --}}
     <main class="py-4">
         <div class="container py-5">
             <h2 class="mb-4">My Cart</h2>

             @if(session('success'))
             <div class="alert alert-success">{{ session('success') }}</div>
             @endif

             @if($cart && $cart->items->count() > 0)
             <table class="table table-bordered">
                 <thead>
                     <tr>
                         <th>Product</th>
                         <th>Price</th>
                         <th>Quantity</th>
                         <th>Subtotal</th>
                         <th>Action</th>
                     </tr>
                 </thead>
                 <tbody>
                     @foreach($cart->items as $item)
                     <tr>
                         <td>{{ $item->product->name }}</td>
                         <td>${{ $item->price }}</td>
                         <td>{{ $item->quantity }}</td>
                         <td>${{ $item->price * $item->quantity }}</td>
                         <td>
                             <form method="POST" action="{{ route('cart.remove', $item->id) }}">
                                 @csrf
                                 @method('DELETE')
                                 <button type="submit" class="btn btn-sm btn-danger">Remove</button>
                             </form>
                         </td>
                     </tr>
                     @endforeach
                     <tr>
                         <td colspan="3" class="text-end"><strong>Total:</strong></td>
                         <td colspan="2">
                             <strong>${{ $cart->items->sum(fn($i) => $i->price * $i->quantity) }}</strong>
                         </td>
                     </tr>
                 </tbody>
             </table>

             <a href="{{ route('checkout.buy_now_all') }}" class="btn btn-success">Checkout All</a>

             @else
             <p>Your cart is empty.</p>
             @endif
         </div>
     </main>

     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
 </body>

 </html>