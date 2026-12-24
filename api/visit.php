<?php
// Drivrr Group — GDPR-friendly total visit counter.
// POST only (POST bypasses the Cloudways Varnish cache). No cookies, no IP addresses,
// no user agents stored: a single integer total in includes/data/visits.php, updated under flock().
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('X-Content-Type-Options: nosniff');
header('X-Robots-Tag: noindex, nofollow');

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    echo json_encode(['ok' => false]);
    exit;
}

// Only accept requests from our own pages.
$origin = (string)($_SERVER['HTTP_ORIGIN'] ?? '');
if ($origin !== '' && !preg_match('#^https://(www\.)?drivrrgroup\.com$#i', $origin)) {
    http_response_code(403);
    echo json_encode(['ok' => false]);
    exit;
}

$ua = strtolower((string)($_SERVER['HTTP_USER_AGENT'] ?? ''));
$isBot = $ua === '' || (bool)preg_match('/bot|crawl|spider|slurp|bingpreview|facebookexternalhit|embedly|preview|monitor|uptime|curl|wget|python|httpclient|headless|lighthouse|pagespeed|pingdom|scrapy|phantom|go-http|java\/|libwww|axios|node-fetch/i', $ua);

$dir = dirname(__DIR__) . '/includes/data';
$file = $dir . '/visits.php';
$prefix = "<?php http_response_code(404); exit; ?>\n";

if (!is_dir($dir)) { @mkdir($dir, 0755, true); }

$total = 0;
$fh = @fopen($file, 'c+');
if ($fh !== false) {
    if (flock($fh, LOCK_EX)) {
        $raw = stream_get_contents($fh);
        if (is_string($raw) && preg_match('/\?>\s*(\d+)/', $raw, $m)) {
            $total = (int)$m[1];
        }
        if (!$isBot) {
            $total++;
            ftruncate($fh, 0);
            rewind($fh);
            fwrite($fh, $prefix . $total . "\n");
            fflush($fh);
        }
        flock($fh, LOCK_UN);
    }
    fclose($fh);
}

echo json_encode(['ok' => true, 'total' => $total, 'counted' => !$isBot]);
