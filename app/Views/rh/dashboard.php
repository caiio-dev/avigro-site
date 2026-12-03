<?php

$escape =
    function ($valor): string {

        return htmlspecialchars(
            (string) $valor,
            ENT_QUOTES,
            'UTF-8'
        );
    };


$nomeUsuario =
    $escape(
        $usuarioRh['nome']
        ?? ''
    );


$novosCandidatos =
    (int) (
        $dashboard['novos_candidatos']
        ?? 0
    );


$bancoTalentos =
    (int) (
        $dashboard['banco_talentos']
        ?? 0
    );


$vagasAbertas =
    (int) (
        $dashboard['vagas_abertas']
        ?? 0
    );


$candidaturasHoje =
    (int) (
        $dashboard['candidaturas_hoje']
        ?? 0
    );


/* ========================================
   MENU ATIVO
======================================== */

$activePage =
    'dashboard';

?>

<!DOCTYPE html>

<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <meta
        name="robots"
        content="noindex, nofollow"
    >

    <title>
        AVIGRO | Painel RH
    </title>


    <link
        rel="stylesheet"
        href="<?= AppUrl::basePath() ?>/assets/css/rh.css"
    >


    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >

</head>


<body class="rh-panel-body">


    <div class="rh-layout">


        <!-- ========================================
             SIDEBAR
        ======================================== -->

        <?php

        require __DIR__
            . '/partials/sidebar.php';

        ?>


        <!-- ========================================
             CONTEÚDO
        ======================================== -->

        <main class="rh-main">


            <!-- ========================================
                 TOPO
            ======================================== -->

            <header class="rh-topbar">


                <div>

                    <span class="rh-small-label">
                        PAINEL RH
                    </span>

                    <h1>
                        Olá, <?= $nomeUsuario ?>
                    </h1>

                </div>


                <div class="rh-user">


                    <div class="rh-user-avatar">

                        <i class="fa-solid fa-user"></i>

                    </div>


                    <div>

                        <strong>
                            <?= $nomeUsuario ?>
                        </strong>

                        <span>
                            Recursos Humanos
                        </span>

                    </div>


                </div>


            </header>


            <!-- ========================================
                 CARDS
            ======================================== -->

            <section class="rh-dashboard-cards">


                <!-- NOVOS CANDIDATOS -->

                <article class="rh-dashboard-card">


                    <div class="rh-dashboard-card-icon">

                        <i class="fa-solid fa-user-plus"></i>

                    </div>


                    <div>

                        <span>
                            Novos candidatos
                        </span>

                        <strong>
                            <?= $novosCandidatos ?>
                        </strong>

                    </div>


                </article>


                <!-- BANCO DE TALENTOS -->

                <article class="rh-dashboard-card">


                    <div class="rh-dashboard-card-icon">

                        <i class="fa-solid fa-database"></i>

                    </div>


                    <div>

                        <span>
                            Banco de Talentos
                        </span>

                        <strong>
                            <?= $bancoTalentos ?>
                        </strong>

                    </div>


                </article>


                <!-- VAGAS -->

                <article class="rh-dashboard-card">


                    <div class="rh-dashboard-card-icon">

                        <i class="fa-solid fa-briefcase"></i>

                    </div>


                    <div>

                        <span>
                            Vagas abertas
                        </span>

                        <strong>
                            <?= $vagasAbertas ?>
                        </strong>

                    </div>


                </article>


                <!-- CANDIDATURAS HOJE -->

                <article class="rh-dashboard-card">


                    <div class="rh-dashboard-card-icon">

                        <i class="fa-solid fa-calendar-day"></i>

                    </div>


                    <div>

                        <span>
                            Candidaturas hoje
                        </span>

                        <strong>
                            <?= $candidaturasHoje ?>
                        </strong>

                    </div>


                </article>


            </section>


            <!-- ========================================
                 PAINEL PRINCIPAL
            ======================================== -->

            <section class="rh-welcome">


                <div>


                    <span class="rh-small-label">
                        RECRUTAMENTO
                    </span>


                    <h2>
                        Painel de recrutamento AVIGRO
                    </h2>


                    <p>

                        Aqui o RH poderá acompanhar candidatos,
                        consultar o Banco de Talentos, gerenciar
                        vagas e acompanhar os processos seletivos.

                    </p>


                </div>


                <div class="rh-welcome-icon">

                    <i class="fa-solid fa-people-group"></i>

                </div>


            </section>


        </main>


    </div>


</body>

</html>