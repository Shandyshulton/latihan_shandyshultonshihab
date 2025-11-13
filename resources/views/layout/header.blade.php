<nav class="navbar navbar-expand-lg navbar-dark bg-dark" style="padding: 0 !important;">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('home') }}">
            <img src="{{ asset('img/logo.png') }}" alt="EduFun Logo" height="40" class="me-2">
            EduFun
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown"
                aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNavDropdown">
            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link @yield('menuHome')" href="{{ route('home') }}">Home</a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle @yield('menuCategory')" href="#" role="button"
                       data-bs-toggle="dropdown">
                        Category
                    </a>
                    <ul class="dropdown-menu">
                        @forelse ($categories ?? [] as $cat)
                            <li><a class="dropdown-item"
                                   href="{{ route('category.show', $cat->slug) }}">{{ $cat->name }}</a></li>
                        @empty
                            <li><span class="dropdown-item">No categories</span></li>
                        @endforelse
                    </ul>
                </li>

                <li class="nav-item">
                    <a class="nav-link @yield('menuWriters')" href="{{ route('writers.index') }}">Writers</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link @yield('menuAbout')" href="{{ route('about') }}">About Us</a>
                </li>

            </ul>
        </div>
    </div>
</nav>
