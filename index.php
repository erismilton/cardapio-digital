<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

$appName = defined('APP_NAME') ? (string)APP_NAME : 'Restaurante Digital';
$baseUrl = function_exists('base_url') ? (string)base_url() : '';

$pagina = (string)($_GET['pagina'] ?? 'acesso');
if (!in_array($pagina, ['cliente', 'cozinha', 'caixa', 'admin', 'acesso'], true)) {
    $pagina = 'acesso';
}

$pdo = db();
$cfg = $pdo->query('SELECT * FROM configuracoes LIMIT 1')->fetch() ?: [
    'nome_restaurante' => $appName,
    'cor_primaria' => '#f59e0b',
    'cor_secundaria' => '#06b6d4',
    'intervalo_polling_seg' => 4,
    'fundo_cozinha_url' => 'https://images.unsplash.com/photo-1556910103-1c02745aae4d?auto=format&fit=crop&w=1600&q=65',
    'fundo_login_url' => 'https://images.unsplash.com/photo-1514933651103-005eec06c04b?auto=format&fit=crop&w=1600&q=65',
    'banner_url' => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1400&q=75',
];

$user = $_SESSION['user'] ?? null;
$csrf = function_exists('csrf_token') ? (string)csrf_token() : '';
$mesaToken = htmlspecialchars((string)($_GET['mesa'] ?? ''), ENT_QUOTES, 'UTF-8');
$corPrimaria = htmlspecialchars((string)($cfg['cor_primaria'] ?: '#f59e0b'), ENT_QUOTES, 'UTF-8');
$corSecundaria = htmlspecialchars((string)($cfg['cor_secundaria'] ?: '#06b6d4'), ENT_QUOTES, 'UTF-8');
$fundoCozinha = htmlspecialchars((string)($cfg['fundo_cozinha_url'] ?: 'https://images.unsplash.com/photo-1556910103-1c02745aae4d?auto=format&fit=crop&w=1600&q=65'), ENT_QUOTES, 'UTF-8');
$fundoLogin = htmlspecialchars((string)($cfg['fundo_login_url'] ?: 'https://images.unsplash.com/photo-1514933651103-005eec06c04b?auto=format&fit=crop&w=1600&q=65'), ENT_QUOTES, 'UTF-8');
$nomeRest = htmlspecialchars((string)($cfg['nome_restaurante'] ?: $appName), ENT_QUOTES, 'UTF-8');
$pollMs = max(2000, ((int)($cfg['intervalo_polling_seg'] ?: 4)) * 1000);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title><?= $nomeRest ?> — <?= strtoupper($pagina) ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js" defer></script>
<style>
:root{
  --bg:#06080f;
  --ink:#f4f7fc;
  --muted:#99a6bc;
  --line:rgba(255,255,255,.13);
  --accent:<?= $corPrimaria ?>;
  --cyan:<?= $corSecundaria ?>;
  --ok:#10b981;
  --warn:#f59e0b;
  --danger:#ef4444;
  --panel:rgba(11,16,28,.88);
  --panel-2:rgba(17,24,41,.95);
}
*{box-sizing:border-box;margin:0;padding:0}
html,body{height:100%;background:var(--bg);color:var(--ink);font-family:'Plus Jakarta Sans',system-ui,-apple-system,sans-serif;overflow-x:hidden}
code,pre,.mono{font-family:'JetBrains Mono',monospace}
.scene-bg{position:fixed;inset:0;z-index:-2;background-size:cover;background-position:center;filter:brightness(.22) saturate(1.15)}
.scene-veil{position:fixed;inset:0;z-index:-1;background:radial-gradient(circle at 15% 0%,rgba(245,158,11,.08),transparent 42%),linear-gradient(180deg,rgba(6,8,15,.72) 0%,rgba(6,8,15,.96) 100%)}
a{color:inherit;text-decoration:none}
button,input,select,textarea{font:inherit;color:inherit}

.btn{display:inline-flex;align-items:center;gap:6px;cursor:pointer;border:1px solid var(--line);background:rgba(255,255,255,.05);padding:8px 13px;border-radius:10px;font-weight:600;font-size:.85rem;transition:.16s ease}
.btn:hover{border-color:rgba(255,255,255,.32);transform:translateY(-1px)}
.btn-accent{background:var(--accent);color:#090b10;border-color:transparent}
.btn-cyan{background:var(--cyan);color:#041118;border-color:transparent}
.btn-ok{background:var(--ok);color:#04140e;border-color:transparent}
.btn-danger{background:rgba(239,68,68,.16);border-color:rgba(239,68,68,.55);color:#fecaca}
.btn-sm{padding:5px 10px;font-size:.79rem;border-radius:8px}

.input,.select,.textarea{width:100%;background:rgba(7,10,18,.92);border:1px solid var(--line);border-radius:10px;padding:8px 11px;outline:none;font-size:.89rem}
.input:focus,.select:focus,.textarea:focus{border-color:var(--cyan);box-shadow:0 0 0 3px rgba(6,182,212,.14)}

.topbar{position:sticky;top:0;z-index:40;height:56px;display:flex;align-items:center;justify-content:space-between;gap:10px;padding:0 16px;backdrop-filter:blur(14px);background:rgba(6,8,15,.85);border-bottom:1px solid var(--line)}
.brand{display:flex;align-items:center;gap:9px;font-weight:800;font-size:.94rem;letter-spacing:.03em}
.brand-dot{width:10px;height:10px;border-radius:50%;background:var(--accent);box-shadow:0 0 14px var(--accent)}
.nav-strip{display:flex;align-items:center;gap:6px;flex-wrap:wrap}

.shell{width:100%;min-height:calc(100dvh - 56px);padding:14px 16px 88px}
.sys-bar{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;padding:12px 14px;border:1px solid var(--line);border-radius:12px;background:var(--panel);margin-bottom:14px}
.sys-cell{background:var(--panel);border:1px solid var(--line);border-radius:12px;padding:14px}

.pill{display:inline-flex;align-items:center;gap:5px;padding:3px 8px;border-radius:999px;font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.04em;background:rgba(255,255,255,.07);border:1px solid var(--line)}
.pill-hot{background:rgba(239,68,68,.2);border-color:rgba(239,68,68,.55);color:#fecaca}
.pill-warn{background:rgba(245,158,11,.2);border-color:rgba(245,158,11,.55);color:#fde68a}
.pill-cyan{background:rgba(6,182,212,.18);border-color:rgba(6,182,212,.5);color:#a5f3fc}
.pill-ok{background:rgba(16,185,129,.2);border-color:rgba(16,185,129,.5);color:#a7f3d0}

.kpi-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(175px,1fr));gap:10px;margin-bottom:14px}
.kpi-card{background:var(--panel-2);border:1px solid var(--line);border-radius:12px;padding:13px}
.kpi-label{font-size:.72rem;color:var(--muted);text-transform:uppercase;letter-spacing:.05em}
.kpi-val{font-size:1.38rem;font-weight:800;margin-top:4px;font-family:'JetBrains Mono',monospace}
.kpi-sub{font-size:.78rem;color:#a5f3fc;margin-top:3px}

.dash-cols{display:grid;grid-template-columns:1.15fr .85fr;gap:12px;margin-bottom:12px}
@media (max-width:940px){.dash-cols{grid-template-columns:1fr}}
.bar-row{display:grid;grid-template-columns:138px 1fr 84px;gap:8px;align-items:center;margin:8px 0;font-size:.83rem}
.bar-track{height:10px;background:rgba(255,255,255,.08);border-radius:999px;overflow:hidden}
.bar-fill{height:100%;background:linear-gradient(90deg,var(--cyan),var(--accent));border-radius:999px}

.flux-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(255px,1fr));gap:12px}
.flux-tile{border:1px solid var(--line);border-radius:14px;background:var(--panel);padding:12px;display:flex;flex-direction:column;gap:8px;overflow:hidden}
.flux-tile.bloqueado{opacity:.72}
.flux-tile img.thumb{width:100%;height:148px;object-fit:cover;border-radius:10px}

.cart-dock{position:fixed;left:16px;right:16px;bottom:14px;z-index:35;display:flex;align-items:center;justify-content:space-between;gap:12px;padding:12px 16px;border-radius:14px;background:rgba(12,18,32,.96);border:1px solid var(--accent);backdrop-filter:blur(12px);box-shadow:0 12px 32px rgba(0,0,0,.45)}

.kds-board{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;height:calc(100dvh - 155px)}
@media (max-width:980px){.kds-board{grid-template-columns:1fr;height:auto}}
.kds-col{display:flex;flex-direction:column;border:1px solid var(--line);border-radius:12px;background:rgba(8,12,22,.82);overflow:hidden}
.kds-col-head{display:flex;justify-content:space-between;align-items:center;padding:10px 12px;border-bottom:1px solid var(--line);font-weight:800;font-size:.82rem;text-transform:uppercase;background:rgba(255,255,255,.03)}
.kds-scroll{padding:10px;overflow:auto;flex:1}
.kds-card{border-left:4px solid var(--cyan);background:var(--panel-2);border-radius:0 10px 10px 0;padding:12px;margin-bottom:10px}
.kds-card.imediata{border-left-color:var(--accent)}
.kds-card.atrasado{border-left-color:var(--danger)}

.erp-layout{display:grid;grid-template-columns:220px 1fr;gap:12px;align-items:start}
@media (max-width:900px){.erp-layout{grid-template-columns:1fr}}
.side-rail{display:flex;flex-direction:column;gap:4px;border:1px solid var(--line);border-radius:12px;background:var(--panel);padding:8px}
.rail-btn{display:flex;align-items:center;gap:8px;padding:9px 11px;border-radius:9px;background:transparent;border:none;text-align:left;cursor:pointer;color:var(--muted);font-size:.88rem;font-weight:600}
.rail-btn:hover,.rail-btn.active{background:rgba(255,255,255,.09);color:var(--ink)}

.pdv-layout{display:grid;grid-template-columns:1.05fr .95fr;gap:12px;align-items:start}
@media (max-width:980px){.pdv-layout{grid-template-columns:1fr}}
.mesa-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(132px,1fr));gap:8px}
.mesa-node{border:1px solid var(--line);border-radius:10px;padding:11px;cursor:pointer;background:var(--panel)}
.mesa-node.livre{border-color:rgba(16,185,129,.55)}
.mesa-node.pronto{border-color:var(--ok)}
.mesa-node.em_preparacao{border-color:var(--accent)}
.mesa-node.aguardando_pagamento{border-color:var(--danger)}

.split-list{border:1px solid var(--line);border-radius:10px;overflow:hidden;margin-top:8px}
.split-row{display:grid;grid-template-columns:1fr auto auto;gap:8px;align-items:center;padding:8px 11px;border-bottom:1px solid var(--line);font-size:.84rem}
.split-row:last-child{border-bottom:none}

.drawer{position:fixed;inset:0;z-index:80;background:rgba(4,6,11,.8);display:none;align-items:center;justify-content:center;padding:16px}
.drawer.open{display:flex}
.modal-panel{width:min(800px,100%);max-height:90vh;overflow:auto;background:#0c1220;border:1px solid var(--line);border-radius:16px;padding:20px}
.toast{position:fixed;bottom:20px;right:18px;z-index:120;background:#0d1629;border:1px solid var(--cyan);padding:10px 16px;border-radius:10px;font-weight:600;display:none}

.qr-print-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}
.qr-card{border:2px solid #111;background:#fff;color:#111;padding:16px;border-radius:10px;text-align:center}
.recibo-print{max-width:340px;margin:0 auto;background:#fff;color:#111;padding:14px;border:1px solid #111;font-family:'JetBrains Mono',monospace;font-size:12px;line-height:1.45}

#printStage{display:none}
@media print{
  @page{size:A4 portrait;margin:10mm}
  body>*:not(#printStage){display:none!important}
  #printStage{display:block!important;width:100%;background:#fff;color:#000}
  .qr-print-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}
  .qr-card{border:2px solid #111;background:#fff;color:#111;padding:14px;border-radius:10px;text-align:center;break-inside:avoid;page-break-inside:avoid}
  .qr-card img,.qr-card canvas{margin:0 auto!important}
  .recibo-print{max-width:100%;width:100%;border:none;padding:0;font-size:12px}
}
</style>
</head>
<body>
<div id="printStage" aria-hidden="true"></div>
<div class="scene-bg" style="background-image:url('<?= $pagina === 'cozinha' ? $fundoCozinha : $fundoLogin ?>')"></div>
<div class="scene-veil"></div>

<header class="topbar no-print">
  <div class="brand">
    <span class="brand-dot"></span>
    <span id="topRestNome"><?= $nomeRest ?></span>
    <span class="pill pill-cyan"><?= strtoupper($pagina) ?></span>
  </div>
  <nav class="nav-strip">
    <button class="btn btn-sm" type="button" onclick="toggleFullscreen()"><i data-lucide="maximize-2"></i> Tela Cheia</button>
    <?php if ($pagina !== 'cliente'): ?>
      <a class="btn btn-sm" href="?pagina=acesso">Portais</a>
      <a class="btn btn-sm" href="?pagina=cozinha">Cozinha</a>
      <a class="btn btn-sm" href="?pagina=caixa">Caixa</a>
      <a class="btn btn-sm" href="?pagina=admin">Admin</a>
      <?php if ($user): ?>
        <button class="btn btn-sm btn-danger" type="button" onclick="logout()"><?= htmlspecialchars((string)($user['login'] ?? 'sair'), ENT_QUOTES, 'UTF-8') ?></button>
      <?php endif; ?>
    <?php else: ?>
      <span class="pill" id="clienteMesaBadge">Mesa ...</span>
      <button class="btn btn-sm btn-accent" type="button" onclick="abrirCarrinho()">Carrinho (<span id="cartCount">0</span>)</button>
    <?php endif; ?>
  </nav>
</header>

<main class="shell" id="appRoot"></main>

<div class="drawer" id="modalBackdrop" onclick="if(event.target===this)fecharModal()">
  <div class="modal-panel" id="modalBody"></div>
</div>
<div class="toast" id="toastBox"></div>

<script>
const CFG = {
  pagina: <?= json_encode($pagina, JSON_UNESCAPED_UNICODE) ?>,
  mesaToken: <?= json_encode($mesaToken, JSON_UNESCAPED_UNICODE) ?>,
  csrf: <?= json_encode($csrf, JSON_UNESCAPED_UNICODE) ?>,
  user: <?= json_encode($user, JSON_UNESCAPED_UNICODE) ?>,
  pollMs: <?= (int)$pollMs ?>,
  baseUrl: <?= json_encode($baseUrl, JSON_UNESCAPED_UNICODE) ?>,
};

const DIAS_NOMES = ['Dom','Seg','Ter','Qua','Qui','Sex','Sáb'];
let audioCtx = null;
let seenKdsIds = null;
let pollTimer = null;
let pollBusy = false;
let autoScrollKds = false;
let lastKdsInteract = 0;

function byId(id) { return document.getElementById(id); }

function toggleFullscreen() {
  if (!document.fullscreenElement) document.documentElement.requestFullscreen?.().catch(()=>{});
  else document.exitFullscreen?.().catch(()=>{});
}
function marcarInteracaoKds() { lastKdsInteract = Date.now(); }
function toast(msg, isErr = false) {
  const el = byId('toastBox');
  if (!el) return;
  el.textContent = msg;
  el.style.borderColor = isErr ? '#ef4444' : 'var(--cyan)';
  el.style.display = 'block';
  clearTimeout(el._t);
  el._t = setTimeout(() => { el.style.display = 'none'; }, 3600);
}
function beep() {
  try {
    audioCtx = audioCtx || new (window.AudioContext || window.webkitAudioContext)();
    const o = audioCtx.createOscillator(), g = audioCtx.createGain();
    o.type = 'sine'; o.frequency.value = 880; g.gain.value = 0.08;
    o.connect(g); g.connect(audioCtx.destination); o.start(); o.stop(audioCtx.currentTime + 0.18);
  } catch (_) {}
}
function money(v) { return Number(v || 0).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' }); }
function esc(s) { return String(s ?? '').replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m])); }
function isAdmin() { return !!(CFG.user && CFG.user.perfil === 'admin'); }

function minutosDecorridos(dtStr) {
  if (!dtStr) return 0;
  const t = new Date(String(dtStr).replace(' ', 'T')).getTime();
  if (Number.isNaN(t)) return 0;
  return Math.max(0, Math.floor((Date.now() - t) / 60000));
}

function imprimirHtml(html) {
  const stage = byId('printStage');
  stage.innerHTML = html;
  const imgs = [...stage.querySelectorAll('img')];
  Promise.all(imgs.map(img => img.complete ? Promise.resolve() : new Promise(r => { img.onload = r; img.onerror = r; }))).then(() => {
    requestAnimationFrame(() => { window.print(); setTimeout(() => { stage.innerHTML = ''; }, 600); });
  });
}
function qrCanvasToDataUrl(container) {
  const canvas = container?.querySelector('canvas');
  if (canvas) { try { return canvas.toDataURL('image/png'); } catch (_) {} }
  const img = container?.querySelector('img');
  return img ? img.src : '';
}

async function api(action, payload = null, method = 'POST') {
  let url = 'api.php?action=' + encodeURIComponent(action);
  const opts = { method, credentials: 'same-origin', headers: { 'X-CSRF-Token': CFG.csrf } };
  if (method === 'GET' && payload) {
    url += '&' + new URLSearchParams(payload).toString();
  } else if (method !== 'GET') {
    opts.headers['Content-Type'] = 'application/json';
    opts.body = JSON.stringify({ ...(payload || {}), csrf_token: CFG.csrf });
  }
  const r = await fetch(url, opts);
  const raw = await r.text();
  let j = null;
  try {
    j = raw ? JSON.parse(raw) : null;
  } catch (_) {
    throw new Error(`Resposta inválida do servidor (HTTP ${r.status}): ${raw.slice(0, 140) || 'vazia'}`);
  }
  if (j.csrf_token) CFG.csrf = j.csrf_token;
  if (!j.ok) {
    if (j.require_password_setup) renderPasswordSetupModal();
    throw new Error(j.error || `Falha na requisição (HTTP ${r.status})`);
  }
  return j;
}

function abrirModal(html) {
  byId('modalBody').innerHTML = html;
  byId('modalBackdrop').classList.add('open');
  if (window.lucide) lucide.createIcons();
}
function fecharModal() { byId('modalBackdrop').classList.remove('open'); }

function renderPasswordSetupModal() {
  abrirModal(`
    <span class="pill pill-cyan">Primeiro Acesso</span>
    <h2 style="margin:8px 0">Cadastre sua senha de acesso</h2>
    <div style="display:grid;gap:10px">
      <input class="input" type="password" id="novaSenha" placeholder="Nova senha (mín. 6)">
      <input class="input" type="password" id="confirmaSenha" placeholder="Confirmar senha">
      <button class="btn btn-accent" type="button" onclick="salvarSenhaInicial()">Salvar e entrar</button>
    </div>
  `);
}
async function salvarSenhaInicial() {
  try {
    const res = await api('definir_senha_inicial', {
      nova_senha: byId('novaSenha').value,
      confirma_senha: byId('confirmaSenha').value,
    });
    CFG.user = res.user;
    fecharModal();
    toast('Senha cadastrada!');
    boot();
  } catch (e) { toast(e.message, true); }
}
async function logout() {
  try { await api('logout', {}); } catch (_) {}
  location.href = '?pagina=acesso';
}

function renderAcesso(perfilAlvo = null, erroMsg = '') {
  const destinoAttr = perfilAlvo ? JSON.stringify(perfilAlvo) : 'null';
  byId('appRoot').innerHTML = `
    <div class="sys-bar"><div><strong>ACESSO OPERACIONAL</strong> <span class="pill pill-cyan">1º acesso sem senha</span></div></div>
    ${erroMsg ? `<div class="sys-cell" style="border-color:var(--danger);color:#fecaca;margin-bottom:12px">${esc(erroMsg)}</div>` : ''}
    <div class="sys-grid" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:12px">
      <div class="sys-cell" style="display:grid;gap:10px">
        <h3>Entrar</h3>
        <input class="input" id="loginUser" placeholder="Usuário (ex: admin)" autocomplete="username">
        <input class="input" type="password" id="loginPass" placeholder="Senha (vazio no 1º acesso)" autocomplete="current-password">
        <button class="btn btn-accent" type="button" onclick='fazerLogin(${destinoAttr})'>Continuar</button>
      </div>
      <div class="sys-cell" style="display:grid;gap:8px">
        <a class="btn" href="?pagina=cozinha">COZINHA (KDS)</a>
        <a class="btn" href="?pagina=caixa">CAIXA (PDV)</a>
        <a class="btn" href="?pagina=admin">ADMINISTRADOR</a>
      </div>
    </div>
  `;
}
async function fazerLogin(destino) {
  try {
    const login = byId('loginUser').value.trim();
    const senha = byId('loginPass').value;
    const res = await api('login_usuario', { login, senha });
    CFG.user = res.user;
    if (res.primeiro_acesso) { renderPasswordSetupModal(); return; }
    const alvo = destino || (res.user.perfil === 'cozinha' ? 'cozinha' : (res.user.perfil === 'caixa' ? 'caixa' : 'admin'));
    location.href = '?pagina=' + encodeURIComponent(alvo);
  } catch (e) {
    toast(e.message, true);
    renderAcesso(destino, e.message);
  }
}

/* CLIENTE */
let CLI = { mesa: null, config: null, categorias: [], produtos: [], comanda: null, cart: [], catAtiva: 'all', busca: '', diaFiltro: 'hoje', dia_hoje: 0 };
function imgUrl(m, u, t, id) { return m ? `api.php?action=imagem&tipo=${t}&id=${id}` : (u || 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=800&q=70'); }
function produtoDisponivelNoDia(p, diaIdx) {
  const dias = Array.isArray(p.dias_semana) ? p.dias_semana.map(Number) : [];
  if (!dias.length) return true;
  return dias.includes(Number(diaIdx));
}
async function bootCliente() {
  if (!CFG.mesaToken) { byId('appRoot').innerHTML = '<div class="sys-cell">QR Code não identificado.</div>'; return; }
  try {
    const d = await api('cliente_bootstrap', { mesa: CFG.mesaToken }, 'GET');
    CLI = { ...CLI, ...d };
    byId('clienteMesaBadge').textContent = 'Mesa ' + d.mesa.numero;
    renderCliente();
    clearInterval(pollTimer);
    pollTimer = setInterval(async () => {
      if (pollBusy) return;
      pollBusy = true;
      try { const s = await api('cliente_bootstrap', { mesa: CFG.mesaToken }, 'GET'); CLI.comanda = s.comanda; renderAcompanhamento(); } catch (_) {}
      finally { pollBusy = false; }
    }, CFG.pollMs);
  } catch (e) { byId('appRoot').innerHTML = `<div class="sys-cell">${esc(e.message)}</div>`; }
}
function renderCliente() {
  const prods = CLI.produtos.filter(p => {
    const okCat = CLI.catAtiva === 'all' || String(p.categoria_id) === String(CLI.catAtiva);
    const okBusca = !CLI.busca || p.nome.toLowerCase().includes(CLI.busca.toLowerCase());
    const okDia = CLI.diaFiltro === 'todos' || produtoDisponivelNoDia(p, CLI.dia_hoje);
    return okCat && okBusca && okDia;
  });
  const totalCart = CLI.cart.reduce((s,i)=>s+i.subtotal,0);
  const qtdCart = CLI.cart.reduce((s,i)=>s+i.quantidade,0);

  byId('appRoot').innerHTML = `
    <div class="sys-bar">
      <div><strong>${esc(CLI.config.nome_restaurante)}</strong> • Mesa ${esc(CLI.mesa.numero)} • Hoje: <span class="pill pill-cyan">${DIAS_NOMES[CLI.dia_hoje]}</span></div>
      <div style="display:flex;gap:6px">
        <button class="btn btn-sm ${CLI.diaFiltro==='hoje'?'btn-accent':''}" type="button" onclick="CLI.diaFiltro='hoje';renderCliente()">Cardápio de Hoje</button>
        <button class="btn btn-sm ${CLI.diaFiltro==='todos'?'btn-accent':''}" type="button" onclick="CLI.diaFiltro='todos';renderCliente()">Ver Semana</button>
      </div>
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:12px">
      <input class="input" style="max-width:260px" placeholder="Buscar prato ou bebida..." value="${esc(CLI.busca)}" oninput="CLI.busca=this.value;renderCliente()">
      <button class="btn btn-sm ${CLI.catAtiva==='all'?'btn-accent':''}" type="button" onclick="CLI.catAtiva='all';renderCliente()">Tudo</button>
      ${CLI.categorias.map(c=>`<button class="btn btn-sm ${String(CLI.catAtiva)===String(c.id)?'btn-accent':''}" type="button" onclick="CLI.catAtiva='${c.id}';renderCliente()">${esc(c.nome)}</button>`).join('')}
    </div>
    <div class="flux-grid">
      ${prods.map(p=>{
        const dias = Array.isArray(p.dias_semana) ? p.dias_semana.map(Number) : [];
        const liberadoHoje = Number(p.disponivel) === 1 && produtoDisponivelNoDia(p, CLI.dia_hoje);
        const agendaTexto = dias.length ? dias.map(d=>DIAS_NOMES[d]).join(', ') : 'Todos os dias';
        return `
        <article class="flux-tile ${liberadoHoje?'':'bloqueado'}">
          <img class="thumb" loading="lazy" src="${esc(imgUrl(p.imagem_mime,p.imagem_url,'produto',p.id))}" alt="${esc(p.nome)}">
          <div style="display:flex;justify-content:space-between;gap:6px"><strong>${esc(p.nome)}</strong>${p.eh_bebida?'<span class="pill pill-cyan">Bebida</span>':''}</div>
          <div style="color:var(--muted);font-size:.78rem">Agenda: ${esc(agendaTexto)}</div>
          <div style="margin-top:auto;display:flex;justify-content:space-between;align-items:center">
            <strong class="mono">${money(p.preco_efetivo)}</strong>
            ${liberadoHoje
              ? `<button class="btn btn-sm btn-accent" type="button" onclick="abrirDetalheProduto(${Number(p.id)})">Adicionar</button>`
              : `<span class="pill pill-hot">${!produtoDisponivelNoDia(p, CLI.dia_hoje)?'Só '+esc(agendaTexto):'Indisponível'}</span>`}
          </div>
        </article>`;
      }).join('')}
    </div>
    <div class="sys-cell" style="margin-top:14px" id="acompanhamentoBox"></div>
    ${qtdCart ? `<div class="cart-dock no-print"><div><strong>${qtdCart} item(ns) no carrinho</strong> • <span class="mono">${money(totalCart)}</span></div><button class="btn btn-ok" type="button" onclick="abrirCarrinho()">Revisar e Enviar</button></div>` : ''}
  `;
  renderAcompanhamento();
  atualizarBadgeCart();
}
function abrirDetalheProduto(id) {
  const p = CLI.produtos.find(x => Number(x.id) === Number(id));
  if (!p) return;
  abrirModal(`
    <h2>${esc(p.nome)}</h2>
    ${p.eh_bebida ? `<div style="display:flex;gap:8px;margin:12px 0"><label class="btn btn-sm"><input type="radio" name="modBebida" value="entrega_imediata" checked> QUERO RECEBER AGORA</label><label class="btn btn-sm"><input type="radio" name="modBebida" value="entregar_junto"> ENTREGAR JUNTO</label></div>` : ''}
    <div style="display:grid;grid-template-columns:100px 1fr;gap:8px;margin:12px 0">
      <input class="input" type="number" min="1" value="1" id="detQtd">
      <input class="input" id="detObs" placeholder="Observações">
    </div>
    <button class="btn btn-accent" type="button" onclick="confirmarItemCarrinho(${Number(p.id)})">Adicionar ao carrinho</button>
  `);
}
function confirmarItemCarrinho(prodId) {
  const p = CLI.produtos.find(x => Number(x.id) === Number(prodId));
  if (!p) return;
  const qtd = Math.max(1, Number(byId('detQtd')?.value || 1));
  const mod = p.eh_bebida ? (document.querySelector('input[name="modBebida"]:checked')?.value || 'entregar_junto') : 'normal';
  const obs = (byId('detObs')?.value || '').trim();
  CLI.cart.push({ produto_id: p.id, nome: p.nome, eh_bebida: p.eh_bebida, variacao_id: null, adicionais: [], quantidade: qtd, preco_unitario: Number(p.preco_efetivo), subtotal: Number(p.preco_efetivo)*qtd, observacao: obs, modalidade_entrega: mod });
  atualizarBadgeCart(); fecharModal(); renderCliente(); toast('Adicionado!');
}
function atualizarBadgeCart() { const el = byId('cartCount'); if (el) el.textContent = CLI.cart.reduce((s,i)=>s+i.quantidade,0); }
function abrirCarrinho() {
  const total = CLI.cart.reduce((s,i)=>s+i.subtotal,0);
  abrirModal(`
    <h2>Carrinho — Mesa ${esc(CLI.mesa.numero)}</h2>
    ${CLI.cart.map((i,idx)=>`<div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--line)"><span>${i.quantidade}x ${esc(i.nome)}</span><strong class="mono">${money(i.subtotal)}</strong><button class="btn btn-sm btn-danger" type="button" onclick="CLI.cart.splice(${idx},1);atualizarBadgeCart();abrirCarrinho()">X</button></div>`).join('')||'<p>Vazio.</p>'}
    <div style="display:flex;justify-content:space-between;margin-top:14px"><strong>Total: <span class="mono">${money(total)}</span></strong><button class="btn btn-ok" type="button" ${!CLI.cart.length?'disabled':''} onclick="enviarPedidoCliente()">Confirmar Pedido</button></div>
  `);
}
async function enviarPedidoCliente() {
  try {
    const res = await api('cliente_fazer_pedido', { mesa_token: CFG.mesaToken, itens: CLI.cart });
    CLI.cart = []; CLI.comanda = res.comanda; atualizarBadgeCart(); fecharModal(); renderCliente(); toast('Pedido ' + res.numero_pedido + ' enviado!');
  } catch (e) { toast(e.message, true); }
}
function renderAcompanhamento() {
  const box = byId('acompanhamentoBox'); if (!box) return;
  const c = CLI.comanda;
  if (!c || !c.pedidos?.length) { box.innerHTML = '<span style="color:var(--muted)">Sem pedidos na comanda.</span>'; return; }
  box.innerHTML = `<strong>Comanda ${esc(c.codigo)} • Total <span class="mono">${money(c.total_final)}</span></strong>` + c.pedidos.map(p => `<div style="margin-top:4px">${esc(p.numero_pedido)}: ${p.itens.map(i=>`${i.quantidade}x ${esc(i.nome_historico)} [${esc(i.grupo_status)}]`).join(', ')}</div>`).join('');
}

/* COZINHA KDS */
async function bootCozinha() {
  try {
    const d = await api('cozinha_fila', {}, 'GET');
    renderCozinha(d.grupos || []);
    clearInterval(pollTimer);
    pollTimer = setInterval(async () => {
      if (pollBusy) return;
      pollBusy = true;
      try { const s = await api('cozinha_fila', {}, 'GET'); renderCozinha(s.grupos || []); } catch (_) {}
      finally { pollBusy = false; }
    }, CFG.pollMs);
  } catch (e) { renderAcesso('cozinha', e.message); }
}
function renderCozinha(grupos) {
  const rec = grupos.filter(g => g.status === 'recebido');
  const prep = grupos.filter(g => g.status === 'em_preparacao');
  const pronto = grupos.filter(g => g.status === 'pronto');

  const idsRecebidos = new Set(rec.map(g => Number(g.grupo_id)));
  if (seenKdsIds !== null) {
    const temNovo = [...idsRecebidos].some(id => !seenKdsIds.has(id));
    if (temNovo) { beep(); toast('Novo pedido na cozinha!'); }
  }
  seenKdsIds = idsRecebidos;

  const card = g => {
    const mins = minutosDecorridos(g.recebido_em);
    const tempoPill = mins >= 20 ? 'pill-hot' : (mins >= 10 ? 'pill-warn' : 'pill-ok');
    return `
    <article class="kds-card ${g.tipo_grupo==='bebida_imediata'?'imediata':''} ${mins>=20?'atrasado':''}" onpointerdown="marcarInteracaoKds()">
      <div style="display:flex;justify-content:space-between;gap:6px">
        <strong>Mesa ${esc(g.mesa_numero)}</strong>
        <div style="display:flex;gap:4px">
          <span class="pill ${tempoPill} mono">${mins} min</span>
          <span class="pill ${g.tipo_grupo==='bebida_imediata'?'pill-hot':'pill-cyan'}">${esc(g.rotulo)}</span>
        </div>
      </div>
      <div style="font-size:.76rem;color:var(--muted);margin-top:3px">${esc(g.numero_pedido)} • ${esc(g.recebido_em)}</div>
      ${g.itens.map(it=>`<div style="margin-top:6px"><strong>${it.quantidade}x ${esc(it.nome_historico)}</strong> ${it.observacao?`<span style="color:#a5f3fc">(${esc(it.observacao)})</span>`:''}</div>`).join('')}
      <div style="display:flex;gap:8px;margin-top:10px">
        ${g.status==='recebido'?`<button class="btn btn-sm btn-accent" type="button" onclick="setCozinhaStatus(${Number(g.grupo_id)},'em_preparacao')">EM PREPARAÇÃO</button>`:''}
        ${g.status!=='pronto'?`<button class="btn btn-sm btn-ok" type="button" onclick="setCozinhaStatus(${Number(g.grupo_id)},'pronto')">PRONTO</button>`:''}
      </div>
    </article>`;
  };
  byId('appRoot').innerHTML = `
    <div class="sys-bar">
      <strong>KDS • ORDEM DE CHEGADA</strong>
      <button class="btn btn-sm ${autoScrollKds?'btn-cyan':''}" type="button" onclick="autoScrollKds=!autoScrollKds;toast('Auto-scroll '+(autoScrollKds?'ativado':'pausado'))">Auto-Scroll: ${autoScrollKds?'ON':'OFF'}</button>
    </div>
    <div class="kds-board" onpointermove="marcarInteracaoKds()">
      <div class="kds-col"><div class="kds-col-head"><span>Recebidos</span><span class="pill">${rec.length}</span></div><div class="kds-scroll">${rec.map(card).join('')}</div></div>
      <div class="kds-col"><div class="kds-col-head"><span>Em Preparação</span><span class="pill pill-cyan">${prep.length}</span></div><div class="kds-scroll">${prep.map(card).join('')}</div></div>
      <div class="kds-col"><div class="kds-col-head"><span>Prontos</span><span class="pill pill-ok">${pronto.length}</span></div><div class="kds-scroll">${pronto.map(card).join('')}</div></div>
    </div>
  `;
  if (autoScrollKds && Date.now() - lastKdsInteract > 8000) {
    document.querySelectorAll('.kds-scroll').forEach(el => { if (el.scrollHeight > el.clientHeight) el.scrollTop = (el.scrollTop + 2) % el.scrollHeight; });
  }
}
async function setCozinhaStatus(grupoId, status) {
  try { await api('cozinha_status', { grupo_id: grupoId, status }); bootCozinha(); } catch (e) { toast(e.message, true); }
}

/* CAIXA PDV + AUDITORIA ADMIN */
let CX = { mapa: null, comanda: null };
async function bootCaixa() {
  try {
    CX.mapa = await api('caixa_mapa', {}, 'GET');
    renderCaixa();
    clearInterval(pollTimer);
    pollTimer = setInterval(async () => {
      if (pollBusy) return;
      pollBusy = true;
      try {
        CX.mapa = await api('caixa_mapa', {}, 'GET');
        if (CX.comanda) CX.comanda = (await api('caixa_comanda', { comanda_id: CX.comanda.id }, 'GET')).comanda;
        renderCaixa(true);
      } catch (_) {}
      finally { pollBusy = false; }
    }, CFG.pollMs);
  } catch (e) { renderAcesso('caixa', e.message); }
}
function renderDivisaoCaixa(cmd) {
  const pessoas = Math.max(1, Number(window._qtdDivisao || 1));
  const itens = cmd.pedidos.flatMap(p => p.itens);
  const sel = new Set(window._itensDivisao || []);
  const totalSel = itens.filter(i => sel.has(Number(i.id))).reduce((s,i)=>s+Number(i.subtotal),0);
  return `
    <div class="split-list">
      <div class="split-row" style="background:rgba(255,255,255,.05)">
        <strong>Divisão (${pessoas}x)</strong>
        <div style="display:flex;gap:4px">
          ${[2,3,4].map(n=>`<button class="btn btn-sm" type="button" onclick="window._qtdDivisao=${n};renderCaixa()">/${n}</button>`).join('')}
        </div>
        <strong class="mono">${money(cmd.saldo_restante/pessoas)}/pessoa</strong>
      </div>
      <div class="split-row" style="background:rgba(255,255,255,.05)">
        <strong>Itens Marcados (${sel.size})</strong>
        <button class="btn btn-sm btn-cyan" type="button" onclick="const pv=byId('pagValor');if(pv)pv.value=${totalSel.toFixed(2)}">Usar Valor</button>
        <strong class="mono">${money(totalSel)}</strong>
      </div>
      ${itens.map(it=>`<label class="split-row" style="cursor:pointer"><span><input type="checkbox" ${sel.has(Number(it.id))?'checked':''} onchange="toggleItemDivisao(${Number(it.id)},this.checked)"> ${it.quantidade}x ${esc(it.nome_historico)}</span><span>${esc(it.grupo_status)}</span><strong class="mono">${money(it.subtotal)}</strong></label>`).join('')}
    </div>
  `;
}
function toggleItemDivisao(id, on) { const s = new Set(window._itensDivisao||[]); on ? s.add(Number(id)) : s.delete(Number(id)); window._itensDivisao=[...s]; renderCaixa(); }

function renderCaixa(preserveFocus = false) {
  const prevPag = byId('pagValor');
  const pagFocused = preserveFocus && prevPag && document.activeElement === prevPag;
  const pagValPrev = pagFocused ? prevPag.value : null;
  const prevForma = byId('pagForma')?.value || null;
  const prevPrint = byId('printModoSel')?.value || null;

  const m = CX.mapa, cx = m.caixa_aberto, cmd = CX.comanda;
  byId('appRoot').innerHTML = `
    <div class="sys-bar">
      <div><strong>PDV • CAIXA</strong> ${cx?`<span class="pill pill-ok">Turno Aberto (${esc(cx.operador_nome)})</span>`:'<span class="pill pill-hot">Turno Fechado</span>'}</div>
      <div style="display:flex;gap:6px">
        ${!cx?`<button class="btn btn-sm btn-ok" type="button" onclick="abrirTurnoModal()">Abrir Turno</button>`
        :`<button class="btn btn-sm" type="button" onclick="abrirMovModal('reforco')">Reforço</button>
          <button class="btn btn-sm" type="button" onclick="abrirMovModal('sangria')">Sangria</button>
          <button class="btn btn-sm btn-danger" type="button" onclick="fecharTurnoModal()">Fechar Turno</button>`}
      </div>
    </div>
    <div class="pdv-layout">
      <div class="mesa-grid">
        ${m.mesas.map(ms=>`<div class="mesa-node ${esc(ms.estado_visual)}" onclick="selecionarMesaCaixa(${Number(ms.id)})"><strong>Mesa ${esc(ms.numero)}</strong><div class="pill" style="margin-top:6px">${esc(ms.estado_visual)}</div>${ms.comanda?`<div class="mono" style="margin-top:6px;font-weight:700">${money(ms.comanda.total_final)}</div>`:''}</div>`).join('')}
      </div>
      <div class="sys-cell">
        ${!cmd?'Selecione uma mesa.':`
          <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;flex-wrap:wrap">
            <strong>Mesa ${esc(cmd.mesa_numero)} • <span class="mono">${esc(cmd.codigo)}</span></strong>
            <div style="display:flex;gap:6px;flex-wrap:wrap">
              <select class="select" id="printModoSel" style="width:auto;padding:5px 8px;font-size:.79rem"><option value="a4">A4</option><option value="termica">80mm</option></select>
              <button class="btn btn-sm" type="button" onclick="imprimirComprovante()">Imprimir</button>
              ${isAdmin() ? `<button class="btn btn-sm btn-cyan" type="button" onclick="abrirModalEditarPedido()">Editar</button><button class="btn btn-sm btn-danger" type="button" onclick="cancelarComandaAdmin(${Number(cmd.id)})">Cancelar Comanda</button>` : ''}
            </div>
          </div>
          ${renderDivisaoCaixa(cmd)}
          <div class="split-list">
            ${(cmd.pagamentos||[]).map(pg=>`<div class="split-row"><span>${esc(pg.forma_pagamento.toUpperCase())} ${isAdmin()?`<button class="btn btn-sm btn-danger" type="button" style="padding:1px 6px;margin-left:6px" onclick="estornarPagamentoAdmin(${Number(pg.id)})">Estornar</button>`:''}</span><span>${esc(pg.pago_em)}</span><strong class="mono">${money(pg.valor)}</strong></div>`).join('')||'<div class="split-row"><span>Sem pagamentos registrados</span><span></span><span></span></div>'}
          </div>
          <div style="display:flex;gap:6px;margin-top:10px;flex-wrap:wrap">
            <select class="select" id="pagForma" style="max-width:120px"><option value="pix">PIX</option><option value="dinheiro">Dinheiro</option><option value="debito">Débito</option><option value="credito">Crédito</option></select>
            <input class="input" type="number" step="0.01" id="pagValor" value="${Number(cmd.saldo_restante)}" style="max-width:130px">
            <button class="btn btn-sm btn-cyan" type="button" onclick="registrarPagamento(${Number(cmd.id)})">Pagar</button>
            <button class="btn btn-sm btn-ok" type="button" ${cmd.saldo_restante>0?'disabled':''} onclick="encerrarComanda(${Number(cmd.id)})">Encerrar</button>
          </div>
        `}
      </div>
    </div>
  `;

  if (prevForma && byId('pagForma')) byId('pagForma').value = prevForma;
  if (prevPrint && byId('printModoSel')) byId('printModoSel').value = prevPrint;
  if (pagFocused && pagValPrev !== null && byId('pagValor')) {
    const pv = byId('pagValor');
    pv.value = pagValPrev;
    pv.focus();
  }
}

function abrirTurnoModal() {
  abrirModal(`<h2>Abrir Caixa</h2><input class="input" id="cxIni" value="0" style="margin:10px 0"><button class="btn btn-ok" type="button" onclick="api('caixa_abrir_turno',{valor_inicial:Number(byId('cxIni').value||0)}).then(()=>{fecharModal();bootCaixa()}).catch(e=>toast(e.message,true))">Abrir</button>`);
}
function abrirMovModal(tipo) {
  const titulo = tipo === 'reforco' ? 'Reforço' : 'Sangria';
  const cls = tipo === 'reforco' ? 'btn-ok' : 'btn-danger';
  abrirModal(`<h2>${titulo}</h2><input class="input" id="mV" placeholder="Valor" style="margin:8px 0"><input class="input" id="mM" placeholder="Motivo" style="margin-bottom:8px"><button class="btn ${cls}" type="button" onclick="api('caixa_movimentacao',{tipo:'${tipo}',valor:Number(byId('mV').value||0),motivo:byId('mM').value}).then(()=>{fecharModal();bootCaixa()}).catch(e=>toast(e.message,true))">Salvar</button>`);
}
function fecharTurnoModal() {
  abrirModal(`<h2>Fechar Turno</h2><input class="input" id="cxC" placeholder="Valor contado" style="margin:10px 0"><button class="btn btn-danger" type="button" onclick="api('caixa_fechar_turno',{valor_contado:Number(byId('cxC').value||0)}).then(()=>{fecharModal();bootCaixa()}).catch(e=>toast(e.message,true))">Fechar</button>`);
}

function abrirModalEditarPedido() {
  if (!isAdmin() || !CX.comanda) return;
  const pedidos = CX.comanda.pedidos || [];
  abrirModal(`
    <h2>Editar Pedidos (Exclusivo Admin)</h2>
    <input class="input" id="motivoAuditoria" placeholder="Motivo obrigatório da alteração/cancelamento" style="margin:10px 0">
    ${pedidos.map(p => `
      <div style="border:1px solid var(--line);border-radius:10px;padding:10px;margin:10px 0">
        <div style="display:flex;justify-content:space-between;align-items:center">
          <strong>${esc(p.numero_pedido)}</strong>
          <button class="btn btn-sm btn-danger" type="button" onclick="cancelarPedidoAdmin(${Number(p.id)})">Cancelar Pedido</button>
        </div>
        ${p.itens.map(it => `
          <div style="display:grid;grid-template-columns:80px 1fr auto;gap:8px;align-items:center;margin-top:8px">
            <input class="input" type="number" min="0" id="editQtd_${Number(it.id)}" value="${Number(it.quantidade)}">
            <input class="input" id="editObs_${Number(it.id)}" value="${esc(it.observacao||'')}" placeholder="Observação">
            <button class="btn btn-sm btn-accent" type="button" onclick="salvarItemAdmin(${Number(it.id)})">Salvar</button>
          </div>
        `).join('')}
      </div>
    `).join('')}
  `);
}
async function salvarItemAdmin(itemId) {
  const motivo = (byId('motivoAuditoria')?.value || '').trim();
  if (!motivo) { toast('Informe o motivo da edição.', true); return; }
  try {
    const r = await api('admin_pedido_item_editar', {
      item_id: itemId,
      quantidade: Number(byId('editQtd_'+itemId).value),
      observacao: byId('editObs_'+itemId).value.trim(),
      motivo,
    });
    CX.comanda = r.comanda; fecharModal(); renderCaixa(); toast('Item atualizado!');
  } catch (e) { toast(e.message, true); }
}
async function cancelarPedidoAdmin(pedidoId) {
  const motivo = (byId('motivoAuditoria')?.value || '').trim();
  if (!motivo) { toast('Informe o motivo do cancelamento.', true); return; }
  try {
    const r = await api('admin_pedido_cancelar', { pedido_id: pedidoId, motivo });
    CX.comanda = r.comanda; fecharModal(); renderCaixa(); toast('Pedido cancelado!');
  } catch (e) { toast(e.message, true); }
}
async function cancelarComandaAdmin(comandaId) {
  const motivo = prompt('Motivo obrigatório para cancelar a comanda:');
  if (!motivo || !motivo.trim()) return;
  try {
    await api('admin_comanda_cancelar', { comanda_id: comandaId, motivo: motivo.trim() });
    CX.comanda = null; toast('Comanda cancelada!'); bootCaixa();
  } catch (e) { toast(e.message, true); }
}
async function estornarPagamentoAdmin(pagamentoId) {
  const motivo = prompt('Motivo obrigatório para estornar este pagamento:');
  if (!motivo || !motivo.trim()) return;
  try {
    const r = await api('admin_pagamento_estornar', { pagamento_id: pagamentoId, motivo: motivo.trim() });
    CX.comanda = r.comanda; renderCaixa(); toast('Pagamento estornado!');
  } catch (e) { toast(e.message, true); }
}
async function selecionarMesaCaixa(id) {
  try { CX.comanda = (await api('caixa_comanda', { mesa_id: id }, 'GET')).comanda; renderCaixa(); }
  catch (e) { toast(e.message, true); }
}
async function registrarPagamento(id) {
  try {
    const r = await api('caixa_pagamento', { comanda_id: id, forma_pagamento: byId('pagForma').value, valor: Number(byId('pagValor').value) });
    CX.comanda = r.comanda;
    if (r.troco > 0) toast('Troco: ' + money(r.troco));
    renderCaixa();
  } catch (e) { toast(e.message, true); }
}
async function encerrarComanda(id) {
  try { await api('caixa_encerrar_comanda', { comanda_id: id }); CX.comanda = null; toast('Comanda encerrada!'); bootCaixa(); }
  catch (e) { toast(e.message, true); }
}
function imprimirComprovante() {
  const c = CX.comanda; if (!c) return;
  const modo = byId('printModoSel')?.value || 'a4';
  const rest = byId('topRestNome').textContent;
  const itens = c.pedidos.flatMap(p => p.itens).map(it => `<div style="display:flex;justify-content:space-between"><span>${it.quantidade}x ${esc(it.nome_historico)}</span><span>${money(it.subtotal)}</span></div>`).join('');
  const pags = (c.pagamentos || []).map(pg => `<div style="display:flex;justify-content:space-between"><span>${esc(pg.forma_pagamento.toUpperCase())}</span><span>${money(pg.valor)}</span></div>`).join('');
  const trocoTotal = (c.pagamentos || []).reduce((s, p) => s + Number(p.troco || 0), 0);
  imprimirHtml(`<div class="recibo-print" style="${modo==='termica'?'max-width:280px;font-size:11px':''}"><div style="text-align:center;font-weight:800">${esc(rest)}</div><div>Mesa: ${esc(c.mesa_numero)} | Comanda: ${esc(c.codigo)}</div><div>Data: ${esc(new Date().toLocaleString('pt-BR'))}</div><hr style="margin:6px 0">${itens}<hr style="margin:6px 0"><div style="display:flex;justify-content:space-between"><span>Subtotal</span><span>${money(c.subtotal)}</span></div><div style="display:flex;justify-content:space-between"><span>Desconto</span><span>${money(c.desconto_valor)}</span></div><div style="display:flex;justify-content:space-between;font-weight:800"><span>TOTAL</span><span>${money(c.total_final)}</span></div><hr style="margin:6px 0">${pags || '<div>Sem pagamentos</div>'}<div style="display:flex;justify-content:space-between"><span>Troco</span><span>${money(trocoTotal)}</span></div></div>`);
}

/* ADMIN */
let ADM = { aba: 'dashboard', periodo: 'hoje' };
async function bootAdmin() {
  try {
    await api('admin_dashboard', { periodo: ADM.periodo }, 'GET');
    renderAdmin();
  } catch (e) {
    renderAcesso('admin', e.message);
  }
}
function renderAdmin() {
  const abas = [['dashboard','Dashboard'],['mesas','Mesas & QR'],['cardapio','Cardápio & Agenda'],['usuarios','Funcionários']];
  byId('appRoot').innerHTML = `
    <div class="erp-layout">
      <aside class="side-rail">
        ${abas.map(([k,l])=>`<button class="rail-btn ${ADM.aba===k?'active':''}" type="button" onclick="ADM.aba='${k}';renderAdmin()">${l}</button>`).join('')}
        <a class="rail-btn" href="api.php?action=admin_relatorio_csv">Exportar CSV</a>
      </aside>
      <section class="sys-cell" id="adminConteudo"></section>
    </div>
  `;
  carregarAbaAdmin();
}
async function carregarAbaAdmin() {
  const box = byId('adminConteudo');
  try {
    if (ADM.aba === 'dashboard') {
      const d = await api('admin_dashboard', { periodo: ADM.periodo }, 'GET'), k = d.kpis;
      const topPratos = d.top_pratos_dia || [];
      const maxQtd = Math.max(1, ...topPratos.map(x => Number(x.qtd || 0)));
      const formas = d.formas_pagamento || [];
      const totalFormas = Math.max(1, formas.reduce((s, x) => s + Number(x.total || 0), 0));
      const horas = d.faturamento_horas || [];
      const maxHora = Math.max(1, ...horas.map(x => Number(x.total || 0)));

      box.innerHTML = `
        <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:12px">
          <strong>Visão Executiva</strong>
          <div style="display:flex;gap:6px">
            ${[['hoje','Hoje'],['7d','7 dias'],['30d','30 dias']].map(([v,l])=>`<button class="btn btn-sm ${ADM.periodo===v?'btn-accent':''}" type="button" onclick="ADM.periodo='${v}';carregarAbaAdmin()">${l}</button>`).join('')}
          </div>
        </div>
        <div class="kpi-grid">
          <div class="kpi-card"><div class="kpi-label">Faturamento Período</div><div class="kpi-val">${money(k.fatPeriodo)}</div><div class="kpi-sub">${k.pedidosPeriodo||0} pedidos</div></div>
          <div class="kpi-card"><div class="kpi-label">Ticket Médio</div><div class="kpi-val">${money(k.ticket)}</div><div class="kpi-sub">Taxa cancel.: ${Number(k.taxaCancelamento||0).toFixed(1)}%</div></div>
          <div class="kpi-card"><div class="kpi-label">Comandas Abertas</div><div class="kpi-val">${k.abertas}</div><div class="kpi-sub">Cancelados: ${k.canceladosPeriodo||0}</div></div>
          <div class="kpi-card"><div class="kpi-label">Campeão do Período</div><div class="kpi-val" style="font-size:1rem">${esc(k.pratoCampeaoNome || 'Sem vendas')}</div><div class="kpi-sub">${k.pratoCampeaoQtd || 0} un vendidas</div></div>
        </div>
        <div class="dash-cols">
          <div class="kpi-card">
            <strong>Pratos Mais Vendidos</strong>
            ${topPratos.length ? topPratos.map(p => `<div class="bar-row"><span>${esc(p.nome)}</span><div class="bar-track"><div class="bar-fill" style="width:${Math.round((Number(p.qtd)/maxQtd)*100)}%"></div></div><strong class="mono" style="text-align:right">${p.qtd} un</strong></div>`).join('') : '<p style="color:var(--muted);margin-top:8px">Sem vendas no período.</p>'}
          </div>
          <div class="kpi-card">
            <strong>Receita por Forma de Pagamento</strong>
            ${formas.length ? formas.map(f => `<div class="bar-row"><span>${esc(String(f.forma_pagamento).toUpperCase())}</span><div class="bar-track"><div class="bar-fill" style="width:${Math.round((Number(f.total)/totalFormas)*100)}%"></div></div><strong class="mono" style="text-align:right">${money(f.total)}</strong></div>`).join('') : '<p style="color:var(--muted);margin-top:8px">Sem pagamentos no período.</p>'}
          </div>
        </div>
        <div class="kpi-card">
          <strong>Faturamento por Hora (Pico Operacional)</strong>
          ${horas.length ? horas.map(h => `<div class="bar-row"><span>${esc(h.hora)}h</span><div class="bar-track"><div class="bar-fill" style="width:${Math.round((Number(h.total)/maxHora)*100)}%"></div></div><strong class="mono" style="text-align:right">${money(h.total)}</strong></div>`).join('') : '<p style="color:var(--muted);margin-top:8px">Sem dados horários.</p>'}
        </div>
      `;
    } else if (ADM.aba === 'mesas') {
      const d = await api('admin_mesas_listar', {}, 'GET');
      window._mesasCache = d.mesas;
      box.innerHTML = `
        <div style="display:flex;gap:8px;margin-bottom:12px;flex-wrap:wrap">
          <input class="input" id="mNum" placeholder="Nº" style="max-width:100px">
          <input class="input" id="mIdent" placeholder="Nome" style="max-width:180px">
          <button class="btn btn-sm btn-accent" type="button" onclick="salvarMesaAdmin()">Adicionar</button>
          <button class="btn btn-sm btn-cyan" type="button" onclick="imprimirTodosQR()">Imprimir Lote QR</button>
        </div>
        ${d.mesas.map(m=>`
          <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--line)">
            <strong>Mesa ${esc(m.numero)}</strong>
            <div style="display:flex;gap:6px">
              <button class="btn btn-sm btn-cyan" type="button" data-num="${esc(m.numero)}" data-tok="${esc(m.token)}" onclick="verQRFromBtn(this)">QR</button>
              <button class="btn btn-sm" type="button" onclick="renovarMesaAdmin(${Number(m.id)})">Renovar</button>
              <button class="btn btn-sm btn-danger" type="button" onclick="excluirItemAdmin('admin_mesa_excluir',${Number(m.id)},'mesa')">Excluir</button>
            </div>
          </div>`).join('')}
      `;
    } else if (ADM.aba === 'cardapio') {
      const [cats, prods] = await Promise.all([api('admin_categorias_listar',{},'GET'), api('admin_produtos_listar',{},'GET')]);
      box.innerHTML = `
        <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:12px">
          <input class="input" id="catNome" placeholder="Nova categoria" style="max-width:180px">
          <label class="btn btn-sm"><input type="checkbox" id="catBeb"> Bebida</label>
          <button class="btn btn-sm btn-accent" type="button" onclick="salvarCategoriaAdmin()">+ Categoria</button>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:14px">
          ${cats.categorias.map(c=>`<span class="pill">${esc(c.nome)} <button class="btn btn-sm btn-danger" type="button" style="padding:1px 6px;margin-left:4px" onclick="excluirItemAdmin('admin_categoria_excluir',${Number(c.id)},'categoria')">x</button></span>`).join('')}
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:14px">
          <select class="select" id="pCat" style="max-width:160px">${cats.categorias.map(c=>`<option value="${Number(c.id)}">${esc(c.nome)}</option>`).join('')}</select>
          <input class="input" id="pNome" placeholder="Produto" style="max-width:180px">
          <input class="input" type="number" step="0.01" id="pPreco" placeholder="Preço" style="max-width:100px">
          <label class="btn btn-sm"><input type="checkbox" id="pBeb"> Bebida</label>
          <button class="btn btn-sm btn-ok" type="button" onclick="salvarProdutoAdmin()">+ Produto</button>
        </div>
        ${prods.produtos.map(p=>`
          <div style="padding:10px 0;border-bottom:1px solid var(--line)">
            <div style="display:flex;justify-content:space-between;align-items:center">
              <div><strong>${esc(p.nome)}</strong> • <span class="mono">${money(p.preco)}</span></div>
              <button class="btn btn-sm btn-danger" type="button" onclick="excluirItemAdmin('admin_produto_excluir',${Number(p.id)},'produto')">Excluir</button>
            </div>
            <div style="display:flex;gap:6px;flex-wrap:wrap;margin-top:6px;align-items:center">
              ${DIAS_NOMES.map((dn,idx)=>`<label class="btn btn-sm"><input type="checkbox" class="dia_${Number(p.id)}" value="${idx}" ${(p.dias_semana||[]).includes(idx)?'checked':''}> ${dn}</label>`).join('')}
              <button class="btn btn-sm" type="button" onclick="setDiasPreset(${Number(p.id)},[1,2,3,4,5])">Úteis</button>
              <button class="btn btn-sm" type="button" onclick="setDiasPreset(${Number(p.id)},[0,6])">Fim de sem.</button>
              <button class="btn btn-sm" type="button" onclick="setDiasPreset(${Number(p.id)},[])">Todos</button>
              <button class="btn btn-sm btn-cyan" type="button" onclick="salvarDiasProduto(${Number(p.id)})">Salvar Agenda</button>
            </div>
          </div>
        `).join('')}
      `;
    } else {
      const d = await api('admin_usuarios_listar', {}, 'GET');
      box.innerHTML = `
        <div style="display:flex;gap:8px;margin-bottom:12px;flex-wrap:wrap">
          <input class="input" id="uNome" placeholder="Nome">
          <input class="input" id="uLogin" placeholder="Login">
          <select class="select" id="uPerfil"><option value="cozinha">Cozinha</option><option value="caixa">Caixa</option><option value="admin">Admin</option></select>
          <button class="btn btn-sm btn-accent" type="button" onclick="salvarUsuarioAdmin()">Criar</button>
        </div>` +
        d.usuarios.map(u=>`<div style="display:flex;justify-content:space-between;padding:6px 0;border-bottom:1px solid var(--line)"><span>${esc(u.login)} (${esc(u.perfil)}) ${Number(u.primeiro_acesso)?'<span class="pill pill-cyan">1º acesso</span>':''}</span>${u.login!=='admin'?`<button class="btn btn-sm btn-danger" type="button" onclick="excluirItemAdmin('admin_usuario_excluir',${Number(u.id)},'funcionário')">Excluir</button>`:''}</div>`).join('');
    }
  } catch (e) { toast(e.message, true); }
}

async function salvarMesaAdmin() {
  try { await api('admin_mesa_salvar', { numero: byId('mNum').value.trim(), identificacao: byId('mIdent').value.trim(), ativa: 1 }); carregarAbaAdmin(); }
  catch (e) { toast(e.message, true); }
}
async function renovarMesaAdmin(id) {
  try { await api('admin_mesa_renovar_token', { id }); carregarAbaAdmin(); }
  catch (e) { toast(e.message, true); }
}
async function salvarCategoriaAdmin() {
  try { await api('admin_categoria_salvar', { nome: byId('catNome').value.trim(), eh_bebida: byId('catBeb').checked ? 1 : 0, ativo: 1 }); carregarAbaAdmin(); }
  catch (e) { toast(e.message, true); }
}
async function salvarProdutoAdmin() {
  try { await api('admin_produto_salvar', { categoria_id: Number(byId('pCat').value), nome: byId('pNome').value.trim(), preco: Number(byId('pPreco').value), eh_bebida: byId('pBeb').checked ? 1 : 0, disponivel: 1 }); carregarAbaAdmin(); }
  catch (e) { toast(e.message, true); }
}
async function salvarUsuarioAdmin() {
  try { await api('admin_usuario_salvar', { nome: byId('uNome').value.trim(), login: byId('uLogin').value.trim(), perfil: byId('uPerfil').value, ativo: 1 }); carregarAbaAdmin(); }
  catch (e) { toast(e.message, true); }
}
function setDiasPreset(pid, dias) {
  document.querySelectorAll('.dia_'+pid).forEach(el => { el.checked = dias.includes(Number(el.value)); });
}
async function excluirItemAdmin(action, id, rotulo) {
  if (!confirm(`Deseja realmente excluir este(a) ${rotulo}?`)) return;
  try { await api(action, { id }); toast('Excluído com sucesso!'); carregarAbaAdmin(); } catch (e) { toast(e.message, true); }
}
async function salvarDiasProduto(pid) {
  try {
    const dias = [...document.querySelectorAll('.dia_'+pid+':checked')].map(el=>Number(el.value));
    await api('admin_produto_dias_salvar', { produto_id: pid, dias });
    toast('Agenda salva!');
  } catch (e) { toast(e.message, true); }
}

function verQRFromBtn(btn) {
  verQR(btn.dataset.num || '', btn.dataset.tok || '');
}
function verQR(numero, token) {
  const url = `${CFG.baseUrl}?pagina=cliente&mesa=${encodeURIComponent(token)}`;
  const rest = byId('topRestNome').textContent;
  abrirModal(`
    <div class="qr-card"><small>${esc(rest)}</small><h2>MESA ${esc(numero)}</h2><div id="qrBox" style="display:flex;justify-content:center;margin:12px 0"></div><strong>APONTE A CÂMERA DO CELULAR E FAÇA SEU PEDIDO</strong></div>
    <button class="btn btn-accent" type="button" style="margin-top:10px" id="btnPrintQr">Imprimir</button>
  `);
  byId('btnPrintQr').onclick = () => imprimirQRAtual(numero, rest);
  setTimeout(() => new QRCode(byId('qrBox'), { text: url, width: 210, height: 210 }), 50);
}
function imprimirQRAtual(numero, rest) {
  const src = qrCanvasToDataUrl(byId('qrBox'));
  imprimirHtml(`<div class="qr-card" style="max-width:360px;margin:0 auto"><small>${esc(rest)}</small><h2>MESA ${esc(numero)}</h2>${src?`<img src="${src}" style="width:220px;height:220px;margin:12px auto;display:block">`:''}<strong>APONTE A CÂMERA DO CELULAR E FAÇA SEU PEDIDO</strong></div>`);
}
function imprimirTodosQR() {
  const mesas = window._mesasCache || [], rest = byId('topRestNome').textContent;
  abrirModal(`
    <div class="qr-print-grid" id="qrBatchModal">${mesas.map(m=>`<div class="qr-card" data-numero="${esc(m.numero)}"><small>${esc(rest)}</small><h3>MESA ${esc(m.numero)}</h3><div class="qr-batch" data-url="${esc(CFG.baseUrl)}?pagina=cliente&mesa=${encodeURIComponent(m.token)}" style="display:flex;justify-content:center;margin:10px 0"></div><small>APONTE A CÂMERA DO CELULAR E FAÇA SEU PEDIDO</small></div>`).join('')}</div>
    <button class="btn btn-accent" type="button" style="margin-top:12px" id="btnPrintLoteQr">Imprimir Folha</button>
  `);
  byId('btnPrintLoteQr').onclick = () => imprimirLoteQR(rest);
  setTimeout(() => document.querySelectorAll('#qrBatchModal .qr-batch').forEach(el => new QRCode(el, { text: el.dataset.url, width: 155, height: 155 })), 50);
}
function imprimirLoteQR(rest) {
  const cards = [...document.querySelectorAll('#qrBatchModal .qr-card')].map(card => {
    const num = card.dataset.numero || '', src = qrCanvasToDataUrl(card.querySelector('.qr-batch'));
    return `<div class="qr-card"><small>${esc(rest)}</small><h3>MESA ${esc(num)}</h3>${src?`<img src="${src}" style="width:165px;height:165px;margin:10px auto;display:block">`:''}<small>APONTE A CÂMERA DO CELULAR E FAÇA SEU PEDIDO</small></div>`;
  }).join('');
  imprimirHtml(`<div class="qr-print-grid">${cards}</div>`);
}

function boot() {
  if (CFG.user && Number(CFG.user.primeiro_acesso) === 1 && CFG.pagina !== 'cliente') { renderAcesso(CFG.pagina); renderPasswordSetupModal(); return; }
  if (CFG.pagina === 'cliente') bootCliente();
  else if (CFG.pagina === 'cozinha') bootCozinha();
  else if (CFG.pagina === 'caixa') bootCaixa();
  else if (CFG.pagina === 'admin') bootAdmin();
  else renderAcesso();
  if (window.lucide) lucide.createIcons();
}
window.addEventListener('DOMContentLoaded', boot);
</script>
</body>
</html>
