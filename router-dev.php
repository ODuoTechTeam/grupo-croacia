<?php
// router-dev.php — usado APENAS pelo PHP built-in server (php -S) pra simular o .htaccess.
// NÃO subir pra produção. O .htaccess cuida das rewrites em Apache.

$uri  = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path = trim($uri, '/');

// Arquivo estático existente → deixa o servidor servir direto
$abs = __DIR__ . '/' . $path;
if ($path !== '' && file_exists($abs) && !is_dir($abs)) {
    return false;
}

// /admin (com ou sem trailing slash) → admin/index.php cuida
if ($path === 'admin' || str_starts_with($path, 'admin/')) {
    if ($path === 'admin') {
        $_SERVER['SCRIPT_FILENAME'] = __DIR__ . '/admin/index.php';
        require __DIR__ . '/admin/index.php';
        return true;
    }
    return false;
}

// Sitemap
if ($path === 'sitemap.xml') { $_GET['page'] = 'sitemap'; require __DIR__ . '/index.php'; return true; }

// Map: /equipamento/{slug}, /guindaste/{slug}, /post (blog)
$rules = [
    '#^equipamento/([a-z0-9\-]+)/?$#i'         => ['equipamento', 'slug'],
    '#^equipamentos/([a-z0-9\-]+)/?$#i'        => ['equipamentos',  'cat'],
    '#^equipamentos/?$#i'                      => ['equipamentos',  null],
    '#^guindaste/([a-z0-9\-]+)/?$#i'           => ['guindaste',     'slug'],
    '#^guindastes/?$#i'                        => ['guindastes',    null],
    '#^servicos/?$#i'                          => ['servicos',      null],
    '#^sobre/?$#i'                             => ['sobre',         null],
    '#^blog/categoria/([a-z0-9\-]+)/?$#i'      => ['blog',          'cat'],
    '#^blog/([a-z0-9\-]+)/?$#i'                => ['post',          'slug'],
    '#^blog/?$#i'                              => ['blog',          null],
    '#^contato/?$#i'                           => ['contato',       null],
    '#^trabalhe-conosco/?$#i'                  => ['trabalhe-conosco', null],
];

foreach ($rules as $re => [$page, $param]) {
    if (preg_match($re, $path, $m)) {
        $_GET['page'] = $page;
        if ($param && isset($m[1])) $_GET[$param] = $m[1];
        require __DIR__ . '/index.php';
        return true;
    }
}

// fallback: tenta como ?page={path}
if ($path !== '' && preg_match('/^[a-z0-9\-]+$/i', $path)) {
    $_GET['page'] = $path;
}
require __DIR__ . '/index.php';
return true;
