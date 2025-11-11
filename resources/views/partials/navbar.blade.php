
<header>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow p-3 mb-4">
        <div class="container-fluid">
            <a class="navbar-brand" href={{ route('home') }}>Home</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('unitra.room') }}">Rooms</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('unitra.propertypage') }}">Property</a>
                    </li>
                    
                </ul>
            </div>
        </div>
    </nav>
</header>
