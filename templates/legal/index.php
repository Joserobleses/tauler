<?php
declare(strict_types=1);

use App\Auth;
use App\I18n;

$T = I18n::legal();
$L = I18n::landing();
$currentLang = I18n::getCurrentLang();
$languages = I18n::getAvailableLanguages();

$allowedSections = ['aviso', 'privacidad', 'cookies', 'accesibilidad'];
$section = isset($section) && in_array($section, $allowedSections, true) ? $section : 'aviso';

$appName = setting('app_name', 'Tauler') ?: 'Tauler';
$holder = legal_holder_data();
$pendingValue = (string)($T['pending_value'] ?? '[pendiente de configurar]');

$hasPending = false;
$resolved = [];
foreach ($holder as $field => $value) {
    $clean = trim((string)$value);
    if ($clean === '') {
        $hasPending = true;
        $clean = $pendingValue;
    }
    $resolved[$field] = $clean;
}

$websiteUrl = rtrim(base_url(''), '/') . '/';
$replace = [
    '{{holder_name}}' => e($resolved['holder_name']),
    '{{holder_nif}}' => e($resolved['holder_nif']),
    '{{holder_address}}' => e($resolved['holder_address']),
    '{{holder_email}}' => e($resolved['holder_email']),
    '{{dpo_email}}' => e($resolved['dpo_email']),
    '{{app_name}}' => e($appName),
    '{{website_url}}' => e($websiteUrl),
];

$renderText = static function (?string $text) use ($replace): string {
    return strtr(e((string)$text), $replace);
};
$renderHtml = static function (?string $text) use ($replace): string {
    return strtr((string)$text, $replace);
};

$title = (string)($T['legal_' . $section . '_title'] ?? '');
$meta = (string)($T['legal_' . $section . '_meta'] ?? '');
$intro = (string)($T['legal_' . $section . '_intro'] ?? '');
$docsAria = (string)($T['legal_docs_aria'] ?? '');

$sections = [];
for ($i = 1; $i <= 40; $i++) {
    $titleKey = 'legal_' . $section . '_s' . $i . '_title';
    $bodyKey = 'legal_' . $section . '_s' . $i . '_body';
    if (!isset($T[$titleKey]) && !isset($T[$bodyKey])) {
        break;
    }
    $sections[] = [
        'title' => (string)($T[$titleKey] ?? ''),
        'body' => (string)($T[$bodyKey] ?? ''),
    ];
}

$docLabels = [
    'aviso' => (string)($T['legal_aviso_title'] ?? ''),
    'privacidad' => (string)($T['legal_privacidad_title'] ?? ''),
    'cookies' => (string)($T['legal_cookies_title'] ?? ''),
    'accesibilidad' => (string)($T['legal_accesibilidad_title'] ?? ''),
];

$isAuth = Auth::check();
$homeHref = base_url($isAuth ? 'dashboard' : 'login');
$backLabel = $isAuth ? (string)($T['back_app'] ?? '') : (string)($T['back_login'] ?? '');
$year = date('Y');
$fontSans = base_url('assets/fonts/inter-tight-latin.woff2');
$fontMono = base_url('assets/fonts/jetbrains-mono-latin.woff2');
$logoUrl = base_url('logoTauler.png');
?>
<!DOCTYPE html>
<html lang="<?= e($currentLang) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <meta name="description" content="<?= e($meta) ?>">
    <meta name="theme-color" content="#F9F8F6">
    <meta name="robots" content="index, follow">
    <title><?= e($title) ?> · <?= e($appName) ?></title>
    <link rel="icon" type="image/png" href="<?= e($logoUrl) ?>">
    <link rel="canonical" href="<?= e(base_url('legal/' . $section)) ?>">
    <?php foreach ($languages as $lang): ?>
        <link rel="alternate" hreflang="<?= e($lang['code']) ?>" href="<?= e(current_url_with_lang($lang['code'])) ?>">
    <?php endforeach; ?>
    <link rel="alternate" hreflang="x-default" href="<?= e(base_url('legal/' . $section)) ?>">

    <link rel="preload" href="<?= e($fontSans) ?>" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="<?= e($fontMono) ?>" as="font" type="font/woff2" crossorigin>

    <style>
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

        :root {
            --bg: #F9F8F6;
            --bg-alt: #F3F1EA;
            --surface: #FFFDFB;
            --ink: #141517;
            --ink-soft: #2B2C2E;
            --muted: #5F5F59;
            --muted-2: #6B6B65;
            --line: #E2E2DF;
            --line-strong: #D2D1CB;
            --sage: #1B4332;
            --sage-2: #2D5A45;
            --sage-soft: #E8EEE6;
            --amber: #E8C27A;
            --amber-soft: #FBF4E4;
            --danger: #8A2D1A;
            --font-sans: 'Inter Tight', 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            --font-mono: 'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, Consolas, 'Liberation Mono', monospace;
            --wrap: 1120px;
            --pad: 32px;
        }

        *, *::before, *::after { box-sizing: border-box; }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 96px;
            -webkit-text-size-adjust: 100%;
        }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--ink);
            font-family: var(--font-sans);
            font-size: 16px;
            line-height: 1.6;
            letter-spacing: -0.01em;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        a { color: var(--sage); }
        a:focus-visible,
        summary:focus-visible {
            outline: 2px solid var(--sage);
            outline-offset: 3px;
            border-radius: 2px;
        }
        .site-header a:focus-visible,
        .site-footer a:focus-visible {
            outline-color: var(--ink);
        }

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

        /* ---------- Cabecera ---------- */
        .site-header {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(249, 248, 246, .88);
            -webkit-backdrop-filter: blur(14px);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid var(--line);
        }
        .header-inner {
            display: flex;
            align-items: center;
            gap: 22px;
            height: 74px;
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
        .brand-mark svg { width: 26px; height: 26px; display: block; }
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

        .header-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-left: auto;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-family: var(--font-sans);
            font-size: 12px;
            font-weight: 600;
            letter-spacing: -0.01em;
            line-height: 1;
            padding: 11px 15px;
            border-radius: 3px;
            border: 1px solid var(--line-strong);
            background: transparent;
            color: var(--ink);
            cursor: pointer;
            text-decoration: none;
            white-space: nowrap;
            transition: background-color .2s ease, border-color .2s ease, color .2s ease;
        }
        .btn:hover { background: var(--surface); border-color: var(--ink); }
        .btn svg { width: 12px; height: 12px; flex: none; }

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
            box-shadow: 0 10px 30px rgba(20, 21, 23, .08);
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

        /* ---------- Contenido legal ---------- */
        main { flex: 1 0 auto; padding: 44px 0 80px; }

        .legal-hero { max-width: 780px; margin-bottom: 30px; }
        .legal-hero h1 {
            margin: 14px 0 12px;
            font-size: clamp(32px, 4.6vw, 52px);
            line-height: 1.04;
            letter-spacing: -0.04em;
            font-weight: 600;
        }
        .legal-hero .updated {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 4px;
            color: var(--muted);
            font-family: var(--font-mono);
            font-size: 10px;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }
        .legal-hero .updated::before {
            content: "";
            width: 16px;
            height: 1px;
            background: var(--line-strong);
        }

        .notice {
            display: flex;
            gap: 12px;
            align-items: flex-start;
            margin: 0 0 26px;
            padding: 14px 16px;
            background: var(--amber-soft);
            border: 1px solid var(--amber);
            border-left-width: 4px;
            border-radius: 3px;
            color: var(--ink);
            font-size: 13.5px;
            line-height: 1.5;
            max-width: 860px;
        }
        .notice svg { width: 16px; height: 16px; flex: none; margin-top: 2px; color: #6F5215; }

        .legal-tabs {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            padding-bottom: 18px;
            margin-bottom: 28px;
            border-bottom: 1px solid var(--line);
        }
        .legal-tab {
            display: inline-flex;
            align-items: center;
            padding: 9px 14px;
            border: 1px solid var(--line);
            border-radius: 3px;
            background: var(--surface);
            color: var(--ink-soft);
            font-size: 12.5px;
            font-weight: 500;
            text-decoration: none;
            transition: border-color .2s ease, background-color .2s ease, color .2s ease;
        }
        .legal-tab:hover { border-color: var(--line-strong); color: var(--ink); }
        .legal-tab.is-active {
            background: var(--sage);
            border-color: var(--sage);
            color: #fff;
            font-weight: 600;
        }

        .legal-layout {
            display: grid;
            grid-template-columns: 236px minmax(0, 1fr);
            gap: 36px;
            align-items: start;
        }

        .toc-card {
            position: sticky;
            top: 98px;
            padding: 18px;
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 4px;
        }
        .toc-label {
            margin: 0 0 12px;
            padding-bottom: 10px;
            border-bottom: 1px solid var(--line);
            color: var(--muted-2);
        }
        .toc-list {
            list-style: none;
            margin: 0;
            padding: 0;
            display: grid;
            gap: 2px;
            counter-reset: toc;
        }
        .toc-list li { counter-increment: toc; }
        .toc-list a {
            display: grid;
            grid-template-columns: 20px minmax(0, 1fr);
            gap: 8px;
            align-items: baseline;
            padding: 6px 6px;
            border-radius: 2px;
            font-size: 12.5px;
            line-height: 1.4;
            color: var(--ink-soft);
            text-decoration: none;
            transition: background-color .15s ease, color .15s ease;
        }
        .toc-list a::before {
            content: counter(toc, decimal-leading-zero);
            font-family: var(--font-mono);
            font-size: 9px;
            color: var(--muted-2);
            letter-spacing: 0.04em;
        }
        .toc-list a:hover { background: var(--bg-alt); color: var(--ink); }

        .legal-doc {
            min-width: 0;
            padding: 36px 40px 42px;
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 4px;
            box-shadow: 0 1px 0 rgba(20, 21, 23, .02);
        }
        .legal-lead {
            margin: 0 0 30px;
            padding-bottom: 26px;
            border-bottom: 1px solid var(--line);
            font-size: 17px;
            line-height: 1.6;
            color: var(--ink-soft);
        }
        .legal-section { scroll-margin-top: 96px; }
        .legal-section + .legal-section {
            margin-top: 30px;
            padding-top: 28px;
            border-top: 1px solid var(--line);
        }
        .legal-section h2 {
            margin: 0 0 12px;
            font-size: 19px;
            line-height: 1.3;
            letter-spacing: -0.02em;
            font-weight: 600;
            color: var(--ink);
        }
        .legal-body {
            font-size: 14.5px;
            line-height: 1.68;
            color: var(--ink-soft);
        }
        .legal-body p { margin: 0 0 12px; }
        .legal-body p:last-child { margin-bottom: 0; }
        .legal-body ul {
            margin: 0 0 12px;
            padding-left: 1.2rem;
            display: grid;
            gap: 7px;
        }
        .legal-body li { padding-left: 2px; }
        .legal-body li::marker { color: var(--sage-2); }
        .legal-body strong { color: var(--ink); font-weight: 600; }
        .legal-body code {
            font-family: var(--font-mono);
            font-size: .86em;
            background: var(--bg-alt);
            border: 1px solid var(--line);
            border-radius: 2px;
            padding: 1px 5px;
        }
        .legal-body a { color: var(--sage); }

        .legal-back {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 14px;
            margin-top: 28px;
        }
        .legal-back .btn { gap: 7px; }
        .legal-back .btn svg { transform: rotate(180deg); }
        .legal-back small { color: var(--muted); font-size: 11.5px; }

        /* ---------- Pie ---------- */
        .site-footer {
            padding: 34px 0 28px;
            background: var(--bg-alt);
            border-top: 1px solid var(--line);
            color: var(--muted);
            font-size: 12px;
        }
        .footer-inner {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 16px 28px;
        }
        .footer-brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: var(--ink);
            text-decoration: none;
        }
        .footer-brand .brand-mark,
        .footer-brand .brand-mark svg { width: 20px; height: 20px; }
        .footer-brand .brand-word { font-size: 18px; }
        .footer-legal-links {
            display: flex;
            flex-wrap: wrap;
            gap: 6px 16px;
        }
        .footer-legal-links a {
            color: var(--ink-soft);
            text-decoration: underline;
            text-underline-offset: 2px;
            text-decoration-color: var(--line-strong);
        }
        .footer-legal-links a:hover { color: var(--ink); text-decoration-color: var(--ink); }
        .footer-legal-links a[aria-current="page"] { font-weight: 600; color: var(--ink); }
        .footer-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 6px 18px;
            color: var(--muted);
        }

        @media (max-width: 900px) {
            :root { --pad: 20px; }
            .legal-layout { grid-template-columns: minmax(0, 1fr); gap: 20px; }
            .toc-card { position: static; }
            .toc-list {
                grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
                column-gap: 14px;
            }
            .legal-doc { padding: 26px 22px 30px; }
        }

        @media (max-width: 600px) {
            .header-inner { height: 64px; gap: 12px; }
            .brand-tag { display: none; }
            .brand-word { font-size: 20px; }
            main { padding: 28px 0 56px; }
            .legal-hero h1 { font-size: 32px; }
            .btn { padding: 9px 11px; }
            .toc-list { grid-template-columns: minmax(0, 1fr); }
            .legal-doc { padding: 22px 17px 26px; }
            .legal-lead { font-size: 15.5px; }
            .legal-section h2 { font-size: 17px; }
            .footer-inner { align-items: flex-start; }
        }

        @media print {
            body { background: #fff; color: #000; display: block; }
            .site-header, .site-footer, .legal-tabs, .legal-layout .toc-card,
            .skip-link, .legal-back, .notice { display: none !important; }
            main { padding: 0; }
            .wrap { width: 100%; max-width: none; }
            .legal-layout { display: block; }
            .legal-doc { border: 0; box-shadow: none; padding: 0; }
            .legal-body { color: #000; }
            a { color: #000; text-decoration: none; }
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
    <a class="skip-link" href="#contenido"><?= e($T['skip'] ?? '') ?></a>

    <header class="site-header">
        <div class="wrap header-inner">
            <a class="brand" href="<?= e($homeHref) ?>" aria-label="<?= e($L['brand_home_aria'] ?? $appName) ?>">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 26 26" fill="none" focusable="false">
                        <rect x="0.5" y="0.5" width="25" height="25" stroke="currentColor"/>
                        <path d="M13 0.5v25M0.5 13h25" stroke="currentColor" opacity=".22"/>
                        <rect x="13.5" y="13.5" width="11.5" height="11.5" fill="#1B4332"/>
                    </svg>
                </span>
                <span class="brand-word">tauler</span>
                <span class="brand-tag" aria-hidden="true"><?= $L['brand_tag'] ?? '' ?></span>
            </a>

            <div class="header-actions">
                <details class="lang-menu">
                    <summary aria-label="<?= e($T['lang_switch_aria'] ?? '') ?>">
                        <?= e(strtoupper($currentLang)) ?>
                        <svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M2.5 4.5 6 8l3.5-3.5"/></svg>
                    </summary>
                    <div class="lang-pop">
                        <?php foreach ($languages as $lang): ?>
                            <a href="<?= e(current_url_with_lang($lang['code'])) ?>"
                               hreflang="<?= e($lang['code']) ?>"
                               lang="<?= e($lang['code']) ?>"
                               title="<?= e($lang['name_native']) ?>"
                               class="<?= $lang['code'] === $currentLang ? 'is-active' : '' ?>"
                               <?= $lang['code'] === $currentLang ? 'aria-current="true"' : '' ?>>
                                <span><?= e($lang['name_native']) ?></span>
                                <span class="lang-code"><?= e(strtoupper($lang['code'])) ?></span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </details>

                <a class="btn" href="<?= e($homeHref) ?>">
                    <svg viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M11.5 7h-9M6.5 3l-4 4 4 4"/></svg>
                    <?= e($backLabel) ?>
                </a>
            </div>
        </div>
    </header>

    <main id="contenido">
        <div class="wrap">
            <div class="legal-hero">
                <span class="kicker"><?= e($docsAria) ?></span>
                <h1><?= e($title) ?></h1>
                <span class="updated"><?= e($T['last_updated'] ?? '') ?></span>
            </div>

            <?php if ($hasPending): ?>
                <p class="notice" role="note">
                    <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="8" cy="8" r="6.2"/><path d="M8 4.8v3.8M8 11.1v.2"/></svg>
                    <span><?= e($T['pending_notice'] ?? '') ?></span>
                </p>
            <?php endif; ?>

            <nav class="legal-tabs" aria-label="<?= e($docsAria) ?>">
                <?php foreach ($docLabels as $slug => $label): ?>
                    <a class="legal-tab<?= $slug === $section ? ' is-active' : '' ?>"
                       href="<?= e(base_url('legal/' . $slug)) ?>"
                       <?= $slug === $section ? 'aria-current="page"' : '' ?>>
                        <?= e($label) ?>
                    </a>
                <?php endforeach; ?>
            </nav>

            <div class="legal-layout">
                <?php if ($sections !== []): ?>
                    <nav class="toc-card" aria-label="<?= e($docsAria) ?>">
                        <p class="toc-label mono"><?= e($docsAria) ?></p>
                        <ol class="toc-list">
                            <?php foreach ($sections as $idx => $sec): ?>
                                <li>
                                    <a href="#doc-s<?= $idx + 1 ?>"><?= $renderText($sec['title']) ?></a>
                                </li>
                            <?php endforeach; ?>
                        </ol>
                    </nav>
                <?php endif; ?>

                <article class="legal-doc">
                    <?php if ($intro !== ''): ?>
                        <p class="legal-lead"><?= $renderText($intro) ?></p>
                    <?php endif; ?>

                    <?php foreach ($sections as $idx => $sec): ?>
                        <section class="legal-section"
                                 id="doc-s<?= $idx + 1 ?>"
                                 aria-labelledby="doc-s<?= $idx + 1 ?>-title">
                            <h2 id="doc-s<?= $idx + 1 ?>-title"><?= $renderText($sec['title']) ?></h2>
                            <div class="legal-body"><?= $renderHtml($sec['body']) ?></div>
                        </section>
                    <?php endforeach; ?>

                    <div class="legal-back">
                        <a class="btn" href="<?= e($homeHref) ?>">
                            <svg viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M11.5 7h-9M6.5 3l-4 4 4 4"/></svg>
                            <?= e($backLabel) ?>
                        </a>
                        <small><?= e($T['last_updated'] ?? '') ?></small>
                    </div>
                </article>
            </div>
        </div>
    </main>

    <footer class="site-footer">
        <div class="wrap footer-inner">
            <a class="footer-brand" href="<?= e($homeHref) ?>" aria-label="<?= e($L['brand_home_aria'] ?? $appName) ?>">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 26 26" fill="none" focusable="false">
                        <rect x="0.5" y="0.5" width="25" height="25" stroke="currentColor"/>
                        <path d="M13 0.5v25M0.5 13h25" stroke="currentColor" opacity=".22"/>
                        <rect x="13.5" y="13.5" width="11.5" height="11.5" fill="#1B4332"/>
                    </svg>
                </span>
                <span class="brand-word">tauler</span>
            </a>

            <div class="footer-legal-links">
                <?php foreach ($docLabels as $slug => $label): ?>
                    <a href="<?= e(base_url('legal/' . $slug)) ?>"
                       <?= $slug === $section ? 'aria-current="page"' : '' ?>>
                        <?= e($label) ?>
                    </a>
                <?php endforeach; ?>
            </div>

            <div class="footer-meta">
                <span>© <?= e($year) ?> <?= e($appName) ?>. <?= e($T['footer_rights'] ?? '') ?></span>
            </div>
        </div>
    </footer>

    <script nonce="<?= e(csp_nonce()) ?>">
        (function () {
            'use strict';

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
