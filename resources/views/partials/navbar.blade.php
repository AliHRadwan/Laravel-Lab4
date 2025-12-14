<nav class="navbar navbar-expand-lg bg-body-secondary px-3 py-3">
  <div class="container-fluid">
    <a class="navbar-brand" href="{{ route('welcome') }}">Products App</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link" aria-current="page" href="{{ route('products.home') }}">Products</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ route('products.createForm') }}">Create</a>
        </li>
      </ul>
      <form class="d-flex" role="search" action="{{ route('products.search') }}" method="GET">
        <input name="query" value="{{ $searchQuery ?? '' }}" class="form-control me-2" type="search" placeholder="Search" aria-label="Search"/>
        <button class="btn btn-outline-success" type="submit">Search</button>
      </form>
    </div>
  </div>
</nav>