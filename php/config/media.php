<?php
declare(strict_types=1);

// Transmissão da TV fornecida pelo usuário e validada por HTTP 200.
// TV_STREAM_URL continua disponível para alterações futuras do provedor.
return [
    'tv_url' => getenv('TV_STREAM_URL') ?: 'https://59fb88a1b1108.streamlock.net/fonte/_definst_/fontetv/chunklist_w1224511652.m3u8',
    'radio_url' => 'https://centova2.svdns.com.br:20082/stream',
    'radio_site' => 'https://fontefm.com/',
    'news_site' => 'https://redefontenews.com.br/',
    'commercial_whatsapp' => getenv('COMMERCIAL_WHATSAPP') ?: '',
];
