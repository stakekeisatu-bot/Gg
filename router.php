<?php
// Router for PHP built-in server. Adds a permissive CSP to HTML files so
// customer pages can call track.php and load inline scripts/styles/data URIs.

$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$uri = urldecode($uri);
$uri = ltrim($uri, '/');
$docroot = __DIR__;

// Default to index.html / index.php if directory is requested
$path = $docroot . '/' . $uri;
if (is_dir($path)) {
  if (file_exists($path . '/index.php')) {
    $uri .= '/index.php';
    $path .= '/index.php';
  } elseif (file_exists($path . '/index.html')) {
    $uri .= '/index.html';
    $path .= '/index.html';
  }
}

if (!file_exists($path)) {
  http_response_code(404);
  echo 'Not found: ' . htmlspecialchars($uri);
  exit;
}

$ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));

// HTML files: serve with a CSP that allows our tracking and resources
if ($ext === 'html') {
  header('Content-Type: text/html; charset=UTF-8');
  header("Content-Security-Policy: default-src 'self'; connect-src 'self' https://api.telegram.org; form-action 'self'; font-src 'self' data:; img-src 'self' data:; style-src 'self' 'unsafe-inline'; media-src 'self' data:; script-src 'self' 'unsafe-inline' data:; object-src 'self' data:; frame-src 'self' data:");
  readfile($path);
  exit;
}

// PHP files: execute normally
if ($ext === 'php') {
  require $path;
  exit;
}

// Other static files: map common extensions to content types
$types = [
  'js' => 'application/javascript; charset=utf-8',
  'css' => 'text/css; charset=utf-8',
  'json' => 'application/json; charset=utf-8',
  'png' => 'image/png',
  'jpg' => 'image/jpeg',
  'jpeg' => 'image/jpeg',
  'gif' => 'image/gif',
  'svg' => 'image/svg+xml',
  'ico' => 'image/x-icon',
  'woff' => 'font/woff',
  'woff2' => 'font/woff2',
  'ttf' => 'font/ttf',
  'otf' => 'font/otf',
  'eot' => 'application/vnd.ms-fontobject',
  'pdf' => 'application/pdf',
  'txt' => 'text/plain; charset=utf-8',
  'xml' => 'application/xml; charset=utf-8',
  'webmanifest' => 'application/manifest+json; charset=utf-8',
];
if (!empty($types[$ext])) {
  header('Content-Type: ' . $types[$ext]);
}
readfile($path);
