# cardapio-digital
sistema de cardapio digital
# GastroFlux OS

Sistema web em **PHP 8.3**, **MySQL/PDO** e **JavaScript** para operação de restaurantes, com portais dedicados para **Cliente (QR Code)**, **Cozinha (KDS)**, **Caixa (PDV)** e **Administração**.

## Estrutura dos Arquivos

* `index.php` — Interface principal, roteamento por `?pagina=`, estilos, impressão de QR Codes e recibos (A4 / 80 mm) e lógica de cliente/KDS/PDV/Admin.
* `api.php` — Endpoints REST/JSON (`GET`/`POST`), autenticação, validação CSRF, auditoria, exportação CSV e streaming de imagens (`BLOB`).
* `config.php` — Conexão PDO (`db()`), timezone (`America/Fortaleza`), sessão/cookies, tokens CSRF e helpers de resposta JSON.

## Portais Disponíveis

* **Acesso (`?pagina=acesso`)** — Login operacional com suporte a primeiro acesso sem senha (cadastro obrigatório de senha inicial).
* **Cliente (`?pagina=cliente&mesa=<TOKEN>`)** — Cardápio filtrado por dia da semana e disponibilidade, carrinho, seleção de entrega de bebidas (`entrega_imediata` ou `entregar_junto`) e acompanhamento da comanda.
* **Cozinha / KDS (`?pagina=cozinha`)** — Fila por chegada, alertas sonoros, controle de status (`recebido`, `em_preparacao`, `pronto`), reset visual de prontos conforme turno aberto/encerrado e aba **Cardápio / Esgotar**.
* **Caixa / PDV (`?pagina=caixa`)** — Mapa de mesas, abertura/reforço/sangria/fechamento de turno, divisão de conta, pagamentos (PIX, dinheiro, débito, crédito), troco, impressão e ações de auditoria exclusivas para `admin`.
* **Admin (`?pagina=admin`)** — Dashboard executivo (`hoje`, `7d`, `30d`), gestão de mesas e impressão de QR em lote, categorias, produtos, agenda semanal, funcionários e exportação CSV (`api.php?action=admin_relatorio_csv`).

## Instalação e Configuração

1. Envie `index.php`, `api.php` e `config.php` para o diretório da aplicação (ex.: subpasta ou `public_html` na Hostinger via FileZilla/FTP).
2. Configure as credenciais do banco em `config.php` (`DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`) e **altere a senha do banco após validar o ambiente**.
3. Garanta que as tabelas esperadas existam no MySQL (`configuracoes`, `usuarios`, `mesas`, `categorias`, `produtos`, `produto_dias_semana`, `comandas`, `pedidos`, `pedido_itens`, `grupos_operacionais`, `pagamentos`, `comanda_pagamentos`, `caixas`, `movimentacoes_caixa`, `logs_auditoria`).
4. Acesse `?pagina=acesso` e conclua o primeiro acesso do usuário `admin`.

## Segurança e Manutenção

* **CSRF e Sessões:** requisições `POST` exigem `X-CSRF-Token` / `csrf_token` válido; cookies de sessão usam `HttpOnly` e `SameSite=Lax`.
* **Auditoria:** alterações de itens, cancelamentos de pedidos/comandas, estornos e mudanças de disponibilidade registram motivo em `logs_auditoria`.
* **Resolução de `SQLSTATE[HY093]` no login:** mantenha `PDO::ATTR_EMULATE_PREPARES => true` em `config.php` (conforme versão atual), evite duplicar `case 'login_usuario'` em `api.php` e confira se `tentativas_falhas` existe em `usuarios` (o `UPDATE` possui fallback).
