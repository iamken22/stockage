<?php
session_start();
require_once 'config.php';

// ── Auth guard: admin only (role_id_role = 1) ─────────────────────
if (!isset($_SESSION['user']) || $_SESSION['user']['role_id_role'] != 1) {
    header('Location: index.php');
    exit();
}
$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MonStock — Admin</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="dashboard.css">
</head>
<body class="dashboard-body">

<!-- ── Sidebar ───────────────────────────────────────────── -->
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
    <a href="#" class="nav-item active" data-tab="produits">
      <span class="nav-icon">📦</span> Produits
    </a>
    <a href="#" class="nav-item" data-tab="stocks">
      <span class="nav-icon">🗄️</span> Stocks
    </a>
    <a href="#" class="nav-item" data-tab="categories">
      <span class="nav-icon">🏷️</span> Catégories
    </a>
  </nav>

  <div class="sidebar-footer">
    <div class="user-info">
      <div class="user-avatar">A</div>
      <div>
        <div class="user-email"><?php echo htmlspecialchars($user['usermail']); ?></div>
        <div class="user-role">Administrateur</div>
      </div>
    </div>
    <a href="logout.php" class="btn-logout">Déconnexion</a>
  </div>
</aside>

<!-- ── Main ──────────────────────────────────────────────── -->
<main class="dash-main">
  <div class="dash-header">
    <div>
      <h1 class="dash-title">Tableau de bord <span class="badge-admin">Admin</span></h1>
      <p class="dash-sub">Gérez vos produits, stocks et catégories.</p>
    </div>
  </div>

  <div class="notif" id="notif"></div>

  <!-- PRODUITS -->
  <section class="tab-section active" id="tab-produits">
    <div class="section-top">
      <h2 class="section-title">Produits</h2>
      <button class="btn btn-primary" onclick="openModal('produit')">+ Nouveau produit</button>
    </div>
    <div class="card">
      <table class="data-table" id="tbl-produits">
        <thead><tr><th>#</th><th>Nom du produit</th><th>Prix (DH)</th><th>Actions</th></tr></thead>
        <tbody><tr><td colspan="4" class="loading-cell">Chargement…</td></tr></tbody>
      </table>
    </div>
  </section>

  <!-- STOCKS -->
  <section class="tab-section" id="tab-stocks">
    <div class="section-top">
      <h2 class="section-title">Stocks</h2>
      <button class="btn btn-primary" onclick="openModal('stock')">+ Nouveau stock</button>
    </div>
    <div class="card">
      <table class="data-table" id="tbl-stocks">
        <thead><tr><th>#</th><th>Produit</th><th>Catégorie</th><th>Quantité</th><th>Date</th><th>Actions</th></tr></thead>
        <tbody><tr><td colspan="6" class="loading-cell">Chargement…</td></tr></tbody>
      </table>
    </div>
  </section>

  <!-- CATEGORIES -->
  <section class="tab-section" id="tab-categories">
    <div class="section-top">
      <h2 class="section-title">Catégories</h2>
      <button class="btn btn-primary" onclick="openModal('category')">+ Nouvelle catégorie</button>
    </div>
    <div class="card">
      <table class="data-table" id="tbl-categories">
        <thead><tr><th>#</th><th>Nom de la catégorie</th><th>Actions</th></tr></thead>
        <tbody><tr><td colspan="3" class="loading-cell">Chargement…</td></tr></tbody>
      </table>
    </div>
  </section>
</main>

<!-- ── Modals ─────────────────────────────────────────────── -->
<div class="modal-overlay" id="modal-overlay" onclick="closeModal()"></div>

<!-- Produit modal -->
<div class="modal" id="modal-produit">
  <div class="modal-header">
    <h3 id="modal-produit-title">Nouveau produit</h3>
    <button class="modal-close" onclick="closeModal()">✕</button>
  </div>
  <form onsubmit="submitProduit(event)">
    <input type="hidden" id="produit-id">
    <div class="field"><label>Nom du produit</label>
      <input type="text" id="produit-nom" placeholder="Ex: Clavier mécanique" required></div>
    <div class="field"><label>Prix (DH)</label>
      <input type="number" id="produit-prix" placeholder="Ex: 450" min="0" required></div>
    <div class="modal-actions">
      <button type="button" class="btn btn-ghost" onclick="closeModal()">Annuler</button>
      <button type="submit" class="btn btn-primary" id="produit-submit-btn">Créer</button>
    </div>
  </form>
</div>

<!-- Stock modal -->
<div class="modal" id="modal-stock">
  <div class="modal-header">
    <h3 id="modal-stock-title">Nouveau stock</h3>
    <button class="modal-close" onclick="closeModal()">✕</button>
  </div>
  <form onsubmit="submitStock(event)">
    <input type="hidden" id="stock-id">
    <div class="field"><label>Produit</label>
      <select id="stock-produit" required><option value="">— Sélectionner —</option></select></div>
    <div class="field"><label>Catégorie</label>
      <select id="stock-category" required><option value="">— Sélectionner —</option></select></div>
    <div class="field"><label>Quantité</label>
      <input type="number" id="stock-qty" placeholder="Ex: 100" min="0" required></div>
    <div class="field"><label>Date</label>
      <input type="date" id="stock-date" required></div>
    <div class="modal-actions">
      <button type="button" class="btn btn-ghost" onclick="closeModal()">Annuler</button>
      <button type="submit" class="btn btn-primary" id="stock-submit-btn">Créer</button>
    </div>
  </form>
</div>

<!-- Category modal -->
<div class="modal" id="modal-category">
  <div class="modal-header">
    <h3 id="modal-category-title">Nouvelle catégorie</h3>
    <button class="modal-close" onclick="closeModal()">✕</button>
  </div>
  <form onsubmit="submitCategory(event)">
    <input type="hidden" id="category-id">
    <div class="field"><label>Nom de la catégorie</label>
      <input type="text" id="category-nom" placeholder="Ex: Électronique" required></div>
    <div class="modal-actions">
      <button type="button" class="btn btn-ghost" onclick="closeModal()">Annuler</button>
      <button type="submit" class="btn btn-primary" id="category-submit-btn">Créer</button>
    </div>
  </form>
</div>

<!-- Delete confirm -->
<div class="modal" id="modal-delete">
  <div class="modal-header">
    <h3>Confirmer la suppression</h3>
    <button class="modal-close" onclick="closeModal()">✕</button>
  </div>
  <p style="margin:8px 0 24px;color:#888">Cette action est irréversible.</p>
  <div class="modal-actions">
    <button class="btn btn-ghost" onclick="closeModal()">Annuler</button>
    <button class="btn btn-danger-sm" id="confirm-delete-btn">Supprimer</button>
  </div>
</div>

<script>
// Tab nav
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

// Notify
let nT;
function notify(msg, type='ok') {
  const el = document.getElementById('notif');
  el.className = 'notif ' + type + ' show';
  el.textContent = msg;
  clearTimeout(nT);
  nT = setTimeout(() => el.classList.remove('show'), 4000);
}

// Modal
function openModal(name) {
  document.getElementById('modal-overlay').classList.add('show');
  document.getElementById('modal-' + name).classList.add('show');
}
function closeModal() {
  document.querySelectorAll('.modal, .modal-overlay').forEach(m => m.classList.remove('show'));
}

// API helpers
const API = 'api.php';
async function apiGet(params) {
  const res = await fetch(API + '?' + new URLSearchParams(params));
  return res.json();
}
async function apiPost(data) {
  const res = await fetch(API, { method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify(data) });
  return res.json();
}
function esc(v) { return String(v??'').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;'); }

// ── PRODUITS ─────────────────────────────────────────────────
async function loadProduits() {
  const rows = await apiGet({ entity:'produit' });
  const tbody = document.querySelector('#tbl-produits tbody');
  if (!Array.isArray(rows) || !rows.length) {
    tbody.innerHTML = '<tr><td colspan="4" class="empty-cell">Aucun produit enregistré.</td></tr>'; return;
  }
  tbody.innerHTML = rows.map(r => `<tr>
    <td class="id-col">${esc(r.idproduit)}</td>
    <td>${esc(r.nom_produit)}</td>
    <td>${esc(r.prix)} FCFA</td>
    <td class="actions-cell">
      <button class="btn btn-edit" onclick="editProduit(${r.idproduit},'${esc(r.nom_produit)}',${r.prix})">Modifier</button>
      <button class="btn btn-danger-sm" onclick="deleteProduit(${r.idproduit})">Supprimer</button>
    </td></tr>`).join('');
}
function editProduit(id, nom, prix) {
  document.getElementById('produit-id').value   = id;
  document.getElementById('produit-nom').value  = nom;
  document.getElementById('produit-prix').value = prix;
  document.getElementById('modal-produit-title').textContent = 'Modifier le produit #'+id;
  document.getElementById('produit-submit-btn').textContent  = 'Mettre à jour';
  openModal('produit');
}
function deleteProduit(id) {
  document.getElementById('confirm-delete-btn').onclick = async () => {
    const r = await apiPost({ action:'delete', entity:'produit', id });
    closeModal(); notify(r.message||r.error, r.error?'err':'ok'); loadProduits();
  };
  openModal('delete');
}
async function submitProduit(e) {
  e.preventDefault();
  const id = document.getElementById('produit-id').value;
  const r  = await apiPost({ action: id?'update':'create', entity:'produit', id:id||undefined,
    nom_produit: document.getElementById('produit-nom').value.trim(),
    prix: document.getElementById('produit-prix').value });
  closeModal();
  document.getElementById('produit-id').value = '';
  document.getElementById('produit-nom').value = '';
  document.getElementById('produit-prix').value = '';
  document.getElementById('produit-submit-btn').textContent = 'Créer';
  document.getElementById('modal-produit-title').textContent = 'Nouveau produit';
  notify(r.message||r.error, r.error?'err':'ok'); loadProduits();
}

// ── CATEGORIES ────────────────────────────────────────────────
async function loadCategories() {
  const rows = await apiGet({ entity:'category' });
  const tbody = document.querySelector('#tbl-categories tbody');
  if (!Array.isArray(rows)||!rows.length) {
    tbody.innerHTML='<tr><td colspan="3" class="empty-cell">Aucune catégorie.</td></tr>'; return;
  }
  tbody.innerHTML = rows.map(r => `<tr>
    <td class="id-col">${esc(r.idcategory)}</td>
    <td>${esc(r.nom_category)}</td>
    <td class="actions-cell">
      <button class="btn btn-edit" onclick="editCategory(${r.idcategory},'${esc(r.nom_category)}')">Modifier</button>
      <button class="btn btn-danger-sm" onclick="deleteCategory(${r.idcategory})">Supprimer</button>
    </td></tr>`).join('');
  // repopulate stock select
  const sel = document.getElementById('stock-category');
  sel.innerHTML = '<option value="">— Sélectionner —</option>' +
    rows.map(r => `<option value="${r.idcategory}">${esc(r.nom_category)}</option>`).join('');
}
function editCategory(id, nom) {
  document.getElementById('category-id').value  = id;
  document.getElementById('category-nom').value = nom;
  document.getElementById('modal-category-title').textContent = 'Modifier la catégorie #'+id;
  document.getElementById('category-submit-btn').textContent  = 'Mettre à jour';
  openModal('category');
}
function deleteCategory(id) {
  document.getElementById('confirm-delete-btn').onclick = async () => {
    const r = await apiPost({ action:'delete', entity:'category', id });
    closeModal(); notify(r.message||r.error, r.error?'err':'ok'); loadCategories();
  };
  openModal('delete');
}
async function submitCategory(e) {
  e.preventDefault();
  const id = document.getElementById('category-id').value;
  const r  = await apiPost({ action: id?'update':'create', entity:'category', id:id||undefined,
    nom_category: document.getElementById('category-nom').value.trim() });
  closeModal();
  document.getElementById('category-id').value  = '';
  document.getElementById('category-nom').value = '';
  document.getElementById('category-submit-btn').textContent  = 'Créer';
  document.getElementById('modal-category-title').textContent = 'Nouvelle catégorie';
  notify(r.message||r.error, r.error?'err':'ok'); loadCategories();
}

// ── STOCKS ────────────────────────────────────────────────────
async function loadStocks() {
  const rows = await apiGet({ entity:'stock' });
  const tbody = document.querySelector('#tbl-stocks tbody');
  if (!Array.isArray(rows)||!rows.length) {
    tbody.innerHTML='<tr><td colspan="6" class="empty-cell">Aucun stock enregistré.</td></tr>'; return;
  }
  tbody.innerHTML = rows.map(r => `<tr>
    <td class="id-col">${esc(r.idstock)}</td>
    <td>${esc(r.nom_produit)}</td>
    <td>${esc(r.nom_category)}</td>
    <td>${esc(r.quanttity)}</td>
    <td>${esc(r.date)}</td>
    <td class="actions-cell">
      <button class="btn btn-edit" onclick='editStock(${JSON.stringify(r)})'>Modifier</button>
      <button class="btn btn-danger-sm" onclick="deleteStock(${r.idstock})">Supprimer</button>
    </td></tr>`).join('');
}
async function populateProduitSelect() {
  const rows = await apiGet({ entity:'produit' });
  const sel  = document.getElementById('stock-produit');
  sel.innerHTML = '<option value="">— Sélectionner —</option>' +
    (Array.isArray(rows)?rows:[]).map(r => `<option value="${r.idproduit}">${esc(r.nom_produit)}</option>`).join('');
}
function editStock(r) {
  document.getElementById('stock-id').value        = r.idstock;
  document.getElementById('stock-produit').value   = r.produit_idproduit;
  document.getElementById('stock-category').value  = r.category_idcategory;
  document.getElementById('stock-qty').value       = r.quanttity;
  document.getElementById('stock-date').value      = r.date;
  document.getElementById('modal-stock-title').textContent = 'Modifier le stock #'+r.idstock;
  document.getElementById('stock-submit-btn').textContent  = 'Mettre à jour';
  openModal('stock');
}
function deleteStock(id) {
  document.getElementById('confirm-delete-btn').onclick = async () => {
    const r = await apiPost({ action:'delete', entity:'stock', id });
    closeModal(); notify(r.message||r.error, r.error?'err':'ok'); loadStocks();
  };
  openModal('delete');
}
async function submitStock(e) {
  e.preventDefault();
  const id = document.getElementById('stock-id').value;
  const r  = await apiPost({ action: id?'update':'create', entity:'stock', id:id||undefined,
    produit_idproduit:   document.getElementById('stock-produit').value,
    category_idcategory: document.getElementById('stock-category').value,
    quanttity: document.getElementById('stock-qty').value,
    date:      document.getElementById('stock-date').value });
  closeModal();
  document.getElementById('stock-id').value = '';
  document.getElementById('form-stock') && document.getElementById('form-stock').reset();
  document.getElementById('stock-submit-btn').textContent  = 'Créer';
  document.getElementById('modal-stock-title').textContent = 'Nouveau stock';
  notify(r.message||r.error, r.error?'err':'ok'); loadStocks();
}

// Boot
loadProduits(); loadCategories(); loadStocks(); populateProduitSelect();
</script>
</body>
</html>
