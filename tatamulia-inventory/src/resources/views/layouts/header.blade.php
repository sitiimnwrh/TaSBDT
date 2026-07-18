<header class="topbar">

    <div>

        <h3>Warehouse Management System</h3>

        <small class="text-muted">
            Dashboard Monitoring Distribusi Data
        </small>

    </div>

    <div class="topbar-right">

        <button class="icon-btn">

            <i class="bi bi-bell-fill"></i>

        </button>

        <button class="icon-btn">

            <i class="bi bi-envelope-fill"></i>

        </button>

        <div class="profile-box">

            <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}&background=2563eb&color=fff">

            <div>

                <strong>{{ Auth::user()->name }}</strong>

                <br>

                <small>Administrator</small>

            </div>

        </div>

    </div>

</header>