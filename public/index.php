<?php

error_reporting(E_ALL);
ini_set('display_errors', getenv('APP_ENV') === 'local' ? '1' : '0');
ini_set('log_errors', '1');
ini_set('zend.exception_ignore_args', '1');

require_once __DIR__ . '/../app/Core/AppUrl.php';

try {
    AppUrl::basePath();
} catch (InvalidArgumentException $e) {
    error_log('Aplicação: APP_BASE_PATH inválido.');
    http_response_code(500);
    exit(getenv('APP_ENV') === 'local' ? $e->getMessage() : 'Não foi possível carregar o site.');
}


/* ========================================
   SESSÃO
======================================== */

if (
    session_status()
    !== PHP_SESSION_ACTIVE
) {

    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.gc_maxlifetime', (string) max(1800, (int) ini_get('session.gc_maxlifetime')));

    // Usa o estado TLS informado pelo servidor, sem confiar em cabeçalhos do cliente.
    $httpsAtivo = in_array(strtolower($_SERVER['HTTPS'] ?? ''), ['on', '1'], true);
    session_set_cookie_params(array_replace(session_get_cookie_params(), [
        'httponly' => true,
        'secure' => $httpsAtivo,
        'samesite' => 'Lax',
    ]));

    session_start();
}


/* ========================================
   CORE
======================================== */

require_once __DIR__
    . '/../app/Core/Router.php';


/* ========================================
   CONTROLLERS PÚBLICOS
======================================== */

require_once __DIR__
    . '/../app/Controllers/HomeController.php';

require_once __DIR__
    . '/../app/Controllers/EmpresaController.php';

require_once __DIR__
    . '/../app/Controllers/CarreirasController.php';

require_once __DIR__
    . '/../app/Controllers/ProdutosController.php';

require_once __DIR__
    . '/../app/Controllers/ReceitasController.php';

require_once __DIR__
    . '/../app/Controllers/SocialController.php';

require_once __DIR__
    . '/../app/Controllers/PrivacidadeController.php';

require_once __DIR__
    . '/../app/Controllers/BancoTalentosController.php';

require_once __DIR__
    . '/../app/Controllers/CandidaturaController.php';


/* ========================================
   CONTROLLERS RH
======================================== */

require_once __DIR__
    . '/../app/Controllers/RhAuthController.php';

require_once __DIR__
    . '/../app/Controllers/RhDashboardController.php';

require_once __DIR__
    . '/../app/Controllers/RhCandidatosController.php';

require_once __DIR__
    . '/../app/Controllers/RhVagasController.php';

require_once __DIR__
    . '/../app/Controllers/RhConfiguracoesController.php';

require_once __DIR__
    . '/../app/Controllers/RhRelatoriosController.php';


/* ========================================
   ROUTER
======================================== */

$router =
    new Router();


/* ========================================
   INSTÂNCIAS
======================================== */

$homeController =
    new HomeController();

$empresaController =
    new EmpresaController();

$carreirasController =
    new CarreirasController();

$produtosController =
    new ProdutosController();

$receitasController =
    new ReceitasController();

$socialController =
    new SocialController();

$privacidadeController =
    new PrivacidadeController();

$bancoTalentosController =
    new BancoTalentosController();

$candidaturaController =
    new CandidaturaController();

$rhAuthController =
    new RhAuthController();

$rhDashboardController =
    new RhDashboardController();

$rhCandidatosController =
    new RhCandidatosController();

$rhVagasController =
    new RhVagasController();

$rhConfiguracoesController =
    new RhConfiguracoesController();

$rhRelatoriosController =
    new RhRelatoriosController();


/* ========================================
   HOME
======================================== */

$router->get(
    '/',
    function () use (
        $homeController
    ) {

        $homeController->index();
    }
);


/* ========================================
   EMPRESA
======================================== */

$router->get(
    '/empresa',
    function () use (
        $empresaController
    ) {

        $empresaController->index();
    }
);


/* ========================================
   CARREIRAS
======================================== */

$router->get(
    '/trabalhe-conosco',
    function () use (
        $carreirasController
    ) {

        $carreirasController->index();
    }
);


$router->get(
    '/vaga',
    function () use (
        $carreirasController
    ) {

        $carreirasController->vaga();
    }
);


/* ========================================
   BANCO DE TALENTOS - PÚBLICO
======================================== */

$router->post(
    '/banco-talentos',
    function () use (
        $bancoTalentosController
    ) {

        $bancoTalentosController->store();
    }
);


/* ========================================
   CANDIDATURAS
======================================== */

$router->get(
    '/candidatar',
    function () use (
        $candidaturaController
    ) {

        $candidaturaController->index();
    }
);


$router->post(
    '/candidatar',
    function () use (
        $candidaturaController
    ) {

        $candidaturaController->store();
    }
);


/* ========================================
   PRODUTOS
======================================== */

$router->get(
    '/produtos',
    function () use (
        $produtosController
    ) {

        $produtosController->index();
    }
);


$router->get(
    '/produto',
    function () use (
        $produtosController
    ) {

        $produtosController->produto();
    }
);


/* ========================================
   RECEITAS
======================================== */

$router->get(
    '/receitas',
    function () use (
        $receitasController
    ) {

        $receitasController->index();
    }
);


$router->get(
    '/receita',
    function () use (
        $receitasController
    ) {

        $receitasController->receita();
    }
);


/* ========================================
   SOCIAL
======================================== */

$router->get(
    '/social',
    function () use (
        $socialController
    ) {

        $socialController->index();
    }
);


$router->get(
    '/acao-social',
    function () use (
        $socialController
    ) {

        $socialController->acao();
    }
);


/* ========================================
   PRIVACIDADE
======================================== */

$router->get(
    '/privacidade',
    function () use (
        $privacidadeController
    ) {

        $privacidadeController->index();
    }
);


/* ========================================
   RH LOGIN
======================================== */

$router->get(
    '/rh/login',
    function () use (
        $rhAuthController
    ) {

        $rhAuthController->login();
    }
);


$router->post(
    '/rh/login',
    function () use (
        $rhAuthController
    ) {

        $rhAuthController->authenticate();
    }
);


/* ========================================
   RH LOGOUT
======================================== */

$router->post(
    '/rh/logout',
    function () use (
        $rhAuthController
    ) {

        $rhAuthController->logout();
    }
);


/* ========================================
   RH DASHBOARD
======================================== */

$router->get(
    '/rh',
    function () use (
        $rhDashboardController
    ) {

        $rhDashboardController->index();
    }
);


/* ========================================
   RH CANDIDATOS
======================================== */

$router->get(
    '/rh/candidatos',
    function () use (
        $rhCandidatosController
    ) {

        $rhCandidatosController->index();
    }
);


/* ========================================
   RH BANCO DE TALENTOS
======================================== */

$router->get(
    '/rh/banco-talentos',
    function () use (
        $rhCandidatosController
    ) {

        $rhCandidatosController
            ->bancoTalentos();
    }
);


/* ========================================
   RH DETALHE DO CANDIDATO
======================================== */

$router->get(
    '/rh/candidato',
    function () use (
        $rhCandidatosController
    ) {

        $rhCandidatosController->show();
    }
);


$router->post('/rh/candidato/status', [$rhCandidatosController, 'status']);


/* ========================================
   RH DOWNLOAD PROTEGIDO
======================================== */

$router->get(
    '/rh/candidato/download',
    function () use (
        $rhCandidatosController
    ) {

        $rhCandidatosController->download();
    }
);


/* ========================================
   RH VAGAS
======================================== */

$router->get(
    '/rh/vagas',
    function () use (
        $rhVagasController
    ) {

        $rhVagasController->index();
    }
);


/* ========================================
   RH NOVA VAGA
======================================== */

$router->get(
    '/rh/vaga/nova',
    function () use (
        $rhVagasController
    ) {

        $rhVagasController->create();
    }
);


/* ========================================
   RH SALVAR NOVA VAGA
======================================== */

$router->post(
    '/rh/vaga/salvar',
    function () use (
        $rhVagasController
    ) {

        $rhVagasController->store();
    }
);


/* ========================================
   RH EDITAR VAGA
======================================== */

$router->get(
    '/rh/vaga/editar',
    function () use (
        $rhVagasController
    ) {

        $rhVagasController->edit();
    }
);


/* ========================================
   RH ATUALIZAR VAGA
======================================== */

$router->post(
    '/rh/vaga/atualizar',
    function () use (
        $rhVagasController
    ) {

        $rhVagasController->update();
    }
);


/* ========================================
   RH PUBLICAR / ENCERRAR VAGA
======================================== */

$router->post(
    '/rh/vaga/status',
    function () use (
        $rhVagasController
    ) {

        $rhVagasController->status();
    }
);


/* ========================================
   RH CONFIGURAÇÕES
======================================== */

$router->get(
    '/rh/configuracoes',
    function () use (
        $rhConfiguracoesController
    ) {

        $rhConfiguracoesController
            ->index();
    }
);


$router->post(
    '/rh/configuracoes',
    function () use (
        $rhConfiguracoesController
    ) {

        $rhConfiguracoesController
            ->update();
    }
);


$router->get('/rh/relatorios', [$rhRelatoriosController, 'index']);


/* ========================================
   IDENTIFICA ROTA
======================================== */

$route =
    $_GET['route']
    ?? '/';


if ($route !== '/') {

    $route =
        '/'
        . trim(
            $route,
            '/'
        );
}


/* ========================================
   EXECUTA
======================================== */

try {
    $router->dispatch($route, $_SERVER['REQUEST_METHOD']);
} catch (DatabaseUnavailableException $e) {
    http_response_code(503);
    header('Content-Type: text/plain; charset=UTF-8');
    exit(getenv('APP_ENV') === 'local' ? $e->getMessage() : 'Não foi possível acessar o banco de dados.');
}
