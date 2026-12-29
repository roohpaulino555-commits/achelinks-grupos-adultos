<?php
// Pedido nº 400 (leva B): completa os ~200 grupos do AcheLinks
// Grupos VIP com a segunda onda da mineracao hetero. Idempotente.
declare(strict_types=1);
require __DIR__ . '/lib.php';
internal_script_guard();

if ((string)(setting_get('seed400b_done') ?? '') !== '') {
    echo "seed400b ja executado — nada a fazer.\n";
    exit;
}
[$n, $pulados] = seed_garimpados400b();
$total = (int)db()->query("SELECT COUNT(*) FROM groups_whats WHERE status='approved'")->fetchColumn();
echo "ok inseridos_agora=$n pulados=$pulados total_aprovados=$total\n";
