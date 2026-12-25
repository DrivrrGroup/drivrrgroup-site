<?php
if (!headers_sent()) {
  $dgHost = strtolower(preg_replace('/:\d+$/', '', (string) ($_SERVER['HTTP_HOST'] ?? '')));
  if ($dgHost === 'www.drivrrgroup.com' && in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', ['GET', 'HEAD'], true)) {
    header('Location: https://drivrrgroup.com' . ($_SERVER['REQUEST_URI'] ?? '/'), true, 301);
    exit;
  }
  header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
  header('X-Frame-Options: SAMEORIGIN');
  header('X-Content-Type-Options: nosniff');
  header('Referrer-Policy: strict-origin-when-cross-origin');
  header('Permissions-Policy: geolocation=(), microphone=(), camera=()');
  header("Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; font-src 'self' https://fonts.gstatic.com data:; img-src 'self' data: https:; connect-src 'self'; frame-ancestors 'self'; base-uri 'self'");
}
$pageTitle = $pageTitle ?? 'Drivrr Group — Irish Software for Transport, Trades & Business';
$pageDescription = $pageDescription ?? 'Drivrr Group builds practical, self-serve software for transport, fleets, workshops, trades, invoicing, and hospitality across Ireland and Europe.';
$canonicalPath = $canonicalPath ?? '/';
$canonicalUrl = 'https://drivrrgroup.com' . $canonicalPath;
$includeOrgSchema = $includeOrgSchema ?? false;
?><!DOCTYPE html>
<html lang="en-IE">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
  <meta name="description" content="<?php echo htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8'); ?>">
  <meta name="robots" content="index, follow">
  <link rel="canonical" href="<?php echo htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8'); ?>">
  <meta name="theme-color" content="#0F172A">

  <link rel="icon" href="/favicon.ico" sizes="any">
  <link rel="icon" type="image/png" sizes="32x32" href="/assets/img/favicon-32.png">
  <link rel="apple-touch-icon" sizes="180x180" href="/assets/img/apple-touch-icon.png">

  <meta property="og:type" content="website">
  <meta property="og:site_name" content="Drivrr Group">
  <meta property="og:title" content="<?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?>">
  <meta property="og:description" content="<?php echo htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8'); ?>">
  <meta property="og:url" content="<?php echo htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8'); ?>">
  <meta property="og:image" content="https://drivrrgroup.com/assets/img/og-share.png">
  <meta property="og:locale" content="en_IE">

  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?>">
  <meta name="twitter:description" content="<?php echo htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8'); ?>">
  <meta name="twitter:image" content="https://drivrrgroup.com/assets/img/og-share.png">

  <link rel="stylesheet" href="/assets/css/style.css?v=1">
<?php if ($includeOrgSchema): ?>
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "Organization",
    "name": "Drivrr Group",
    "url": "https://drivrrgroup.com/",
    "logo": "https://drivrrgroup.com/assets/logos/drivrr-group.png",
    "email": "hello@drivrr.ie",
    "founder": {
      "@type": "Person",
      "name": "Ken Moloney"
    },
    "areaServed": ["IE", "EU"],
    "award": "Irish Logistics & Transport Awards 2026 — Best Use of Technology Winner",
    "description": "Irish software group building practical digital platforms for transport, fleet compliance, workshops, trades, invoicing, and hospitality.",
    "brand": [
      { "@type": "Brand", "name": "Drivrr.ie", "url": "https://drivrr.ie" },
      { "@type": "Brand", "name": "Drivrr.eu", "url": "https://drivrr.eu" },
      { "@type": "Brand", "name": "TransportManager.ie", "url": "https://transportmanager.ie" },
      { "@type": "Brand", "name": "Walkaround.ie", "url": "https://walkaround.ie" },
      { "@type": "Brand", "name": "ServiceManager.ie", "url": "https://servicemanager.ie" },
      { "@type": "Brand", "name": "VATInvoicing.com", "url": "https://vatinvoicing.com" },
      { "@type": "Brand", "name": "OfficeManager.ie", "url": "https://officemanager.ie" },
      { "@type": "Brand", "name": "JobSheet.ie", "url": "https://jobsheet.ie" },
      { "@type": "Brand", "name": "OrderOnline.ie", "url": "https://orderonline.ie" },
      { "@type": "Brand", "name": "Squadrr", "url": "https://squadrr.com" }
    ]
  }
  </script>
<?php endif; ?>
  <meta name="google-site-verification" content="oGdD_cPXuCiCAe6y7Dy_9TrVTDk0UmbME5eWCEL7LCU">
</head>
<body>
