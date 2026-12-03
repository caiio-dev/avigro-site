
<?php

$title = 'AVIGRO | Trabalhe Conosco';

/* ========================================
   TOKEN EXCLUSIVO DO BANCO DE TALENTOS
======================================== */

if (
    empty(
        $_SESSION['talent_csrf_token']
    )
) {

    $_SESSION['talent_csrf_token'] =
        bin2hex(
            random_bytes(32)
        );
}


ob_start();

?>


<!-- ========================================
     HERO
======================================== -->

<section class="careers-hero">

    <div class="container">

        <span class="careers-label">
            TRABALHE CONOSCO
        </span>

        <h1>
            Faça parte da
            nossa história.
        </h1>

        <p>
            Na AVIGRO, acreditamos que são as pessoas
            que fazem a diferença todos os dias.
            Conheça nossas oportunidades e venha
            construir o futuro conosco.
        </p>

        <a
            href="#vagas"
            class="careers-hero-button"
        >
            Ver oportunidades

            <i class="fa-solid fa-arrow-down"></i>
        </a>

    </div>

</section>


<!-- ========================================
     INTRODUÇÃO
======================================== -->

<section class="careers-intro">

    <div class="container careers-intro-grid">

        <div class="careers-intro-content">

            <span class="careers-label">
                PESSOAS E OPORTUNIDADES
            </span>

            <h2>
                Crescer juntos faz parte
                do nosso jeito de ser.
            </h2>

            <p>
                Ao longo de nossa história, construímos
                uma empresa baseada em dedicação,
                respeito e valorização das pessoas.
            </p>

            <p>
                Procuramos profissionais que queiram
                aprender, desenvolver suas habilidades
                e fazer parte de uma empresa em constante
                evolução.
            </p>

        </div>


        <figure class="careers-intro-visual">
            <img
                src="<?= AppUrl::basePath() ?>/assets/images/pessoas-oportunidades.jpg"
                alt="Três profissionais conversam em um corredor de uma fábrica de alimentos."
                width="1280"
                height="960"
                loading="lazy"
                decoding="async">

            <figcaption class="careers-intro-visual-caption">
                <strong>
                    Pessoas fazem a diferença
                </strong>
                <span>
                    Faça parte da AVIGRO
                </span>
            </figcaption>
        </figure>

    </div>

</section>


<!-- ========================================
     VAGAS ABERTAS
======================================== -->

<section
    class="careers-jobs"
    id="vagas"
>

    <div class="container">

        <div class="careers-section-header">

            <span class="careers-label">
                OPORTUNIDADES
            </span>

            <h2>
                Vagas abertas
            </h2>

            <p>
                Confira as oportunidades disponíveis
                atualmente na AVIGRO.
            </p>

        </div>


        <?php if (!empty($vagas)): ?>

            <div class="careers-jobs-grid">

                <?php foreach ($vagas as $vaga): ?>

                    <article class="career-job-card">

                        <div class="career-job-top">

                            <div class="career-job-icon">

                                <i class="fa-solid fa-briefcase"></i>

                            </div>


                            <?php if (!empty($vaga['tipo'])): ?>

                                <span class="career-job-type">

                                    <?= htmlspecialchars(
                                        $vaga['tipo'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>

                                </span>

                            <?php endif; ?>

                        </div>


                        <h3>

                            <?= htmlspecialchars(
                                $vaga['titulo'] ?? '',
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>

                        </h3>


                        <div class="career-job-info">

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


                        <?php if (!empty($vaga['resumo'])): ?>

                            <p>

                                <?= htmlspecialchars(
                                    $vaga['resumo'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>

                            </p>

                        <?php endif; ?>


                        <a
                            href="<?= AppUrl::basePath() ?>/index.php?route=vaga&id=<?= urlencode($vaga['id'] ?? '') ?>"
                            class="career-job-button"
                        >

                            Ver detalhes

                            <i class="fa-solid fa-arrow-right"></i>

                        </a>

                    </article>

                <?php endforeach; ?>

            </div>


        <?php else: ?>

            <div class="careers-empty">

                <div class="careers-empty-icon">

                    <i class="fa-solid fa-briefcase"></i>

                </div>

                <h3>
                    Nenhuma vaga disponível no momento
                </h3>

                <p>
                    No momento não temos vagas abertas,
                    mas você pode cadastrar seu currículo
                    em nosso Banco de Talentos.
                </p>

                <a
                    href="#banco-talentos"
                    class="careers-main-button"
                >

                    Cadastrar currículo

                    <i class="fa-solid fa-arrow-down"></i>

                </a>

            </div>

        <?php endif; ?>

    </div>

</section>


<!-- ========================================
     BANCO DE TALENTOS
======================================== -->

<section
    class="talent-bank"
    id="banco-talentos"
>

    <div class="container talent-bank-grid">


        <!-- ========================================
             TEXTO
        ======================================== -->

        <div class="talent-bank-content">

            <span class="careers-label">
                BANCO DE TALENTOS
            </span>

            <h2>
                Ainda não encontrou
                a oportunidade ideal?
            </h2>

            <p>
                Cadastre seu currículo em nosso Banco
                de Talentos.
            </p>

            <p>
                Quando surgir uma oportunidade compatível
                com o seu perfil, suas informações poderão
                ser consideradas nos processos de
                recrutamento e seleção da AVIGRO.
            </p>


            <div class="talent-benefits">

                <div class="talent-benefit">

                    <i class="fa-solid fa-check"></i>

                    <span>
                        Cadastre seu perfil profissional
                    </span>

                </div>


                <div class="talent-benefit">

                    <i class="fa-solid fa-check"></i>

                    <span>
                        Informe sua área de interesse
                    </span>

                </div>


                <div class="talent-benefit">

                    <i class="fa-solid fa-check"></i>

                    <span>
                        Envie seu currículo
                    </span>

                </div>


                <div class="talent-benefit">

                    <i class="fa-solid fa-check"></i>

                    <span>
                        Participe de futuras oportunidades
                    </span>

                </div>

            </div>

        </div>


        <!-- ========================================
             FORMULÁRIO
        ======================================== -->

        <div class="talent-form-wrapper">


            <!-- ========================================
                 MENSAGEM DE SUCESSO
            ======================================== -->

            <?php if (!empty($_SESSION['talent_success'])): ?>

                <div class="talent-alert talent-alert-success">

                    <i class="fa-solid fa-circle-check"></i>

                    <span>

                        <?= htmlspecialchars(
                            $_SESSION['talent_success'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>

                    </span>

                </div>

                <?php unset($_SESSION['talent_success']); ?>

            <?php endif; ?>


            <!-- ========================================
                 MENSAGEM DE ERRO
            ======================================== -->

            <?php if (!empty($_SESSION['talent_error'])): ?>

                <div class="talent-alert talent-alert-error">

                    <i class="fa-solid fa-circle-exclamation"></i>

                    <span>

                        <?= htmlspecialchars(
                            $_SESSION['talent_error'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>

                    </span>

                </div>

                <?php unset($_SESSION['talent_error']); ?>

            <?php endif; ?>


            <div class="talent-form-header">

                <i class="fa-solid fa-file-arrow-up"></i>

                <div>

                    <h3>
                        Cadastre seu currículo
                    </h3>

                    <p>
                        Preencha seus dados abaixo.
                    </p>

                </div>

            </div>


            <form
                class="talent-form"
                method="POST"
                action="<?= AppUrl::basePath() ?>/index.php?route=banco-talentos"
                enctype="multipart/form-data"
            >


                <!-- ========================================
                     TOKEN CSRF
                ======================================== -->

                <input
                    type="hidden"
                    name="talent_csrf_token"
                    value="<?= htmlspecialchars(
                        $_SESSION['talent_csrf_token'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>"
                >


                <!-- ========================================
                     NOME
                ======================================== -->

                <div class="form-group form-group-full">

                    <label for="nome">
                        Nome completo *
                    </label>

                    <input
                        type="text"
                        id="nome"
                        name="nome"
                        placeholder="Digite seu nome completo"
                        maxlength="150"
                        required
                    >

                </div>


                <!-- ========================================
                     EMAIL
                ======================================== -->

                <div class="form-group">

                    <label for="email">
                        E-mail *
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="seuemail@exemplo.com"
                        maxlength="180"
                        required
                    >

                </div>


                <!-- ========================================
                     TELEFONE
                ======================================== -->

                <div class="form-group">

                    <label for="telefone">
                        Telefone *
                    </label>

                    <input
                        type="tel"
                        id="telefone"
                        name="telefone"
                        placeholder="(75) 99999-9999"
                        maxlength="30"
                        required
                    >

                </div>


                <!-- ========================================
                     CIDADE
                ======================================== -->

                <div class="form-group">

                    <label for="cidade">
                        Cidade *
                    </label>

                    <input
                        type="text"
                        id="cidade"
                        name="cidade"
                        placeholder="Sua cidade"
                        maxlength="150"
                        required
                    >

                </div>


                <!-- ========================================
                     ÁREA DE INTERESSE
                ======================================== -->

                <div class="form-group">

                    <label for="area">
                        Área de interesse *
                    </label>

                    <select
                        id="area"
                        name="area"
                        required
                    >

                        <option value="">
                            Selecione
                        </option>

                        <option value="administrativo">
                            Administrativo
                        </option>

                        <option value="comercial">
                            Comercial
                        </option>

                        <option value="financeiro">
                            Financeiro
                        </option>

                        <option value="industrial">
                            Industrial
                        </option>

                        <option value="logistica">
                            Logística
                        </option>

                        <option value="manutencao">
                            Manutenção
                        </option>

                        <option value="producao">
                            Produção
                        </option>

                        <option value="producao-avicola">
                            Produção Avícola
                        </option>

                        <option value="qualidade">
                            Qualidade
                        </option>

                        <option value="rh">
                            Recursos Humanos
                        </option>

                        <option value="tecnologia">
                            Tecnologia da Informação
                        </option>

                        <option value="outros">
                            Outras áreas
                        </option>

                    </select>

                </div>


                <!-- ========================================
                     CURRÍCULO
                ======================================== -->

                <div class="form-group form-group-full">

                    <label for="curriculo">
                        Currículo *
                    </label>


                    <label
                        for="curriculo"
                        class="file-upload"
                    >

                        <i class="fa-solid fa-cloud-arrow-up"></i>

                        <div>

                            <strong>
                                Clique para selecionar seu currículo
                            </strong>

                            <span>
                                PDF ou DOC/DOCX - máximo 5 MB
                            </span>

                        </div>

                    </label>


                    <input
                        type="file"
                        id="curriculo"
                        name="curriculo"
                        accept=".pdf,.doc,.docx"
                        required
                    >

                </div>


                <!-- ========================================
                     MENSAGEM
                ======================================== -->

                <div class="form-group form-group-full">

                    <label for="mensagem">
                        Mensagem
                    </label>

                    <textarea
                        id="mensagem"
                        name="mensagem"
                        rows="5"
                        placeholder="Conte brevemente sobre sua experiência profissional."
                    ></textarea>

                </div>


                <!-- ========================================
                     LGPD
                ======================================== -->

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
                                href="<?= AppUrl::basePath() ?>/index.php?route=privacidade"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                Aviso de Privacidade
                            </a>

                            e concordo com o tratamento dos meus
                            dados pessoais para fins de recrutamento
                            e seleção.

                        </span>

                    </label>

                </div>


                <!-- ========================================
                     BOTÃO
                ======================================== -->

                <div class="form-group form-group-full">

                    <button
                        type="submit"
                        class="talent-submit"
                    >

                        <i class="fa-solid fa-paper-plane"></i>

                        Enviar currículo

                    </button>

                </div>


            </form>

        </div>

    </div>

</section>


<?php

$content = ob_get_clean();

require_once __DIR__ . '/../layouts/main.php';
