<?php
// ─────────────────────────────────────────────
//  api.php — CRUD API for MonStock
//  GET  : read (open to any logged-in user)
//  POST : create / update / delete (admin only)
// ─────────────────────────────────────────────

session_start();
header('Content-Type: application/json');

require_once 'config.php';

// ── Auth: must be logged in ────────────────────────────────
if (!isset($_SESSION['user'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Non authentifié.']);
    exit;
}

$user    = $_SESSION['user'];
$isAdmin = ($user['role_id_role'] == 1);

function respond($data, int $status = 200): void {
    http_response_code($status);
    echo json_encode($data);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];
$entity = trim($_GET['entity'] ?? '');

// ══════════════════════════════════════════════
//  GET — read (all roles allowed)
// ══════════════════════════════════════════════
if ($method === 'GET') {
    switch ($entity) {

        case 'produit':
            $rows = $conn->query("SELECT * FROM `produit` ORDER BY `idproduit` DESC");
            respond($rows->fetch_all(MYSQLI_ASSOC));

        case 'category':
            $rows = $conn->query("SELECT * FROM `category` ORDER BY `idcategory` ASC");
            respond($rows->fetch_all(MYSQLI_ASSOC));

        case 'stock':
            $rows = $conn->query("
                SELECT s.*, p.nom_produit, c.nom_category
                FROM `stock` s
                JOIN `produit`  p ON p.idproduit  = s.produit_idproduit
                JOIN `category` c ON c.idcategory = s.category_idcategory
                ORDER BY s.idstock DESC
            ");
            respond($rows->fetch_all(MYSQLI_ASSOC));

        default:
            respond(['error' => 'Entité inconnue.'], 400);
    }
}

// ══════════════════════════════════════════════
//  POST — write (admin only)
// ══════════════════════════════════════════════
if ($method === 'POST') {

    // ── Admin guard ────────────────────────────
    if (!$isAdmin) {
        respond(['error' => 'Accès refusé. Droits administrateur requis.'], 403);
    }

    $body   = json_decode(file_get_contents('php://input'), true) ?? [];
    $action = $body['action'] ?? '';
    $entity = $body['entity'] ?? '';

    // ── PRODUIT ───────────────────────────────
    if ($entity === 'produit') {

        if ($action === 'create') {
            $nom  = trim($body['nom_produit'] ?? '');
            $prix = (int)($body['prix'] ?? 0);
            if ($nom === '') respond(['error' => 'Le nom est requis.'], 400);
            $stmt = $conn->prepare("INSERT INTO `produit` (`nom_produit`, `prix`) VALUES (?, ?)");
            $stmt->bind_param("si", $nom, $prix);
            $stmt->execute();
            respond(['message' => 'Produit créé.', 'id' => $conn->insert_id], 201);
        }

        if ($action === 'update') {
            $id   = (int)($body['id'] ?? 0);
            $nom  = trim($body['nom_produit'] ?? '');
            $prix = (int)($body['prix'] ?? 0);
            if (!$id || $nom === '') respond(['error' => 'ID et nom requis.'], 400);
            $stmt = $conn->prepare("UPDATE `produit` SET `nom_produit`=?, `prix`=? WHERE `idproduit`=?");
            $stmt->bind_param("sii", $nom, $prix, $id);
            $stmt->execute();
            respond(['message' => 'Produit mis à jour.']);
        }

        if ($action === 'delete') {
            $id = (int)($body['id'] ?? 0);
            if (!$id) respond(['error' => 'ID requis.'], 400);
            $stmt = $conn->prepare("DELETE FROM `produit` WHERE `idproduit`=?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            respond(['message' => 'Produit supprimé.']);
        }
    }

    // ── CATEGORY ──────────────────────────────
    if ($entity === 'category') {

        if ($action === 'create') {
            $nom = trim($body['nom_category'] ?? '');
            if ($nom === '') respond(['error' => 'Le nom est requis.'], 400);
            $stmt = $conn->prepare("INSERT INTO `category` (`nom_category`) VALUES (?)");
            $stmt->bind_param("s", $nom);
            $stmt->execute();
            respond(['message' => 'Catégorie créée.', 'id' => $conn->insert_id], 201);
        }

        if ($action === 'update') {
            $id  = (int)($body['id'] ?? 0);
            $nom = trim($body['nom_category'] ?? '');
            if (!$id || $nom === '') respond(['error' => 'ID et nom requis.'], 400);
            $stmt = $conn->prepare("UPDATE `category` SET `nom_category`=? WHERE `idcategory`=?");
            $stmt->bind_param("si", $nom, $id);
            $stmt->execute();
            respond(['message' => 'Catégorie mise à jour.']);
        }

        if ($action === 'delete') {
            $id = (int)($body['id'] ?? 0);
            if (!$id) respond(['error' => 'ID requis.'], 400);
            $stmt = $conn->prepare("DELETE FROM `category` WHERE `idcategory`=?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            respond(['message' => 'Catégorie supprimée.']);
        }
    }

    // ── STOCK ─────────────────────────────────
    if ($entity === 'stock') {

        if ($action === 'create') {
            $pid  = (int)($body['produit_idproduit']   ?? 0);
            $cid  = (int)($body['category_idcategory'] ?? 0);
            $qty  = (int)($body['quanttity']            ?? 0);
            $date = trim($body['date']                  ?? '');
            if (!$pid || !$cid || !$date) respond(['error' => 'Produit, catégorie et date sont requis.'], 400);
            $stmt = $conn->prepare(
                "INSERT INTO `stock` (`quanttity`, `date`, `produit_idproduit`, `category_idcategory`) VALUES (?, ?, ?, ?)"
            );
            $stmt->bind_param("isii", $qty, $date, $pid, $cid);
            $stmt->execute();
            respond(['message' => 'Stock créé.', 'id' => $conn->insert_id], 201);
        }

        if ($action === 'update') {
            $id   = (int)($body['id']                   ?? 0);
            $pid  = (int)($body['produit_idproduit']    ?? 0);
            $cid  = (int)($body['category_idcategory']  ?? 0);
            $qty  = (int)($body['quanttity']             ?? 0);
            $date = trim($body['date']                   ?? '');
            if (!$id) respond(['error' => 'ID requis.'], 400);
            $stmt = $conn->prepare(
                "UPDATE `stock` SET `quanttity`=?, `date`=?, `produit_idproduit`=?, `category_idcategory`=? WHERE `idstock`=?"
            );
            $stmt->bind_param("isiii", $qty, $date, $pid, $cid, $id);
            $stmt->execute();
            respond(['message' => 'Stock mis à jour.']);
        }

        if ($action === 'delete') {
            $id = (int)($body['id'] ?? 0);
            if (!$id) respond(['error' => 'ID requis.'], 400);
            $stmt = $conn->prepare("DELETE FROM `stock` WHERE `idstock`=?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            respond(['message' => 'Stock supprimé.']);
        }
    }

    respond(['error' => 'Action ou entité inconnue.'], 400);
}

respond(['error' => 'Méthode non autorisée.'], 405);
