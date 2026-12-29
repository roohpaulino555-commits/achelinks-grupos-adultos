<?php
// Pedido nº 400 (leva E): fecha a mineracao dos ~200. Idempotente.
declare(strict_types=1);
require __DIR__ . '/lib.php';
internal_script_guard();

if ((string)(setting_get('seed400e_done') ?? '') !== '') {
    echo "seed400e ja executado — nada a fazer.\n";
    exit;
}
[$n, $pulados] = seed_garimpados400e();
$total = (int)db()->query("SELECT COUNT(*) FROM groups_whats WHERE status='approved'")->fetchColumn();
echo "ok inseridos_agora=$n pulados=$pulados total_aprovados=$total\n";
