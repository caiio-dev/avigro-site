<?php

$escape =
    function ($valor): string {

        return htmlspecialchars(
            (string) $valor,
            ENT_QUOTES,
            'UTF-8'
        );
    };


$activePage = 'vagas';

$nomeUsuario =
    $escape(
        RhAuth::userName()
    );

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
        AVIGRO | Vagas
    </title>


    <link
        rel="stylesheet"
        href="<?= AppUrl::basePath() ?>/assets/css/rh.css"
    >


    <link
        rel="stylesheet"
        href="<?= AppUrl::basePath() ?>/assets/css/rh-vagas.css"
    >


    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >

</head>


<body class="rh-panel-body">


<div class="rh-layout">


    <?php

    require __DIR__
        . '/partials/sidebar.php';

    ?>


    <main class="rh-main">


        <header class="rh-topbar">


            <div>

                <span class="rh-small-label">
                    RECRUTAMENTO
                </span>

                <h1>
                    Vagas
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


        <!-- CABEÇALHO -->

        <div class="rh-vagas-heading">

            <div>

                <h2>
                    Gerenciar vagas
                </h2>

                <p>
                    Cadastre, publique e encerre oportunidades
                    exibidas no site da AVIGRO.
                </p>

            </div>


            <a
                href="<?= AppUrl::basePath() ?>/index.php?route=rh/vaga/nova"
                class="rh-new-vaga"
            >

                <i class="fa-solid fa-plus"></i>

                Nova vaga

            </a>

        </div>


        <!-- SUCESSO -->

        <?php if (
            $flashSuccess !== ''
        ): ?>

            <div class="rh-vaga-alert rh-vaga-alert-success">

                <i class="fa-solid fa-circle-check"></i>

                <?= $escape(
                    $flashSuccess
                ) ?>

            </div>

        <?php endif; ?>


        <!-- ERRO -->

        <?php if (
            $flashError !== ''
        ): ?>

            <div class="rh-vaga-alert rh-vaga-alert-error">

                <i class="fa-solid fa-circle-exclamation"></i>

                <?= $escape(
                    $flashError
                ) ?>

            </div>

        <?php endif; ?>


        <!-- LISTAGEM -->

        <section class="rh-vagas-card">


            <?php if (
                empty(
                    $vagas
                )
            ): ?>

                <div class="rh-vagas-empty">

                    <i class="fa-solid fa-briefcase"></i>

                    <h3>
                        Nenhuma vaga cadastrada
                    </h3>

                    <p>
                        Crie a primeira vaga para começar.
                    </p>

                </div>


            <?php else: ?>


                <div class="rh-vagas-table-scroll">


                    <table class="rh-vagas-table">


                        <thead>

                        <tr>

                            <th>
                                Vaga
                            </th>

                            <th>
                                Setor
                            </th>

                            <th>
                                Status
                            </th>

                            <th>
                                Candidatos
                            </th>

                            <th>
                                Criada em
                            </th>

                            <th>
                                Ações
                            </th>

                        </tr>

                        </thead>


                        <tbody>


                        <?php foreach (
                            $vagas
                            as $vaga
                        ): ?>


                            <tr>


                                <td>

                                    <div class="rh-vaga-title">

                                        <strong>

                                            <?= $escape(
                                                $vaga['titulo']
                                            ) ?>

                                        </strong>

                                        <span>

                                            <?= $escape(
                                                $vaga['localizacao']
                                            ) ?>

                                        </span>

                                    </div>

                                </td>


                                <td>

                                    <?= $escape(
                                        $vaga['setor']
                                    ) ?>

                                </td>


                                <td>

                                    <span
                                        class="rh-vaga-status rh-vaga-status-<?= $escape(
                                            $vaga['status']
                                        ) ?>"
                                    >

                                        <?php

                                        echo match (
                                            $vaga['status']
                                        ) {

                                            'publicada' =>
                                                'Publicada',

                                            'encerrada' =>
                                                'Encerrada',

                                            default =>
                                                'Rascunho',
                                        };

                                        ?>

                                    </span>

                                </td>


                                <td>

                                    <strong>

                                        <?= (int) $vaga[
                                            'total_candidaturas'
                                        ] ?>

                                    </strong>

                                </td>


                                <td>

                                    <?= $escape(
                                        date(
                                            'd/m/Y',
                                            strtotime(
                                                $vaga['criado_em']
                                            )
                                        )
                                    ) ?>

                                </td>


                                <td>


                                    <div class="rh-vaga-actions">


                                        <!-- EDITAR -->

                                        <a
                                            href="<?= AppUrl::basePath() ?>/index.php?route=rh/vaga/editar&id=<?= (int) $vaga['id'] ?>"
                                            class="rh-vaga-action"
                                            title="Editar"
                                        >

                                            <i class="fa-solid fa-pen"></i>

                                        </a>


                                        <!-- PUBLICAR -->

                                        <?php if (
                                            $vaga['status']
                                            !== 'publicada'
                                        ): ?>


                                            <form
                                                method="POST"
                                                action="<?= AppUrl::basePath() ?>/index.php?route=rh/vaga/status"
                                            >

                                                <input
                                                    type="hidden"
                                                    name="csrf_token"
                                                    value="<?= $escape(
                                                        $_SESSION['rh_csrf_token']
                                                    ) ?>"
                                                >

                                                <input
                                                    type="hidden"
                                                    name="id"
                                                    value="<?= (int) $vaga['id'] ?>"
                                                >

                                                <input
                                                    type="hidden"
                                                    name="status"
                                                    value="publicada"
                                                >


                                                <button
                                                    type="submit"
                                                    class="rh-vaga-action rh-vaga-action-publish"
                                                    title="Publicar"
                                                >

                                                    <i class="fa-solid fa-globe"></i>

                                                </button>

                                            </form>


                                        <?php endif; ?>


                                        <!-- ENCERRAR -->

                                        <?php if (
                                            $vaga['status']
                                            === 'publicada'
                                        ): ?>


                                            <form
                                                method="POST"
                                                action="<?= AppUrl::basePath() ?>/index.php?route=rh/vaga/status"
                                                onsubmit="return confirm('Tem certeza que deseja encerrar esta vaga? Ela deixará de aparecer no site público.');"
                                            >

                                                <input
                                                    type="hidden"
                                                    name="csrf_token"
                                                    value="<?= $escape(
                                                        $_SESSION['rh_csrf_token']
                                                    ) ?>"
                                                >

                                                <input
                                                    type="hidden"
                                                    name="id"
                                                    value="<?= (int) $vaga['id'] ?>"
                                                >

                                                <input
                                                    type="hidden"
                                                    name="status"
                                                    value="encerrada"
                                                >


                                                <button
                                                    type="submit"
                                                    class="rh-vaga-action rh-vaga-action-close"
                                                    title="Encerrar"
                                                >

                                                    <i class="fa-solid fa-lock"></i>

                                                </button>

                                            </form>


                                        <?php endif; ?>


                                    </div>


                                </td>


                            </tr>


                        <?php endforeach; ?>


                        </tbody>


                    </table>


                </div>


            <?php endif; ?>


        </section>


    </main>


</div>


</body>

</html>