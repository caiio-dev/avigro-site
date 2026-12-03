<?php

final class Curriculo
{
    private const LIMITE_BYTES = 5 * 1024 * 1024;
    private const MIME = [
        'pdf' => 'application/pdf',
        'doc' => 'application/msword',
        'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
    ];

    public static function rejeitarRequisicaoGrande(): void
    {
        $limitePost = ini_parse_quantity((string) ini_get('post_max_size'));
        if ($limitePost > 0 && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > $limitePost) {
            http_response_code(413);
            header('Content-Type: text/plain; charset=UTF-8');
            exit('O envio excedeu o limite permitido. O currículo deve ter no máximo 5 MiB.');
        }
    }

    /** @return array{caminho:string, arquivo:string, original:string} */
    public static function salvar(?array $upload, bool $candidatura): array
    {
        $erro = $upload['error'] ?? UPLOAD_ERR_NO_FILE;
        if ($erro !== UPLOAD_ERR_OK) {
            if (in_array($erro, [UPLOAD_ERR_NO_TMP_DIR, UPLOAD_ERR_CANT_WRITE, UPLOAD_ERR_EXTENSION], true)) {
                error_log('Currículo: falha do PHP no upload. Código: ' . $erro);
            }
            throw new DomainException(match ($erro) {
                UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'O currículo deve ter no máximo 5 MiB.',
                UPLOAD_ERR_NO_FILE => 'Selecione um currículo.',
                UPLOAD_ERR_PARTIAL => 'O envio do currículo ficou incompleto. Envie o arquivo novamente.',
                default => 'Não foi possível receber o currículo. Tente novamente.',
            });
        }

        $nome = $upload['name'] ?? '';
        $tmp = $upload['tmp_name'] ?? '';
        if (!is_string($nome) || strlen($nome) > 200
            || ($upload['full_path'] ?? $nome) !== $nome
            || !preg_match('/\A[\p{L}\p{N}][\p{L}\p{M}\p{N} _()-]*\.(pdf|docx?)\z/iu', $nome, $partes)
        ) {
            throw new DomainException('Use um nome simples com uma única extensão: PDF, DOC ou DOCX.');
        }
        if (!is_string($tmp) || $tmp === '' || !is_uploaded_file($tmp)) {
            throw new DomainException('O arquivo enviado não é válido.');
        }

        $tamanho = @filesize($tmp);
        if ($tamanho !== false && $tamanho > self::LIMITE_BYTES) {
            throw new DomainException('O currículo deve ter no máximo 5 MiB.');
        }
        $extensao = strtolower($partes[1]);
        if ($tamanho === false || $tamanho === 0 || self::mimeValidado($tmp, $extensao) === null) {
            throw new DomainException('O arquivo enviado não corresponde a um currículo válido em PDF, DOC ou DOCX.');
        }

        $diretorio = self::diretorio($candidatura, true);
        if ($diretorio === null) {
            throw new RuntimeException('Armazenamento indisponível.');
        }

        $arquivo = bin2hex(random_bytes(20)) . '.' . $extensao;
        $caminho = $diretorio . DIRECTORY_SEPARATOR . $arquivo;
        $reserva = @fopen($caminho, 'xb');
        if ($reserva === false) {
            throw new RuntimeException('Não foi possível reservar o arquivo.');
        }
        fclose($reserva);

        if (!@move_uploaded_file($tmp, $caminho)
            || (PHP_OS_FAMILY !== 'Windows' && !@chmod($caminho, 0600))
        ) {
            self::remover($caminho);
            throw new RuntimeException('Não foi possível armazenar o arquivo.');
        }

        return ['caminho' => $caminho, 'arquivo' => $arquivo, 'original' => $nome];
    }

    public static function remover(string $caminho): void
    {
        if (!@unlink($caminho) && is_file($caminho)) {
            error_log('Currículo: falha ao limpar arquivo após erro.');
        }
    }

    public static function localizar(string $arquivo, bool $candidatura): ?string
    {
        if (!preg_match('/\A[A-Za-z0-9_-]+\.(pdf|docx?)\z/i', $arquivo)) {
            return null;
        }
        $diretorio = self::diretorio($candidatura);
        if ($diretorio === null) {
            return null;
        }

        $caminho = $diretorio . DIRECTORY_SEPARATOR . $arquivo;
        $real = realpath($caminho);
        if ($real === false || is_link($caminho) || !self::mesmoCaminho(dirname($real), $diretorio)
            || !is_file($real) || !is_readable($real)
        ) {
            return null;
        }

        return $real;
    }

    public static function mimeValidado(string $caminho, string $extensao): ?string
    {
        if (!isset(self::MIME[$extensao])) {
            return null;
        }
        if (!class_exists(finfo::class)
            || ($extensao === 'docx' && (!class_exists(ZipArchive::class) || !class_exists(DOMDocument::class)))
        ) {
            throw new RuntimeException('Extensão PHP de validação indisponível.');
        }

        $mime = @(new finfo(FILEINFO_MIME_TYPE))->file($caminho);
        $inicio = @file_get_contents($caminho, false, null, 0, 12);
        if ($inicio === false) {
            return null;
        }

        $valido = match ($extensao) {
            'pdf' => $mime === self::MIME['pdf']
                && preg_match('/\A%PDF-(?:1\.[0-7]|2\.0)(?:\r|\n)/', $inicio) === 1
                && self::fimPdfValido($caminho),
            'doc' => $mime === self::MIME['doc']
                && str_starts_with($inicio, "\xD0\xCF\x11\xE0\xA1\xB1\x1A\xE1"),
            'docx' => in_array($mime, [self::MIME['docx'], 'application/zip', 'application/x-zip-compressed'], true)
                && str_starts_with($inicio, "PK\x03\x04")
                && self::docxValido($caminho),
        };

        return $valido ? self::MIME[$extensao] : null;
    }

    private static function diretorio(bool $candidatura, bool $criar = false): ?string
    {
        $config = getenv('CURRICULOS_STORAGE_DIR');
        $personalizado = $config !== false && $config !== '';
        if ($personalizado && !(PHP_OS_FAMILY === 'Windows'
            ? preg_match('~\A[A-Za-z]:[\\\\/]~', $config)
            : str_starts_with($config, '/'))
        ) {
            return null;
        }

        $base = $personalizado ? rtrim($config, '/\\') : dirname(__DIR__, 2) . '/storage/curriculos';
        if ($base === '' || preg_match('/\A[A-Za-z]:\z/', $base)) {
            return null;
        }
        if (!$personalizado && $criar && !is_dir($base)) {
            @mkdir($base, 0700, true);
        }
        $baseReal = realpath($base);
        if ($baseReal === false || !is_dir($baseReal) || is_link($base)) {
            return null;
        }

        $publico = $_SERVER['DOCUMENT_ROOT'] ?? '';
        $publicoReal = $publico !== '' ? realpath($publico) : false;
        if ($publicoReal !== false) {
            $prefixo = rtrim($publicoReal, '/\\') . DIRECTORY_SEPARATOR;
            $dentroDaAreaPublica = self::mesmoCaminho($baseReal, $publicoReal)
                || self::mesmoCaminho(substr($baseReal, 0, strlen($prefixo)), $prefixo);
            // O XAMPP mapeia htdocs inteiro. O .htaccess bloqueia o storage nesse ambiente.
            if ($dentroDaAreaPublica && ($personalizado
                || !str_starts_with($_SERVER['SERVER_SOFTWARE'] ?? '', 'Apache/')
                || !is_file($baseReal . DIRECTORY_SEPARATOR . '.htaccess'))
            ) {
                return null;
            }
        }

        if (!$candidatura) {
            return $baseReal;
        }
        $pasta = $baseReal . DIRECTORY_SEPARATOR . 'candidaturas';
        if ($criar && !is_dir($pasta)) {
            @mkdir($pasta, 0700);
        }
        $real = realpath($pasta);

        return $real !== false && is_dir($real) && !is_link($pasta) && self::mesmoCaminho($real, $pasta)
            ? $real
            : null;
    }

    private static function mesmoCaminho(string $primeiro, string $segundo): bool
    {
        return PHP_OS_FAMILY === 'Windows' ? strcasecmp($primeiro, $segundo) === 0 : $primeiro === $segundo;
    }

    private static function fimPdfValido(string $caminho): bool
    {
        $tamanho = @filesize($caminho);
        if ($tamanho === false) {
            return false;
        }
        $fim = @file_get_contents($caminho, false, null, max(0, $tamanho - 1024));
        if ($fim === false || preg_match('/startxref\s+(\d+)\s+%%EOF[ \t\r\n\f]*\z/', $fim, $partes) !== 1) {
            return false;
        }

        $offset = (int) $partes[1];
        if ($offset < 9 || $offset >= $tamanho) {
            return false;
        }
        $xref = @file_get_contents($caminho, false, null, $offset, 4096);
        if ($xref === false) {
            return false;
        }

        // O PDF pode usar uma tabela xref ou um objeto com um fluxo XRef.
        return preg_match('/\Axref\s+\d+\s+\d+\s/', $xref) === 1
            || preg_match('~\A\d+\s+\d+\s+obj\s*<<(?:(?!\bstream\b).)*?/Type\s*/XRef\b~s', $xref) === 1;
    }

    private static function docxValido(string $caminho): bool
    {
        $zip = new ZipArchive();
        if (@$zip->open($caminho, ZipArchive::RDONLY | ZipArchive::CHECKCONS) !== true) {
            return false;
        }

        try {
            if ($zip->numFiles > 2048) {
                return false;
            }
            $total = 0;
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $entrada = $zip->statIndex($i);
                if ($entrada === false || $entrada['size'] < 0
                    || preg_match('~(?:^|/)(?:vbaproject\.bin|vbadata\.xml)\z~i', $entrada['name'])
                ) {
                    return false;
                }
                $total += $entrada['size'];
                if ($total > 64 * 1024 * 1024) {
                    return false;
                }
            }

            $tipos = self::xmlDocx($zip, '[Content_Types].xml', 256 * 1024);
            $rels = self::xmlDocx($zip, '_rels/.rels', 128 * 1024);
            $documento = self::xmlDocx($zip, 'word/document.xml', 8 * 1024 * 1024);
            if ($tipos === null || $rels === null || $documento === null
                || $tipos->localName !== 'Types'
                || $tipos->namespaceURI !== 'http://schemas.openxmlformats.org/package/2006/content-types'
                || $rels->localName !== 'Relationships'
                || $rels->namespaceURI !== 'http://schemas.openxmlformats.org/package/2006/relationships'
                || $documento->localName !== 'document'
                || !in_array($documento->namespaceURI, [
                    'http://schemas.openxmlformats.org/wordprocessingml/2006/main',
                    'http://purl.oclc.org/ooxml/wordprocessingml/main',
                ], true)
                || $documento->getElementsByTagNameNS($documento->namespaceURI, 'body')->length !== 1
            ) {
                return false;
            }

            $tipoDocumento = false;
            foreach ($tipos->getElementsByTagNameNS($tipos->namespaceURI, 'Override') as $tipo) {
                if ($tipo->getAttribute('PartName') === '/word/document.xml') {
                    $tipoDocumento = $tipo->getAttribute('ContentType')
                        === 'application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml';
                    break;
                }
            }
            if (!$tipoDocumento) {
                return false;
            }

            foreach ($rels->getElementsByTagNameNS($rels->namespaceURI, 'Relationship') as $rel) {
                if (in_array($rel->getAttribute('Type'), [
                    'http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument',
                    'http://purl.oclc.org/ooxml/officeDocument/relationships/officeDocument',
                ], true) && in_array($rel->getAttribute('TargetMode'), ['', 'Internal'], true)
                    && in_array($rel->getAttribute('Target'), ['word/document.xml', '/word/document.xml'], true)
                ) {
                    return true;
                }
            }

            return false;
        } finally {
            $zip->close();
        }
    }

    private static function xmlDocx(ZipArchive $zip, string $nome, int $limite): ?DOMElement
    {
        $entrada = $zip->statName($nome);
        if ($entrada === false || $entrada['size'] < 1 || $entrada['size'] > $limite) {
            return null;
        }
        $xml = @$zip->getFromName($nome, $limite + 1);
        if ($xml === false || strlen($xml) !== $entrada['size']) {
            return null;
        }

        $dom = new DOMDocument();
        if (!$dom->loadXML($xml, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING) || $dom->doctype !== null) {
            return null;
        }

        return $dom->documentElement;
    }
}
