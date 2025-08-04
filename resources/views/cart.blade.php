<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Shopping Cart | Care Link</title>
    <link rel="stylesheet" href="{{ asset('cssc/bootstrap.min.css') }}" />
    <script src="{{ asset('js/bootstrap.bundle.js') }}"></script>
    <style>
      body {
        background-color: #f4f9f9;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
      }

      .cart-card {
        background-color: #ffffff;
        border-radius: 15px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        padding: 25px;
      }

      .cart-thumb {
        width: 72px;
        height: 72px;
        object-fit: cover;
        border-radius: 8px;
      }

      footer {
        background-color: #212529;
        color: white;
        margin-top: auto;
      }
    </style>
  </head>
  <body>
    @include('partials.navbar')

    <div class="container my-5">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0" style="color: #006666;">Your Shopping Cart</h2>
        <a href="{{ route('shop.index') }}" class="btn btn-outline-secondary">
          Continue Shopping
        </a>
      </div>

      @if (session('success'))
        <div class="alert alert-success" role="alert">{{ session('success') }}</div>
      @endif

      @if (session('error'))
        <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
      @endif

      @if ($errors->any())
        <div class="alert alert-danger" role="alert">
          <ul class="mb-0 ps-3">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      @if (empty($items))
        <div class="cart-card text-center py-5">
          <h4 class="text-muted mb-3">Your cart is currently empty.</h4>
          <a href="{{ route('shop.index') }}" class="btn btn-primary">
            Browse Medical Equipment
          </a>
        </div>
      @else
        <div class="row g-4">
          <div class="col-lg-8">
            <div class="cart-card">
              <div class="table-responsive">
                <table class="table align-middle mb-0">
                  <thead class="table-light">
                    <tr>
                      <th>Product</th>
                      <th>Unit Price</th>
                      <th>Quantity</th>
                      <th>Subtotal</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach ($items as $item)
                      <tr>
                        <td>
                          <div class="d-flex align-items-center gap-3">
                            <img
                              src="{{ $item['product']->imageUrl() }}"
                              alt="{{ $item['product']->name }}"
                              class="cart-thumb"
                            />
                            <div>
                              <div class="fw-bold">{{ $item['product']->name }}</div>
                              <small class="text-muted">In stock: {{ $item['product']->stock }}</small>
                            </div>
                          </div>
                        </td>
                        <td>Rs. {{ number_format($item['product']->price) }}</td>
                        <td>
                          <div class="d-flex align-items-center gap-1">
                            <form action="{{ route('cart.update', $item['product']) }}" method="POST">
                              @csrf
                              @method('PATCH')
                              <input type="hidden" name="action" value="decrease" />
                              <button type="submit" class="btn btn-sm btn-outline-secondary">-</button>
                            </form>

                            <span class="px-2 fw-semibold">{{ $item['quantity'] }}</span>

                            <form action="{{ route('cart.update', $item['product']) }}" method="POST">
                              @csrf
                              @method('PATCH')
                              <input type="hidden" name="action" value="increase" />
                              <button type="submit" class="btn btn-sm btn-outline-secondary">+</button>
                            </form>
                          </div>
                        </td>
                        <td class="fw-bold text-success">
                          Rs. {{ number_format($item['subtotal']) }}
                        </td>
                        <td>
                          <form action="{{ route('cart.remove', $item['product']) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">
                              Remove
                            </button>
                          </form>
                        </td>
                      </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
            </div>
          </div>

          <div class="col-lg-4">
            <div class="cart-card">
              <h4 class="mb-3" style="color: #006666;">Order Summary</h4>
              <div class="d-flex justify-content-between mb-2">
                <span>Subtotal</span>
                <span>Rs. {{ number_format($total) }}</span>
              </div>
              <div class="d-flex justify-content-between mb-3 border-bottom pb-2">
                <span>Delivery</span>
                <span class="text-success">Free</span>
              </div>
              <div class="d-flex justify-content-between fs-5 fw-bold mb-4">
                <span>Total (LKR)</span>
                <span class="text-success">Rs. {{ number_format($total) }}</span>
              </div>

              @auth
                <form action="{{ route('cart.checkout') }}" method="POST">
                  @csrf
                  <div class="mb-3">
                    <label for="delivery_address" class="form-label fw-semibold">Delivery Address</label>
                    <textarea
                      id="delivery_address"
                      name="delivery_address"
                      rows="2"
                      class="form-control"
                      placeholder="Enter your full delivery address"
                      required
                    >{{ old('delivery_address') }}</textarea>
                  </div>

                  <div class="mb-3">
                    <label for="phone" class="form-label fw-semibold">Phone Number</label>
                    <input
                      type="tel"
                      id="phone"
                      name="phone"
                      class="form-control"
                      value="{{ old('phone', auth()->user()->phone) }}"
                      placeholder="07XXXXXXXX"
                      required
                    />
                  </div>

                  <div class="mb-4">
                    <label for="payment_method" class="form-label fw-semibold">Payment Method</label>
                    <select id="payment_method" name="payment_method" class="form-select" required>
                      <option value="Cash on Delivery" {{ old('payment_method') === 'Cash on Delivery' ? 'selected' : '' }}>
                        Cash on Delivery
                      </option>
                      <option value="Card" {{ old('payment_method') === 'Card' ? 'selected' : '' }}>
                        Card
                      </option>
                    </select>
                  </div>

                  <button type="submit" class="btn btn-success w-100 py-2 fw-semibold">
                    Place Order (Rs. {{ number_format($total) }})
                  </button>
                </form>
              @else
                <div class="alert alert-warning mb-0">
                  Please <a href="{{ route('login') }}" class="alert-link">log in</a> or
                  <a href="{{ route('register') }}" class="alert-link">register</a> to complete your checkout.
                </div>
              @endauth
            </div>
          </div>
        </div>
      @endif
    </div>

    <footer class="py-4">
      <div class="container text-center">
        <p class="mb-1">&copy; 2025 Care Link. All Rights Reserved.</p>
        <small>carelink@gmail.com | 076 211 9014</small>
      </div>
    </footer>
  </body>
</html>
