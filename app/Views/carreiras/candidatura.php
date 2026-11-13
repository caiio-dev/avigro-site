<?php

$title =
    'AVIGRO | Candidatura - '
    . htmlspecialchars(
        $vaga['titulo'],
        ENT_QUOTES,
        'UTF-8'
    );

ob_start();

?>


<section class="application-page">

    <div class="container">

        <a
            href="/Site_Avigro_MVC/public/index.php?route=vaga&id=<?= urlencode($vaga['id']) ?>"
            class="social-back"
        >

            <i class="fa-solid fa-arrow-left"></i>

            Voltar para a vaga

        </a>


        <div class="application-header">

            <span class="careers-label">
                CANDIDATURA
            </span>

            <h1>
                <?= htmlspecialchars(
                    $vaga['titulo'],
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>
            </h1>


            <div class="application-meta">

                <?php if (!empty($vaga['setor'])): ?>

                    <span>

                        <i class="fa-solid fa-building"></i>

                        <?= htmlspecialchars(
                            $vaga['setor'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>

                    </span>

                <?php endif; ?>


                <?php if (!empty($vaga['local'])): ?>

                    <span>

                        <i class="fa-solid fa-location-dot"></i>

                        <?= htmlspecialchars(
                            $vaga['local'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>

                    </span>

                <?php endif; ?>

            </div>

        </div>


        <div class="application-shell">


            <!-- ========================================
                 SUCESSO
            ======================================== -->

            <?php if (!empty($_SESSION['candidatura_success'])): ?>

                <div class="talent-alert talent-alert-success">

                    <i class="fa-solid fa-circle-check"></i>

                    <span>
                        <?= htmlspecialchars(
                            $_SESSION['candidatura_success'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </span>

                </div>

                <?php
                    unset(
                        $_SESSION['candidatura_success']
                    );
                ?>

            <?php endif; ?>


            <!-- ========================================
                 ERRO
            ======================================== -->

            <?php if (!empty($_SESSION['candidatura_error'])): ?>

                <div class="talent-alert talent-alert-error">

                    <i class="fa-solid fa-circle-exclamation"></i>

                    <span>
                        <?= htmlspecialchars(
                            $_SESSION['candidatura_error'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </span>

                </div>

                <?php
                    unset(
                        $_SESSION['candidatura_error']
                    );
                ?>

            <?php endif; ?>


            <div class="talent-form-header">

                <i class="fa-solid fa-user-plus"></i>

                <div>

                    <h3>
                        Candidate-se à vaga
                    </h3>

                    <p>
                        Preencha seus dados e envie seu currículo.
                    </p>

                </div>

            </div>


            <form
                class="talent-form"
                method="POST"
                enctype="multipart/form-data"
                action="/Site_Avigro_MVC/public/index.php?route=candidatar"
            >


                <!-- VAGA -->

                <input
                    type="hidden"
                    name="vaga_id"
                    value="<?= htmlspecialchars(
                        $vaga['id'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>"
                >


                <!-- CSRF -->

                <input
                    type="hidden"
                    name="candidatura_csrf_token"
                    value="<?= htmlspecialchars(
                        $_SESSION['candidatura_csrf_token'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>"
                >


                <!-- NOME -->

                <div class="form-group form-group-full">

                    <label for="candidato_nome">
                        Nome completo *
                    </label>

                    <input
                        type="text"
                        id="candidato_nome"
                        name="nome"
                        maxlength="150"
                        required
                    >

                </div>


                <!-- EMAIL -->

                <div class="form-group">

                    <label for="candidato_email">
                        E-mail *
                    </label>

                    <input
                        type="email"
                        id="candidato_email"
                        name="email"
                        maxlength="180"
                        required
                    >

                </div>


                <!-- TELEFONE -->

                <div class="form-group">

                    <label for="candidato_telefone">
                        Telefone *
                    </label>

                    <input
                        type="tel"
                        id="candidato_telefone"
                        name="telefone"
                        maxlength="30"
                        placeholder="(75) 99999-9999"
                        required
                    >

                </div>


                <!-- CIDADE -->

                <div class="form-group form-group-full">

                    <label for="candidato_cidade">
                        Cidade *
                    </label>

                    <input
                        type="text"
                        id="candidato_cidade"
                        name="cidade"
                        maxlength="150"
                        required
                    >

                </div>


                <!-- CURRÍCULO -->

                <div class="form-group form-group-full">

                    <label for="candidatura_curriculo">
                        Currículo *
                    </label>


                    <label
                        for="candidatura_curriculo"
                        class="file-upload"
                    >

                        <i class="fa-solid fa-cloud-arrow-up"></i>

                        <div>

                            <strong>
                                Selecione seu currículo
                            </strong>

                            <span>
                                PDF, DOC ou DOCX - máximo 5 MB
                            </span>

                        </div>

                    </label>


                    <input
                        type="file"
                        id="candidatura_curriculo"
                        name="curriculo"
                        accept=".pdf,.doc,.docx"
                        required
                    >

                </div>


                <!-- MENSAGEM -->

                <div class="form-group form-group-full">

                    <label for="candidato_mensagem">
                        Mensagem
                    </label>

                    <textarea
                        id="candidato_mensagem"
                        name="mensagem"
                        rows="5"
                        placeholder="Conte brevemente sobre sua experiência profissional."
                    ></textarea>

                </div>


                <!-- PRIVACIDADE -->

                <div class="form-group form-group-full">

                    <label class="privacy-checkbox">

                        <input
                            type="checkbox"
                            name="privacidade"
                            value="1"
                            required
                        >

                        <span>

                            Li e estou ciente do

                            <a
                                href="/Site_Avigro_MVC/public/index.php?route=privacidade"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                Aviso de Privacidade
                            </a>

                            e concordo com o tratamento
                            dos meus dados pessoais para
                            fins de recrutamento e seleção.

                        </span>

                    </label>

                </div>


                <!-- BOTÃO -->

                <div class="form-group form-group-full">

                    <button
                        type="submit"
                        class="talent-submit"
                    >

                        <i class="fa-solid fa-paper-plane"></i>

                        Enviar candidatura

                    </button>

                </div>

            </form>

        </div>

    </div>

</section>


<?php

$content =
    ob_get_clean();

require_once __DIR__
    . '/../layouts/main.php';