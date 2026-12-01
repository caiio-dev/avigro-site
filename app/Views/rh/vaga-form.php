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


$editando =
    $modo === 'editar';


$tituloPagina =
    $editando
        ? 'Editar vaga'
        : 'Nova vaga';


$action =
    $editando

        ? '/Site_Avigro_MVC/public/index.php?route=rh/vaga/atualizar'

        : '/Site_Avigro_MVC/public/index.php?route=rh/vaga/salvar';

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
        AVIGRO | <?= $escape(
            $tituloPagina
        ) ?>
    </title>


    <link
        rel="stylesheet"
        href="/Site_Avigro_MVC/public/assets/css/rh.css"
    >


    <link
        rel="stylesheet"
        href="/Site_Avigro_MVC/public/assets/css/rh-vagas.css"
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
                    <?= $escape(
                        $tituloPagina
                    ) ?>
                </h1>

            </div>

        </header>


        <a
            href="/Site_Avigro_MVC/public/index.php?route=rh/vagas"
            class="rh-vaga-back"
        >

            <i class="fa-solid fa-arrow-left"></i>

            Voltar para vagas

        </a>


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


        <form
            method="POST"
            action="<?= $escape(
                $action
            ) ?>"
            class="rh-vaga-form"
        >


            <input
                type="hidden"
                name="csrf_token"
                value="<?= $escape(
                    $_SESSION[
                        'rh_csrf_token'
                    ]
                ) ?>"
            >


            <?php if (
                $editando
            ): ?>

                <input
                    type="hidden"
                    name="id"
                    value="<?= (int) $vaga['id'] ?>"
                >

            <?php endif; ?>


            <!-- INFORMAÇÕES -->

            <section class="rh-vaga-form-card">

                <div class="rh-vaga-form-header">

                    <div>

                        <span class="rh-small-label">
                            VAGA
                        </span>

                        <h2>
                            Informações principais
                        </h2>

                    </div>

                    <i class="fa-solid fa-briefcase"></i>

                </div>


                <div class="rh-vaga-form-grid">


                    <div class="rh-vaga-field rh-vaga-field-full">

                        <label>
                            Título da vaga *
                        </label>

                        <input
                            type="text"
                            name="titulo"
                            maxlength="180"
                            required
                            value="<?= $escape(
                                $vaga['titulo']
                            ) ?>"
                        >

                    </div>


                    <div class="rh-vaga-field">

                        <label>
                            Setor *
                        </label>

                        <input
                            type="text"
                            name="setor"
                            maxlength="100"
                            required
                            placeholder="Ex.: Produção"
                            value="<?= $escape(
                                $vaga['setor']
                            ) ?>"
                        >

                    </div>


                    <div class="rh-vaga-field">

                        <label>
                            Tipo
                        </label>

                        <select name="tipo">

                            <?php foreach (
                                [
                                    'Presencial',
                                    'Híbrido',
                                    'Remoto'
                                ]
                                as $tipo
                            ): ?>

                                <option
                                    value="<?= $escape(
                                        $tipo
                                    ) ?>"
                                    <?= $vaga['tipo'] === $tipo
                                        ? 'selected'
                                        : '' ?>
                                >

                                    <?= $escape(
                                        $tipo
                                    ) ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>


                    <div class="rh-vaga-field">

                        <label>
                            Contrato
                        </label>

                        <select name="contrato">

                            <?php foreach (
                                [
                                    'CLT',
                                    'Temporário',
                                    'Estágio',
                                    'Aprendiz',
                                    'PJ'
                                ]
                                as $contrato
                            ): ?>

                                <option
                                    value="<?= $escape(
                                        $contrato
                                    ) ?>"
                                    <?= $vaga['contrato'] === $contrato
                                        ? 'selected'
                                        : '' ?>
                                >

                                    <?= $escape(
                                        $contrato
                                    ) ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>


                    <div class="rh-vaga-field">

                        <label>
                            Localização *
                        </label>

                        <input
                            type="text"
                            name="localizacao"
                            maxlength="180"
                            required
                            value="<?= $escape(
                                $vaga['localizacao']
                            ) ?>"
                        >

                    </div>


                </div>

            </section>


            <!-- CONTEÚDO -->

            <section class="rh-vaga-form-card">


                <div class="rh-vaga-form-header">

                    <div>

                        <span class="rh-small-label">
                            CONTEÚDO
                        </span>

                        <h2>
                            Descrição da oportunidade
                        </h2>

                    </div>

                    <i class="fa-solid fa-align-left"></i>

                </div>


                <div class="rh-vaga-field">

                    <label>
                        Resumo
                    </label>

                    <textarea
                        name="resumo"
                        rows="3"
                        maxlength="500"
                        placeholder="Texto curto exibido no card da vaga."
                    ><?= $escape(
                        $vaga['resumo']
                    ) ?></textarea>

                </div>


                <div class="rh-vaga-field">

                    <label>
                        Descrição *
                    </label>

                    <textarea
                        name="descricao"
                        rows="8"
                        required
                    ><?= $escape(
                        $vaga['descricao']
                    ) ?></textarea>

                </div>


            </section>


            <!-- LISTAS -->

            <section class="rh-vaga-form-card">


                <div class="rh-vaga-form-header">

                    <div>

                        <span class="rh-small-label">
                            DETALHES
                        </span>

                        <h2>
                            Requisitos e atividades
                        </h2>

                    </div>

                    <i class="fa-solid fa-list-check"></i>

                </div>


                <p class="rh-vaga-form-help">

                    Digite um item por linha.

                </p>


                <div class="rh-vaga-field">

                    <label>
                        Responsabilidades
                    </label>

                    <textarea
                        name="responsabilidades"
                        rows="7"
                        placeholder="Auxiliar nas atividades do setor.&#10;Seguir os procedimentos internos."
                    ><?= $escape(
                        $vaga['responsabilidades']
                    ) ?></textarea>

                </div>


                <div class="rh-vaga-field">

                    <label>
                        Requisitos
                    </label>

                    <textarea
                        name="requisitos"
                        rows="7"
                    ><?= $escape(
                        $vaga['requisitos']
                    ) ?></textarea>

                </div>


                <div class="rh-vaga-field">

                    <label>
                        Diferenciais
                    </label>

                    <textarea
                        name="diferenciais"
                        rows="6"
                    ><?= $escape(
                        $vaga['diferenciais']
                    ) ?></textarea>

                </div>


            </section>


            <!-- BOTÕES -->

            <div class="rh-vaga-form-actions">


                <?php if (
                    !$editando
                ): ?>


                    <button
                        type="submit"
                        name="acao"
                        value="rascunho"
                        class="rh-vaga-secondary-button"
                    >

                        <i class="fa-solid fa-floppy-disk"></i>

                        Salvar rascunho

                    </button>


                    <button
                        type="submit"
                        name="acao"
                        value="publicar"
                        class="rh-vaga-primary-button"
                    >

                        <i class="fa-solid fa-globe"></i>

                        Publicar vaga

                    </button>


                <?php else: ?>


                    <button
                        type="submit"
                        class="rh-vaga-primary-button"
                    >

                        <i class="fa-solid fa-floppy-disk"></i>

                        Salvar alterações

                    </button>


                <?php endif; ?>


            </div>


        </form>


    </main>


</div>


</body>

</html>