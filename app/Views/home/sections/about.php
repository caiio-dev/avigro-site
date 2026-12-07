<section class="about" id="empresa">

    <div class="container about-container">

        <div class="about-image reveal-left">

            <video
                class="about-video"
                autoplay
                muted
                loop
                playsinline
                preload="metadata"
                poster="<?= AppUrl::basePath() ?>/assets/images/video-posters/fabrica.jpg"
            >
                <source
                    src="<?= AppUrl::basePath() ?>/assets/videos/fabrica-web.mp4"
                    type="video/mp4"
                >

                Seu navegador não suporta vídeos.
            </video>

        </div>


        <div class="about-content reveal-right">

            <div class="about-heading">
                <span class="about-label">
                    QUEM SOMOS
                </span>


                <h2>
                    Tradição,
                    <br>
                    qualidade e inovação.
                </h2>
            </div>

            <div class="about-copy">
                <p>
                    A AVIGRO trabalha diariamente para levar
                    alimentos de qualidade à mesa dos brasileiros,
                    unindo experiência, tecnologia e compromisso
                    em cada etapa da produção.
                </p>


                <p>
                    Nossa trajetória é construída por pessoas,
                    processos e investimentos constantes,
                    buscando sempre evoluir e atender às
                    necessidades dos nossos clientes.
                </p>


                <a
                    href="<?= AppUrl::basePath() ?>/index.php?route=empresa"
                    class="btn btn-primary"
                >
                    Conheça nossa história

                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>

        </div>

    </div>

</section>