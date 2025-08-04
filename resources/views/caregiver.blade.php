<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Meet Your Caregivers | Care Link</title>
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

      .card img {
        height: 360px;
        object-fit: cover;
        width: 100%;
        display: block;
      }

      .card {
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        display: flex;
        flex-direction: column;
        height: 100%;
      }

      .card-body {
        flex-grow: 1;
      }

      .header-section {
        background-color: #006666;
        color: white;
        padding: 40px 0;
        text-align: center;
      }

      footer {
        background-color: #212529;
        color: white;
      }
    </style>
  </head>
  <body>
    @include('partials.navbar')

    <div class="header-section">
      <h1>Meet Your <span class="text-warning">Caregivers</span></h1>
      <p>Our professional and compassionate caregivers are here for you.</p>
    </div>

    <div class="main-content">
      <div class="container my-5">
        @if ($caregivers->isEmpty())
          <div class="alert alert-info text-center">
            No caregivers are currently listed. Please check back soon.
          </div>
        @else
          <div class="row g-4">
            @foreach ($caregivers as $caregiver)
              <div class="col-md-4">
                <div class="card h-100">
                  <img
                    src="{{ $caregiver->imageUrl() }}"
                    class="card-img-top"
                    alt="{{ $caregiver->name }}"
                  />
                  <div class="card-body">
                    <h5 class="card-title fw-bold">{{ $caregiver->name }}</h5>
                    <p class="card-text text-muted mb-2">
                      {{ $caregiver->specialty }}
                    </p>
                    <ul class="list-unstyled small mb-0">
                      <li><strong>Experience:</strong> {{ $caregiver->experience_years }} years</li>
                      <li><strong>Service Area:</strong> {{ $caregiver->service_area }}</li>
                      <li class="text-success fw-semibold mt-1">
                        Rs. {{ number_format($caregiver->rate_per_day) }} / day
                      </li>
                    </ul>
                  </div>
                  <div class="card-footer text-center bg-white border-top-0 pb-3">
                    <a
                      href="{{ route('bookings.create', ['caregiver_id' => $caregiver->id]) }}"
                      class="btn btn-primary w-100"
                    >
                      Book Now
                    </a>
                  </div>
                </div>
              </div>
            @endforeach
          </div>
        @endif
      </div>
    </div>

    <footer class="py-4">
      <div class="container text-center">
        <p class="mb-1">&copy; 2025 Care Link. All Rights Reserved.</p>
        <small>Contact us: carelink@gmail.com | Tel: 0762119014</small>
      </div>
    </footer>
  </body>
</html>
