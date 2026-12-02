CREATE TABLE IF NOT EXISTS rh_login_tentativas (
    chave_login CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    tentativas TINYINT UNSIGNED NOT NULL DEFAULT 0,
    janela_inicio DATETIME NOT NULL,
    bloqueado_ate DATETIME DEFAULT NULL,
    expira_em DATETIME NOT NULL,
    PRIMARY KEY (chave_login),
    KEY idx_rh_login_tentativas_expira_em (expira_em)
) ENGINE=InnoDB;
