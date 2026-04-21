<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">

    <!-- Logo -->
    <a class="navbar-brand fw-bold text-warning d-flex align-items-center gap-2" href="/">
      <img src="{{ asset('images/logo.png') }}" 
           alt="logo" 
           width="35" 
           height="35"
           style="border-radius: 50%;">
    </a>

    <!-- Hamburger -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Menu -->
    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav">

        <li class="nav-item">
          <a class="nav-link text-warning fw-bold" href="/">Home</a>
        </li>

        <li class="nav-item">
          <a class="nav-link text-warning fw-bold" href="/about">About</a>
        </li>

        <li class="nav-item">
          <a class="nav-link text-warning fw-bold" href="/skills">Skills</a>
        </li>

        <li class="nav-item">
          <a class="nav-link text-warning fw-bold" href="/projects">Projects</a>
        </li>

        <li class="nav-item">
          <a class="nav-link text-warning fw-bold" href="/contact">Contact</a>
        </li>

      </ul>
    </div>

  </div>
</nav>