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
    'candidatos';


$nomeUsuario =
    $escape(
        RhAuth::userName()
    );


$areaCodigo =
    (string) (
        $candidato['area']
        ?? ''
    );


$areaNome =
    $areas[$areaCodigo]
    ?? (
        $areaCodigo !== ''
            ? $areaCodigo
            : 'Não informado'
    );


$statusCodigo =
    (string) (
        $candidato['status']
        ?? 'novo'
    );


$statusNome =
    $statusOpcoes[$statusCodigo]
    ?? ucfirst(
        str_replace(
            '-',
            ' ',
            $statusCodigo
        )
    );


$dataCadastro =
    !empty(
        $candidato['criado_em']
    )
        ? date(
            'd/m/Y \à\s H:i',
            strtotime(
                $candidato['criado_em']
            )
        )
        : '-';


$dataConsentimento =
    !empty(
        $candidato['consentimento_em']
    )
        ? date(
            'd/m/Y \à\s H:i',
            strtotime(
                $candidato['consentimento_em']
            )
        )
        : '-';


$origem =
    (string) (
        $candidato['origem']
        ?? ''
    );


$origemNome =
    $origem === 'vaga'
        ? 'Candidatura em vaga'
        : 'Banco de Talentos';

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
        AVIGRO | Candidato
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
             TOPO
        ======================================== -->

        <header class="rh-topbar">


            <div>

                <span class="rh-small-label">
                    RECRUTAMENTO
                </span>

                <h1>
                    Detalhes do candidato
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
             VOLTAR
        ======================================== -->

        <a
            href="<?= AppUrl::basePath() ?>/index.php?route=rh/candidatos"
            class="rh-back-button"
        >

            <i class="fa-solid fa-arrow-left"></i>

            Voltar para candidatos

        </a>


        <!-- ========================================
             ERRO
        ======================================== -->

        <?php if (
            !empty(
                $flashError
            )
        ): ?>

            <div class="rh-page-alert" role="alert">

                <i class="fa-solid fa-circle-exclamation"></i>

                <span>

                    <?= $escape(
                        $flashError
                    ) ?>

                </span>

            </div>

        <?php endif; ?>


        <?php if ($flashSuccess !== ''): ?>
            <div class="rh-page-alert rh-page-alert-success" role="status">
                <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                <span><?= $escape($flashSuccess) ?></span>
            </div>
        <?php endif; ?>


        <!-- ========================================
             PERFIL
        ======================================== -->

        <section class="rh-candidate-profile">


            <div class="rh-profile-main">


                <div class="rh-profile-avatar">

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

                    <span class="rh-small-label">

                        <?= $escape(
                            $origemNome
                        ) ?>

                    </span>


                    <h2>

                        <?= $escape(
                            $candidato['nome']
                        ) ?>

                    </h2>


                    <p>

                        <?= $escape(
                            $candidato['email']
                        ) ?>

                    </p>

                </div>


            </div>


            <span
                class="rh-status rh-status-<?= $escape(
                    $statusCodigo
                ) ?>"
            >

                <?= $escape(
                    $statusNome
                ) ?>

            </span>


        </section>


        <!-- ========================================
             GRID
        ======================================== -->

        <div class="rh-candidate-detail-grid">


            <!-- ========================================
                 DADOS PESSOAIS
            ======================================== -->

            <section class="rh-detail-card">


                <div class="rh-detail-card-header">

                    <div>

                        <span class="rh-small-label">
                            CANDIDATO
                        </span>

                        <h3>
                            Informações pessoais
                        </h3>

                    </div>


                    <div class="rh-detail-icon">

                        <i class="fa-solid fa-address-card"></i>

                    </div>

                </div>


                <div class="rh-detail-list">


                    <div>

                        <span>
                            Nome completo
                        </span>

                        <strong>

                            <?= $escape(
                                $candidato['nome']
                            ) ?>

                        </strong>

                    </div>


                    <div>

                        <span>
                            E-mail
                        </span>

                        <strong>

                            <?= $escape(
                                $candidato['email']
                            ) ?>

                        </strong>

                    </div>


                    <div>

                        <span>
                            Telefone
                        </span>

                        <strong>

                            <?= $escape(
                                $candidato['telefone']
                            ) ?>

                        </strong>

                    </div>


                    <div>

                        <span>
                            Cidade
                        </span>

                        <strong>

                            <?= $escape(
                                $candidato['cidade']
                            ) ?>

                        </strong>

                    </div>


                </div>


            </section>


            <!-- ========================================
                 PROCESSO
            ======================================== -->

            <section class="rh-detail-card">


                <div class="rh-detail-card-header">

                    <div>

                        <span class="rh-small-label">
                            RECRUTAMENTO
                        </span>

                        <h3>
                            Processo seletivo
                        </h3>

                    </div>


                    <div class="rh-detail-icon">

                        <i class="fa-solid fa-briefcase"></i>

                    </div>

                </div>


                <div class="rh-detail-list">


                    <div>

                        <span>
                            Origem
                        </span>

                        <strong>

                            <?= $escape(
                                $origemNome
                            ) ?>

                        </strong>

                    </div>


                    <div>

                        <span>
                            Vaga
                        </span>

                        <strong>

                            <?= $escape(
                                $candidato['vaga']
                            ) ?>

                        </strong>

                    </div>


                    <div>

                        <span>
                            Área
                        </span>

                        <strong>

                            <?= $escape(
                                $areaNome
                            ) ?>

                        </strong>

                    </div>


                    <div>

                        <span>
                            Data do cadastro
                        </span>

                        <strong>

                            <?= $escape(
                                $dataCadastro
                            ) ?>

                        </strong>

                    </div>


                </div>


                <form method="post" action="<?= AppUrl::path('/index.php?route=rh/candidato/status') ?>" class="rh-candidate-status-form">
                    <input type="hidden" name="id" value="<?= (int) $candidato['id'] ?>">
                    <input type="hidden" name="origem" value="<?= $escape($origem) ?>">
                    <input type="hidden" name="csrf_token" value="<?= $escape($csrfToken) ?>">

                    <div class="rh-filter-field">
                        <label for="candidato-status">Status</label>
                        <select id="candidato-status" name="status" required>
                            <?php if (!isset($statusOpcoes[$statusCodigo])): ?>
                                <option value="" selected disabled>Selecione um status</option>
                            <?php endif; ?>
                            <?php foreach ($statusOpcoes as $codigo => $nome): ?>
                                <option value="<?= $escape($codigo) ?>" <?= $codigo === $statusCodigo ? 'selected' : '' ?>>
                                    <?= $escape($nome) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <button type="submit" class="rh-filter-button">Atualizar status</button>
                </form>


            </section>


            <!-- ========================================
                 MENSAGEM
            ======================================== -->

            <section class="rh-detail-card rh-detail-full">


                <div class="rh-detail-card-header">

                    <div>

                        <span class="rh-small-label">
                            MENSAGEM
                        </span>

                        <h3>
                            Apresentação do candidato
                        </h3>

                    </div>


                    <div class="rh-detail-icon">

                        <i class="fa-solid fa-message"></i>

                    </div>

                </div>


                <?php if (
                    !empty(
                        $candidato['mensagem']
                    )
                ): ?>

                    <div class="rh-candidate-message">

                        <?= nl2br(
                            $escape(
                                $candidato[
                                    'mensagem'
                                ]
                            )
                        ) ?>

                    </div>

                <?php else: ?>

                    <div
                        class="rh-candidate-message rh-message-empty"
                    >

                        O candidato não informou uma mensagem.

                    </div>

                <?php endif; ?>


            </section>


            <!-- ========================================
                 CURRÍCULO
            ======================================== -->

            <section class="rh-detail-card">


                <div class="rh-detail-card-header">

                    <div>

                        <span class="rh-small-label">
                            DOCUMENTO
                        </span>

                        <h3>
                            Currículo
                        </h3>

                    </div>


                    <div class="rh-detail-icon">

                        <i class="fa-solid fa-file-lines"></i>

                    </div>

                </div>


                <div class="rh-curriculum-box">


                    <div class="rh-curriculum-icon">

                        <i class="fa-solid fa-file"></i>

                    </div>


                    <div>

                        <strong>

                            <?= $escape(
                                $candidato[
                                    'curriculo_nome_original'
                                ]
                            ) ?>

                        </strong>


                        <span>
                            Arquivo armazenado com segurança
                        </span>

                    </div>


                </div>


                <!-- ========================================
                     DOWNLOAD PROTEGIDO
                ======================================== -->

                <a
                    href="<?= AppUrl::basePath() ?>/index.php?route=rh/candidato/download&origem=<?= urlencode(
                        $origem
                    ) ?>&id=<?= urlencode(
                        (string) $candidato['id']
                    ) ?>"
                    class="rh-view-button"
                    style="margin-top: 15px;"
                >

                    <i class="fa-solid fa-download"></i>

                    Baixar currículo

                </a>


            </section>


            <!-- ========================================
                 PRIVACIDADE
            ======================================== -->

            <section class="rh-detail-card">


                <div class="rh-detail-card-header">

                    <div>

                        <span class="rh-small-label">
                            PRIVACIDADE
                        </span>

                        <h3>
                            Consentimento
                        </h3>

                    </div>


                    <div class="rh-detail-icon">

                        <i class="fa-solid fa-shield-halved"></i>

                    </div>

                </div>


                <div class="rh-detail-list">


                    <div>

                        <span>
                            Consentimento LGPD
                        </span>

                        <strong class="rh-consent-ok">

                            <i class="fa-solid fa-circle-check"></i>

                            Registrado

                        </strong>

                    </div>


                    <div>

                        <span>
                            Data do consentimento
                        </span>

                        <strong>

                            <?= $escape(
                                $dataConsentimento
                            ) ?>

                        </strong>

                    </div>


                </div>


            </section>


        </div>


    </main>


</div>


</body>

</html>