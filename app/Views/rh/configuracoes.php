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
    'configuracoes';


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
        AVIGRO | Configurações RH
    </title>


    <link
        rel="stylesheet"
        href="<?= AppUrl::basePath() ?>/assets/css/rh.css"
    >


    <link
        rel="stylesheet"
        href="<?= AppUrl::basePath() ?>/assets/css/rh-configuracoes.css"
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


        <!-- TOPO -->

        <header class="rh-topbar">


            <div>

                <span class="rh-small-label">
                    RECRUTAMENTO
                </span>

                <h1>
                    Configurações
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


        <!-- INTRODUÇÃO -->

        <div class="rh-config-heading">

            <div>

                <h2>
                    Configurações do RH
                </h2>

                <p>
                    Atualize o responsável pelo portal
                    e, quando necessário, defina uma nova senha.
                </p>

            </div>

        </div>


        <!-- SUCESSO -->

        <?php if (
            $flashSuccess !== ''
        ): ?>

            <div class="rh-config-alert rh-config-alert-success">

                <i class="fa-solid fa-circle-check"></i>

                <span>
                    <?= $escape(
                        $flashSuccess
                    ) ?>
                </span>

            </div>

        <?php endif; ?>


        <!-- ERRO -->

        <?php if (
            $flashError !== ''
        ): ?>

            <div class="rh-config-alert rh-config-alert-error">

                <i class="fa-solid fa-circle-exclamation"></i>

                <span>
                    <?= $escape(
                        $flashError
                    ) ?>
                </span>

            </div>

        <?php endif; ?>


        <form
            method="POST"
            action="<?= AppUrl::basePath() ?>/index.php?route=rh/configuracoes"
            class="rh-config-form"
            autocomplete="off"
        >


            <input
                type="hidden"
                name="csrf_token"
                value="<?= $escape(
                    $_SESSION['rh_csrf_token']
                    ?? ''
                ) ?>"
            >


            <!-- ========================================
                 RESPONSÁVEL
            ======================================== -->

            <section class="rh-config-card">


                <div class="rh-config-card-header">


                    <div class="rh-config-card-icon">

                        <i class="fa-solid fa-user-gear"></i>

                    </div>


                    <div>

                        <span>
                            RESPONSÁVEL
                        </span>

                        <h2>
                            Dados do responsável
                        </h2>

                    </div>


                </div>


                <div class="rh-config-grid">


                    <!-- NOME -->

                    <div class="rh-config-field">

                        <label for="nome">
                            Nome do responsável
                        </label>

                        <input
                            type="text"
                            id="nome"
                            name="nome"
                            maxlength="150"
                            value="<?= $escape(
                                $usuario['nome']
                            ) ?>"
                            required
                        >

                        <small>
                            Esse nome aparecerá no painel do RH.
                        </small>

                    </div>


                    <!-- LOGIN -->

                    <div class="rh-config-field">

                        <label for="email">
                            Login do RH
                        </label>

                        <div class="rh-config-readonly">

                            <i class="fa-solid fa-lock"></i>

                            <span>

                                <?= $escape(
                                    $usuario['email']
                                ) ?>

                            </span>

                        </div>

                        <small>
                            O login é padrão e não pode ser alterado nesta tela.
                        </small>

                    </div>


                </div>


            </section>


            <!-- ========================================
                 SEGURANÇA
            ======================================== -->

            <section class="rh-config-card">


                <div class="rh-config-card-header">


                    <div class="rh-config-card-icon">

                        <i class="fa-solid fa-shield-halved"></i>

                    </div>


                    <div>

                        <span>
                            SEGURANÇA
                        </span>

                        <h2>
                            Senha de acesso
                        </h2>

                    </div>


                </div>


                <div class="rh-config-security-note">

                    <i class="fa-solid fa-circle-info"></i>

                    <p>
                        Quando houver troca do responsável pelo RH,
                        recomendamos alterar o nome e criar uma nova senha.
                        Assim, o antigo responsável deixa de conhecer
                        a credencial atual do portal.
                    </p>

                </div>


                <div class="rh-config-grid">


                    <!-- SENHA ATUAL -->

                    <div class="rh-config-field rh-config-field-full">

                        <label for="senha_atual">
                            Senha atual
                        </label>

                        <div class="rh-config-password">

                            <input
                                type="password"
                                id="senha_atual"
                                name="senha_atual"
                                autocomplete="current-password"
                                required
                            >

                            <button
                                type="button"
                                class="rh-config-password-toggle"
                                data-target="senha_atual"
                                aria-label="Mostrar ou ocultar senha atual"
                            >

                                <i class="fa-solid fa-eye"></i>

                            </button>

                        </div>

                        <small>
                            Obrigatória para confirmar qualquer alteração.
                        </small>

                    </div>


                    <!-- NOVA SENHA -->

                    <div class="rh-config-field">

                        <label for="nova_senha">
                            Nova senha
                        </label>

                        <div class="rh-config-password">

                            <input
                                type="password"
                                id="nova_senha"
                                name="nova_senha"
                                minlength="8"
                                autocomplete="new-password"
                            >

                            <button
                                type="button"
                                class="rh-config-password-toggle"
                                data-target="nova_senha"
                                aria-label="Mostrar ou ocultar nova senha"
                            >

                                <i class="fa-solid fa-eye"></i>

                            </button>

                        </div>

                        <small>
                            Deixe em branco se quiser alterar apenas o nome.
                        </small>

                    </div>


                    <!-- CONFIRMAÇÃO -->

                    <div class="rh-config-field">

                        <label for="confirmar_senha">
                            Confirmar nova senha
                        </label>

                        <div class="rh-config-password">

                            <input
                                type="password"
                                id="confirmar_senha"
                                name="confirmar_senha"
                                minlength="8"
                                autocomplete="new-password"
                            >

                            <button
                                type="button"
                                class="rh-config-password-toggle"
                                data-target="confirmar_senha"
                                aria-label="Mostrar ou ocultar confirmação da senha"
                            >

                                <i class="fa-solid fa-eye"></i>

                            </button>

                        </div>

                        <small>
                            Repita exatamente a nova senha.
                        </small>

                    </div>


                </div>


            </section>


            <!-- ========================================
                 BOTÃO
            ======================================== -->

            <div class="rh-config-actions">


                <button
                    type="submit"
                    class="rh-config-save"
                >

                    <i class="fa-solid fa-floppy-disk"></i>

                    Salvar alterações

                </button>


            </div>


        </form>


    </main>


</div>


<script>

document
    .querySelectorAll(
        '.rh-config-password-toggle'
    )
    .forEach(
        function (button) {

            button.addEventListener(
                'click',
                function () {

                    const targetId =
                        button.dataset.target;

                    const input =
                        document.getElementById(
                            targetId
                        );

                    const icon =
                        button.querySelector(
                            'i'
                        );


                    if (!input) {
                        return;
                    }


                    if (
                        input.type
                        === 'password'
                    ) {

                        input.type =
                            'text';

                        icon.classList.remove(
                            'fa-eye'
                        );

                        icon.classList.add(
                            'fa-eye-slash'
                        );


                    } else {

                        input.type =
                            'password';

                        icon.classList.remove(
                            'fa-eye-slash'
                        );

                        icon.classList.add(
                            'fa-eye'
                        );
                    }
                }
            );
        }
    );

</script>


</body>

</html>