<section class="recipes" id="receitas">

    <div class="container">

        <div class="recipes-header reveal">

            <span class="recipes-label">
                RECEITAS
            </span>

            <h2>
                Sabores para todos os momentos
            </h2>

            <p>
                Inspire-se com receitas deliciosas e práticas
                para preparar com os produtos Avigro.
            </p>

        </div>


        <div class="recipes-grid">

            <!-- ========================================
                 RECEITA 1
            ======================================== -->

            <article class="recipe-card">

                <div class="recipe-image">

                    <video
                        class="recipe-video"
                        src="<?= AppUrl::basePath() ?>/assets/videos/coxinha-web.mp4"
                        poster="<?= AppUrl::basePath() ?>/assets/images/video-posters/coxinha.jpg"
                        preload="metadata"
                        playsinline
                        controls>
                        Seu navegador não suporta vídeos.
                    </video>

                </div>

                <div class="recipe-content">

                    <span class="recipe-category">
                        RECEITA
                    </span>

                    <h3>
                        Coxinha na brasa com Barbecue
                    </h3>

                    <p>
                        Uma opção saborosa e prática para o dia a dia.
                    </p>

                </div>

            </article>


            <!-- ========================================
                 RECEITA 2
            ======================================== -->

            <article class="recipe-card">

                <div class="recipe-image">

                    <video
                        class="recipe-video"
                        src="<?= AppUrl::basePath() ?>/assets/videos/paolica-web.mp4"
                        poster="<?= AppUrl::basePath() ?>/assets/images/video-posters/paolica.jpg"
                        preload="metadata"
                        playsinline
                        controls>
                        Seu navegador não suporta vídeos.
                    </video>

                </div>

                <div class="recipe-content">

                    <span class="recipe-category">
                        RECEITA
                    </span>

                    <h3>
                        Pãoliça
                    </h3>

                    <p>
                        Uma receita especial para reunir a família.
                    </p>

                </div>

            </article>


            <!-- ========================================
                 RECEITA 3
            ======================================== -->

            <article class="recipe-card">

                <div class="recipe-image">

                    <video
                        class="recipe-video"
                        src="<?= AppUrl::basePath() ?>/assets/videos/sobrecoxa-web.mp4"
                        poster="<?= AppUrl::basePath() ?>/assets/images/video-posters/sobrecoxa.jpg"
                        preload="metadata"
                        playsinline
                        controls>
                        Seu navegador não suporta vídeos.
                    </video>

                </div>

                <div class="recipe-content">

                    <span class="recipe-category">
                        RECEITA
                    </span>

                    <h3>
                        Sobrecoxa com queijo derretendo
                    </h3>

                    <p>
                        Uma opção crocante e cheia de sabor.
                    </p>

                </div>

            </article>

        </div>


        <!-- ========================================
             BOTÃO — VER MAIS RECEITAS
        ======================================== -->

        <div class="recipes-more">

            <a
                href="<?= AppUrl::basePath() ?>/index.php?route=receitas"
                class="recipe-more-button">
                Ver mais receitas

                <i class="fa-solid fa-arrow-right"></i>
            </a>

        </div>

    </div>

</section>