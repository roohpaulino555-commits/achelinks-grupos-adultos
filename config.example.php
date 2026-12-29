<?php
// Copie para config.php no servidor e preencha. Veja README.md.
return [
    'site_url' => 'https://gruposadultos.achelinks.com.br',
    'db_host' => '',
    'db_name' => '',
    'db_user' => '',
    'db_pass' => '',
    'mp_access_token' => '',
    'admin_email' => '',
    'cron_key' => '', // pedido nº 35: chave p/ rodar cron.php/seeds pela web (via CLI nao precisa). Pedido nº 249: a MESMA chave protege signup-watch.php, a fila do vigia de novos inscritos que a Central consome (pending/ack).
    // Pedido nº 66: envio de e-mail (redefinicao de senha da conta e do admin).
    // Crie a caixa no-reply@gruposadultos.achelinks.com.br no hPanel (E-mails) — a Hostinger
    // publica MX/SPF/DKIM do dominio — ative o DKIM e preencha o SMTP abaixo
    // com a senha DESSA caixa (a senha fica so aqui, nunca no GitHub).
    'mail_from' => 'no-reply@gruposadultos.achelinks.com.br',
    'mail_from_name' => 'AcheLinks Grupos Adultos',
    'mail_smtp_host' => 'smtp.hostinger.com',
    'mail_smtp_port' => 465,
    'mail_smtp_secure' => 'ssl', // ssl (465) ou tls (587)
    'mail_smtp_user' => 'no-reply@gruposadultos.achelinks.com.br',
    'mail_smtp_pass' => '',
];
