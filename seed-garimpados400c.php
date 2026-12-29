<?php
// Pedido nº 400 (leva C): reta final dos ~200 grupos. Idempotente.
declare(strict_types=1);
require __DIR__ . '/lib.php';
internal_script_guard();

if ((string)(setting_get('seed400c_done') ?? '') !== '') {
    echo "seed400c ja executado — nada a fazer.\n";
    exit;
}
[$n, $pulados] = seed_garimpados400c();
$total = (int)db()->query("SELECT COUNT(*) FROM groups_whats WHERE status='approved'")->fetchColumn();
echo "ok inseridos_agora=$n pulados=$pulados total_aprovados=$total\n";
