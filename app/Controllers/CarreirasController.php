<?php

require_once __DIR__
    . '/../Core/Database.php';


class CarreirasController
{
    /* ========================================
       LISTA DE VAGAS
    ======================================== */

    public function index(): void
    {
        $vagas = [];


        try {

            $pdo =
                Database::connect();


            $sql = "
                SELECT
                    id,
                    slug,
                    titulo,
                    setor,
                    tipo,
                    contrato,
                    localizacao,
                    resumo,
                    descricao,
                    responsabilidades,
                    requisitos,
                    diferenciais,
                    status,
                    publicada_em,
                    criado_em

                FROM vagas

                WHERE status = 'publicada'

                ORDER BY
                    publicada_em DESC,
                    criado_em DESC
            ";


            $stmt =
                $pdo->prepare(
                    $sql
                );


            $stmt->execute();


            $resultados =
                $stmt->fetchAll();


            foreach (
                $resultados
                as $item
            ) {

                $vagas[] =
                    $this->normalizarVaga(
                        $item
                    );
            }


        } catch (DatabaseUnavailableException $e) {
            throw $e;
        } catch (Throwable $e) {

            error_log('Erro ao carregar vagas.');


            $vagas = [];
        }


        require __DIR__
            . '/../Views/carreiras/index.php';
    }


    /* ========================================
       DETALHE DA VAGA
    ======================================== */

    public function vaga(): void
    {
        $slug =
            trim(
                $_GET['id']
                ?? ''
            );


        $vaga = null;


        if ($slug === '') {

            http_response_code(404);


            require __DIR__
                . '/../Views/carreiras/vaga.php';


            return;
        }


        try {

            $pdo =
                Database::connect();


            $sql = "
                SELECT
                    id,
                    slug,
                    titulo,
                    setor,
                    tipo,
                    contrato,
                    localizacao,
                    resumo,
                    descricao,
                    responsabilidades,
                    requisitos,
                    diferenciais,
                    status,
                    publicada_em,
                    criado_em

                FROM vagas

                WHERE slug = :slug
                AND status = 'publicada'

                LIMIT 1
            ";


            $stmt =
                $pdo->prepare(
                    $sql
                );


            $stmt->execute([

                ':slug' =>
                    $slug,

            ]);


            $resultado =
                $stmt->fetch();


            if ($resultado) {

                $vaga =
                    $this->normalizarVaga(
                        $resultado
                    );

            } else {

                http_response_code(404);
            }


        } catch (DatabaseUnavailableException $e) {
            throw $e;
        } catch (Throwable $e) {

            error_log('Erro ao carregar vaga.');


            http_response_code(500);
        }


        require __DIR__
            . '/../Views/carreiras/vaga.php';
    }


    /* ========================================
       NORMALIZA DADOS PARA AS VIEWS
    ======================================== */

    private function normalizarVaga(
        array $vaga
    ): array {

        return [

            /*
             * Mantemos "id" contendo o slug
             * para não precisar alterar
             * as views atuais.
             */

            'id' =>
                (string) (
                    $vaga['slug']
                    ?? ''
                ),


            'database_id' =>
                (int) (
                    $vaga['id']
                    ?? 0
                ),


            'titulo' =>
                (string) (
                    $vaga['titulo']
                    ?? ''
                ),


            'setor' =>
                (string) (
                    $vaga['setor']
                    ?? ''
                ),


            'tipo' =>
                (string) (
                    $vaga['tipo']
                    ?? ''
                ),


            'contrato' =>
                (string) (
                    $vaga['contrato']
                    ?? ''
                ),


            /*
             * A view antiga utiliza "local".
             */

            'local' =>
                (string) (
                    $vaga['localizacao']
                    ?? ''
                ),


            'resumo' =>
                (string) (
                    $vaga['resumo']
                    ?? ''
                ),


            'descricao' =>
                (string) (
                    $vaga['descricao']
                    ?? ''
                ),


            'responsabilidades' =>
                $this->normalizarLista(
                    $vaga['responsabilidades']
                    ?? ''
                ),


            'requisitos' =>
                $this->normalizarLista(
                    $vaga['requisitos']
                    ?? ''
                ),


            'diferenciais' =>
                $this->normalizarLista(
                    $vaga['diferenciais']
                    ?? ''
                ),


            'status' =>
                (string) (
                    $vaga['status']
                    ?? ''
                ),


            'publicada_em' =>
                $vaga['publicada_em']
                ?? null,
        ];
    }


    /* ========================================
       CONVERTE LISTAS
    ======================================== */

    private function normalizarLista(
        ?string $conteudo
    ): array {

        $conteudo =
            trim(
                (string) $conteudo
            );


        if ($conteudo === '') {

            return [];
        }


        /*
         * Primeiro tenta ler como JSON.
         */

        $json =
            json_decode(
                $conteudo,
                true
            );


        if (
            json_last_error()
                === JSON_ERROR_NONE
            &&
            is_array(
                $json
            )
        ) {

            $resultado = [];


            foreach (
                $json
                as $item
            ) {

                $item =
                    trim(
                        (string) $item
                    );


                if ($item !== '') {

                    $resultado[] =
                        $item;
                }
            }


            return $resultado;
        }


        /*
         * Também aceita conteúdo separado
         * por linhas.
         *
         * Isso será útil quando o RH
         * cadastrar uma vaga pelo painel.
         */

        $linhas =
            preg_split(
                '/\R+/u',
                $conteudo
            );


        $resultado = [];


        foreach (
            $linhas
            as $linha
        ) {

            $linha =
                trim(
                    (string) $linha
                );


            /*
             * Remove marcadores simples.
             */

            $linha =
                preg_replace(
                    '/^[\-\*\•]\s*/u',
                    '',
                    $linha
                );


            if ($linha !== '') {

                $resultado[] =
                    $linha;
            }
        }


        return $resultado;
    }
}
