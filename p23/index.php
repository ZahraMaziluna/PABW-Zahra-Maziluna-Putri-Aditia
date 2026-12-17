<?php
require_once __DIR__ . '/config.php';
echo htmlspecialchars($env['APP_NAME'] ?? 'Aplikasi', ENT_QUOTES, 'UTF-8');
