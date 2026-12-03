<footer class="footer" id="contato">

    <div class="container">

        <div class="footer-grid">

            <!-- ========================================
                 AVIGRO
            ======================================== -->

            <div class="footer-brand">

                <a
                    href="<?= AppUrl::basePath() ?>/"
                    class="footer-logo"
                >
                    <img
                        src="<?= AppUrl::basePath() ?>/assets/images/logo.png"
                        alt="AVIGRO"
                    >
                </a>

                <p>
                    Qualidade, tradição e compromisso
                    fazendo parte da mesa dos brasileiros.
                </p>


                <!-- ========================================
                     REDES SOCIAIS
                ======================================== -->

                <div class="footer-social">

                    <a
                        href="https://www.instagram.com/grupoavigro/"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="Instagram da AVIGRO"
                        title="Instagram"
                    >
                        <i class="fa-brands fa-instagram"></i>
                    </a>

                </div>

            </div>


            <!-- ========================================
                 NAVEGAÇÃO
            ======================================== -->

            <div class="footer-column">

                <h3>
                    Navegação
                </h3>

                <ul>

                    <li>
                        <a href="<?= AppUrl::basePath() ?>/">
                            Home
                        </a>
                    </li>

                    <li>
                        <a href="<?= AppUrl::basePath() ?>/index.php?route=empresa">
                            Empresa
                        </a>
                    </li>

                    <li>
                        <a href="<?= AppUrl::basePath() ?>/index.php?route=produtos">
                            Produtos
                        </a>
                    </li>

                    <li>
                        <a href="<?= AppUrl::basePath() ?>/index.php?route=receitas">
                            Receitas
                        </a>
                    </li>

                    <li>
                        <a href="<?= AppUrl::basePath() ?>/index.php?route=social">
                            Social
                        </a>
                    </li>

                    <li>
                        <a href="<?= AppUrl::basePath() ?>/index.php?route=trabalhe-conosco">
                            Trabalhe Conosco
                        </a>
                    </li>

                    <li>
                        <a href="<?= AppUrl::basePath() ?>/index.php?route=privacidade">
                            Privacidade e Proteção de Dados
                        </a>
                    </li>

                </ul>

            </div>


            <!-- ========================================
                 CONTATO
            ======================================== -->

            <div class="footer-column">

                <h3>
                    Contato
                </h3>

                <ul class="footer-contact">

                    <!-- ENDEREÇO -->

                    <li>

                        <i class="fa-solid fa-location-dot"></i>

                        <span>
                            Rua Vila dos Coqueiros, 520<br>
                            Rod. BR 101 - KM 193<br>
                            Conceição da Feira - Bahia<br>
                            CEP: 44320-000
                        </span>

                    </li>


                    <!-- TELEFONE -->

                    <li>

                        <i class="fa-solid fa-phone"></i>

                        <a href="tel:+557532443500">
                            (75) 3244-3500
                        </a>

                    </li>


                    <!-- E-MAIL -->

                    <li>

                        <i class="fa-solid fa-envelope"></i>

                        <a href="mailto:sac@avigro.com.br">
                            sac@avigro.com.br
                        </a>

                    </li>


                    <!-- PRIVACIDADE / DPO -->

                    <li>

                        <i class="fa-solid fa-shield-halved"></i>

                        <a href="mailto:dpo@avigro.com.br">
                            dpo@avigro.com.br
                        </a>

                    </li>

                </ul>

            </div>


            <!-- ========================================
                 LOCALIZAÇÃO
            ======================================== -->

            <div class="footer-column">

                <h3>
                    Localização
                </h3>

                <div class="footer-map">

                    <iframe
                        src="https://www.google.com/maps?q=Rua%20Vila%20dos%20Coqueiros%20520%20BR%20101%20KM%20193%20Concei%C3%A7%C3%A3o%20da%20Feira%20Bahia%2044320-000&output=embed"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        allowfullscreen
                        title="Localização da AVIGRO"
                    >
                    </iframe>

                </div>

            </div>

        </div>


        <!-- ========================================
             RODAPÉ INFERIOR
        ======================================== -->

        <div class="footer-bottom">

            <p>
                &copy; <?= date('Y') ?> AVIGRO.
                Todos os direitos reservados.
            </p>


            <div class="footer-bottom-links">

                <a href="<?= AppUrl::basePath() ?>/index.php?route=privacidade">
                    Privacidade e Proteção de Dados
                </a>

            </div>


            <p>
                Desenvolvido para AVIGRO
            </p>

        </div>

    </div>

</footer>