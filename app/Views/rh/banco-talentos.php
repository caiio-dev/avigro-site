<?php

$escape =
    function ($valor): string {

        return htmlspecialchars(
            (string) $valor,
            ENT_QUOTES,
            'UTF-8'
        );
    };


$activePage =
    'banco-talentos';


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
        content="width=device-width, initial-scale=1.0">

    <meta
        name="robots"
        content="noindex, nofollow">

    <title>
        AVIGRO | Banco de Talentos
    </title>


    <link
        rel="stylesheet"
        href="<?= AppUrl::basePath() ?>/assets/css/rh.css">


    <link
        rel="stylesheet"
        href="<?= AppUrl::basePath() ?>/assets/css/rh-vagas.css">


    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>


<body class="rh-panel-body">


    <div class="rh-layout">


        <?php

        require __DIR__
            . '/partials/sidebar.php';

        ?>


        <main class="rh-main">


            <!-- TOPO -->

            <header class="rh-topbar">


                <div>

                    <span class="rh-small-label">
                        RECRUTAMENTO
                    </span>

                    <h1>
                        Banco de Talentos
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
                        Candidatos do Banco de Talentos
                    </h2>

                    <p>
                        Consulte profissionais que enviaram currículo
                        para futuras oportunidades na AVIGRO.
                    </p>

                </div>

            </div>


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


            <!-- FILTROS -->

            <section class="rh-vagas-card">

                <form
                    method="GET"
                    action="<?= AppUrl::basePath() ?>/index.php"
                    style="
                    display:grid;
                    grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
                    gap:16px;
                    margin-bottom:25px;
                    align-items:end;
                ">

                    <input
                        type="hidden"
                        name="route"
                        value="rh/banco-talentos">


                    <!-- NOME -->

                    <div>

                        <label for="nome">
                            Nome
                        </label>

                        <input
                            type="text"
                            id="nome"
                            name="nome"
                            value="<?= $escape(
                                        $filtros['nome']
                                    ) ?>"
                            placeholder="Buscar por nome">

                    </div>


                    <!-- ÁREA -->

                    <div>

                        <label for="area">
                            Área de interesse
                        </label>

                        <select
                            id="area"
                            name="area">

                            <option value="">
                                Todas
                            </option>


                            <?php foreach (
                                $areas
                                as $codigo => $nomeArea
                            ): ?>

                                <option
                                    value="<?= $escape(
                                                $codigo
                                            ) ?>"
                                    <?= $filtros['area'] === $codigo
                                        ? 'selected'
                                        : '' ?>>

                                    <?= $escape(
                                        $nomeArea
                                    ) ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>


                    <!-- DATA INICIAL -->

                    <div>

                        <label for="data_inicio">
                            De
                        </label>

                        <input
                            type="date"
                            id="data_inicio"
                            name="data_inicio"
                            value="<?= $escape(
                                        $filtros['data_inicio']
                                    ) ?>">

                    </div>


                    <!-- DATA FINAL -->

                    <div>

                        <label for="data_fim">
                            Até
                        </label>

                        <input
                            type="date"
                            id="data_fim"
                            name="data_fim"
                            value="<?= $escape(
                                        $filtros['data_fim']
                                    ) ?>">

                    </div>


                    <!-- BOTÃO -->

                    <div class="rh-talentos-filter-actions">

                        <button
                            type="submit"
                            class="rh-new-vaga">

                            <i class="fa-solid fa-magnifying-glass"></i>

                            Filtrar

                        </button>


                        <a
                            href="<?= AppUrl::basePath() ?>/index.php?route=rh/banco-talentos"
                            class="rh-talentos-clear">

                            <i class="fa-solid fa-rotate-left"></i>

                            Limpar filtros

                        </a>

                    </div>


                </form>


                <!-- LISTAGEM -->

                <?php if (
                    empty($talentos)
                ): ?>


                    <div class="rh-vagas-empty">

                        <i class="fa-solid fa-database"></i>

                        <h3>
                            Nenhum candidato encontrado
                        </h3>

                        <p>
                            Não existem registros para os filtros informados.
                        </p>

                    </div>


                <?php else: ?>


                    <div class="rh-vagas-table-scroll">


                        <table class="rh-vagas-table">


                            <thead>

                                <tr>

                                    <th>
                                        Candidato
                                    </th>

                                    <th>
                                        Cidade
                                    </th>

                                    <th>
                                        Área de interesse
                                    </th>

                                    <th>
                                        Cadastro
                                    </th>

                                    <th>
                                        Ações
                                    </th>

                                </tr>

                            </thead>


                            <tbody>


                                <?php foreach (
                                    $talentos
                                    as $talento
                                ): ?>


                                    <tr>


                                        <!-- CANDIDATO -->

                                        <td>

                                            <div class="rh-vaga-title">

                                                <strong>

                                                    <?= $escape(
                                                        $talento['nome']
                                                    ) ?>

                                                </strong>

                                                <span>

                                                    <?= $escape(
                                                        $talento['email']
                                                    ) ?>

                                                </span>

                                            </div>

                                        </td>


                                        <!-- CIDADE -->

                                        <td>

                                            <?= $escape(
                                                $talento['cidade']
                                            ) ?>

                                        </td>


                                        <!-- ÁREA -->

                                        <td>

                                            <?php

                                            $area =
                                                (string) (
                                                    $talento['area_interesse']
                                                    ?? ''
                                                );


                                            echo $escape(
                                                $areas[$area]
                                                    ?? $area
                                            );

                                            ?>

                                        </td>


                                        <!-- DATA -->

                                        <td>

                                            <?= $escape(
                                                date(
                                                    'd/m/Y',
                                                    strtotime(
                                                        $talento['criado_em']
                                                    )
                                                )
                                            ) ?>

                                        </td>


                                        <!-- AÇÕES -->

                                        <td>


                                            <div class="rh-vaga-actions">


                                                <!-- DETALHES -->

                                                <a
                                                    href="<?= AppUrl::basePath() ?>/index.php?route=rh/candidato&origem=talento&id=<?= (int) $talento['id'] ?>"
                                                    class="rh-vaga-action"
                                                    title="Ver detalhes">

                                                    <i class="fa-solid fa-eye"></i>

                                                </a>


                                                <!-- CURRÍCULO -->

                                                <a
                                                    href="<?= AppUrl::basePath() ?>/index.php?route=rh/candidato/download&origem=talento&id=<?= (int) $talento['id'] ?>"
                                                    class="rh-vaga-action rh-vaga-action-publish"
                                                    title="Baixar currículo">

                                                    <i class="fa-solid fa-download"></i>

                                                </a>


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