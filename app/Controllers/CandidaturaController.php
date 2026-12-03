<?php

require_once __DIR__ . '/../Core/AppUrl.php';
require_once __DIR__ . '/../Core/Database.php';
require_once __DIR__ . '/../Core/Curriculo.php';


class CandidaturaController
{
    /* ========================================
       PÁGINA
    ======================================== */

    public function index(): void
    {
        $vagaId =
            trim(
                $_GET['id']
                ?? ''
            );


        $vaga =
            $this->buscarVaga(
                $vagaId
            );


        if (!$vaga) {

            http_response_code(404);

            echo 'Vaga não encontrada.';

            return;
        }


        if (
            empty(
                $_SESSION['candidatura_csrf_token']
            )
        ) {

            $_SESSION['candidatura_csrf_token'] =
                bin2hex(
                    random_bytes(32)
                );
        }


        require __DIR__
            . '/../Views/carreiras/candidatura.php';
    }


    /* ========================================
       SALVA
    ======================================== */

    public function store(): void
    {
        if (
            $_SERVER['REQUEST_METHOD']
            !== 'POST'
        ) {

            http_response_code(405);

            echo 'Método não permitido.';

            return;
        }


        Curriculo::rejeitarRequisicaoGrande();


        /* ========================================
           VAGA
        ======================================== */

        $vagaId =
            trim(
                $_POST['vaga_id']
                ?? ''
            );


        $vaga =
            $this->buscarVaga(
                $vagaId
            );


        if (!$vaga) {

            $this->redirectError(
                'A vaga selecionada não foi encontrada.',
                ''
            );
        }


        /* ========================================
           CSRF
        ======================================== */

        $tokenSessao =
            $_SESSION['candidatura_csrf_token']
            ?? '';

        $tokenFormulario =
            $_POST['candidatura_csrf_token']
            ?? '';


        if (
            $tokenSessao === ''
            || $tokenFormulario === ''
            || !hash_equals(
                $tokenSessao,
                $tokenFormulario
            )
        ) {

            $this->redirectError(
                'Não foi possível validar o formulário. Atualize a página e tente novamente.',
                $vagaId
            );
        }


        /* ========================================
           DADOS
        ======================================== */

        $nome =
            trim(
                $_POST['nome']
                ?? ''
            );

        $email =
            trim(
                $_POST['email']
                ?? ''
            );

        $telefone =
            trim(
                $_POST['telefone']
                ?? ''
            );

        $cidade =
            trim(
                $_POST['cidade']
                ?? ''
            );

        $mensagem =
            trim(
                $_POST['mensagem']
                ?? ''
            );


        $privacidade =
            isset(
                $_POST['privacidade']
            )
            && $_POST['privacidade'] === '1';


        /* ========================================
           OBRIGATÓRIOS
        ======================================== */

        if (
            $nome === ''
            || $email === ''
            || $telefone === ''
            || $cidade === ''
        ) {

            $this->redirectError(
                'Preencha todos os campos obrigatórios.',
                $vagaId
            );
        }


        if (
            !filter_var(
                $email,
                FILTER_VALIDATE_EMAIL
            )
        ) {

            $this->redirectError(
                'Informe um endereço de e-mail válido.',
                $vagaId
            );
        }


        if (!$privacidade) {

            $this->redirectError(
                'É necessário confirmar a leitura do Aviso de Privacidade.',
                $vagaId
            );
        }


        /* ========================================
           CURRÍCULO
        ======================================== */
        try {
            $curriculo = Curriculo::salvar($_FILES['curriculo'] ?? null, true);
        } catch (DomainException $e) {
            $this->redirectError($e->getMessage(), $vagaId);
        } catch (Throwable $e) {
            error_log('Candidatura AVIGRO: falha ao processar currículo.');
            $this->redirectError('Não foi possível processar o currículo. Tente novamente.', $vagaId);
        }


        /* ========================================
           BANCO
        ======================================== */

        try {

            $pdo =
                Database::connect();


            $sql = "
                INSERT INTO candidaturas
                (
                    vaga_id,
                    vaga_titulo,
                    vaga_setor,
                    nome,
                    email,
                    telefone,
                    cidade,
                    mensagem,
                    curriculo_nome_original,
                    curriculo_arquivo,
                    consentimento_lgpd,
                    consentimento_em,
                    status
                )
                VALUES
                (
                    :vaga_id,
                    :vaga_titulo,
                    :vaga_setor,
                    :nome,
                    :email,
                    :telefone,
                    :cidade,
                    :mensagem,
                    :curriculo_nome_original,
                    :curriculo_arquivo,
                    1,
                    NOW(),
                    'novo'
                )
            ";


            $stmt =
                $pdo->prepare(
                    $sql
                );


            $stmt->execute([

                ':vaga_id' =>
                    $vaga['id'],

                ':vaga_titulo' =>
                    $vaga['titulo'],

                ':vaga_setor' =>
                    $vaga['setor']
                    ?? null,

                ':nome' =>
                    $nome,

                ':email' =>
                    $email,

                ':telefone' =>
                    $telefone,

                ':cidade' =>
                    $cidade,

                ':mensagem' =>
                    $mensagem !== ''
                        ? $mensagem
                        : null,

                ':curriculo_nome_original' =>
                    $curriculo['original'],

                ':curriculo_arquivo' =>
                    $curriculo['arquivo'],
            ]);


        } catch (Throwable $e) {

            Curriculo::remover($curriculo['caminho']);
            error_log('Candidatura AVIGRO: falha ao salvar candidatura.');


            $this->redirectError(
                'Não foi possível concluir sua candidatura. Tente novamente.',
                $vagaId
            );
        }


        /* ========================================
           SUCESSO
        ======================================== */

        $_SESSION['candidatura_success'] =
            'Candidatura enviada com sucesso!';


        $_SESSION['candidatura_csrf_token'] =
            bin2hex(
                random_bytes(32)
            );


        header(
            'Location: ' . AppUrl::path('/index.php?route=candidatar&id=')
            . urlencode(
                $vagaId
            )
        );

        exit;
    }


    /* ========================================
       BUSCA VAGA
    ======================================== */

    private function buscarVaga(
        string $id
    ): ?array {

        if ($id === '') {

            return null;
        }


        try {

            $pdo =
                Database::connect();


            $stmt =
                $pdo->prepare(
                    '
                    SELECT
                        slug AS id,
                        titulo,
                        setor,
                        localizacao AS local
                    FROM vagas
                    WHERE slug = :slug
                      AND status = :status
                    LIMIT 1
                    '
                );


            $stmt->execute([
                ':slug' => $id,
                ':status' => 'publicada'
            ]);


            $vaga =
                $stmt->fetch();


            if (!$vaga) {

                return null;
            }


            return $vaga;


        } catch (DatabaseUnavailableException $e) {
            throw $e;
        } catch (Throwable $e) {

            error_log('Candidatura AVIGRO: falha ao consultar vaga.');


            return null;
        }
    }


    /* ========================================
       ERRO
    ======================================== */

    private function redirectError(
        string $mensagem,
        string $vagaId
    ): void {

        $_SESSION['candidatura_error'] =
            $mensagem;


        if ($vagaId !== '') {

            header(
                'Location: ' . AppUrl::path('/index.php?route=candidatar&id=')
                . urlencode(
                    $vagaId
                )
            );

        } else {

            header(
                'Location: ' . AppUrl::path('/index.php?route=trabalhe-conosco')
            );
        }


        exit;
    }
}
