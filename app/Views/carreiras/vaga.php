<?php

$title = $vaga
    ? 'AVIGRO | ' . ($vaga['titulo'] ?? 'Vaga')
    : 'AVIGRO | Vaga não encontrada';


/* ========================================
   FUNÇÃO PARA ESCAPAR TEXTO
======================================== */

$escape = function ($valor): string {

    return htmlspecialchars(
        (string) $valor,
        ENT_QUOTES,
        'UTF-8'
    );
};


ob_start();

?>


<section class="career-detail">

    <div class="container">


        <!-- ========================================
             VOLTAR
        ======================================== -->

        <a
            href="<?= AppUrl::basePath() ?>/index.php?route=trabalhe-conosco#vagas"
            class="social-back"
        >

            <i class="fa-solid fa-arrow-left"></i>

            Voltar para vagas

        </a>


        <?php if ($vaga === null): ?>


            <!-- ========================================
                 VAGA NÃO ENCONTRADA
            ======================================== -->

            <div class="career-not-found">

                <i class="fa-solid fa-briefcase"></i>

                <h1>
                    Vaga não encontrada
                </h1>

                <p>
                    Esta oportunidade não está disponível
                    ou pode ter sido encerrada.
                </p>


                <a
                    href="<?= AppUrl::basePath() ?>/index.php?route=trabalhe-conosco"
                    class="career-apply-button"
                >

                    <i class="fa-solid fa-arrow-left"></i>

                    Ver outras oportunidades

                </a>

            </div>


        <?php else: ?>


            <!-- ========================================
                 CABEÇALHO
            ======================================== -->

            <div class="career-detail-header">


                <?php if (!empty($vaga['setor'])): ?>

                    <span class="careers-label">

                        <?= $escape($vaga['setor']) ?>

                    </span>

                <?php endif; ?>


                <h1>

                    <?= $escape(
                        $vaga['titulo']
                        ?? ''
                    ) ?>

                </h1>


                <!-- ========================================
                     INFORMAÇÕES DA VAGA
                ======================================== -->

                <div class="career-detail-meta">


                    <?php if (!empty($vaga['local'])): ?>

                        <span>

                            <i class="fa-solid fa-location-dot"></i>

                            <?= $escape($vaga['local']) ?>

                        </span>

                    <?php endif; ?>


                    <?php if (!empty($vaga['tipo'])): ?>

                        <span>

                            <i class="fa-solid fa-building"></i>

                            <?= $escape($vaga['tipo']) ?>

                        </span>

                    <?php endif; ?>


                    <?php if (!empty($vaga['contrato'])): ?>

                        <span>

                            <i class="fa-solid fa-file-contract"></i>

                            <?= $escape($vaga['contrato']) ?>

                        </span>

                    <?php endif; ?>


                </div>


                <!-- ========================================
                     CTA PRINCIPAL
                ======================================== -->

                <a
                    href="<?= AppUrl::basePath() ?>/index.php?route=candidatar&id=<?= urlencode($vaga['id']) ?>"
                    class="career-apply-button"
                >

                    <i class="fa-solid fa-paper-plane"></i>

                    Candidatar-se à vaga

                </a>


            </div>


            <!-- ========================================
                 CONTEÚDO
            ======================================== -->

            <div class="career-detail-grid">


                <!-- ========================================
                     COLUNA PRINCIPAL
                ======================================== -->

                <div class="career-detail-content">


                    <!-- ========================================
                         DESCRIÇÃO
                    ======================================== -->

                    <?php if (!empty($vaga['descricao'])): ?>

                        <section class="career-detail-section">

                            <span class="careers-label">
                                SOBRE A VAGA
                            </span>

                            <h2>
                                Descrição da oportunidade
                            </h2>


                            <p>

                                <?= nl2br(
                                    $escape(
                                        $vaga['descricao']
                                    )
                                ) ?>

                            </p>

                        </section>

                    <?php endif; ?>


                    <!-- ========================================
                         REQUISITOS
                    ======================================== -->

                    <?php if (!empty($vaga['requisitos'])): ?>

                        <section class="career-detail-section">

                            <span class="careers-label">
                                REQUISITOS
                            </span>

                            <h2>
                                O que buscamos
                            </h2>


                            <ul class="career-list">

                                <?php foreach (
                                    $vaga['requisitos']
                                    as $requisito
                                ): ?>

                                    <li>

                                        <i class="fa-solid fa-check"></i>

                                        <span>

                                            <?= $escape(
                                                $requisito
                                            ) ?>

                                        </span>

                                    </li>

                                <?php endforeach; ?>

                            </ul>

                        </section>

                    <?php endif; ?>


                    <!-- ========================================
                         DIFERENCIAIS
                    ======================================== -->

                    <?php if (!empty($vaga['diferenciais'])): ?>

                        <section class="career-detail-section">

                            <span class="careers-label">
                                DIFERENCIAIS
                            </span>

                            <h2>
                                Será um diferencial
                            </h2>


                            <ul class="career-list">

                                <?php foreach (
                                    $vaga['diferenciais']
                                    as $diferencial
                                ): ?>

                                    <li>

                                        <i class="fa-solid fa-plus"></i>

                                        <span>

                                            <?= $escape(
                                                $diferencial
                                            ) ?>

                                        </span>

                                    </li>

                                <?php endforeach; ?>

                            </ul>

                        </section>

                    <?php endif; ?>


                    <!-- ========================================
                         RESPONSABILIDADES
                         OPCIONAL
                    ======================================== -->

                    <?php if (!empty($vaga['responsabilidades'])): ?>

                        <section class="career-detail-section">

                            <span class="careers-label">
                                ATIVIDADES
                            </span>

                            <h2>
                                Principais responsabilidades
                            </h2>


                            <ul class="career-list">

                                <?php foreach (
                                    $vaga['responsabilidades']
                                    as $responsabilidade
                                ): ?>

                                    <li>

                                        <i class="fa-solid fa-check"></i>

                                        <span>

                                            <?= $escape(
                                                $responsabilidade
                                            ) ?>

                                        </span>

                                    </li>

                                <?php endforeach; ?>

                            </ul>

                        </section>

                    <?php endif; ?>


                </div>


                <!-- ========================================
                     COLUNA LATERAL
                ======================================== -->

                <aside class="career-application">


                    <div class="career-application-icon">

                        <i class="fa-solid fa-user-plus"></i>

                    </div>


                    <span class="careers-label">
                        CANDIDATURA
                    </span>


                    <h2>
                        Interessado nesta oportunidade?
                    </h2>


                    <p>
                        Clique no botão abaixo para preencher
                        seus dados e enviar seu currículo para
                        esta vaga.
                    </p>


                    <a
                        href="<?= AppUrl::basePath() ?>/index.php?route=candidatar&id=<?= urlencode($vaga['id']) ?>"
                        class="career-apply-button"
                    >

                        <i class="fa-solid fa-paper-plane"></i>

                        Candidatar-se à vaga

                    </a>


                    <div class="career-application-divider"></div>


                    <p class="career-application-secondary">

                        Esta vaga não combina com o seu perfil?

                    </p>


                    <a
                        href="<?= AppUrl::basePath() ?>/index.php?route=trabalhe-conosco#banco-talentos"
                        class="career-talent-link"
                    >

                        <i class="fa-solid fa-users"></i>

                        Cadastrar no Banco de Talentos

                    </a>


                    <div class="career-privacy-note">

                        <i class="fa-solid fa-shield-halved"></i>

                        <span>

                            Seus dados serão tratados conforme
                            nosso

                            <a
                                href="<?= AppUrl::basePath() ?>/index.php?route=privacidade"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                Aviso de Privacidade
                            </a>.

                        </span>

                    </div>


                </aside>


            </div>


        <?php endif; ?>


    </div>

</section>


<?php

$content = ob_get_clean();

require_once __DIR__ . '/../layouts/main.php';