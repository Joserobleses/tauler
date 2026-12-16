<?php
declare(strict_types=1);

init_session();

$flashes = get_flashes();
if (!empty($_SESSION['auth_expired'])) {
    unset($_SESSION['auth_expired']);
    array_unshift($flashes, ['type' => 'error', 'msg' => __('session_expired')]);
}
$languages = \App\I18n::getAvailableLanguages();
$currentLang = \App\I18n::getCurrentLang();
$L = \App\I18n::landing();
$appName = setting('app_name', 'Tauler') ?: 'Tauler';
$year = date('Y');
$fontSans = base_url('assets/fonts/inter-tight-latin.woff2');
$fontMono = base_url('assets/fonts/jetbrains-mono-latin.woff2');
?>
<!DOCTYPE html>
<html lang="<?= e($currentLang) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <meta name="description" content="<?= e($L['meta_description']) ?>">
    <meta name="theme-color" content="#F9F8F6">
    <title><?= e($appName) ?> · <?= e($L['meta_title_suffix']) ?></title>
    <link rel="icon" type="image/png" href="<?= e(base_url('logoTauler.png')) ?>">
    <link rel="canonical" href="<?= e(base_url('login')) ?>">
    <?php foreach ($languages as $lang): ?>
        <link rel="alternate" hreflang="<?= e($lang['code']) ?>" href="<?= e(current_url_with_lang($lang['code'])) ?>">
    <?php endforeach; ?>
    <link rel="alternate" hreflang="x-default" href="<?= e(base_url('login')) ?>">

    <style>
        /* ---------- Tipografía autoalojada (sin peticiones a terceros) ---------- */
        @font-face {
            font-family: 'Inter Tight';
            src: url('<?= e($fontSans) ?>') format('woff2');
            font-weight: 400;
            font-style: normal;
            font-display: swap;
        }
        @font-face {
            font-family: 'Inter Tight';
            src: url('<?= e($fontSans) ?>') format('woff2');
            font-weight: 500;
            font-style: normal;
            font-display: swap;
        }
        @font-face {
            font-family: 'Inter Tight';
            src: url('<?= e($fontSans) ?>') format('woff2');
            font-weight: 600;
            font-style: normal;
            font-display: swap;
        }
        @font-face {
            font-family: 'Inter Tight';
            src: url('<?= e($fontSans) ?>') format('woff2');
            font-weight: 700;
            font-style: normal;
            font-display: swap;
        }
        @font-face {
            font-family: 'JetBrains Mono';
            src: url('<?= e($fontMono) ?>') format('woff2');
            font-weight: 400;
            font-style: normal;
            font-display: swap;
        }
        @font-face {
            font-family: 'JetBrains Mono';
            src: url('<?= e($fontMono) ?>') format('woff2');
            font-weight: 500;
            font-style: normal;
            font-display: swap;
        }

        /* ---------- Tokens ---------- */
        :root {
            --bg: #F9F8F6;
            --bg-alt: #F3F1EA;
            --surface: #FFFDFB;
            --surface-2: #FCFBF8;
            --ink: #141517;
            --ink-soft: #2B2C2E;
            --muted: #5F5F59;
            --muted-2: #7A7A74;
            --line: #E2E2DF;
            --line-strong: #D2D1CB;
            --sage: #1B4332;
            --sage-2: #2D5A45;
            --sage-soft: #E8EEE6;
            --sage-light: #A8C3A0;
            --amber: #E8C27A;
            --danger: #8A2D1A;
            --font-sans: 'Inter Tight', 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            --font-mono: 'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, Consolas, 'Liberation Mono', monospace;
            --wrap: 1240px;
            --pad: 32px;
        }

        *, *::before, *::after { box-sizing: border-box; }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 90px;
            -webkit-text-size-adjust: 100%;
        }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--ink);
            font-family: var(--font-sans);
            font-size: 16px;
            line-height: 1.55;
            letter-spacing: -0.01em;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            overflow-x: hidden;
        }

        ::selection { background: var(--sage); color: #fff; }

        img, svg { display: block; }
        a { color: inherit; }
        button { font-family: inherit; }

        :focus-visible {
            outline: 2px solid var(--sage);
            outline-offset: 3px;
            border-radius: 2px;
        }

        .dark-section :focus-visible { outline-color: var(--sage-light); }

        .skip-link {
            position: fixed;
            left: 16px;
            top: -80px;
            z-index: 300;
            background: var(--ink);
            color: #fff;
            font-size: 13px;
            font-weight: 600;
            padding: 10px 16px;
            border-radius: 3px;
            text-decoration: none;
            transition: top .2s ease;
        }
        .skip-link:focus { top: 16px; }

        .wrap {
            width: min(calc(100% - (var(--pad) * 2)), var(--wrap));
            margin-inline: auto;
        }

        .mono {
            font-family: var(--font-mono);
            font-size: 10px;
            font-weight: 400;
            letter-spacing: 0.09em;
            text-transform: uppercase;
            font-variant-numeric: tabular-nums;
        }

        .kicker {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-family: var(--font-mono);
            font-size: 9.5px;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--muted);
            line-height: 1.4;
        }
        .kicker::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--sage);
            box-shadow: 0 0 0 3px rgba(27, 67, 50, .1);
            flex: none;
        }
        .kicker::after {
            content: "";
            width: 36px;
            height: 1px;
            background: var(--line-strong);
            margin-left: 2px;
            flex: none;
        }

        /* ---------- Botones ---------- */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font-family: var(--font-sans);
            font-size: 13px;
            font-weight: 600;
            letter-spacing: -0.01em;
            line-height: 1;
            padding: 14px 19px;
            border-radius: 3px;
            border: 1px solid transparent;
            cursor: pointer;
            text-decoration: none;
            white-space: nowrap;
            transition: background-color .22s ease, border-color .22s ease, color .22s ease, transform .22s ease;
        }
        .btn svg { width: 15px; height: 15px; flex: none; transition: transform .25s cubic-bezier(.2, .7, .2, 1); }
        .btn:hover svg { transform: translateX(3px); }
        .btn:active { transform: translateY(1px); }

        .btn-dark { background: var(--ink); color: #fff; border-color: var(--ink); }
        .btn-dark:hover { background: var(--sage); border-color: var(--sage); color: #fff; }

        .btn-outline { background: transparent; color: var(--ink); border-color: var(--line-strong); }
        .btn-outline:hover { background: var(--surface); border-color: var(--ink); }

        .btn-access { padding: 10px 14px; font-size: 12px; gap: 8px; }
        .btn-access svg { width: 12px; height: 12px; }
        .btn-access:hover svg { transform: translate(2px, -2px); }

        .link-arrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            font-weight: 500;
            color: var(--ink);
            text-decoration: none;
            padding-bottom: 4px;
            border-bottom: 1px solid var(--line-strong);
            transition: border-color .2s ease, gap .2s ease;
        }
        .link-arrow svg { width: 13px; height: 13px; transition: transform .25s ease; }
        .link-arrow:hover { border-color: var(--ink); }
        .link-arrow:hover svg { transform: translateY(2px); }

        /* ---------- Cabecera ---------- */
        .site-header {
            position: sticky;
            top: 0;
            z-index: 100;
            background: transparent;
            border-bottom: 1px solid transparent;
            transition: background-color .3s ease, border-color .3s ease, backdrop-filter .3s ease;
        }
        .site-header.is-scrolled {
            background: rgba(249, 248, 246, .88);
            -webkit-backdrop-filter: blur(14px);
            backdrop-filter: blur(14px);
            border-bottom-color: var(--line);
        }
        .header-inner {
            display: flex;
            align-items: center;
            gap: 26px;
            height: 76px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 11px;
            text-decoration: none;
            color: var(--ink);
            flex: none;
        }
        .brand-mark { width: 26px; height: 26px; flex: none; }
        .brand-mark svg { width: 26px; height: 26px; }
        .brand-word {
            font-size: 22px;
            font-weight: 600;
            letter-spacing: -0.055em;
            line-height: 1;
        }
        .brand-tag {
            margin-left: 2px;
            padding-left: 12px;
            border-left: 1px solid var(--line-strong);
            font-family: var(--font-mono);
            font-size: 7.5px;
            letter-spacing: 0.13em;
            line-height: 1.45;
            color: var(--muted-2);
            text-transform: uppercase;
            max-width: 86px;
        }

        .main-nav {
            display: flex;
            align-items: center;
            gap: 28px;
            margin-left: auto;
        }
        .main-nav a {
            position: relative;
            padding: 6px 0;
            font-size: 12.5px;
            color: #4B4B46;
            text-decoration: none;
            transition: color .2s ease;
        }
        .main-nav a::after {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            height: 1px;
            background: var(--ink);
            transform: scaleX(0);
            transform-origin: left center;
            transition: transform .28s cubic-bezier(.2, .7, .2, 1);
        }
        .main-nav a:hover { color: var(--ink); }
        .main-nav a:hover::after { transform: scaleX(1); }

        .header-actions { display: flex; align-items: center; gap: 14px; }

        .lang-menu { position: relative; }
        .lang-menu summary {
            list-style: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 8px 4px;
            font-family: var(--font-mono);
            font-size: 10px;
            letter-spacing: 0.06em;
            color: #4B4B46;
            transition: color .2s ease;
        }
        .lang-menu summary::-webkit-details-marker { display: none; }
        .lang-menu summary::marker { content: ""; }
        .lang-menu summary:hover { color: var(--ink); }
        .lang-menu summary svg { width: 9px; height: 9px; transition: transform .2s ease; }
        .lang-menu[open] summary svg { transform: rotate(180deg); }
        .lang-pop {
            position: absolute;
            right: 0;
            top: calc(100% + 8px);
            min-width: 176px;
            padding: 5px;
            background: var(--surface);
            border: 1px solid var(--line-strong);
            border-radius: 3px;
            z-index: 130;
        }
        .lang-pop a {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            padding: 8px 10px;
            font-size: 12px;
            color: #3D3D39;
            text-decoration: none;
            border-radius: 2px;
            transition: background-color .15s ease, color .15s ease;
        }
        .lang-pop a:hover { background: var(--bg-alt); color: var(--ink); }
        .lang-pop a.is-active { background: var(--sage); color: #fff; }
        .lang-code { font-family: var(--font-mono); font-size: 9px; opacity: .65; }

        /* ---------- Hero ---------- */
        .hero { position: relative; padding: 58px 0 84px; }

        .hero-grid {
            display: grid;
            grid-template-columns: minmax(0, .86fr) minmax(0, 1.14fr);
            gap: 52px;
            align-items: center;
        }

        .hero-copy { max-width: 560px; min-width: 0; }

        .hero h1 {
            margin: 22px 0 24px;
            font-size: clamp(3rem, 5.15vw, 5rem);
            font-weight: 600;
            line-height: 0.94;
            letter-spacing: -0.06em;
        }
        .hero h1 .accent { color: var(--sage); }

        .hero-sub {
            margin: 0;
            max-width: 44ch;
            font-size: clamp(1rem, 1.2vw, 1.125rem);
            line-height: 1.6;
            color: #4E4E49;
        }

        .hero-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px 24px;
            margin-top: 30px;
        }

        .trust-line {
            display: flex;
            flex-wrap: wrap;
            gap: 8px 16px;
            margin-top: 26px;
            font-family: var(--font-mono);
            font-size: 8.5px;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--muted-2);
        }
        .trust-line span { display: inline-flex; align-items: center; gap: 6px; }
        .trust-line span + span::before {
            content: "";
            width: 3px;
            height: 3px;
            border-radius: 50%;
            background: var(--line-strong);
            margin-right: 10px;
        }
        .trust-line svg { width: 11px; height: 11px; color: var(--sage); flex: none; }

        .hero-note {
            display: grid;
            grid-template-columns: auto 1fr;
            gap: 12px;
            align-items: start;
            margin-top: 34px;
            padding-top: 18px;
            border-top: 1px solid var(--line);
            max-width: 430px;
        }
        .hero-note .note-mark {
            font-family: Georgia, 'Times New Roman', serif;
            font-size: 32px;
            line-height: 0.78;
            color: var(--sage);
        }
        .hero-note p {
            margin: 0;
            font-size: 13px;
            line-height: 1.5;
            color: #3D3D39;
            letter-spacing: -0.015em;
        }
        .hero-note .mono {
            display: block;
            margin-top: 7px;
            font-size: 7.5px;
            letter-spacing: 0.11em;
            color: var(--muted-2);
        }

        /* ---------- Previsualización del panel ---------- */
        .hero-preview { position: relative; min-width: 0; z-index: 1; }

        .preview-label {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 14px;
            font-family: var(--font-mono);
            font-size: 8px;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--muted-2);
        }
        .preview-label .pulse {
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: var(--sage);
            animation: pulse 2.6s ease-in-out infinite;
        }

        .preview-stage { position: relative; padding: 0 0 30px 30px; }
        .preview-stage::before {
            content: "";
            position: absolute;
            top: 24px;
            right: -24px;
            bottom: 6px;
            left: 56px;
            border: 1px solid var(--line);
            background: var(--bg-alt);
            z-index: 0;
        }

        .app-shell {
            position: relative;
            z-index: 1;
            background: #fff;
            border: 1px solid var(--line-strong);
            border-radius: 12px 12px 0 12px;
            overflow: hidden;
        }
        .app-notch {
            position: absolute;
            right: -1px;
            bottom: -1px;
            z-index: 4;
            width: 44px;
            height: 44px;
            background: linear-gradient(135deg, transparent 47%, var(--line-strong) 47%, var(--line-strong) 49.5%, var(--bg) 49.5%);
            pointer-events: none;
        }

        .float-card {
            position: absolute;
            left: -8px;
            bottom: 2px;
            z-index: 5;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            background: var(--surface);
            border: 1px solid var(--line-strong);
            border-radius: 3px;
        }
        .float-card-icon {
            width: 28px;
            height: 28px;
            display: grid;
            place-items: center;
            border: 1px solid var(--line);
            color: var(--sage);
            flex: none;
        }
        .float-card-icon svg { width: 14px; height: 14px; }
        .float-card strong {
            display: block;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: -0.01em;
            line-height: 1.25;
        }
        .float-card span {
            display: block;
            margin-top: 2px;
            font-family: var(--font-mono);
            font-size: 7.5px;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: var(--muted-2);
            line-height: 1.3;
        }

        .preview-caption {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin-top: 12px;
            padding-left: 30px;
            font-family: var(--font-mono);
            font-size: 7.5px;
            letter-spacing: 0.09em;
            text-transform: uppercase;
            color: var(--muted-2);
        }

        /* --- UI interna de la demo (escala reducida deliberadamente) --- */
        .app-top {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 9px 12px;
            background: var(--surface-2);
            border-bottom: 1px solid #ECEBE6;
        }
        .traffic { display: flex; gap: 5px; flex: none; }
        .traffic span { width: 7px; height: 7px; border-radius: 50%; border: 1px solid #C5C3BC; }
        .traffic span:first-child { background: #D9D7D0; }
        .app-crumb { font-size: 10px; color: var(--muted-2); white-space: nowrap; }
        .app-crumb b { color: var(--ink); font-weight: 600; }
        .app-search {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-left: auto;
            width: 210px;
            padding: 5px 8px;
            border: 1px solid #E6E4DE;
            border-radius: 3px;
            background: #fff;
            font-size: 9px;
            color: #92918A;
            white-space: nowrap;
            overflow: hidden;
        }
        .app-search svg { width: 10px; height: 10px; flex: none; }
        .app-search kbd {
            margin-left: auto;
            font-family: var(--font-mono);
            font-size: 7.5px;
            color: #8A8982;
            border: 1px solid #E6E4DE;
            padding: 1px 4px;
            border-radius: 2px;
        }
        .avatar {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: inline-grid;
            place-items: center;
            flex: none;
            background: var(--sage-soft);
            color: var(--sage);
            font-size: 8.5px;
            font-weight: 700;
            letter-spacing: 0;
            line-height: 1;
        }
        .avatar-ink { background: var(--ink); color: #fff; }
        .avatar-sand { background: #EFE8DA; color: #7A5B2E; }
        .avatar-stone { background: #EAE9E4; color: #4E4E49; }

        .app-body {
            display: grid;
            grid-template-columns: 152px minmax(0, 1fr);
            min-height: 426px;
        }

        .app-side {
            display: flex;
            flex-direction: column;
            padding: 14px 9px 12px;
            background: var(--surface-2);
            border-right: 1px solid #ECEBE6;
        }
        .side-label {
            padding: 0 8px 8px;
            font-family: var(--font-mono);
            font-size: 7px;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: #92918A;
        }
        .side-item {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 7px 8px;
            border-radius: 3px;
            font-size: 10.5px;
            color: #5C5C56;
            line-height: 1.2;
        }
        .side-item svg { width: 13px; height: 13px; opacity: .65; flex: none; }
        .side-item .count {
            margin-left: auto;
            font-family: var(--font-mono);
            font-size: 8px;
            color: #8A8982;
        }
        .side-item.active { background: var(--sage-soft); color: var(--sage); font-weight: 600; }
        .side-item.active svg { opacity: 1; }
        .side-item.active .count { color: var(--sage); }
        .side-foot {
            margin-top: auto;
            padding: 10px 8px 0;
            border-top: 1px solid #ECEBE6;
        }
        .side-secure {
            display: flex;
            align-items: center;
            gap: 6px;
            font-family: var(--font-mono);
            font-size: 7.5px;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: var(--sage);
        }
        .side-secure svg { width: 10px; height: 10px; flex: none; }
        .side-export {
            display: flex;
            justify-content: space-between;
            margin-top: 8px;
            font-family: var(--font-mono);
            font-size: 7.5px;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: #8A8982;
        }

        .app-main {
            min-width: 0;
            padding: 16px 18px 18px;
            background: #FFFDFB;
        }
        .app-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 14px;
        }
        .app-head h3 {
            margin: 0;
            font-size: 17px;
            font-weight: 600;
            letter-spacing: -0.035em;
            line-height: 1.15;
        }
        .app-head p {
            margin: 3px 0 0;
            font-size: 9px;
            color: var(--muted-2);
        }
        .app-actions { display: flex; gap: 6px; flex: none; }
        .app-btn {
            display: inline-flex;
            align-items: center;
            padding: 5px 8px;
            border: 1px solid #E4E2DC;
            border-radius: 3px;
            background: #fff;
            font-size: 8.5px;
            font-weight: 500;
            color: var(--ink);
            white-space: nowrap;
            line-height: 1.2;
        }
        .app-btn.dark { background: var(--ink); border-color: var(--ink); color: #fff; }

        .metrics {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            margin-bottom: 12px;
            border: 1px solid #ECEBE6;
            border-radius: 4px;
            overflow: hidden;
            background: #fff;
        }
        .metric {
            position: relative;
            min-width: 0;
            padding: 10px 11px 11px;
            border-right: 1px solid #ECEBE6;
        }
        .metric:last-child { border-right: 0; }
        .metric .m-label {
            display: block;
            font-size: 8px;
            color: var(--muted-2);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .metric strong {
            display: block;
            margin-top: 2px;
            font-size: 25px;
            font-weight: 600;
            letter-spacing: -0.055em;
            line-height: 1.1;
            font-variant-numeric: tabular-nums;
        }
        .metric em {
            display: inline-block;
            margin-top: 2px;
            font-style: normal;
            font-family: var(--font-mono);
            font-size: 7.5px;
            letter-spacing: 0.02em;
            color: var(--sage);
        }
        .metric .spark {
            position: absolute;
            right: 8px;
            top: 10px;
            width: 38px;
            height: 16px;
            opacity: .55;
        }

        .app-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.12fr) minmax(0, .88fr);
            gap: 10px;
        }
        .app-panel {
            min-width: 0;
            background: #fff;
            border: 1px solid #ECEBE6;
            border-radius: 4px;
            overflow: hidden;
        }
        .app-panel-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 9px 10px;
            border-bottom: 1px solid #F0EFEA;
            font-size: 9.5px;
            font-weight: 600;
            letter-spacing: -0.01em;
        }
        .app-panel-head span {
            font-weight: 400;
            font-size: 8px;
            color: var(--muted-2);
            white-space: nowrap;
        }
        .appt {
            display: grid;
            grid-template-columns: 34px minmax(0, 1fr) auto;
            gap: 8px;
            align-items: center;
            padding: 9px 10px;
            border-bottom: 1px solid #F4F3EE;
        }
        .appt:last-child { border-bottom: 0; }
        .appt time {
            font-family: var(--font-mono);
            font-size: 8px;
            color: var(--muted-2);
            letter-spacing: -0.02em;
        }
        .appt strong {
            display: block;
            font-size: 9.5px;
            font-weight: 600;
            line-height: 1.3;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .appt span {
            display: block;
            font-size: 8px;
            color: var(--muted-2);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .appt .tag {
            display: inline-block;
            padding: 2px 5px;
            border: 1px solid #DDE7DA;
            border-radius: 99px;
            background: #EFF4EC;
            color: var(--sage);
            font-family: var(--font-mono);
            font-size: 6.8px;
            letter-spacing: 0.03em;
            text-transform: uppercase;
            white-space: nowrap;
        }
        .appt .tag-plain { border-color: #E6E4DE; background: #FAF9F6; color: var(--muted-2); }

        .copilot-panel { background: #F7F5EF; }
        .copilot-panel .app-panel-head { border-bottom-color: #E8E5DC; }
        .copilot-panel .app-panel-head .spark-ico { color: var(--sage); display: inline-flex; align-items: center; gap: 5px; }
        .copilot-panel .app-panel-head .spark-ico svg { width: 11px; height: 11px; }
        .copilot-body { padding: 10px; }
        .copilot-bubble { margin: 0; font-size: 9.5px; line-height: 1.48; color: #3D3D39; }
        .copilot-tags { display: flex; flex-wrap: wrap; gap: 4px; margin: 8px 0; }
        .copilot-tags span {
            padding: 2px 5px;
            border: 1px solid #DDD9CC;
            border-radius: 2px;
            background: #FFFDF8;
            font-family: var(--font-mono);
            font-size: 7px;
            letter-spacing: 0.02em;
            color: #5C5C56;
        }
        .copilot-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 6px;
            padding-top: 8px;
            border-top: 1px solid #E8E5DC;
        }
        .copilot-foot small { font-size: 7.5px; color: var(--muted-2); line-height: 1.3; }
        .copilot-foot .mini-btn {
            flex: none;
            padding: 4px 7px;
            border-radius: 2px;
            background: var(--sage);
            color: #fff;
            font-family: var(--font-mono);
            font-size: 7px;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        /* ---------- Secciones ---------- */
        .section { padding: 96px 0; border-top: 1px solid var(--line); }

        .section-head { margin-bottom: 44px; }
        .section-head .kicker { margin-bottom: 20px; }
        .section-title-row {
            display: grid;
            grid-template-columns: minmax(0, 1.15fr) minmax(0, .85fr);
            gap: 48px;
            align-items: end;
        }
        .section-title-row h2 {
            margin: 0;
            font-size: clamp(2.3rem, 4.1vw, 3.9rem);
            font-weight: 600;
            line-height: 0.97;
            letter-spacing: -0.052em;
            max-width: 15ch;
        }
        .section-title-row p {
            margin: 0;
            max-width: 42ch;
            justify-self: end;
            font-size: 14.5px;
            line-height: 1.65;
            color: var(--muted);
        }

        /* ---------- Bento grid ---------- */
        .bento {
            display: grid;
            grid-template-columns: repeat(12, minmax(0, 1fr));
            gap: 1px;
            background: var(--line-strong);
            border: 1px solid var(--line-strong);
        }
        .bento-cell {
            position: relative;
            min-width: 0;
            padding: 26px;
            background: var(--surface-2);
            overflow: hidden;
            transition: background-color .3s ease;
        }
        .bento-cell::before {
            content: "";
            position: absolute;
            left: 0;
            top: 0;
            width: 0;
            height: 2px;
            background: var(--sage);
            transition: width .5s cubic-bezier(.2, .7, .2, 1);
        }
        .bento-cell:hover { background: var(--surface); }
        .bento-cell:hover::before { width: 100%; }

        .cell-a { grid-column: span 7; grid-row: span 2; display: flex; flex-direction: column; }
        .cell-b, .cell-c { grid-column: span 5; min-height: 256px; display: flex; flex-direction: column; }
        .cell-d, .cell-e, .cell-f { grid-column: span 4; min-height: 304px; display: flex; flex-direction: column; }
        .cell-g { grid-column: span 12; }

        .cell-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 20px;
        }
        .cell-head-main { display: flex; align-items: flex-start; gap: 12px; min-width: 0; }
        .cell-icon {
            width: 32px;
            height: 32px;
            display: grid;
            place-items: center;
            flex: none;
            border: 1px solid var(--line-strong);
            border-radius: 2px;
            color: var(--sage);
            background: var(--surface);
        }
        .cell-icon svg { width: 15px; height: 15px; }
        .cell-title {
            margin: 0 0 4px;
            font-size: 17.5px;
            font-weight: 600;
            line-height: 1.15;
            letter-spacing: -0.035em;
        }
        .cell-desc {
            margin: 0;
            max-width: 48ch;
            font-size: 12.5px;
            line-height: 1.5;
            color: var(--muted);
        }
        .cell-index {
            flex: none;
            padding-top: 2px;
            font-family: var(--font-mono);
            font-size: 8px;
            letter-spacing: 0.09em;
            color: #92918A;
            text-transform: uppercase;
        }

        /* --- Celda A · Candidatos --- */
        .ui-filterbar {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
            margin-bottom: 12px;
        }
        .chip {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 8px;
            border: 1px solid #E6E4DE;
            border-radius: 2px;
            background: var(--surface);
            font-size: 10px;
            color: var(--muted);
            line-height: 1.2;
            white-space: nowrap;
        }
        .chip b { font-family: var(--font-mono); font-size: 8px; font-weight: 500; color: var(--muted-2); }
        .chip.is-active { background: var(--ink); border-color: var(--ink); color: #fff; }
        .chip.is-active b { color: rgba(255, 255, 255, .65); }
        .ui-filterbar .filter-end {
            margin-left: auto;
            font-family: var(--font-mono);
            font-size: 7.5px;
            letter-spacing: 0.07em;
            text-transform: uppercase;
            color: var(--muted-2);
            white-space: nowrap;
        }

        .cand-table { border: 1px solid #E8E6E0; border-radius: 3px; background: #fff; overflow: hidden; }
        .cand-row {
            display: grid;
            grid-template-columns: 30px minmax(0, 1.25fr) minmax(0, .8fr) auto 14px;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-bottom: 1px solid #F0EFEA;
            transition: background-color .2s ease;
        }
        .cand-row:last-child { border-bottom: 0; }
        .cand-row:hover { background: #FCFBF8; }
        .cand-row.is-selected { background: #F7F6F1; }
        .cand-row.is-selected:hover { background: #F4F2EB; }
        .cand-id { min-width: 0; }
        .cand-id strong {
            display: block;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: -0.015em;
            line-height: 1.3;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .cand-id span {
            display: block;
            font-size: 10px;
            color: var(--muted-2);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .status {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            justify-self: start;
            padding: 3px 7px;
            border: 1px solid var(--line);
            border-radius: 99px;
            font-family: var(--font-mono);
            font-size: 7.5px;
            letter-spacing: 0.03em;
            text-transform: uppercase;
            color: var(--muted);
            white-space: nowrap;
            line-height: 1.2;
        }
        .status::before { content: ""; width: 4px; height: 4px; border-radius: 50%; background: currentColor; opacity: .7; }
        .status-sage { background: var(--sage-soft); border-color: #D7E2D3; color: var(--sage); }
        .status-sand { background: #F4EEE1; border-color: #E7DCC6; color: #7A5B2E; }
        .status-dark { background: var(--ink); border-color: var(--ink); color: #fff; }
        .cand-date {
            font-family: var(--font-mono);
            font-size: 8px;
            letter-spacing: -0.01em;
            color: var(--muted-2);
            white-space: nowrap;
        }
        .cand-arrow { font-size: 11px; color: var(--muted-2); line-height: 1; }

        .cand-foot {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            gap: 22px;
            margin-top: 16px;
            padding-top: 16px;
            border-top: 1px solid var(--line);
        }
        .cand-note .mono { display: block; margin-bottom: 7px; font-size: 7.5px; color: var(--muted-2); letter-spacing: 0.09em; }
        .cand-note p {
            margin: 0;
            font-size: 12px;
            line-height: 1.55;
            color: #3D3D39;
            font-style: italic;
        }
        .mini-timeline { display: flex; flex-direction: column; gap: 7px; }
        .tl-item { display: flex; align-items: center; gap: 9px; font-size: 10.5px; color: var(--muted-2); }
        .tl-item .tl-dot {
            position: relative;
            width: 8px;
            height: 8px;
            flex: none;
            border-radius: 50%;
            border: 1px solid var(--line-strong);
            background: var(--surface);
        }
        .tl-item:not(:last-child) .tl-dot::after {
            content: "";
            position: absolute;
            left: 50%;
            top: 8px;
            width: 1px;
            height: 15px;
            background: var(--line);
            transform: translateX(-50%);
        }
        .tl-item b { font-weight: 500; color: var(--muted); }
        .tl-item em { margin-left: auto; font-style: normal; font-family: var(--font-mono); font-size: 7.5px; color: var(--muted-2); }
        .tl-item.is-done .tl-dot { background: var(--sage); border-color: var(--sage); }
        .tl-item.is-done b { color: var(--muted); }
        .tl-item.is-now .tl-dot { background: var(--surface); border-color: var(--sage); box-shadow: inset 0 0 0 2px var(--surface), inset 0 0 0 4px var(--sage); }
        .tl-item.is-now b { color: var(--ink); font-weight: 600; }
        .tl-item.is-now em { color: var(--sage); }

        /* --- Celda B · Videollamada y chat --- */
        .call-stage {
            display: grid;
            grid-template-columns: minmax(0, 1.18fr) minmax(0, .82fr);
            gap: 8px;
            flex: 1;
            min-height: 0;
        }
        .video-tile {
            position: relative;
            min-height: 152px;
            border-radius: 3px;
            overflow: hidden;
            background: #1B2A24;
            color: #F2F0EA;
        }
        .video-tile::before {
            content: "";
            position: absolute;
            inset: 0;
            background-image: linear-gradient(rgba(255, 255, 255, .05) 1px, transparent 1px), linear-gradient(90deg, rgba(255, 255, 255, .05) 1px, transparent 1px);
            background-size: 28px 28px;
            opacity: .55;
        }
        .live-tag {
            position: absolute;
            top: 9px;
            left: 9px;
            z-index: 2;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 6px;
            border-radius: 2px;
            background: rgba(13, 18, 16, .6);
            font-family: var(--font-mono);
            font-size: 7px;
            letter-spacing: 0.08em;
            color: #E8E6E0;
        }
        .live-tag i { width: 4px; height: 4px; border-radius: 50%; background: #E28B6D; animation: pulse 2s ease-in-out infinite; }
        .video-avatar {
            position: absolute;
            left: 50%;
            top: 46%;
            transform: translate(-50%, -50%);
            width: 54px;
            height: 54px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: var(--sage-light);
            color: #12241C;
            font-size: 17px;
            font-weight: 600;
            letter-spacing: -0.04em;
        }
        .video-self {
            position: absolute;
            right: 8px;
            bottom: 36px;
            z-index: 2;
            width: 42px;
            height: 54px;
            display: grid;
            place-items: center;
            border: 1px solid rgba(255, 255, 255, .28);
            border-radius: 2px;
            background: #2B3C34;
            font-family: var(--font-mono);
            font-size: 8px;
            color: #E8E6E0;
        }
        .video-name {
            position: absolute;
            left: 9px;
            bottom: 9px;
            z-index: 2;
            font-size: 9px;
            font-weight: 600;
            line-height: 1.2;
        }
        .video-name span { display: block; margin-top: 1px; font-weight: 400; font-size: 7.5px; color: rgba(242, 240, 234, .62); }
        .call-controls {
            position: absolute;
            right: 9px;
            bottom: 8px;
            z-index: 2;
            display: flex;
            gap: 4px;
        }
        .call-controls span {
            width: 21px;
            height: 21px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: rgba(255, 255, 255, .12);
            color: #F2F0EA;
        }
        .call-controls span svg { width: 10px; height: 10px; }
        .call-controls span.is-end { background: #B85C45; }
        .call-chat {
            display: flex;
            flex-direction: column;
            gap: 5px;
            min-width: 0;
            padding: 8px;
            border: 1px solid #E8E6E0;
            border-radius: 3px;
            background: #fff;
        }
        .chat-top {
            display: flex;
            justify-content: space-between;
            padding-bottom: 6px;
            margin-bottom: 2px;
            border-bottom: 1px solid #F0EFEA;
            font-family: var(--font-mono);
            font-size: 7px;
            letter-spacing: 0.07em;
            text-transform: uppercase;
            color: var(--muted-2);
        }
        .bubble {
            max-width: 92%;
            padding: 6px 7px;
            border-radius: 3px;
            font-size: 8.5px;
            line-height: 1.35;
        }
        .bubble-left { align-self: flex-start; background: var(--bg-alt); color: #3D3D39; border-bottom-left-radius: 1px; }
        .bubble-right { align-self: flex-end; background: var(--sage); color: #fff; border-bottom-right-radius: 1px; }
        .chat-input {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 6px;
            margin-top: auto;
            padding: 5px 6px;
            border: 1px solid #E8E6E0;
            border-radius: 2px;
            font-size: 8px;
            color: #92918A;
        }
        .chat-input span { font-family: var(--font-mono); font-size: 8px; color: var(--muted-2); }

        /* --- Celda C · CV en vídeo --- */
        .vcard {
            display: grid;
            grid-template-columns: 138px minmax(0, 1fr);
            gap: 14px;
            align-items: center;
            padding: 10px;
            border: 1px solid #E8E6E0;
            border-radius: 3px;
            background: #fff;
        }
        .vthumb {
            position: relative;
            height: 96px;
            border-radius: 2px;
            overflow: hidden;
            background: #1B2A24;
            display: grid;
            place-items: center;
        }
        .vthumb::before {
            content: "";
            position: absolute;
            inset: 0;
            background-image: linear-gradient(rgba(255, 255, 255, .05) 1px, transparent 1px), linear-gradient(90deg, rgba(255, 255, 255, .05) 1px, transparent 1px);
            background-size: 22px 22px;
        }
        .vthumb .play {
            position: relative;
            z-index: 1;
            width: 30px;
            height: 30px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: rgba(249, 248, 246, .94);
            color: var(--ink);
        }
        .vthumb .play svg { width: 11px; height: 11px; margin-left: 1px; }
        .vthumb .duration {
            position: absolute;
            right: 6px;
            bottom: 6px;
            z-index: 1;
            padding: 2px 4px;
            border-radius: 2px;
            background: rgba(13, 18, 16, .7);
            font-family: var(--font-mono);
            font-size: 7px;
            color: #F2F0EA;
        }
        .vmeta { min-width: 0; }
        .vmeta .mono { display: block; margin-bottom: 5px; font-size: 7px; color: var(--muted-2); letter-spacing: 0.08em; }
        .vmeta strong { display: block; font-size: 13px; font-weight: 600; letter-spacing: -0.02em; line-height: 1.25; }
        .vmeta > span { display: block; margin-top: 2px; font-size: 10px; color: var(--muted-2); }
        .vfeedback {
            display: flex;
            align-items: flex-start;
            gap: 7px;
            margin-top: 9px;
            padding-top: 8px;
            border-top: 1px solid #F0EFEA;
            font-size: 9.5px;
            line-height: 1.4;
            color: #3D3D39;
            font-style: italic;
        }
        .avatar-xs { width: 19px; height: 19px; font-size: 6.5px; }
        .vchecks {
            display: flex;
            flex-wrap: wrap;
            gap: 6px 14px;
            margin-top: 12px;
            font-family: var(--font-mono);
            font-size: 7.5px;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: var(--muted-2);
        }
        .vchecks .is-ok { color: var(--sage); }
        .vchecks .is-accent { margin-left: auto; color: var(--ink); }

        /* --- Celda D · Autocandidaturas --- */
        .stat-big {
            display: flex;
            align-items: baseline;
            flex-wrap: wrap;
            gap: 8px 10px;
            margin-top: 2px;
        }
        .stat-big strong {
            font-size: 58px;
            font-weight: 600;
            letter-spacing: -0.07em;
            line-height: 0.9;
            font-variant-numeric: tabular-nums;
        }
        .stat-big span { font-size: 11px; color: var(--muted); line-height: 1.3; max-width: 8ch; }
        .stat-big em {
            margin-left: auto;
            font-style: normal;
            font-family: var(--font-mono);
            font-size: 7.5px;
            letter-spacing: 0.03em;
            color: var(--sage);
            white-space: nowrap;
        }
        .bars {
            display: flex;
            align-items: flex-end;
            gap: 6px;
            height: 58px;
            margin-top: 18px;
            padding-bottom: 1px;
            border-bottom: 1px solid var(--line);
        }
        .bars i {
            flex: 1;
            height: var(--h, 40%);
            background: #DFE5DC;
            border-radius: 1px 1px 0 0;
            transition: background-color .25s ease;
        }
        .bento-cell:hover .bars i { background: #D3DDCF; }
        .bars i.is-now { background: var(--sage); }
        .bento-cell:hover .bars i.is-now { background: var(--sage); }
        .bars-axis {
            display: flex;
            justify-content: space-between;
            margin-top: 6px;
            font-family: var(--font-mono);
            font-size: 7px;
            letter-spacing: 0.04em;
            color: #92918A;
        }
        .stat-rows { margin-top: 14px; border-top: 1px solid var(--line); }
        .stat-rows div {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 8px 0;
            border-bottom: 1px solid var(--line);
            font-size: 11px;
            color: var(--muted);
        }
        .stat-rows b { font-family: var(--font-mono); font-size: 10px; font-weight: 500; color: var(--ink); }

        /* --- Celda E · Grupos de difusión --- */
        .flow { display: flex; flex-direction: column; flex: 1; }
        .flow-node {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 11px;
            border: 1px solid #E8E6E0;
            border-radius: 3px;
            background: #fff;
        }
        .flow-node .status { margin-left: auto; }
        .flow-icon {
            width: 26px;
            height: 26px;
            display: grid;
            place-items: center;
            flex: none;
            border: 1px solid #D7E2D3;
            border-radius: 2px;
            background: var(--sage-soft);
            color: var(--sage);
        }
        .flow-icon svg { width: 12px; height: 12px; }
        .flow-node strong { display: block; font-size: 11px; font-weight: 600; letter-spacing: -0.01em; line-height: 1.3; }
        .flow-node span { display: block; margin-top: 1px; font-size: 9px; color: var(--muted-2); line-height: 1.3; }
        .flow-line { width: 1px; height: 16px; margin-left: 24px; background: var(--line-strong); }
        .flow-node-soft { background: var(--surface); }
        .avatars { display: flex; flex: none; }
        .avatars span {
            width: 22px;
            height: 22px;
            display: grid;
            place-items: center;
            margin-left: -5px;
            border: 1px solid #fff;
            border-radius: 50%;
            background: #EAE9E4;
            font-family: var(--font-mono);
            font-size: 6.5px;
            color: #4E4E49;
            line-height: 1;
        }
        .avatars span:first-child { margin-left: 0; background: var(--sage-soft); color: var(--sage); }
        .avatars span:nth-child(2) { background: #EFE8DA; color: #7A5B2E; }
        .avatars span:last-child { background: var(--ink); color: #fff; }
        .flow-result {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-top: auto;
            padding-top: 14px;
            font-family: var(--font-mono);
            font-size: 8px;
            letter-spacing: 0.03em;
            color: var(--muted);
        }
        .flow-result .ok { color: var(--sage); }
        .flow-result i { font-style: normal; color: var(--line-strong); }

        /* --- Celda F · Agenda --- */
        .day-strip {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 4px;
            margin-bottom: 12px;
        }
        .day-strip div {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 2px;
            padding: 7px 2px 6px;
            border: 1px solid #E8E6E0;
            border-radius: 3px;
            background: #fff;
            line-height: 1.2;
        }
        .day-strip span { font-family: var(--font-mono); font-size: 7px; letter-spacing: 0.05em; color: var(--muted-2); }
        .day-strip b { font-size: 12px; font-weight: 600; letter-spacing: -0.03em; font-variant-numeric: tabular-nums; }
        .day-strip div.is-today { background: var(--ink); border-color: var(--ink); color: #fff; }
        .day-strip div.is-today span { color: rgba(255, 255, 255, .6); }
        .mini-agenda { border: 1px solid #E8E6E0; border-radius: 3px; background: #fff; overflow: hidden; }
        .ma-item {
            display: grid;
            grid-template-columns: 34px minmax(0, 1fr) auto;
            gap: 8px;
            align-items: center;
            padding: 9px 10px;
            border-bottom: 1px solid #F0EFEA;
        }
        .ma-item:last-child { border-bottom: 0; }
        .ma-time { font-family: var(--font-mono); font-size: 8px; color: var(--muted-2); }
        .ma-item strong { display: block; font-size: 10.5px; font-weight: 600; line-height: 1.3; }
        .ma-item span { display: block; font-size: 8.5px; color: var(--muted-2); line-height: 1.3; }
        .ma-item .ma-badge {
            padding: 2px 5px;
            border: 1px solid #DDE7DA;
            border-radius: 99px;
            background: #EFF4EC;
            color: var(--sage);
            font-family: var(--font-mono);
            font-size: 6.8px;
            letter-spacing: 0.03em;
            text-transform: uppercase;
            white-space: nowrap;
        }
        .ma-item .ma-badge.is-plain { border-color: #E6E4DE; background: #FAF9F6; color: var(--muted-2); }
        .agenda-foot {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-top: auto;
            padding-top: 13px;
            font-family: var(--font-mono);
            font-size: 7.5px;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: var(--muted-2);
        }
        .agenda-foot span:last-child { color: var(--sage); }

        /* --- Celda G · Portales --- */
        .portals-row {
            display: flex;
            align-items: center;
            gap: 24px;
            flex-wrap: wrap;
        }
        .portals-copy { display: flex; align-items: center; gap: 12px; min-width: 240px; flex: 1; }
        .portals-copy .cell-icon { width: 34px; height: 34px; }
        .portals-copy strong { display: block; font-size: 14.5px; font-weight: 600; letter-spacing: -0.025em; line-height: 1.25; }
        .portals-copy span { display: block; margin-top: 2px; font-size: 11.5px; color: var(--muted); line-height: 1.4; }
        .portals-list { display: flex; flex-wrap: wrap; gap: 6px; }
        .portal {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 10px;
            border: 1px solid var(--line);
            border-radius: 2px;
            background: var(--surface);
            font-family: var(--font-mono);
            font-size: 8px;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: var(--muted);
            transition: background-color .2s ease, color .2s ease, border-color .2s ease;
        }
        .portal::before { content: ""; width: 4px; height: 4px; border-radius: 50%; background: var(--line-strong); transition: background-color .2s ease; }
        .portal:hover { background: var(--ink); border-color: var(--ink); color: #fff; }
        .portal:hover::before { background: var(--sage-light); }

        /* ---------- Franja oscura · Copilot ético ---------- */
        .dark-section {
            position: relative;
            padding: 96px 0 0;
            background: var(--ink);
            color: #F2F0EA;
            overflow: hidden;
        }
        .dark-section::before {
            content: "";
            position: absolute;
            inset: 0;
            pointer-events: none;
            background-image: linear-gradient(rgba(255, 255, 255, .028) 1px, transparent 1px), linear-gradient(90deg, rgba(255, 255, 255, .028) 1px, transparent 1px);
            background-size: 72px 72px;
            -webkit-mask-image: radial-gradient(110% 90% at 78% 18%, #000 0%, transparent 70%);
            mask-image: radial-gradient(110% 90% at 78% 18%, #000 0%, transparent 70%);
        }
        .dark-grid {
            position: relative;
            display: grid;
            grid-template-columns: minmax(0, .86fr) minmax(0, 1.14fr);
            gap: 64px;
            align-items: start;
        }
        .dark-section .kicker { color: #9C9D99; }
        .dark-section .kicker::before { background: var(--sage-light); box-shadow: 0 0 0 3px rgba(168, 195, 160, .12); }
        .dark-section .kicker::after { background: rgba(255, 255, 255, .18); }

        .dark-copy h2 {
            margin: 22px 0 20px;
            font-size: clamp(2.3rem, 4vw, 3.75rem);
            font-weight: 600;
            line-height: 0.98;
            letter-spacing: -0.052em;
            color: #F5F3EE;
        }
        .dark-copy h2 .soft { color: var(--sage-light); }
        .dark-copy > p {
            margin: 0;
            max-width: 46ch;
            font-size: 14.5px;
            line-height: 1.7;
            color: #A7A8A4;
        }

        .principles {
            list-style: none;
            margin: 34px 0 0;
            padding: 0;
            border-top: 1px solid rgba(255, 255, 255, .14);
        }
        .principles li {
            display: grid;
            grid-template-columns: 30px minmax(0, 1fr);
            gap: 12px;
            padding: 16px 0;
            border-bottom: 1px solid rgba(255, 255, 255, .14);
        }
        .principles .num {
            padding-top: 3px;
            font-family: var(--font-mono);
            font-size: 9px;
            letter-spacing: 0.06em;
            color: var(--sage-light);
        }
        .principles strong {
            display: block;
            font-size: 13.5px;
            font-weight: 600;
            letter-spacing: -0.015em;
            color: #EFEDE7;
            line-height: 1.35;
        }
        .principles p {
            margin: 4px 0 0;
            font-size: 12px;
            line-height: 1.6;
            color: #9B9C98;
        }

        .console-wrap { position: relative; min-width: 0; }
        .console {
            border: 1px solid rgba(255, 255, 255, .16);
            border-radius: 4px;
            background: #0C0D0E;
            overflow: hidden;
        }
        .console-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 15px;
            border-bottom: 1px solid rgba(255, 255, 255, .12);
            background: #15171A;
        }
        .console-title {
            display: flex;
            align-items: center;
            gap: 8px;
            font-family: var(--font-mono);
            font-size: 9.5px;
            letter-spacing: 0.02em;
            color: #A8A9A5;
            min-width: 0;
        }
        .console-title span:last-child { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .console-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--sage-light);
            box-shadow: 0 0 0 3px rgba(168, 195, 160, .12);
            flex: none;
        }
        .console-tag {
            flex: none;
            padding: 3px 6px;
            border: 1px solid rgba(168, 195, 160, .32);
            border-radius: 2px;
            font-family: var(--font-mono);
            font-size: 7.5px;
            letter-spacing: 0.08em;
            color: var(--sage-light);
            white-space: nowrap;
        }
        .console-body {
            padding: 20px 20px 18px;
            font-family: var(--font-mono);
            font-size: 11px;
            line-height: 1.75;
            color: #9B9C98;
        }
        .console .cmd { color: #E8E6E0; }
        .console .cmd .prompt { color: var(--sage-light); margin-right: 6px; }
        .console .log { display: flex; align-items: baseline; gap: 8px; }
        .console .log .ok { color: var(--sage-light); flex: none; }
        .console .log .dots {
            flex: 1;
            min-width: 16px;
            height: 1px;
            border-bottom: 1px dotted rgba(255, 255, 255, .16);
            transform: translateY(-3px);
        }
        .console .log .wait { color: var(--amber); flex: none; }
        .console .log .wait-text { color: var(--amber); }
        .console-divider { height: 1px; margin: 15px 0 13px; background: rgba(255, 255, 255, .12); }
        .json-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 9px;
            font-size: 9px;
            letter-spacing: 0.04em;
            color: #8F908C;
            text-transform: uppercase;
        }
        .copy-btn {
            padding: 4px 8px;
            border: 1px solid rgba(168, 195, 160, .34);
            border-radius: 2px;
            background: transparent;
            color: var(--sage-light);
            font-family: var(--font-mono);
            font-size: 8px;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            cursor: pointer;
            transition: background-color .2s ease, color .2s ease, border-color .2s ease;
        }
        .copy-btn:hover { background: var(--sage-light); border-color: var(--sage-light); color: #10231A; }
        .copy-btn.is-copied { background: var(--sage-light); border-color: var(--sage-light); color: #10231A; }
        .console pre {
            margin: 0;
            font-family: var(--font-mono);
            font-size: 10.5px;
            line-height: 1.7;
            color: #C9C9C3;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }
        .console pre .k { color: #A8C3A0; }
        .console pre .s { color: #D8C99F; }
        .console pre .m { color: #7F817D; }
        .console-foot {
            display: flex;
            justify-content: space-between;
            gap: 14px;
            flex-wrap: wrap;
            padding: 12px 15px;
            border-top: 1px solid rgba(255, 255, 255, .12);
            background: #101214;
            font-family: var(--font-mono);
            font-size: 8px;
            letter-spacing: 0.04em;
            color: #8A8B87;
        }
        .console-foot span { display: inline-flex; align-items: center; gap: 6px; }
        .console-foot svg { width: 10px; height: 10px; color: var(--sage-light); flex: none; }
        .console-note {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 16px;
            margin-top: 14px;
            font-size: 11.5px;
            color: #A7A8A4;
        }
        .console-note em { font-style: italic; color: #D9D7D1; }
        .console-note .mono { flex: none; font-size: 7.5px; letter-spacing: 0.08em; color: #777874; }

        .hitl {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto minmax(0, 1fr) auto minmax(0, 1fr);
            align-items: start;
            gap: 12px;
            margin-top: 22px;
            padding-top: 18px;
            border-top: 1px solid rgba(255, 255, 255, .14);
        }
        .hitl-step { min-width: 0; }
        .hitl-step .mono {
            display: block;
            margin-bottom: 6px;
            font-size: 7.5px;
            letter-spacing: 0.1em;
            color: #7F817D;
        }
        .hitl-step strong {
            display: block;
            font-size: 12.5px;
            font-weight: 600;
            letter-spacing: -0.015em;
            line-height: 1.3;
            color: #E6E4DE;
        }
        .hitl-step em {
            display: block;
            margin-top: 4px;
            font-style: normal;
            font-size: 10.5px;
            line-height: 1.45;
            color: #8F908C;
        }
        .hitl-step.is-final strong { color: var(--sage-light); }
        .hitl-arrow {
            padding-top: 20px;
            font-family: var(--font-mono);
            font-size: 12px;
            line-height: 1;
            color: #5F615D;
        }

        .seal-row {
            position: relative;
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            margin-top: 72px;
            border-top: 1px solid rgba(255, 255, 255, .14);
        }
        .seal {
            padding: 24px 24px 28px 0;
            border-right: 1px solid rgba(255, 255, 255, .14);
        }
        .seal + .seal { padding-left: 24px; }
        .seal:last-child { border-right: 0; padding-right: 0; }
        .seal .seal-kicker {
            display: block;
            margin-bottom: 7px;
            font-family: var(--font-mono);
            font-size: 9px;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--sage-light);
        }
        .seal .seal-text { display: block; font-size: 12px; line-height: 1.45; color: #B4B5B1; }

        /* ---------- Acceso ---------- */
        .access {
            padding: 90px 0;
            background: var(--bg-alt);
            border-top: 1px solid var(--line);
            border-bottom: 1px solid var(--line);
        }
        .access-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(360px, .72fr);
            gap: 80px;
            align-items: center;
        }
        .access-copy h2 {
            margin: 20px 0 20px;
            font-size: clamp(2.4rem, 4vw, 4rem);
            font-weight: 600;
            line-height: 0.96;
            letter-spacing: -0.055em;
        }
        .access-copy > p {
            margin: 0;
            max-width: 48ch;
            font-size: 14.5px;
            line-height: 1.7;
            color: var(--muted);
        }
        .access-points { margin-top: 30px; border-top: 1px solid var(--line-strong); max-width: 520px; }
        .access-points div {
            display: flex;
            align-items: baseline;
            gap: 14px;
            padding: 13px 0;
            border-bottom: 1px solid var(--line-strong);
            font-size: 12.5px;
            line-height: 1.5;
            color: #4B4B46;
        }
        .access-points .mono { flex: none; font-size: 8px; color: var(--sage); }

        .login-panel {
            position: relative;
            padding: 28px;
            background: var(--surface);
            border: 1px solid var(--line-strong);
            border-radius: 4px;
        }
        .login-panel::before {
            content: "";
            position: absolute;
            left: -1px;
            top: -1px;
            width: 40px;
            height: 3px;
            background: var(--sage);
        }
        .login-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding-bottom: 15px;
            margin-bottom: 20px;
            border-bottom: 1px solid var(--line);
        }
        .login-title { font-size: 16px; font-weight: 600; letter-spacing: -0.025em; }
        .login-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-family: var(--font-mono);
            font-size: 7.5px;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: var(--sage);
            white-space: nowrap;
        }
        .login-status .pulse {
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: var(--sage);
            animation: pulse 2.4s ease-in-out infinite;
        }
        .flash {
            margin-bottom: 16px;
            padding: 10px 12px;
            border: 1px solid #E7CFC8;
            border-radius: 3px;
            background: #FBEFEC;
            color: var(--danger);
            font-size: 12px;
            line-height: 1.45;
        }
        .flash-success { border-color: #D3E0CF; background: #EEF4EC; color: var(--sage); }

        .field + .field { margin-top: 14px; }
        .login-form label {
            display: block;
            margin-bottom: 7px;
            font-family: var(--font-mono);
            font-size: 8.5px;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #6B6B65;
        }
        .login-form input {
            width: 100%;
            height: 46px;
            padding: 0 12px;
            border: 1px solid var(--line-strong);
            border-radius: 3px;
            background: #FBFAF7;
            color: var(--ink);
            font-family: var(--font-sans);
            font-size: 14px;
            letter-spacing: -0.01em;
            transition: border-color .2s ease, background-color .2s ease, box-shadow .2s ease;
        }
        .login-form input::placeholder { color: #9C9B94; }
        .login-form input:focus {
            outline: none;
            border-color: var(--sage);
            background: #fff;
            box-shadow: 0 0 0 3px rgba(27, 67, 50, .09);
        }
        .pw-wrap { position: relative; }
        .pw-wrap input { padding-right: 46px; }
        .pw-toggle {
            position: absolute;
            right: 6px;
            top: 50%;
            transform: translateY(-50%);
            width: 34px;
            height: 34px;
            display: grid;
            place-items: center;
            padding: 0;
            border: 0;
            border-radius: 2px;
            background: transparent;
            color: #7A7A74;
            cursor: pointer;
            transition: color .2s ease, background-color .2s ease;
        }
        .pw-toggle:hover { color: var(--ink); background: var(--bg-alt); }
        .pw-toggle svg { width: 16px; height: 16px; }
        .pw-toggle .eye-off { display: none; }
        .pw-toggle.is-on .eye-on { display: none; }
        .pw-toggle.is-on .eye-off { display: block; }
        .btn-full { width: 100%; margin-top: 20px; }
        .login-foot {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 18px;
            padding-top: 14px;
            border-top: 1px solid var(--line);
            font-size: 10.5px;
            line-height: 1.45;
            color: var(--muted-2);
        }
        .login-foot span:first-child { color: var(--muted); }

        /* ---------- Footer ---------- */
        .site-footer { padding: 64px 0 0; background: var(--bg-alt); }
        .footer-top {
            display: grid;
            grid-template-columns: minmax(0, 1.55fr) repeat(3, minmax(0, .75fr));
            gap: 48px;
            padding-bottom: 46px;
        }
        .footer-brand p {
            margin: 18px 0 0;
            max-width: 34ch;
            font-size: 12.5px;
            line-height: 1.65;
            color: var(--muted);
        }
        .footer-org {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 22px;
        }
        .footer-org img {
            height: 34px;
            width: auto;
            padding: 4px 8px;
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 2px;
        }
        .footer-org span { font-size: 10px; line-height: 1.45; color: var(--muted-2); }
        .footer-org strong { display: block; font-weight: 600; color: var(--ink); }
        .footer-col h4 {
            margin: 0 0 14px;
            font-family: var(--font-mono);
            font-size: 8.5px;
            font-weight: 500;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--muted-2);
        }
        .footer-col a {
            display: block;
            padding: 5px 0;
            font-size: 12.5px;
            color: #4B4B46;
            text-decoration: none;
            transition: color .2s ease, transform .2s ease;
        }
        .footer-col a:hover { color: var(--ink); transform: translateX(2px); }
        .footer-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px 20px;
            padding: 20px 0 24px;
            border-top: 1px solid var(--line-strong);
            font-size: 10.5px;
            color: var(--muted-2);
        }
        .footer-bottom .mono { font-size: 7.5px; letter-spacing: 0.1em; }
        .footer-legal-links { display: flex; flex-wrap: wrap; gap: 6px 14px; }
        .footer-legal-links a { text-decoration: underline; text-underline-offset: 2px; }
        .footer-legal-links a:hover { color: var(--ink); }

        /* ---------- Animaciones ---------- */
        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: .35; transform: scale(.82); }
        }

        .reveal {
            opacity: 0;
            transform: translateY(14px);
            transition: opacity .7s cubic-bezier(.2, .7, .2, 1), transform .7s cubic-bezier(.2, .7, .2, 1);
        }
        .reveal.is-in { opacity: 1; transform: none; }
        .reveal-d1 { transition-delay: .08s; }
        .reveal-d2 { transition-delay: .16s; }
        .reveal-d3 { transition-delay: .24s; }

        /* ---------- Responsive ---------- */
        @media (max-width: 1120px) {
            .hero-grid { gap: 36px; }
            .hero h1 { font-size: clamp(2.9rem, 5.4vw, 4.4rem); }
            .app-body { grid-template-columns: 132px minmax(0, 1fr); }
            .app-main { padding: 14px 14px 16px; }
            .app-search { width: 140px; }
            .app-grid { grid-template-columns: minmax(0, 1fr); }
            .metric .spark { display: none; }
            .dark-grid { gap: 44px; }
            .access-grid { gap: 52px; }
        }

        @media (max-width: 960px) {
            .main-nav { display: none; }
            .header-actions { margin-left: auto; }
            .hero { padding-top: 44px; }
            .hero-grid { grid-template-columns: minmax(0, 1fr); gap: 54px; }
            .hero-copy { max-width: 640px; }
            .hero h1 { font-size: clamp(3.2rem, 8vw, 5.2rem); }
            .hero-preview { max-width: 780px; }

            .section { padding: 80px 0; }
            .section-title-row { grid-template-columns: minmax(0, 1fr); gap: 20px; }
            .section-title-row h2 { max-width: 18ch; }
            .section-title-row p { justify-self: start; max-width: 52ch; }

            .cell-a { grid-column: span 12; grid-row: auto; }
            .cell-b, .cell-c { grid-column: span 6; }
            .cell-d, .cell-e, .cell-f { grid-column: span 6; }
            .cell-g { grid-column: span 12; }

            .dark-grid { grid-template-columns: minmax(0, 1fr); gap: 44px; }
            .dark-copy > p { max-width: 58ch; }
            .console-wrap { max-width: 760px; }
            .seal-row { grid-template-columns: repeat(2, minmax(0, 1fr)); margin-top: 56px; }
            .seal:nth-child(2) { border-right: 0; }
            .seal:nth-child(3), .seal:nth-child(4) { border-top: 1px solid rgba(255, 255, 255, .14); }
            .seal:nth-child(3) { padding-left: 0; }
            .seal:nth-child(4) { padding-left: 24px; }

            .access-grid { grid-template-columns: minmax(0, 1fr); gap: 44px; }
            .login-panel { max-width: 520px; }
        }

        @media (max-width: 760px) {
            :root { --pad: 22px; }
            html { scroll-padding-top: 76px; }
            .header-inner { height: 66px; gap: 14px; }
            .brand-tag { display: none; }
            .brand-word { font-size: 21px; }

            .hero { padding: 34px 0 64px; }
            .hero h1 { font-size: clamp(2.9rem, 12vw, 4.2rem); margin: 18px 0 20px; }
            .hero-sub { font-size: 15px; }
            .hero-actions { margin-top: 24px; }
            .hero-note { margin-top: 28px; }
            .preview-stage { padding: 0 0 34px 14px; }
            .preview-stage::before { right: -10px; left: 30px; }
            .preview-caption { padding-left: 14px; }
            .float-card { left: 0; bottom: 6px; padding: 8px 10px; }
            .float-card strong { font-size: 10px; }
            .float-card span { font-size: 6.8px; }

            .app-body { grid-template-columns: minmax(0, 1fr); min-height: 0; }
            .app-side { display: none; }
            .app-search { display: none; }
            .app-main { padding: 14px 13px 15px; }
            .app-head h3 { font-size: 15px; }
            .app-actions .app-btn:first-child { display: none; }
            .app-grid { grid-template-columns: minmax(0, 1fr); }
            .appt { padding: 8px 9px; }

            .section { padding: 64px 0; }
            .section-head { margin-bottom: 30px; }
            .section-title-row h2 { font-size: clamp(2.1rem, 9vw, 2.9rem); }
            .section-title-row p { font-size: 13.5px; }

            .bento-cell { padding: 20px; }
            .cell-b, .cell-c, .cell-d, .cell-e, .cell-f { grid-column: span 12; min-height: 0; }
            .cell-a { min-height: 0; }
            .cell-d, .cell-e, .cell-f { min-height: 0; }
            .cell-head { margin-bottom: 16px; }
            .cand-row { grid-template-columns: 28px minmax(0, 1fr) auto; gap: 9px; }
            .cand-row .status { grid-column: 2; justify-self: start; }
            .cand-row .cand-date { display: none; }
            .cand-row .cand-arrow { display: none; }
            .cand-foot { grid-template-columns: minmax(0, 1fr); gap: 18px; }
            .call-stage { grid-template-columns: minmax(0, 1fr); }
            .call-chat { min-height: 130px; }
            .video-tile { min-height: 172px; }
            .vcard { grid-template-columns: 118px minmax(0, 1fr); gap: 11px; }
            .vthumb { height: 92px; }
            .vchecks .is-accent { margin-left: 0; }
            .portals-row { gap: 16px; }
            .portals-copy { min-width: 0; flex-basis: 100%; }

            .dark-section { padding-top: 68px; }
            .dark-copy h2 { font-size: clamp(2.1rem, 9vw, 2.9rem); }
            .console-body { padding: 16px 14px 14px; font-size: 10px; }
            .console-top { padding: 10px 12px; }
            .console-tag { font-size: 6.5px; }
            .console .log { flex-wrap: wrap; gap: 2px 8px; }
            .console .log .dots { display: none; }
            .console pre { font-size: 9.5px; }
            .console-foot { padding: 10px 12px; font-size: 7px; }
            .console-note { flex-direction: column; gap: 6px; }
            .hitl { grid-template-columns: minmax(0, 1fr); gap: 12px; margin-top: 18px; }
            .hitl-arrow { display: none; }
            .hitl-step { padding-left: 12px; border-left: 1px solid rgba(255, 255, 255, .16); }
            .seal { padding: 18px 16px 20px 0; }
            .seal + .seal { padding-left: 16px; }
            .seal:nth-child(3) { padding-left: 0; }
            .seal .seal-text { font-size: 11px; }

            .access { padding: 64px 0; }
            .access-copy h2 { font-size: clamp(2.2rem, 9.5vw, 3rem); }
            .login-panel { padding: 22px; }

            .footer-top { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 32px 28px; padding-bottom: 34px; }
            .footer-brand { grid-column: 1 / -1; }
        }

        @media (max-width: 600px) {
            .trust-line { gap: 6px 16px; }
            .trust-line span + span::before { display: none; }
        }

        @media (max-width: 480px) {
            .btn-access { padding: 9px 11px; font-size: 11px; }
            .header-actions { gap: 8px; }
            .hero h1 { font-size: clamp(2.65rem, 12.5vw, 3.5rem); }
            .hero-actions { gap: 14px 18px; }
            .metrics { grid-template-columns: repeat(3, minmax(0, 1fr)); }
            .metric { padding: 8px 8px 9px; }
            .metric strong { font-size: 21px; }
            .metric .spark { display: none; }
            .metric .m-label { font-size: 7.2px; }
            .metric em { font-size: 6.6px; }
            .app-head { flex-direction: column; gap: 8px; }
            .app-actions { width: 100%; }
            .app-actions .app-btn { flex: 1; justify-content: center; }
            .cand-row { padding: 9px; }
            .bento-cell { padding: 18px; }
            .stat-big strong { font-size: 50px; }
            .vcard { grid-template-columns: minmax(0, 1fr); }
            .vthumb { height: 120px; }
            .vchecks .is-accent { flex-basis: 100%; }
            .seal-row { grid-template-columns: minmax(0, 1fr); }
            .seal, .seal + .seal { padding: 16px 0; border-right: 0; border-top: 1px solid rgba(255, 255, 255, .14); }
            .seal:first-child { border-top: 0; }
            .footer-top { grid-template-columns: minmax(0, 1fr); }
            .footer-bottom { flex-direction: column; align-items: flex-start; gap: 8px; }
            .login-foot { flex-direction: column; gap: 4px; }
        }

        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            *, *::before, *::after {
                animation-duration: .001ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .001ms !important;
            }
            .reveal { opacity: 1; transform: none; }
        }
    </style>
</head>
<body>
    <a class="skip-link" href="#contenido"><?= $L['skip'] ?></a>

    <header class="site-header" id="top">
        <div class="wrap header-inner">
            <a class="brand" href="#top" aria-label="<?= e($L['brand_home_aria']) ?>">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 26 26" fill="none">
                        <rect x="0.5" y="0.5" width="25" height="25" stroke="currentColor"/>
                        <path d="M13 0.5v25M0.5 13h25" stroke="currentColor" opacity=".22"/>
                        <rect x="13.5" y="13.5" width="11.5" height="11.5" fill="#1B4332"/>
                    </svg>
                </span>
                <span class="brand-word">tauler</span>
                <span class="brand-tag"><?= $L['brand_tag'] ?></span>
            </a>

            <nav class="main-nav" aria-label="<?= e($L['nav_aria']) ?>">
                <a href="#plataforma"><?= $L['nav_platform'] ?></a>
                <a href="#herramientas"><?= $L['nav_tools'] ?></a>
                <a href="#copilot"><?= $L['nav_copilot'] ?></a>
                <a href="#privacidad"><?= $L['nav_privacy'] ?></a>
            </nav>

            <div class="header-actions">
                <details class="lang-menu">
                    <summary aria-label="<?= e($L['lang_switch_aria']) ?>">
                        <?= e(strtoupper($currentLang)) ?>
                        <svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2.5 4.5 6 8l3.5-3.5"/></svg>
                    </summary>
                    <div class="lang-pop">
                        <?php foreach ($languages as $lang): ?>
                            <a href="<?= e(current_url_with_lang($lang['code'])) ?>"
                               hreflang="<?= e($lang['code']) ?>"
                               lang="<?= e($lang['code']) ?>"
                               class="<?= $lang['code'] === $currentLang ? 'is-active' : '' ?>"
                               <?= $lang['code'] === $currentLang ? 'aria-current="true"' : '' ?>>
                                <span><?= e($lang['name_native']) ?></span>
                                <span class="lang-code"><?= e(strtoupper($lang['code'])) ?></span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </details>

                <a class="btn btn-outline btn-access" href="#acceso"><?= $L['access_cta'] ?><svg viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3.5 10.5 10.5 3.5M5 3.5h5.5V9"/></svg>
                </a>
            </div>
        </div>
    </header>

    <main id="contenido">
        <!-- ================= HERO ================= -->
        <section class="hero" id="plataforma">
            <div class="wrap hero-grid">
                <div class="hero-copy reveal">
                    <span class="kicker"><?= $L['hero_kicker'] ?></span>

                    <h1><?= $L['hero_title'] ?></h1>

                    <p class="hero-sub"><?= $L['hero_sub'] ?></p>

                    <div class="hero-actions">
                        <a class="btn btn-dark" href="#acceso"><?= $L['hero_cta'] ?><svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2.5 8h11M9 3.5 13.5 8 9 12.5"/></svg>
                        </a>
                        <a class="link-arrow" href="#herramientas"><?= $L['hero_link'] ?><svg viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 2.5v9M3 7.5l4 4 4-4"/></svg>
                        </a>
                    </div>

                    <div class="trust-line">
                        <span>
                            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 1.8 3 3.6v3.7c0 3.1 2.1 5.4 5 6.9 2.9-1.5 5-3.8 5-6.9V3.6L8 1.8Z"/><path d="m5.7 8 1.6 1.6 3-3.2"/></svg><?= $L['trust_gdpr'] ?></span>
                        <span><?= $L['trust_sovereignty'] ?></span>
                        <span><?= $L['trust_export'] ?></span>
                    </div>

                    <div class="hero-note">
                        <span class="note-mark" aria-hidden="true">“</span>
                        <div>
                            <p><?= $L['hero_quote'] ?></p>
                            <span class="mono"><?= $L['hero_quote_author'] ?></span>
                        </div>
                    </div>
                </div>

                <div class="hero-preview reveal reveal-d1">
                    <div class="preview-label">
                        <span class="pulse" aria-hidden="true"></span>
                        <span><?= $L['preview_label'] ?></span>
                        <span style="margin-left:auto"><?= $L['preview_fig'] ?></span>
                    </div>

                    <div class="preview-stage">
                        <div class="app-shell" aria-hidden="true">
                            <div class="app-top">
                                <div class="traffic"><span></span><span></span><span></span></div>
                                <div class="app-crumb">Tauler / <b><?= $L['preview_panel'] ?></b></div>
                                <div class="app-search">
                                    <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true"><circle cx="7" cy="7" r="4.2"/><path d="m10.2 10.2 3 3"/></svg><?= $L['preview_search'] ?><kbd>⌘K</kbd>
                                </div>
                                <span class="avatar avatar-ink">MO</span>
                            </div>

                            <div class="app-body">
                                <aside class="app-side">
                                    <div class="side-label"><?= $L['preview_workspace'] ?></div>
                                    <div class="side-item active">
                                        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true"><rect x="2" y="2" width="5" height="5" rx=".6"/><rect x="9" y="2" width="5" height="5" rx=".6"/><rect x="2" y="9" width="5" height="5" rx=".6"/><rect x="9" y="9" width="5" height="5" rx=".6"/></svg><?= $L['preview_panel'] ?><span class="count">01</span>
                                    </div>
                                    <div class="side-item">
                                        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="6" cy="5.5" r="2.3"/><path d="M2 13.2c.4-2.3 1.9-3.6 4-3.6s3.6 1.3 4 3.6M10.8 3.7a2 2 0 0 1 0 3.7M12 9.9c1.2.4 1.9 1.5 2.1 3.3"/></svg><?= $L['preview_candidates'] ?><span class="count">128</span>
                                    </div>
                                    <div class="side-item">
                                        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2.2" y="4.8" width="11.6" height="8.2" rx="1"/><path d="M5.5 4.8V3.5c0-.6.4-1 1-1h3c.6 0 1 .4 1 1v1.3M2.2 8.2h11.6"/></svg><?= $L['preview_applications'] ?><span class="count">42</span>
                                    </div>
                                    <div class="side-item">
                                        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 2.6 13.5 5 8 7.4 2.5 5 8 2.6Z"/><path d="M2.5 8 8 10.4 13.5 8M2.5 11 8 13.4l5.5-2.4"/></svg><?= $L['preview_training'] ?><span class="count">34</span>
                                    </div>
                                    <div class="side-item">
                                        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2.2" y="3" width="11.6" height="10.6" rx="1"/><path d="M5.2 1.8v2.4M10.8 1.8v2.4M2.2 6.2h11.6"/></svg><?= $L['preview_agenda'] ?><span class="count">3</span>
                                    </div>
                                    <div class="side-item">
                                        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2.4 3.3h11.2v7.4H7.2L4 13.2v-2.5H2.4V3.3Z"/></svg><?= $L['preview_chat'] ?><span class="count">2</span>
                                    </div>
                                    <div class="side-item">
                                        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 1.8c.5 3.2 1.8 4.5 5 5-3.2.5-4.5 1.8-5 5-.5-3.2-1.8-4.5-5-5 3.2-.5 4.5-1.8 5-5Z"/><path d="M12.6 10.4c.2 1 .6 1.4 1.6 1.6-1 .2-1.4.6-1.6 1.6-.2-1-.6-1.4-1.6-1.6 1-.2 1.4-.6 1.6-1.6Z"/></svg><?= $L['preview_copilot'] ?><span class="count">IA</span>
                                    </div>

                                    <div class="side-foot">
                                        <div class="side-secure">
                                            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3.2" y="7" width="9.6" height="6.8" rx="1"/><path d="M5.4 7V5a2.6 2.6 0 0 1 5.2 0v2"/></svg><?= $L['preview_rgpd'] ?></div>
                                        <div class="side-export"><span><?= $L['preview_export'] ?></span><span>↗</span></div>
                                    </div>
                                </aside>

                                <div class="app-main">
                                    <div class="app-head">
                                        <div>
                                            <h3><?= $L['preview_greeting'] ?></h3>
                                            <p><?= $L['preview_date'] ?></p>
                                        </div>
                                        <div class="app-actions">
                                            <span class="app-btn"><?= $L['preview_new_appt'] ?></span>
                                            <span class="app-btn dark"><?= $L['preview_new_candidate'] ?></span>
                                        </div>
                                    </div>

                                    <div class="metrics">
                                        <div class="metric">
                                            <span class="m-label"><?= $L['preview_metric_apps'] ?></span>
                                            <strong>128</strong>
                                            <em><?= $L['preview_metric_apps_delta'] ?></em>
                                            <svg class="spark" viewBox="0 0 38 16" fill="none" aria-hidden="true">
                                                <path d="M1 13.2 6.5 11l4.4 1.6 5.2-4.2 5 1.2 5.4-3.8 5.1.8 5.4-4.2" stroke="#1B4332" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/>
                                                <circle cx="37" cy="2.4" r="1.6" fill="#1B4332"/>
                                            </svg>
                                        </div>
                                        <div class="metric">
                                            <span class="m-label"><?= $L['preview_metric_training'] ?></span>
                                            <strong>34</strong>
                                            <em><?= $L['preview_metric_training_sub'] ?></em>
                                        </div>
                                        <div class="metric">
                                            <span class="m-label"><?= $L['preview_metric_self'] ?></span>
                                            <strong>57</strong>
                                            <em><?= $L['preview_metric_self_delta'] ?></em>
                                        </div>
                                    </div>

                                    <div class="app-grid">
                                        <div class="app-panel">
                                            <div class="app-panel-head"><?= $L['preview_today'] ?><span><?= $L['preview_today_count'] ?></span></div>
                                            <div class="appt">
                                                <time>09:00</time>
                                                <div><strong><?= $L['preview_mock_interview'] ?></strong><span><?= $L['preview_mock_video'] ?></span></div>
                                                <span class="tag">Meet</span>
                                            </div>
                                            <div class="appt">
                                                <time>10:30</time>
                                                <div><strong><?= $L['preview_mock_cv'] ?></strong><span><?= $L['preview_mock_onsite'] ?></span></div>
                                                <span class="tag tag-plain"><?= $L['preview_mock_office'] ?></span>
                                            </div>
                                            <div class="appt">
                                                <time>12:15</time>
                                                <div><strong><?= $L['preview_mock_group'] ?></strong><span><?= $L['preview_mock_group_sub'] ?></span></div>
                                                <span class="tag">Meet</span>
                                            </div>
                                        </div>

                                        <div class="app-panel copilot-panel">
                                            <div class="app-panel-head">
                                                <span class="spark-ico">
                                                    <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 1.8c.5 3.2 1.8 4.5 5 5-3.2.5-4.5 1.8-5 5-.5-3.2-1.8-4.5-5-5 3.2-.5 4.5-1.8 5-5Z"/></svg><?= $L['nav_copilot'] ?></span>
                                                <span><?= $L['preview_draft'] ?></span>
                                            </div>
                                            <div class="copilot-body">
                                                <p class="copilot-bubble"><?= $L['preview_copilot_body'] ?></p>
                                                <div class="copilot-tags"><span><?= $L['preview_copilot_tag_skills'] ?></span><span><?= $L['preview_copilot_tag_achievements'] ?></span><span><?= $L['preview_copilot_tag_format'] ?></span></div>
                                                <div class="copilot-foot">
                                                    <small><?= $L['preview_human_review'] ?></small>
                                                    <span class="mini-btn"><?= $L['preview_review'] ?></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="app-notch"></div>
                        </div>

                        <div class="float-card" aria-hidden="true">
                            <span class="float-card-icon">
                                <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"><path d="M8 1.8 3 3.6v3.7c0 3.1 2.1 5.4 5 6.9 2.9-1.5 5-3.8 5-6.9V3.6L8 1.8Z"/><path d="m5.7 8 1.6 1.6 3-3.2"/></svg>
                            </span>
                            <div>
                                <strong><?= $L['preview_float'] ?></strong>
                                <span><?= $L['preview_float_sub'] ?></span>
                            </div>
                        </div>
                    </div>

                    <div class="preview-caption">
                        <span><?= $L['preview_caption_data'] ?></span>
                        <span><?= $L['preview_caption_view'] ?></span>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================= BENTO ================= -->
        <section class="section" id="herramientas">
            <div class="wrap">
                <div class="section-head reveal">
                    <span class="kicker"><?= $L['bento_kicker'] ?></span>
                    <div class="section-title-row">
                        <h2><?= $L['bento_title'] ?></h2>
                        <p><?= $L['bento_intro'] ?></p>
                    </div>
                </div>

                <div class="bento reveal">
                    <!-- A · Candidatos -->
                    <article class="bento-cell cell-a">
                        <div class="cell-head">
                            <div class="cell-head-main">
                                <span class="cell-icon">
                                    <svg viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="6.4" cy="6" r="2.6"/><path d="M2 15c.5-2.8 2.2-4.3 4.4-4.3s3.9 1.5 4.4 4.3M11.8 4a2.4 2.4 0 0 1 0 4.4M13.2 11c1.5.5 2.4 1.9 2.7 4"/></svg>
                                </span>
                                <div>
                                    <h3 class="cell-title"><?= $L['bento_a_title'] ?></h3>
                                    <p class="cell-desc"><?= $L['bento_a_desc'] ?></p>
                                </div>
                            </div>
                            <span class="cell-index">A / 01</span>
                        </div>

                        <div class="ui-filterbar">
                            <span class="chip is-active"><?= $L['bento_filter_all'] ?><b>128</b></span>
                            <span class="chip"><?= $L['bento_filter_progress'] ?><b>42</b></span>
                            <span class="chip"><?= $L['bento_filter_interview'] ?><b>17</b></span>
                            <span class="chip"><?= $L['preview_training'] ?><b>34</b></span>
                            <span class="filter-end"><?= $L['bento_compact'] ?></span>
                        </div>

                        <div class="cand-table">
                            <div class="cand-row is-selected">
                                <span class="avatar">LG</span>
                                <div class="cand-id"><strong>Laura García</strong><span><?= $L['bento_candidate_role'] ?></span></div>
                                <span class="status status-sage"><?= $L['bento_filter_interview'] ?></span>
                                <span class="cand-date"><?= $L['bento_cand_today'] ?></span>
                                <span class="cand-arrow">→</span>
                            </div>
                            <div class="cand-row">
                                <span class="avatar avatar-sand">MR</span>
                                <div class="cand-id"><strong>Marc Ruiz</strong><span><?= $L['bento_role_logistics'] ?></span></div>
                                <span class="status status-sand"><?= $L['bento_filter_progress'] ?></span>
                                <span class="cand-date"><?= $L['bento_cand_yesterday'] ?></span>
                                <span class="cand-arrow">→</span>
                            </div>
                            <div class="cand-row">
                                <span class="avatar avatar-stone">SN</span>
                                <div class="cand-id"><strong>Sara Navarro</strong><span><?= $L['bento_role_admin'] ?></span></div>
                                <span class="status"><?= $L['preview_training'] ?></span>
                                <span class="cand-date"><?= $L['bento_cand_course'] ?></span>
                                <span class="cand-arrow">→</span>
                            </div>
                        </div>

                        <div class="cand-foot">
                            <div class="cand-note">
                                <span class="mono"><?= $L['bento_last_action'] ?></span>
                                <p><?= $L['bento_last_note'] ?></p>
                            </div>
                            <div class="mini-timeline">
                                <div class="tl-item is-done"><span class="tl-dot"></span><b><?= $L['bento_step_signup'] ?></b><em>02 dic</em></div>
                                <div class="tl-item is-done"><span class="tl-dot"></span><b><?= $L['bento_step_cv'] ?></b><em>05 dic</em></div>
                                <div class="tl-item is-now"><span class="tl-dot"></span><b><?= $L['preview_mock_interview'] ?></b><em><?= $L['bento_step_today'] ?></em></div>
                                <div class="tl-item"><span class="tl-dot"></span><b><?= $L['bento_step_feedback'] ?></b><em>—</em></div>
                            </div>
                        </div>
                    </article>

                    <!-- B · Videollamada y chat -->
                    <article class="bento-cell cell-b">
                        <div class="cell-head">
                            <div class="cell-head-main">
                                <span class="cell-icon">
                                    <svg viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="4.5" width="9.5" height="9" rx="1.2"/><path d="m11.5 8 4.5-2.2v6.4L11.5 10"/></svg>
                                </span>
                                <div>
                                    <h3 class="cell-title"><?= $L['bento_b_title'] ?></h3>
                                    <p class="cell-desc"><?= $L['bento_b_desc'] ?></p>
                                </div>
                            </div>
                            <span class="cell-index">B / 02</span>
                        </div>

                        <div class="call-stage">
                            <div class="video-tile">
                                <span class="live-tag"><i></i><?= $L['bento_live'] ?></span>
                                <span class="video-avatar">MO</span>
                                <span class="video-self">LG</span>
                                <span class="video-name">Marta O.<span><?= $L['bento_counselor'] ?></span></span>
                                <span class="call-controls">
                                    <span><svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" aria-hidden="true"><rect x="4" y="1.5" width="4" height="6" rx="2"/><path d="M2.5 6a3.5 3.5 0 0 0 7 0M6 9.5v1.5"/></svg></span>
                                    <span><svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="1.5" y="3" width="6.5" height="6" rx="1"/><path d="m8 5 2.5-1.2v4.4L8 7"/></svg></span>
                                    <span><svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="1.5" y="2.2" width="9" height="6.6" rx=".8"/><path d="M4 11h4M6 8.8V11"/></svg></span>
                                    <span class="is-end"><svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 4.2c2.4-1.2 5.6-1.2 8 0v2L8.3 7 7 5.8H5L3.7 7 2 6.2v-2Z"/></svg></span>
                                </span>
                            </div>

                            <div class="call-chat">
                                <div class="chat-top"><span><?= $L['bento_session_chat'] ?></span><span>···</span></div>
                                <div class="bubble bubble-left"><?= $L['bento_bubble_left'] ?></div>
                                <div class="bubble bubble-right"><?= $L['bento_bubble_right'] ?></div>
                                <div class="chat-input"><?= $L['bento_chat_placeholder'] ?><span>↵</span></div>
                            </div>
                        </div>
                    </article>

                    <!-- C · CV en vídeo -->
                    <article class="bento-cell cell-c">
                        <div class="cell-head">
                            <div class="cell-head-main">
                                <span class="cell-icon">
                                    <svg viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="9" r="6.8"/><path d="m7.5 6.3 4 2.7-4 2.7V6.3Z"/></svg>
                                </span>
                                <div>
                                    <h3 class="cell-title"><?= $L['bento_c_title'] ?></h3>
                                    <p class="cell-desc"><?= $L['bento_c_desc'] ?></p>
                                </div>
                            </div>
                            <span class="cell-index">C / 03</span>
                        </div>

                        <div class="vcard">
                            <div class="vthumb">
                                <span class="play"><svg viewBox="0 0 12 12" fill="currentColor" aria-hidden="true"><path d="M3.2 2.2 9.4 6l-6.2 3.8V2.2Z"/></svg></span>
                                <span class="duration">01:24</span>
                            </div>
                            <div class="vmeta">
                                <span class="mono"><?= $L['bento_video_meta'] ?></span>
                                <strong>Laura García</strong>
                                <span><?= $L['bento_video_role'] ?></span>
                                <div class="vfeedback">
                                    <span class="avatar avatar-xs">MO</span>
                                    <span><?= $L['bento_video_feedback'] ?></span>
                                </div>
                            </div>
                        </div>

                        <div class="vchecks">
                            <span class="is-ok"><?= $L['bento_video_ok_script'] ?></span>
                            <span class="is-ok"><?= $L['bento_video_ok_subs'] ?></span>
                            <span class="is-accent"><?= $L['bento_video_shared'] ?></span>
                        </div>
                    </article>

                    <!-- D · Autocandidaturas -->
                    <article class="bento-cell cell-d">
                        <div class="cell-head">
                            <div class="cell-head-main">
                                <span class="cell-icon">
                                    <svg viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 15V9M7.5 15V5M12 15V7.5M16 15V3"/></svg>
                                </span>
                                <div>
                                    <h3 class="cell-title"><?= $L['bento_d_title'] ?></h3>
                                    <p class="cell-desc"><?= $L['bento_d_desc'] ?></p>
                                </div>
                            </div>
                            <span class="cell-index">D / 04</span>
                        </div>

                        <div class="stat-big">
                            <strong>57</strong>
                            <span><?= $L['bento_d_sent'] ?></span>
                            <em><?= $L['preview_metric_self_delta'] ?></em>
                        </div>

                        <div class="bars" aria-hidden="true">
                            <i style="--h:30%"></i>
                            <i style="--h:44%"></i>
                            <i style="--h:38%"></i>
                            <i style="--h:58%"></i>
                            <i style="--h:52%"></i>
                            <i style="--h:72%"></i>
                            <i class="is-now" style="--h:88%"></i>
                        </div>
                        <div class="bars-axis"><span>S1</span><span>S2</span><span>S3</span><span>S4</span><span><?= $L['bento_step_today'] ?></span></div>

                        <div class="stat-rows">
                            <div><span><?= $L['bento_d_reply'] ?></span><b>14</b></div>
                            <div><span><?= $L['bento_d_review'] ?></span><b>8</b></div>
                        </div>
                    </article>

                    <!-- E · Grupos de difusión -->
                    <article class="bento-cell cell-e">
                        <div class="cell-head">
                            <div class="cell-head-main">
                                <span class="cell-icon">
                                    <svg viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m2.2 8.4 13.2-5.6-4.6 12.4-2-4.6-6.6-2.2Z"/><path d="m8.8 10.6 3.8-4.4"/></svg>
                                </span>
                                <div>
                                    <h3 class="cell-title"><?= $L['bento_e_title'] ?></h3>
                                    <p class="cell-desc"><?= $L['bento_e_desc'] ?></p>
                                </div>
                            </div>
                            <span class="cell-index">E / 05</span>
                        </div>

                        <div class="flow">
                            <div class="flow-node">
                                <span class="flow-icon">
                                    <svg viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="5" cy="4.8" r="1.9"/><path d="M1.8 11.2c.3-2 1.6-3.1 3.2-3.1s2.9 1.1 3.2 3.1M9.2 3.3a1.7 1.7 0 0 1 0 3.1M10.2 8c1 .4 1.6 1.4 1.8 3.2"/></svg>
                                </span>
                                <div><strong><?= $L['bento_e_group'] ?></strong><span><?= $L['bento_e_group_sub'] ?></span></div>
                                <span class="status status-sage"><?= $L['bento_e_active'] ?></span>
                            </div>
                            <div class="flow-line"></div>
                            <div class="flow-node flow-node-soft">
                                <div class="avatars"><span>LG</span><span>MR</span><span>SN</span><span>+39</span></div>
                                <div><strong><?= $L['bento_e_scheduled'] ?></strong><span><?= $L['bento_e_channel'] ?></span></div>
                            </div>
                            <div class="flow-line"></div>
                            <div class="flow-result">
                                <span class="ok">✓</span><?= $L['bento_e_delivered'] ?><i>·</i><?= $L['bento_e_pending'] ?></div>
                        </div>
                    </article>

                    <!-- F · Agenda -->
                    <article class="bento-cell cell-f">
                        <div class="cell-head">
                            <div class="cell-head-main">
                                <span class="cell-icon">
                                    <svg viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2.2" y="3.4" width="13.6" height="12.2" rx="1.2"/><path d="M5.8 1.8v3M12.2 1.8v3M2.2 7.2h13.6"/></svg>
                                </span>
                                <div>
                                    <h3 class="cell-title"><?= $L['bento_f_title'] ?></h3>
                                    <p class="cell-desc"><?= $L['bento_f_desc'] ?></p>
                                </div>
                            </div>
                            <span class="cell-index">F / 06</span>
                        </div>

                        <div class="day-strip" aria-hidden="true">
                            <div><span><?= e($L['dow_mon']) ?></span><b>13</b></div>
                            <div class="is-today"><span><?= e($L['dow_tue']) ?></span><b>14</b></div>
                            <div><span><?= e($L['dow_wed']) ?></span><b>15</b></div>
                            <div><span><?= e($L['dow_thu']) ?></span><b>16</b></div>
                            <div><span><?= e($L['dow_fri']) ?></span><b>17</b></div>
                        </div>

                        <div class="mini-agenda">
                            <div class="ma-item">
                                <span class="ma-time">09:00</span>
                                <div><strong><?= $L['preview_mock_interview'] ?></strong><span>Laura G.</span></div>
                                <span class="ma-badge">Meet</span>
                            </div>
                            <div class="ma-item">
                                <span class="ma-time">10:30</span>
                                <div><strong><?= $L['preview_mock_cv'] ?></strong><span>Marc R.</span></div>
                                <span class="ma-badge is-plain"><?= $L['preview_mock_office'] ?></span>
                            </div>
                        </div>

                        <div class="agenda-foot">
                            <span><?= $L['bento_f_sessions'] ?></span>
                            <span><?= $L['bento_f_free'] ?></span>
                        </div>
                    </article>

                    <!-- G · Portales -->
                    <article class="bento-cell cell-g">
                        <div class="portals-row">
                            <div class="portals-copy">
                                <span class="cell-icon">
                                    <svg viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="9" r="6.8"/><path d="M2.4 9h13.2M9 2.2c1.8 1.9 2.7 4.2 2.7 6.8S10.8 13.9 9 15.8C7.2 13.9 6.3 11.6 6.3 9S7.2 4.1 9 2.2Z"/></svg>
                                </span>
                                <div>
                                    <strong><?= $L['bento_g_title'] ?></strong>
                                    <span><?= $L['bento_g_desc'] ?></span>
                                </div>
                            </div>
                            <div class="portals-list">
                                <span class="portal">InfoJobs</span>
                                <span class="portal">LinkedIn</span>
                                <span class="portal">Feina Activa</span>
                                <span class="portal">SEPE</span>
                                <span class="portal">EURES</span>
                                <span class="portal">SOC</span>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- ================= COPILOT ÉTICO ================= -->
        <section class="dark-section" id="copilot">
            <div class="wrap">
                <div class="dark-grid">
                    <div class="dark-copy reveal">
                        <span class="kicker"><?= $L['ai_kicker'] ?></span>
                        <h2><?= $L['ai_title'] ?></h2>
                        <p><?= $L['ai_intro'] ?></p>

                        <ul class="principles">
                            <li>
                                <span class="num">01</span>
                                <div>
                                    <strong><?= $L['ai_p1_title'] ?></strong>
                                    <p><?= $L['ai_p1_desc'] ?></p>
                                </div>
                            </li>
                            <li>
                                <span class="num">02</span>
                                <div>
                                    <strong><?= $L['ai_p2_title'] ?></strong>
                                    <p><?= $L['ai_p2_desc'] ?></p>
                                </div>
                            </li>
                            <li>
                                <span class="num">03</span>
                                <div>
                                    <strong><?= $L['ai_p3_title'] ?></strong>
                                    <p><?= $L['ai_p3_desc'] ?></p>
                                </div>
                            </li>
                            <li>
                                <span class="num">04</span>
                                <div>
                                    <strong><?= $L['ai_p4_title'] ?></strong>
                                    <p><?= $L['ai_p4_desc'] ?></p>
                                </div>
                            </li>
                        </ul>
                    </div>

                    <div class="console-wrap reveal reveal-d1">
                        <div class="console">
                            <div class="console-top">
                                <div class="console-title">
                                    <span class="console-dot" aria-hidden="true"></span>
                                    <span><?= $L['ai_console_title'] ?></span>
                                </div>
                                <span class="console-tag"><?= $L['ai_console_tag'] ?></span>
                            </div>

                            <div class="console-body">
                                <div class="cmd"><span class="prompt">$</span>tauler copilot review --candidate 4821</div>
                                <div class="log"><span class="ok">✓</span><?= $L['ai_log_anon'] ?><span class="dots"></span><?= $L['ai_log_masked'] ?></div>
                                <div class="log"><span class="ok">✓</span><?= $L['ai_log_bias'] ?><span class="dots"></span><?= $L['ai_log_clean'] ?></div>
                                <div class="log"><span class="wait">→</span><?= $L['ai_log_status'] ?><span class="dots"></span> <span class="wait-text"><?= $L['ai_log_wait'] ?></span></div>

                                <div class="console-divider"></div>

                                <div class="json-head">
                                    <span><?= $L['ai_json_file'] ?></span>
                                    <button type="button" class="copy-btn" data-copy="#json-export"><?= $L['ai_copy'] ?></button>
                                </div>
                                <pre id="json-export">{
  <span class="k">"export_id"</span>: <span class="s">"exp_2026_12_14_0941"</span>,
  <span class="k">"format"</span>: <span class="s">"JSON"</span>,
  <span class="k">"includes"</span>: [
    <span class="s">"candidaturas"</span>, <span class="s">"formaciones"</span>, <span class="s">"autocandidaturas"</span>,
    <span class="s">"agenda"</span>, <span class="s">"cv"</span>, <span class="s">"videocv"</span>, <span class="s">"auditoria"</span>
  ],
  <span class="k">"subject_rights"</span>: <span class="s">"RGPD art. 15, 17, 20"</span>,
  <span class="k">"checksum"</span>: <span class="s">"sha256:9f3c...a71e"</span>
}</pre>
                            </div>

                            <div class="console-foot">
                                <span>
                                    <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3.2" y="7" width="9.6" height="6.8" rx="1"/><path d="M5.4 7V5a2.6 2.6 0 0 1 5.2 0v2"/></svg><?= $L['ai_encryption'] ?></span>
                                <span><?= $L['ai_audit'] ?></span>
                            </div>
                        </div>

                        <div class="console-note">
                            <em><?= $L['ai_note'] ?></em>
                            <span class="mono"><?= $L['hero_quote_author'] ?></span>
                        </div>

                        <div class="hitl">
                            <div class="hitl-step">
                                <span class="mono"><?= $L['ai_hitl_ai'] ?></span>
                                <strong><?= $L['ai_hitl_ai_title'] ?></strong>
                                <em><?= $L['ai_hitl_ai_desc'] ?></em>
                            </div>
                            <span class="hitl-arrow" aria-hidden="true">→</span>
                            <div class="hitl-step">
                                <span class="mono"><?= $L['ai_hitl_human'] ?></span>
                                <strong><?= $L['ai_hitl_human_title'] ?></strong>
                                <em><?= $L['ai_hitl_human_desc'] ?></em>
                            </div>
                            <span class="hitl-arrow" aria-hidden="true">→</span>
                            <div class="hitl-step is-final">
                                <span class="mono"><?= $L['ai_hitl_agree'] ?></span>
                                <strong><?= $L['ai_hitl_agree_title'] ?></strong>
                                <em><?= $L['ai_hitl_agree_desc'] ?></em>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="seal-row reveal" id="privacidad">
                    <div class="seal">
                        <span class="seal-kicker">RGPD</span>
                        <span class="seal-text"><?= $L['seal_gdpr_text'] ?></span>
                    </div>
                    <div class="seal">
                        <span class="seal-kicker">EU AI Act</span>
                        <span class="seal-text"><?= $L['seal_ai_text'] ?></span>
                    </div>
                    <div class="seal">
                        <span class="seal-kicker"><?= $L['preview_export'] ?></span>
                        <span class="seal-text"><?= $L['seal_export_title'] ?></span>
                    </div>
                    <div class="seal">
                        <span class="seal-kicker">AES-256</span>
                        <span class="seal-text"><?= $L['seal_aes_title'] ?></span>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================= ACCESO ================= -->
        <section class="access" id="acceso">
            <div class="wrap access-grid">
                <div class="access-copy reveal">
                    <span class="kicker"><?= $L['access_kicker'] ?></span>
                    <h2><?= $L['access_title'] ?></h2>
                    <p><?= $L['access_desc'] ?></p>

                    <div class="access-points">
                        <div><span class="mono">01</span><span><?= $L['access_point_1'] ?></span></div>
                        <div><span class="mono">02</span><span><?= $L['access_point_2'] ?></span></div>
                        <div><span class="mono">03</span><span><?= $L['access_point_3'] ?></span></div>
                    </div>
                </div>

                <div class="login-panel reveal reveal-d1">
                    <div class="login-head">
                        <span class="login-title"><?= $L['access_panel'] ?></span>
                        <span class="login-status"><span class="pulse" aria-hidden="true"></span><?= $L['access_status'] ?></span>
                    </div>

                    <?php foreach ($flashes as $flash): ?>
                        <div class="flash flash-<?= e($flash['type'] ?? '') ?>" role="alert">
                            <?= e($flash['msg'] ?? '') ?>
                        </div>
                    <?php endforeach; ?>

                    <form class="login-form" action="<?= base_url('auth/login') ?>" method="POST">
                        <?= csrf_field() ?>

                        <div class="field">
                            <label for="email"><?= e(__('login_email')) ?></label>
                            <input type="email"
                                   id="email"
                                   name="email"
                                   required
                                   autocomplete="username"
                                   inputmode="email"
                                   placeholder="<?= e($L['email_placeholder']) ?>">
                        </div>

                        <div class="field">
                            <label for="password"><?= e(__('login_password')) ?></label>
                            <div class="pw-wrap">
                                <input type="password"
                                       id="password"
                                       name="password"
                                       required
                                       autocomplete="current-password"
                                       placeholder="••••••••">
                                <button type="button"
                                        class="pw-toggle"
                                        aria-label="<?= e($L['show_password']) ?>"
                                        aria-pressed="false">
                                    <svg class="eye-on" viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1.8 9s2.6-4.5 7.2-4.5S16.2 9 16.2 9s-2.6 4.5-7.2 4.5S1.8 9 1.8 9Z"/><circle cx="9" cy="9" r="2.1"/></svg>
                                    <svg class="eye-off" viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 2 16 16M7.2 4.7A7.6 7.6 0 0 1 9 4.5c4.6 0 7.2 4.5 7.2 4.5a13 13 0 0 1-2.2 2.7M10.7 13.2a7.7 7.7 0 0 1-1.7.3C4.4 13.5 1.8 9 1.8 9a13.4 13.4 0 0 1 2.3-2.8"/><path d="M7.6 7.6a2 2 0 0 0 2.8 2.8"/></svg>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-dark btn-full">
                            <?= e(__('login_button')) ?>
                            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2.5 8h11M9 3.5 13.5 8 9 12.5"/></svg>
                        </button>
                    </form>

                    <div class="login-foot">
                        <span><?= $L['access_no_account'] ?></span>
                        <span><?= $L['access_contact'] ?></span>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- ================= FOOTER ================= -->
    <footer class="site-footer">
        <div class="wrap">
            <div class="footer-top">
                <div class="footer-brand">
                    <a class="brand" href="#top" aria-label="<?= e($L['brand_home_aria']) ?>">
                        <span class="brand-mark" aria-hidden="true">
                            <svg viewBox="0 0 26 26" fill="none">
                                <rect x="0.5" y="0.5" width="25" height="25" stroke="currentColor"/>
                                <path d="M13 0.5v25M0.5 13h25" stroke="currentColor" opacity=".22"/>
                                <rect x="13.5" y="13.5" width="11.5" height="11.5" fill="#1B4332"/>
                            </svg>
                        </span>
                        <span class="brand-word">tauler</span>
                    </a>
                    <p><?= $L['footer_desc'] ?></p>

                    <div class="footer-org">
                        <img src="<?= e(base_url('logoTauler.png')) ?>" alt="Punto Malgrat de Mar" width="140" height="80" loading="lazy">
                        <span><?= $L['footer_powered'] ?><strong>Punto Malgrat de Mar</strong></span>
                    </div>
                </div>

                <div class="footer-col">
                    <h4><?= $L['footer_product'] ?></h4>
                    <a href="#plataforma"><?= $L['nav_platform'] ?></a>
                    <a href="#herramientas"><?= $L['nav_tools'] ?></a>
                    <a href="#copilot"><?= $L['nav_copilot'] ?></a>
                    <a href="#acceso"><?= $L['access_panel'] ?></a>
                </div>

                <div class="footer-col">
                    <h4><?= $L['footer_trust'] ?></h4>
                    <a href="<?= base_url('legal/privacidad') ?>"><?= $L['footer_privacy_link'] ?></a>
                    <a href="#copilot"><?= $L['footer_human_review'] ?></a>
                    <a href="#copilot"><?= $L['trust_export'] ?></a>
                    <a href="#privacidad"><?= $L['ai_encryption'] ?></a>
                </div>

                <div class="footer-col">
                    <h4><?= $L['footer_contact'] ?></h4>
                    <a href="#acceso"><?= $L['footer_request'] ?></a>
                    <a href="#acceso"><?= $L['footer_help'] ?></a>
                    <span style="display:block;padding:5px 0;font-size:11px;color:var(--muted-2);"><?= $L['footer_location'] ?></span>
                </div>
            </div>

            <div class="footer-bottom">
                <span>© <?= e($year) ?> <?= $L['footer_rights'] ?></span>
                <span class="footer-legal-links">
                    <a href="<?= base_url('legal/aviso') ?>"><?= $L['legal_notice'] ?></a>
                    <a href="<?= base_url('legal/privacidad') ?>"><?= $L['legal_privacy'] ?></a>
                    <a href="<?= base_url('legal/cookies') ?>"><?= $L['legal_cookies'] ?></a>
                    <a href="<?= base_url('legal/accesibilidad') ?>"><?= $L['legal_accessibility'] ?></a>
                </span>
                <span class="mono"><?= $L['footer_legal_line'] ?></span>
                <span><?= $L['footer_designed'] ?></span>
            </div>
        </div>
    </footer>

    <script nonce="<?= e(csp_nonce()) ?>">
        (function () {
            'use strict';

            var header = document.querySelector('.site-header');
            function onScroll() {
                if (header) header.classList.toggle('is-scrolled', window.scrollY > 14);
            }
            onScroll();
            window.addEventListener('scroll', onScroll, { passive: true });

            var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            var reveals = document.querySelectorAll('.reveal');

            if (!reduceMotion && 'IntersectionObserver' in window) {
                var observer = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-in');
                            observer.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

                reveals.forEach(function (element) { observer.observe(element); });
            } else {
                reveals.forEach(function (element) { element.classList.add('is-in'); });
            }

            function legacyCopy(value) {
                var textarea = document.createElement('textarea');
                textarea.value = value;
                textarea.setAttribute('readonly', '');
                textarea.style.position = 'fixed';
                textarea.style.opacity = '0';
                document.body.appendChild(textarea);
                textarea.select();
                try { document.execCommand('copy'); } catch (error) {}
                document.body.removeChild(textarea);
            }

            document.querySelectorAll('[data-copy]').forEach(function (button) {
                button.addEventListener('click', function () {
                    var target = document.querySelector(button.getAttribute('data-copy'));
                    if (!target) return;

                    var text = target.innerText;
                    var original = button.textContent;

                    function confirmCopy() {
                        button.textContent = <?= json_encode($L['ai_copied'], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
                        button.classList.add('is-copied');
                        window.setTimeout(function () {
                            button.textContent = original;
                            button.classList.remove('is-copied');
                        }, 1800);
                    }

                    if (navigator.clipboard && navigator.clipboard.writeText) {
                        navigator.clipboard.writeText(text).then(confirmCopy).catch(function () {
                            legacyCopy(text);
                            confirmCopy();
                        });
                    } else {
                        legacyCopy(text);
                        confirmCopy();
                    }
                });
            });

            var passwordToggle = document.querySelector('.pw-toggle');
            var passwordInput = document.getElementById('password');

            if (passwordToggle && passwordInput) {
                passwordToggle.addEventListener('click', function () {
                    var show = passwordInput.type === 'password';
                    passwordInput.type = show ? 'text' : 'password';
                    passwordToggle.classList.toggle('is-on', show);
                    passwordToggle.setAttribute('aria-pressed', show ? 'true' : 'false');
                    passwordToggle.setAttribute('aria-label', show ? <?= json_encode($L['hide_password'], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?> : <?= json_encode($L['show_password'], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>);
                    passwordInput.focus();
                });
            }

            document.addEventListener('click', function (event) {
                document.querySelectorAll('details.lang-menu[open]').forEach(function (details) {
                    if (!details.contains(event.target)) details.removeAttribute('open');
                });
            });

            document.querySelectorAll('.lang-pop a').forEach(function (link) {
                link.addEventListener('click', function () {
                    var details = link.closest('details');
                    if (details) details.removeAttribute('open');
                });
            });
        })();
    </script>
</body>
</html>
