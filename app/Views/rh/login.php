<?php

$erro =
    $_SESSION['rh_login_error']
    ?? '';

unset(
    $_SESSION['rh_login_error']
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
        AVIGRO | RH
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


<body class="rh-login-body">


    <main class="rh-login-page">


        <section class="rh-login-card">


            <div class="rh-login-brand">

                <div class="rh-login-logo">

                    <i class="fa-solid fa-users-gear"></i>

                </div>


                <span>
                    AVIGRO
                </span>

                <strong>
                    Portal do RH
                </strong>

            </div>


            <div class="rh-login-header">

                <h1>
                    Acesso ao painel
                </h1>

                <p>
                    Entre com suas credenciais
                    para acessar o sistema de
                    recrutamento.
                </p>

            </div>


            <?php if ($erro !== ''): ?>

                <div class="rh-login-alert">

                    <i class="fa-solid fa-circle-exclamation"></i>

                    <span>

                        <?= htmlspecialchars(
                            $erro,
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>

                    </span>

                </div>

            <?php endif; ?>


            <form
                method="POST"
                action="<?= AppUrl::basePath() ?>/index.php?route=rh/login"
                class="rh-login-form"
                autocomplete="off"
            >


                <input
                    type="hidden"
                    name="rh_login_csrf"
                    value="<?= htmlspecialchars(
                        $_SESSION['rh_login_csrf'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>"
                >


                <div class="rh-field">

                    <label for="email">
                        E-mail
                    </label>


                    <div class="rh-input-wrapper">

                        <i class="fa-solid fa-envelope"></i>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            autocomplete="username"
                            placeholder="rh@avigro.com.br"
                            required
                        >

                    </div>

                </div>


                <div class="rh-field">

                    <label for="senha">
                        Senha
                    </label>


                    <div class="rh-input-wrapper">

                        <i class="fa-solid fa-lock"></i>

                        <input
                            type="password"
                            id="senha"
                            name="senha"
                            autocomplete="current-password"
                            placeholder="Digite sua senha"
                            required
                        >

                    </div>

                </div>


                <button
                    type="submit"
                    class="rh-login-button"
                >

                    Entrar no painel

                    <i class="fa-solid fa-arrow-right"></i>

                </button>


            </form>


            <div class="rh-login-security">

                <i class="fa-solid fa-shield-halved"></i>

                <span>
                    Área restrita aos colaboradores
                    autorizados da AVIGRO.
                </span>

            </div>


            <a
                href="<?= AppUrl::basePath() ?>/index.php"
                class="rh-back-site"
            >

                <i class="fa-solid fa-arrow-left"></i>

                Voltar para o site

            </a>


        </section>


    </main>


</body>

</html>