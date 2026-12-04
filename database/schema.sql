-- Estrutura do Site_Avigro_MVC. Importe no banco vazio já selecionado.

-- usuarios_rh
CREATE TABLE IF NOT EXISTS `usuarios_rh` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nome` varchar(150) NOT NULL,
  `email` varchar(180) NOT NULL,
  `senha_hash` varchar(255) NOT NULL,
  `perfil` varchar(30) NOT NULL DEFAULT 'rh',
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  `ultimo_login` datetime DEFAULT NULL,
  `criado_em` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `atualizado_em` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `idx_email` (`email`),
  KEY `idx_ativo` (`ativo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- vagas
CREATE TABLE IF NOT EXISTS `vagas` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(180) NOT NULL,
  `titulo` varchar(180) NOT NULL,
  `setor` varchar(100) NOT NULL,
  `tipo` varchar(50) NOT NULL DEFAULT 'Presencial',
  `contrato` varchar(50) NOT NULL DEFAULT 'CLT',
  `localizacao` varchar(180) NOT NULL,
  `resumo` varchar(500) DEFAULT NULL,
  `descricao` text NOT NULL,
  `requisitos` text,
  `diferenciais` text,
  `responsabilidades` text,
  `status` enum('rascunho','publicada','encerrada') NOT NULL DEFAULT 'rascunho',
  `criado_por` bigint unsigned DEFAULT NULL,
  `publicada_em` datetime DEFAULT NULL,
  `encerrada_em` datetime DEFAULT NULL,
  `criado_em` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `atualizado_em` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `idx_status` (`status`),
  KEY `idx_setor` (`setor`),
  KEY `idx_publicada_em` (`publicada_em`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- candidaturas
CREATE TABLE IF NOT EXISTS `candidaturas` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `vaga_id` varchar(180) NOT NULL,
  `vaga_titulo` varchar(180) NOT NULL,
  `vaga_setor` varchar(100) DEFAULT NULL,
  `nome` varchar(150) NOT NULL,
  `email` varchar(180) NOT NULL,
  `telefone` varchar(30) NOT NULL,
  `cidade` varchar(150) NOT NULL,
  `mensagem` text,
  `curriculo_nome_original` varchar(255) NOT NULL,
  `curriculo_arquivo` varchar(255) NOT NULL,
  `consentimento_lgpd` tinyint(1) NOT NULL DEFAULT 0,
  `consentimento_em` datetime NOT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'novo',
  `criado_em` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_vaga_id` (`vaga_id`),
  KEY `idx_email` (`email`),
  KEY `idx_status` (`status`),
  KEY `idx_criado_em` (`criado_em`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- banco_talentos
CREATE TABLE IF NOT EXISTS `banco_talentos` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nome` varchar(150) NOT NULL,
  `email` varchar(180) NOT NULL,
  `telefone` varchar(30) NOT NULL,
  `cidade` varchar(150) NOT NULL,
  `area_interesse` varchar(100) NOT NULL,
  `mensagem` text,
  `curriculo_nome_original` varchar(255) NOT NULL,
  `curriculo_arquivo` varchar(255) NOT NULL,
  `consentimento_lgpd` tinyint(1) NOT NULL DEFAULT 0,
  `consentimento_em` datetime NOT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'novo',
  `criado_em` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_email` (`email`),
  KEY `idx_area` (`area_interesse`),
  KEY `idx_status` (`status`),
  KEY `idx_criado_em` (`criado_em`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- rh_login_tentativas
CREATE TABLE IF NOT EXISTS `rh_login_tentativas` (
  `chave_login` char(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  `tentativas` tinyint unsigned NOT NULL DEFAULT 0,
  `janela_inicio` datetime NOT NULL,
  `bloqueado_ate` datetime DEFAULT NULL,
  `expira_em` datetime NOT NULL,
  PRIMARY KEY (`chave_login`),
  KEY `idx_rh_login_tentativas_expira_em` (`expira_em`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
