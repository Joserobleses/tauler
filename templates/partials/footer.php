<?php
declare(strict_types=1);

use App\Auth;
use App\NotificationService;
use App\ChatService;

$user = Auth::user();
$userId = $user ? (int)$user['id'] : 0;
$unreadChat = $userId ? ChatService::getUnreadCount($userId) : 0;
$currentPath = current_path();
?>
        </main>
    </div>

    <!-- Barra de Navegación Inferior para Móviles -->
    <nav class="mobile-bottom-nav" aria-label="<?= e(__('nav_main_aria')) ?>">
        <a href="<?= base_url('dashboard') ?>" class="bottom-nav-item <?= in_array($currentPath, ['', 'dashboard'], true) ? 'active' : '' ?>">
            <span class="icon" aria-hidden="true"><?= app_icon('home') ?></span>
            <span><?= e(__('bottom_home')) ?></span>
        </a>
        <a href="<?= base_url('jobs') ?>" class="bottom-nav-item <?= str_starts_with($currentPath, 'jobs') ? 'active' : '' ?>">
            <span class="icon" aria-hidden="true"><?= app_icon('briefcase') ?></span>
            <span><?= e(__('bottom_jobs')) ?></span>
        </a>
        <a href="<?= base_url('calendar') ?>" class="bottom-nav-item <?= str_starts_with($currentPath, 'calendar') || str_starts_with($currentPath, 'appointments') ? 'active' : '' ?>">
            <span class="icon" aria-hidden="true"><?= app_icon('calendar') ?></span>
            <span><?= e(__('bottom_calendar')) ?></span>
        </a>
        <a href="<?= base_url('chat') ?>" class="bottom-nav-item <?= str_starts_with($currentPath, 'chat') ? 'active' : '' ?>">
            <span class="icon" aria-hidden="true"><?= app_icon('message') ?></span>
            <span><?= e(__('bottom_chat')) ?></span>
            <?php if ($unreadChat > 0): ?>
                <span class="nav-badge"><?= $unreadChat ?></span>
            <?php endif; ?>
        </a>
        <button type="button" class="bottom-nav-item" id="bottomNavMenuBtn" aria-label="<?= e(__('bottom_more_aria')) ?>">
            <span class="icon" aria-hidden="true"><?= app_icon('menu') ?></span>
            <span><?= e(__('bottom_more')) ?></span>
        </button>
    </nav>

    <!-- Leaflet JS autoalojado para mapas interactivos -->
    <script src="<?= e(base_url('assets/vendor/leaflet/1.9.4/leaflet.js')) ?>"></script>

    <script nonce="<?= csp_nonce() ?>">
    document.addEventListener('DOMContentLoaded', function () {
        // Toggle Menú Móvil Sidebar & Drawer
        const toggleBtn = document.getElementById('mobileMenuToggle');
        const bottomNavMenuBtn = document.getElementById('bottomNavMenuBtn');
        const sidebar = document.getElementById('mainSidebar');
        const backdrop = document.getElementById('sidebarBackdrop');

        function openMobileMenu() {
            if (!sidebar) return;
            sidebar.classList.add('open');
            if (backdrop) backdrop.classList.add('open');
            if (toggleBtn) {
                toggleBtn.setAttribute('aria-expanded', 'true');
                toggleBtn.innerHTML = toggleBtn.dataset.iconClose || toggleBtn.innerHTML;
            }
        }

        function closeMobileMenu() {
            if (!sidebar) return;
            sidebar.classList.remove('open');
            if (backdrop) backdrop.classList.remove('open');
            if (toggleBtn) {
                toggleBtn.setAttribute('aria-expanded', 'false');
                toggleBtn.innerHTML = toggleBtn.dataset.iconOpen || toggleBtn.innerHTML;
            }
        }

        function toggleMobileMenu(e) {
            if (e) e.stopPropagation();
            if (sidebar && sidebar.classList.contains('open')) {
                closeMobileMenu();
            } else {
                openMobileMenu();
            }
        }

        if (toggleBtn) toggleBtn.addEventListener('click', toggleMobileMenu);
        if (bottomNavMenuBtn) bottomNavMenuBtn.addEventListener('click', toggleMobileMenu);
        if (backdrop) backdrop.addEventListener('click', closeMobileMenu);

        // Auto-cerrar menú al hacer clic en un enlace del menú
        if (sidebar) {
            sidebar.querySelectorAll('a').forEach(function(link) {
                link.addEventListener('click', function() {
                    if (window.innerWidth <= 768) {
                        closeMobileMenu();
                    }
                });
            });
        }

        // Cerrar menú al redimensionar a pantalla grande
        window.addEventListener('resize', function() {
            if (window.innerWidth > 768 && sidebar && sidebar.classList.contains('open')) {
                closeMobileMenu();
            }
        });

        // Dropdown Click handling y teclado (patrón disclosure accesible)
        const quickActionsDropdown = document.getElementById('quickActionsDropdown');
        const quickActionsBtn = document.getElementById('quickActionsBtn');
        const quickActionsMenu = document.getElementById('quickActionsMenu');
        if (quickActionsBtn && quickActionsDropdown) {
            const closeQuickActions = function (returnFocus) {
                quickActionsDropdown.classList.remove('open');
                quickActionsBtn.setAttribute('aria-expanded', 'false');
                if (returnFocus) quickActionsBtn.focus();
            };
            const openQuickActions = function (focusFirst) {
                quickActionsDropdown.classList.add('open');
                quickActionsBtn.setAttribute('aria-expanded', 'true');
                if (focusFirst && quickActionsMenu) {
                    const first = quickActionsMenu.querySelector('a, button');
                    if (first) first.focus();
                }
            };

            quickActionsBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                if (quickActionsDropdown.classList.contains('open')) {
                    closeQuickActions(false);
                } else {
                    openQuickActions(false);
                }
            });

            quickActionsBtn.addEventListener('keydown', function (e) {
                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    openQuickActions(true);
                } else if (e.key === 'Escape') {
                    closeQuickActions(true);
                }
            });

            if (quickActionsMenu) {
                quickActionsMenu.addEventListener('keydown', function (e) {
                    const items = Array.from(quickActionsMenu.querySelectorAll('a, button'));
                    if (!items.length) return;
                    const idx = items.indexOf(document.activeElement);
                    if (e.key === 'ArrowDown') {
                        e.preventDefault();
                        items[(idx + 1) % items.length].focus();
                    } else if (e.key === 'ArrowUp') {
                        e.preventDefault();
                        items[(idx - 1 + items.length) % items.length].focus();
                    } else if (e.key === 'Home') {
                        e.preventDefault();
                        items[0].focus();
                    } else if (e.key === 'End') {
                        e.preventDefault();
                        items[items.length - 1].focus();
                    } else if (e.key === 'Escape') {
                        e.preventDefault();
                        closeQuickActions(true);
                    } else if (e.key === 'Tab') {
                        closeQuickActions(false);
                    }
                });
            }

            quickActionsDropdown.addEventListener('focusout', function (e) {
                if (!quickActionsDropdown.contains(e.relatedTarget)) {
                    closeQuickActions(false);
                }
            });

            document.addEventListener('click', function (e) {
                const el = e.target instanceof Element ? e.target : null;
                if (!quickActionsDropdown.contains(el)) {
                    closeQuickActions(false);
                }
            });
        }

        // ---------- Utilidades CSP: sustitutos de manejadores inline ----------
        // Confirmación antes de enviar formularios con data-confirm.
        document.addEventListener('submit', function (e) {
            const form = e.target;
            if (!(form instanceof HTMLFormElement)) return;
            const message = form.getAttribute('data-confirm');
            if (message && !window.confirm(message)) {
                e.preventDefault();
                e.stopImmediatePropagation();
            }
        }, true);

        // Autoenvío de selects con data-autosubmit.
        document.querySelectorAll('select[data-autosubmit]').forEach(function (select) {
            select.addEventListener('change', function () {
                if (!select.form) return;
                if (typeof select.form.requestSubmit === 'function') {
                    select.form.requestSubmit();
                } else {
                    select.form.submit();
                }
            });
        });

        // Navegación al cambiar un select con data-nav-base.
        document.querySelectorAll('select[data-nav-base]').forEach(function (select) {
            select.addEventListener('change', function () {
                if (select.value) {
                    window.location.href = select.getAttribute('data-nav-base') + encodeURIComponent(select.value);
                }
            });
        });

        // Acciones delegadas: mostrar/ocultar contraseña, imprimir, calendario.
        document.addEventListener('click', function (e) {
            const el = e.target instanceof Element ? e.target : null;
            if (!el) return;

            const togglePwd = el.closest('[data-toggle-pwd]');
            if (togglePwd) {
                const target = document.getElementById(togglePwd.getAttribute('data-toggle-pwd'));
                if (target) {
                    const real = togglePwd.getAttribute('data-password') || '';
                    const visible = target.getAttribute('data-visible') === '1';
                    target.textContent = visible ? '••••••••' : real;
                    target.setAttribute('data-visible', visible ? '0' : '1');
                    togglePwd.setAttribute('aria-pressed', visible ? 'false' : 'true');
                }
                return;
            }

            const printBtn = el.closest('[data-print]');
            if (printBtn) {
                e.preventDefault();
                window.print();
                return;
            }

            if (el.closest('a, button')) return;
            const dayCell = el.closest('[data-calendar-day]');
            if (dayCell && typeof window.selectCalendarDay === 'function') {
                window.selectCalendarDay(dayCell.getAttribute('data-calendar-day'));
            }
        });

        // Calendario operable con teclado (Enter / Espacio sobre un día).
        document.addEventListener('keydown', function (e) {
            if (e.key !== 'Enter' && e.key !== ' ') return;
            const el = e.target instanceof Element ? e.target : null;
            if (!el || el.closest('a, button')) return;
            const dayCell = el.closest('[data-calendar-day]');
            if (!dayCell) return;
            e.preventDefault();
            if (typeof window.selectCalendarDay === 'function') {
                window.selectCalendarDay(dayCell.getAttribute('data-calendar-day'));
            }
        });

        // Drag and drop dropzone
        document.querySelectorAll('.dropzone').forEach(function (zone) {
            const input = zone.querySelector('input[type="file"]');
            const filenameBox = zone.querySelector('.dropzone-filename');
            if (!input) return;

            ['dragenter', 'dragover'].forEach(function (evt) {
                zone.addEventListener(evt, function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    zone.classList.add('dragover');
                });
            });
            ['dragleave', 'drop'].forEach(function (evt) {
                zone.addEventListener(evt, function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    zone.classList.remove('dragover');
                });
            });
            zone.addEventListener('drop', function (e) {
                if (e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files.length) {
                    input.files = e.dataTransfer.files;
                    input.dispatchEvent(new Event('change'));
                }
            });
            input.addEventListener('change', function () {
                if (input.files && input.files[0]) {
                    if (filenameBox) {
                        filenameBox.textContent = input.files[0].name;
                        filenameBox.classList.add('has-file');
                    }
                } else if (filenameBox) {
                    filenameBox.classList.remove('has-file');
                    filenameBox.textContent = '';
                }
            });
        });
    });

    // Modal de previsualización universal
    (function() {
        const modal = document.createElement('div');
        modal.className = 'preview-modal';
        modal.id = 'previewModal';
        modal.setAttribute('role', 'dialog');
        modal.setAttribute('aria-modal', 'true');
        modal.innerHTML = `
            <div class="preview-content">
                <div class="preview-header">
                    <div class="preview-title" id="previewTitle" style="font-weight: 700;"></div>
                    <div class="preview-actions">
                        <a href="#" id="previewDownload" class="button button-sm" target="_blank" rel="noopener"><?= e(__('preview_download')) ?></a>
                        <button type="button" class="preview-close" id="previewClose" aria-label="<?= e(__('preview_close')) ?>" style="background:none; border:none; font-size:1.5rem; cursor:pointer; padding:0 .5rem;">&times;</button>
                    </div>
                </div>
                <div class="preview-body" id="previewBody"></div>
            </div>
        `;
        document.body.appendChild(modal);

        const titleEl = document.getElementById('previewTitle');
        const bodyEl = document.getElementById('previewBody');
        const downloadEl = document.getElementById('previewDownload');
        const closeBtn = document.getElementById('previewClose');

        function closeModal() {
            modal.classList.remove('open');
            bodyEl.innerHTML = '';
        }

        closeBtn.addEventListener('click', closeModal);
        modal.addEventListener('click', function(e) {
            if (e.target === modal) closeModal();
        });
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && modal.classList.contains('open')) {
                closeModal();
            }
        });

        // Event listener delegado para enlaces con data-preview
        document.addEventListener('click', function(e) {
            const trigger = e.target.closest('[data-preview]');
            if (!trigger) return;
            e.preventDefault();

            const url = trigger.getAttribute('data-preview');
            const name = trigger.getAttribute('data-name') || <?= json_encode(__('preview_file'), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
            const ext = (trigger.getAttribute('data-ext') || '').toLowerCase();
            const downloadUrl = trigger.getAttribute('data-download') || url;

            titleEl.textContent = name;
            downloadEl.href = downloadUrl;
            bodyEl.innerHTML = '<div style="color:var(--muted); text-align:center;">' + <?= json_encode(__('preview_loading'), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?> + '</div>';
            modal.classList.add('open');

            if (['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp', 'svg'].includes(ext)) {
                bodyEl.innerHTML = `<img src="${url}" alt="${name}">`;
            } else if (ext === 'pdf') {
                bodyEl.innerHTML = `<iframe src="${url}" title="${name}"></iframe>`;
            } else {
                bodyEl.innerHTML = `
                    <div style="text-align:center; color:var(--muted); padding:2rem;">
                        <p style="font-size:1.05rem; margin-bottom:1rem;">${<?= json_encode(__('preview_unsupported'), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>.replace('{{ext}}', ext)}</p>
                        <a href="${downloadUrl}" class="button" target="_blank" rel="noopener">${<?= json_encode(__('preview_download_named'), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>.replace('{{name}}', name)}</a>
                    </div>
                `;
            }
        });
    })();
    </script>
</body>
</html>