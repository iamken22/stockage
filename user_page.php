<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit();
}
$user = $_SESSION['user'];
$roleLabels = [1=>'Administrateur', 2=>'Vendeur', 3=>'Gestionnaire de stock', 4=>'Superviseur'];
$roleLabel  = $roleLabels[$user['role_id_role']] ?? 'Utilisateur';
$avatarChar = strtoupper(substr($user['usermail'], 0, 1));
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MonStock — Consultation</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="dashboard.css">
</head>
<body class="dashboard-body">

<aside class="sidebar">
  <div class="sidebar-brand">
    <div class="brand-icon">
      <svg width="18" height="18" viewBox="0 0 22 22" fill="none">
        <rect x="1" y="1" width="8" height="8" rx="2" fill="white" opacity="0.9"/>
        <rect x="13" y="1" width="8" height="8" rx="2" fill="white" opacity="0.6"/>
        <rect x="1" y="13" width="8" height="8" rx="2" fill="white" opacity="0.6"/>
        <rect x="13" y="13" width="8" height="8" rx="2" fill="white" opacity="0.9"/>
      </svg>
    </div>
    <span class="brand-name">MonStock</span>
  </div>
  <nav class="sidebar-nav">
    <a href="#" class="nav-item active" data-tab="produits"><span class="nav-icon">📦</span> Produits</a>
    <a href="#" class="nav-item" data-tab="stocks"><span class="nav-icon">🗄️</span> Stocks</a>
    <a href="#" class="nav-item" data-tab="categories"><span class="nav-icon">🏷️</span> Catégories</a>
  </nav>
  <div class="sidebar-footer">
    <div class="user-info">
      <div class="user-avatar"><?php echo $avatarChar; ?></div>
      <div>
        <div class="user-email"><?php echo htmlspecialchars($user['usermail']); ?></div>
        <div class="user-role"><?php echo $roleLabel; ?></div>
      </div>
    </div>
    <a href="logout.php" class="btn-logout">Log-out</a>
  </div>
</aside>

<main class="dash-main">
  <div class="dash-header">
    <div>
      <h1 class="dash-title">Consultation <span class="badge-user">Lecture seule</span></h1>
      <p class="dash-sub">Consultez les produits, stocks et catégories disponibles.</p>
    </div>
  </div>

  <div class="readonly-notice">
    <span class="notice-icon">🔒</span>
    Connecté en tant que <strong><?php echo $roleLabel; ?></strong>. La modification est réservée aux administrateurs.
  </div>

  <section class="tab-section active" id="tab-produits">
    <div class="section-top">
      <h2 class="section-title">Produits</h2>
      <span class="count-badge" id="count-produits">—</span>
    </div>
    <div class="card">
      <table class="data-table" id="tbl-produits">
        <thead><tr><th>#</th><th>Nom du produit</th><th>Prix (FCFA)</th></tr></thead>
        <tbody><tr><td colspan="3" class="loading-cell">Chargement…</td></tr></tbody>
      </table>
    </div>
  </section>

  <section class="tab-section" id="tab-stocks">
    <div class="section-top">
      <h2 class="section-title">Stocks</h2>
      <span class="count-badge" id="count-stocks">—</span>
    </div>
    <div class="card">
      <table class="data-table" id="tbl-stocks">
        <thead><tr><th>#</th><th>Produit</th><th>Catégorie</th><th>Quantité</th><th>Date</th></tr></thead>
        <tbody><tr><td colspan="5" class="loading-cell">Chargement…</td></tr></tbody>
      </table>
    </div>
  </section>

  <section class="tab-section" id="tab-categories">
    <div class="section-top">
      <h2 class="section-title">Catégories</h2>
      <span class="count-badge" id="count-categories">—</span>
    </div>
    <div class="card">
      <table class="data-table" id="tbl-categories">
        <thead><tr><th>#</th><th>Nom de la catégorie</th></tr></thead>
        <tbody><tr><td colspan="2" class="loading-cell">Chargement…</td></tr></tbody>
      </table>
    </div>
  </section>
</main>

<script>
document.querySelectorAll('.nav-item').forEach(link => {
  link.addEventListener('click', e => {
    e.preventDefault();
    const tab = link.dataset.tab;
    document.querySelectorAll('.nav-item').forEach(l => l.classList.remove('active'));
    document.querySelectorAll('.tab-section').forEach(s => s.classList.remove('active'));
    link.classList.add('active');
    document.getElementById('tab-' + tab).classList.add('active');
  });
});

const API = 'api.php';
async function apiGet(params) {
  const res = await fetch(API + '?' + new URLSearchParams(params));
  return res.json();
}
function esc(v) { return String(v??'').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;'); }

async function loadProduits() {
  const rows = await apiGet({ entity:'produit' });
  const tbody = document.querySelector('#tbl-produits tbody');
  document.getElementById('count-produits').textContent = Array.isArray(rows) ? rows.length + ' produits' : '—';
  if (!Array.isArray(rows)||!rows.length) { tbody.innerHTML='<tr><td colspan="3" class="empty-cell">Aucun produit.</td></tr>'; return; }
  tbody.innerHTML = rows.map(r => `<tr><td class="id-col">${esc(r.idproduit)}</td><td>${esc(r.nom_produit)}</td><td>${esc(r.prix)} FCFA</td></tr>`).join('');
}
async function loadStocks() {
  const rows = await apiGet({ entity:'stock' });
  const tbody = document.querySelector('#tbl-stocks tbody');
  document.getElementById('count-stocks').textContent = Array.isArray(rows) ? rows.length + ' entrées' : '—';
  if (!Array.isArray(rows)||!rows.length) { tbody.innerHTML='<tr><td colspan="5" class="empty-cell">Aucun stock.</td></tr>'; return; }
  tbody.innerHTML = rows.map(r => `<tr><td class="id-col">${esc(r.idstock)}</td><td>${esc(r.nom_produit)}</td><td>${esc(r.nom_category)}</td><td>${esc(r.quanttity)}</td><td>${esc(r.date)}</td></tr>`).join('');
}
async function loadCategories() {
  const rows = await apiGet({ entity:'category' });
  const tbody = document.querySelector('#tbl-categories tbody');
  document.getElementById('count-categories').textContent = Array.isArray(rows) ? rows.length + ' catégories' : '—';
  if (!Array.isArray(rows)||!rows.length) { tbody.innerHTML='<tr><td colspan="2" class="empty-cell">Aucune catégorie.</td></tr>'; return; }
  tbody.innerHTML = rows.map(r => `<tr><td class="id-col">${esc(r.idcategory)}</td><td>${esc(r.nom_category)}</td></tr>`).join('');
}

loadProduits(); loadStocks(); loadCategories();
</script>
</body>
</html>
