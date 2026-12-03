<header class="navbar">

    <div class="navbar-container">

        <a href="<?= AppUrl::basePath() ?>/" class="navbar-logo">

            <img
                src="<?= AppUrl::basePath() ?>/assets/images/logo.png"
                alt="AVIGRO">

        </a>


        <button
            type="button"
            class="navbar-toggle"
            hidden
            aria-expanded="false"
            aria-controls="navbar-publica"
        >
            <span class="navbar-toggle-icon" aria-hidden="true"></span>
            Menu
        </button>

        <nav id="navbar-publica" class="navbar-nav" aria-label="Navegação principal">

            <ul class="navbar-menu">

                <li>
                    <a href="<?= AppUrl::basePath() ?>/">
                        Home
                    </a>
                </li>

                <li>
                    <a href="<?= AppUrl::basePath() ?>/index.php?route=empresa">
                        Empresa
                    </a>
                </li>

                <li>
                    <a href="<?= AppUrl::basePath() ?>/index.php?route=produtos">
                        Produtos
                    </a>
                </li>

                <li>
                    <a href="<?= AppUrl::basePath() ?>/index.php?route=receitas">
                        Receitas
                    </a>
                </li>

                <li>
                    <a href="<?= AppUrl::basePath() ?>/index.php?route=social">
                        Social
                    </a>
                </li>

                <li>
                    <a href="<?= AppUrl::basePath() ?>/index.php?route=trabalhe-conosco">
                        Trabalhe Conosco
                    </a>
                </li>

                <li>
                    <a href="<?= AppUrl::basePath() ?>/#contato">
                        Contato
                    </a>
                </li>

            </ul>

        </nav>

    </div>

</header>
