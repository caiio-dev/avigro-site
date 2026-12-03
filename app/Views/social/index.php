<?php

$title = 'AVIGRO | Social';


/*
 * Codifica cada parte do caminho sem quebrar as barras "/".
 *
 * Exemplo:
 * social/copa-avigro/foto 1.JPG
 *
 * vira:
 * social/copa-avigro/foto%201.JPG
 */
$encodeImagePath = function ($path) {

    $partes = explode('/', $path);

    $partes = array_map(
        'rawurlencode',
        $partes
    );

    return implode('/', $partes);
};


ob_start();

?>

<!-- ========================================
     HERO
======================================== -->

<section class="social-hero">

    <div class="container">

        <span class="social-label">
            SOCIAL AVIGRO
        </span>

        <h1>
            Cuidar das pessoas faz parte
            da nossa história.
        </h1>

        <p>
            Conheça as ações e iniciativas sociais
            realizadas pela AVIGRO.
        </p>

    </div>

</section>


<!-- ========================================
     INTRODUÇÃO
======================================== -->

<section class="social-intro">

    <div class="container social-intro-grid">

        <div class="social-intro-content">

            <span class="social-label">
                NOSSA ATUAÇÃO
            </span>

            <h2>
                Presença que vai além
                dos nossos produtos.
            </h2>

            <p>
                Este espaço reúne registros de ações
                sociais realizadas pela AVIGRO.
                Conheça iniciativas que promovem
                integração, cuidado e participação.
            </p>

        </div>


        <figure class="social-intro-visual">

            <img
                src="<?= AppUrl::basePath() ?>/assets/images/social/nossa-atuacao.jpg"
                alt="Imagem ilustrativa de uma equipe montando uma caixa de alimentos para doação."
                width="1280"
                height="960"
                loading="lazy"
                decoding="async">

            <figcaption>
                AVIGRO SOCIAL
            </figcaption>

        </figure>

    </div>

</section>


<!-- ========================================
     AÇÕES SOCIAIS
======================================== -->

<section class="social-actions">

    <div class="container">


        <div class="social-section-header">

            <span class="social-label">
                NOSSAS AÇÕES
            </span>

            <h2>
                Conheça nossas iniciativas
            </h2>

            <p>
                Histórias e registros de ações
                realizadas pela AVIGRO.
            </p>

        </div>


        <?php if (empty($acoes)): ?>


            <!-- ========================================
                 SEM AÇÕES
            ======================================== -->

            <div class="social-empty">

                <i class="fa-solid fa-heart"></i>

                <h3>
                    Em breve, nossas ações sociais
                </h3>

                <p>
                    Estamos preparando os registros
                    das iniciativas realizadas pela AVIGRO.
                </p>

            </div>


        <?php else: ?>


            <!-- ========================================
                 GRID
            ======================================== -->

            <div class="social-grid">


                <?php foreach ($acoes as $acao): ?>


                    <article class="social-card">


                        <!-- ========================================
                             IMAGEM
                        ======================================== -->

                        <div class="social-card-image">


                            <?php if (!empty($acao['imagem'])): ?>


                                <?php

                                $imagemCard = $encodeImagePath(
                                    $acao['imagem']
                                );

                                ?>


                                <img
                                    src="<?= AppUrl::basePath() ?>/assets/images/<?= $imagemCard ?>"
                                    alt="<?= htmlspecialchars(
                                        $acao['titulo'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>"
                                    loading="lazy"
                                >


                            <?php else: ?>


                                <div class="social-card-placeholder">

                                    <i class="fa-solid fa-hand-holding-heart"></i>

                                </div>


                            <?php endif; ?>


                        </div>


                        <!-- ========================================
                             CONTEÚDO
                        ======================================== -->

                        <div class="social-card-content">


                            <?php if (!empty($acao['data'])): ?>

                                <span class="social-card-date">

                                    <?= htmlspecialchars(
                                        $acao['data'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>

                                </span>

                            <?php endif; ?>


                            <h3>

                                <?= htmlspecialchars(
                                    $acao['titulo'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>

                            </h3>


                            <p>

                                <?= htmlspecialchars(
                                    $acao['resumo'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>

                            </p>


                            <a
                                href="<?= AppUrl::basePath() ?>/index.php?route=acao-social&amp;id=<?= urlencode($acao['id']) ?>"
                                class="social-button"
                            >

                                Saiba mais

                                <i class="fa-solid fa-arrow-right"></i>

                            </a>


                        </div>


                    </article>


                <?php endforeach; ?>


            </div>


        <?php endif; ?>


    </div>

</section>


<?php

$content = ob_get_clean();

require_once __DIR__ . '/../layouts/main.php';
