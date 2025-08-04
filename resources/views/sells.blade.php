<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Caregiver Support Items | Care Link</title>
    <link rel="stylesheet" href="{{ asset('cssc/bootstrap.min.css') }}" />
    <script src="{{ asset('js/bootstrap.bundle.js') }}"></script>
    <style>
      html,
      body {
        height: 100%;
        margin: 0;
      }

      body {
        display: flex;
        flex-direction: column;
      }

      .main-content {
        flex: 1;
      }

      .header-section {
        background-color: #006666;
        color: white;
        padding: 40px 0;
        text-align: center;
      }

      .card img {
        height: 360px;
        object-fit: cover;
      }

      .card {
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s;
        height: 100%;
      }

      .card:hover {
        transform: scale(1.02);
      }

      footer {
        background-color: #212529;
        color: white;
        width: 100%;
      }
    </style>
  </head>
  <body>
    <div class="main-content">
      @include('partials.navbar')

      <div class="header-section">
        <h1>Caregiver Support <span class="text-warning">Shop</span></h1>
        <p>Find essential items to support your loved ones and caregivers</p>
      </div>

      <div class="container my-5">
        @if (session('success'))
          <div class="alert alert-success alert-dismissible fade show d-flex justify-content-between align-items-center" role="alert">
            <span>{{ session('success') }}</span>
            <a href="{{ route('cart.index') }}" class="btn btn-sm btn-success ms-3">View Cart</a>
          </div>
        @endif

        @if (session('error'))
          <div class="alert alert-danger" role="alert">
            {{ session('error') }}
          </div>
        @endif

        @if ($products->isEmpty())
          <div class="alert alert-info text-center">
            No medical equipment products are currently available.
          </div>
        @else
          <div class="row g-4">
            @foreach ($products as $product)
              <div class="col-md-4">
                <div class="card d-flex flex-column">
                  <img
                    src="{{ $product->imageUrl() }}"
                    class="card-img-top"
                    alt="{{ $product->name }}"
                  />
                  <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                      <h5 class="card-title mb-0">{{ $product->name }}</h5>
                      @if ($product->stock > 0)
                        <span class="badge bg-info text-dark">Stock: {{ $product->stock }}</span>
                      @else
                        <span class="badge bg-danger">Out of Stock</span>
                      @endif
                    </div>
                    <p class="card-text text-muted flex-grow-1">
                      {{ $product->description }}
                    </p>
                    <p class="text-success fw-bold fs-5 mb-3">
                      Rs. {{ number_format($product->price) }}
                    </p>
                    <form action="{{ route('cart.add', $product) }}" method="POST">
                      @csrf
                      <button
                        type="submit"
                        class="btn btn-primary w-100"
                        {{ $product->stock < 1 ? 'disabled' : '' }}
                      >
                        {{ $product->stock < 1 ? 'Out of Stock' : 'Add to Cart' }}
                      </button>
                    </form>
                  </div>
                </div>
              </div>
            @endforeach
          </div>
        @endif
      </div>
    </div>

    <footer class="py-4 bg-dark text-white">
      <div class="container-fluid text-center">
        <p class="mb-1">&copy; 2025 Care Link. All Rights Reserved.</p>
        <small>Contact us: carelink@gmail.com | Tel: 0762119014</small>
      </div>
    </footer>
  </body>
</html>
