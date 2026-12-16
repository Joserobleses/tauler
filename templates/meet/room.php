<?php
declare(strict_types=1);

use App\Auth;

$user = Auth::user();
$roomName = preg_replace('/[^a-zA-Z0-9_-]/', '', (string)($_GET['room'] ?? 'sala-tauler-demo'));
if ($roomName === '') {
    $roomName = 'sala-tauler-' . bin2hex(random_bytes(4));
}
?>
<!DOCTYPE html>
<html lang="<?= e(\App\I18n::getCurrentLang()) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Videollamada Meet - <?= e($roomName) ?></title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: #0f172a;
            color: white;
            height: 100vh;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .meet-topbar {
            background: #1e293b;
            padding: .65rem 1.25rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #334155;
            z-index: 10;
        }

        .btn-meet {
            background: #334155;
            color: white;
            border: 1px solid #475569;
            padding: .4rem .85rem;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            font-size: .875rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: .4rem;
        }
        .btn-meet:hover { background: #475569; }
        .btn-meet.active { background: #2563eb; border-color: #3b82f6; }

        .meet-container {
            flex: 1;
            display: grid;
            grid-template-columns: 1fr;
            transition: all .3s;
            height: calc(100vh - 55px);
        }
        .meet-container.with-whiteboard {
            grid-template-columns: 1fr 1fr;
        }

        .video-pane, .whiteboard-pane {
            width: 100%;
            height: 100%;
            position: relative;
            background: #000;
        }

        .whiteboard-pane {
            display: none;
            border-left: 2px solid #334155;
            background: #ffffff;
        }
        .meet-container.with-whiteboard .whiteboard-pane {
            display: block;
        }

        iframe {
            width: 100%;
            height: 100%;
            border: none;
        }

        .disclaimer-banner {
            position: absolute;
            bottom: 10px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(15, 23, 42, 0.85);
            padding: 4px 12px;
            border-radius: 999px;
            font-size: .75rem;
            color: #cbd5e1;
            pointer-events: none;
            z-index: 20;
        }
    </style>
</head>
<body>

    <header class="meet-topbar">
        <div style="display: flex; align-items: center; gap: .75rem;">
            <span style="font-weight: 700; font-size: 1rem;"><?= e(__('meet_room_label')) ?>: <?= e($roomName) ?></span>
            <span style="font-size: .8rem; color: #cbd5e1;">(<?= e($user['name']) ?>)</span>
        </div>

        <div style="display: flex; gap: .5rem; align-items: center;">
            <button type="button" id="toggleWhiteboard" class="btn-meet" aria-pressed="false" aria-controls="whiteboardPane">
                <?= e(__('meet_whiteboard')) ?>
            </button>
            <button type="button" id="copyLinkBtn" class="btn-meet">
                <?= e(__('meet_copy_link')) ?>
            </button>
            <a href="<?= base_url('dashboard') ?>" class="btn-meet" style="background: #b91c1c; border-color: #dc2626;">
                <?= e(__('meet_exit')) ?>
            </a>
        </div>
    </header>

    <div class="meet-container" id="meetContainer">
        <!-- PANE DE VIDEOLLAMADA (Jitsi Meet) -->
        <div class="video-pane">
            <iframe src="https://meet.jit.si/<?= urlencode($roomName) ?>#userInfo.displayName=<?= urlencode($user['name']) ?>&config.startWithAudioMuted=false&config.prejoinPageEnabled=false"
                    title="Jitsi Meet"
                    allow="camera; microphone; display-capture; fullscreen; clipboard-read; clipboard-write; autoplay"
                    allowfullscreen>
            </iframe>
        </div>

        <!-- PANE DE PIZARRA COLABORATIVA -->
        <div class="whiteboard-pane" id="whiteboardPane">
            <iframe src="https://wbo.ophir.dev/boards/tauler-<?= urlencode($roomName) ?>"
                    title="WBO Whiteboard"
                    allow="fullscreen">
            </iframe>
        </div>
    </div>

    <div class="disclaimer-banner">
        <?= e(__('meet_disclaimer')) ?>
    </div>

    <script nonce="<?= csp_nonce() ?>">
    const container = document.getElementById('meetContainer');
    const toggleBtn = document.getElementById('toggleWhiteboard');
    const copyBtn = document.getElementById('copyLinkBtn');

    toggleBtn.addEventListener('click', function() {
        const active = container.classList.toggle('with-whiteboard');
        toggleBtn.classList.toggle('active', active);
        toggleBtn.setAttribute('aria-pressed', active ? 'true' : 'false');
    });

    copyBtn.addEventListener('click', function() {
        const copiedMsg = <?= json_encode(__('meet_link_copied'), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(window.location.href).then(function() {
                alert(copiedMsg);
            }).catch(function() {
                window.prompt(copiedMsg, window.location.href);
            });
        } else {
            window.prompt(copiedMsg, window.location.href);
        }
    });
    </script>
</body>
</html>
