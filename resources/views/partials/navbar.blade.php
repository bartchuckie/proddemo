<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="/">MyApp</a>

        <div>
            <ul class="navbar-nav">
                <li class="nav-item m-lg-2">
                    <a class="{{ request() ->is('/') ? 'active' : '' }}" href="/">Home</a>
                </li>

                <li class="nav-item">
                    <a class="{{ request() -> is('about') ? 'active' : '' }}" href="/about">About</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/products/create">cREATE Products</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/products/edit">Edit Products</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="about">About</a>
                </li>
            </ul>
        </div>
    </div>
</nav>