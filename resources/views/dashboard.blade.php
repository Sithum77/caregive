<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>My Dashboard | Care Link</title>
    <link rel="stylesheet" href="{{ asset('cssc/bootstrap.min.css') }}" />
    <script src="{{ asset('js/bootstrap.bundle.js') }}"></script>
    <style>
      body {
        background-color: #f4f9f9;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
      }

      .dashboard-card {
        background-color: white;
        border-radius: 15px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        padding: 25px;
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
      @if (session('success'))
        <div class="alert alert-success" role="alert">
          {{ session('success') }}
        </div>
      @endif

      <div class="dashboard-card mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
          <h2 class="mb-1" style="color: #006666;">
            Welcome, {{ $user->name }}
          </h2>
          <p class="text-muted mb-0">
            Signed in as {{ $user->email }}
            <span class="badge bg-secondary ms-1 text-capitalize">{{ $user->role }}</span>
          </p>
        </div>
        <div class="d-flex gap-2">
          <a href="{{ route('bookings.create') }}" class="btn btn-success">+ Book Caregiver</a>
          <a href="{{ route('shop.index') }}" class="btn btn-outline-primary">Browse Shop</a>
        </div>
      </div>

      <div class="dashboard-card mb-4">
        <h4 class="mb-3" style="color: #006666;">My Caregiver Bookings</h4>

        @if ($bookings->isEmpty())
          <p class="text-muted mb-0">
            You have not submitted any caregiver bookings yet.
            <a href="{{ route('bookings.create') }}">Book a caregiver</a>.
          </p>
        @else
          <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th>#</th>
                  <th>Caregiver</th>
                  <th>Patient</th>
                  <th>Condition</th>
                  <th>District</th>
                  <th>Date &amp; Time</th>
                  <th>Status</th>
                  <th>Notes</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($bookings as $booking)
                  <tr>
                    <td>{{ $booking->id }}</td>
                    <td>{{ $booking->caregiver?->name ?? 'Any Available' }}</td>
                    <td>
                      {{ $booking->patient_name }}<br />
                      <small class="text-muted">{{ $booking->gender }}, {{ $booking->age }} yrs</small>
                    </td>
                    <td><span class="badge bg-info text-dark">{{ $booking->state }}</span></td>
                    <td>{{ $booking->district }}</td>
                    <td>{{ $booking->preferred_date }} at {{ $booking->preferred_time }}</td>
                    <td>
                      <span class="badge {{ $booking->statusBadgeClass() }}">
                        {{ $booking->status }}
                      </span>
                    </td>
                    <td>{{ $booking->message ?? '—' }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @endif
      </div>

      <div class="dashboard-card">
        <h4 class="mb-3" style="color: #006666;">My Shop Orders</h4>

        @if ($orders->isEmpty())
          <p class="text-muted mb-0">
            You have not placed any equipment orders yet.
            <a href="{{ route('shop.index') }}">Visit Care Link Shop</a>.
          </p>
        @else
          <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th>Order #</th>
                  <th>Items</th>
                  <th>Delivery Details</th>
                  <th>Payment</th>
                  <th>Total (LKR)</th>
                  <th>Status</th>
                  <th>Ordered At</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($orders as $order)
                  <tr>
                    <td>#{{ $order->id }}</td>
                    <td>
                      <ul class="list-unstyled mb-0 small">
                        @foreach ($order->items as $item)
                          <li>
                            {{ $item->product_name }} &times; {{ $item->quantity }}
                            <span class="text-muted">(Rs. {{ number_format($item->price * $item->quantity) }})</span>
                          </li>
                        @endforeach
                      </ul>
                    </td>
                    <td>
                      {{ $order->delivery_address }}<br />
                      <small class="text-muted">{{ $order->phone }}</small>
                    </td>
                    <td>{{ $order->payment_method }}</td>
                    <td class="fw-bold text-success">Rs. {{ number_format($order->total_amount) }}</td>
                    <td>
                      <span class="badge {{ $order->statusBadgeClass() }}">
                        {{ $order->status }}
                      </span>
                    </td>
                    <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @endif
      </div>
    </div>

    <footer class="py-4">
      <div class="container text-center">
        <p class="mb-1">&copy; 2025 Care Link. All Rights Reserved.</p>
        <small>carelink@gmail.com | 076 211 9014</small>
      </div>
    </footer>
  </body>
</html>
