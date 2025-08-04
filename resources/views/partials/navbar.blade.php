@php
    $cartCount = collect(session('cart', []))->sum('quantity');
@endphp

<style>
  .navbar-carelink {
    background-color: #006666 !important;
  }
  .navbar-carelink .nav-link {
    color: #ffffff !important;
  }
  .navbar-carelink .nav-link:hover {
    color: #ffc107 !important;
  }
</style>

<nav class="navbar navbar-expand-lg navbar-dark sticky-top navbar-carelink">
  <div class="container">
    <a class="navbar-brand fw-bold d-flex align-items-center" href="/">
      <img
        src="{{ asset('images/logo.png') }}"
        width="45"
        height="45"
        class="me-2 rounded-circle"
        alt="Care Link Logo"
      />
      Care Link
    </a>
    <button
      class="navbar-toggler"
      type="button"
      data-bs-toggle="collapse"
      data-bs-target="#mainNav"
      aria-controls="mainNav"
      aria-expanded="false"
      aria-label="Toggle navigation"
    >
      <span class="navbar-toggler-icon"></span>
    </button>
    <div id="mainNav" class="collapse navbar-collapse justify-content-end">
      <ul class="navbar-nav align-items-lg-center gap-lg-1">
        <li class="nav-item">
          <a class="nav-link" href="/">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/caregiver">Caregivers</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/book">Book Caregiver</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/sell">Shop</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/service">Service Area</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/careblog">Careblog</a>
        </li>

        @guest
          <li class="nav-item">
            <a class="nav-link" href="/log">Login</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="/regist">Register</a>
          </li>
        @endguest

        @auth
          @if (auth()->user()->isAdmin())
            <li class="nav-item">
              <a class="nav-link fw-semibold text-warning" href="{{ route('admin.dashboard') }}">
                Admin Dashboard
              </a>
            </li>
          @else
            <li class="nav-item">
              <a class="nav-link" href="{{ route('cart.index') }}">
                Cart ({{ $cartCount }})
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link fw-semibold text-warning" href="{{ route('dashboard') }}">
                My Dashboard
              </a>
            </li>
          @endif

          <li class="nav-item ms-lg-2">
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
              @csrf
              <button type="submit" class="btn btn-warning btn-sm fw-semibold">
                Logout
              </button>
            </form>
          </li>
        @endauth
      </ul>
    </div>
  </div>
</nav>
