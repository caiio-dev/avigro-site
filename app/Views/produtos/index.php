<?php

$title = 'AVIGRO | Produtos';

ob_start();

?>

<!-- ========================================
     HERO
======================================== -->

<section class="products-page-hero">

    <div class="container">

        <span class="products-page-label">
            PRODUTOS AVIGRO
        </span>

        <h1>
            Qualidade para todos
            os momentos.
        </h1>

        <p>
            Conheça nossas linhas de produtos e encontre
            a opção ideal para cada receita.
        </p>

    </div>

</section>


<!-- ========================================
     CATÁLOGO
======================================== -->

<section class="products-catalog">

    <div class="container">

        <div class="products-catalog-header">

            <span class="products-page-label">
                NOSSO CATÁLOGO
            </span>

            <h2>
                Explore nossos produtos
            </h2>

            <p>
                Escolha uma categoria para encontrar
                os produtos que procura.
            </p>

        </div>


        <!-- ========================================
             FILTROS
        ======================================== -->

        <div class="products-filters">

            <button
                type="button"
                class="product-filter active"
                data-filter="todos">
                Todos
            </button>

            <button
                type="button"
                class="product-filter"
                data-filter="bandejas">
                Bandejas
            </button>

            <button
                type="button"
                class="product-filter"
                data-filter="temperados">
                Temperados
            </button>

            <button
                type="button"
                class="product-filter"
                data-filter="congelados">
                Congelados
            </button>

        </div>


        <!-- ========================================
             GRID
        ======================================== -->

        <div class="products-page-grid">


            <!-- ========================================
                 BANDEJAS
            ======================================== -->


            <!-- ASA -->

            <article
                class="product-page-card"
                data-category="bandejas">

                <div class="product-page-image">

                    <img
                        src="<?= AppUrl::basePath() ?>/assets/images/ASINHA.png"
                        alt="Asa de frango Avigro">

                </div>

                <div class="product-page-content">

                    <span class="product-page-category">
                        BANDEJAS
                    </span>

                    <h3>
                        Asa
                    </h3>

                    <p>
                        Qualidade Avigro para suas receitas.
                    </p>

                    <a
                        href="<?= AppUrl::basePath() ?>/index.php?route=produto&id=asa"
                        class="product-page-button">
                        Ver produto
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                </div>

            </article>


            <!-- COXA -->

            <article
                class="product-page-card"
                data-category="bandejas">

                <div class="product-page-image">

                    <img
                        src="<?= AppUrl::basePath() ?>/assets/images/COXA.png"
                        alt="Coxa de frango Avigro">

                </div>

                <div class="product-page-content">

                    <span class="product-page-category">
                        BANDEJAS
                    </span>

                    <h3>
                        Coxa
                    </h3>

                    <p>
                        Sabor e qualidade em cada embalagem.
                    </p>

                    <a
                        href="<?= AppUrl::basePath() ?>/index.php?route=produto&id=coxa"
                        class="product-page-button">
                        Ver produto
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                </div>

            </article>


            <!-- SOBRECOXA -->

            <article
                class="product-page-card"
                data-category="bandejas">

                <div class="product-page-image">

                    <img
                        src="<?= AppUrl::basePath() ?>/assets/images/SOBRECOXA.png"
                        alt="Sobrecoxa de frango Avigro">

                </div>

                <div class="product-page-content">

                    <span class="product-page-category">
                        BANDEJAS
                    </span>

                    <h3>
                        Sobrecoxa
                    </h3>

                    <p>
                        Sabor e qualidade para suas receitas.
                    </p>

                    <a
                        href="<?= AppUrl::basePath() ?>/index.php?route=produto&id=sobrecoxa"
                        class="product-page-button">
                        Ver produto
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                </div>

            </article>


            <!-- CORAÇÃO -->

            <article
                class="product-page-card"
                data-category="bandejas">

                <div class="product-page-image">

                    <img
                        src="<?= AppUrl::basePath() ?>/assets/images/CORAÇÃO.png"
                        alt="Coração de frango Avigro">

                </div>

                <div class="product-page-content">

                    <span class="product-page-category">
                        BANDEJAS
                    </span>

                    <h3>
                        Coração
                    </h3>

                    <p>
                        Sabor marcante e qualidade Avigro.
                    </p>

                    <a
                        href="<?= AppUrl::basePath() ?>/index.php?route=produto&id=coracao"
                        class="product-page-button">
                        Ver produto
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                </div>

            </article>


            <!-- COXINHA DA ASA -->

            <article
                class="product-page-card"
                data-category="bandejas">

                <div class="product-page-image">

                    <img
                        src="<?= AppUrl::basePath() ?>/assets/images/COXINHA-DA-ASA.png"
                        alt="Coxinha da asa Avigro">

                </div>

                <div class="product-page-content">

                    <span class="product-page-category">
                        BANDEJAS
                    </span>

                    <h3>
                        Coxinha da Asa
                    </h3>

                    <p>
                        Um corte saboroso para suas receitas.
                    </p>

                    <a
                        href="<?= AppUrl::basePath() ?>/index.php?route=produto&id=coxinha-da-asa"
                        class="product-page-button">
                        Ver produto
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                </div>

            </article>


            <!-- FÍGADO -->

            <article
                class="product-page-card"
                data-category="bandejas">

                <div class="product-page-image">

                    <img
                        src="<?= AppUrl::basePath() ?>/assets/images/FIGADO.png"
                        alt="Fígado de frango Avigro">

                </div>

                <div class="product-page-content">

                    <span class="product-page-category">
                        BANDEJAS
                    </span>

                    <h3>
                        Fígado
                    </h3>

                    <p>
                        Qualidade e sabor em cada embalagem.
                    </p>

                    <a
                        href="<?= AppUrl::basePath() ?>/index.php?route=produto&id=figado"
                        class="product-page-button">
                        Ver produto
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                </div>

            </article>

            <!-- PEITO -->

            <article
                class="product-page-card"
                data-category="bandejas">

                <div class="product-page-image">

                    <img
                        src="<?= AppUrl::basePath() ?>/assets/images/PEITO.png"
                        alt="Filé de peito Avigro">

                </div>

                <div class="product-page-content">

                    <span class="product-page-category">
                        BANDEJAS
                    </span>

                    <h3>
                        Peito
                    </h3>

                    <p>
                        Um corte suculento e versátil, ideal para assados, grelhados e receitas do dia a dia.
                    </p>

                    <a
                        href="<?= AppUrl::basePath() ?>/index.php?route=produto&id=peito"
                        class="product-page-button">
                        Ver produto
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                </div>

            </article>


            <!-- SASSAMI BANDEJA -->

            <article
                class="product-page-card"
                data-category="bandejas">

                <div class="product-page-image">

                    <img
                        src="<?= AppUrl::basePath() ?>/assets/images/SASSAMI1.png"
                        alt="Sassami de frango Avigro">

                </div>

                <div class="product-page-content">

                    <span class="product-page-category">
                        BANDEJAS
                    </span>

                    <h3>
                        Sassami
                    </h3>

                    <p>
                        Corte macio e prático, ideal para preparações rápidas e variadas.
                    </p>

                    <a
                        href="<?= AppUrl::basePath() ?>/index.php?route=produto&id=sassami-bandeja"
                        class="product-page-button">
                        Ver produto
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                </div>

            </article>


            <!-- COXA E SOBRECOXA BANDEJA -->

            <article
                class="product-page-card"
                data-category="bandejas">

                <div class="product-page-image">

                    <img
                        src="<?= AppUrl::basePath() ?>/assets/images/COXA-SOBRECOXA.png"
                        alt="Coxa e sobrecoxa de frango Avigro">

                </div>

                <div class="product-page-content">

                    <span class="product-page-category">
                        BANDEJAS
                    </span>

                    <h3>
                        Coxa e Sobrecoxa
                    </h3>

                    <p>
                        Cortes saborosos e suculentos, ideais para assados e diferentes receitas.
                    </p>

                    <a
                        href="<?= AppUrl::basePath() ?>/index.php?route=produto&id=coxa-sobrecoxa"
                        class="product-page-button">
                        Ver produto
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                </div>

            </article>


            <!-- FILÉ DE PEITO -->

            <article
                class="product-page-card"
                data-category="bandejas">

                <div class="product-page-image">

                    <img
                        src="<?= AppUrl::basePath() ?>/assets/images/FILE-DE-PEITO.png"
                        alt="Filé de peito Avigro">

                </div>

                <div class="product-page-content">

                    <span class="product-page-category">
                        BANDEJAS
                    </span>

                    <h3>
                        Filé de Peito
                    </h3>

                    <p>
                        Um corte versátil para diferentes preparações.
                    </p>

                    <a
                        href="<?= AppUrl::basePath() ?>/index.php?route=produto&id=file-de-peito"
                        class="product-page-button">
                        Ver produto
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                </div>

            </article>


            <!-- MEIO DA ASA -->

            <article
                class="product-page-card"
                data-category="bandejas">

                <div class="product-page-image">

                    <img
                        src="<?= AppUrl::basePath() ?>/assets/images/MEIO DA ASA.png"
                        alt="Meio da asa Avigro">

                </div>

                <div class="product-page-content">

                    <span class="product-page-category">
                        BANDEJAS
                    </span>

                    <h3>
                        Meio da Asa
                    </h3>

                    <p>
                        Sabor e qualidade para suas receitas.
                    </p>

                    <a
                        href="<?= AppUrl::basePath() ?>/index.php?route=produto&id=meio-da-asa"
                        class="product-page-button">
                        Ver produto
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                </div>

            </article>


            <!-- MOELA -->

            <article
                class="product-page-card"
                data-category="bandejas">

                <div class="product-page-image">

                    <img
                        src="<?= AppUrl::basePath() ?>/assets/images/MOELA.png"
                        alt="Moela de frango Avigro">

                </div>

                <div class="product-page-content">

                    <span class="product-page-category">
                        BANDEJAS
                    </span>

                    <h3>
                        Moela
                    </h3>

                    <p>
                        Qualidade Avigro para diferentes preparações.
                    </p>

                    <a
                        href="<?= AppUrl::basePath() ?>/index.php?route=produto&id=moela"
                        class="product-page-button">
                        Ver produto
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                </div>

            </article>


            <!-- ========================================
                 TEMPERADOS
            ======================================== -->


            <!-- ASA TEMPERADA -->

            <article
                class="product-page-card"
                data-category="temperados">

                <div class="product-page-image">

                    <img
                        src="<?= AppUrl::basePath() ?>/assets/images/ASA TEMPERADA.png"
                        alt="Asa temperada Avigro">

                </div>

                <div class="product-page-content">

                    <span class="product-page-category">
                        TEMPERADOS
                    </span>

                    <h3>
                        Asa Temperada
                    </h3>

                    <p>
                        Sabor e praticidade para suas receitas.
                    </p>

                    <a
                        href="<?= AppUrl::basePath() ?>/index.php?route=produto&id=asa-temperada"
                        class="product-page-button">
                        Ver produto
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                </div>

            </article>


            <!-- COXA E SOBRECOXA TEMPERADA -->

            <article
                class="product-page-card"
                data-category="temperados">

                <div class="product-page-image">

                    <img
                        src="<?= AppUrl::basePath() ?>/assets/images/COXA E SOBRECOXA TEMPERADA.png"
                        alt="Coxa e sobrecoxa temperada Avigro">

                </div>

                <div class="product-page-content">

                    <span class="product-page-category">
                        TEMPERADOS
                    </span>

                    <h3>
                        Coxa e Sobrecoxa
                    </h3>

                    <p>
                        Temperada para facilitar o preparo.
                    </p>

                    <a
                        href="<?= AppUrl::basePath() ?>/index.php?route=produto&id=coxa-sobrecoxa-temperada"
                        class="product-page-button">
                        Ver produto
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                </div>

            </article>


            <!-- COXA TEMPERADA -->

            <article
                class="product-page-card"
                data-category="temperados">

                <div class="product-page-image">

                    <img
                        src="<?= AppUrl::basePath() ?>/assets/images/COXA TEMPERADA.png"
                        alt="Coxa temperada Avigro">

                </div>

                <div class="product-page-content">

                    <span class="product-page-category">
                        TEMPERADOS
                    </span>

                    <h3>
                        Coxa Temperada
                    </h3>

                    <p>
                        Praticidade e sabor em cada preparo.
                    </p>

                    <a
                        href="<?= AppUrl::basePath() ?>/index.php?route=produto&id=coxa-temperada"
                        class="product-page-button">
                        Ver produto
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                </div>

            </article>


            <!-- COXINHA DA ASA TEMPERADA -->

            <article
                class="product-page-card"
                data-category="temperados">

                <div class="product-page-image">

                    <img
                        src="<?= AppUrl::basePath() ?>/assets/images/COXINHA DA ASA TEMPERADA.png"
                        alt="Coxinha da asa temperada Avigro">

                </div>

                <div class="product-page-content">

                    <span class="product-page-category">
                        TEMPERADOS
                    </span>

                    <h3>
                        Coxinha da Asa
                    </h3>

                    <p>
                        Um sabor especial para suas receitas.
                    </p>

                    <a
                        href="<?= AppUrl::basePath() ?>/index.php?route=produto&id=coxinha-asa-temperada"
                        class="product-page-button">
                        Ver produto
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                </div>

            </article>


            <!-- FILÉ DE PEITO TEMPERADO -->

            <article
                class="product-page-card"
                data-category="temperados">

                <div class="product-page-image">

                    <img
                        src="<?= AppUrl::basePath() ?>/assets/images/FILE DE PEITO TEMPERADO.png"
                        alt="Filé de peito temperado Avigro">

                </div>

                <div class="product-page-content">

                    <span class="product-page-category">
                        TEMPERADOS
                    </span>

                    <h3>
                        Filé de Peito
                    </h3>

                    <p>
                        Um corte prático e versátil para o dia a dia.
                    </p>

                    <a
                        href="<?= AppUrl::basePath() ?>/index.php?route=produto&id=file-peito-temperado"
                        class="product-page-button">
                        Ver produto
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                </div>

            </article>


            <!-- FRANGO A PASSARINHO -->

            <article
                class="product-page-card"
                data-category="temperados">

                <div class="product-page-image">

                    <img
                        src="<?= AppUrl::basePath() ?>/assets/images/frango a passarinho.png"
                        alt="Frango a passarinho temperado Avigro">

                </div>

                <div class="product-page-content">

                    <span class="product-page-category">
                        TEMPERADOS
                    </span>

                    <h3>
                        Frango a Passarinho
                    </h3>

                    <p>
                        Pronto para deixar suas receitas ainda mais saborosas.
                    </p>

                    <a
                        href="<?= AppUrl::basePath() ?>/index.php?route=produto&id=frango-passarinho-temperado"
                        class="product-page-button">
                        Ver produto
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                </div>

            </article>


            <!-- MEIO DA ASA TEMPERADA -->

            <article
                class="product-page-card"
                data-category="temperados">

                <div class="product-page-image">

                    <img
                        src="<?= AppUrl::basePath() ?>/assets/images/meio da asa temperada.png"
                        alt="Meio da asa temperada Avigro">

                </div>

                <div class="product-page-content">

                    <span class="product-page-category">
                        TEMPERADOS
                    </span>

                    <h3>
                        Meio da Asa
                    </h3>

                    <p>
                        Temperado para mais praticidade no preparo.
                    </p>

                    <a
                        href="<?= AppUrl::basePath() ?>/index.php?route=produto&id=meio-asa-temperada"
                        class="product-page-button">
                        Ver produto
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                </div>

            </article>


            <!-- SASSAMI -->

            <article
                class="product-page-card"
                data-category="temperados">

                <div class="product-page-image">

                    <img
                        src="<?= AppUrl::basePath() ?>/assets/images/sassami.png"
                        alt="Sassami Avigro">

                </div>

                <div class="product-page-content">

                    <span class="product-page-category">
                        TEMPERADOS
                    </span>

                    <h3>
                        Sassami
                    </h3>

                    <p>
                        Leve, prático e cheio de sabor.
                    </p>

                    <a
                        href="<?= AppUrl::basePath() ?>/index.php?route=produto&id=sassami"
                        class="product-page-button">
                        Ver produto
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                </div>

            </article>


            <!-- SOBRECOXA TEMPERADA -->

            <article
                class="product-page-card"
                data-category="temperados">

                <div class="product-page-image">

                    <img
                        src="<?= AppUrl::basePath() ?>/assets/images/SOBRECOXA TEMPERADA.png"
                        alt="Sobrecoxa temperada Avigro">

                </div>

                <div class="product-page-content">

                    <span class="product-page-category">
                        TEMPERADOS
                    </span>

                    <h3>
                        Sobrecoxa
                    </h3>

                    <p>
                        Sabor e praticidade para suas receitas.
                    </p>

                    <a
                        href="<?= AppUrl::basePath() ?>/index.php?route=produto&id=sobrecoxa-temperada"
                        class="product-page-button">
                        Ver produto
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                </div>

            </article>


            <!-- ========================================
                 CONGELADOS
            ======================================== -->


            <!-- FRANGO CONGELADO -->

            <article
                class="product-page-card"
                data-category="congelados">

                <div class="product-page-image">

                    <img
                        src="<?= AppUrl::basePath() ?>/assets/images/Frango Congelado.png"
                        alt="Frango congelado Avigro">

                </div>

                <div class="product-page-content">

                    <span class="product-page-category">
                        CONGELADOS
                    </span>

                    <h3>
                        Frango Congelado
                    </h3>

                    <p>
                        Com pés, cabeça e fígado.
                    </p>

                    <a
                        href="<?= AppUrl::basePath() ?>/index.php?route=produto&id=frango-congelado"
                        class="product-page-button">
                        Ver produto
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                </div>

            </article>


            <!-- FRANGO CONGELADO 2 FÍGADOS -->

            <article
                class="product-page-card"
                data-category="congelados">

                <div class="product-page-image">

                    <img
                        src="<?= AppUrl::basePath() ?>/assets/images/Frango congelado 2 figados.png"
                        alt="Frango congelado com dois fígados Avigro">

                </div>

                <div class="product-page-content">

                    <span class="product-page-category">
                        CONGELADOS
                    </span>

                    <h3>
                        Frango Congelado
                    </h3>

                    <p>
                        Com pés, cabeça e 2 fígados.
                    </p>

                    <a
                        href="<?= AppUrl::basePath() ?>/index.php?route=produto&id=frango-congelado-2-figados"
                        class="product-page-button">
                        Ver produto
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                </div>

            </article>


            <!-- FRANGO CONGELADO 2 MOELAS -->

            <article
                class="product-page-card"
                data-category="congelados">

                <div class="product-page-image">

                    <img
                        src="<?= AppUrl::basePath() ?>/assets/images/Frango congelado  2 moelas e 2 figados.png"
                        alt="Frango congelado com duas moelas e dois fígados Avigro">

                </div>

                <div class="product-page-content">

                    <span class="product-page-category">
                        CONGELADOS
                    </span>

                    <h3>
                        Frango Congelado
                    </h3>

                    <p>
                        Com pés, cabeça, 2 moelas e 2 fígados.
                    </p>

                    <a
                        href="<?= AppUrl::basePath() ?>/index.php?route=produto&id=frango-2-moelas-2-figados"
                        class="product-page-button">
                        Ver produto
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                </div>

            </article>


            <!-- FRANGO A PASSARINHO CONGELADO -->

            <article
                class="product-page-card"
                data-category="congelados">

                <div class="product-page-image">

                    <img
                        src="<?= AppUrl::basePath() ?>/assets/images/Frango a Passarinho congelado 1kg.png"
                        alt="Frango a passarinho congelado Avigro">

                </div>

                <div class="product-page-content">

                    <span class="product-page-category">
                        CONGELADOS
                    </span>

                    <h3>
                        Frango a Passarinho
                    </h3>

                    <p>
                        Congelado e prático para diferentes preparações.
                    </p>

                    <a
                        href="<?= AppUrl::basePath() ?>/index.php?route=produto&id=frango-passarinho-congelado"
                        class="product-page-button">
                        Ver produto
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                </div>

            </article>


            <!-- GALINHA -->

            <article
                class="product-page-card"
                data-category="congelados">

                <div class="product-page-image">

                    <img
                        src="<?= AppUrl::basePath() ?>/assets/images/congelado.png"
                        alt="Galinha congelada Avigro">

                </div>

                <div class="product-page-content">

                    <span class="product-page-category">
                        CONGELADOS
                    </span>

                    <h3>
                        Galinha Congelada
                    </h3>

                    <p>
                        Com pés, cabeça, moela, pescoço e fígado.
                    </p>

                    <a
                        href="<?= AppUrl::basePath() ?>/index.php?route=produto&id=galinha-congelada"
                        class="product-page-button">
                        Ver produto
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                </div>

            </article>


            <!-- LINGUIÇA 1KG -->

            <article
                class="product-page-card"
                data-category="congelados">

                <div class="product-page-image">

                    <img
                        src="<?= AppUrl::basePath() ?>/assets/images/LINGUIÇA DE FRANGO 1KG.png"
                        alt="Linguiça de frango congelada Avigro 1 kg">

                </div>

                <div class="product-page-content">

                    <span class="product-page-category">
                        CONGELADOS
                    </span>

                    <h3>
                        Linguiça de Frango 1 kg
                    </h3>

                    <p>
                        Congelada, prática e saborosa.
                    </p>

                    <a
                        href="<?= AppUrl::basePath() ?>/index.php?route=produto&id=linguica-frango-1kg"
                        class="product-page-button">
                        Ver produto
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                </div>

            </article>


            <!-- LINGUIÇA 5KG -->

            <article
                class="product-page-card"
                data-category="congelados">

                <div class="product-page-image">

                    <img
                        src="<?= AppUrl::basePath() ?>/assets/images/LINGUIÇA DE FRANGO 5KG.png"
                        alt="Linguiça de frango congelada Avigro 5 kg">

                </div>

                <div class="product-page-content">

                    <span class="product-page-category">
                        CONGELADOS
                    </span>

                    <h3>
                        Linguiça de Frango 5 kg
                    </h3>

                    <p>
                        Embalagem de 5 kg para maior rendimento.
                    </p>

                    <a
                        href="<?= AppUrl::basePath() ?>/index.php?route=produto&id=linguica-frango-5kg"
                        class="product-page-button">
                        Ver produto
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                </div>

            </article>

        </div>

    </div>

</section>


<?php

$content = ob_get_clean();

require_once __DIR__ . '/../layouts/main.php';
