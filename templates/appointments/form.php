<?php
declare(strict_types=1);

$pageTitle = isset($app) && $app ? __('agenda_edit') : __('agenda_new');
require dirname(__DIR__) . '/partials/header.php';

$isEdit = isset($app) && $app;
$action = $isEdit ? base_url('appointments/update?id=' . (int)$app['id']) : base_url('appointments/store');
$zones = option_rows('appointment_zone', true);
$defaultDate = $_GET['date'] ?? date('Y-m-d');
$lat = $app['latitude'] ?? null;
$lng = $app['longitude'] ?? null;
$hasCoords = ($lat !== null && $lng !== null && $lat != 0 && $lng != 0);
?>

<div style="max-width: 960px; margin: 0 auto;">
    <div style="margin-bottom: 1.5rem;">
        <h1><?= e($pageTitle) ?></h1>
        <p style="color: var(--muted); font-size: .9375rem; margin-top: .25rem;">
            Programa entrevistas, tutorías de orientación o reuniones virtuales con geolocalización y sala interactiva.
        </p>
    </div>

    <form action="<?= e($action) ?>" method="POST">
        <?= csrf_field() ?>
        
        <div class="card" style="margin-bottom: 1.5rem;">
            <h2 style="font-size: 1.15rem; margin-bottom: 1rem; color: var(--primary);">📋 Información Principal</h2>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.25rem;">
                <div style="grid-column: 1 / -1;">
                    <label for="title"><?= e(__('agenda_title_field')) ?> *</label>
                    <input type="text" id="title" name="title" value="<?= e($app['title'] ?? '') ?>" placeholder="Ej: Entrevista técnica / Sesión de revisión de CV" required>
                </div>

                <div>
                    <label for="appointment_date"><?= e(__('agenda_date')) ?> *</label>
                    <input type="date" id="appointment_date" name="appointment_date" value="<?= e($app['appointment_date'] ?? $defaultDate) ?>" required>
                </div>

                <div>
                    <label for="appointment_time"><?= e(__('agenda_time')) ?></label>
                    <input type="time" id="appointment_time" name="appointment_time" value="<?= e($app['appointment_time'] ?? '') ?>">
                </div>

                <div>
                    <label for="duration_minutes"><?= e(__('agenda_duration')) ?></label>
                    <input type="number" id="duration_minutes" name="duration_minutes" min="5" step="5" value="<?= e((string)($app['duration_minutes'] ?? 60)) ?>">
                </div>

                <div>
                    <label for="zone"><?= e(__('agenda_zone')) ?></label>
                    <select id="zone" name="zone">
                        <option value="">— Seleccionar zona —</option>
                        <?= select_options('appointment_zone', $app['zone'] ?? '') ?>
                    </select>
                </div>

                <div style="grid-column: 1 / -1;">
                    <label for="related"><?= e(__('agenda_related')) ?></label>
                    <select id="related" name="related_type_id">
                        <option value="">— <?= e(__('agenda_related_none')) ?> —</option>
                        <?php foreach ($relatedOptions as $opt): ?>
                            <?php
                            $val = $opt['type'] . ':' . $opt['id'];
                            $sel = ($isEdit && ($app['related_type'] ?? '') === $opt['type'] && (int)($app['related_id'] ?? 0) === $opt['id']);
                            ?>
                            <option value="<?= e($val) ?>" <?= $sel ? 'selected' : '' ?>><?= e($opt['label']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>

        <!-- SECCIÓN UBICACIÓN Y MAPA INTERACTIVO -->
        <div class="card" style="margin-bottom: 1.5rem;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; flex-wrap: wrap; gap: .5rem;">
                <h2 style="font-size: 1.15rem; color: #0284c7; margin: 0;">📍 Ubicación Presencial y Mapa (OpenStreetMap)</h2>
                <button type="button" id="btn-geolocate" class="button button-secondary button-sm">
                    🎯 Localizar mi posición actual
                </button>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 1rem; margin-bottom: 1rem;">
                <div style="grid-column: 1 / -1;">
                    <label for="location"><?= e(__('agenda_location')) ?></label>
                    <input type="text" id="location" name="location" value="<?= e($app['location'] ?? '') ?>" placeholder="Ej: Carrer Major 12, 08001 Barcelona">
                </div>

                <div>
                    <label for="latitude">Latitud</label>
                    <input type="text" id="latitude" name="latitude" value="<?= e((string)($lat ?? '')) ?>" placeholder="41.3879" step="any">
                </div>

                <div>
                    <label for="longitude">Longitud</label>
                    <input type="text" id="longitude" name="longitude" value="<?= e((string)($lng ?? '')) ?>" placeholder="2.1699" step="any">
                </div>
            </div>

            <!-- Contenedor del Mapa Leaflet -->
            <p style="font-size: .8125rem; color: var(--muted); margin-bottom: .5rem;">
                💡 <em>Haz clic en cualquier punto del mapa para posicionar el marcador o arrástralo para fijar las coordenadas exactas.</em>
            </p>
            <div id="appointment-map" style="height: 320px; width: 100%; border-radius: var(--radius); border: 1px solid var(--border); z-index: 10;"></div>
        </div>

        <!-- SECCIÓN VIDEOLLAMADA / MEET -->
        <div class="card" style="margin-bottom: 1.5rem;">
            <h2 style="font-size: 1.15rem; color: #7c3aed; margin-bottom: 1rem;">📹 Videollamada y Sala Virtual Meet</h2>

            <div style="display: grid; grid-template-columns: 1fr; gap: 1rem;">
                <div>
                    <label for="meeting_url"><?= e(__('agenda_meeting_url')) ?></label>
                    <input type="url" id="meeting_url" name="meeting_url" value="<?= e($app['meeting_url'] ?? '') ?>" placeholder="https://meet.google.com/xyz-abcd-efg o enlace Teams/Zoom">
                </div>

                <div style="background: #f8fafc; padding: 1rem; border-radius: var(--radius); border: 1px solid var(--border);">
                    <div style="display: flex; flex-direction: column; gap: .75rem;">
                        <label style="display: flex; align-items: center; gap: .5rem; font-weight: 600; cursor: pointer; margin: 0;">
                            <input type="checkbox" name="generate_meet" value="1" style="width: auto;" <?= !empty($app['meeting_room_id']) ? 'checked' : '' ?>>
                            <span>Habilitar Sala Integrada Jitsi Meet para esta cita</span>
                        </label>

                        <div style="margin-left: 1.75rem;">
                            <label for="meeting_room_id" style="font-size: .875rem; color: var(--muted);">Código identificador de la sala (opcional, se autogenera si se deja vacío):</label>
                            <input type="text" id="meeting_room_id" name="meeting_room_id" value="<?= e($app['meeting_room_id'] ?? '') ?>" placeholder="tauler-sala-ejemplo" style="max-width: 340px; margin-top: .25rem;">
                        </div>

                        <label style="display: flex; align-items: center; gap: .5rem; font-size: .9375rem; cursor: pointer; margin-left: 1.75rem;">
                            <input type="checkbox" name="has_whiteboard" value="1" style="width: auto;" <?= !empty($app['has_whiteboard']) ? 'checked' : '' ?>>
                            <span>Activar Pizarra Digital Colaborativa durante la sesión</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <!-- SECCIÓN NOTAS -->
        <div class="card" style="margin-bottom: 1.5rem;">
            <h2 style="font-size: 1.15rem; margin-bottom: 1rem;">📝 <?= e(__('agenda_notes')) ?></h2>
            <textarea id="notes" name="notes" rows="4" aria-label="<?= e(__('agenda_notes')) ?>" placeholder="Detalles de la cita, personas que asistirán, preparación previa..."><?= e($app['notes'] ?? '') ?></textarea>
        </div>

        <div style="display: flex; gap: .75rem; align-items: center; margin-bottom: 2rem;">
            <button type="submit" class="button" style="padding: .75rem 1.75rem; font-size: 1rem;">
                💾 <?= e(__('agenda_save')) ?>
            </button>
            <a href="<?= base_url('calendar') ?>" class="button button-secondary">
                <?= e(__('agenda_back')) ?>
            </a>
        </div>
    </form>
</div>

<!-- SCRIPT DEL MAPA LEAFLET Y FORMULARIO -->
<script src="<?= e(base_url('assets/vendor/leaflet/1.9.4/leaflet.js')) ?>"></script>
<script nonce="<?= csp_nonce() ?>">
document.addEventListener('DOMContentLoaded', function() {
    const latInput = document.getElementById('latitude');
    const lngInput = document.getElementById('longitude');
    const locInput = document.getElementById('location');

    // Default coords (Barcelona / Catalonia center or existing)
    const initialLat = parseFloat(latInput.value) || 41.3879;
    const initialLng = parseFloat(lngInput.value) || 2.1699;
    const hasInitialCoords = (latInput.value && lngInput.value);

    const map = L.map('appointment-map').setView([initialLat, initialLng], hasInitialCoords ? 15 : 12);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);

    let marker = null;

    if (hasInitialCoords) {
        marker = L.marker([initialLat, initialLng], { draggable: true }).addTo(map);
        bindMarkerEvents(marker);
    }

    function setCoordinates(lat, lng, shouldReverseGeocode = false) {
        latInput.value = lat.toFixed(6);
        lngInput.value = lng.toFixed(6);

        if (!marker) {
            marker = L.marker([lat, lng], { draggable: true }).addTo(map);
            bindMarkerEvents(marker);
        } else {
            marker.setLatLng([lat, lng]);
        }

        if (shouldReverseGeocode && !locInput.value) {
            // Optional reverse geocoding via Nominatim
            fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
                .then(res => res.json())
                .then(data => {
                    if (data && data.display_name && !locInput.value) {
                        locInput.value = data.display_name;
                    }
                })
                .catch(() => {});
        }
    }

    function bindMarkerEvents(m) {
        m.on('dragend', function(e) {
            const pos = e.target.getLatLng();
            setCoordinates(pos.lat, pos.lng, false);
        });
    }

    map.on('click', function(e) {
        setCoordinates(e.latlng.lat, e.latlng.lng, true);
    });

    // Geolocalización del navegador
    const btnGeo = document.getElementById('btn-geolocate');
    if (btnGeo && navigator.geolocation) {
        btnGeo.addEventListener('click', function() {
            btnGeo.textContent = '⌛ Obteniendo ubicación...';
            navigator.geolocation.getCurrentPosition(
                function(pos) {
                    const lat = pos.coords.latitude;
                    const lng = pos.coords.longitude;
                    map.setView([lat, lng], 16);
                    setCoordinates(lat, lng, true);
                    btnGeo.textContent = '🎯 Localizar mi posición actual';
                },
                function(err) {
                    alert('No se pudo obtener la ubicación: ' + err.message);
                    btnGeo.textContent = '🎯 Localizar mi posición actual';
                },
                { enableHighAccuracy: true, timeout: 8000 }
            );
        });
    }

    // Actualizar hidden fields de related_type y related_id
    document.querySelector('form').addEventListener('submit', function (e) {
        const sel = document.getElementById('related');
        if (sel.value && sel.value.includes(':')) {
            const [t, id] = sel.value.split(':');
            const inputT = document.createElement('input');
            inputT.type = 'hidden'; inputT.name = 'related_type'; inputT.value = t;
            const inputI = document.createElement('input');
            inputI.type = 'hidden'; inputI.name = 'related_id'; inputI.value = id;
            this.appendChild(inputT); this.appendChild(inputI);
        }
    });
});
</script>

<?php require dirname(__DIR__) . '/partials/footer.php'; ?>