<?php

$activePage =
    $activePage
    ?? '';

?>

<aside class="rh-sidebar">


    <!-- ========================================
         MARCA
    ======================================== -->

    <div class="rh-sidebar-brand">


        <div class="rh-sidebar-logo">

            <i class="fa-solid fa-users-gear"></i>

        </div>


        <div>

            <strong>
                AVIGRO
            </strong>

            <span>
                Recursos Humanos
            </span>

        </div>


    </div>


    <!-- ========================================
         MENU
    ======================================== -->

    <nav class="rh-menu">


        <!-- DASHBOARD -->

        <a
            href="<?= AppUrl::basePath() ?>/index.php?route=rh"
            class="<?= $activePage === 'dashboard'
                ? 'active'
                : '' ?>"
        >

            <i class="fa-solid fa-chart-line"></i>

            <span>
                Dashboard
            </span>

        </a>


        <!-- CANDIDATOS -->

        <a
            href="<?= AppUrl::basePath() ?>/index.php?route=rh/candidatos"
            class="<?= $activePage === 'candidatos'
                ? 'active'
                : '' ?>"
        >

            <i class="fa-solid fa-users"></i>

            <span>
                Candidatos
            </span>

        </a>


        <!-- BANCO DE TALENTOS -->

        <a
            href="<?= AppUrl::basePath() ?>/index.php?route=rh/banco-talentos"
            class="<?= $activePage === 'banco-talentos'
                ? 'active'
                : '' ?>"
        >

            <i class="fa-solid fa-database"></i>

            <span>
                Banco de Talentos
            </span>

        </a>


        <!-- VAGAS -->

        <a
            href="<?= AppUrl::basePath() ?>/index.php?route=rh/vagas"
            class="<?= $activePage === 'vagas'
                ? 'active'
                : '' ?>"
        >

            <i class="fa-solid fa-briefcase"></i>

            <span>
                Vagas
            </span>

        </a>


        <!-- CONFIGURAÇÕES -->

        <a
            href="<?= AppUrl::basePath() ?>/index.php?route=rh/configuracoes"
            class="<?= $activePage === 'configuracoes'
                ? 'active'
                : '' ?>"
        >

            <i class="fa-solid fa-gear"></i>

            <span>
                Configurações
            </span>

        </a>


        <!-- RELATÓRIOS -->

        <a
            href="<?= AppUrl::basePath() ?>/index.php?route=rh/relatorios"
            class="<?= $activePage === 'relatorios'
                ? 'active'
                : '' ?>"
            <?= $activePage === 'relatorios' ? 'aria-current="page"' : '' ?>
        >

            <i class="fa-solid fa-chart-column"></i>

            <span>
                Relatórios
            </span>

        </a>


    </nav>


    <!-- ========================================
         RODAPÉ
    ======================================== -->

    <div class="rh-sidebar-footer">


        <form
            method="POST"
            action="<?= AppUrl::basePath() ?>/index.php?route=rh/logout"
        >


            <input
                type="hidden"
                name="rh_csrf_token"
                value="<?= htmlspecialchars(
                    $_SESSION['rh_csrf_token']
                    ?? '',
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>"
            >


            <button
                type="submit"
                class="rh-logout"
            >

                <i class="fa-solid fa-arrow-right-from-bracket"></i>

                <span>
                    Sair
                </span>

            </button>


        </form>


    </div>


</aside>
