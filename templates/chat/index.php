<?php
declare(strict_types=1);

use App\Auth;
use App\ChatService;

$pageTitle = __('chat_title');
require dirname(__DIR__) . '/partials/header.php';

$user = Auth::user();
$userId = (int)$user['id'];
$db = getDB();

// Lista de conversaciones existentes
$conversations = ChatService::getConversations($userId);

// Conversación activa
$activeConvId = isset($_GET['conversation_id']) ? (int)$_GET['conversation_id'] : 0;
$activeRecipientId = isset($_GET['user_id']) ? (int)$_GET['user_id'] : 0;

if ($activeConvId <= 0 && $activeRecipientId > 0) {
    $activeConvId = ChatService::getOrCreateConversation($userId, $activeRecipientId);
} elseif ($activeConvId <= 0 && !empty($conversations) && !isset($_GET['new'])) {
    // En desktop abrir la primera por defecto si no es móvil
    $activeConvId = (int)$conversations[0]['id'];
}

// Cargar mensajes si hay conversación activa
$messages = [];
$activeOtherUser = null;
if ($activeConvId > 0) {
    ChatService::markConversationRead($activeConvId, $userId);
    $messages = ChatService::getMessages($activeConvId);

    // Obtener datos del interlocutor
    $stmt = $db->prepare("
        SELECT u.id, u.name, u.email, r.name AS role_name
        FROM chat_conversations c
        JOIN users u ON (CASE WHEN c.user1_id = :uid1 THEN c.user2_id ELSE c.user1_id END) = u.id
        LEFT JOIN roles r ON u.role_id = r.id
        WHERE c.id = :cid
    ");
    $stmt->execute(['uid1' => $userId, 'cid' => $activeConvId]);
    $activeOtherUser = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Lista de todos los posibles contactos para iniciar chat nuevo
$stmt = $db->prepare("
    SELECT u.id, u.name, u.email, COALESCE(r.name, 'Usuario') AS role_name
    FROM users u
    LEFT JOIN roles r ON u.role_id = r.id
    WHERE u.id != :uid AND u.is_active = 1
    ORDER BY u.name ASC
");
$stmt->execute(['uid' => $userId]);
$allUsers = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Determinar si en móvil se está viendo una conversación específica
$isMobileViewingChat = ($activeConvId > 0 && isset($_GET['conversation_id']));
?>

<style>
.chat-container {
    display: grid;
    grid-template-columns: 320px 1fr;
    gap: 1.25rem;
    height: calc(100vh - 170px);
    min-height: 520px;
    max-height: 820px;
}

.chat-sidebar-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    display: flex;
    flex-direction: column;
    overflow: hidden;
    box-shadow: var(--shadow-sm);
}

.chat-sidebar-header {
    padding: 1rem;
    border-bottom: 1px solid var(--border);
    background: #f8fafc;
}

.chat-search-input {
    width: 100%;
    padding: .45rem .75rem;
    font-size: .85rem;
    border: 1px solid var(--border);
    border-radius: var(--radius-sm);
    margin-top: .5rem;
}

.chat-conversation-list {
    flex: 1;
    overflow-y: auto;
    padding: .5rem;
    display: flex;
    flex-direction: column;
    gap: .35rem;
}

.chat-item {
    display: flex;
    align-items: center;
    gap: .75rem;
    padding: .65rem .75rem;
    border-radius: var(--radius-sm);
    text-decoration: none;
    color: var(--text);
    background: #ffffff;
    border: 1px solid var(--border);
    transition: all 0.15s ease-in-out;
}
.chat-item:hover {
    background: #f1f5f9;
    border-color: #cbd5e1;
}
.chat-item.active {
    background: #f0fdfa;
    border-color: var(--primary);
    box-shadow: 0 0 0 1px var(--primary);
}

.chat-avatar {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    background: var(--primary);
    color: white;
    font-weight: 700;
    font-size: 1rem;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.chat-item-info {
    flex: 1;
    min-width: 0;
}
.chat-item-top {
    display: flex;
    justify-content: space-between;
    align-items: baseline;
    margin-bottom: 2px;
}
.chat-item-name {
    font-size: .875rem;
    font-weight: 600;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    color: var(--text);
}
.chat-item-time {
    font-size: .7rem;
    color: var(--muted);
}
.chat-item-role {
    font-size: .725rem;
    color: var(--muted);
    text-transform: capitalize;
}
.chat-item-preview {
    font-size: .775rem;
    color: var(--text-secondary);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    margin-top: 2px;
}

.chat-main-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    display: flex;
    flex-direction: column;
    overflow: hidden;
    box-shadow: var(--shadow-sm);
}

.chat-main-header {
    padding: .85rem 1.25rem;
    border-bottom: 1px solid var(--border);
    background: #f8fafc;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: .75rem;
}

.chat-back-btn {
    display: none;
    background: #f1f5f9;
    border: 1px solid var(--border);
    padding: .35rem .65rem;
    border-radius: var(--radius-sm);
    font-size: .85rem;
    font-weight: 600;
    color: var(--text);
    text-decoration: none;
    align-items: center;
    gap: .25rem;
}

.chat-feed {
    flex: 1;
    overflow-y: auto;
    padding: 1.25rem;
    display: flex;
    flex-direction: column;
    gap: .85rem;
    background: #f8fafc;
}

.chat-bubble-wrap {
    display: flex;
    flex-direction: column;
    max-width: 75%;
}
.chat-bubble-wrap.mine {
    align-self: flex-end;
    align-items: flex-end;
}
.chat-bubble-wrap.other {
    align-self: flex-start;
    align-items: flex-start;
}

.chat-bubble {
    padding: .65rem 1rem;
    font-size: .925rem;
    line-height: 1.45;
    word-break: break-word;
}
.chat-bubble-wrap.mine .chat-bubble {
    background: var(--primary);
    color: #ffffff;
    border-radius: 16px 16px 4px 16px;
    box-shadow: 0 1px 3px rgba(0, 150, 136, 0.25);
}
.chat-bubble-wrap.other .chat-bubble {
    background: #ffffff;
    color: var(--text);
    border: 1px solid var(--border);
    border-radius: 16px 16px 16px 4px;
    box-shadow: var(--shadow-sm);
}

.chat-bubble-meta {
    font-size: .7rem;
    margin-top: 3px;
    color: var(--muted);
    padding: 0 4px;
}

.chat-input-bar {
    padding: .85rem 1rem;
    border-top: 1px solid var(--border);
    background: var(--surface);
    display: flex;
    gap: .5rem;
    align-items: center;
}
.chat-input-field {
    flex: 1;
    min-height: 42px;
    padding: .55rem .85rem;
    font-size: .925rem;
    border: 1px solid var(--border);
    border-radius: var(--radius-sm);
}

@media (max-width: 768px) {
    .chat-container {
        grid-template-columns: 1fr;
        height: calc(100vh - 195px);
        min-height: 450px;
    }
    .chat-sidebar-card {
        display: <?= $isMobileViewingChat ? 'none' : 'flex' ?>;
    }
    .chat-main-card {
        display: <?= $isMobileViewingChat ? 'flex' : 'none' ?>;
    }
    .chat-back-btn {
        display: inline-flex;
    }
    .chat-bubble-wrap {
        max-width: 88%;
    }
}
</style>

<div style="margin-bottom: 1rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: .5rem;">
    <div>
        <h1 style="font-size: 1.5rem; margin-bottom: .2rem;">💬 <?= e(__('chat_title')) ?></h1>
        <p style="color: var(--muted); font-size: .875rem;">Canal confidencial de comunicació directa entre orientadors i candidats.</p>
    </div>
</div>

<div class="chat-container">

    <!-- COLUMNA LATERAL: CONVERSACIONES -->
    <div class="chat-sidebar-card">
        <div class="chat-sidebar-header">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <strong style="font-size: .95rem;">Converses</strong>
                <span class="badge badge-info"><?= count($conversations) ?></span>
            </div>
            <input type="text" id="chatFilterInput" class="chat-search-input" aria-label="<?= e(__('chat_filter_aria')) ?>" placeholder="🔍 Cercar conversa o persona...">
        </div>

        <div class="chat-conversation-list" id="chatConversationList">
            <?php if (empty($conversations)): ?>
                <div style="text-align: center; padding: 2rem 1rem; color: var(--muted); font-size: .85rem;">
                    <div style="font-size: 2rem; margin-bottom: .5rem;">💬</div>
                    <p>Encara no tens cap conversa oberta.</p>
                    <p style="margin-top: .25rem;">Tria un contacte del desplegable a sota per començar a parlar.</p>
                </div>
            <?php else: ?>
                <?php foreach ($conversations as $c): ?>
                    <?php
                    $initial = mb_strtoupper(mb_substr($c['other_user_name'] ?? 'U', 0, 1));
                    $isActive = ((int)$c['id'] === $activeConvId);
                    ?>
                    <a href="<?= base_url('chat?conversation_id=' . (int)$c['id']) ?>"
                       class="chat-item <?= $isActive ? 'active' : '' ?>"
                       data-name="<?= e(mb_strtolower($c['other_user_name'])) ?>">
                        <div class="chat-avatar"><?= e($initial) ?></div>
                        <div class="chat-item-info">
                            <div class="chat-item-top">
                                <span class="chat-item-name"><?= e($c['other_user_name']) ?></span>
                                <?php if (!empty($c['last_message_time'])): ?>
                                    <span class="chat-item-time"><?= e(date('H:i', strtotime($c['last_message_time']))) ?></span>
                                <?php endif; ?>
                            </div>
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <span class="chat-item-role"><?= e($c['other_user_role'] ?? 'Usuari') ?></span>
                                <?php if ($c['unread_count'] > 0): ?>
                                    <span class="badge badge-danger"><?= (int)$c['unread_count'] ?></span>
                                <?php endif; ?>
                            </div>
                            <?php if (!empty($c['last_message_text'])): ?>
                                <div class="chat-item-preview"><?= e($c['last_message_text']) ?></div>
                            <?php endif; ?>
                        </div>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <div style="border-top: 1px solid var(--border); padding: .75rem 1rem; background: #f8fafc;">
            <label for="selectNewUser" style="font-size: .75rem; color: var(--muted); margin-bottom: .25rem; font-weight: 700; text-transform: uppercase;">
                + Nova conversa amb:
            </label>
            <select id="selectNewUser" data-nav-base="<?= e(base_url('chat?user_id=')) ?>" style="font-size: .85rem; padding: .4rem .6rem;">
                <option value="">— Selecciona una persona —</option>
                <?php foreach ($allUsers as $u): ?>
                    <option value="<?= (int)$u['id'] ?>">
                        <?= e($u['name']) ?> (<?= e($u['role_name']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <!-- COLUMNA PRINCIPAL: ÁREA DE CHAT -->
    <div class="chat-main-card">
        <?php if ($activeConvId > 0 && $activeOtherUser): ?>
            <?php
            $otherInitial = mb_strtoupper(mb_substr($activeOtherUser['name'] ?? 'U', 0, 1));
            ?>
            <div class="chat-main-header">
                <div style="display: flex; align-items: center; gap: .75rem;">
                    <a href="<?= base_url('chat?view=list') ?>" class="chat-back-btn" title="Tornar a converses">
                        ◀ Converses
                    </a>
                    <div class="chat-avatar" style="width: 36px; height: 36px; font-size: .85rem;"><?= e($otherInitial) ?></div>
                    <div>
                        <strong style="font-size: 1rem; color: var(--text); display: block; line-height: 1.2;"><?= e($activeOtherUser['name']) ?></strong>
                        <span style="font-size: .75rem; color: var(--muted);">
                            <?= e($activeOtherUser['role_name'] ?? 'Usuari') ?> · <?= e($activeOtherUser['email']) ?>
                        </span>
                    </div>
                </div>

                <div style="display: flex; gap: .5rem;">
                    <a href="<?= base_url('meet/room?room=tauler-chat-' . $activeConvId) ?>" target="_blank" class="button button-secondary button-sm" title="Iniciar videollamada Jitsi Meet">
                        📹 Iniciar Meet
                    </a>
                </div>
            </div>

            <!-- FEED DE MENSAJES -->
            <div class="chat-feed" id="chatMessageFeed">
                <?php if (empty($messages)): ?>
                    <div style="text-align: center; margin: auto; color: var(--muted); padding: 2rem 1rem;">
                        <div style="font-size: 2.5rem; margin-bottom: .5rem;">👋</div>
                        <h3>Inicia la conversa</h3>
                        <p style="font-size: .875rem; margin-top: .25rem;">Escriu el primer missatge a continuació.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($messages as $msg): ?>
                        <?php $isMine = ((int)$msg['sender_id'] === $userId); ?>
                        <div class="chat-bubble-wrap <?= $isMine ? 'mine' : 'other' ?>">
                            <div class="chat-bubble">
                                <?= nl2br(e($msg['message'])) ?>
                            </div>
                            <div class="chat-bubble-meta">
                                <?= e(date('H:i', strtotime($msg['created_at']))) ?> <?= $isMine ? '✓' : '' ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- BARRA DE ENTRADA -->
            <form action="<?= base_url('chat/send') ?>" method="POST" class="chat-input-bar">
                <?= csrf_field() ?>
                <input type="hidden" name="conversation_id" value="<?= (int)$activeConvId ?>">
                <input type="text" name="message" class="chat-input-field" aria-label="<?= e(__('chat_message_aria')) ?>" placeholder="Escriu un missatge..." autocomplete="off" required autofocus>
                <button type="submit" class="button" style="padding: .55rem 1.25rem;">
                    Enviar 🚀
                </button>
            </form>
        <?php else: ?>
            <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100%; color: var(--muted); padding: 2rem; text-align: center;">
                <div style="font-size: 3.5rem; margin-bottom: 1rem;">💬</div>
                <h2 style="font-size: 1.25rem; color: var(--text); margin-bottom: .5rem;">Missatgeria i Xat Directe</h2>
                <p style="max-width: 420px; font-size: .9rem; line-height: 1.5;">
                    Selecciona una conversa existent a l'esquerra o tria una persona del desplegable per iniciar una nova sessió d'orientació.
                </p>
            </div>
        <?php endif; ?>
    </div>
</div>

<script nonce="<?= csp_nonce() ?>">
document.addEventListener('DOMContentLoaded', function() {
    // Scroll automàtic al final del xat
    const feed = document.getElementById('chatMessageFeed');
    if (feed) {
        feed.scrollTop = feed.scrollHeight;
    }

    // Filtre de converses en temps real
    const filterInput = document.getElementById('chatFilterInput');
    const items = document.querySelectorAll('.chat-item');
    if (filterInput && items.length) {
        filterInput.addEventListener('input', function() {
            const val = this.value.toLowerCase().trim();
            items.forEach(function(item) {
                const name = item.getAttribute('data-name') || '';
                item.style.display = name.includes(val) ? 'flex' : 'none';
            });
        });
    }
});
</script>

<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
