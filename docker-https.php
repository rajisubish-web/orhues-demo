<?php
// Vercel terminates TLS in front of the container; tell Laravel the request was HTTPS
// so asset()/url() don't generate http:// links (mixed content).
if (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https') {
    $_SERVER['HTTPS'] = 'on';
    $_SERVER['SERVER_PORT'] = 443;
}
