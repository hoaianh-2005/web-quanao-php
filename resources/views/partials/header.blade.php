<!-- Start Header/Navigation -->
<nav class="custom-navbar navbar navbar navbar-expand-md navbar-dark bg-dark" aria-label="Furni navigation bar">
    <div class="container">
        <a class="navbar-brand" href="index.html">Furni<span>.</span></a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarsFurni"
            aria-controls="navbarsFurni" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarsFurni">
            <ul class="custom-navbar-nav navbar-nav ms-auto mb-2 mb-md-0">
                @foreach ($menu as $row)
                    @php $mc = \App\Query\Query::MenuCon($row['id']); @endphp
                    @if ($mc->isEmpty())
                        <li class="nav-item">
                            <a class="nav-link"
                                href="/bt/public/{{ $row['slug'] == '/' ? '' : $row['slug'] }}">{{ $row['name'] }}</a>
                        </li>
                    @else
                        <li class="nav-item dropdown">
                            <a href="/bt/public/{{ $row['slug'] == '/' ? '' : $row['slug'] }}" class="nav-link dropdown-toggle"
                                id="navbarDropdown{{ $row['id'] }}" role="button" data-bs-toggle="dropdown"
                                aria-expanded="false">
                                {{ $row['name'] }}
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="navbarDropdown{{ $row['id'] }}">
                                @foreach ($mc as $con)
                                    <li><a class="dropdown-item" href="/bt/public/{{ $con['slug'] }}">{{ $con['name'] }}</a></li>
                                @endforeach
                            </ul>
                        </li>
                    @endif
                @endforeach
            </ul>

            <ul class="custom-navbar-cta navbar-nav mb-2 mb-md-0 ms-5">
                <li>
                    @auth
                        <a class="nav-link" href="{{ url('dang-xuat') }}"><img src="images/user.svg"></a>
                    @endauth
                    @guest
                        <a class="nav-link" href="{{ url('dang-nhap') }}"><img src="images/user.svg"></a>
                    @endguest
                </li>
                <li><a class="nav-link" href="{{ url('gio-hang') }}"><img src="images/cart.svg"></a></li>
                <li class="nav-item">
                    <a href="javascript:void(0)" class="nav-link search-toggle">
                        <img src="images/search.svg" alt="Search" width="20">
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="search_input_box" id="search_input_box" style="display: none;">
    <div class="container">
        <form method="get" action="{{ url('tim-kiem') }}" class="d-flex justify-content-between search-form">
            <input type="text" name="s" class="form-control" id="search_input" placeholder="Search Here..." required>
            <button type="submit" class="btn"><i class="bi bi-search"></i></button>
            <span class="lnr lnr-cross" id="close_search" title="Close Search"></span>
        </form>
    </div>
</div>
<!-- End Header/Navigation -->

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const toggleBtn = document.querySelector('.search-toggle');
        const searchBox = document.getElementById('search_input_box');
        const closeBtn = document.getElementById('close_search');
        const input = document.getElementById('search_input');

        toggleBtn.addEventListener('click', () => {
            searchBox.style.display = 'block';
            setTimeout(() => input.focus(), 100);
        });

        closeBtn.addEventListener('click', () => {
            searchBox.style.display = 'none';
        });

        document.addEventListener('click', (e) => {
            if (!searchBox.contains(e.target) && !toggleBtn.contains(e.target)) {
                searchBox.style.display = 'none';
            }
        });
    });
</script>