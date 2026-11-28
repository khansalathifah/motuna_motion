
<nav class="navbar sm:navbar-expand bg-1 fg-2">
    <div class="container-fluid">

        <a class="navbar-brand" href="index.php">
            Navbar
        </a>

        <button
            class="btn-icon navbar-toggler"
            type="button"
            data-bs-toggle="drawer"
            data-bs-target="#navbarNavAltMarkup"
            aria-controls="navbarNavAltMarkup"
            aria-label="Toggle navigation">

            <span class="navbar-toggler-icon" aria-hidden="true"></span>
        </button>

        <dialog
            class="drawer drawer-end"
            id="navbarNavAltMarkup"
            aria-labelledby="navbarNavAltMarkupLabel">

            <div class="drawer-header">
                <h5 class="drawer-title" id="navbarNavAltMarkupLabel">
                    Menu
                </h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="drawer"
                    aria-label="Close">
                </button>
            </div>

            <div class="drawer-body">
                <div class="nav nav-pills navbar-nav">

                    <a class="nav-link active" href="/motuna_motion/index.php">
                        Home
                    </a>

                    <a class="nav-link" href="/motuna_motion/pages/features.php">
                        Features
                    </a>

                    <a class="nav-link" href="/motuna_motion/pages/pricing.php">
                        Pricing
                    </a>
                    <a class="nav-link disabled" aria-disabled="true">
                        Disabled
                    </a>

                </div>
            </div>
        </dialog>

    </div>
</nav>
