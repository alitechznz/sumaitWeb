<nav class="navbar navbar-expand-lg navbar-light bg-light" aria-label="Main navigation">
    <div class="container">
      <a class="navbar-brand fw-bold" href="/">SUMAIT</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-controls="nav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="nav">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item"><a class="nav-link" href="{{ route('news.index') }}">News</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('events.index') }}">Events</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('programs') }}">Programs</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('staff.index') }}">Staff</a></li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="about" data-bs-toggle="dropdown" aria-expanded="false">About</a>
            <ul class="dropdown-menu" aria-labelledby="about">
              <li><a class="dropdown-item" href="{{ route('page','about') }}">University</a></li>
              <li><a class="dropdown-item" href="{{ route('page','admissions') }}">Admissions</a></li>
              <li><a class="dropdown-item" href="{{ route('page','research') }}">Research</a></li>
              <li><a class="dropdown-item" href="{{ route('page','contact') }}">Contact</a></li>
            </ul>
          </li>
        </ul>
        <livewire:search-box />
      </div>
    </div>
  </nav>