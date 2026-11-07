<?php
declare(strict_types=1);

// Endereços conferidos em 03/11/2026. A TV publicada no site antigo retornou 404.
return [
    'tv_url' => getenv('TV_STREAM_URL') ?: '',
    'radio_url' => 'https://centova2.svdns.com.br:20082/stream',
    'radio_site' => 'https://fontefm.com/',
    'news_site' => 'https://redefontenews.com.br/',
    'commercial_whatsapp' => getenv('COMMERCIAL_WHATSAPP') ?: '',
];
