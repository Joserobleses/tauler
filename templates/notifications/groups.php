<?php
declare(strict_types=1);

use App\Auth;

$pageTitle = 'Grupos de Difusión y Anuncios';
require dirname(__DIR__) . '/partials/header.php';

$db = getDB();
$groups = $db->query("
    SELECT g.*, 
           (SELECT COUNT(*) FROM notification_group_members m WHERE m.group_id = g.id) AS member_count
    FROM notification_groups g
    ORDER BY g.created_at DESC
")->fetchAll(PDO::FETCH_ASSOC);

$allUsers = $db->query("SELECT u.id, u.name, u.email, r.name AS role_name FROM users u JOIN roles r ON u.role_id = r.id WHERE u.is_active = 1 ORDER BY u.name ASC")->fetchAll(PDO::FETCH_ASSOC);
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
    <div>
        <h1 style="margin-bottom: .25rem;"><?= e($pageTitle) ?></h1>
        <p style="color: var(--muted);">Envía comunicados y alertas masivas a grupos de orientadores, demandantes o mixtos.</p>
    </div>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(360px, 1fr)); gap: 1.5rem;">
    
    <!-- ENVIAR MENSAJE A GRUPO -->
    <section class="card">
        <h2 style="font-size: 1.15rem; margin-top: 0; margin-bottom: 1rem;">📢 Enviar Comunicado Masivo</h2>
        
        <?php if (empty($groups)): ?>
            <p style="color: var(--muted); font-size: .9rem;">Primero debes crear un grupo de difusión abajo.</p>
        <?php else: ?>
            <form action="<?= base_url('notifications/groups/send') ?>" method="post">
                <?= csrf_field() ?>
                
                <div class="form-group">
                    <label for="group_id">Seleccionar Grupo de Destino *</label>
                    <select id="group_id" name="group_id" required>
                        <?php foreach ($groups as $g): ?>
                            <option value="<?= $g['id'] ?>">
                                <?= e($g['name']) ?> (<?= $g['member_count'] ?> miembros · <?= e($g['group_type']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="title">Asunto del Comunicado *</label>
                    <input type="text" id="title" name="title" placeholder="Ej. Convocatoria de taller de entrevistas grupales" required>
                </div>

                <div class="form-group">
                    <label for="message">Mensaje *</label>
                    <textarea id="message" name="message" rows="4" placeholder="Escribe el contenido del anuncio que recibirán todos los integrantes..." required></textarea>
                </div>

                <button type="submit" class="button">📢 Enviar Notificación al Grupo</button>
            </form>
        <?php endif; ?>
    </section>

    <!-- CREAR NUEVO GRUPO -->
    <section class="card">
        <h2 style="font-size: 1.15rem; margin-top: 0; margin-bottom: 1rem;">👥 Crear Grupo de Difusión</h2>
        
        <form action="<?= base_url('notifications/groups/store') ?>" method="post">
            <?= csrf_field() ?>
            
            <div class="form-group">
                <label for="name">Nombre del Grupo *</label>
                <input type="text" id="name" name="name" placeholder="Ej. Candidatos Sector TIC 2026" required>
            </div>

            <div class="form-group">
                <label for="group_type">Tipo de Grupo</label>
                <select id="group_type" name="group_type">
                    <option value="candidatos">Solo Candidatos</option>
                    <option value="admins">Solo Orientadores / Admins</option>
                    <option value="mixed" selected>Mixto (Orientadores y Candidatos)</option>
                </select>
            </div>

            <div class="form-group">
                <label for="description">Descripción / Propósito</label>
                <input type="text" id="description" name="description" placeholder="Ej. Seguimiento de vacantes tecnológicas">
            </div>

            <div class="form-group">
                <label>Seleccionar Miembros Iniciales</label>
                <div style="max-height: 160px; overflow-y: auto; border: 1px solid var(--border); border-radius: var(--radius); padding: .5rem; background: #fafbfc;">
                    <?php foreach ($allUsers as $u): ?>
                        <label style="display: flex; align-items: center; gap: .5rem; font-weight: normal; font-size: .85rem; margin-bottom: .3rem; cursor: pointer;">
                            <input type="checkbox" name="members[]" value="<?= $u['id'] ?>">
                            <?= e($u['name']) ?> (<?= e($u['role_name']) ?>)
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <button type="submit" class="button">+ Crear Grupo</button>
        </form>
    </section>
</div>

<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
