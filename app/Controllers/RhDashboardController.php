<?php

require_once __DIR__ . '/../Core/Database.php';
require_once __DIR__ . '/../Middleware/RhAuth.php';


class RhDashboardController
{
    public function index(): void
    {
        /* ========================================
           PROTEGE O PAINEL
        ======================================== */

        RhAuth::requireLogin();


        /* ========================================
           USUÁRIO LOGADO
        ======================================== */

        $usuarioRh = [

            'id' =>
                RhAuth::userId(),

            'nome' =>
                RhAuth::userName(),

            'perfil' =>
                RhAuth::userProfile(),
        ];


        /* ========================================
           VALORES PADRÃO
        ======================================== */

        $dashboard = [

            'novos_candidatos' => 0,

            'banco_talentos' => 0,

            'vagas_abertas' => 0,

            'candidaturas_hoje' => 0,
        ];


        /* ========================================
           BANCO DE DADOS
        ======================================== */

        try {

            $pdo =
                Database::connect();


            /* ========================================
               NOVOS - CANDIDATURAS
            ======================================== */

            $stmt =
                $pdo->query(
                    "
                    SELECT COUNT(*)
                    FROM candidaturas
                    WHERE status = 'novo'
                    "
                );


            $novasCandidaturas =
                (int) $stmt->fetchColumn();


            /* ========================================
               NOVOS - BANCO DE TALENTOS
            ======================================== */

            $stmt =
                $pdo->query(
                    "
                    SELECT COUNT(*)
                    FROM banco_talentos
                    WHERE status = 'novo'
                    "
                );


            $novosTalentos =
                (int) $stmt->fetchColumn();


            /* ========================================
               TOTAL NOVOS CANDIDATOS
            ======================================== */

            $dashboard['novos_candidatos'] =
                $novasCandidaturas
                +
                $novosTalentos;


            /* ========================================
               TOTAL BANCO DE TALENTOS
            ======================================== */

            $stmt =
                $pdo->query(
                    "
                    SELECT COUNT(*)
                    FROM banco_talentos
                    "
                );


            $dashboard['banco_talentos'] =
                (int) $stmt->fetchColumn();


            /* ========================================
               VAGAS ABERTAS
            ======================================== */

            $stmt =
                $pdo->query(
                    "
                    SELECT COUNT(*)
                    FROM vagas
                    WHERE status = 'publicada'
                    "
                );


            $dashboard['vagas_abertas'] =
                (int) $stmt->fetchColumn();


            /* ========================================
               CANDIDATURAS DE HOJE
            ======================================== */

            $stmt =
                $pdo->query(
                    "
                    SELECT COUNT(*)
                    FROM candidaturas
                    WHERE DATE(criado_em) = CURDATE()
                    "
                );


            $dashboard['candidaturas_hoje'] =
                (int) $stmt->fetchColumn();


        } catch (Throwable $e) {

            error_log(
                'Erro dashboard RH AVIGRO: '
                . $e->getMessage()
            );
        }


        /* ========================================
           VIEW
        ======================================== */

        require __DIR__
            . '/../Views/rh/dashboard.php';
    }
}