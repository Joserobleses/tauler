<?php
declare(strict_types=1);

use App\Auth;
use App\I18n;
use App\Organization;
use App\NotificationService;
use App\ChatService;

if (!Auth::check()) {
    header('Location: ' . base_url('login'));
    exit;
}

$user = Auth::user();
$languages = I18n::getAvailableLanguages();
$currentLang = I18n::getCurrentLang();
$currentPath = current_path();
$flashes = get_flashes();
$pageTitle = $pageTitle ?? __('dashboard_title');
$active = $currentPath;

// Configuración de organización
$orgName = Organization::get('org_name', 'Tauler de Selecció Professional');
$primaryColor = Organization::get('org_primary_color', '#1B4332');
$secondaryColor = Organization::get('org_secondary_color', '#2D5A45');
$accentColor = Organization::get('org_accent_color', '#E8C27A');
$logoUrl = Organization::get('org_logo_url', '');
$faviconUrl = Organization::get('org_favicon_url', '');
$fontSans = base_url('assets/fonts/inter-tight-latin.woff2');
$fontMono = base_url('assets/fonts/jetbrains-mono-latin.woff2');

require_once __DIR__ . '/icons.php';

// Contadores de notificaciones y chat
$unreadNotifications = NotificationService::getUnreadCount((int)$user['id']);
$unreadChat = ChatService::getUnreadCount((int)$user['id']);
?>
<!DOCTYPE html>
<html lang="<?= e($currentLang) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <meta name="theme-color" content="#F9F8F6">
    <title><?= e($pageTitle) ?> - <?= e($orgName) ?></title>
    
    <?php if ($faviconUrl): ?>
        <link rel="icon" href="<?= e($faviconUrl) ?>">
    <?php endif; ?>

    <link rel="preload" href="<?= e($fontSans) ?>" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="<?= e($fontMono) ?>" as="font" type="font/woff2" crossorigin>

    <!-- Leaflet CSS autoalojado (mapas, sin peticiones a terceros) -->
    <link rel="stylesheet" href="<?= e(base_url('assets/vendor/leaflet/1.9.4/leaflet.css')) ?>">
    
    <style>
        @font-face {
            font-family: 'Inter Tight';
            src: url('<?= e($fontSans) ?>') format('woff2');
            font-weight: 400 700;
            font-style: normal;
            font-display: swap;
        }
        @font-face {
            font-family: 'JetBrains Mono';
            src: url('<?= e($fontMono) ?>') format('woff2');
            font-weight: 400 600;
            font-style: normal;
            font-display: swap;
        }
        :root {
            --primary: <?= e($primaryColor) ?>;
            --primary-dark: <?= e($secondaryColor) ?>;
            --primary-light: #e0f2f1;
            --accent: <?= e($accentColor) ?>;
            --bg: #f8fafc;
            --surface: #ffffff;
            --text: #0f172a;
            --text-secondary: #475569;
            --muted: #64748b;
            --border: #e2e8f0;
            --border-light: #f1f5f9;
            --error: #dc2626;
            --success: #16a34a;
            --warning: #d97706;
            --info: #0284c7;
            --danger-bg: #fef2f2;
            --success-bg: #f0fdf4;
            --radius-sm: 6px;
            --radius: 10px;
            --radius-lg: 16px;
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px -1px rgba(0, 0, 0, 0.1);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -2px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -4px rgba(0, 0, 0, 0.1);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.55;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }

        a { 
            color: var(--primary); 
            text-decoration: none;
            transition: color 0.15s ease-in-out;
        }
        a:hover { color: var(--primary-dark); }

        .skip-link {
            position: absolute;
            left: -999px;
            top: 0;
            background: #000;
            color: #fff;
            padding: .75rem 1.25rem;
            z-index: 10000;
            border-radius: 0 0 var(--radius) 0;
            font-weight: 600;
        }
        .skip-link:focus { left: 0; }

        /* TOPBAR */
        .topbar {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: .65rem 1.25rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .75rem;
            box-shadow: var(--shadow-sm);
            position: sticky;
            top: 0;
            z-index: 1001;
            min-height: 60px;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: .75rem;
        }

        .mobile-menu-toggle {
            display: none;
            background: none;
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            font-size: 1.25rem;
            padding: .4rem .65rem;
            cursor: pointer;
            color: var(--text);
            line-height: 1;
            min-height: 44px;
            min-width: 44px;
            align-items: center;
            justify-content: center;
        }
        .mobile-menu-toggle:focus {
            outline: 2px solid var(--primary);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            font-weight: 700;
            font-size: 1.1rem;
            color: var(--text);
            text-decoration: none;
        }

        .brand-logo {
            height: 32px;
            max-width: 140px;
            object-fit: contain;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: .65rem;
            flex-wrap: wrap;
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: .4rem;
        }

        .badge-btn {
            position: relative;
            background: #f1f5f9;
            border: 1px solid var(--border);
            padding: .4rem .65rem;
            border-radius: var(--radius-sm);
            font-size: .8125rem;
            font-weight: 600;
            color: var(--text);
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            text-decoration: none;
            min-height: 38px;
            transition: all 0.15s ease-in-out;
            cursor: pointer;
        }
        .badge-btn:hover {
            background: #e2e8f0;
            color: var(--text);
        }
        .badge-pill {
            background: var(--error);
            color: white;
            font-size: .7rem;
            padding: 1px 6px;
            border-radius: 999px;
            font-weight: 700;
            line-height: 1.2;
        }

        /* DROPDOWNS */
        .dropdown {
            position: relative;
            display: inline-block;
        }
        .dropdown-menu {
            display: none;
            position: absolute;
            right: 0;
            top: calc(100% + .35rem);
            background: var(--surface);
            min-width: 220px;
            box-shadow: var(--shadow-lg);
            border-radius: var(--radius);
            border: 1px solid var(--border);
            z-index: 200;
            padding: .4rem 0;
        }
        .dropdown:hover .dropdown-menu,
        .dropdown:focus-within .dropdown-menu,
        .dropdown.open .dropdown-menu {
            display: block;
        }
        .dropdown-item {
            display: flex;
            align-items: center;
            gap: .5rem;
            padding: .5rem .85rem;
            font-size: .85rem;
            color: var(--text);
            text-decoration: none;
            transition: background .15s;
        }
        .dropdown-item:hover, .dropdown-item:focus {
            background: #f8fafc;
            color: var(--primary);
            outline: none;
        }
        .dropdown-divider {
            height: 1px;
            background: var(--border);
            margin: .35rem 0;
        }

        .langs {
            display: flex;
            gap: .25rem;
            flex-wrap: wrap;
        }

        .lang-link {
            text-decoration: none;
            padding: .25rem .5rem;
            border: 1px solid var(--border);
            border-radius: 999px;
            color: var(--text);
            font-size: .75rem;
            font-weight: 600;
            transition: all 0.15s;
        }
        .lang-link:hover {
            border-color: var(--primary);
            color: var(--primary);
        }
        .lang-link.active {
            background: var(--primary);
            border-color: var(--primary);
            color: #fff;
        }

        .userbox {
            display: flex;
            align-items: center;
            gap: .5rem;
            font-size: .85rem;
            padding-left: .5rem;
            border-left: 1px solid var(--border);
        }

        .link-button {
            background: none;
            border: none;
            color: var(--error);
            cursor: pointer;
            font-size: .8125rem;
            padding: 0;
            font-weight: 600;
        }
        .link-button:hover { text-decoration: underline; }

        /* LAYOUT */
        .layout {
            display: grid;
            grid-template-columns: 260px 1fr;
            min-height: calc(100vh - 60px);
        }

        .sidebar {
            background: var(--surface);
            border-right: 1px solid var(--border);
            padding: 1rem .65rem;
            box-shadow: var(--shadow-sm);
        }

        .sidebar nav {
            display: flex;
            flex-direction: column;
            gap: .2rem;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: .65rem;
            padding: .55rem .75rem;
            border-radius: var(--radius-sm);
            text-decoration: none;
            color: var(--text);
            font-size: .9rem;
            font-weight: 500;
            min-height: 40px;
            transition: all 0.15s ease-in-out;
        }
        .nav-item:hover {
            background: #f1f5f9;
            transform: translateX(2px);
        }
        .nav-item.active {
            background: var(--primary);
            color: #fff;
            font-weight: 600;
            box-shadow: var(--shadow-sm);
        }

        .nav-section {
            margin-top: 1rem;
            margin-bottom: .25rem;
            font-size: .7rem;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: .06em;
            font-weight: 700;
            padding: 0 .75rem;
        }

        main {
            padding: 1.5rem 2rem;
            max-width: 1400px;
            width: 100%;
        }

        /* MOBILE BOTTOM NAVIGATION BAR */
        .mobile-bottom-nav {
            display: none;
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: var(--surface);
            border-top: 1px solid var(--border);
            z-index: 1000;
            box-shadow: 0 -2px 10px rgba(0,0,0,0.06);
            height: 62px;
            justify-content: space-around;
            align-items: center;
            padding: 0 .25rem;
        }
        .bottom-nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            flex: 1;
            height: 100%;
            text-decoration: none;
            color: var(--muted);
            font-size: .7rem;
            font-weight: 600;
            position: relative;
            transition: color 0.15s;
        }
        .bottom-nav-item span.icon {
            font-size: 1.25rem;
            line-height: 1.2;
            margin-bottom: 2px;
        }
        .bottom-nav-item.active {
            color: var(--primary);
        }
        .bottom-nav-item .nav-badge {
            position: absolute;
            top: 4px;
            right: calc(50% - 16px);
            background: var(--error);
            color: white;
            font-size: .65rem;
            font-weight: 700;
            padding: 1px 5px;
            border-radius: 999px;
        }

        /* BACKDROP FOR MOBILE DRAWER */
        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.6);
            z-index: 998;
            opacity: 0;
            transition: opacity 0.25s ease-in-out;
        }

        /* BUTTONS & FORMS */
        .button, button[type="submit"], input[type="submit"], input[type="button"] {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .45rem;
            background: var(--primary);
            color: #fff;
            padding: .55rem 1.15rem;
            border-radius: var(--radius-sm);
            border: 1px solid transparent;
            font-weight: 600;
            font-size: .9rem;
            cursor: pointer;
            transition: all 0.15s ease-in-out;
            text-decoration: none;
            line-height: 1.3;
            min-height: 40px;
        }
        .button:hover, button[type="submit"]:hover, input[type="submit"]:hover {
            background: var(--primary-dark);
            color: #fff;
            transform: translateY(-1px);
            box-shadow: var(--shadow-sm);
        }
        .button:active, button[type="submit"]:active {
            transform: translateY(0);
        }
        .button-secondary {
            background: #f1f5f9;
            color: var(--text);
            border: 1px solid var(--border);
        }
        .button-secondary:hover {
            background: #e2e8f0;
            color: var(--text);
        }
        .button-danger {
            background: var(--error);
            color: #fff;
        }
        .button-danger:hover {
            background: #b91c1c;
        }
        .button-sm {
            padding: .35rem .65rem;
            font-size: .8rem;
            min-height: 32px;
        }

        .toolbar {
            display: flex;
            align-items: center;
            gap: .65rem;
            flex-wrap: wrap;
            margin-bottom: 1.25rem;
        }

        input[type="text"], input[type="email"], input[type="password"], input[type="url"],
        input[type="date"], input[type="time"], input[type="number"], select, textarea {
            width: 100%;
            padding: .6rem .8rem;
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            font-size: .9rem;
            background: var(--surface);
            color: var(--text);
            min-height: 40px;
            transition: border-color .15s, box-shadow .15s;
        }
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(0, 150, 136, 0.18);
        }
        textarea { min-height: 80px; }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: .3rem;
            font-size: .875rem;
        }

        .form-group {
            margin-bottom: 1.15rem;
        }

        /* TABLES */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            border-radius: var(--radius);
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--border);
            margin-bottom: 1.25rem;
            background: var(--surface);
        }
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            background: var(--surface);
        }
        th, td {
            padding: .75rem .95rem;
            border-bottom: 1px solid var(--border);
            text-align: left;
            vertical-align: middle;
            font-size: .875rem;
        }
        th {
            background: #f8fafc;
            font-weight: 600;
            font-size: .8rem;
            text-transform: uppercase;
            letter-spacing: .03em;
            color: var(--muted);
        }
        tbody tr:hover { background: #f8fafc; }
        tbody tr:last-child td { border-bottom: none; }

        /* CARDS */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 1.25rem;
            box-shadow: var(--shadow-sm);
            margin-bottom: 1.25rem;
        }

        /* ALERTS */
        .alert {
            padding: .75rem 1.15rem;
            border-radius: var(--radius-sm);
            margin-bottom: 1.25rem;
            display: flex;
            align-items: center;
            gap: .65rem;
            font-size: .9rem;
            font-weight: 500;
        }
        .alert.error {
            background: var(--danger-bg);
            border: 1px solid #fecaca;
            color: var(--error);
        }
        .alert.success {
            background: var(--success-bg);
            border: 1px solid #bbf7d0;
            color: var(--success);
        }

        /* BADGES */
        .badge {
            display: inline-block;
            padding: .2rem .5rem;
            border-radius: 999px;
            font-size: .725rem;
            font-weight: 600;
            text-transform: uppercase;
        }
        .badge-info { background: #e0f2fe; color: #0369a1; }
        .badge-success { background: #dcfce7; color: #15803d; }
        .badge-warning { background: #fef3c7; color: #b45309; }
        .badge-danger { background: #fee2e2; color: #b91c1c; }

        /* CALENDAR STYLING */
        .calendar-wrap {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow-sm);
            overflow: hidden;
        }
        .calendar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 1.25rem;
            border-bottom: 1px solid var(--border);
            background: #f8fafc;
            flex-wrap: wrap;
            gap: .75rem;
        }
        .calendar-nav {
            display: flex;
            align-items: center;
            gap: .4rem;
        }
        .calendar-nav a, .calendar-nav button {
            background: var(--surface);
            border: 1px solid var(--border);
            padding: .35rem .75rem;
            border-radius: var(--radius-sm);
            font-size: .85rem;
            font-weight: 600;
            color: var(--text);
            text-decoration: none;
            transition: all 0.15s;
        }
        .calendar-nav a:hover {
            background: #f1f5f9;
            border-color: var(--primary);
            color: var(--primary);
        }
        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            border-collapse: collapse;
        }
        .calendar-dow {
            background: #f8fafc;
            padding: .65rem .5rem;
            text-align: center;
            font-weight: 700;
            font-size: .75rem;
            text-transform: uppercase;
            color: var(--muted);
            border-bottom: 1px solid var(--border);
            border-right: 1px solid var(--border-light);
        }
        .calendar-dow:last-child { border-right: none; }
        .calendar-day {
            min-height: 105px;
            padding: .45rem;
            border-right: 1px solid var(--border-light);
            border-bottom: 1px solid var(--border-light);
            background: var(--surface);
            transition: background 0.15s;
            position: relative;
        }
        .calendar-day:nth-child(7n) { border-right: none; }
        .calendar-day.outside { background: #fafafa; opacity: 0.5; }
        .calendar-day.weekend { background: #fdfdfd; }
        .calendar-day.today {
            background: #f0fdfa;
            border: 2px solid var(--primary);
        }
        .day-number {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: .85rem;
            font-weight: 700;
            margin-bottom: .3rem;
            color: var(--text);
        }
        .calendar-day.today .day-number span {
            background: var(--primary);
            color: white;
            padding: 1px 6px;
            border-radius: 999px;
            font-size: .75rem;
        }
        .day-add {
            color: var(--muted);
            text-decoration: none;
            font-size: 1rem;
            line-height: 1;
            padding: 0 4px;
            border-radius: 4px;
            opacity: 0;
            transition: opacity 0.15s;
        }
        .calendar-day:hover .day-add { opacity: 1; color: var(--primary); }
        .day-events {
            display: flex;
            flex-direction: column;
            gap: 3px;
        }
        .event-chip {
            font-size: .725rem;
            padding: 2px 5px;
            border-radius: 4px;
            text-decoration: none;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            display: block;
            font-weight: 600;
            line-height: 1.25;
            transition: transform 0.1s;
        }
        .event-chip:hover { transform: scale(1.02); }
        .event-chip.job { background: #e0f2fe; color: #0369a1; border-left: 3px solid #0284c7; }
        .event-chip.training { background: #ecfeff; color: #0e7490; border-left: 3px solid #0891b2; }
        .event-chip.self_app { background: #fef3c7; color: #b45309; border-left: 3px solid #f59e0b; }
        .event-chip.appointment { background: #dcfce7; color: #15803d; border-left: 3px solid #16a34a; }
        .event-more { font-size: .7rem; color: var(--muted); font-weight: 600; padding: 1px 3px; }
        .calendar-legend {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            padding: .75rem 1.25rem;
            background: #f8fafc;
            border-top: 1px solid var(--border);
            font-size: .8rem;
        }
        .legend-item { display: flex; align-items: center; gap: .35rem; }
        .legend-dot { width: 10px; height: 10px; border-radius: 50%; display: inline-block; }

        /* PREVIEW MODAL */
        .preview-modal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.75);
            z-index: 9999;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }
        .preview-modal.open { display: flex; }
        .preview-content {
            background: var(--surface);
            border-radius: var(--radius);
            max-width: 95vw;
            max-height: 92vh;
            width: 950px;
            height: 82vh;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            box-shadow: var(--shadow-lg);
        }
        .preview-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: .75rem 1.15rem;
            border-bottom: 1px solid var(--border);
            background: #f8fafc;
        }
        .preview-body {
            flex: 1;
            overflow: auto;
            background: #334155;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: .75rem;
        }
        .preview-body iframe { width: 100%; height: 100%; border: none; background: white; border-radius: 6px; }
        .preview-body img { max-width: 100%; max-height: 100%; object-fit: contain; border-radius: 6px; }

        /* RESPONSIVE BREAKPOINTS */
        @media (max-width: 1024px) {
            .layout { grid-template-columns: 220px 1fr; }
            main { padding: 1.25rem 1.5rem; }
        }

        @media (max-width: 768px) {
            html, body { max-width: 100vw; overflow-x: hidden; }
            body { padding-bottom: 65px; } /* Room for bottom bar */
            .mobile-menu-toggle { display: inline-flex; z-index: 1002; }
            .mobile-bottom-nav { display: flex; z-index: 1002; }

            .layout { grid-template-columns: 1fr; }
            .sidebar {
                position: fixed;
                top: 60px;
                left: 0;
                bottom: 0;
                height: calc(100vh - 60px);
                width: 290px;
                max-width: 85vw;
                z-index: 1000;
                transform: translateX(-100%);
                transition: transform 0.25s cubic-bezier(0.4, 0, 0.2, 1);
                overflow-y: auto;
                box-shadow: var(--shadow-lg);
            }
            .sidebar.open {
                transform: translateX(0);
            }
            .sidebar-backdrop {
                top: 60px;
                height: calc(100vh - 60px);
                z-index: 998;
            }
            .sidebar-backdrop.open {
                display: block;
                opacity: 1;
            }

            .topbar { padding: .5rem .75rem; z-index: 1001; }
            .topbar-actions .badge-btn span { display: none; }
            .topbar-actions .badge-btn { padding: .4rem .55rem; }
            .langs { display: none; } /* Show inside sidebar on mobile */
            .mobile-only-lang { display: flex !important; }
            .userbox { font-size: .8rem; border-left: 0; padding-left: 0; gap: .35rem; }
            .userbox > span { display: none; }
            .userbox .logout-text { display: none; }
            .userbox .link-button { padding: .45rem; min-height: 38px; min-width: 38px; border: 1px solid var(--border); border-radius: var(--radius-sm); display: inline-flex; align-items: center; justify-content: center; }
            .brand { font-size: .86rem; gap: .45rem; min-width: 0; }
            .brand span { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 38vw; }
            .brand-logo { height: 26px; }
            .topbar { gap: .4rem; }
            .topbar-right { gap: .35rem; flex-wrap: nowrap; }
            
            main { padding: 1rem .75rem; max-width: 100%; box-sizing: border-box; overflow-x: hidden; }

            /* Calendar compact on mobile */
            .calendar-day { min-height: 60px; padding: .25rem; font-size: .75rem; }
            .day-events { gap: 2px; }
            .event-chip { padding: 1px 3px; font-size: .65rem; border-left-width: 2px; }
            .calendar-dow { padding: .4rem .2rem; font-size: .7rem; }
        }

        /* ==================================================================
           Capa de tema editorial (coherente con la pantalla de acceso)
           Se añade al final para reutilizar todos los componentes
           existentes sin reescribir cada plantilla.
           ================================================================== */
        :root {
            --primary: #1B4332;
            --primary-dark: #2D5A45;
            --primary-light: #E8EEE6;
            --accent: #B08A3E;
            --accent-soft: #F3E7CB;
            --accent-ink: #6F5215;

            --bg: #F9F8F6;
            --bg-alt: #F3F1EA;
            --surface: #FFFDFB;
            --surface-2: #FCFBF8;

            --text: #141517;
            --text-secondary: #2B2C2E;
            --muted: #5F5F59;
            --muted-2: #6B6B65;
            --border: #E2E2DF;
            --border-light: #EFEEEA;

            --error: #8A2D1A;
            --success: #1E5437;
            --warning: #6F5215;
            --info: #2D5A45;
            --danger-bg: #F7E9E4;
            --success-bg: #E8EEE6;
            --warning-bg: #F6EBD3;
            --info-bg: #E8EEE6;

            --radius-sm: 3px;
            --radius: 4px;
            --radius-lg: 6px;

            --shadow-sm: none;
            --shadow: none;
            --shadow-md: none;
            --shadow-lg: none;

            --font-sans: 'Inter Tight', 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            --font-mono: 'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, Consolas, 'Liberation Mono', monospace;
        }

        html { scroll-padding-top: 76px; -webkit-text-size-adjust: 100%; }

        body {
            font-family: var(--font-sans);
            background: var(--bg);
            color: var(--text);
            letter-spacing: -0.01em;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        ::selection { background: var(--primary); color: #fff; }

        :focus-visible {
            outline: 2px solid var(--primary);
            outline-offset: 2px;
        }

        h1, h2, h3, h4 {
            letter-spacing: -0.02em;
            color: var(--text);
            font-weight: 600;
        }
        h1 { font-size: 1.65rem; line-height: 1.2; }
        h2 { line-height: 1.25; }
        p { color: inherit; }

        a { color: var(--primary); }
        a:hover { color: var(--primary-dark); }

        .app-icon {
            width: 17px;
            height: 17px;
            flex: 0 0 auto;
            display: inline-block;
            vertical-align: -2px;
        }

        /* ---------- Barra superior ---------- */
        .topbar {
            background: rgba(255, 253, 251, .92);
            -webkit-backdrop-filter: blur(12px);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border);
            box-shadow: none;
            padding: .55rem 1.35rem;
            min-height: 64px;
        }

        .brand {
            font-family: var(--font-sans);
            font-weight: 600;
            font-size: .98rem;
            letter-spacing: -0.02em;
            color: var(--text);
        }
        .brand-logo { height: 30px; }

        .mobile-menu-toggle {
            background: transparent;
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            color: var(--text);
            transition: background-color .15s, border-color .15s;
        }
        .mobile-menu-toggle:hover { background: var(--bg-alt); border-color: var(--border); }

        .badge-btn {
            background: transparent;
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            color: var(--text-secondary);
            font-weight: 500;
            font-size: .8rem;
            gap: .4rem;
            transition: background-color .15s, border-color .15s, color .15s;
        }
        .badge-btn:hover {
            background: var(--surface);
            border-color: var(--muted-2);
            color: var(--text);
        }
        .badge-btn .app-icon { color: var(--muted); }
        .badge-btn:hover .app-icon { color: var(--primary); }

        .badge-pill {
            background: var(--primary);
            color: #fff;
            border-radius: 999px;
            font-size: .68rem;
            padding: 1px 7px;
            font-weight: 600;
            letter-spacing: .01em;
        }

        .dropdown-menu {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: 0 1px 0 rgba(20, 21, 23, .04);
            padding: .35rem 0;
            min-width: 240px;
        }
        .dropdown-item {
            font-size: .84rem;
            padding: .55rem .9rem;
            gap: .6rem;
            color: var(--text-secondary);
        }
        .dropdown-item .app-icon { color: var(--muted-2); width: 16px; height: 16px; }
        .dropdown-item:hover, .dropdown-item:focus {
            background: var(--primary-light);
            color: var(--primary);
        }
        .dropdown-item:hover .app-icon, .dropdown-item:focus .app-icon { color: var(--primary); }
        .dropdown-divider { background: var(--border); }
        /* Teclado: el menú se abre con clic/teclado (.open), no sólo por foco */
        .dropdown:focus-within .dropdown-menu { display: none; }
        .dropdown.open .dropdown-menu, .dropdown:hover .dropdown-menu { display: block; }
        .dropdown-item:focus-visible { outline: 2px solid var(--primary); outline-offset: -2px; }

        .langs { gap: .3rem; }
        .lang-link {
            border: 1px solid transparent;
            border-radius: 999px;
            color: var(--muted);
            font-family: var(--font-mono);
            font-size: .66rem;
            letter-spacing: .04em;
            text-transform: uppercase;
            padding: .3rem .55rem;
            font-weight: 500;
        }
        .lang-link:hover { border-color: var(--border); color: var(--text); }
        .lang-link.active {
            background: var(--primary);
            border-color: var(--primary);
            color: #fff;
        }

        .userbox {
            border-left: 1px solid var(--border);
            color: var(--text-secondary);
            font-size: .82rem;
        }
        .link-button {
            color: var(--muted);
            font-weight: 500;
            font-size: .8rem;
            text-underline-offset: 2px;
        }
        .link-button:hover { color: var(--primary); }

        /* ---------- Estructura ---------- */
        .layout { grid-template-columns: 264px minmax(0, 1fr); min-height: calc(100vh - 64px); }

        .sidebar {
            background: var(--bg-alt);
            border-right: 1px solid var(--border);
            box-shadow: none;
            padding: 1.1rem .7rem 2rem;
        }

        .mobile-only-lang {
            display: none;
            background: var(--surface) !important;
            border: 1px solid var(--border);
            border-radius: var(--radius) !important;
        }

        .nav-item {
            border-radius: var(--radius-sm);
            color: var(--text-secondary);
            font-size: .86rem;
            font-weight: 500;
            padding: .55rem .7rem;
            gap: .6rem;
            min-height: 38px;
            border: 1px solid transparent;
        }
        .nav-item .app-icon { color: var(--muted-2); }
        .nav-item:hover {
            background: var(--surface);
            border-color: var(--border-light);
            color: var(--primary);
            transform: none;
        }
        .nav-item:hover .app-icon { color: var(--primary); }
        .nav-item.active {
            background: var(--primary);
            border-color: var(--primary);
            color: #fff;
            font-weight: 600;
            box-shadow: none;
        }
        .nav-item.active .app-icon { color: #fff; }
        .nav-item .badge-pill { background: var(--primary); }
        .nav-item.active .badge-pill { background: var(--accent); color: #1d1607; }

        .nav-section {
            margin: 1.15rem 0 .35rem;
            padding: 0 .7rem;
            color: var(--muted-2);
            font-family: var(--font-mono);
            font-size: .66rem;
            letter-spacing: .12em;
            font-weight: 500;
            text-transform: uppercase;
        }
        .nav-section:first-of-type { margin-top: .45rem; }

        main {
            padding: 2rem 2.25rem 3rem;
            max-width: 1440px;
        }

        /* ---------- Botones ---------- */
        .button, button[type="submit"], input[type="submit"], input[type="button"],
        .btn, .btn-primary {
            background: var(--primary);
            color: #fff;
            border: 1px solid var(--primary);
            border-radius: var(--radius-sm);
            box-shadow: none;
            font-family: var(--font-sans);
            font-size: .84rem;
            font-weight: 500;
            letter-spacing: -0.01em;
            padding: .55rem 1rem;
            min-height: 38px;
            transition: background-color .15s, border-color .15s, color .15s;
        }
        .button:hover, button[type="submit"]:hover, input[type="submit"]:hover,
        .btn:hover, .btn-primary:hover {
            background: var(--primary-dark);
            border-color: var(--primary-dark);
            color: #fff;
            transform: none;
            box-shadow: none;
        }
        .button:active, button[type="submit"]:active { transform: none; }

        .button-secondary, .btn-secondary, .btn-outline {
            background: transparent;
            color: var(--text);
            border: 1px solid var(--border);
        }
        .button-secondary:hover, .btn-secondary:hover, .btn-outline:hover {
            background: var(--surface);
            border-color: var(--muted-2);
            color: var(--text);
        }

        .button-danger {
            background: var(--error);
            border-color: var(--error);
            color: #fff;
        }
        .button-danger:hover { background: #6f2415; border-color: #6f2415; }

        .button-sm {
            padding: .35rem .7rem;
            min-height: 30px;
            font-size: .76rem;
        }

        .userbox .link-button, button.link-button {
            background: transparent;
            border: 0;
            padding: 0;
            min-height: 0;
            height: auto;
            box-shadow: none;
            color: var(--muted);
            font-family: var(--font-sans);
            font-size: .8rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: .3rem;
            text-decoration: none;
            transform: none;
        }
        .userbox .link-button .app-icon, button.link-button .app-icon { width: 14px; height: 14px; }
        .userbox .link-button:hover, button.link-button:hover {
            background: transparent;
            border: 0;
            color: var(--primary);
            text-decoration: underline;
            text-underline-offset: 2px;
        }

        /* ---------- Formularios ---------- */
        input[type="text"], input[type="email"], input[type="password"], input[type="url"],
        input[type="tel"], input[type="search"],
        input[type="date"], input[type="time"], input[type="number"], select, textarea {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            color: var(--text);
            font-family: var(--font-sans);
            font-size: .87rem;
            padding: .55rem .7rem;
            min-height: 38px;
            transition: border-color .15s, box-shadow .15s;
        }
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(27, 67, 50, .13);
        }
        input::placeholder, textarea::placeholder { color: var(--muted-2); }
        label {
            font-size: .78rem;
            font-weight: 500;
            letter-spacing: .01em;
            color: var(--text-secondary);
            margin-bottom: .35rem;
        }
        fieldset { border-color: var(--border); border-radius: var(--radius); }

        /* ---------- Tarjetas, tablas, badges ---------- */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: none;
            padding: 1.35rem;
            margin-bottom: 1.25rem;
        }

        .table-responsive {
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: none;
            background: var(--surface);
        }
        th, td { border-bottom: 1px solid var(--border-light); font-size: .84rem; }
        th {
            background: var(--surface-2);
            color: var(--muted-2);
            font-family: var(--font-mono);
            font-size: .64rem;
            letter-spacing: .1em;
            font-weight: 500;
            text-transform: uppercase;
        }
        tbody tr:hover { background: var(--surface-2); }

        .badge {
            border-radius: 999px;
            font-size: .66rem;
            font-weight: 600;
            letter-spacing: .05em;
            text-transform: uppercase;
            padding: .22rem .55rem;
        }
        .badge-info { background: var(--info-bg); color: var(--info); }
        .badge-success { background: var(--success-bg); color: var(--success); }
        .badge-warning { background: var(--warning-bg); color: var(--warning); }
        .badge-danger { background: var(--danger-bg); color: var(--error); }

        .alert {
            border-radius: var(--radius-sm);
            font-size: .86rem;
            font-weight: 500;
            padding: .7rem 1rem;
            border: 1px solid;
        }
        .alert.error { background: var(--danger-bg); border-color: #E3C8BF; color: var(--error); }
        .alert.success { background: var(--success-bg); border-color: #C9D9CD; color: var(--success); }

        /* ---------- Calendario ---------- */
        .calendar-wrap {
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: none;
            background: var(--surface);
        }
        .calendar-header { background: var(--surface-2); border-bottom: 1px solid var(--border); }
        .calendar-nav a, .calendar-nav button {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            color: var(--text-secondary);
            font-weight: 500;
        }
        .calendar-nav a:hover, .calendar-nav button:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: var(--surface);
        }
        .calendar-dow {
            background: var(--surface-2);
            color: var(--muted-2);
            font-family: var(--font-mono);
            font-size: .64rem;
            letter-spacing: .1em;
        }
        .calendar-day { background: var(--surface); }
        .calendar-day.outside { background: var(--bg); }
        .calendar-day.weekend { background: var(--surface-2); }
        .calendar-day.today { background: var(--primary-light); border: 1px solid var(--primary); }
        .calendar-day.today .day-number span { background: var(--primary); }
        .calendar-day.selected-day {
            outline: 2px solid var(--accent);
            background: var(--accent-soft) !important;
        }
        .calendar-legend { background: var(--surface-2); border-top: 1px solid var(--border); }
        .event-chip { border-radius: 2px; font-weight: 500; }
        .event-chip.job { background: var(--info-bg); color: var(--info); border-left-color: var(--primary); }
        .event-chip.training { background: #E4EEF0; color: #235A63; border-left-color: #235A63; }
        .event-chip.self_app { background: var(--warning-bg); color: var(--warning); border-left-color: var(--accent); }
        .event-chip.appointment { background: var(--success-bg); color: var(--success); border-left-color: var(--success); }

        /* ---------- Modal de previsualización ---------- */
        .preview-modal { background: rgba(20, 21, 23, .78); }
        .preview-content {
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: none;
            background: var(--surface);
        }
        .preview-header { background: var(--surface-2); border-bottom: 1px solid var(--border); }
        .preview-body { background: var(--bg-alt); }
        .preview-title { font-weight: 600 !important; letter-spacing: -0.01em; }
        .preview-close { color: var(--muted); }
        .preview-close:hover { color: var(--text); }

        /* ---------- Navegación móvil ---------- */
        .mobile-bottom-nav {
            background: rgba(255, 253, 251, .97);
            -webkit-backdrop-filter: blur(12px);
            backdrop-filter: blur(12px);
            border-top: 1px solid var(--border);
            box-shadow: none;
            height: 64px;
        }
        .bottom-nav-item {
            color: var(--muted);
            font-size: .65rem;
            font-weight: 500;
            gap: 2px;
            letter-spacing: .01em;
            border: 0;
            background: transparent;
        }
        .bottom-nav-item .app-icon { width: 20px; height: 20px; margin-bottom: 3px; }
        .bottom-nav-item span.icon { font-size: 1.2rem; }
        .bottom-nav-item.active { color: var(--primary); }
        .bottom-nav-item.active .app-icon { color: var(--primary); }
        .bottom-nav-item .nav-badge {
            background: var(--primary);
            color: #fff;
            font-weight: 600;
            border-radius: 999px;
        }

        .sidebar-backdrop { background: rgba(20, 21, 23, .5); }

        /* ---------- Ajustes de componentes de plantillas ---------- */
        body .chat-sidebar-card,
        body .chat-item,
        body .chat-conversation-list {
            background: var(--surface);
            border-color: var(--border);
        }
        body .chat-sidebar-header { background: var(--surface-2); border-bottom-color: var(--border); }
        body .chat-item:hover { background: var(--surface-2); border-color: var(--muted-2); }
        body .chat-item.active {
            background: var(--primary-light);
            border-color: var(--primary);
            box-shadow: none;
        }
        body .chat-avatar { background: var(--primary); }
        body .chat-bubble.mine { background: var(--primary); }

        body .dropzone {
            background: var(--surface-2);
            border: 1px dashed var(--border);
            border-radius: var(--radius);
        }
        body .dropzone:hover, body .dropzone.dragover {
            background: var(--primary-light);
            border-color: var(--primary);
        }

        .section-title { font-size: 1.05rem; letter-spacing: -0.02em; }
        .mono, code, kbd, samp { font-family: var(--font-mono); }
        .visually-hidden {
            position: absolute !important;
            width: 1px; height: 1px;
            padding: 0; margin: -1px;
            overflow: hidden; clip: rect(0, 0, 0, 0);
            white-space: nowrap; border: 0;
        }

        /* Rejilla de métricas del panel */
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(215px, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        .stat-card {
            display: block;
            padding: 1.15rem 1.25rem;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            text-decoration: none;
            color: var(--text);
            transition: border-color .15s, background-color .15s;
        }
        .stat-card:hover { border-color: var(--muted-2); color: var(--text); background: var(--surface-2); }
        .stat-card .stat-label {
            display: flex;
            align-items: center;
            gap: .45rem;
            color: var(--muted);
            font-family: var(--font-mono);
            font-size: .64rem;
            letter-spacing: .1em;
            text-transform: uppercase;
        }
        .stat-card .stat-value {
            display: block;
            margin: .55rem 0 .1rem;
            font-size: 2.1rem;
            line-height: 1;
            font-weight: 600;
            letter-spacing: -0.03em;
            color: var(--text);
        }
        .stat-card .stat-note { font-size: .78rem; color: var(--muted); }

        @media (max-width: 768px) {
            .userbox .link-button, button.link-button {
                border: 1px solid var(--border);
                border-radius: var(--radius-sm);
                padding: .45rem;
                min-height: 38px;
                min-width: 38px;
                justify-content: center;
            }
            .userbox .link-button .app-icon, button.link-button .app-icon { width: 17px; height: 17px; }
            .topbar-actions .badge-btn { min-width: 38px; justify-content: center; }
        }

        .sr-only {
            position: absolute !important;
            width: 1px !important;
            height: 1px !important;
            padding: 0 !important;
            margin: -1px !important;
            overflow: hidden !important;
            clip: rect(0, 0, 0, 0) !important;
            white-space: nowrap !important;
            border: 0 !important;
        }

        /* ---------- Impresión ---------- */
        @media print {
            .topbar, .sidebar, .mobile-bottom-nav, .skip-link, .toolbar, .button { display: none !important; }
            .layout { display: block; }
            main { padding: 0; max-width: none; }
            body { background: #fff; }
            .card { border: 1px solid #ddd; box-shadow: none; }
        }

        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            *, *::before, *::after {
                animation-duration: .001ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .001ms !important;
            }
        }
    </style>
</head>
<body>
    <a href="#main" class="skip-link"><?= e(__('skip_to_content')) ?></a>

    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <header class="topbar">
        <div class="topbar-left">
            <button type="button" class="mobile-menu-toggle" id="mobileMenuToggle" aria-label="<?= e(__('nav_main_aria')) ?>" aria-expanded="false"
                    data-icon-open="<?= e(app_icon('menu')) ?>" data-icon-close="<?= e(app_icon('close')) ?>">
                <?= app_icon('menu') ?>
            </button>

            <a href="<?= base_url('dashboard') ?>" class="brand">
                <?php if ($logoUrl): ?>
                    <img src="<?= e($logoUrl) ?>" alt="<?= e($orgName) ?>" class="brand-logo">
                <?php endif; ?>
                <span><?= e($orgName) ?></span>
            </a>
        </div>

        <div class="topbar-right">
            <!-- Acciones Rápidas & Dropdowns -->
            <div class="topbar-actions">
                <a href="<?= base_url('notifications') ?>" class="badge-btn" title="<?= e(__('menu_notifications')) ?>" aria-label="<?= e(__('menu_notifications')) ?><?= $unreadNotifications > 0 ? ' (' . $unreadNotifications . ')' : '' ?>">
                    <?= app_icon('bell') ?> <span><?= e(__('menu_notifications')) ?></span>
                    <?php if ($unreadNotifications > 0): ?>
                        <span class="badge-pill"><?= $unreadNotifications ?></span>
                    <?php endif; ?>
                </a>

                <a href="<?= base_url('chat') ?>" class="badge-btn" title="<?= e(__('menu_chat')) ?>" aria-label="<?= e(__('menu_chat')) ?><?= $unreadChat > 0 ? ' (' . $unreadChat . ')' : '' ?>">
                    <?= app_icon('message') ?> <span><?= e(__('menu_chat')) ?></span>
                    <?php if ($unreadChat > 0): ?>
                        <span class="badge-pill"><?= $unreadChat ?></span>
                    <?php endif; ?>
                </a>

                <!-- Dropdown de Acciones Rápidas / Exportaciones -->
                <div class="dropdown" id="quickActionsDropdown">
                    <button type="button" class="badge-btn" id="quickActionsBtn" aria-haspopup="true" aria-expanded="false" aria-controls="quickActionsMenu">
                        <?= app_icon('bolt') ?> <span><?= e(__('menu_actions_quick')) ?></span> <span aria-hidden="true">▾</span>
                    </button>
                    <div class="dropdown-menu" id="quickActionsMenu">
                        <a href="<?= base_url('export/json') ?>" class="dropdown-item"><?= app_icon('download') ?> <?= e(__('btn_export_json')) ?></a>
                        <a href="<?= base_url('export/csv?type=jobs') ?>" class="dropdown-item"><?= app_icon('table') ?> <?= e(__('btn_export_jobs_csv')) ?></a>
                        <a href="<?= base_url('export/csv?type=trainings') ?>" class="dropdown-item"><?= app_icon('table') ?> <?= e(__('btn_export_trainings_csv')) ?></a>
                        <a href="<?= base_url('export/csv?type=self_apps') ?>" class="dropdown-item"><?= app_icon('table') ?> <?= e(__('btn_export_self_apps_csv')) ?></a>
                        <div class="dropdown-divider"></div>
                        <a href="<?= base_url('cv/view') ?>" target="_blank" class="dropdown-item"><?= app_icon('file') ?> <?= e(__('cv_print_pdf')) ?></a>
                        <a href="<?= base_url('backups') ?>" class="dropdown-item"><?= app_icon('archive') ?> <?= e(__('menu_backups')) ?></a>
                        <a href="<?= base_url('history') ?>" class="dropdown-item"><?= app_icon('history') ?> <?= e(__('menu_history')) ?></a>
                        <div class="dropdown-divider"></div>
                        <a href="<?= base_url('help') ?>" class="dropdown-item"><?= app_icon('help') ?> <?= e(__('menu_help')) ?></a>
                    </div>
                </div>
            </div>

            <!-- Selector de Idiomas en Desktop -->
            <nav class="langs" aria-label="<?= e(__('nav_lang_aria')) ?>">
                <?php foreach ($languages as $lang): ?>
                    <a href="<?= e(current_url_with_lang($lang['code'])) ?>"
                       hreflang="<?= e($lang['code']) ?>"
                       lang="<?= e($lang['code']) ?>"
                       title="<?= e($lang['name_native']) ?>"
                       class="lang-link <?= $lang['code'] === $currentLang ? 'active' : '' ?>"
                       <?= $lang['code'] === $currentLang ? 'aria-current="true"' : '' ?>>
                        <?= e($lang['code']) ?>
                    </a>
                <?php endforeach; ?>
            </nav>

            <!-- Usuario & Salir -->
            <div class="userbox">
                <span style="font-weight: 600; white-space: nowrap;"><?= e($user['name']) ?></span>
                <form action="<?= base_url('logout') ?>" method="post" style="display:inline;">
                    <?= csrf_field() ?>
                    <button type="submit" class="link-button" title="<?= e(__('menu_logout')) ?>" aria-label="<?= e(__('menu_logout')) ?>">
                        <?= app_icon('logout') ?><span class="logout-text"><?= e(__('menu_logout')) ?></span>
                    </button>
                </form>
            </div>
        </div>
    </header>

    <div class="layout">
        <aside class="sidebar" id="mainSidebar" aria-label="<?= e(__('nav_sidebar_aria')) ?>">
            <!-- Selector de idioma móvil dentro del menú -->
            <div class="mobile-only-lang" style="margin-bottom: .75rem; padding: .45rem; gap: .25rem; flex-wrap: wrap;">
                <?php foreach ($languages as $lang): ?>
                    <a href="<?= e(current_url_with_lang($lang['code'])) ?>"
                       hreflang="<?= e($lang['code']) ?>"
                       lang="<?= e($lang['code']) ?>"
                       title="<?= e($lang['name_native']) ?>"
                       class="lang-link <?= $lang['code'] === $currentLang ? 'active' : '' ?>"
                       <?= $lang['code'] === $currentLang ? 'aria-current="true"' : '' ?>>
                        <?= e($lang['code']) ?>
                    </a>
                <?php endforeach; ?>
            </div>

            <nav aria-label="<?= e(__('nav_main_aria')) ?>">
                <a href="<?= base_url('dashboard') ?>"
                   class="nav-item <?= in_array($active, ['', 'dashboard'], true) ? 'active' : '' ?>">
                    <?= app_icon('home') ?> <?= e(__('menu_dashboard')) ?>
                </a>

                <!-- SECCIÓN MI ESPACIO / BÚSQUEDA DE EMPLEO -->
                <div class="nav-section"><?= e(__('nav_section_search')) ?></div>
                <a href="<?= base_url('jobs') ?>"
                   class="nav-item <?= str_starts_with($active, 'jobs') ? 'active' : '' ?>">
                    <?= app_icon('briefcase') ?> <?= e(__('menu_candidates')) ?>
                </a>
                <a href="<?= base_url('trainings') ?>"
                   class="nav-item <?= str_starts_with($active, 'trainings') ? 'active' : '' ?>">
                    <?= app_icon('graduation') ?> <?= e(__('menu_training')) ?>
                </a>
                <a href="<?= base_url('self-applications') ?>"
                   class="nav-item <?= str_starts_with($active, 'self-applications') ? 'active' : '' ?>">
                    <?= app_icon('send') ?> <?= e(__('menu_self_applications')) ?>
                </a>
                <a href="<?= base_url('cv') ?>"
                   class="nav-item <?= str_starts_with($active, 'cv') ? 'active' : '' ?>">
                    <?= app_icon('file') ?> <?= e(__('menu_cv_digital')) ?>
                </a>
                <a href="<?= base_url('video-cv') ?>"
                   class="nav-item <?= str_starts_with($active, 'video-cv') ? 'active' : '' ?>">
                    <?= app_icon('video') ?> <?= e(__('menu_video_cv')) ?>
                </a>
                <a href="<?= base_url('platforms') ?>"
                   class="nav-item <?= str_starts_with($active, 'platforms') ? 'active' : '' ?>">
                    <?= app_icon('key') ?> <?= e(__('menu_platforms')) ?>
                </a>

                <!-- SECCIÓN COMUNICACIÓN & HERRAMIENTAS -->
                <div class="nav-section"><?= e(__('nav_section_comm')) ?></div>
                <a href="<?= base_url('calendar') ?>"
                   class="nav-item <?= str_starts_with($active, 'calendar') || str_starts_with($active, 'appointments') ? 'active' : '' ?>">
                    <?= app_icon('calendar') ?> <?= e(__('menu_agenda')) ?>
                </a>
                <a href="<?= base_url('chat') ?>"
                   class="nav-item <?= str_starts_with($active, 'chat') ? 'active' : '' ?>">
                    <?= app_icon('message') ?> <?= e(__('menu_chat')) ?>
                    <?php if ($unreadChat > 0): ?>
                        <span class="badge-pill" style="margin-left: auto;"><?= $unreadChat ?></span>
                    <?php endif; ?>
                </a>
                <a href="<?= base_url('meet') ?>"
                   class="nav-item <?= str_starts_with($active, 'meet') ? 'active' : '' ?>">
                    <?= app_icon('video') ?> <?= e(__('menu_meet')) ?>
                </a>

                <!-- ESPACIO ORIENTADOR / ADMIN -->
                <?php if (Auth::isAdmin()): ?>
                    <div class="nav-section"><?= e(__('nav_section_counselor')) ?></div>
                    <a href="<?= base_url('counselor/candidates') ?>"
                       class="nav-item <?= str_starts_with($active, 'counselor/candidate') ? 'active' : '' ?>">
                        <?= app_icon('users') ?> <?= e(__('menu_counselor_candidates')) ?>
                    </a>
                    <a href="<?= base_url('counselor/activity') ?>"
                       class="nav-item <?= str_starts_with($active, 'counselor/activity') ? 'active' : '' ?>">
                        <?= app_icon('clipboard') ?> <?= e(__('menu_counselor_activity')) ?>
                    </a>
                    <a href="<?= base_url('ai/review') ?>"
                       class="nav-item <?= str_starts_with($active, 'ai') ? 'active' : '' ?>">
                        <?= app_icon('sparkles') ?> <?= e(__('menu_ai_copilot')) ?>
                    </a>
                    <a href="<?= base_url('notifications/groups') ?>"
                       class="nav-item <?= str_starts_with($active, 'notifications/groups') ? 'active' : '' ?>">
                        <?= app_icon('megaphone') ?> <?= e(__('nav_broadcast_groups')) ?>
                    </a>

                    <div class="nav-section"><?= e(__('menu_admin')) ?></div>
                    <a href="<?= base_url('admin/organization') ?>"
                       class="nav-item <?= str_starts_with($active, 'admin/organization') ? 'active' : '' ?>">
                        <?= app_icon('building') ?> <?= e(__('admin_organization_title')) ?>
                    </a>
                    <a href="<?= base_url('admin/options') ?>"
                       class="nav-item <?= str_starts_with($active, 'admin/options') ? 'active' : '' ?>">
                        <?= app_icon('settings') ?> <?= e(__('admin_options_title')) ?>
                    </a>
                    <a href="<?= base_url('admin/settings/languages') ?>"
                       class="nav-item <?= str_starts_with($active, 'admin/settings/languages') ? 'active' : '' ?>">
                        <?= app_icon('globe') ?> <?= e(__('admin_languages_title')) ?>
                    </a>
                    <a href="<?= base_url('sponsors') ?>"
                       class="nav-item <?= str_starts_with($active, 'sponsors') ? 'active' : '' ?>">
                        <?= app_icon('handshake') ?> <?= e(__('menu_sponsors')) ?>
                    </a>
                    <a href="<?= base_url('backups') ?>"
                       class="nav-item <?= str_starts_with($active, 'backups') ? 'active' : '' ?>">
                        <?= app_icon('archive') ?> <?= e(__('menu_backups')) ?>
                    </a>
                <?php endif; ?>

                <!-- UTILIDADES Y RGPD -->
                <div class="nav-section"><?= e(__('nav_section_data')) ?></div>
                <a href="<?= base_url('history') ?>"
                   class="nav-item <?= str_starts_with($active, 'history') ? 'active' : '' ?>">
                    <?= app_icon('history') ?> <?= e(__('menu_history')) ?>
                </a>
                <a href="<?= base_url('privacy') ?>"
                   class="nav-item <?= str_starts_with($active, 'privacy') ? 'active' : '' ?>">
                    <?= app_icon('shield') ?> <?= e(__('menu_privacy')) ?>
                </a>
                <a href="<?= base_url('help') ?>"
                   class="nav-item <?= str_starts_with($active, 'help') ? 'active' : '' ?>">
                    <?= app_icon('help') ?> <?= e(__('menu_help')) ?>
                </a>

                <div class="nav-section"><?= e(__('nav_section_legal')) ?></div>
                <a href="<?= base_url('legal/aviso') ?>" class="nav-item">
                    <?= app_icon('scale') ?> <?= e(__('legal_notice')) ?>
                </a>
                <a href="<?= base_url('legal/privacidad') ?>" class="nav-item">
                    <?= app_icon('shield') ?> <?= e(__('legal_privacy')) ?>
                </a>
                <a href="<?= base_url('legal/cookies') ?>" class="nav-item">
                    <?= app_icon('lock') ?> <?= e(__('legal_cookies')) ?>
                </a>
                <a href="<?= base_url('legal/accesibilidad') ?>" class="nav-item">
                    <?= app_icon('accessibility') ?> <?= e(__('legal_accessibility')) ?>
                </a>
            </nav>
        </aside>

        <main id="main" tabindex="-1">
            <?php foreach ($flashes as $flash): ?>
                <div class="alert <?= e($flash['type']) ?>"
                     role="<?= $flash['type'] === 'error' ? 'alert' : 'status' ?>">
                    <?= e($flash['msg']) ?>
                </div>
            <?php endforeach; ?>