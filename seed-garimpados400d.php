<?php
// Pedido nº 400 (leva D): Telegram final dos ~200. Idempotente.
declare(strict_types=1);
require __DIR__ . '/lib.php';
internal_script_guard();

if ((string)(setting_get('seed400d_done') ?? '') !== '') {
    echo "seed400d ja executado — nada a fazer.\n";
    exit;
}
[$n, $pulados] = seed_garimpados400d();
$total = (int)db()->query("SELECT COUNT(*) FROM groups_whats WHERE status='approved'")->fetchColumn();
echo "ok inseridos_agora=$n pulados=$pulados total_aprovados=$total\n";
