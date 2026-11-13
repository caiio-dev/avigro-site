<?php

/* ========================================
   OTIMIZADOR DE IMAGENS JPG/JPEG
   AVIGRO
======================================== */

$diretorioBase =
    __DIR__
    . '/public/assets/images/social';


$larguraMaxima = 1920;
$alturaMaxima = 1920;

$qualidadeJpeg = 82;


/* ========================================
   VERIFICA GD
======================================== */

if (!extension_loaded('gd')) {

    exit(
        "ERRO: A extensão GD do PHP não está habilitada."
        . PHP_EOL
    );
}


/* ========================================
   VERIFICA DIRETÓRIO
======================================== */

if (!is_dir($diretorioBase)) {

    exit(
        "ERRO: Diretório não encontrado:"
        . PHP_EOL
        . $diretorioBase
        . PHP_EOL
    );
}


/* ========================================
   FORMATAR TAMANHO
======================================== */

function formatarMB(int $bytes): string
{
    return number_format(
        $bytes / 1024 / 1024,
        2,
        ',',
        '.'
    ) . ' MB';
}


/* ========================================
   CONTADORES
======================================== */

$totalArquivos = 0;

$totalOriginal = 0;

$totalFinal = 0;

$erros = 0;


/* ========================================
   PERCORRE PASTAS
======================================== */

$iterator =
    new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator(
            $diretorioBase,
            RecursiveDirectoryIterator::SKIP_DOTS
        )
    );


foreach ($iterator as $arquivo) {

    if (!$arquivo->isFile()) {
        continue;
    }


    $caminho =
        $arquivo->getPathname();


    $extensao =
        strtolower(
            $arquivo->getExtension()
        );


    /* ========================================
       SOMENTE JPG / JPEG
    ======================================== */

    if (
        !in_array(
            $extensao,
            [
                'jpg',
                'jpeg'
            ],
            true
        )
    ) {
        continue;
    }


    $tamanhoOriginal =
        filesize($caminho);


    $dadosImagem =
        @getimagesize($caminho);


    if ($dadosImagem === false) {

        echo
            "[ERRO] Não foi possível ler: "
            . $caminho
            . PHP_EOL;

        $erros++;

        continue;
    }


    [$larguraOriginal, $alturaOriginal] =
        $dadosImagem;


    $imagemOriginal =
        @imagecreatefromjpeg(
            $caminho
        );


    if (!$imagemOriginal) {

        echo
            "[ERRO] JPG inválido: "
            . $caminho
            . PHP_EOL;

        $erros++;

        continue;
    }


    /* ========================================
       CORRIGE ORIENTAÇÃO EXIF
    ======================================== */

    if (
        function_exists('exif_read_data')
    ) {

        $exif =
            @exif_read_data(
                $caminho
            );


        $orientacao =
            $exif['Orientation']
            ?? null;


        if ($orientacao === 3) {

            $imagemOriginal =
                imagerotate(
                    $imagemOriginal,
                    180,
                    0
                );

        } elseif ($orientacao === 6) {

            $imagemOriginal =
                imagerotate(
                    $imagemOriginal,
                    -90,
                    0
                );

            $larguraOriginal =
                imagesx(
                    $imagemOriginal
                );

            $alturaOriginal =
                imagesy(
                    $imagemOriginal
                );

        } elseif ($orientacao === 8) {

            $imagemOriginal =
                imagerotate(
                    $imagemOriginal,
                    90,
                    0
                );

            $larguraOriginal =
                imagesx(
                    $imagemOriginal
                );

            $alturaOriginal =
                imagesy(
                    $imagemOriginal
                );
        }
    }


    /* ========================================
       CALCULA NOVO TAMANHO
    ======================================== */

    $proporcao =
        min(
            $larguraMaxima
                / $larguraOriginal,

            $alturaMaxima
                / $alturaOriginal,

            1
        );


    $novaLargura =
        (int) round(
            $larguraOriginal
            * $proporcao
        );


    $novaAltura =
        (int) round(
            $alturaOriginal
            * $proporcao
        );


    /* ========================================
       NOVA IMAGEM
    ======================================== */

    $novaImagem =
        imagecreatetruecolor(
            $novaLargura,
            $novaAltura
        );


    imagecopyresampled(
        $novaImagem,
        $imagemOriginal,

        0,
        0,
        0,
        0,

        $novaLargura,
        $novaAltura,

        $larguraOriginal,
        $alturaOriginal
    );


    /* ========================================
       SALVA OTIMIZADA
    ======================================== */

    $resultado =
        imagejpeg(
            $novaImagem,
            $caminho,
            $qualidadeJpeg
        );


    imagedestroy(
        $imagemOriginal
    );

    imagedestroy(
        $novaImagem
    );


    if (!$resultado) {

        echo
            "[ERRO] Não foi possível salvar: "
            . $caminho
            . PHP_EOL;

        $erros++;

        continue;
    }


    clearstatcache(
        true,
        $caminho
    );


    $tamanhoFinal =
        filesize($caminho);


    $totalArquivos++;

    $totalOriginal +=
        $tamanhoOriginal;

    $totalFinal +=
        $tamanhoFinal;


    /* ========================================
       RESULTADO
    ======================================== */

    echo PHP_EOL;

    echo
        "[OK] "
        . $caminho
        . PHP_EOL;


    echo
        "     "
        . $larguraOriginal
        . "x"
        . $alturaOriginal
        . " -> "
        . $novaLargura
        . "x"
        . $novaAltura
        . PHP_EOL;


    echo
        "     "
        . formatarMB(
            $tamanhoOriginal
        )
        . " -> "
        . formatarMB(
            $tamanhoFinal
        )
        . PHP_EOL;
}


/* ========================================
   RESUMO
======================================== */

echo PHP_EOL;
echo "========================================" . PHP_EOL;
echo "          OTIMIZAÇÃO FINALIZADA" . PHP_EOL;
echo "========================================" . PHP_EOL;

echo
    "Imagens processadas: "
    . $totalArquivos
    . PHP_EOL;


echo
    "Tamanho original: "
    . formatarMB(
        $totalOriginal
    )
    . PHP_EOL;


echo
    "Tamanho final:    "
    . formatarMB(
        $totalFinal
    )
    . PHP_EOL;


if ($totalOriginal > 0) {

    $reducao =
        (
            1
            -
            (
                $totalFinal
                / $totalOriginal
            )
        )
        * 100;


    echo
        "Redução:          "
        . number_format(
            $reducao,
            1,
            ',',
            '.'
        )
        . "%"
        . PHP_EOL;
}


echo
    "Erros:            "
    . $erros
    . PHP_EOL;

echo "========================================" . PHP_EOL;