<nav class="navbar navbar-expand-lg bg-light">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">Navbar</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNavDropdown">
        <ul class="navbar-nav">
          <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="/">Home</a>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Category
            </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="/category/1">Interactive Multimedia</a></li>
              <li><a class="dropdown-item" href="/category/2">Software Engineering</a></li>
            </ul>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="/writers">Writers</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">About Us</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="/popular">Popular</a>
          </li>
          {{-- <a href="">

        </a> --}}
        <form class="d-flex" action="/search" method="GET">
            <input class="form-control me-2" type="text" name="keyword" placeholder="Search">
            <button class="btn btn-outline-success" type="submit">Search</button>
        </form>

        {{-- <form class="d-flex" action="/search" onSubmit("")>
            <input class="form-control me-2" type="text" name="keyword" placeholder="Search">
            <button class="btn btn-outline-success" type="submit">Search</button>
        </form> --}}

        </ul>
      </div>
    </div>
  </nav>
