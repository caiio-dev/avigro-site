<?php

$title = $acao
    ? 'AVIGRO | ' . $acao['titulo']
    : 'AVIGRO | Ação não encontrada';


/*
 * Converte cada parte do caminho separadamente.
 *
 * Exemplo:
 * social/copa-avigro/foto 1.JPG
 *
 * vira:
 * social/copa-avigro/foto%201.JPG
 *
 * sem transformar as barras "/" em "%2F".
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
     DETALHE DA AÇÃO SOCIAL
======================================== -->

<section class="social-detail">

    <div class="container">


        <!-- ========================================
             VOLTAR
        ======================================== -->

        <a
            href="<?= AppUrl::basePath() ?>/index.php?route=social"
            class="social-back"
        >

            <i class="fa-solid fa-arrow-left"></i>

            Voltar para Social

        </a>


        <?php if ($acao === null): ?>


            <!-- ========================================
                 AÇÃO NÃO ENCONTRADA
            ======================================== -->

            <div class="social-empty">

                <h1>
                    Ação não encontrada
                </h1>

                <p>
                    Não encontramos a ação social solicitada.
                </p>

            </div>


        <?php else: ?>


            <!-- ========================================
                 CABEÇALHO
            ======================================== -->

            <header class="social-detail-header">

                <span class="social-label">
                    AÇÃO SOCIAL
                </span>

                <h1>
                    <?= htmlspecialchars(
                        $acao['titulo'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                </h1>


                <?php if (!empty($acao['data'])): ?>

                    <p>
                        <?= htmlspecialchars(
                            $acao['data'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </p>

                <?php endif; ?>

            </header>


            <!-- ========================================
                 IMAGEM PRINCIPAL
            ======================================== -->

            <?php if (!empty($acao['imagem'])): ?>

                <?php
                $imagemPrincipal =
                    $encodeImagePath(
                        $acao['imagem']
                    );
                ?>

                <div class="social-detail-cover">

                    <img
                        src="<?= AppUrl::basePath() ?>/assets/images/<?= $imagemPrincipal ?>"
                        alt="<?= htmlspecialchars(
                            $acao['titulo'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>"
                        loading="eager"
                    >

                </div>

            <?php endif; ?>


            <!-- ========================================
                 DESCRIÇÃO
            ======================================== -->

            <?php
            $descricao =
                $acao['descricao'] ?? '';

            $paragrafos = preg_split(
                '/\R{2,}/',
                trim($descricao)
            );
            ?>


            <?php if (!empty(trim($descricao))): ?>

                <div class="social-detail-text">

                    <?php foreach ($paragrafos as $paragrafo): ?>

                        <?php if (trim($paragrafo) !== ''): ?>

                            <p>
                                <?= nl2br(
                                    htmlspecialchars(
                                        trim($paragrafo),
                                        ENT_QUOTES,
                                        'UTF-8'
                                    )
                                ) ?>
                            </p>

                        <?php endif; ?>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>


            <!-- ========================================
                 GALERIA
            ======================================== -->

            <?php if (!empty($acao['galeria'])): ?>

                <div class="social-gallery">

                    <div class="social-gallery-header">

                        <span class="social-label">
                            REGISTROS
                        </span>

                        <h2>
                            Galeria de fotos
                        </h2>

                    </div>


                    <div class="social-gallery-grid">

                        <?php foreach ($acao['galeria'] as $foto): ?>

                            <?php
                            $fotoPath =
                                $encodeImagePath(
                                    $foto
                                );
                            ?>

                            <div class="social-gallery-item">

                                <img
                                    src="<?= AppUrl::basePath() ?>/assets/images/<?= $fotoPath ?>"
                                    alt="<?= htmlspecialchars(
                                        'Registro da ação ' . $acao['titulo'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>"
                                    loading="lazy"
                                >

                            </div>

                        <?php endforeach; ?>

                    </div>

                </div>

            <?php endif; ?>


        <?php endif; ?>


    </div>

</section>


<?php

$content = ob_get_clean();

require_once __DIR__ . '/../layouts/main.php';