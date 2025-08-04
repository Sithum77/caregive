<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Dashboard | Care Link</title>
    <link rel="stylesheet" href="{{ asset('cssc/bootstrap.min.css') }}" />
    <script src="{{ asset('js/bootstrap.bundle.js') }}"></script>
    <style>
      body {
        background-color: #f4f9f9;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
      }

      .admin-card {
        background-color: #ffffff;
        border-radius: 14px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        padding: 24px;
      }

      .stat-card {
        background-color: #ffffff;
        border-left: 5px solid #006666;
        border-radius: 12px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
        padding: 20px;
      }

      .thumb-sm {
        width: 56px;
        height: 56px;
        object-fit: cover;
        border-radius: 8px;
      }

      .nav-tabs .nav-link {
        color: #006666;
        font-weight: 600;
      }

      .nav-tabs .nav-link.active {
        background-color: #006666;
        color: #ffffff;
        border-color: #006666;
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
      <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
          <h2 class="mb-1" style="color: #006666;">Admin Dashboard</h2>
          <p class="text-muted mb-0">Manage Caregivers, Shop Products, Bookings, and Orders</p>
        </div>
        <span class="badge bg-dark px-3 py-2">Admin: {{ auth()->user()->name }}</span>
      </div>

      @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          {{ session('success') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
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

      <!-- Summary Cards -->
      <div class="row g-3 mb-4">
        <div class="col-sm-6 col-lg-3">
          <div class="stat-card">
            <div class="text-muted small text-uppercase">Total Caregivers</div>
            <div class="fs-2 fw-bold" style="color: #006666;">{{ $stats['caregivers'] }}</div>
          </div>
        </div>
        <div class="col-sm-6 col-lg-3">
          <div class="stat-card">
            <div class="text-muted small text-uppercase">Total Products</div>
            <div class="fs-2 fw-bold" style="color: #006666;">{{ $stats['products'] }}</div>
          </div>
        </div>
        <div class="col-sm-6 col-lg-3">
          <div class="stat-card">
            <div class="text-muted small text-uppercase">Total Bookings</div>
            <div class="fs-2 fw-bold" style="color: #006666;">{{ $stats['bookings'] }}</div>
          </div>
        </div>
        <div class="col-sm-6 col-lg-3">
          <div class="stat-card">
            <div class="text-muted small text-uppercase">Total Orders</div>
            <div class="fs-2 fw-bold" style="color: #006666;">{{ $stats['orders'] }}</div>
          </div>
        </div>
      </div>

      <!-- Management Tabs -->
      <ul class="nav nav-tabs mb-4" id="adminTabs" role="tablist">
        <li class="nav-item" role="presentation">
          <button class="nav-link active" id="caregivers-tab" data-bs-toggle="tab" data-bs-target="#caregivers-pane" type="button">
            Caregivers ({{ $caregivers->count() }})
          </button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link" id="products-tab" data-bs-toggle="tab" data-bs-target="#products-pane" type="button">
            Shop Products ({{ $products->count() }})
          </button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link" id="bookings-tab" data-bs-toggle="tab" data-bs-target="#bookings-pane" type="button">
            Bookings ({{ $bookings->count() }})
          </button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link" id="orders-tab" data-bs-toggle="tab" data-bs-target="#orders-pane" type="button">
            Orders ({{ $orders->count() }})
          </button>
        </li>
      </ul>

      <div class="tab-content" id="adminTabsContent">
        <!-- Caregivers Management -->
        <div class="tab-pane fade show active" id="caregivers-pane" role="tabpanel">
          <div class="admin-card mb-4">
            <h5 class="mb-3" style="color: #006666;">Add New Caregiver</h5>
            <form action="{{ route('admin.caregivers.store') }}" method="POST" enctype="multipart/form-data">
              @csrf
              <div class="row g-3">
                <div class="col-md-4">
                  <label class="form-label">Name</label>
                  <input type="text" name="name" class="form-control" required />
                </div>
                <div class="col-md-4">
                  <label class="form-label">Specialty</label>
                  <input type="text" name="specialty" class="form-control" required />
                </div>
                <div class="col-md-4">
                  <label class="form-label">Service Area</label>
                  <input type="text" name="service_area" class="form-control" placeholder="e.g. Colombo" required />
                </div>
                <div class="col-md-3">
                  <label class="form-label">Experience (Years)</label>
                  <input type="number" name="experience_years" class="form-control" min="0" required />
                </div>
                <div class="col-md-3">
                  <label class="form-label">Rate / Day (LKR)</label>
                  <input type="number" name="rate_per_day" class="form-control" min="500" required />
                </div>
                <div class="col-md-4">
                  <label class="form-label">Photo (optional)</label>
                  <input type="file" name="image" class="form-control" accept="image/*" />
                </div>
                <div class="col-md-2 d-flex align-items-end">
                  <button type="submit" class="btn btn-success w-100">Add Caregiver</button>
                </div>
              </div>
            </form>
          </div>

          <div class="admin-card">
            <h5 class="mb-3" style="color: #006666;">All Caregivers</h5>
            <div class="table-responsive">
              <table class="table table-striped align-middle mb-0">
                <thead class="table-light">
                  <tr>
                    <th>Photo</th>
                    <th>Name</th>
                    <th>Specialty</th>
                    <th>Exp.</th>
                    <th>Rate / Day</th>
                    <th>Service Area</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($caregivers as $caregiver)
                    <tr>
                      <td>
                        <img src="{{ $caregiver->imageUrl() }}" alt="{{ $caregiver->name }}" class="thumb-sm" />
                      </td>
                      <td class="fw-semibold">{{ $caregiver->name }}</td>
                      <td>{{ $caregiver->specialty }}</td>
                      <td>{{ $caregiver->experience_years }} yrs</td>
                      <td>Rs. {{ number_format($caregiver->rate_per_day) }}</td>
                      <td>{{ $caregiver->service_area }}</td>
                      <td>
                        <div class="d-flex gap-2">
                          <button
                            type="button"
                            class="btn btn-sm btn-outline-primary"
                            data-bs-toggle="modal"
                            data-bs-target="#editCaregiverModal{{ $caregiver->id }}"
                          >
                            Edit
                          </button>
                          <form action="{{ route('admin.caregivers.destroy', $caregiver) }}" method="POST" onsubmit="return confirm('Delete this caregiver?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                          </form>
                        </div>
                      </td>
                    </tr>

                    <!-- Edit Caregiver Modal -->
                    <div class="modal fade" id="editCaregiverModal{{ $caregiver->id }}" tabindex="-1">
                      <div class="modal-dialog">
                        <div class="modal-content">
                          <form action="{{ route('admin.caregivers.update', $caregiver) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="modal-header">
                              <h5 class="modal-title">Edit Caregiver</h5>
                              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                              <div class="mb-3">
                                <label class="form-label">Name</label>
                                <input type="text" name="name" class="form-control" value="{{ $caregiver->name }}" required />
                              </div>
                              <div class="mb-3">
                                <label class="form-label">Specialty</label>
                                <input type="text" name="specialty" class="form-control" value="{{ $caregiver->specialty }}" required />
                              </div>
                              <div class="row g-2 mb-3">
                                <div class="col-6">
                                  <label class="form-label">Experience (Years)</label>
                                  <input type="number" name="experience_years" class="form-control" value="{{ $caregiver->experience_years }}" min="0" required />
                                </div>
                                <div class="col-6">
                                  <label class="form-label">Rate / Day (LKR)</label>
                                  <input type="number" name="rate_per_day" class="form-control" value="{{ $caregiver->rate_per_day }}" min="500" required />
                                </div>
                              </div>
                              <div class="mb-3">
                                <label class="form-label">Service Area</label>
                                <input type="text" name="service_area" class="form-control" value="{{ $caregiver->service_area }}" required />
                              </div>
                              <div class="mb-0">
                                <label class="form-label">Replace Photo (optional)</label>
                                <input type="file" name="image" class="form-control" accept="image/*" />
                              </div>
                            </div>
                            <div class="modal-footer">
                              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                              <button type="submit" class="btn btn-primary">Save Changes</button>
                            </div>
                          </form>
                        </div>
                      </div>
                    </div>
                  @endforeach
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- Products Management -->
        <div class="tab-pane fade" id="products-pane" role="tabpanel">
          <div class="admin-card mb-4">
            <h5 class="mb-3" style="color: #006666;">Add New Product</h5>
            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
              @csrf
              <div class="row g-3">
                <div class="col-md-4">
                  <label class="form-label">Product Name</label>
                  <input type="text" name="name" class="form-control" required />
                </div>
                <div class="col-md-2">
                  <label class="form-label">Price (LKR)</label>
                  <input type="number" name="price" class="form-control" min="1" required />
                </div>
                <div class="col-md-2">
                  <label class="form-label">Stock</label>
                  <input type="number" name="stock" class="form-control" min="0" required />
                </div>
                <div class="col-md-4">
                  <label class="form-label">Product Image (optional)</label>
                  <input type="file" name="image" class="form-control" accept="image/*" />
                </div>
                <div class="col-md-10">
                  <label class="form-label">Description</label>
                  <input type="text" name="description" class="form-control" required />
                </div>
                <div class="col-md-2 d-flex align-items-end">
                  <button type="submit" class="btn btn-success w-100">Add Product</button>
                </div>
              </div>
            </form>
          </div>

          <div class="admin-card">
            <h5 class="mb-3" style="color: #006666;">All Products</h5>
            <div class="table-responsive">
              <table class="table table-striped align-middle mb-0">
                <thead class="table-light">
                  <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($products as $product)
                    <tr>
                      <td>
                        <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" class="thumb-sm" />
                      </td>
                      <td class="fw-semibold">{{ $product->name }}</td>
                      <td>{{ $product->description }}</td>
                      <td class="text-success fw-semibold">Rs. {{ number_format($product->price) }}</td>
                      <td>{{ $product->stock }}</td>
                      <td>
                        <div class="d-flex gap-2">
                          <button
                            type="button"
                            class="btn btn-sm btn-outline-primary"
                            data-bs-toggle="modal"
                            data-bs-target="#editProductModal{{ $product->id }}"
                          >
                            Edit
                          </button>
                          <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Delete this product?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                          </form>
                        </div>
                      </td>
                    </tr>

                    <!-- Edit Product Modal -->
                    <div class="modal fade" id="editProductModal{{ $product->id }}" tabindex="-1">
                      <div class="modal-dialog">
                        <div class="modal-content">
                          <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="modal-header">
                              <h5 class="modal-title">Edit Product</h5>
                              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                              <div class="mb-3">
                                <label class="form-label">Name</label>
                                <input type="text" name="name" class="form-control" value="{{ $product->name }}" required />
                              </div>
                              <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea name="description" rows="2" class="form-control" required>{{ $product->description }}</textarea>
                              </div>
                              <div class="row g-2 mb-3">
                                <div class="col-6">
                                  <label class="form-label">Price (LKR)</label>
                                  <input type="number" name="price" class="form-control" value="{{ $product->price }}" min="1" required />
                                </div>
                                <div class="col-6">
                                  <label class="form-label">Stock</label>
                                  <input type="number" name="stock" class="form-control" value="{{ $product->stock }}" min="0" required />
                                </div>
                              </div>
                              <div class="mb-0">
                                <label class="form-label">Replace Image (optional)</label>
                                <input type="file" name="image" class="form-control" accept="image/*" />
                              </div>
                            </div>
                            <div class="modal-footer">
                              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                              <button type="submit" class="btn btn-primary">Save Changes</button>
                            </div>
                          </form>
                        </div>
                      </div>
                    </div>
                  @endforeach
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- Bookings Management -->
        <div class="tab-pane fade" id="bookings-pane" role="tabpanel">
          <div class="admin-card">
            <h5 class="mb-3" style="color: #006666;">Customer Caregiver Bookings</h5>
            @if ($bookings->isEmpty())
              <p class="text-muted mb-0">No caregiver bookings yet.</p>
            @else
              <div class="table-responsive">
                <table class="table table-striped align-middle mb-0">
                  <thead class="table-light">
                    <tr>
                      <th>#</th>
                      <th>Customer</th>
                      <th>Caregiver</th>
                      <th>Patient</th>
                      <th>District</th>
                      <th>Preferred Date &amp; Time</th>
                      <th>Status</th>
                      <th>Update Status</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach ($bookings as $booking)
                      <tr>
                        <td>{{ $booking->id }}</td>
                        <td>
                          {{ $booking->name }}<br />
                          <small class="text-muted">{{ $booking->email }} | {{ $booking->phone }}</small>
                        </td>
                        <td>{{ $booking->caregiver?->name ?? 'Any Available' }}</td>
                        <td>
                          {{ $booking->patient_name }} ({{ $booking->gender }}, {{ $booking->age }})<br />
                          <small class="text-muted">{{ $booking->state }}</small>
                        </td>
                        <td>{{ $booking->district }}</td>
                        <td>{{ $booking->preferred_date }} at {{ $booking->preferred_time }}</td>
                        <td>
                          <span class="badge {{ $booking->statusBadgeClass() }}">{{ $booking->status }}</span>
                        </td>
                        <td>
                          <form action="{{ route('admin.bookings.status', $booking) }}" method="POST" class="d-flex gap-1">
                            @csrf
                            @method('PATCH')
                            <select name="status" class="form-select form-select-sm">
                              @foreach (\App\Models\Booking::STATUSES as $status)
                                <option value="{{ $status }}" {{ $booking->status === $status ? 'selected' : '' }}>
                                  {{ $status }}
                                </option>
                              @endforeach
                            </select>
                            <button type="submit" class="btn btn-sm btn-primary">Save</button>
                          </form>
                        </td>
                      </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
            @endif
          </div>
        </div>

        <!-- Orders Management -->
        <div class="tab-pane fade" id="orders-pane" role="tabpanel">
          <div class="admin-card">
            <h5 class="mb-3" style="color: #006666;">Customer Shop Orders</h5>
            @if ($orders->isEmpty())
              <p class="text-muted mb-0">No shop orders yet.</p>
            @else
              <div class="table-responsive">
                <table class="table table-striped align-middle mb-0">
                  <thead class="table-light">
                    <tr>
                      <th>Order #</th>
                      <th>Customer</th>
                      <th>Items</th>
                      <th>Delivery &amp; Payment</th>
                      <th>Total</th>
                      <th>Status</th>
                      <th>Update Status</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach ($orders as $order)
                      <tr>
                        <td>#{{ $order->id }}</td>
                        <td>
                          {{ $order->user->name }}<br />
                          <small class="text-muted">{{ $order->user->email }}</small>
                        </td>
                        <td>
                          <ul class="list-unstyled mb-0 small">
                            @foreach ($order->items as $item)
                              <li>{{ $item->product_name }} &times; {{ $item->quantity }}</li>
                            @endforeach
                          </ul>
                        </td>
                        <td>
                          {{ $order->delivery_address }}<br />
                          <small class="text-muted">{{ $order->phone }} | {{ $order->payment_method }}</small>
                        </td>
                        <td class="fw-bold text-success">Rs. {{ number_format($order->total_amount) }}</td>
                        <td>
                          <span class="badge {{ $order->statusBadgeClass() }}">{{ $order->status }}</span>
                        </td>
                        <td>
                          <form action="{{ route('admin.orders.status', $order) }}" method="POST" class="d-flex gap-1">
                            @csrf
                            @method('PATCH')
                            <select name="status" class="form-select form-select-sm">
                              @foreach (\App\Models\Order::STATUSES as $status)
                                <option value="{{ $status }}" {{ $order->status === $status ? 'selected' : '' }}>
                                  {{ $status }}
                                </option>
                              @endforeach
                            </select>
                            <button type="submit" class="btn btn-sm btn-primary">Save</button>
                          </form>
                        </td>
                      </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
            @endif
          </div>
        </div>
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
