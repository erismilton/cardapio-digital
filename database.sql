-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Tempo de geração: 25/12/2026 às 20:09
-- Versão do servidor: 12.3.4-MariaDB-log
-- Versão do PHP: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `u726604486_cardapio01`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `adicionais`
--

CREATE TABLE `adicionais` (
  `id` int(10) UNSIGNED NOT NULL,
  `nome` varchar(120) NOT NULL,
  `preco` decimal(10,2) NOT NULL DEFAULT 0.00,
  `disponivel` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `auditoria_logs`
--

CREATE TABLE `auditoria_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `usuario_id` int(10) UNSIGNED DEFAULT NULL,
  `acao` varchar(80) NOT NULL,
  `entidade` varchar(60) NOT NULL,
  `entidade_id` bigint(20) UNSIGNED NOT NULL,
  `motivo` varchar(255) NOT NULL,
  `criado_em` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `auditoria_logs`
--

INSERT INTO `auditoria_logs` (`id`, `usuario_id`, `acao`, `entidade`, `entidade_id`, `motivo`, `criado_em`) VALUES
(1, 1, 'excluir_categoria', 'categoria', 6, 'Exclusão via painel admin', '2026-12-25 17:56:22'),
(2, 1, 'excluir_categoria', 'categoria', 2, 'Exclusão via painel admin', '2026-12-25 17:56:31'),
(3, 1, 'excluir_produto', 'produto', 9, 'Exclusão via painel admin', '2026-12-25 17:58:03'),
(4, 1, 'excluir_produto', 'produto', 11, 'Exclusão via painel admin', '2026-12-25 18:01:23'),
(5, 1, 'excluir_produto', 'produto', 10, 'Exclusão via painel admin', '2026-12-25 18:01:27');

-- --------------------------------------------------------

--
-- Estrutura para tabela `caixas`
--

CREATE TABLE `caixas` (
  `id` int(10) UNSIGNED NOT NULL,
  `usuario_abertura_id` int(10) UNSIGNED NOT NULL,
  `usuario_fechamento_id` int(10) UNSIGNED DEFAULT NULL,
  `valor_inicial` decimal(10,2) NOT NULL DEFAULT 0.00,
  `valor_esperado` decimal(10,2) DEFAULT NULL,
  `valor_contado` decimal(10,2) DEFAULT NULL,
  `diferenca` decimal(10,2) DEFAULT NULL,
  `observacoes` text DEFAULT NULL,
  `status` enum('aberto','fechado') NOT NULL DEFAULT 'aberto',
  `aberto_em` datetime NOT NULL DEFAULT current_timestamp(),
  `fechado_em` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `caixas`
--

INSERT INTO `caixas` (`id`, `usuario_abertura_id`, `usuario_fechamento_id`, `valor_inicial`, `valor_esperado`, `valor_contado`, `diferenca`, `observacoes`, `status`, `aberto_em`, `fechado_em`) VALUES
(1, 3, 1, 100.00, 100.00, 200.00, 100.00, '', 'fechado', '2026-12-21 00:33:35', '2026-12-21 03:47:09'),
(2, 1, 1, 100.00, 100.00, 200.00, 100.00, '', 'fechado', '2026-12-21 03:51:00', '2026-12-21 03:51:17'),
(3, 1, 1, 100.00, NULL, 100.00, NULL, NULL, 'fechado', '2026-12-25 18:42:25', '2026-12-25 18:43:23');

-- --------------------------------------------------------

--
-- Estrutura para tabela `caixa_movimentacoes`
--

CREATE TABLE `caixa_movimentacoes` (
  `id` int(10) UNSIGNED NOT NULL,
  `turno_id` int(10) UNSIGNED NOT NULL,
  `tipo` enum('reforco','sangria') NOT NULL,
  `valor` decimal(10,2) NOT NULL DEFAULT 0.00,
  `motivo` varchar(255) DEFAULT NULL,
  `criado_em` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `caixa_turnos`
--

CREATE TABLE `caixa_turnos` (
  `id` int(10) UNSIGNED NOT NULL,
  `operador_id` int(10) UNSIGNED NOT NULL,
  `valor_inicial` decimal(10,2) NOT NULL DEFAULT 0.00,
  `valor_contado` decimal(10,2) DEFAULT NULL,
  `status` enum('aberto','fechado') NOT NULL DEFAULT 'aberto',
  `aberto_em` datetime NOT NULL DEFAULT current_timestamp(),
  `fechado_em` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `categorias`
--

CREATE TABLE `categorias` (
  `id` int(10) UNSIGNED NOT NULL,
  `nome` varchar(100) NOT NULL,
  `descricao` varchar(255) DEFAULT NULL,
  `icone` varchar(60) NOT NULL DEFAULT 'utensils',
  `imagem_url` text DEFAULT NULL,
  `imagem_blob` longblob DEFAULT NULL,
  `imagem_mime` varchar(60) DEFAULT NULL,
  `eh_bebida` tinyint(1) NOT NULL DEFAULT 0,
  `ordem` int(11) NOT NULL DEFAULT 0,
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  `criado_em` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `categorias`
--

INSERT INTO `categorias` (`id`, `nome`, `descricao`, `icone`, `imagem_url`, `imagem_blob`, `imagem_mime`, `eh_bebida`, `ordem`, `ativo`, `criado_em`) VALUES
(1, 'ALMOÇO', '', 'utensils', 'data:image/jpeg;base64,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', NULL, NULL, 0, 0, 1, '2026-12-21 00:18:49'),
(7, '', NULL, 'utensils', NULL, NULL, NULL, 0, 0, 1, '2026-12-25 19:55:46');

-- --------------------------------------------------------

--
-- Estrutura para tabela `comandas`
--

CREATE TABLE `comandas` (
  `id` int(10) UNSIGNED NOT NULL,
  `mesa_id` int(10) UNSIGNED NOT NULL,
  `mesa_aberta_chave` varchar(32) DEFAULT NULL,
  `codigo` varchar(32) NOT NULL,
  `status` enum('aberta','aguardando_pagamento','encerrada','fechada','cancelada') NOT NULL DEFAULT 'aberta',
  `subtotal` decimal(10,2) NOT NULL DEFAULT 0.00,
  `desconto_valor` decimal(10,2) NOT NULL DEFAULT 0.00,
  `desconto_motivo` varchar(255) DEFAULT NULL,
  `desconto_usuario_id` int(10) UNSIGNED DEFAULT NULL,
  `total_final` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total_pago` decimal(10,2) NOT NULL DEFAULT 0.00,
  `encerrada_por_id` int(10) UNSIGNED DEFAULT NULL,
  `aberta_em` datetime NOT NULL DEFAULT current_timestamp(),
  `encerrada_em` datetime DEFAULT NULL,
  `fechada_em` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `comandas`
--

INSERT INTO `comandas` (`id`, `mesa_id`, `mesa_aberta_chave`, `codigo`, `status`, `subtotal`, `desconto_valor`, `desconto_motivo`, `desconto_usuario_id`, `total_final`, `total_pago`, `encerrada_por_id`, `aberta_em`, `encerrada_em`, `fechada_em`) VALUES
(1, 1, NULL, 'CMD-261220-5C7514', 'encerrada', 57.00, 0.00, NULL, NULL, 57.00, 57.00, 3, '2026-12-21 00:28:43', '2026-12-21 00:37:16', '2026-12-21 00:37:16'),
(2, 2, NULL, 'CMD-261220-AC134A', 'encerrada', 19.00, 0.00, NULL, NULL, 19.00, 19.00, 1, '2026-12-21 02:02:09', '2026-12-21 02:08:09', '2026-12-21 02:08:09'),
(3, 1, NULL, 'CMD-261220-69A3BF', 'encerrada', 102.99, 0.00, NULL, NULL, 102.99, 102.99, 1, '2026-12-21 02:20:51', '2026-12-21 03:10:00', '2026-12-21 03:10:00'),
(4, 2, NULL, 'CMD-261220-73DBF6', 'encerrada', 19.00, 0.00, NULL, NULL, 19.00, 19.00, 1, '2026-12-21 02:45:07', '2026-12-21 03:14:12', '2026-12-21 03:14:12'),
(29, 1, NULL, 'CMD-261225-BB7CAC', 'encerrada', 19.90, 0.00, NULL, NULL, 19.90, 19.90, 1, '2026-12-25 18:38:03', '2026-12-25 18:42:09', '2026-12-25 18:42:09');

-- --------------------------------------------------------

--
-- Estrutura para tabela `comanda_pagamentos`
--

CREATE TABLE `comanda_pagamentos` (
  `id` int(11) NOT NULL,
  `comanda_id` int(11) NOT NULL,
  `turno_id` int(11) DEFAULT NULL,
  `forma_pagamento` enum('pix','dinheiro','debito','credito') NOT NULL DEFAULT 'pix',
  `valor` decimal(10,2) NOT NULL DEFAULT 0.00,
  `troco` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` enum('confirmado','estornado') NOT NULL DEFAULT 'confirmado',
  `pago_em` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `comanda_pagamentos`
--

INSERT INTO `comanda_pagamentos` (`id`, `comanda_id`, `turno_id`, `forma_pagamento`, `valor`, `troco`, `status`, `pago_em`) VALUES
(1, 29, NULL, 'pix', 19.90, 0.00, 'confirmado', '2026-12-25 18:42:01');

-- --------------------------------------------------------

--
-- Estrutura para tabela `combos`
--

CREATE TABLE `combos` (
  `id` int(10) UNSIGNED NOT NULL,
  `nome` varchar(140) NOT NULL,
  `descricao` text DEFAULT NULL,
  `preco` decimal(10,2) NOT NULL DEFAULT 0.00,
  `valido_ate` date DEFAULT NULL,
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  `criado_em` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `combo_produtos`
--

CREATE TABLE `combo_produtos` (
  `id` int(10) UNSIGNED NOT NULL,
  `combo_id` int(10) UNSIGNED NOT NULL,
  `produto_id` int(10) UNSIGNED NOT NULL,
  `quantidade` int(10) UNSIGNED NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `configuracoes`
--

CREATE TABLE `configuracoes` (
  `id` int(10) UNSIGNED NOT NULL,
  `nome_restaurante` varchar(140) NOT NULL,
  `logo_url` text DEFAULT NULL,
  `logo_blob` longblob DEFAULT NULL,
  `logo_mime` varchar(60) DEFAULT NULL,
  `banner_url` text DEFAULT NULL,
  `banner_blob` longblob DEFAULT NULL,
  `banner_mime` varchar(60) DEFAULT NULL,
  `fundo_cozinha_url` text DEFAULT NULL,
  `fundo_login_url` text DEFAULT NULL,
  `endereco` varchar(255) DEFAULT NULL,
  `telefone` varchar(40) DEFAULT NULL,
  `whatsapp` varchar(40) DEFAULT NULL,
  `horario_funcionamento` varchar(160) DEFAULT NULL,
  `mensagem_boas_vindas` varchar(255) DEFAULT NULL,
  `informacoes_restaurante` text DEFAULT NULL,
  `cor_primaria` varchar(20) NOT NULL DEFAULT '#f59e0b',
  `cor_secundaria` varchar(20) NOT NULL DEFAULT '#06b6d4',
  `aberto` tinyint(1) NOT NULL DEFAULT 1,
  `intervalo_polling_seg` int(10) UNSIGNED NOT NULL DEFAULT 4,
  `atualizado_em` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `configuracoes`
--

INSERT INTO `configuracoes` (`id`, `nome_restaurante`, `logo_url`, `logo_blob`, `logo_mime`, `banner_url`, `banner_blob`, `banner_mime`, `fundo_cozinha_url`, `fundo_login_url`, `endereco`, `telefone`, `whatsapp`, `horario_funcionamento`, `mensagem_boas_vindas`, `informacoes_restaurante`, `cor_primaria`, `cor_secundaria`, `aberto`, `intervalo_polling_seg`, `atualizado_em`) VALUES
(1, 'Baiao do Chefe', NULL, NULL, NULL, 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1400&q=75', NULL, NULL, 'https://images.unsplash.com/photo-1556910103-1c02745aae4d?auto=format&amp;fit=crop&amp;w=1600&amp;q=65', '', '', '', '', '', '', '', '#f59e0b', '#06b6d4', 1, 4, '2026-12-21 00:21:10');

-- --------------------------------------------------------

--
-- Estrutura para tabela `estoque`
--

CREATE TABLE `estoque` (
  `id` int(10) UNSIGNED NOT NULL,
  `nome` varchar(140) NOT NULL,
  `unidade` varchar(24) NOT NULL DEFAULT 'un',
  `quantidade` decimal(12,3) NOT NULL DEFAULT 0.000,
  `estoque_minimo` decimal(12,3) NOT NULL DEFAULT 0.000,
  `atualizado_em` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `estoque`
--

INSERT INTO `estoque` (`id`, `nome`, `unidade`, `quantidade`, `estoque_minimo`, `atualizado_em`) VALUES
(1, 'arroz', '10', 0.000, 5.000, '2026-12-21 01:10:58'),
(2, 'arroz', 'un', 10.000, 0.000, '2026-12-21 01:11:27'),
(3, 'arroz', 'un', 0.000, 10.000, '2026-12-21 01:12:06'),
(4, 'feijao', 'un', 7.000, 0.000, '2026-12-21 01:18:12'),
(5, 'macarao', '0', 1.000, 0.000, '2026-12-21 01:18:38'),
(6, 'arroz', '1', 24.000, 0.000, '2026-12-21 03:52:12'),
(7, 'arroz', '1', 24.000, 0.000, '2026-12-21 03:52:12'),
(8, 'arroz', '1', 20.000, 5.000, '2026-12-21 03:52:45');

-- --------------------------------------------------------

--
-- Estrutura para tabela `grupos_adicionais`
--

CREATE TABLE `grupos_adicionais` (
  `id` int(10) UNSIGNED NOT NULL,
  `nome` varchar(120) NOT NULL,
  `obrigatorio` tinyint(1) NOT NULL DEFAULT 0,
  `min_escolhas` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `max_escolhas` int(10) UNSIGNED NOT NULL DEFAULT 5,
  `ativo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `grupos_adicionais`
--

INSERT INTO `grupos_adicionais` (`id`, `nome`, `obrigatorio`, `min_escolhas`, `max_escolhas`, `ativo`) VALUES
(1, 'Ala Cart', 0, 0, 5, 1);

-- --------------------------------------------------------

--
-- Estrutura para tabela `grupos_operacionais`
--

CREATE TABLE `grupos_operacionais` (
  `id` int(10) UNSIGNED NOT NULL,
  `pedido_id` int(10) UNSIGNED NOT NULL,
  `comanda_id` int(10) UNSIGNED NOT NULL,
  `mesa_id` int(10) UNSIGNED NOT NULL,
  `tipo_grupo` enum('bebida_imediata','pratos_e_juntos') NOT NULL,
  `rotulo` varchar(80) NOT NULL,
  `status` enum('recebido','em_preparacao','pronto') NOT NULL DEFAULT 'recebido',
  `recebido_em` datetime NOT NULL DEFAULT current_timestamp(),
  `preparacao_em` datetime DEFAULT NULL,
  `pronto_em` datetime DEFAULT NULL,
  `atualizado_por_id` int(10) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `grupos_operacionais`
--

INSERT INTO `grupos_operacionais` (`id`, `pedido_id`, `comanda_id`, `mesa_id`, `tipo_grupo`, `rotulo`, `status`, `recebido_em`, `preparacao_em`, `pronto_em`, `atualizado_por_id`) VALUES
(1, 1, 1, 1, 'pratos_e_juntos', 'ENTREGAR JUNTO / PRATOS', 'pronto', '2026-12-21 00:28:43', '2026-12-21 00:29:13', '2026-12-21 00:30:29', 2),
(2, 2, 1, 1, 'pratos_e_juntos', 'ENTREGAR JUNTO / PRATOS', 'pronto', '2026-12-21 00:36:01', '2026-12-25 18:38:32', '2026-12-25 18:42:39', 1),
(3, 3, 1, 1, 'pratos_e_juntos', 'ENTREGAR JUNTO / PRATOS', 'pronto', '2026-12-21 00:37:06', '2026-12-25 18:38:29', '2026-12-25 18:42:40', 1),
(4, 4, 2, 2, 'pratos_e_juntos', 'ENTREGAR JUNTO / PRATOS', 'pronto', '2026-12-21 02:02:09', '2026-12-25 18:38:30', '2026-12-25 18:42:50', 1),
(5, 5, 3, 1, 'bebida_imediata', 'ENTREGA IMEDIATA', 'pronto', '2026-12-21 02:20:51', '2026-12-21 02:24:02', '2026-12-21 02:24:02', 1),
(6, 6, 3, 1, 'pratos_e_juntos', 'ENTREGAR JUNTO / PRATOS', 'pronto', '2026-12-21 02:21:38', '2026-12-21 02:24:06', '2026-12-21 02:24:33', 1),
(7, 7, 3, 1, 'pratos_e_juntos', 'ENTREGAR JUNTO / PRATOS', 'pronto', '2026-12-21 02:22:53', '2026-12-21 02:24:14', '2026-12-21 02:24:37', 1),
(8, 8, 3, 1, 'pratos_e_juntos', 'ENTREGAR JUNTO / PRATOS', 'pronto', '2026-12-21 02:23:27', '2026-12-21 02:24:20', '2026-12-21 02:24:38', 1),
(9, 9, 4, 2, 'pratos_e_juntos', 'ENTREGAR JUNTO / PRATOS', 'pronto', '2026-12-21 02:45:07', '2026-12-21 02:45:32', '2026-12-21 03:10:28', 1),
(10, 10, 3, 1, 'pratos_e_juntos', 'ENTREGAR JUNTO / PRATOS', 'pronto', '2026-12-21 02:46:15', '2026-12-21 02:53:50', '2026-12-25 18:42:52', 1),
(11, 35, 29, 1, 'pratos_e_juntos', 'ENTREGAR JUNTO / PRATOS', 'pronto', '2026-12-25 18:38:03', '2026-12-25 18:38:34', '2026-12-25 18:42:53', 1);

-- --------------------------------------------------------

--
-- Estrutura para tabela `grupo_adicional_opcoes`
--

CREATE TABLE `grupo_adicional_opcoes` (
  `id` int(10) UNSIGNED NOT NULL,
  `grupo_id` int(10) UNSIGNED NOT NULL,
  `adicional_id` int(10) UNSIGNED NOT NULL,
  `ordem` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `logs_auditoria`
--

CREATE TABLE `logs_auditoria` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `usuario_id` int(10) UNSIGNED DEFAULT NULL,
  `acao` varchar(80) NOT NULL,
  `entidade` varchar(60) NOT NULL,
  `entidade_id` varchar(60) DEFAULT NULL,
  `detalhes` text DEFAULT NULL,
  `ip` varchar(45) DEFAULT NULL,
  `criado_em` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `logs_auditoria`
--

INSERT INTO `logs_auditoria` (`id`, `usuario_id`, `acao`, `entidade`, `entidade_id`, `detalhes`, `ip`, `criado_em`) VALUES
(1, 1, 'primeiro_acesso_iniciado', 'usuarios', '1', NULL, '191.7.52.152', '2026-12-21 00:01:59'),
(2, 1, 'senha_inicial_definida', 'usuarios', '1', NULL, '191.7.52.152', '2026-12-21 00:02:45'),
(3, 1, 'mesa_criada', 'mesas', '1', '10', '191.7.52.152', '2026-12-21 00:03:27'),
(4, 1, 'categoria_salva', 'categorias', '0', 'ALMOÇO', '191.7.52.152', '2026-12-21 00:18:49'),
(5, 1, 'categoria_salva', 'categorias', '0', 'Coca Cola', '191.7.52.152', '2026-12-21 00:20:12'),
(6, 1, 'config_atualizada', 'configuracoes', '1', NULL, '191.7.52.152', '2026-12-21 00:21:10'),
(7, 1, 'produto_salvo', 'produtos', '1', 'FRANGO GRELHADO', '191.7.52.152', '2026-12-21 00:22:10'),
(8, 1, 'produto_salvo', 'produtos', '2', 'FIGADO ACEBOLADO', '191.7.52.152', '2026-12-21 00:22:52'),
(9, 1, 'produto_salvo', 'produtos', '3', 'COZIDO DE BOI', '191.7.52.152', '2026-12-21 00:23:10'),
(10, 1, 'produto_salvo', 'produtos', '4', 'MISTO ( FRANGO , LINGUIÇA )', '191.7.52.152', '2026-12-21 00:24:00'),
(11, 1, 'login_falha', 'usuarios', NULL, 'Login inexistente ou inativo: cozinha', '191.7.52.152', '2026-12-21 00:25:44'),
(12, 1, 'login_falha', 'usuarios', NULL, 'Login inexistente ou inativo: cozinha', '191.7.52.152', '2026-12-21 00:25:54'),
(13, 1, 'login_falha', 'usuarios', NULL, 'Login inexistente ou inativo: cozinha', '191.7.52.152', '2026-12-21 00:26:14'),
(14, 1, 'login_ok', 'usuarios', '1', NULL, '191.7.52.152', '2026-12-21 00:26:34'),
(15, 1, 'usuario_criado', 'usuarios', '2', 'lya', '191.7.52.152', '2026-12-21 00:27:39'),
(16, 2, 'primeiro_acesso_iniciado', 'usuarios', '2', NULL, '191.7.52.152', '2026-12-21 00:27:56'),
(17, 2, 'senha_inicial_definida', 'usuarios', '2', NULL, '191.7.52.152', '2026-12-21 00:28:07'),
(18, 2, 'login_ok', 'usuarios', '2', NULL, '191.7.52.152', '2026-12-21 00:28:28'),
(19, NULL, 'pedido_criado', 'pedidos', '1', 'Mesa 10 - PED-212843-8982', '191.7.52.152', '2026-12-21 00:28:43'),
(20, 2, 'cozinha_status_em_preparacao', 'grupos_operacionais', '1', NULL, '191.7.52.152', '2026-12-21 00:29:13'),
(21, 2, 'cozinha_status_pronto', 'grupos_operacionais', '1', NULL, '191.7.52.152', '2026-12-21 00:30:29'),
(22, 2, 'logout', 'usuarios', '2', NULL, '191.7.52.152', '2026-12-21 00:30:52'),
(23, 1, 'login_ok', 'usuarios', '1', NULL, '191.7.52.152', '2026-12-21 00:31:06'),
(24, 1, 'usuario_criado', 'usuarios', '3', 'vitoria', '191.7.52.152', '2026-12-21 00:31:39'),
(25, 1, 'logout', 'usuarios', '1', NULL, '191.7.52.152', '2026-12-21 00:31:45'),
(26, 3, 'primeiro_acesso_iniciado', 'usuarios', '3', NULL, '191.7.52.152', '2026-12-21 00:31:59'),
(27, 3, 'senha_inicial_definida', 'usuarios', '3', NULL, '191.7.52.152', '2026-12-21 00:32:09'),
(28, 3, 'login_ok', 'usuarios', '3', NULL, '191.7.52.152', '2026-12-21 00:32:42'),
(29, 3, 'caixa_aberto', 'caixas', '1', 'Inicial: 100', '191.7.52.152', '2026-12-21 00:33:35'),
(30, 3, 'pagamento_registrado', 'comandas', '1', 'pix 19', '191.7.52.152', '2026-12-21 00:35:45'),
(31, 3, 'caixa_lancamento', 'pedidos', '2', 'PED-213601-8A11', '191.7.52.152', '2026-12-21 00:36:01'),
(32, 3, 'caixa_lancamento', 'pedidos', '3', 'PED-213706-5DB9', '191.7.52.152', '2026-12-21 00:37:06'),
(33, 3, 'pagamento_registrado', 'comandas', '1', 'pix 38', '191.7.52.152', '2026-12-21 00:37:12'),
(34, 3, 'comanda_encerrada', 'comandas', '1', 'Mesa 1', '191.7.52.152', '2026-12-21 00:37:16'),
(35, 3, 'logout', 'usuarios', '3', NULL, '191.7.52.152', '2026-12-21 00:38:10'),
(36, 1, 'login_falha', 'usuarios', '1', 'Senha incorreta', '191.7.52.152', '2026-12-21 00:38:28'),
(37, 1, 'login_ok', 'usuarios', '1', NULL, '191.7.52.152', '2026-12-21 00:38:37'),
(38, 2, 'login_ok', 'usuarios', '2', NULL, '191.7.52.152', '2026-12-21 00:41:34'),
(39, 1, 'login_ok', 'usuarios', '1', NULL, '191.7.52.152', '2026-12-21 01:07:49'),
(40, 1, 'produto_dias_salvos', 'produtos', '3', '[1]', '191.7.52.152', '2026-12-21 01:09:21'),
(41, 1, 'produto_dias_salvos', 'produtos', '3', '[0]', '191.7.52.152', '2026-12-21 01:09:30'),
(42, 1, 'estoque_criado', 'estoque', '1', 'arroz', '191.7.52.152', '2026-12-21 01:10:58'),
(43, 1, 'estoque_criado', 'estoque', '2', 'arroz', '191.7.52.152', '2026-12-21 01:11:27'),
(44, 1, 'estoque_criado', 'estoque', '3', 'arroz', '191.7.52.152', '2026-12-21 01:12:06'),
(45, 1, 'logout', 'usuarios', '1', NULL, '191.7.52.152', '2026-12-21 01:12:39'),
(46, 3, 'login_ok', 'usuarios', '3', NULL, '191.7.52.152', '2026-12-21 01:13:09'),
(47, 3, 'logout', 'usuarios', '3', NULL, '191.7.52.152', '2026-12-21 01:15:00'),
(48, 2, 'login_ok', 'usuarios', '2', NULL, '191.7.52.152', '2026-12-21 01:15:11'),
(49, 2, 'logout', 'usuarios', '2', NULL, '191.7.52.152', '2026-12-21 01:17:02'),
(50, 1, 'login_ok', 'usuarios', '1', NULL, '191.7.52.152', '2026-12-21 01:17:21'),
(51, 1, 'estoque_criado', 'estoque', '4', 'feijao', '191.7.52.152', '2026-12-21 01:18:12'),
(52, 1, 'estoque_criado', 'estoque', '5', 'macarao', '191.7.52.152', '2026-12-21 01:18:38'),
(53, 1, 'mesa_salva', 'mesas', '2', '23', '191.7.52.152', '2026-12-21 01:20:35'),
(54, NULL, 'pedido_criado', 'pedidos', '4', 'Mesa 23 - PED-230209-57B1', '191.7.52.152', '2026-12-21 02:02:09'),
(55, 1, 'pagamento_registrado', 'comandas', '2', 'pix 19', '191.7.52.152', '2026-12-21 02:07:59'),
(56, 1, 'comanda_encerrada', 'comandas', '2', NULL, '191.7.52.152', '2026-12-21 02:08:09'),
(57, 1, 'logout', 'usuarios', '1', NULL, '191.7.52.152', '2026-12-21 02:09:12'),
(58, 3, 'login_ok', 'usuarios', '3', NULL, '191.7.52.152', '2026-12-21 02:09:33'),
(59, 3, 'logout', 'usuarios', '3', NULL, '191.7.52.152', '2026-12-21 02:10:07'),
(60, 3, 'login_ok', 'usuarios', '3', NULL, '191.7.52.152', '2026-12-21 02:10:33'),
(61, 3, 'logout', 'usuarios', '3', NULL, '191.7.52.152', '2026-12-21 02:13:13'),
(62, 1, 'login_ok', 'usuarios', '1', NULL, '191.7.52.152', '2026-12-21 02:13:37'),
(63, 1, 'categoria_salva', 'categorias', '0', 'Coca Cola', '191.7.52.152', '2026-12-21 02:14:15'),
(64, 1, 'categoria_salva', 'categorias', '0', 'prato feito', '191.7.52.152', '2026-12-21 02:14:37'),
(65, 1, 'categoria_salva', 'categorias', '0', 'jara de suco', '191.7.52.152', '2026-12-21 02:15:47'),
(66, 1, 'produto_salvo', 'produtos', '5', 'acelora', '191.7.52.152', '2026-12-21 02:16:32'),
(67, 1, 'categoria_salva', 'categorias', '0', 'ALA CART', '191.7.52.152', '2026-12-21 02:17:15'),
(68, 1, 'produto_salvo', 'produtos', '6', 'PICANHA COMPLETA', '191.7.52.152', '2026-12-21 02:17:39'),
(69, NULL, 'pedido_criado', 'pedidos', '5', 'Mesa 10 - PED-232051-A2ED', '191.7.52.152', '2026-12-21 02:20:51'),
(70, NULL, 'pedido_criado', 'pedidos', '6', 'Mesa 10 - PED-232138-89D7', '191.7.52.152', '2026-12-21 02:21:38'),
(71, NULL, 'pedido_criado', 'pedidos', '7', 'Mesa 10 - PED-232253-E632', '191.7.52.152', '2026-12-21 02:22:53'),
(72, NULL, 'pedido_criado', 'pedidos', '8', 'Mesa 10 - PED-232327-A4B3', '191.7.52.152', '2026-12-21 02:23:27'),
(73, 1, 'cozinha_status_pronto', 'grupos_operacionais', '5', NULL, '191.7.52.152', '2026-12-21 02:24:02'),
(74, 1, 'cozinha_status_em_preparacao', 'grupos_operacionais', '6', NULL, '191.7.52.152', '2026-12-21 02:24:06'),
(75, 1, 'cozinha_status_em_preparacao', 'grupos_operacionais', '7', NULL, '191.7.52.152', '2026-12-21 02:24:14'),
(76, 1, 'cozinha_status_em_preparacao', 'grupos_operacionais', '8', NULL, '191.7.52.152', '2026-12-21 02:24:20'),
(77, 1, 'cozinha_status_pronto', 'grupos_operacionais', '6', NULL, '191.7.52.152', '2026-12-21 02:24:33'),
(78, 1, 'cozinha_status_pronto', 'grupos_operacionais', '7', NULL, '191.7.52.152', '2026-12-21 02:24:37'),
(79, 1, 'cozinha_status_pronto', 'grupos_operacionais', '8', NULL, '191.7.52.152', '2026-12-21 02:24:38'),
(80, 2, 'login_ok', 'usuarios', '2', NULL, '191.7.52.152', '2026-12-21 02:41:18'),
(81, 1, 'logout', 'usuarios', '1', NULL, '191.7.52.152', '2026-12-21 02:43:51'),
(82, 1, 'login_ok', 'usuarios', '1', NULL, '191.7.52.152', '2026-12-21 02:44:17'),
(83, NULL, 'pedido_criado', 'pedidos', '9', 'Mesa 23 - PED-234507-B3C9', '191.7.52.152', '2026-12-21 02:45:07'),
(84, 2, 'cozinha_status_em_preparacao', 'grupos_operacionais', '9', NULL, '191.7.52.152', '2026-12-21 02:45:32'),
(85, NULL, 'pedido_criado', 'pedidos', '10', 'Mesa 10 - PED-234615-C2D1', '191.7.52.152', '2026-12-21 02:46:15'),
(86, 2, 'cozinha_status_em_preparacao', 'grupos_operacionais', '10', NULL, '191.7.52.152', '2026-12-21 02:53:50'),
(87, 1, 'pagamento_registrado', 'comandas', '3', 'pix 102.99', '191.7.52.152', '2026-12-21 03:09:56'),
(88, 1, 'comanda_encerrada', 'comandas', '3', NULL, '191.7.52.152', '2026-12-21 03:10:00'),
(89, 1, 'pagamento_registrado', 'comandas', '4', 'pix 19', '191.7.52.152', '2026-12-21 03:10:07'),
(90, 1, 'cozinha_status_pronto', 'grupos_operacionais', '9', NULL, '191.7.52.152', '2026-12-21 03:10:28'),
(91, 1, 'comanda_encerrada', 'comandas', '4', NULL, '191.7.52.152', '2026-12-21 03:14:12'),
(92, 1, 'logout', 'usuarios', '1', NULL, '191.7.52.152', '2026-12-21 03:14:36'),
(93, 1, 'login_ok', 'usuarios', '1', NULL, '191.7.52.152', '2026-12-21 03:14:55'),
(94, 1, 'logout', 'usuarios', '1', NULL, '191.7.52.152', '2026-12-21 03:16:12'),
(95, 1, 'login_ok', 'usuarios', '1', NULL, '191.7.52.152', '2026-12-21 03:16:25'),
(96, 1, 'produto_dias_salvos', 'produtos', '1', '[0]', '191.7.52.152', '2026-12-21 03:17:00'),
(97, 1, 'produto_dias_salvos', 'produtos', '2', '[0]', '191.7.52.152', '2026-12-21 03:17:04'),
(98, 1, 'produto_dias_salvos', 'produtos', '3', '[0]', '191.7.52.152', '2026-12-21 03:17:05'),
(99, 1, 'produto_dias_salvos', 'produtos', '3', '[0]', '191.7.52.152', '2026-12-21 03:17:07'),
(100, 1, 'produto_dias_salvos', 'produtos', '3', '[0]', '191.7.52.152', '2026-12-21 03:17:08'),
(101, 1, 'produto_dias_salvos', 'produtos', '5', '[]', '191.7.52.152', '2026-12-21 03:17:09'),
(102, 1, 'produto_dias_salvos', 'produtos', '4', '[]', '191.7.52.152', '2026-12-21 03:17:12'),
(103, 1, 'produto_dias_salvos', 'produtos', '6', '[]', '191.7.52.152', '2026-12-21 03:17:14'),
(104, 1, 'produto_dias_salvos', 'produtos', '3', '[1]', '191.7.52.152', '2026-12-21 03:27:49'),
(105, 1, 'produto_dias_salvos', 'produtos', '5', '[]', '191.7.52.152', '2026-12-21 03:27:52'),
(106, 1, 'produto_dias_salvos', 'produtos', '5', '[]', '191.7.52.152', '2026-12-21 03:27:52'),
(107, 1, 'produto_dias_salvos', 'produtos', '5', '[]', '191.7.52.152', '2026-12-21 03:27:54'),
(108, 1, 'produto_dias_salvos', 'produtos', '1', '[]', '191.7.52.152', '2026-12-21 03:27:57'),
(109, 1, 'produto_dias_salvos', 'produtos', '4', '[]', '191.7.52.152', '2026-12-21 03:27:58'),
(110, 1, 'produto_dias_salvos', 'produtos', '3', '[1]', '191.7.52.152', '2026-12-21 03:29:11'),
(111, 1, 'produto_dias_salvos', 'produtos', '3', '[1]', '191.7.52.152', '2026-12-21 03:29:17'),
(112, 1, 'produto_dias_salvos', 'produtos', '3', '[1]', '191.7.52.152', '2026-12-21 03:29:49'),
(113, 1, 'produto_dias_salvos', 'produtos', '3', '[1]', '191.7.52.152', '2026-12-21 03:30:04'),
(114, 1, 'produto_dias_salvos', 'produtos', '3', '[1]', '191.7.52.152', '2026-12-21 03:30:05'),
(115, 1, 'mesa_token_renovado', 'mesas', '1', NULL, '191.7.52.152', '2026-12-21 03:31:10'),
(116, 1, 'mesa_token_renovado', 'mesas', '1', NULL, '191.7.52.152', '2026-12-21 03:31:11'),
(117, 1, 'mesa_token_renovado', 'mesas', '2', NULL, '191.7.52.152', '2026-12-21 03:31:12'),
(118, 1, 'produto_excluido', 'produtos', '5', NULL, '191.7.52.152', '2026-12-21 03:45:21'),
(119, 1, 'produto_excluido', 'produtos', '3', NULL, '191.7.52.152', '2026-12-21 03:45:23'),
(120, 1, 'produto_excluido', 'produtos', '2', NULL, '191.7.52.152', '2026-12-21 03:45:23'),
(121, 1, 'produto_excluido', 'produtos', '1', NULL, '191.7.52.152', '2026-12-21 03:45:24'),
(122, 1, 'produto_excluido', 'produtos', '4', NULL, '191.7.52.152', '2026-12-21 03:45:24'),
(123, 1, 'produto_excluido', 'produtos', '6', NULL, '191.7.52.152', '2026-12-21 03:45:24'),
(124, 1, 'produto_excluido', 'produtos', '6', NULL, '191.7.52.152', '2026-12-21 03:45:24'),
(125, 1, 'caixa_fechado', 'caixas', '1', 'Esperado:100 Contado:200', '191.7.52.152', '2026-12-21 03:47:09'),
(126, 1, 'caixa_aberto', 'caixas', '2', 'Inicial: 100', '191.7.52.152', '2026-12-21 03:51:00'),
(127, 1, 'caixa_fechado', 'caixas', '2', 'Esperado:100 Contado:200', '191.7.52.152', '2026-12-21 03:51:17'),
(128, 1, 'estoque_salvo', 'estoque', '6', 'arroz', '191.7.52.152', '2026-12-21 03:52:12'),
(129, 1, 'estoque_salvo', 'estoque', '7', 'arroz', '191.7.52.152', '2026-12-21 03:52:12'),
(130, 1, 'estoque_salvo', 'estoque', '8', 'arroz', '191.7.52.152', '2026-12-21 03:52:45'),
(131, NULL, 'pedido_criado', 'pedidos', '35', 'Mesa 10 - PED-153803-FF3D', '2804:7f7:e03e:20ef:7559:9539:f7b1:d8b0', '2026-12-25 18:38:03'),
(132, 1, 'cozinha_status_em_preparacao', 'grupos_operacionais', '3', NULL, '2804:7f7:e03e:20ef:459b:d959:eeb5:84e5', '2026-12-25 18:38:29'),
(133, 1, 'cozinha_status_em_preparacao', 'grupos_operacionais', '4', NULL, '2804:7f7:e03e:20ef:459b:d959:eeb5:84e5', '2026-12-25 18:38:30'),
(134, 1, 'cozinha_status_em_preparacao', 'grupos_operacionais', '2', NULL, '2804:7f7:e03e:20ef:459b:d959:eeb5:84e5', '2026-12-25 18:38:32'),
(135, 1, 'cozinha_status_em_preparacao', 'grupos_operacionais', '11', NULL, '2804:7f7:e03e:20ef:459b:d959:eeb5:84e5', '2026-12-25 18:38:34'),
(136, 1, 'logout', 'usuarios', '1', NULL, '2804:7f7:e03e:20ef:459b:d959:eeb5:84e5', '2026-12-25 18:38:45'),
(137, 1, 'login_ok', 'usuarios', '1', NULL, '2804:7f7:e03e:20ef:459b:d959:eeb5:84e5', '2026-12-25 18:39:04'),
(138, 1, 'pagamento_registrado', 'comandas', '29', 'pix 19.9', '2804:7f7:e03e:20ef:459b:d959:eeb5:84e5', '2026-12-25 18:42:01'),
(139, 1, 'comanda_encerrada', 'comandas', '29', 'Mesa 10', '2804:7f7:e03e:20ef:459b:d959:eeb5:84e5', '2026-12-25 18:42:09'),
(140, 1, 'caixa_aberto', 'caixas', '3', 'Inicial: 100', '2804:7f7:e03e:20ef:459b:d959:eeb5:84e5', '2026-12-25 18:42:25'),
(141, 1, 'cozinha_status_pronto', 'grupos_operacionais', '2', NULL, '2804:7f7:e03e:20ef:459b:d959:eeb5:84e5', '2026-12-25 18:42:39'),
(142, 1, 'cozinha_status_pronto', 'grupos_operacionais', '3', NULL, '2804:7f7:e03e:20ef:459b:d959:eeb5:84e5', '2026-12-25 18:42:40'),
(143, 1, 'cozinha_status_pronto', 'grupos_operacionais', '4', NULL, '2804:7f7:e03e:20ef:459b:d959:eeb5:84e5', '2026-12-25 18:42:50'),
(144, 1, 'cozinha_status_pronto', 'grupos_operacionais', '10', NULL, '2804:7f7:e03e:20ef:459b:d959:eeb5:84e5', '2026-12-25 18:42:52'),
(145, 1, 'cozinha_status_pronto', 'grupos_operacionais', '11', NULL, '2804:7f7:e03e:20ef:459b:d959:eeb5:84e5', '2026-12-25 18:42:53'),
(146, 1, 'caixa_fechado', 'caixas', '3', 'Contado:100', '2804:7f7:e03e:20ef:459b:d959:eeb5:84e5', '2026-12-25 18:43:23'),
(147, 1, 'login_ok', 'usuarios', '1', NULL, '2804:7f7:e03e:20ef:459b:d959:eeb5:84e5', '2026-12-25 19:04:39'),
(148, 1, 'produto_esgotado_cozinha', 'produtos', '13', 'Assado De Panela - acabou', '2804:7f7:e03e:20ef:459b:d959:eeb5:84e5', '2026-12-25 19:09:56'),
(149, 1, 'login_ok', 'usuarios', '1', NULL, '2804:7f7:e03e:20ef:459b:d959:eeb5:84e5', '2026-12-25 19:21:03'),
(150, 1, 'desativar_mesa', 'mesas', '1', 'Mesa desativada por possuir histórico de comandas', '2804:7f7:e03e:20ef:459b:d959:eeb5:84e5', '2026-12-25 19:21:35'),
(151, 1, 'desativar_mesa', 'mesas', '2', 'Mesa desativada por possuir histórico de comandas', '2804:7f7:e03e:20ef:459b:d959:eeb5:84e5', '2026-12-25 19:21:43'),
(152, 1, 'excluir_mesa', 'mesas', '3', 'Exclusão via painel admin', '2804:7f7:e03e:20ef:459b:d959:eeb5:84e5', '2026-12-25 19:21:51'),
(153, 1, 'mesa_token_renovado', 'mesas', '1', NULL, '2804:7f7:e03e:20ef:459b:d959:eeb5:84e5', '2026-12-25 19:21:58'),
(154, 1, 'mesa_token_renovado', 'mesas', '1', NULL, '2804:7f7:e03e:20ef:459b:d959:eeb5:84e5', '2026-12-25 19:21:59'),
(155, 1, 'mesa_token_renovado', 'mesas', '1', NULL, '2804:7f7:e03e:20ef:459b:d959:eeb5:84e5', '2026-12-25 19:22:00'),
(156, 1, 'desativar_mesa', 'mesas', '1', 'Mesa desativada por possuir histórico de comandas', '2804:7f7:e03e:20ef:459b:d959:eeb5:84e5', '2026-12-25 19:22:03'),
(157, 1, 'desativar_mesa', 'mesas', '2', 'Mesa desativada por possuir histórico de comandas', '2804:7f7:e03e:20ef:459b:d959:eeb5:84e5', '2026-12-25 19:22:10'),
(158, 1, 'mesa_token_renovado', 'mesas', '1', NULL, '2804:7f7:e03e:20ef:459b:d959:eeb5:84e5', '2026-12-25 19:22:21'),
(159, 1, 'desativar_mesa', 'mesas', '1', 'Mesa desativada por possuir histórico de comandas', '2804:7f7:e03e:20ef:459b:d959:eeb5:84e5', '2026-12-25 19:36:06'),
(160, 1, 'mesa_token_renovado', 'mesas', '1', NULL, '2804:7f7:e03e:20ef:459b:d959:eeb5:84e5', '2026-12-25 19:36:22'),
(161, 1, 'mesa_salva', 'mesas', '4', NULL, '2804:7f7:e03e:20ef:459b:d959:eeb5:84e5', '2026-12-25 19:36:24'),
(162, 1, 'mesa_token_renovado', 'mesas', '1', NULL, '2804:7f7:e03e:20ef:459b:d959:eeb5:84e5', '2026-12-25 19:36:33'),
(163, 1, 'mesa_token_renovado', 'mesas', '2', NULL, '2804:7f7:e03e:20ef:459b:d959:eeb5:84e5', '2026-12-25 19:36:38'),
(164, 1, 'excluir_mesa', 'mesas', '4', 'Exclusão via painel admin', '2804:7f7:e03e:20ef:459b:d959:eeb5:84e5', '2026-12-25 19:43:16'),
(165, 1, 'desativar_mesa', 'mesas', '2', 'Mesa desativada por possuir histórico de comandas', '2804:7f7:e03e:20ef:459b:d959:eeb5:84e5', '2026-12-25 19:43:23'),
(166, 1, 'mesa_salva', 'mesas', '5', '33', '2804:7f7:e03e:20ef:459b:d959:eeb5:84e5', '2026-12-25 19:45:32'),
(167, 1, 'logout', 'usuarios', '1', NULL, '2804:7f7:e03e:20ef:459b:d959:eeb5:84e5', '2026-12-25 19:54:13'),
(168, 1, 'login_ok', 'usuarios', '1', NULL, '2804:7f7:e03e:20ef:459b:d959:eeb5:84e5', '2026-12-25 19:54:31'),
(169, 1, 'categoria_salva', 'categorias', '0', NULL, '2804:7f7:e03e:20ef:459b:d959:eeb5:84e5', '2026-12-25 19:55:46'),
(170, 1, 'excluir_categoria', 'categorias', '3', 'Exclusão via painel admin', '2804:7f7:e03e:20ef:459b:d959:eeb5:84e5', '2026-12-25 19:55:52'),
(171, 1, 'excluir_categoria', 'categorias', '5', 'Exclusão via painel admin', '2804:7f7:e03e:20ef:459b:d959:eeb5:84e5', '2026-12-25 19:56:01'),
(172, 1, 'excluir_categoria', 'categorias', '4', 'Exclusão via painel admin', '2804:7f7:e03e:20ef:459b:d959:eeb5:84e5', '2026-12-25 19:56:15'),
(173, 1, 'produto_reativado_cozinha', 'produtos', '13', 'Assado De Panela - Reativado pela cozinha', '2804:7f7:e03e:20ef:459b:d959:eeb5:84e5', '2026-12-25 19:56:46'),
(174, 1, 'produto_dias_salvos', 'produtos', '8', '[5]', '2804:7f7:e03e:20ef:459b:d959:eeb5:84e5', '2026-12-25 19:57:55'),
(175, 1, 'produto_dias_salvos', 'produtos', '12', '[5]', '2804:7f7:e03e:20ef:459b:d959:eeb5:84e5', '2026-12-25 19:57:56'),
(176, 1, 'produto_dias_salvos', 'produtos', '12', '[5]', '2804:7f7:e03e:20ef:459b:d959:eeb5:84e5', '2026-12-25 19:57:57'),
(177, 1, 'produto_dias_salvos', 'produtos', '13', '[5]', '2804:7f7:e03e:20ef:459b:d959:eeb5:84e5', '2026-12-25 19:57:59'),
(178, 1, 'produto_dias_salvos', 'produtos', '13', '[5]', '2804:7f7:e03e:20ef:459b:d959:eeb5:84e5', '2026-12-25 19:58:00'),
(179, 1, 'produto_dias_salvos', 'produtos', '12', '[5]', '2804:7f7:e03e:20ef:459b:d959:eeb5:84e5', '2026-12-25 19:58:02'),
(180, 1, 'produto_esgotado_cozinha', 'produtos', '13', 'Assado De Panela - Esgotado na cozinha', '2804:7f7:e03e:20ef:459b:d959:eeb5:84e5', '2026-12-25 19:59:02'),
(181, 1, 'produto_salvo', 'produtos', '14', NULL, '2804:7f7:e03e:20ef:459b:d959:eeb5:84e5', '2026-12-25 20:00:22'),
(182, 1, 'produto_salvo', 'produtos', '15', NULL, '2804:7f7:e03e:20ef:459b:d959:eeb5:84e5', '2026-12-25 20:00:23'),
(183, 1, 'produto_excluido', 'produtos', '14', 'Exclusão via painel admin', '2804:7f7:e03e:20ef:459b:d959:eeb5:84e5', '2026-12-25 20:00:31'),
(184, 1, 'produto_excluido', 'produtos', '15', 'Exclusão via painel admin', '2804:7f7:e03e:20ef:459b:d959:eeb5:84e5', '2026-12-25 20:00:36');

-- --------------------------------------------------------

--
-- Estrutura para tabela `mesas`
--

CREATE TABLE `mesas` (
  `id` int(10) UNSIGNED NOT NULL,
  `numero` varchar(20) NOT NULL,
  `identificacao` varchar(100) DEFAULT NULL,
  `token` varchar(128) NOT NULL,
  `ativa` tinyint(1) NOT NULL DEFAULT 1,
  `status` enum('livre','em_preparacao','aguardando_pagamento') NOT NULL DEFAULT 'livre',
  `criada_em` datetime NOT NULL DEFAULT current_timestamp(),
  `token_renovado_em` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `mesas`
--

INSERT INTO `mesas` (`id`, `numero`, `identificacao`, `token`, `ativa`, `status`, `criada_em`, `token_renovado_em`) VALUES
(1, '10', 'frente', '2681594ff5a7526ed046b4eaf5523314', 0, 'livre', '2026-12-21 00:03:27', '2026-12-25 19:36:33'),
(2, '23', 'frente', 'b589c0bdeda88b6c3b3f835968af3127', 0, 'livre', '2026-12-21 01:20:35', '2026-12-25 19:36:38'),
(5, '33', 'Meio Salao', '854cc1f585bf539f09392737757a71ae', 1, 'livre', '2026-12-25 19:45:32', '2026-12-25 19:45:32');

-- --------------------------------------------------------

--
-- Estrutura para tabela `movimentacoes_caixa`
--

CREATE TABLE `movimentacoes_caixa` (
  `id` int(10) UNSIGNED NOT NULL,
  `caixa_id` int(10) UNSIGNED NOT NULL,
  `usuario_id` int(10) UNSIGNED NOT NULL,
  `tipo` enum('sangria','reforco') NOT NULL,
  `valor` decimal(10,2) NOT NULL,
  `motivo` varchar(255) NOT NULL,
  `criado_em` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `movimentacoes_estoque`
--

CREATE TABLE `movimentacoes_estoque` (
  `id` int(10) UNSIGNED NOT NULL,
  `estoque_id` int(10) UNSIGNED NOT NULL,
  `pedido_id` int(10) UNSIGNED DEFAULT NULL,
  `usuario_id` int(10) UNSIGNED DEFAULT NULL,
  `tipo` enum('entrada','saida_venda','saida_manual','ajuste') NOT NULL,
  `quantidade` decimal(12,3) NOT NULL,
  `motivo` varchar(255) DEFAULT NULL,
  `criado_em` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `pagamentos`
--

CREATE TABLE `pagamentos` (
  `id` int(10) UNSIGNED NOT NULL,
  `comanda_id` int(10) UNSIGNED NOT NULL,
  `caixa_id` int(10) UNSIGNED DEFAULT NULL,
  `usuario_id` int(10) UNSIGNED NOT NULL,
  `forma_pagamento` enum('dinheiro','pix','debito','credito','outros') NOT NULL,
  `valor` decimal(10,2) NOT NULL,
  `troco` decimal(10,2) NOT NULL DEFAULT 0.00,
  `pago_em` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `pagamentos`
--

INSERT INTO `pagamentos` (`id`, `comanda_id`, `caixa_id`, `usuario_id`, `forma_pagamento`, `valor`, `troco`, `pago_em`) VALUES
(1, 1, 1, 3, 'pix', 19.00, 0.00, '2026-12-21 00:35:45'),
(2, 1, 1, 3, 'pix', 38.00, 0.00, '2026-12-21 00:37:12'),
(3, 2, 1, 1, 'pix', 19.00, 0.00, '2026-12-21 02:07:59'),
(4, 3, 1, 1, 'pix', 102.99, 0.00, '2026-12-21 03:09:56'),
(5, 4, 1, 1, 'pix', 19.00, 0.00, '2026-12-21 03:10:07'),
(6, 29, NULL, 1, 'pix', 19.90, 0.00, '2026-12-25 18:42:01');

-- --------------------------------------------------------

--
-- Estrutura para tabela `pedidos`
--

CREATE TABLE `pedidos` (
  `id` int(10) UNSIGNED NOT NULL,
  `comanda_id` int(10) UNSIGNED NOT NULL,
  `mesa_id` int(10) UNSIGNED NOT NULL,
  `numero_pedido` varchar(32) NOT NULL,
  `origem` enum('cliente','caixa') NOT NULL DEFAULT 'cliente',
  `status` enum('recebido','em_preparacao','pronto','cancelado') NOT NULL DEFAULT 'recebido',
  `usuario_lancamento_id` int(10) UNSIGNED DEFAULT NULL,
  `observacao_geral` varchar(255) DEFAULT NULL,
  `total_pedido` decimal(10,2) NOT NULL DEFAULT 0.00,
  `criado_em` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `pedidos`
--

INSERT INTO `pedidos` (`id`, `comanda_id`, `mesa_id`, `numero_pedido`, `origem`, `status`, `usuario_lancamento_id`, `observacao_geral`, `total_pedido`, `criado_em`) VALUES
(1, 1, 1, 'PED-212843-8982', 'cliente', 'recebido', NULL, '', 19.00, '2026-12-21 00:28:43'),
(2, 1, 1, 'PED-213601-8A11', 'caixa', 'recebido', 3, NULL, 19.00, '2026-12-21 00:36:01'),
(3, 1, 1, 'PED-213706-5DB9', 'caixa', 'recebido', 3, NULL, 19.00, '2026-12-21 00:37:06'),
(4, 2, 2, 'PED-230209-57B1', 'cliente', 'recebido', NULL, '', 19.00, '2026-12-21 02:02:09'),
(5, 3, 1, 'PED-232051-A2ED', 'cliente', 'recebido', NULL, '', 7.99, '2026-12-21 02:20:51'),
(6, 3, 1, 'PED-232138-89D7', 'cliente', 'recebido', NULL, '', 19.00, '2026-12-21 02:21:38'),
(7, 3, 1, 'PED-232253-E632', 'cliente', 'recebido', NULL, '', 19.00, '2026-12-21 02:22:53'),
(8, 3, 1, 'PED-232327-A4B3', 'cliente', 'recebido', NULL, '', 19.00, '2026-12-21 02:23:27'),
(9, 4, 2, 'PED-234507-B3C9', 'cliente', 'recebido', NULL, '', 19.00, '2026-12-21 02:45:07'),
(10, 3, 1, 'PED-234615-C2D1', 'cliente', 'recebido', NULL, '', 38.00, '2026-12-21 02:46:15'),
(35, 29, 1, 'PED-153803-FF3D', 'cliente', 'recebido', NULL, NULL, 19.90, '2026-12-25 18:38:03');

-- --------------------------------------------------------

--
-- Estrutura para tabela `pedido_grupos_preparo`
--

CREATE TABLE `pedido_grupos_preparo` (
  `id` int(10) UNSIGNED NOT NULL,
  `pedido_id` int(10) UNSIGNED NOT NULL,
  `tipo_grupo` enum('bebida_imediata','cozinha') NOT NULL DEFAULT 'cozinha',
  `rotulo` varchar(60) NOT NULL DEFAULT 'Cozinha',
  `status` enum('recebido','em_preparacao','pronto','cancelado') NOT NULL DEFAULT 'recebido',
  `recebido_em` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `pedido_item_adicionais`
--

CREATE TABLE `pedido_item_adicionais` (
  `id` int(10) UNSIGNED NOT NULL,
  `pedido_item_id` int(10) UNSIGNED NOT NULL,
  `adicional_id` int(10) UNSIGNED DEFAULT NULL,
  `nome_historico` varchar(120) NOT NULL,
  `preco_historico` decimal(10,2) NOT NULL DEFAULT 0.00,
  `quantidade` int(10) UNSIGNED NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `pedido_itens`
--

CREATE TABLE `pedido_itens` (
  `id` int(10) UNSIGNED NOT NULL,
  `pedido_id` int(10) UNSIGNED NOT NULL,
  `grupo_operacional_id` int(10) UNSIGNED NOT NULL,
  `grupo_preparo_id` int(10) UNSIGNED DEFAULT NULL,
  `produto_id` int(10) UNSIGNED DEFAULT NULL,
  `variacao_id` int(10) UNSIGNED DEFAULT NULL,
  `nome_historico` varchar(160) NOT NULL,
  `variacao_historico` varchar(120) DEFAULT NULL,
  `eh_bebida` tinyint(1) NOT NULL DEFAULT 0,
  `tipo_atendimento` enum('com_preparo','sem_preparo') NOT NULL DEFAULT 'com_preparo',
  `modalidade_entrega` enum('normal','entrega_imediata','entregar_junto') NOT NULL DEFAULT 'normal',
  `quantidade` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `preco_unitario` decimal(10,2) NOT NULL DEFAULT 0.00,
  `subtotal` decimal(10,2) NOT NULL DEFAULT 0.00,
  `observacao` varchar(255) DEFAULT NULL,
  `status_item` enum('recebido','em_preparacao','pronto') NOT NULL DEFAULT 'recebido'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `pedido_itens`
--

INSERT INTO `pedido_itens` (`id`, `pedido_id`, `grupo_operacional_id`, `grupo_preparo_id`, `produto_id`, `variacao_id`, `nome_historico`, `variacao_historico`, `eh_bebida`, `tipo_atendimento`, `modalidade_entrega`, `quantidade`, `preco_unitario`, `subtotal`, `observacao`, `status_item`) VALUES
(1, 1, 1, NULL, NULL, NULL, 'FRANGO GRELHADO', NULL, 0, 'com_preparo', 'normal', 1, 19.00, 19.00, 'Arroz e macarrão', 'pronto'),
(2, 2, 2, NULL, NULL, NULL, 'COZIDO DE BOI', NULL, 0, 'com_preparo', 'normal', 1, 19.00, 19.00, '', 'pronto'),
(3, 3, 3, NULL, NULL, NULL, 'COZIDO DE BOI', NULL, 0, 'com_preparo', 'normal', 1, 19.00, 19.00, '', 'pronto'),
(4, 4, 4, NULL, NULL, NULL, 'COZIDO DE BOI', NULL, 0, 'com_preparo', 'normal', 1, 19.00, 19.00, 'Arroz feijão macarrão', 'pronto'),
(5, 5, 5, NULL, NULL, NULL, 'acelora', NULL, 1, 'com_preparo', 'entrega_imediata', 1, 7.99, 7.99, 'Arroz e macarrão', 'pronto'),
(6, 6, 6, NULL, NULL, NULL, 'COZIDO DE BOI', NULL, 0, 'com_preparo', 'normal', 1, 19.00, 19.00, 'Baiao e macarrão', 'pronto'),
(7, 7, 7, NULL, NULL, NULL, 'FIGADO ACEBOLADO', NULL, 0, 'com_preparo', 'normal', 1, 19.00, 19.00, 'Arroz e macarrão', 'pronto'),
(8, 8, 8, NULL, NULL, NULL, 'FRANGO GRELHADO', NULL, 0, 'com_preparo', 'normal', 1, 19.00, 19.00, 'Baião e macarrão', 'pronto'),
(9, 9, 9, NULL, NULL, NULL, 'COZIDO DE BOI', NULL, 0, 'com_preparo', 'normal', 1, 19.00, 19.00, 'Arroz e macarrão', 'pronto'),
(10, 10, 10, NULL, NULL, NULL, 'MISTO ( FRANGO , LINGUIÇA )', NULL, 0, 'com_preparo', 'normal', 2, 19.00, 38.00, 'Arroz feijão macarrão', 'pronto'),
(35, 35, 11, NULL, 13, NULL, 'Assado De Panela', NULL, 0, 'com_preparo', 'normal', 1, 19.90, 19.90, 'Arroz e macarrão', 'pronto');

-- --------------------------------------------------------

--
-- Estrutura para tabela `produtos`
--

CREATE TABLE `produtos` (
  `id` int(10) UNSIGNED NOT NULL,
  `categoria_id` int(10) UNSIGNED NOT NULL,
  `codigo_interno` varchar(40) DEFAULT NULL,
  `nome` varchar(140) NOT NULL,
  `descricao` text DEFAULT NULL,
  `imagem_url` text DEFAULT NULL,
  `imagem_blob` longblob DEFAULT NULL,
  `imagem_mime` varchar(60) DEFAULT NULL,
  `preco` decimal(10,2) NOT NULL DEFAULT 0.00,
  `preco_promocional` decimal(10,2) DEFAULT NULL,
  `em_promocao` tinyint(1) NOT NULL DEFAULT 0,
  `destaque` tinyint(1) NOT NULL DEFAULT 0,
  `disponivel` tinyint(1) NOT NULL DEFAULT 1,
  `motivo_indisponivel` varchar(180) DEFAULT NULL,
  `tempo_preparo_min` int(10) UNSIGNED NOT NULL DEFAULT 15,
  `tipo_atendimento` enum('com_preparo','sem_preparo') NOT NULL DEFAULT 'com_preparo',
  `eh_bebida` tinyint(1) NOT NULL DEFAULT 0,
  `controlar_estoque` tinyint(1) NOT NULL DEFAULT 0,
  `ordem` int(11) NOT NULL DEFAULT 0,
  `criado_em` datetime NOT NULL DEFAULT current_timestamp(),
  `atualizado_em` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `produtos`
--

INSERT INTO `produtos` (`id`, `categoria_id`, `codigo_interno`, `nome`, `descricao`, `imagem_url`, `imagem_blob`, `imagem_mime`, `preco`, `preco_promocional`, `em_promocao`, `destaque`, `disponivel`, `motivo_indisponivel`, `tempo_preparo_min`, `tipo_atendimento`, `eh_bebida`, `controlar_estoque`, `ordem`, `criado_em`, `atualizado_em`) VALUES
(7, 1, NULL, 'mistao ( frango linguiça )', NULL, NULL, NULL, NULL, 19.90, NULL, 0, 0, 1, NULL, 15, 'com_preparo', 0, 0, 0, '2026-12-25 17:57:20', '2026-12-25 17:57:20'),
(8, 1, NULL, 'FIGADO ACEBOLADO', NULL, NULL, NULL, NULL, 19.90, NULL, 0, 0, 1, NULL, 15, 'com_preparo', 0, 0, 0, '2026-12-25 17:57:50', '2026-12-25 17:57:50'),
(12, 1, NULL, 'Cozido De Boi', NULL, NULL, NULL, NULL, 19.90, NULL, 0, 0, 1, NULL, 15, 'com_preparo', 0, 0, 0, '2026-12-25 18:01:54', '2026-12-25 18:01:54'),
(13, 1, NULL, 'Assado De Panela', NULL, NULL, NULL, NULL, 19.90, NULL, 0, 0, 0, NULL, 15, 'com_preparo', 0, 0, 0, '2026-12-25 18:02:31', '2026-12-25 19:59:02');

-- --------------------------------------------------------

--
-- Estrutura para tabela `produto_dias_semana`
--

CREATE TABLE `produto_dias_semana` (
  `id` int(10) UNSIGNED NOT NULL,
  `produto_id` int(10) UNSIGNED NOT NULL,
  `dia_semana` tinyint(3) UNSIGNED NOT NULL COMMENT '0=Dom,1=Seg,2=Ter,3=Qua,4=Qui,5=Sex,6=Sab'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `produto_dias_semana`
--

INSERT INTO `produto_dias_semana` (`id`, `produto_id`, `dia_semana`) VALUES
(26, 7, 1),
(27, 7, 2),
(28, 7, 3),
(29, 7, 4),
(30, 7, 5),
(37, 8, 5),
(42, 12, 5),
(41, 13, 5);

-- --------------------------------------------------------

--
-- Estrutura para tabela `produto_grupos_adicionais`
--

CREATE TABLE `produto_grupos_adicionais` (
  `id` int(10) UNSIGNED NOT NULL,
  `produto_id` int(10) UNSIGNED NOT NULL,
  `grupo_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `produto_insumos`
--

CREATE TABLE `produto_insumos` (
  `id` int(10) UNSIGNED NOT NULL,
  `produto_id` int(10) UNSIGNED NOT NULL,
  `estoque_id` int(10) UNSIGNED NOT NULL,
  `quantidade_consumida` decimal(12,3) NOT NULL DEFAULT 1.000
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `produto_variacoes`
--

CREATE TABLE `produto_variacoes` (
  `id` int(11) NOT NULL,
  `produto_id` int(11) NOT NULL,
  `nome` varchar(80) NOT NULL,
  `preco_adicional` decimal(10,2) NOT NULL DEFAULT 0.00,
  `ativo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(10) UNSIGNED NOT NULL,
  `nome` varchar(120) NOT NULL,
  `login` varchar(60) NOT NULL,
  `senha_hash` varchar(255) DEFAULT NULL,
  `perfil` enum('admin','caixa','cozinha') NOT NULL,
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  `primeiro_acesso` tinyint(1) NOT NULL DEFAULT 1,
  `tentativas_falhas` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `bloqueado_ate` datetime DEFAULT NULL,
  `ultimo_acesso` datetime DEFAULT NULL,
  `criado_em` datetime NOT NULL DEFAULT current_timestamp(),
  `atualizado_em` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `usuarios`
--

INSERT INTO `usuarios` (`id`, `nome`, `login`, `senha_hash`, `perfil`, `ativo`, `primeiro_acesso`, `tentativas_falhas`, `bloqueado_ate`, `ultimo_acesso`, `criado_em`, `atualizado_em`) VALUES
(1, 'Administrador Principal', 'admin', '$2y$10$GhmvTNjfs7WTyfMPkP0EfuN7LH7oA4Mw3bSVW27kvKqByRT3HGERy', 'admin', 1, 0, 0, NULL, '2026-12-25 19:54:31', '2026-12-20 20:57:57', '2026-12-25 19:54:31'),
(2, 'lya', 'lya', '$2y$10$0Nw33HD5J2B6k90wqB3Xz.S.AdwqKd5QA66HQO8V1VrmR3cybTh5e', 'cozinha', 1, 0, 0, NULL, '2026-12-21 02:41:18', '2026-12-21 00:27:39', '2026-12-21 02:41:18'),
(3, 'vitoria', 'vitoria', '$2y$10$rLZ7dwF7CfgOKbhtShf3kOH2GGNcV9AhizgJJaD8ymxge.xfKY.lu', 'caixa', 1, 0, 0, NULL, '2026-12-21 02:10:33', '2026-12-21 00:31:39', '2026-12-21 02:10:33');

-- --------------------------------------------------------

--
-- Estrutura para tabela `variacoes_produtos`
--

CREATE TABLE `variacoes_produtos` (
  `id` int(10) UNSIGNED NOT NULL,
  `produto_id` int(10) UNSIGNED NOT NULL,
  `tipo` varchar(60) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `preco_extra` decimal(10,2) NOT NULL DEFAULT 0.00,
  `disponivel` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `adicionais`
--
ALTER TABLE `adicionais`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `auditoria_logs`
--
ALTER TABLE `auditoria_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_aud_entidade` (`entidade`,`entidade_id`);

--
-- Índices de tabela `caixas`
--
ALTER TABLE `caixas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_caixas_status` (`status`,`aberto_em`),
  ADD KEY `fk_caixas_usr_ab` (`usuario_abertura_id`),
  ADD KEY `fk_caixas_usr_fe` (`usuario_fechamento_id`);

--
-- Índices de tabela `caixa_movimentacoes`
--
ALTER TABLE `caixa_movimentacoes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_cm_turno` (`turno_id`);

--
-- Índices de tabela `caixa_turnos`
--
ALTER TABLE `caixa_turnos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_ct_status` (`status`),
  ADD KEY `fk_ct_operador` (`operador_id`);

--
-- Índices de tabela `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_categorias_ordem` (`ativo`,`ordem`);

--
-- Índices de tabela `comandas`
--
ALTER TABLE `comandas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `codigo` (`codigo`),
  ADD UNIQUE KEY `mesa_aberta_chave` (`mesa_aberta_chave`),
  ADD KEY `idx_comandas_mesa_status` (`mesa_id`,`status`),
  ADD KEY `fk_comandas_desc_usr` (`desconto_usuario_id`),
  ADD KEY `fk_comandas_enc_usr` (`encerrada_por_id`);

--
-- Índices de tabela `comanda_pagamentos`
--
ALTER TABLE `comanda_pagamentos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_cp_cmd` (`comanda_id`);

--
-- Índices de tabela `combos`
--
ALTER TABLE `combos`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `combo_produtos`
--
ALTER TABLE `combo_produtos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_cp_combo` (`combo_id`),
  ADD KEY `fk_cp_prod` (`produto_id`);

--
-- Índices de tabela `configuracoes`
--
ALTER TABLE `configuracoes`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `estoque`
--
ALTER TABLE `estoque`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `grupos_adicionais`
--
ALTER TABLE `grupos_adicionais`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `grupos_operacionais`
--
ALTER TABLE `grupos_operacionais`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_go_status` (`status`,`tipo_grupo`,`recebido_em`),
  ADD KEY `idx_go_comanda` (`comanda_id`,`status`),
  ADD KEY `fk_go_pedido` (`pedido_id`),
  ADD KEY `fk_go_mesa` (`mesa_id`),
  ADD KEY `fk_go_usr` (`atualizado_por_id`);

--
-- Índices de tabela `grupo_adicional_opcoes`
--
ALTER TABLE `grupo_adicional_opcoes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_grupo_adicional` (`grupo_id`,`adicional_id`),
  ADD KEY `fk_gao_adic` (`adicional_id`);

--
-- Índices de tabela `logs_auditoria`
--
ALTER TABLE `logs_auditoria`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_logs_data` (`criado_em`),
  ADD KEY `fk_logs_usr` (`usuario_id`);

--
-- Índices de tabela `mesas`
--
ALTER TABLE `mesas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `numero` (`numero`),
  ADD UNIQUE KEY `token` (`token`);

--
-- Índices de tabela `movimentacoes_caixa`
--
ALTER TABLE `movimentacoes_caixa`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_mc_caixa` (`caixa_id`,`tipo`),
  ADD KEY `fk_mc_usr` (`usuario_id`);

--
-- Índices de tabela `movimentacoes_estoque`
--
ALTER TABLE `movimentacoes_estoque`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_me_est` (`estoque_id`,`criado_em`),
  ADD KEY `fk_me_ped` (`pedido_id`);

--
-- Índices de tabela `pagamentos`
--
ALTER TABLE `pagamentos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_pag_comanda` (`comanda_id`),
  ADD KEY `idx_pag_caixa` (`caixa_id`,`forma_pagamento`),
  ADD KEY `fk_pag_usr` (`usuario_id`);

--
-- Índices de tabela `pedidos`
--
ALTER TABLE `pedidos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `numero_pedido` (`numero_pedido`),
  ADD KEY `idx_pedidos_comanda` (`comanda_id`,`criado_em`),
  ADD KEY `idx_pedidos_mesa` (`mesa_id`,`criado_em`),
  ADD KEY `fk_pedidos_usr` (`usuario_lancamento_id`);

--
-- Índices de tabela `pedido_grupos_preparo`
--
ALTER TABLE `pedido_grupos_preparo`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_pgp_pedido_status` (`pedido_id`,`status`);

--
-- Índices de tabela `pedido_item_adicionais`
--
ALTER TABLE `pedido_item_adicionais`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_pia_item` (`pedido_item_id`),
  ADD KEY `fk_pia_adic` (`adicional_id`);

--
-- Índices de tabela `pedido_itens`
--
ALTER TABLE `pedido_itens`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_pi_pedido` (`pedido_id`),
  ADD KEY `idx_pi_grupo` (`grupo_operacional_id`),
  ADD KEY `fk_pi_prod` (`produto_id`);

--
-- Índices de tabela `produtos`
--
ALTER TABLE `produtos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_produtos_cat` (`categoria_id`,`disponivel`,`ordem`);

--
-- Índices de tabela `produto_dias_semana`
--
ALTER TABLE `produto_dias_semana`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_produto_dia` (`produto_id`,`dia_semana`),
  ADD KEY `idx_dia_produto` (`dia_semana`,`produto_id`);

--
-- Índices de tabela `produto_grupos_adicionais`
--
ALTER TABLE `produto_grupos_adicionais`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_prod_grupo` (`produto_id`,`grupo_id`),
  ADD KEY `fk_pga_grupo` (`grupo_id`);

--
-- Índices de tabela `produto_insumos`
--
ALTER TABLE `produto_insumos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_prod_insumo` (`produto_id`,`estoque_id`),
  ADD KEY `fk_pins_est` (`estoque_id`);

--
-- Índices de tabela `produto_variacoes`
--
ALTER TABLE `produto_variacoes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_var_prod` (`produto_id`);

--
-- Índices de tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `login` (`login`),
  ADD KEY `idx_usuarios_perfil` (`perfil`,`ativo`);

--
-- Índices de tabela `variacoes_produtos`
--
ALTER TABLE `variacoes_produtos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_variacoes_prod` (`produto_id`,`disponivel`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `adicionais`
--
ALTER TABLE `adicionais`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `auditoria_logs`
--
ALTER TABLE `auditoria_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `caixas`
--
ALTER TABLE `caixas`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `caixa_movimentacoes`
--
ALTER TABLE `caixa_movimentacoes`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `caixa_turnos`
--
ALTER TABLE `caixa_turnos`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de tabela `comandas`
--
ALTER TABLE `comandas`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT de tabela `comanda_pagamentos`
--
ALTER TABLE `comanda_pagamentos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `combos`
--
ALTER TABLE `combos`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `combo_produtos`
--
ALTER TABLE `combo_produtos`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `configuracoes`
--
ALTER TABLE `configuracoes`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `estoque`
--
ALTER TABLE `estoque`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de tabela `grupos_adicionais`
--
ALTER TABLE `grupos_adicionais`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `grupos_operacionais`
--
ALTER TABLE `grupos_operacionais`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de tabela `grupo_adicional_opcoes`
--
ALTER TABLE `grupo_adicional_opcoes`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `logs_auditoria`
--
ALTER TABLE `logs_auditoria`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=185;

--
-- AUTO_INCREMENT de tabela `mesas`
--
ALTER TABLE `mesas`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `movimentacoes_caixa`
--
ALTER TABLE `movimentacoes_caixa`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `movimentacoes_estoque`
--
ALTER TABLE `movimentacoes_estoque`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `pagamentos`
--
ALTER TABLE `pagamentos`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `pedidos`
--
ALTER TABLE `pedidos`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT de tabela `pedido_grupos_preparo`
--
ALTER TABLE `pedido_grupos_preparo`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT de tabela `pedido_item_adicionais`
--
ALTER TABLE `pedido_item_adicionais`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `pedido_itens`
--
ALTER TABLE `pedido_itens`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT de tabela `produtos`
--
ALTER TABLE `produtos`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de tabela `produto_dias_semana`
--
ALTER TABLE `produto_dias_semana`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT de tabela `produto_grupos_adicionais`
--
ALTER TABLE `produto_grupos_adicionais`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `produto_insumos`
--
ALTER TABLE `produto_insumos`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `produto_variacoes`
--
ALTER TABLE `produto_variacoes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `variacoes_produtos`
--
ALTER TABLE `variacoes_produtos`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `caixas`
--
ALTER TABLE `caixas`
  ADD CONSTRAINT `fk_caixas_usr_ab` FOREIGN KEY (`usuario_abertura_id`) REFERENCES `usuarios` (`id`),
  ADD CONSTRAINT `fk_caixas_usr_fe` FOREIGN KEY (`usuario_fechamento_id`) REFERENCES `usuarios` (`id`);

--
-- Restrições para tabelas `caixa_movimentacoes`
--
ALTER TABLE `caixa_movimentacoes`
  ADD CONSTRAINT `fk_cm_turno` FOREIGN KEY (`turno_id`) REFERENCES `caixa_turnos` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `caixa_turnos`
--
ALTER TABLE `caixa_turnos`
  ADD CONSTRAINT `fk_ct_operador` FOREIGN KEY (`operador_id`) REFERENCES `usuarios` (`id`);

--
-- Restrições para tabelas `comandas`
--
ALTER TABLE `comandas`
  ADD CONSTRAINT `fk_comandas_desc_usr` FOREIGN KEY (`desconto_usuario_id`) REFERENCES `usuarios` (`id`),
  ADD CONSTRAINT `fk_comandas_enc_usr` FOREIGN KEY (`encerrada_por_id`) REFERENCES `usuarios` (`id`),
  ADD CONSTRAINT `fk_comandas_mesa` FOREIGN KEY (`mesa_id`) REFERENCES `mesas` (`id`);

--
-- Restrições para tabelas `combo_produtos`
--
ALTER TABLE `combo_produtos`
  ADD CONSTRAINT `fk_cp_combo` FOREIGN KEY (`combo_id`) REFERENCES `combos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_cp_prod` FOREIGN KEY (`produto_id`) REFERENCES `produtos` (`id`);

--
-- Restrições para tabelas `grupos_operacionais`
--
ALTER TABLE `grupos_operacionais`
  ADD CONSTRAINT `fk_go_comanda` FOREIGN KEY (`comanda_id`) REFERENCES `comandas` (`id`),
  ADD CONSTRAINT `fk_go_mesa` FOREIGN KEY (`mesa_id`) REFERENCES `mesas` (`id`),
  ADD CONSTRAINT `fk_go_pedido` FOREIGN KEY (`pedido_id`) REFERENCES `pedidos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_go_usr` FOREIGN KEY (`atualizado_por_id`) REFERENCES `usuarios` (`id`);

--
-- Restrições para tabelas `grupo_adicional_opcoes`
--
ALTER TABLE `grupo_adicional_opcoes`
  ADD CONSTRAINT `fk_gao_adic` FOREIGN KEY (`adicional_id`) REFERENCES `adicionais` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_gao_grupo` FOREIGN KEY (`grupo_id`) REFERENCES `grupos_adicionais` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `logs_auditoria`
--
ALTER TABLE `logs_auditoria`
  ADD CONSTRAINT `fk_logs_usr` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL;

--
-- Restrições para tabelas `movimentacoes_caixa`
--
ALTER TABLE `movimentacoes_caixa`
  ADD CONSTRAINT `fk_mc_caixa` FOREIGN KEY (`caixa_id`) REFERENCES `caixas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_mc_usr` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`);

--
-- Restrições para tabelas `movimentacoes_estoque`
--
ALTER TABLE `movimentacoes_estoque`
  ADD CONSTRAINT `fk_me_est` FOREIGN KEY (`estoque_id`) REFERENCES `estoque` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_me_ped` FOREIGN KEY (`pedido_id`) REFERENCES `pedidos` (`id`) ON DELETE SET NULL;

--
-- Restrições para tabelas `pagamentos`
--
ALTER TABLE `pagamentos`
  ADD CONSTRAINT `fk_pag_caixa` FOREIGN KEY (`caixa_id`) REFERENCES `caixas` (`id`),
  ADD CONSTRAINT `fk_pag_comanda` FOREIGN KEY (`comanda_id`) REFERENCES `comandas` (`id`),
  ADD CONSTRAINT `fk_pag_usr` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`);

--
-- Restrições para tabelas `pedidos`
--
ALTER TABLE `pedidos`
  ADD CONSTRAINT `fk_pedidos_comanda` FOREIGN KEY (`comanda_id`) REFERENCES `comandas` (`id`),
  ADD CONSTRAINT `fk_pedidos_mesa` FOREIGN KEY (`mesa_id`) REFERENCES `mesas` (`id`),
  ADD CONSTRAINT `fk_pedidos_usr` FOREIGN KEY (`usuario_lancamento_id`) REFERENCES `usuarios` (`id`);

--
-- Restrições para tabelas `pedido_grupos_preparo`
--
ALTER TABLE `pedido_grupos_preparo`
  ADD CONSTRAINT `fk_pgp_pedido` FOREIGN KEY (`pedido_id`) REFERENCES `pedidos` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `pedido_item_adicionais`
--
ALTER TABLE `pedido_item_adicionais`
  ADD CONSTRAINT `fk_pia_adic` FOREIGN KEY (`adicional_id`) REFERENCES `adicionais` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_pia_item` FOREIGN KEY (`pedido_item_id`) REFERENCES `pedido_itens` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `pedido_itens`
--
ALTER TABLE `pedido_itens`
  ADD CONSTRAINT `fk_pi_grupo` FOREIGN KEY (`grupo_operacional_id`) REFERENCES `grupos_operacionais` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_pi_pedido` FOREIGN KEY (`pedido_id`) REFERENCES `pedidos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_pi_prod` FOREIGN KEY (`produto_id`) REFERENCES `produtos` (`id`) ON DELETE SET NULL;

--
-- Restrições para tabelas `produtos`
--
ALTER TABLE `produtos`
  ADD CONSTRAINT `fk_produtos_cat` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`);

--
-- Restrições para tabelas `produto_dias_semana`
--
ALTER TABLE `produto_dias_semana`
  ADD CONSTRAINT `fk_pds_produto` FOREIGN KEY (`produto_id`) REFERENCES `produtos` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `produto_grupos_adicionais`
--
ALTER TABLE `produto_grupos_adicionais`
  ADD CONSTRAINT `fk_pga_grupo` FOREIGN KEY (`grupo_id`) REFERENCES `grupos_adicionais` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_pga_prod` FOREIGN KEY (`produto_id`) REFERENCES `produtos` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `produto_insumos`
--
ALTER TABLE `produto_insumos`
  ADD CONSTRAINT `fk_pins_est` FOREIGN KEY (`estoque_id`) REFERENCES `estoque` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_pins_prod` FOREIGN KEY (`produto_id`) REFERENCES `produtos` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `variacoes_produtos`
--
ALTER TABLE `variacoes_produtos`
  ADD CONSTRAINT `fk_variacoes_prod` FOREIGN KEY (`produto_id`) REFERENCES `produtos` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
