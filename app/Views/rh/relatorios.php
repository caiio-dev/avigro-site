<?php

$activePage = 'relatorios';
$entradaRh = '/Site_Avigro_MVC/public/index.php';
$urlRelatorios = $entradaRh . '?route=rh/relatorios';
$escape = static fn (string $texto): string => htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
$numero = static fn (int $total): string => number_format($total, 0, ',', '.');
$formatarData = static fn (string $data): string => (new DateTimeImmutable($data))->format('d/m/Y');

$periodo = 'Todo o histórico';
if ($filtros['inicio'] !== '' && $filtros['fim'] !== '') {
    $periodo = $formatarData($filtros['inicio']) . ' a ' . $formatarData($filtros['fim']);
} elseif ($filtros['inicio'] !== '') {
    $periodo = 'A partir de ' . $formatarData($filtros['inicio']);
} elseif ($filtros['fim'] !== '') {
    $periodo = 'Até ' . $formatarData($filtros['fim']);
}

$grupos = [
    'Recrutamento' => [
        'candidaturas' => 'Total de candidaturas',
        'talentos' => 'Total no Banco de Talentos',
        'hoje' => 'Candidaturas hoje',
        'mes' => 'Candidaturas no mês atual',
    ],
    'Status atual das vagas' => [
        'publicadas' => 'Publicadas',
        'encerradas' => 'Encerradas',
        'rascunhos' => 'Rascunhos',
    ],
];

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Relatórios do RH | AVIGRO</title>
    <link rel="stylesheet" href="/Site_Avigro_MVC/public/assets/css/rh.css">
    <link rel="stylesheet" href="/Site_Avigro_MVC/public/assets/css/rh-candidatos.css">
    <link rel="stylesheet" href="/Site_Avigro_MVC/public/assets/css/rh-relatorios.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body class="rh-panel-body rh-relatorios">
    <div class="rh-layout">
        <?php require __DIR__ . '/partials/sidebar.php'; ?>

        <main class="rh-main">
            <header class="rh-topbar relatorios-topo">
                <div>
                    <span class="rh-small-label">PAINEL RH</span>
                    <h1>Relatórios do RH</h1>
                    <p class="relatorios-subtitulo">Indicadores de recrutamento, Banco de Talentos e vagas.</p>
                    <?php if ($erro === null): ?>
                        <p class="relatorios-emissao">Emitido em <?= $escape($emissao->format('d/m/Y \à\s H:i')) ?></p>
                    <?php endif; ?>
                </div>
                <?php if ($erro === null): ?>
                    <button type="button" class="rh-filter-button relatorios-imprimir" id="imprimir-relatorios">
                        <i class="fa-solid fa-print" aria-hidden="true"></i>
                        Imprimir / Salvar em PDF
                    </button>
                <?php endif; ?>
            </header>

            <section class="rh-filter-card relatorios-filtros" aria-labelledby="relatorios-filtros-titulo">
                <div class="rh-filter-title">
                    <h2 id="relatorios-filtros-titulo">Filtros</h2>
                </div>
                <form method="get" action="<?= $escape($entradaRh) ?>" class="rh-filters" aria-labelledby="relatorios-filtros-titulo">
                    <input type="hidden" name="route" value="rh/relatorios">
                    <div class="rh-filter-field">
                        <label for="relatorios-inicio">Data inicial</label>
                        <input type="date" id="relatorios-inicio" name="inicio" value="<?= $escape($filtros['inicio']) ?>">
                    </div>
                    <div class="rh-filter-field">
                        <label for="relatorios-fim">Data final</label>
                        <input type="date" id="relatorios-fim" name="fim" value="<?= $escape($filtros['fim']) ?>">
                    </div>
                    <div class="rh-filter-field">
                        <label for="relatorios-vaga">Vaga</label>
                        <select id="relatorios-vaga" name="vaga">
                            <option value="">Todas as vagas</option>
                            <?php foreach ($vagas as $slug => $titulo): ?>
                                <?php if ((string) $slug === '') { continue; } ?>
                                <option value="<?= $escape((string) $slug) ?>" <?= (string) $slug === $filtros['vaga'] ? 'selected' : '' ?>>
                                    <?= $escape($titulo) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="rh-filter-field">
                        <label for="relatorios-area">Área</label>
                        <select id="relatorios-area" name="area">
                            <option value="">Todas as áreas</option>
                            <?php foreach ($areas as $chave => $area): ?>
                                <option value="<?= $escape($chave) ?>" <?= $chave === $filtros['area'] ? 'selected' : '' ?>>
                                    <?= $escape($area['nome']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="rh-filter-actions">
                        <button type="submit" class="rh-filter-button">
                            <i class="fa-solid fa-filter" aria-hidden="true"></i>
                            Aplicar
                        </button>
                        <a class="rh-filter-clear" href="<?= $escape($urlRelatorios) ?>">Limpar</a>
                    </div>
                </form>
            </section>

            <?php if ($erro !== null): ?>
                <p class="relatorios-erro" role="alert"><?= $escape($erro) ?></p>
            <?php else: ?>
                <dl class="relatorios-recorte" aria-label="Filtros aplicados">
                    <div><dt>Período</dt><dd><?= $escape($periodo) ?></dd></div>
                    <div><dt>Vaga</dt><dd><?= $escape($vagas[$filtros['vaga']] ?? 'Todas as vagas') ?></dd></div>
                    <div><dt>Área</dt><dd><?= $escape($areas[$filtros['area']]['nome'] ?? 'Todas as áreas') ?></dd></div>
                </dl>
                <p class="relatorios-nota">
                    Hoje e mês atual consideram vaga e área. O Banco de Talentos considera período e área.
                    Os status das vagas são totais globais.
                </p>

                <?php foreach ($grupos as $tituloGrupo => $cards): ?>
                    <section class="relatorios-grupo">
                        <h2><?= $escape($tituloGrupo) ?></h2>
                        <div class="rh-dashboard-cards relatorios-cards">
                            <?php foreach ($cards as $chave => $rotulo): ?>
                                <article class="rh-dashboard-card" data-indicador="<?= $escape($chave) ?>">
                                    <div class="rh-dashboard-card-icon" aria-hidden="true"></div>
                                    <div>
                                        <span><?= $escape($rotulo) ?></span>
                                        <strong><?= $numero($indicadores[$chave]) ?></strong>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    </section>
                <?php endforeach; ?>

                <section class="rh-table-card relatorios-tabela" aria-labelledby="relatorios-por-vaga">
                    <h2 id="relatorios-por-vaga">Candidaturas por vaga</h2>
                    <?php if (!$porVaga): ?>
                        <p class="relatorios-vazio">Nenhuma candidatura por vaga nesse recorte.</p>
                    <?php else: ?>
                        <div class="rh-table-scroll" tabindex="0" role="region" aria-labelledby="relatorios-por-vaga">
                            <table class="rh-candidates-table" aria-labelledby="relatorios-por-vaga">
                                <thead>
                                    <tr><th scope="col">Vaga</th><th scope="col">Candidaturas</th></tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($porVaga as $slug => $total): ?>
                                        <tr>
                                            <th scope="row"><?= $escape($vagas[$slug] ?? (string) $slug) ?></th>
                                            <td><?= $numero($total) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </section>

                <section class="rh-table-card relatorios-tabela" aria-labelledby="relatorios-por-area">
                    <h2 id="relatorios-por-area">Candidatos por área</h2>
                    <?php if (!$porArea): ?>
                        <p class="relatorios-vazio">Nenhum registro por área nesse recorte.</p>
                    <?php else: ?>
                        <div class="rh-table-scroll" tabindex="0" role="region" aria-labelledby="relatorios-por-area">
                            <table class="rh-candidates-table relatorios-tabela-areas" aria-labelledby="relatorios-por-area">
                                <thead>
                                    <tr>
                                        <th scope="col">Área</th>
                                        <th scope="col">Candidaturas por vaga</th>
                                        <th scope="col">Banco de Talentos</th>
                                        <th scope="col">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($porArea as $linha): ?>
                                        <tr>
                                            <th scope="row"><?= $escape($linha['nome']) ?></th>
                                            <td><?= $numero($linha['candidaturas']) ?></td>
                                            <td><?= $numero($linha['talentos']) ?></td>
                                            <td><?= $numero($linha['total']) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </section>
            <?php endif; ?>
        </main>
    </div>
    <script>
        document.getElementById('imprimir-relatorios')?.addEventListener('click', () => window.print());
    </script>
</body>
</html>
