<?php

class RhLoginThrottle
{
    public const SUCESSO = 'sucesso';
    public const INVALIDO = 'invalido';
    public const BLOQUEADO = 'bloqueado';

    private const LIMITE_FALHAS = 5;
    private const JANELA_MINUTOS = 10;
    private const BLOQUEIO_MINUTOS = 5;

    public function __construct(private PDO $pdo)
    {
    }

    public function tentar(string $identidade, callable $verificarSenha): string
    {
        $segredo = getenv('RH_LOGIN_THROTTLE_KEY');
        if ($segredo === false || strlen($segredo) < 32) {
            throw new RuntimeException('Configuração do limite de login indisponível.');
        }

        $chave = hash_hmac('sha256', $identidade, $segredo);
        $parametros = ['chave' => $chave];

        $this->pdo->beginTransaction();
        try {
            // Garante que inclusive a primeira tentativa de uma chave possa bloquear uma linha.
            $stmt = $this->pdo->prepare(
                'INSERT INTO rh_login_tentativas (chave_login, janela_inicio, expira_em)
                 VALUES (:chave, UTC_TIMESTAMP(), UTC_TIMESTAMP())
                 ON DUPLICATE KEY UPDATE chave_login = chave_login'
            );
            $stmt->execute($parametros);

            $stmt = $this->pdo->prepare(
                'SELECT tentativas, janela_inicio, bloqueado_ate, expira_em, UTC_TIMESTAMP() AS agora
                 FROM rh_login_tentativas
                 WHERE chave_login = :chave
                 FOR UPDATE'
            );
            $stmt->execute($parametros);
            $linha = $stmt->fetch();

            if (!$linha) {
                throw new RuntimeException('Contador de login indisponível.');
            }

            $agora = $linha['agora'];
            if ($linha['bloqueado_ate'] !== null && $linha['bloqueado_ate'] > $agora) {
                $this->pdo->commit();
                return self::BLOQUEADO;
            }

            if ($verificarSenha()) {
                $stmt = $this->pdo->prepare('DELETE FROM rh_login_tentativas WHERE chave_login = :chave');
                $stmt->execute($parametros);
                $this->pdo->commit();
                return self::SUCESSO;
            }

            $janelaAtiva = $linha['bloqueado_ate'] === null && $linha['expira_em'] > $agora;
            $falhas = $janelaAtiva ? (int) $linha['tentativas'] + 1 : 1;
            $janelaInicio = new DateTimeImmutable(
                $janelaAtiva ? $linha['janela_inicio'] : $agora,
                new DateTimeZone('UTC')
            );
            $bloqueadoAte = null;

            if ($falhas >= self::LIMITE_FALHAS) {
                $bloqueadoAte = (new DateTimeImmutable($agora, new DateTimeZone('UTC')))
                    ->modify('+' . self::BLOQUEIO_MINUTOS . ' minutes');
            }

            $expiraEm = $bloqueadoAte ?? $janelaInicio->modify('+' . self::JANELA_MINUTOS . ' minutes');
            $stmt = $this->pdo->prepare(
                'UPDATE rh_login_tentativas
                 SET tentativas = :tentativas, janela_inicio = :janela_inicio,
                     bloqueado_ate = :bloqueado_ate, expira_em = :expira_em
                 WHERE chave_login = :chave'
            );
            $stmt->execute($parametros + [
                'tentativas' => $falhas,
                'janela_inicio' => $janelaInicio->format('Y-m-d H:i:s'),
                'bloqueado_ate' => $bloqueadoAte?->format('Y-m-d H:i:s'),
                'expira_em' => $expiraEm->format('Y-m-d H:i:s'),
            ]);

            $this->pdo->commit();

            return $bloqueadoAte === null ? self::INVALIDO : self::BLOQUEADO;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }
}
