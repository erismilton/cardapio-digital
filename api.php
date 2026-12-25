<?php
declare(strict_types=1);

ob_start();

require_once __DIR__ . '/config.php';

$action = (string)($_GET['action'] ?? '');
$method = strtoupper((string)($_SERVER['REQUEST_METHOD'] ?? 'GET'));

if ($action === 'imagem') {
    $tipo = (string)($_GET['tipo'] ?? 'produto');
    $id = (int)($_GET['id'] ?? 0);
    $pdo = db();
    $sql = $tipo === 'categoria'
        ? 'SELECT imagem_blob, imagem_mime FROM categorias WHERE id = ?'
        : 'SELECT imagem_blob, imagem_mime FROM produtos WHERE id = ?';
    $st = $pdo->prepare($sql);
    $st->execute([$id]);
    $row = $st->fetch();
    if (!$row || empty($row['imagem_blob']) || empty($row['imagem_mime'])) {
        while (ob_get_level() > 0) {
            ob_end_clean();
        }
        http_response_code(404);
        exit;
    }
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    header('Content-Type: ' . $row['imagem_mime']);
    header('Cache-Control: public, max-age=86400');
    echo $row['imagem_blob'];
    exit;
}

if ($action === 'admin_relatorio_csv') {
    require_role(['admin']);
    $pdo = db();
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_write_close();
    }
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="comandas_fechadas.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Codigo', 'Mesa', 'Subtotal', 'Desconto', 'Total', 'Status', 'Fechada_Em']);
    $rows = $pdo->query("
        SELECT c.codigo, m.numero AS mesa, c.subtotal, c.desconto_valor, c.total_final, c.status,
               COALESCE(c.fechada_em, c.encerrada_em, c.aberta_em) AS fechada_em
        FROM comandas c
        JOIN mesas m ON m.id = c.mesa_id
        WHERE c.status IN ('encerrada', 'fechada')
        ORDER BY c.id DESC
    ")->fetchAll();
    foreach ($rows as $r) {
        fputcsv($out, [$r['codigo'], $r['mesa'], $r['subtotal'], $r['desconto_valor'], $r['total_final'], $r['status'], $r['fechada_em']]);
    }
    fclose($out);
    exit;
}

$in = [];
if ($method !== 'GET') {
    $raw = (string)file_get_contents('php://input');
    if ($raw !== '') {
        $decoded = json_decode($raw, true);
        if (!is_array($decoded)) {
            json_err('JSON de requisição inválido', 400);
        }
        $in = $decoded;
    }

    $csrf = (string)($_SERVER['HTTP_X_CSRF_TOKEN'] ?? $in['csrf_token'] ?? '');
    $temTokenSessao = !empty($_SESSION['csrf_token']) && is_string($_SESSION['csrf_token']);
    if ($action !== 'login_usuario' || $temTokenSessao) {
        if (!verify_csrf($csrf)) {
            json_err('Sessão ou token CSRF inválido. Recarregue a página.', 419);
        }
    }
}

$pdo = db();

function registrar_auditoria(PDO $pdo, string $acao, string $entidade, string $entidadeId, string $detalhes = ''): void {
    try {
        $uid = (int)($_SESSION['user']['id'] ?? 0);
        $ip = function_exists('client_ip') ? client_ip() : ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0');
        $pdo->prepare('INSERT INTO logs_auditoria (usuario_id, acao, entidade, entidade_id, detalhes, ip, criado_em) VALUES (?, ?, ?, ?, ?, ?, NOW())')
            ->execute([$uid ?: null, $acao, $entidade, $entidadeId, $detalhes !== '' ? $detalhes : null, $ip]);
    } catch (Throwable) {
        // Evita quebrar operação principal
    }
}

function carregar_comanda(PDO $pdo, int $comandaId): ?array {
    $st = $pdo->prepare('SELECT c.*, m.numero AS mesa_numero FROM comandas c JOIN mesas m ON m.id = c.mesa_id WHERE c.id = ?');
    $st->execute([$comandaId]);
    $cmd = $st->fetch();
    if (!$cmd) return null;

    $stP = $pdo->prepare("SELECT * FROM pedidos WHERE comanda_id = ? AND COALESCE(status, 'recebido') <> 'cancelado' ORDER BY id ASC");
    $stP->execute([$comandaId]);
    $pedidos = $stP->fetchAll();

    foreach ($pedidos as &$p) {
        $stI = $pdo->prepare("
            SELECT pi.*, COALESCE(go.status, pi.status_item, 'recebido') AS grupo_status
            FROM pedido_itens pi
            LEFT JOIN grupos_operacionais go ON go.id = pi.grupo_operacional_id
            WHERE pi.pedido_id = ?
            ORDER BY pi.id ASC
        ");
        $stI->execute([(int)$p['id']]);
        $p['itens'] = $stI->fetchAll();
    }
    unset($p);

    $stPg = $pdo->prepare("SELECT * FROM comanda_pagamentos WHERE comanda_id = ? AND COALESCE(status, 'confirmado') = 'confirmado' ORDER BY id ASC");
    $stPg->execute([$comandaId]);
    $pagamentos = $stPg->fetchAll();

    $pago = array_sum(array_map(fn($x) => (float)$x['valor'], $pagamentos));
    if ($pago === 0.0) {
        $stPagLegacy = $pdo->prepare('SELECT id, comanda_id, caixa_id AS turno_id, forma_pagamento, valor, troco, "confirmado" AS status, pago_em FROM pagamentos WHERE comanda_id = ? ORDER BY id ASC');
        $stPagLegacy->execute([$comandaId]);
        $pagamentos = $stPagLegacy->fetchAll();
        $pago = array_sum(array_map(fn($x) => (float)$x['valor'], $pagamentos));
    }

    $cmd['pedidos'] = $pedidos;
    $cmd['pagamentos'] = $pagamentos;
    $cmd['total_pago'] = round($pago, 2);
    $cmd['saldo_restante'] = max(0, round((float)$cmd['total_final'] - $pago, 2));
    return $cmd;
}

function recalcular_comanda(PDO $pdo, int $comandaId): void {
    $st = $pdo->prepare("
        SELECT COALESCE(SUM(pi.subtotal), 0)
        FROM pedido_itens pi
        JOIN pedidos p ON p.id = pi.pedido_id
        WHERE p.comanda_id = ? AND COALESCE(p.status, 'recebido') <> 'cancelado'
    ");
    $st->execute([$comandaId]);
    $sub = round((float)$st->fetchColumn(), 2);

    $stC = $pdo->prepare('SELECT desconto_valor FROM comandas WHERE id = ?');
    $stC->execute([$comandaId]);
    $desc = round((float)$stC->fetchColumn(), 2);
    $total = max(0, round($sub - $desc, 2));

    $pdo->prepare('UPDATE comandas SET subtotal = ?, total_final = ? WHERE id = ?')->execute([$sub, $total, $comandaId]);
}

try {
    switch ($action) {
        case 'login_usuario': {
            $login = trim((string)($in['login'] ?? ''));
            $senha = (string)($in['senha'] ?? '');
            if ($login === '') {
                json_err('Informe o usuário.', 400);
            }

            $st = $pdo->prepare('SELECT * FROM usuarios WHERE LOWER(login) = LOWER(?) AND ativo = 1 LIMIT 1');
            $st->execute([$login]);
            $u = $st->fetch();
            if (!$u) {
                registrar_auditoria($pdo, 'login_falha', 'usuarios', '0', 'Login inexistente ou inativo: ' . $login);
                json_err('Usuário não encontrado ou inativo.', 401);
            }

            $hash = (string)($u['senha_hash'] ?? '');
            $primeiroAcesso = (int)($u['primeiro_acesso'] ?? 0) === 1 && $hash === '';

            if ($primeiroAcesso) {
                if (session_status() === PHP_SESSION_ACTIVE) {
                    session_regenerate_id(true);
                }
                $_SESSION['user'] = [
                    'id' => (int)$u['id'],
                    'nome' => (string)$u['nome'],
                    'login' => (string)$u['login'],
                    'perfil' => strtolower(trim((string)$u['perfil'])),
                    'primeiro_acesso' => 1,
                ];
                csrf_token();
                registrar_auditoria($pdo, 'primeiro_acesso_iniciado', 'usuarios', (string)$u['id']);
                json_ok(['user' => $_SESSION['user'], 'primeiro_acesso' => 1]);
            }

            if ($hash === '' || !password_verify($senha, $hash)) {
                registrar_auditoria($pdo, 'login_falha', 'usuarios', (string)$u['id'], 'Senha incorreta');
                json_err('Senha inválida.', 401);
            }

            if (session_status() === PHP_SESSION_ACTIVE) {
                session_regenerate_id(true);
            }
            $_SESSION['user'] = [
                'id' => (int)$u['id'],
                'nome' => (string)$u['nome'],
                'login' => (string)$u['login'],
                'perfil' => strtolower(trim((string)$u['perfil'])),
                'primeiro_acesso' => 0,
            ];
            csrf_token();
            $pdo->prepare('UPDATE usuarios SET ultimo_acesso = NOW(), tentativas_falhas = 0 WHERE id = ?')->execute([(int)$u['id']]);
            registrar_auditoria($pdo, 'login_ok', 'usuarios', (string)$u['id']);
            json_ok(['user' => $_SESSION['user'], 'primeiro_acesso' => 0]);
        }

        case 'definir_senha_inicial': {
            $u = $_SESSION['user'] ?? null;
            if (!is_array($u) || empty($u['id'])) {
                json_err('Não autenticado', 401);
            }
            $nova = (string)($in['nova_senha'] ?? '');
            $conf = (string)($in['confirma_senha'] ?? '');
            if (strlen($nova) < 6 || $nova !== $conf) {
                json_err('Senhas inválidas ou diferentes (mínimo 6 caracteres).');
            }
            $hash = password_hash($nova, PASSWORD_DEFAULT);
            $pdo->prepare('UPDATE usuarios SET senha_hash = ?, primeiro_acesso = 0 WHERE id = ?')->execute([$hash, (int)$u['id']]);
            $_SESSION['user']['primeiro_acesso'] = 0;
            registrar_auditoria($pdo, 'senha_inicial_definida', 'usuarios', (string)$u['id']);
            json_ok(['user' => $_SESSION['user']]);
        }

        case 'logout':
            $uid = (string)($_SESSION['user']['id'] ?? '0');
            if ($uid !== '0') {
                registrar_auditoria($pdo, 'logout', 'usuarios', $uid);
            }
            $_SESSION = [];
            if (session_status() === PHP_SESSION_ACTIVE) {
                $params = session_get_cookie_params();
                setcookie(session_name(), '', time() - 42000, $params['path'] ?: '/', $params['domain'] ?: '', (bool)$params['secure'], (bool)$params['httponly']);
                session_destroy();
            }
            while (ob_get_level() > 0) {
                ob_end_clean();
            }
            http_response_code(200);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['ok' => true], JSON_UNESCAPED_UNICODE);
            exit;

        case 'cliente_bootstrap': {
            $token = trim((string)($_GET['mesa'] ?? ''));
            $st = $pdo->prepare('SELECT * FROM mesas WHERE token = ? AND ativa = 1 LIMIT 1');
            $st->execute([$token]);
            $mesa = $st->fetch();
            if (!$mesa) json_err('Mesa inválida ou inativa', 404);

            $cfg = $pdo->query('SELECT * FROM configuracoes LIMIT 1')->fetch() ?: [];
            $cats = $pdo->query('SELECT id, nome, eh_bebida, imagem_url, (imagem_blob IS NOT NULL) AS imagem_mime FROM categorias WHERE ativo = 1 ORDER BY ordem ASC, nome ASC')->fetchAll();
            $prods = $pdo->query('SELECT id, categoria_id, nome, descricao, preco, preco_promocional, eh_bebida, disponivel, imagem_url, (imagem_blob IS NOT NULL) AS imagem_mime FROM produtos ORDER BY nome ASC')->fetchAll();

            $diasRows = $pdo->query('SELECT produto_id, dia_semana FROM produto_dias_semana')->fetchAll();
            $mapaDias = [];
            foreach ($diasRows as $dr) {
                $mapaDias[(int)$dr['produto_id']][] = (int)$dr['dia_semana'];
            }

            $diaHoje = (int)date('w');
            foreach ($prods as &$p) {
                $pid = (int)$p['id'];
                $dias = $mapaDias[$pid] ?? [];
                $p['dias_semana'] = $dias;
                $p['disponivel_hoje'] = empty($dias) || in_array($diaHoje, $dias, true) ? 1 : 0;
                $p['preco_efetivo'] = ($p['preco_promocional'] !== null && (float)$p['preco_promocional'] > 0) ? (float)$p['preco_promocional'] : (float)$p['preco'];
            }
            unset($p);

            $stC = $pdo->prepare("SELECT id FROM comandas WHERE mesa_id = ? AND status = 'aberta' ORDER BY id DESC LIMIT 1");
            $stC->execute([(int)$mesa['id']]);
            $cmdId = (int)$stC->fetchColumn();
            $comanda = $cmdId ? carregar_comanda($pdo, $cmdId) : null;

            json_ok(['mesa' => $mesa, 'config' => $cfg, 'categorias' => $cats, 'produtos' => $prods, 'comanda' => $comanda, 'dia_hoje' => $diaHoje]);
        }

        case 'cliente_fazer_pedido': {
            $token = trim((string)($in['mesa_token'] ?? ''));
            $itens = $in['itens'] ?? [];
            if ($token === '' || !is_array($itens) || count($itens) === 0) {
                json_err('Carrinho vazio ou mesa não informada.', 400);
            }

            $st = $pdo->prepare('SELECT * FROM mesas WHERE token = ? AND ativa = 1 LIMIT 1');
            $st->execute([$token]);
            $mesa = $st->fetch();
            if (!$mesa) {
                json_err('Mesa inválida ou inativa.', 404);
            }

            $pdo->beginTransaction();

            $stC = $pdo->prepare("SELECT id FROM comandas WHERE mesa_id = ? AND status = 'aberta' ORDER BY id DESC LIMIT 1");
            $stC->execute([(int)$mesa['id']]);
            $cmdId = (int)$stC->fetchColumn();
            if ($cmdId <= 0) {
                $codigo = 'CMD-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
                $chave = 'mesa_' . (int)$mesa['id'] . '_' . date('ymdHis');
                $pdo->prepare("INSERT INTO comandas (mesa_id, mesa_aberta_chave, codigo, status, aberta_em) VALUES (?, ?, ?, 'aberta', NOW())")
                    ->execute([(int)$mesa['id'], $chave, $codigo]);
                $cmdId = (int)$pdo->lastInsertId();
            }

            $numPedido = 'PED-' . date('His') . '-' . strtoupper(bin2hex(random_bytes(2)));
            $pdo->prepare("INSERT INTO pedidos (comanda_id, mesa_id, numero_pedido, origem, status, criado_em) VALUES (?, ?, ?, 'cliente', 'recebido', NOW())")
                ->execute([$cmdId, (int)$mesa['id'], $numPedido]);
            $pedidoId = (int)$pdo->lastInsertId();
            if ($pedidoId <= 0) {
                throw new RuntimeException('Falha ao criar o pedido.');
            }

            $gruposCriados = [];
            $stInsGrp = $pdo->prepare("
                INSERT INTO grupos_operacionais (pedido_id, comanda_id, mesa_id, tipo_grupo, rotulo, status, recebido_em)
                VALUES (?, ?, ?, ?, ?, 'recebido', NOW())
            ");
            $stInsItem = $pdo->prepare("
                INSERT INTO pedido_itens (
                    pedido_id, grupo_operacional_id, produto_id, nome_historico, eh_bebida,
                    tipo_atendimento, modalidade_entrega, quantidade, preco_unitario, subtotal,
                    observacao, status_item
                ) VALUES (?, ?, ?, ?, ?, 'com_preparo', ?, ?, ?, ?, ?, 'recebido')
            ");

            $totalPedido = 0.0;
            $itensInseridos = 0;

            foreach ($itens as $it) {
                $pid = (int)($it['produto_id'] ?? 0);
                $qtd = max(1, (int)($it['quantidade'] ?? 1));
                $obs = trim((string)($it['observacao'] ?? ''));
                if ($pid <= 0) continue;

                $stPr = $pdo->prepare('SELECT * FROM produtos WHERE id = ? AND disponivel = 1 LIMIT 1');
                $stPr->execute([$pid]);
                $pr = $stPr->fetch();
                if (!$pr) continue;

                $ehBeb = (int)$pr['eh_bebida'] === 1;
                $mod = $ehBeb ? ((string)($it['modalidade_entrega'] ?? 'entregar_junto')) : 'normal';
                $imediata = ($ehBeb && $mod === 'entrega_imediata');
                $tipoGrp = $imediata ? 'bebida_imediata' : 'pratos_e_juntos';
                $rotulo = $imediata ? 'ENTREGA IMEDIATA' : 'ENTREGAR JUNTO / PRATOS';

                if (!isset($gruposCriados[$tipoGrp]) || (int)$gruposCriados[$tipoGrp] <= 0) {
                    $stInsGrp->execute([$pedidoId, $cmdId, (int)$mesa['id'], $tipoGrp, $rotulo]);
                    $novoGrupoId = (int)$pdo->lastInsertId();
                    if ($novoGrupoId <= 0) {
                        throw new RuntimeException('Falha ao criar o grupo operacional para a cozinha.');
                    }
                    $gruposCriados[$tipoGrp] = $novoGrupoId;
                }

                $grupoId = (int)$gruposCriados[$tipoGrp];
                $preco = ($pr['preco_promocional'] !== null && (float)$pr['preco_promocional'] > 0)
                    ? (float)$pr['preco_promocional']
                    : (float)$pr['preco'];
                $sub = round($preco * $qtd, 2);
                $totalPedido = round($totalPedido + $sub, 2);

                $stInsItem->execute([
                    $pedidoId,
                    $grupoId,
                    $pid,
                    (string)$pr['nome'],
                    $ehBeb ? 1 : 0,
                    $mod,
                    $qtd,
                    $preco,
                    $sub,
                    $obs,
                ]);
                $itensInseridos++;
            }

            if ($itensInseridos === 0) {
                throw new RuntimeException('Nenhum produto disponível encontrado no carrinho.');
            }

            $pdo->prepare('UPDATE pedidos SET total_pedido = ? WHERE id = ?')->execute([$totalPedido, $pedidoId]);
            recalcular_comanda($pdo, $cmdId);

            try {
                $pdo->prepare("UPDATE mesas SET status = 'em_preparacao' WHERE id = ?")->execute([(int)$mesa['id']]);
            } catch (Throwable) {
                // Ignora caso a coluna status não exista
            }

            $pdo->commit();

            registrar_auditoria($pdo, 'pedido_criado', 'pedidos', (string)$pedidoId, 'Mesa ' . $mesa['numero'] . ' - ' . $numPedido);
            json_ok(['numero_pedido' => $numPedido, 'comanda' => carregar_comanda($pdo, $cmdId)]);
        }

        case 'cozinha_fila': {
            require_role(['cozinha', 'admin']);
            $rows = $pdo->query("
                SELECT go.id AS grupo_id, go.pedido_id, go.tipo_grupo, go.rotulo, go.status, go.recebido_em,
                       p.numero_pedido, m.numero AS mesa_numero
                FROM grupos_operacionais go
                JOIN pedidos p ON p.id = go.pedido_id
                JOIN mesas m ON m.id = go.mesa_id
                WHERE go.status IN ('recebido','em_preparacao','pronto')
                  AND COALESCE(p.status, 'recebido') <> 'cancelado'
                ORDER BY FIELD(go.tipo_grupo,'bebida_imediata','pratos_e_juntos'), go.recebido_em ASC
            ")->fetchAll();
            $stIt = $pdo->prepare('SELECT quantidade, nome_historico, observacao FROM pedido_itens WHERE grupo_operacional_id = ?');
            foreach ($rows as &$r) {
                $stIt->execute([(int)$r['grupo_id']]);
                $r['itens'] = $stIt->fetchAll();
            }
            unset($r);
            json_ok(['grupos' => $rows]);
        }

        case 'cozinha_status': {
            require_role(['cozinha', 'admin']);
            $gid = (int)($in['grupo_id'] ?? 0);
            $status = (string)($in['status'] ?? '');
            if (!in_array($status, ['recebido', 'em_preparacao', 'pronto'], true)) json_err('Status inválido');
            $col = $status === 'em_preparacao' ? ', preparacao_em = NOW()' : ($status === 'pronto' ? ', pronto_em = NOW()' : '');
            $pdo->prepare("UPDATE grupos_operacionais SET status = ?, atualizado_por_id = ?{$col} WHERE id = ?")
                ->execute([$status, (int)$_SESSION['user']['id'], $gid]);
            $pdo->prepare('UPDATE pedido_itens SET status_item = ? WHERE grupo_operacional_id = ?')->execute([$status, $gid]);
            registrar_auditoria($pdo, 'cozinha_status_' . $status, 'grupos_operacionais', (string)$gid);
            json_ok();
        }

        case 'caixa_mapa': {
            require_role(['caixa', 'admin']);
            $cx = $pdo->query("
                SELECT c.*, u.nome AS operador_nome
                FROM caixas c
                JOIN usuarios u ON u.id = c.usuario_abertura_id
                WHERE c.status = 'aberto'
                ORDER BY c.id DESC LIMIT 1
            ")->fetch() ?: null;

            $mesas = $pdo->query('SELECT * FROM mesas WHERE ativa = 1 ORDER BY numero ASC')->fetchAll();
            foreach ($mesas as &$ms) {
                $stC = $pdo->prepare("SELECT id FROM comandas WHERE mesa_id = ? AND status IN ('aberta','aguardando_pagamento') ORDER BY id DESC LIMIT 1");
                $stC->execute([(int)$ms['id']]);
                $cid = (int)$stC->fetchColumn();
                $cmd = $cid ? carregar_comanda($pdo, $cid) : null;
                $ms['comanda'] = $cmd;
                $ms['estado_visual'] = !$cmd ? 'livre' : ($cmd['saldo_restante'] === 0.0 && $cmd['total_final'] > 0 ? 'aguardando_pagamento' : 'em_preparacao');
            }
            unset($ms);
            json_ok(['caixa_aberto' => $cx, 'mesas' => $mesas]);
        }

        case 'caixa_comanda': {
            require_role(['caixa', 'admin']);
            $cid = (int)($_GET['comanda_id'] ?? 0);
            $mid = (int)($_GET['mesa_id'] ?? 0);
            if (!$cid && $mid) {
                $st = $pdo->prepare("SELECT id FROM comandas WHERE mesa_id = ? AND status IN ('aberta','aguardando_pagamento') ORDER BY id DESC LIMIT 1");
                $st->execute([$mid]);
                $cid = (int)$st->fetchColumn();
            }
            json_ok(['comanda' => $cid ? carregar_comanda($pdo, $cid) : null]);
        }

        case 'caixa_abrir_turno': {
            require_role(['caixa', 'admin']);
            $ini = round((float)($in['valor_inicial'] ?? 0), 2);
            $pdo->prepare("INSERT INTO caixas (usuario_abertura_id, valor_inicial, status, aberto_em) VALUES (?, ?, 'aberto', NOW())")
                ->execute([(int)$_SESSION['user']['id'], $ini]);
            $id = (string)$pdo->lastInsertId();
            registrar_auditoria($pdo, 'caixa_aberto', 'caixas', $id, 'Inicial: ' . $ini);
            json_ok();
        }

        case 'caixa_movimentacao': {
            require_role(['caixa', 'admin']);
            $turnoId = (int)$pdo->query("SELECT id FROM caixas WHERE status = 'aberto' ORDER BY id DESC LIMIT 1")->fetchColumn();
            if (!$turnoId) json_err('Turno fechado');
            $tipo = in_array($in['tipo'] ?? '', ['reforco', 'sangria'], true) ? $in['tipo'] : 'reforco';
            $valor = round((float)($in['valor'] ?? 0), 2);
            $motivo = trim((string)($in['motivo'] ?? ''));
            $pdo->prepare('INSERT INTO movimentacoes_caixa (caixa_id, usuario_id, tipo, valor, motivo, criado_em) VALUES (?, ?, ?, ?, ?, NOW())')
                ->execute([$turnoId, (int)$_SESSION['user']['id'], $tipo, $valor, $motivo]);
            json_ok();
        }

        case 'caixa_fechar_turno': {
            require_role(['caixa', 'admin']);
            $turnoId = (int)$pdo->query("SELECT id FROM caixas WHERE status = 'aberto' ORDER BY id DESC LIMIT 1")->fetchColumn();
            if (!$turnoId) json_err('Turno fechado');
            $contado = round((float)($in['valor_contado'] ?? 0), 2);
            $pdo->prepare("UPDATE caixas SET status = 'fechado', usuario_fechamento_id = ?, valor_contado = ?, fechado_em = NOW() WHERE id = ?")
                ->execute([(int)$_SESSION['user']['id'], $contado, $turnoId]);
            registrar_auditoria($pdo, 'caixa_fechado', 'caixas', (string)$turnoId, 'Contado:' . $contado);
            json_ok();
        }

        case 'caixa_pagamento': {
            require_role(['caixa', 'admin']);
            $cid = (int)($in['comanda_id'] ?? 0);
            $forma = (string)($in['forma_pagamento'] ?? 'pix');
            $valor = round((float)($in['valor'] ?? 0), 2);
            if ($valor <= 0) json_err('Valor inválido');
            $cmd = carregar_comanda($pdo, $cid);
            if (!$cmd) json_err('Comanda não encontrada', 404);
            $troco = ($forma === 'dinheiro' && $valor > $cmd['saldo_restante']) ? round($valor - $cmd['saldo_restante'], 2) : 0.0;
            $turnoId = (int)$pdo->query("SELECT id FROM caixas WHERE status = 'aberto' ORDER BY id DESC LIMIT 1")->fetchColumn() ?: null;

            $pdo->prepare("INSERT INTO pagamentos (comanda_id, caixa_id, usuario_id, forma_pagamento, valor, troco, pago_em) VALUES (?, ?, ?, ?, ?, ?, NOW())")
                ->execute([$cid, $turnoId, (int)$_SESSION['user']['id'], $forma, $valor, $troco]);
            $pdo->prepare("INSERT INTO comanda_pagamentos (comanda_id, turno_id, forma_pagamento, valor, troco, status, pago_em) VALUES (?, ?, ?, ?, ?, 'confirmado', NOW())")
                ->execute([$cid, $turnoId, $forma, $valor, $troco]);

            $novoCmd = carregar_comanda($pdo, $cid);
            $pdo->prepare('UPDATE comandas SET total_pago = ? WHERE id = ?')->execute([$novoCmd['total_pago'], $cid]);
            registrar_auditoria($pdo, 'pagamento_registrado', 'comandas', (string)$cid, $forma . ' ' . $valor);
            json_ok(['troco' => $troco, 'comanda' => $novoCmd]);
        }

        case 'caixa_encerrar_comanda': {
            require_role(['caixa', 'admin']);
            $cid = (int)($in['comanda_id'] ?? 0);
            $cmd = carregar_comanda($pdo, $cid);
            if (!$cmd) json_err('Comanda não encontrada', 404);
            if ($cmd['saldo_restante'] > 0) json_err('Ainda há saldo pendente');
            $pdo->prepare("UPDATE comandas SET status = 'encerrada', encerrada_por_id = ?, encerrada_em = NOW(), fechada_em = NOW(), mesa_aberta_chave = NULL WHERE id = ?")
                ->execute([(int)$_SESSION['user']['id'], $cid]);
            try {
                $pdo->prepare("UPDATE mesas SET status = 'livre' WHERE id = ?")->execute([(int)$cmd['mesa_id']]);
            } catch (Throwable) {
                // Ignora caso a coluna status não exista
            }
            registrar_auditoria($pdo, 'comanda_encerrada', 'comandas', (string)$cid, 'Mesa ' . $cmd['mesa_numero']);
            json_ok();
        }

        case 'admin_dashboard': {
            require_role(['admin']);
            $periodo = (string)($_GET['periodo'] ?? 'hoje');
            $exprData = 'COALESCE(c.fechada_em, c.encerrada_em, c.aberta_em)';
            $condData = match ($periodo) {
                '7d' => "DATE({$exprData}) >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)",
                '30d' => "DATE({$exprData}) >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)",
                default => "DATE({$exprData}) = CURDATE()",
            };
            $condPed = match ($periodo) {
                '7d' => 'DATE(p.criado_em) >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)',
                '30d' => 'DATE(p.criado_em) >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)',
                default => 'DATE(p.criado_em) = CURDATE()',
            };

            $stFat = $pdo->query("SELECT COALESCE(SUM(total_final),0) AS fat, COUNT(*) AS qtd, COALESCE(AVG(total_final),0) AS ticket FROM comandas c WHERE status IN ('encerrada','fechada') AND {$condData}")->fetch();
            $abertas = (int)$pdo->query("SELECT COUNT(*) FROM comandas WHERE status = 'aberta'")->fetchColumn();
            $cancelados = (int)$pdo->query("SELECT COUNT(*) FROM pedidos p WHERE COALESCE(p.status,'recebido') = 'cancelado' AND {$condPed}")->fetchColumn();
            $totalPed = max(1, (int)$pdo->query("SELECT COUNT(*) FROM pedidos p WHERE {$condPed}")->fetchColumn());

            $topPratos = $pdo->query("SELECT pi.nome_historico AS nome, SUM(pi.quantidade) AS qtd FROM pedido_itens pi JOIN pedidos p ON p.id = pi.pedido_id WHERE COALESCE(p.status,'recebido') <> 'cancelado' AND {$condPed} GROUP BY pi.nome_historico ORDER BY qtd DESC LIMIT 5")->fetchAll();
            $campeao = $topPratos[0] ?? null;

            $formas = $pdo->query("SELECT pg.forma_pagamento, COALESCE(SUM(pg.valor),0) AS total FROM pagamentos pg JOIN comandas c ON c.id = pg.comanda_id WHERE {$condData} GROUP BY pg.forma_pagamento ORDER BY total DESC")->fetchAll();
            $horas = $pdo->query("SELECT LPAD(HOUR({$exprData}),2,'0') AS hora, COALESCE(SUM(c.total_final),0) AS total FROM comandas c WHERE status IN ('encerrada','fechada') AND {$condData} GROUP BY HOUR({$exprData}) ORDER BY hora ASC")->fetchAll();

            json_ok([
                'kpis' => [
                    'fatPeriodo' => (float)$stFat['fat'],
                    'pedidosPeriodo' => (int)$stFat['qtd'],
                    'ticket' => (float)$stFat['ticket'],
                    'abertas' => $abertas,
                    'canceladosPeriodo' => $cancelados,
                    'taxaCancelamento' => ($cancelados / $totalPed) * 100,
                    'pratoCampeaoNome' => $campeao['nome'] ?? null,
                    'pratoCampeaoQtd' => (int)($campeao['qtd'] ?? 0),
                ],
                'top_pratos_dia' => $topPratos,
                'formas_pagamento' => $formas,
                'faturamento_horas' => $horas,
            ]);
        }

        case 'admin_mesas_listar':
            require_role(['admin']);
            json_ok(['mesas' => $pdo->query('SELECT * FROM mesas ORDER BY numero ASC')->fetchAll()]);

        case 'admin_mesa_salvar':
            require_role(['admin']);
            $num = trim((string)($in['numero'] ?? ''));
            $ident = trim((string)($in['identificacao'] ?? ''));
            $tok = bin2hex(random_bytes(16));
            try {
                $pdo->prepare('INSERT INTO mesas (numero, identificacao, token, ativa, status) VALUES (?, ?, ?, 1, "livre")')->execute([$num, $ident, $tok]);
            } catch (Throwable) {
                $pdo->prepare('INSERT INTO mesas (numero, identificacao, token, ativa) VALUES (?, ?, ?, 1)')->execute([$num, $ident, $tok]);
            }
            registrar_auditoria($pdo, 'mesa_salva', 'mesas', (string)$pdo->lastInsertId(), $num);
            json_ok();

        case 'admin_mesa_renovar_token':
            require_role(['admin']);
            $id = (int)($in['id'] ?? 0);
            $pdo->prepare('UPDATE mesas SET token = ?, token_renovado_em = NOW() WHERE id = ?')->execute([bin2hex(random_bytes(16)), $id]);
            registrar_auditoria($pdo, 'mesa_token_renovado', 'mesas', (string)$id);
            json_ok();

        case 'admin_mesa_excluir': {
            require_role(['admin']);
            $id = (int)($in['id'] ?? 0);
            if ($id <= 0) {
                json_err('Mesa inválida.', 400);
            }

            $stAberta = $pdo->prepare("SELECT COUNT(*) FROM comandas WHERE mesa_id = ? AND status IN ('aberta','aguardando_pagamento')");
            $stAberta->execute([$id]);
            if ((int)$stAberta->fetchColumn() > 0) {
                json_err('Não é possível excluir: existe uma comanda aberta nesta mesa.', 409);
            }

            $stHist = $pdo->prepare('SELECT COUNT(*) FROM comandas WHERE mesa_id = ?');
            $stHist->execute([$id]);
            if ((int)$stHist->fetchColumn() > 0) {
                $pdo->prepare('UPDATE mesas SET ativa = 0 WHERE id = ?')->execute([$id]);
                registrar_auditoria($pdo, 'desativar_mesa', 'mesas', (string)$id, 'Mesa desativada por possuir histórico de comandas');
                json_ok(['desativada' => true, 'message' => 'A mesa possui histórico e foi desativada com segurança.']);
            }

            $pdo->prepare('DELETE FROM mesas WHERE id = ?')->execute([$id]);
            registrar_auditoria($pdo, 'excluir_mesa', 'mesas', (string)$id, 'Exclusão via painel admin');
            json_ok();
        }

        case 'admin_categorias_listar':
            require_role(['admin']);
            json_ok(['categorias' => $pdo->query('SELECT * FROM categorias ORDER BY ordem ASC, nome ASC')->fetchAll()]);

        case 'admin_categoria_salvar':
            require_role(['admin']);
            $nome = trim((string)($in['nome'] ?? ''));
            $pdo->prepare('INSERT INTO categorias (nome, eh_bebida, ativo, ordem) VALUES (?, ?, 1, 0)')->execute([$nome, (int)($in['eh_bebida'] ?? 0)]);
            registrar_auditoria($pdo, 'categoria_salva', 'categorias', '0', $nome);
            json_ok();

        case 'admin_categoria_excluir':
            require_role(['admin']);
            $id = (int)($in['id'] ?? 0);
            $pdo->prepare('DELETE FROM categorias WHERE id = ?')->execute([$id]);
            registrar_auditoria($pdo, 'excluir_categoria', 'categorias', (string)$id, 'Exclusão via painel admin');
            json_ok();

        case 'admin_produtos_listar': {
            require_role(['admin']);
            $prods = $pdo->query('SELECT * FROM produtos ORDER BY nome ASC')->fetchAll();
            $diasRows = $pdo->query('SELECT produto_id, dia_semana FROM produto_dias_semana')->fetchAll();
            $map = [];
            foreach ($diasRows as $r) $map[(int)$r['produto_id']][] = (int)$r['dia_semana'];
            foreach ($prods as &$p) $p['dias_semana'] = $map[(int)$p['id']] ?? [];
            unset($p);
            json_ok(['produtos' => $prods]);
        }

        case 'admin_produto_salvar':
            require_role(['admin']);
            $nome = trim((string)($in['nome'] ?? ''));
            $pdo->prepare('INSERT INTO produtos (categoria_id, nome, preco, eh_bebida, disponivel) VALUES (?, ?, ?, ?, 1)')
                ->execute([(int)($in['categoria_id'] ?? 0), $nome, round((float)($in['preco'] ?? 0), 2), (int)($in['eh_bebida'] ?? 0)]);
            registrar_auditoria($pdo, 'produto_salvo', 'produtos', (string)$pdo->lastInsertId(), $nome);
            json_ok();

        case 'admin_produto_excluir':
            require_role(['admin']);
            $id = (int)($in['id'] ?? 0);
            $pdo->prepare('DELETE FROM produto_dias_semana WHERE produto_id = ?')->execute([$id]);
            $pdo->prepare('DELETE FROM produtos WHERE id = ?')->execute([$id]);
            registrar_auditoria($pdo, 'produto_excluido', 'produtos', (string)$id, 'Exclusão via painel admin');
            json_ok();

        case 'admin_produto_dias_salvar': {
            require_role(['admin']);
            $pid = (int)($in['produto_id'] ?? 0);
            $dias = array_values(array_unique(array_filter(array_map('intval', (array)($in['dias'] ?? [])), fn($d) => $d >= 0 && $d <= 6)));
            $pdo->prepare('DELETE FROM produto_dias_semana WHERE produto_id = ?')->execute([$pid]);
            $st = $pdo->prepare('INSERT INTO produto_dias_semana (produto_id, dia_semana) VALUES (?, ?)');
            foreach ($dias as $d) $st->execute([$pid, $d]);
            registrar_auditoria($pdo, 'produto_dias_salvos', 'produtos', (string)$pid, json_encode($dias));
            json_ok();
        }

        case 'admin_usuarios_listar':
            require_role(['admin']);
            json_ok(['usuarios' => $pdo->query('SELECT id, nome, login, perfil, ativo, primeiro_acesso FROM usuarios ORDER BY id ASC')->fetchAll()]);

        case 'admin_usuario_salvar':
            require_role(['admin']);
            $login = trim((string)($in['login'] ?? ''));
            $pdo->prepare('INSERT INTO usuarios (nome, login, perfil, ativo, primeiro_acesso) VALUES (?, ?, ?, 1, 1)')
                ->execute([trim((string)($in['nome'] ?? '')), $login, (string)($in['perfil'] ?? 'caixa')]);
            registrar_auditoria($pdo, 'usuario_criado', 'usuarios', (string)$pdo->lastInsertId(), $login);
            json_ok();

        case 'admin_usuario_excluir':
            require_role(['admin']);
            $id = (int)($in['id'] ?? 0);
            $pdo->prepare("DELETE FROM usuarios WHERE id = ? AND login <> 'admin'")->execute([$id]);
            registrar_auditoria($pdo, 'excluir_usuario', 'usuarios', (string)$id, 'Exclusão via painel admin');
            json_ok();

        case 'admin_pedido_item_editar': {
            require_role(['admin']);
            $itemId = (int)($in['item_id'] ?? 0);
            $qtd = max(0, (int)($in['quantidade'] ?? 0));
            $obs = trim((string)($in['observacao'] ?? ''));
            $motivo = trim((string)($in['motivo'] ?? ''));
            if ($motivo === '') json_err('Motivo obrigatório');

            $st = $pdo->prepare('SELECT pi.*, p.comanda_id FROM pedido_itens pi JOIN pedidos p ON p.id = pi.pedido_id WHERE pi.id = ?');
            $st->execute([$itemId]);
            $it = $st->fetch();
            if (!$it) json_err('Item não encontrado', 404);

            if ($qtd === 0) $pdo->prepare('DELETE FROM pedido_itens WHERE id = ?')->execute([$itemId]);
            else $pdo->prepare('UPDATE pedido_itens SET quantidade = ?, subtotal = ?, observacao = ? WHERE id = ?')->execute([$qtd, round((float)$it['preco_unitario'] * $qtd, 2), $obs, $itemId]);

            recalcular_comanda($pdo, (int)$it['comanda_id']);
            registrar_auditoria($pdo, 'editar_item_pedido', 'pedido_itens', (string)$itemId, $motivo);
            json_ok(['comanda' => carregar_comanda($pdo, (int)$it['comanda_id'])]);
        }

        case 'admin_pedido_cancelar': {
            require_role(['admin']);
            $pedidoId = (int)($in['pedido_id'] ?? 0);
            $motivo = trim((string)($in['motivo'] ?? ''));
            if ($motivo === '') json_err('Motivo obrigatório');

            $st = $pdo->prepare('SELECT comanda_id FROM pedidos WHERE id = ?');
            $st->execute([$pedidoId]);
            $cmdId = (int)$st->fetchColumn();
            if (!$cmdId) json_err('Pedido não encontrado', 404);

            $pdo->prepare("UPDATE pedidos SET status = 'cancelado' WHERE id = ?")->execute([$pedidoId]);
            recalcular_comanda($pdo, $cmdId);
            registrar_auditoria($pdo, 'cancelar_pedido', 'pedidos', (string)$pedidoId, $motivo);
            json_ok(['comanda' => carregar_comanda($pdo, $cmdId)]);
        }

        case 'admin_comanda_cancelar': {
            require_role(['admin']);
            $cmdId = (int)($in['comanda_id'] ?? 0);
            $motivo = trim((string)($in['motivo'] ?? ''));
            if ($motivo === '') json_err('Motivo obrigatório');

            $st = $pdo->prepare('SELECT mesa_id FROM comandas WHERE id = ?');
            $st->execute([$cmdId]);
            $mesaId = (int)$st->fetchColumn();
            $pdo->prepare("UPDATE comandas SET status = 'cancelada', encerrada_em = NOW(), fechada_em = NOW(), mesa_aberta_chave = NULL WHERE id = ?")->execute([$cmdId]);
            if ($mesaId) {
                try {
                    $pdo->prepare("UPDATE mesas SET status = 'livre' WHERE id = ?")->execute([$mesaId]);
                } catch (Throwable) {
                    // Ignora caso a coluna status não exista
                }
            }
            registrar_auditoria($pdo, 'cancelar_comanda', 'comandas', (string)$cmdId, $motivo);
            json_ok();
        }

        case 'admin_pagamento_estornar': {
            require_role(['admin']);
            $pgId = (int)($in['pagamento_id'] ?? 0);
            $motivo = trim((string)($in['motivo'] ?? ''));
            if ($motivo === '') json_err('Motivo obrigatório');

            $st = $pdo->prepare('SELECT comanda_id FROM comanda_pagamentos WHERE id = ?');
            $st->execute([$pgId]);
            $cmdId = (int)$st->fetchColumn();
            if (!$cmdId) json_err('Pagamento não encontrado', 404);

            $pdo->prepare("UPDATE comanda_pagamentos SET status = 'estornado' WHERE id = ?")->execute([$pgId]);
            registrar_auditoria($pdo, 'estornar_pagamento', 'comanda_pagamentos', (string)$pgId, $motivo);
            json_ok(['comanda' => carregar_comanda($pdo, $cmdId)]);
        }

        default:
            json_err('Ação desconhecida', 404);
    }
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    json_err($e->getMessage(), 500);
}
