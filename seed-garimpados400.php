<?php
// Pedido nº 400: popula o AcheLinks Grupos VIP com a leva HETERO
// garimpada (87 WhatsApp + 103 Telegram) pra fechar ~200 grupos.
// Rode UMA vez apos o deploy: php seed-garimpados400.php (CLI) ou
// abra no navegador com a chave. A home tambem dispara o seed uma
// vez (maybe_seed_garimpados400). Idempotente: o seed barra
// duplicado de link e convite que falhar na revalidacao; sem foto
// real, o grupo nao entra.
declare(strict_types=1);
require __DIR__ . '/lib.php';
internal_script_guard(); // pedido nº 35: seed nao fica aberto na web

if ((string)(setting_get('seed_garimpados400_done') ?? '') !== '') {
    echo "seed400 ja executado — nada a fazer.\n";
    exit;
}
[$n, $pulados] = seed_garimpados400();
setting_set('seed_garimpados400_done', date('Y-m-d H:i:s'));
$total = (int)db()->query("SELECT COUNT(*) FROM groups_whats WHERE status='approved'")->fetchColumn();
echo "ok inseridos_agora=$n pulados=$pulados total_aprovados=$total\n";
