<?php
session_start();
require_once '../config.php';

// Déconnexion
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: index.php');
    exit;
}

// Login
$erreur_login = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    $stmt = $connexion->prepare("SELECT id, username, password FROM admins WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $admin = $result->fetch_assoc();
        if (password_verify($password, $admin['password'])) {
            $_SESSION['admin_connecte'] = true;
            $_SESSION['admin_id']       = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            header('Location: index.php');
            exit;
        } else {
            $erreur_login = "Mot de passe incorrect.";
        }
    } else {
        $erreur_login = "Identifiant introuvable.";
    }
}

$est_connecte = isset($_SESSION['admin_connecte']) && $_SESSION['admin_connecte'] === true;

if ($est_connecte) {
    $onglet = $_GET['onglet'] ?? 'reservations';

    // Changer statut réservation
    if (isset($_GET['statut'], $_GET['id'])) {
        $s  = htmlspecialchars($_GET['statut']);
        $id = intval($_GET['id']);
        $upd = $connexion->prepare("UPDATE reservations SET statut=? WHERE id=?");
        $upd->bind_param("si", $s, $id);
        $upd->execute();
        header("Location: index.php?onglet=reservations");
        exit;
    }

    // Marquer message lu
    if (isset($_GET['lu'], $_GET['id'])) {
        $id = intval($_GET['id']);
        $connexion->query("UPDATE contacts SET lu=1 WHERE id=$id");
        header("Location: index.php?onglet=contacts");
        exit;
    }

    $stats = [
        'reservations' => $connexion->query("SELECT COUNT(*) as t FROM reservations")->fetch_assoc()['t'],
        'contacts'     => $connexion->query("SELECT COUNT(*) as t FROM contacts WHERE lu=0")->fetch_assoc()['t'],
        'excursions'   => $connexion->query("SELECT COUNT(*) as t FROM excursions")->fetch_assoc()['t'],
        'confirmes'    => $connexion->query("SELECT COUNT(*) as t FROM reservations WHERE statut='confirme'")->fetch_assoc()['t'],
    ];
    $reservations = $connexion->query("SELECT * FROM reservations ORDER BY date_creation DESC")->fetch_all(MYSQLI_ASSOC);
    $contacts     = $connexion->query("SELECT * FROM contacts ORDER BY date_envoi DESC")->fetch_all(MYSQLI_ASSOC);
    $excursions   = $connexion->query("SELECT * FROM excursions ORDER BY date_creation DESC")->fetch_all(MYSQLI_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin — Love Holidays Tunisia</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Playfair+Display:wght@600&display=swap" rel="stylesheet">
    <style>
        :root {
            --navy:   #0f2035;
            --navy2:  #1a3a52;
            --navy3:  #234d6e;
            --accent: #e8622a;
            --acc2:   #ff8c5a;
            --gold:   #f0a500;
            --green:  #1a9e6e;
            --red:    #d63031;
            --bg:     #f4f6f9;
            --card:   #ffffff;
            --border: #e4e9f0;
            --text:   #1a1a2e;
            --muted:  #6b7a99;
            --sidebar-w: 240px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
        }

        /* ===== LOGIN PAGE ===== */
        .login-page {
            min-height: 100vh;
            display: flex;
            background: var(--navy);
            overflow: hidden;
        }
        .login-left {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
            position: relative;
        }
        .login-left::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse at 20% 50%, rgba(232,98,42,0.15) 0%, transparent 60%),
                radial-gradient(ellipse at 80% 20%, rgba(26,62,82,0.4) 0%, transparent 50%);
        }
        .login-brand {
            position: relative;
            text-align: center;
            color: white;
        }
        .login-brand .logo-ring {
            width: 80px; height: 80px;
            border-radius: 50%;
            border: 2px solid rgba(232,98,42,0.6);
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 24px;
            font-size: 32px;
        }
        .login-brand h1 {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            margin-bottom: 10px;
            line-height: 1.2;
        }
        .login-brand p { color: rgba(255,255,255,.5); font-size: 14px; }

        .login-right {
            width: 420px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px 50px;
        }
        .login-form-wrap { width: 100%; }
        .login-form-wrap h2 {
            font-size: 24px;
            font-weight: 600;
            color: var(--navy);
            margin-bottom: 6px;
        }
        .login-form-wrap .sub {
            color: var(--muted);
            font-size: 14px;
            margin-bottom: 36px;
        }
        .field { margin-bottom: 20px; }
        .field label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: var(--navy2);
            margin-bottom: 8px;
            letter-spacing: .3px;
        }
        .field input {
            width: 100%;
            padding: 13px 16px;
            border: 1.5px solid var(--border);
            border-radius: 10px;
            font-size: 15px;
            font-family: inherit;
            color: var(--text);
            transition: border .2s, box-shadow .2s;
            outline: none;
        }
        .field input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(232,98,42,.1);
        }
        .btn-login {
            width: 100%;
            padding: 14px;
            background: var(--navy);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            transition: background .2s, transform .1s;
            margin-top: 8px;
        }
        .btn-login:hover { background: var(--navy3); }
        .btn-login:active { transform: scale(.99); }
        .err-box {
            background: #fff0ed;
            border: 1px solid #fbd0c3;
            border-radius: 8px;
            padding: 12px 16px;
            color: var(--accent);
            font-size: 13px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* ===== DASHBOARD LAYOUT ===== */
        .layout { display: flex; min-height: 100vh; }

        /* Sidebar */
        .sidebar {
            width: var(--sidebar-w);
            background: var(--navy);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            z-index: 50;
            overflow-y: auto;
        }
        .sidebar-logo {
            padding: 28px 24px 20px;
            border-bottom: 1px solid rgba(255,255,255,.08);
        }
        .sidebar-logo span {
            font-family: 'Playfair Display', serif;
            color: white;
            font-size: 16px;
            line-height: 1.3;
            display: block;
        }
        .sidebar-logo small {
            color: var(--accent);
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .sidebar-nav { padding: 20px 12px; flex: 1; }
        .nav-label {
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: rgba(255,255,255,.3);
            padding: 0 12px;
            margin: 16px 0 8px;
        }
        .nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 11px 14px;
            border-radius: 8px;
            color: rgba(255,255,255,.6);
            text-decoration: none;
            font-size: 14px;
            font-weight: 400;
            transition: all .2s;
            cursor: pointer;
            margin-bottom: 2px;
            position: relative;
        }
        .nav-item:hover { background: rgba(255,255,255,.07); color: white; }
        .nav-item.active {
            background: var(--accent);
            color: white;
            font-weight: 500;
        }
        .nav-item .icon { font-size: 16px; width: 20px; text-align: center; }
        .nav-badge {
            margin-left: auto;
            background: var(--accent);
            color: white;
            font-size: 10px;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 20px;
            min-width: 20px;
            text-align: center;
        }
        .nav-item.active .nav-badge { background: rgba(255,255,255,.3); }

        .sidebar-footer {
            padding: 16px 12px;
            border-top: 1px solid rgba(255,255,255,.08);
        }
        .logout-btn {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 11px 14px;
            border-radius: 8px;
            color: rgba(255,255,255,.5);
            text-decoration: none;
            font-size: 14px;
            transition: all .2s;
            width: 100%;
        }
        .logout-btn:hover { background: rgba(214,48,49,.15); color: #ff6b6b; }

        /* Main content */
        .main {
            margin-left: var(--sidebar-w);
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Top bar */
        .topbar {
            background: white;
            border-bottom: 1px solid var(--border);
            padding: 0 32px;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 40;
        }
        .topbar-title { font-size: 18px; font-weight: 600; color: var(--navy); }
        .topbar-right { display: flex; align-items: center; gap: 16px; }
        .admin-chip {
            display: flex;
            align-items: center;
            gap: 8px;
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 6px 14px 6px 8px;
            font-size: 13px;
            font-weight: 500;
            color: var(--navy2);
        }
        .admin-avatar {
            width: 28px; height: 28px;
            border-radius: 50%;
            background: var(--navy);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 700;
        }

        /* Content area */
        .content { padding: 28px 32px; flex: 1; }

        /* Stats cards */
        .stats-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 28px;
        }
        .stat {
            background: var(--card);
            border-radius: 14px;
            padding: 22px 24px;
            border: 1px solid var(--border);
            position: relative;
            overflow: hidden;
            transition: transform .2s, box-shadow .2s;
        }
        .stat:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(0,0,0,.08); }
        .stat::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            background: var(--stat-color, var(--accent));
        }
        .stat-icon {
            font-size: 22px;
            margin-bottom: 12px;
            display: block;
        }
        .stat-val {
            font-size: 36px;
            font-weight: 600;
            color: var(--navy);
            line-height: 1;
            margin-bottom: 6px;
        }
        .stat-lbl { font-size: 13px; color: var(--muted); }

        /* Table card */
        .table-card {
            background: var(--card);
            border-radius: 14px;
            border: 1px solid var(--border);
            overflow: hidden;
        }
        .table-card-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .table-card-header h3 {
            font-size: 15px;
            font-weight: 600;
            color: var(--navy);
        }
        .count-chip {
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 3px 12px;
            font-size: 12px;
            font-weight: 600;
            color: var(--muted);
        }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        thead th {
            background: #f8fafc;
            padding: 12px 16px;
            text-align: left;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: .6px;
            text-transform: uppercase;
            color: var(--muted);
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }
        tbody td {
            padding: 14px 16px;
            font-size: 13px;
            color: var(--text);
            border-bottom: 1px solid #f0f4f8;
            vertical-align: middle;
        }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover td { background: #fafcff; }

        /* Badges */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }
        .badge::before { content: ''; width: 6px; height: 6px; border-radius: 50%; }
        .b-att  { background: #fff8e6; color: #b8860b; }
        .b-att::before  { background: #f0a500; }
        .b-con  { background: #e6f9f2; color: #0d6e4a; }
        .b-con::before  { background: var(--green); }
        .b-ann  { background: #fef0f0; color: #c0392b; }
        .b-ann::before  { background: var(--red); }
        .b-nl   { background: #eef4ff; color: #2563eb; }
        .b-nl::before   { background: #3b82f6; }
        .b-lu   { background: #f4f6f9; color: var(--muted); }
        .b-lu::before   { background: var(--muted); }

        /* Action buttons */
        .act-btn {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 500;
            text-decoration: none;
            font-family: inherit;
            border: none;
            cursor: pointer;
            transition: opacity .15s, transform .1s;
            white-space: nowrap;
        }
        .act-btn:hover { opacity: .85; transform: translateY(-1px); }
        .act-confirm { background: var(--navy); color: white; }
        .act-cancel  { background: #fef0f0; color: var(--red); border: 1px solid #fbd0c8; }
        .act-read    { background: #eef4ff; color: #2563eb; border: 1px solid #c7d9ff; }

        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--muted);
        }
        .empty-state .empty-icon { font-size: 40px; margin-bottom: 12px; }
        .empty-state p { font-size: 14px; }

        /* Message cell */
        .msg-cell {
            max-width: 200px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Tabs inside content (alternative to sidebar nav) */
        .inline-tabs {
            display: none; /* hidden — navigation via sidebar */
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .stats-row { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 768px) {
            .sidebar { width: 60px; }
            .sidebar-logo span, .sidebar-logo small,
            .nav-item span, .nav-label, .logout-btn span { display: none; }
            .nav-item { justify-content: center; padding: 12px; }
            .nav-badge { display: none; }
            .main { margin-left: 60px; }
            .stats-row { grid-template-columns: 1fr 1fr; }
            .content { padding: 16px; }
            .topbar { padding: 0 16px; }
        }
    </style>
</head>
<body>

<?php if (!$est_connecte): ?>
<!-- ==================== PAGE LOGIN ==================== -->
<div class="login-page">
    <div class="login-left">
        <div class="login-brand">
            <div class="logo-ring">✈</div>
            <h1>Love Holidays<br>Tunisia</h1>
            <p>Panneau d'administration sécurisé</p>
        </div>
    </div>
    <div class="login-right">
        <div class="login-form-wrap">
            <h2>Connexion admin</h2>
            <p class="sub">Accès réservé au personnel autorisé</p>

            <?php if ($erreur_login): ?>
                <div class="err-box">⚠ <?= htmlspecialchars($erreur_login) ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="field">
                    <label>Nom d'utilisateur</label>
                    <input type="text" name="username" required autofocus placeholder="admin">
                </div>
                <div class="field">
                    <label>Mot de passe</label>
                    <input type="password" name="password" required placeholder="••••••••">
                </div>
                <button type="submit" name="login" class="btn-login">Se connecter →</button>
            </form>
        </div>
    </div>
</div>

<?php else: ?>
<!-- ==================== DASHBOARD ==================== -->
<div class="layout">

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-logo">
            <small>Administration</small>
            <span>Love Holidays<br>Tunisia</span>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-label">Gestion</div>

            <a href="?onglet=reservations"
               class="nav-item <?= $onglet==='reservations'?'active':'' ?>">
                <span class="icon">✈</span>
                <span>Réservations</span>
                <?php if ($stats['reservations'] > 0): ?>
                    <span class="nav-badge"><?= $stats['reservations'] ?></span>
                <?php endif; ?>
            </a>

            <a href="?onglet=contacts"
               class="nav-item <?= $onglet==='contacts'?'active':'' ?>">
                <span class="icon">✉</span>
                <span>Messages</span>
                <?php if ($stats['contacts'] > 0): ?>
                    <span class="nav-badge"><?= $stats['contacts'] ?></span>
                <?php endif; ?>
            </a>

            <a href="?onglet=excursions"
               class="nav-item <?= $onglet==='excursions'?'active':'' ?>">
                <span class="icon">🚌</span>
                <span>Excursions</span>
                <?php if ($stats['excursions'] > 0): ?>
                    <span class="nav-badge"><?= $stats['excursions'] ?></span>
                <?php endif; ?>
            </a>

            <div class="nav-label">Liens</div>
            <a href="../index.php" class="nav-item" target="_blank">
                <span class="icon">🌐</span>
                <span>Voir le site</span>
            </a>
        </nav>

        <div class="sidebar-footer">
            <a href="?logout=1" class="logout-btn">
                <span class="icon">⏻</span>
                <span>Déconnexion</span>
            </a>
        </div>
    </aside>

    <!-- Main -->
    <div class="main">

        <!-- Topbar -->
        <div class="topbar">
            <div class="topbar-title">
                <?php
                $titles = [
                    'reservations' => 'Réservations',
                    'contacts'     => 'Messages de contact',
                    'excursions'   => 'Demandes d\'excursion',
                ];
                echo $titles[$onglet] ?? 'Tableau de bord';
                ?>
            </div>
            <div class="topbar-right">
                <div class="admin-chip">
                    <div class="admin-avatar">
                        <?= strtoupper(substr($_SESSION['admin_username'], 0, 1)) ?>
                    </div>
                    <?= htmlspecialchars($_SESSION['admin_username']) ?>
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="content">

            <!-- Stats -->
            <div class="stats-row">
                <div class="stat" style="--stat-color: var(--accent)">
                    <span class="stat-icon">✈</span>
                    <div class="stat-val"><?= $stats['reservations'] ?></div>
                    <div class="stat-lbl">Réservations totales</div>
                </div>
                <div class="stat" style="--stat-color: var(--green)">
                    <span class="stat-icon">✓</span>
                    <div class="stat-val"><?= $stats['confirmes'] ?></div>
                    <div class="stat-lbl">Confirmées</div>
                </div>
                <div class="stat" style="--stat-color: #3b82f6">
                    <span class="stat-icon">✉</span>
                    <div class="stat-val"><?= $stats['contacts'] ?></div>
                    <div class="stat-lbl">Messages non lus</div>
                </div>
                <div class="stat" style="--stat-color: var(--gold)">
                    <span class="stat-icon">🚌</span>
                    <div class="stat-val"><?= $stats['excursions'] ?></div>
                    <div class="stat-lbl">Excursions en attente</div>
                </div>
            </div>

            <!-- Table -->
            <div class="table-card">
                <div class="table-card-header">
                    <h3>
                        <?php
                        $icons = ['reservations'=>'✈ Réservations', 'contacts'=>'✉ Messages', 'excursions'=>'🚌 Excursions'];
                        echo $icons[$onglet] ?? '';
                        ?>
                    </h3>
                    <span class="count-chip">
                        <?php
                        $counts = ['reservations'=>count($reservations), 'contacts'=>count($contacts), 'excursions'=>count($excursions)];
                        echo ($counts[$onglet] ?? 0) . ' enregistrements';
                        ?>
                    </span>
                </div>

                <div class="table-wrap">

                <?php if ($onglet === 'reservations'): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Réf.</th>
                            <th>Client</th>
                            <th>Email</th>
                            <th>Destination</th>
                            <th>Départ</th>
                            <th>Retour</th>
                            <th>Pax</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($reservations)): ?>
                        <tr><td colspan="9">
                            <div class="empty-state">
                                <div class="empty-icon">✈</div>
                                <p>Aucune réservation pour l'instant.</p>
                            </div>
                        </td></tr>
                    <?php else: foreach ($reservations as $r): ?>
                        <tr>
                            <td><strong>#<?= $r['id'] ?></strong></td>
                            <td><?= htmlspecialchars($r['prenom'].' '.$r['nom']) ?></td>
                            <td style="color:var(--muted)"><?= htmlspecialchars($r['email']) ?></td>
                            <td><strong><?= htmlspecialchars($r['destination']) ?></strong></td>
                            <td><?= date('d/m/Y', strtotime($r['date_depart'])) ?></td>
                            <td><?= date('d/m/Y', strtotime($r['date_retour'])) ?></td>
                            <td><?= $r['nb_passagers'] ?></td>
                            <td>
                                <?php
                                $bc = match($r['statut']) {
                                    'confirme' => 'b-con',
                                    'annule'   => 'b-ann',
                                    default    => 'b-att'
                                };
                                $bl = match($r['statut']) {
                                    'confirme' => 'Confirmé',
                                    'annule'   => 'Annulé',
                                    default    => 'En attente'
                                };
                                ?>
                                <span class="badge <?= $bc ?>"><?= $bl ?></span>
                            </td>
                            <td>
                                <?php if ($r['statut'] !== 'confirme'): ?>
                                    <a href="?statut=confirme&id=<?= $r['id'] ?>&onglet=reservations"
                                       class="act-btn act-confirm"
                                       onclick="return confirm('Confirmer cette réservation ?')">✓ Confirmer</a>
                                <?php endif; ?>
                                <?php if ($r['statut'] !== 'annule'): ?>
                                    <a href="?statut=annule&id=<?= $r['id'] ?>&onglet=reservations"
                                       class="act-btn act-cancel"
                                       onclick="return confirm('Annuler cette réservation ?')">✕ Annuler</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; endif; ?>
                    </tbody>
                </table>

                <?php elseif ($onglet === 'contacts'): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Réf.</th>
                            <th>Nom</th>
                            <th>Email</th>
                            <th>Sujet</th>
                            <th>Message</th>
                            <th>Date</th>
                            <th>Statut</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($contacts)): ?>
                        <tr><td colspan="8">
                            <div class="empty-state">
                                <div class="empty-icon">✉</div>
                                <p>Aucun message reçu.</p>
                            </div>
                        </td></tr>
                    <?php else: foreach ($contacts as $c): ?>
                        <tr>
                            <td><strong>#<?= $c['id'] ?></strong></td>
                            <td><?= htmlspecialchars($c['nom']) ?></td>
                            <td style="color:var(--muted)"><?= htmlspecialchars($c['email']) ?></td>
                            <td><?= htmlspecialchars($c['sujet'] ?: '—') ?></td>
                            <td>
                                <div class="msg-cell" title="<?= htmlspecialchars($c['message']) ?>">
                                    <?= htmlspecialchars(mb_substr($c['message'], 0, 55)) ?>…
                                </div>
                            </td>
                            <td style="color:var(--muted);white-space:nowrap">
                                <?= date('d/m/Y H:i', strtotime($c['date_envoi'])) ?>
                            </td>
                            <td>
                                <span class="badge <?= $c['lu'] ? 'b-lu' : 'b-nl' ?>">
                                    <?= $c['lu'] ? 'Lu' : 'Non lu' ?>
                                </span>
                            </td>
                            <td>
                                <?php if (!$c['lu']): ?>
                                    <a href="?lu=1&id=<?= $c['id'] ?>&onglet=contacts"
                                       class="act-btn act-read">✓ Marquer lu</a>
                                <?php else: ?>
                                    <span style="color:var(--muted);font-size:12px">—</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; endif; ?>
                    </tbody>
                </table>

                <?php elseif ($onglet === 'excursions'): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Réf.</th>
                            <th>Client</th>
                            <th>Téléphone</th>
                            <th>Hôtel</th>
                            <th>Arrivée</th>
                            <th>Départ</th>
                            <th>Pers.</th>
                            <th>Véhicule</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($excursions)): ?>
                        <tr><td colspan="9">
                            <div class="empty-state">
                                <div class="empty-icon">🚌</div>
                                <p>Aucune demande d'excursion.</p>
                            </div>
                        </td></tr>
                    <?php else: foreach ($excursions as $e): ?>
                        <tr>
                            <td><strong>#<?= $e['id'] ?></strong></td>
                            <td><?= htmlspecialchars($e['nom_client']) ?></td>
                            <td><?= htmlspecialchars($e['telephone']) ?></td>
                            <td><?= htmlspecialchars($e['hotel'] ?: '—') ?></td>
                            <td><?= $e['date_arrivee'] ? date('d/m/Y', strtotime($e['date_arrivee'])) : '—' ?></td>
                            <td><?= $e['date_depart']  ? date('d/m/Y', strtotime($e['date_depart']))  : '—' ?></td>
                            <td><?= $e['nb_personnes'] ?></td>
                            <td><?= htmlspecialchars($e['type_vehicule'] ?: '—') ?></td>
                            <td><span class="badge b-att">En attente</span></td>
                        </tr>
                    <?php endforeach; endif; ?>
                    </tbody>
                </table>
                <?php endif; ?>

                </div><!-- .table-wrap -->
            </div><!-- .table-card -->

        </div><!-- .content -->
    </div><!-- .main -->
</div><!-- .layout -->

<?php endif; ?>
</body>
</html>