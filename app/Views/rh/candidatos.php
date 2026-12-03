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
        RhAuth::userName()
    );


$activePage =
    'candidatos';


function nomeAreaRh(
    string $area,
    array $areas
): string {

    if (
        isset(
            $areas[$area]
        )
    ) {

        return
            $areas[$area];
    }


    return
        $area !== ''
            ? $area
            : 'Não informado';
}


function nomeStatusRh(
    string $status,
    array $opcoes
): string {

    return
        $opcoes[$status]
        ?? ucfirst(
            str_replace(
                '-',
                ' ',
                $status
            )
        );
}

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
        AVIGRO | Candidatos
    </title>


    <link
        rel="stylesheet"
        href="<?= AppUrl::basePath() ?>/assets/css/rh.css"
    >


    <link
        rel="stylesheet"
        href="<?= AppUrl::basePath() ?>/assets/css/rh-candidatos.css"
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


        <!-- ========================================
             CABEÇALHO
        ======================================== -->

        <header class="rh-topbar">


            <div>

                <span class="rh-small-label">
                    RECRUTAMENTO
                </span>

                <h1>
                    Candidatos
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
             ERRO
        ======================================== -->

        <?php if (
            $flashError
            !== ''
        ): ?>

            <div class="rh-page-alert">

                <i class="fa-solid fa-circle-exclamation"></i>

                <span>

                    <?= $escape(
                        $flashError
                    ) ?>

                </span>

            </div>

        <?php endif; ?>


        <!-- ========================================
             FILTROS
        ======================================== -->

        <section class="rh-filter-card">


            <div class="rh-filter-title">

                <div>

                    <span class="rh-small-label">
                        FILTROS
                    </span>

                    <h2>
                        Localizar candidatos
                    </h2>

                </div>


                <span class="rh-results-count">

                    <?= count(
                        $candidatos
                    ) ?>

                    resultado(s)

                </span>

            </div>


            <form
                method="GET"
                action="<?= AppUrl::basePath() ?>/index.php"
                class="rh-filters"
            >


                <input
                    type="hidden"
                    name="route"
                    value="rh/candidatos"
                >


                <div class="rh-filter-field rh-filter-search">

                    <label for="nome">
                        Nome
                    </label>


                    <div class="rh-search-input">

                        <i class="fa-solid fa-magnifying-glass"></i>

                        <input
                            type="text"
                            id="nome"
                            name="nome"
                            value="<?= $escape(
                                $filtros['nome']
                            ) ?>"
                            placeholder="Buscar candidato..."
                        >

                    </div>

                </div>


                <div class="rh-filter-field">

                    <label for="vaga">
                        Vaga
                    </label>


                    <select
                        id="vaga"
                        name="vaga"
                    >

                        <option value="">
                            Todas
                        </option>


                        <option
                            value="__talentos__"
                            <?= (
                                $filtros['vaga']
                                === '__talentos__'
                            )
                                ? 'selected'
                                : ''
                            ?>
                        >
                            Banco de Talentos
                        </option>


                        <?php foreach (
                            $vagasFiltro
                            as $vagaFiltro
                        ): ?>

                            <option
                                value="<?= $escape(
                                    $vagaFiltro
                                ) ?>"
                                <?= (
                                    $filtros['vaga']
                                    === $vagaFiltro
                                )
                                    ? 'selected'
                                    : ''
                                ?>
                            >

                                <?= $escape(
                                    $vagaFiltro
                                ) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <div class="rh-filter-field">

                    <label for="area">
                        Área
                    </label>


                    <select
                        id="area"
                        name="area"
                    >

                        <option value="">
                            Todas
                        </option>


                        <?php foreach (
                            $areas
                            as $codigoArea
                            => $nomeArea
                        ): ?>

                            <option
                                value="<?= $escape(
                                    $codigoArea
                                ) ?>"
                                <?= (
                                    $filtros['area']
                                    === $codigoArea
                                )
                                    ? 'selected'
                                    : ''
                                ?>
                            >

                                <?= $escape(
                                    $nomeArea
                                ) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <div class="rh-filter-field">

                    <label for="status">
                        Status
                    </label>


                    <select
                        id="status"
                        name="status"
                    >

                        <option value="">
                            Todos
                        </option>


                        <?php foreach (
                            $statusOpcoes
                            as $codigoStatus
                            => $nomeStatus
                        ): ?>

                            <option
                                value="<?= $escape(
                                    $codigoStatus
                                ) ?>"
                                <?= (
                                    $filtros['status']
                                    === $codigoStatus
                                )
                                    ? 'selected'
                                    : ''
                                ?>
                            >

                                <?= $escape(
                                    $nomeStatus
                                ) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <div class="rh-filter-field">

                    <label for="data_inicio">
                        De
                    </label>

                    <input
                        type="date"
                        id="data_inicio"
                        name="data_inicio"
                        value="<?= $escape(
                            $filtros['data_inicio']
                        ) ?>"
                    >

                </div>


                <div class="rh-filter-field">

                    <label for="data_fim">
                        Até
                    </label>

                    <input
                        type="date"
                        id="data_fim"
                        name="data_fim"
                        value="<?= $escape(
                            $filtros['data_fim']
                        ) ?>"
                    >

                </div>


                <div class="rh-filter-actions">

                    <button
                        type="submit"
                        class="rh-filter-button"
                    >

                        <i class="fa-solid fa-filter"></i>

                        Filtrar

                    </button>


                    <a
                        href="<?= AppUrl::basePath() ?>/index.php?route=rh/candidatos"
                        class="rh-filter-clear"
                    >

                        Limpar filtros

                    </a>

                </div>


            </form>


        </section>


        <!-- ========================================
             TABELA
        ======================================== -->

        <section class="rh-table-card">


            <?php if (
                !empty(
                    $candidatos
                )
            ): ?>


                <div class="rh-table-scroll">


                    <table class="rh-candidates-table">


                        <thead>

                            <tr>

                                <th>
                                    Candidato
                                </th>

                                <th>
                                    Vaga / Origem
                                </th>

                                <th>
                                    Área
                                </th>

                                <th>
                                    Data
                                </th>

                                <th>
                                    Status
                                </th>

                                <th>
                                    Ações
                                </th>

                            </tr>

                        </thead>


                        <tbody>


                            <?php foreach (
                                $candidatos
                                as $candidato
                            ): ?>


                                <?php

                                $origem =
                                    $candidato['origem'];


                                $area =
                                    nomeAreaRh(
                                        $candidato['area'],
                                        $areas
                                    );


                                $status =
                                    nomeStatusRh(
                                        $candidato['status'],
                                        $statusOpcoes
                                    );


                                $timestamp =
                                    strtotime(
                                        $candidato['criado_em']
                                    );


                                $data =
                                    $timestamp
                                        ? date(
                                            'd/m/Y',
                                            $timestamp
                                        )
                                        : '-';

                                ?>


                                <tr>


                                    <td>

                                        <div class="rh-candidate-name">


                                            <div class="rh-candidate-avatar">

                                                <?= $escape(
                                                    strtoupper(
                                                        substr(
                                                            $candidato['nome'],
                                                            0,
                                                            1
                                                        )
                                                    )
                                                ) ?>

                                            </div>


                                            <div>

                                                <strong>

                                                    <?= $escape(
                                                        $candidato['nome']
                                                    ) ?>

                                                </strong>

                                                <span>

                                                    <?= $escape(
                                                        $candidato['email']
                                                    ) ?>

                                                </span>

                                            </div>


                                        </div>

                                    </td>


                                    <td>

                                        <strong class="rh-vaga-name">

                                            <?= $escape(
                                                $candidato['vaga']
                                            ) ?>

                                        </strong>


                                        <span class="rh-origin">

                                            <?php if (
                                                $origem
                                                === 'vaga'
                                            ): ?>

                                                Candidatura

                                            <?php else: ?>

                                                Cadastro espontâneo

                                            <?php endif; ?>

                                        </span>

                                    </td>


                                    <td>

                                        <?= $escape(
                                            $area
                                        ) ?>

                                    </td>


                                    <td>

                                        <?= $escape(
                                            $data
                                        ) ?>

                                    </td>


                                    <td>

                                        <span
                                            class="rh-status rh-status-<?= $escape(
                                                $candidato['status']
                                            ) ?>"
                                        >

                                            <?= $escape(
                                                $status
                                            ) ?>

                                        </span>

                                    </td>


                                    <td>

                                        <a
                                            href="<?= AppUrl::basePath() ?>/index.php?route=rh/candidato&origem=<?= urlencode(
                                                $origem
                                            ) ?>&id=<?= urlencode(
                                                $candidato['id']
                                            ) ?>"
                                            class="rh-view-button"
                                        >

                                            <i class="fa-solid fa-eye"></i>

                                            Ver detalhes

                                        </a>

                                    </td>


                                </tr>


                            <?php endforeach; ?>


                        </tbody>


                    </table>


                </div>


            <?php else: ?>


                <div class="rh-empty-results">

                    <i class="fa-solid fa-users-slash"></i>

                    <h3>
                        Nenhum candidato encontrado
                    </h3>

                    <p>
                        Tente alterar ou remover alguns filtros.
                    </p>

                </div>


            <?php endif; ?>


        </section>


    </main>


</div>


</body>

</html>