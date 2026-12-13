<?php
declare(strict_types=1);
 
$userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
$mobileHint = $_SERVER['HTTP_SEC_CH_UA_MOBILE'] ?? '';
 
$mobilePattern = '/Android|iPhone|iPad|iPod|Mobile|Windows Phone|IEMobile|BlackBerry|BB10|Opera Mini|webOS|Fennec|Tablet|Silk|Kindle/i';
 
$isMobile = $mobileHint === '?1'
|| ($userAgent !== '' && preg_match($mobilePattern, $userAgent) === 1);
 
header('Vary: User-Agent, Sec-CH-UA-Mobile', false);
header('Cache-Control: no-store, max-age=0');
header('Location: ' . ($isMobile ? 'mobile.html' : 'computer.html'), true, 302);
exit;