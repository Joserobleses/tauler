<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/config/app.php';
send_security_headers();
init_session();
\App\I18n::init();
$uri = current_path();
\App\Router::dispatch($uri);