<?php
// Grupo Croácia — Constantes do site

if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
    ]);
}

define('SITE_NAME', 'Grupo Croácia');
define('SITE_TAGLINE', 'Equipamentos & Guindastes em Mato Grosso');
define('SITE_DESCRIPTION', 'Locação e venda de equipamentos para construção civil. Representante exclusivo Palfinger em guindastes articulados na região centro-oeste.');

// BASE_URL — auto-detect (XAMPP local + Locaweb-friendly)
$proto = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host  = $_SERVER['HTTP_HOST'] ?? 'localhost';
$dir   = trim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
if ($dir !== '' && strpos($dir, 'admin') !== false) {
    $dir = preg_replace('#/?admin.*$#', '', $dir);
}
define('BASE_URL', rtrim($proto . '://' . $host . ($dir ? '/' . $dir : ''), '/'));

define('UPLOAD_DIR', __DIR__ . '/../uploads');
define('UPLOAD_URL', BASE_URL . '/uploads');
define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024); // 5 MB

// Empresa
define('EMPRESA_TELEFONE', '(65) 3614-1461');
define('EMPRESA_TELEFONE_RAW', '556536141461');
define('EMPRESA_EMAIL', 'contato@grupocroacia.com.br');

// WhatsApp por unidade (atualmente o mesmo número para ambas)
define('WHATSAPP_EQ_RAW',     '556536141461');           // só dígitos, com DDI
define('WHATSAPP_EQ_DISPLAY', '(65) 3614-1461');
define('WHATSAPP_GD_RAW',     '556536141461');
define('WHATSAPP_GD_DISPLAY', '(65) 3614-1461');

// Mensagem padrão dos botões de WhatsApp
define('WHATSAPP_MSG', 'Olá, gostaria de mais informações! [Por favor, enviar essa mensagem]');

define('UNIDADE_EQ_NOME', 'Croácia Equipamentos');
define('UNIDADE_EQ_END',  'Rua Progresso, s/nr, Q05, L07 — CEP 78.025-625 — Cuiabá/MT');
define('UNIDADE_EQ_TEL',  '(65) 3614-1461');
define('UNIDADE_EQ_EMAIL','comercial@croaciaequipamentos.com.br');
define('UNIDADE_EQ_HORARIO','Seg–Sex 07:30–17:30');
define('UNIDADE_EQ_MAP_LINK',  'https://maps.app.goo.gl/kYDYCQvs1E8vcA6cA');
define('UNIDADE_EQ_MAP_EMBED', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3842.478891021577!2d-56.12471352398349!3d-15.619466768673856!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x939db20430b338fd%3A0x312cbbf5fe0b7657!2sCro%C3%A1cia%20Equipamentos!5e0!3m2!1spt-BR!2sbr!4v1777990914515!5m2!1spt-BR!2sbr');

define('UNIDADE_GD_NOME', 'Croácia Guindastes');
define('UNIDADE_GD_END',  'Rua Coxin, 11, Q05 — Coophamil — CEP 78028-031 — Cuiabá/MT');
define('UNIDADE_GD_TEL',  '(65) 3614-1461');
define('UNIDADE_GD_EMAIL','contato@croaciaguindaste.com');
define('UNIDADE_GD_HORARIO','Seg–Sex 07:30–17:30');
define('UNIDADE_GD_MAP_LINK',  'https://maps.app.goo.gl/waEQstbstzvPzaEG7');
define('UNIDADE_GD_MAP_EMBED', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3842.478891021577!2d-56.12471352398349!3d-15.619466768673856!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x939db17f2fec6d3d%3A0x1e5f127668b7b6be!2sCro%C3%A1cia%20Guindastes!5e0!3m2!1spt-BR!2sbr!4v1777990960882!5m2!1spt-BR!2sbr');

// CSRF helpers
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}
function csrf_validate(?string $token): bool {
    return !empty($token) && !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Helpers genéricos
function e(?string $v): string {
    return htmlspecialchars((string)($v ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function url(string $path = ''): string {
    return BASE_URL . ($path ? '/' . ltrim($path, '/') : '');
}
function asset(string $path): string {
    return BASE_URL . '/assets/' . ltrim($path, '/');
}
function upload_url(string $relative): string {
    if (!$relative) return '';
    return UPLOAD_URL . '/' . ltrim($relative, '/');
}
function slugify(string $text): string {
    $text = trim($text);
    // Tabela de transliteração explícita — funciona em qualquer locale (Windows incluso)
    $from = ['á','à','â','ã','ä','é','è','ê','ë','í','ì','î','ï','ó','ò','ô','õ','ö','ú','ù','û','ü','ñ','ç','ý','ÿ',
             'Á','À','Â','Ã','Ä','É','È','Ê','Ë','Í','Ì','Î','Ï','Ó','Ò','Ô','Õ','Ö','Ú','Ù','Û','Ü','Ñ','Ç','Ý'];
    $to   = ['a','a','a','a','a','e','e','e','e','i','i','i','i','o','o','o','o','o','u','u','u','u','n','c','y','y',
             'a','a','a','a','a','e','e','e','e','i','i','i','i','o','o','o','o','o','u','u','u','u','n','c','y'];
    $text = str_replace($from, $to, $text);
    $text = mb_strtolower($text, 'UTF-8');
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    return trim($text, '-');
}
function format_date_br($v): string {
    if (!$v) return '';
    $ts = is_numeric($v) ? (int)$v : strtotime((string)$v);
    if (!$ts) return '';
    $meses = ['Jan','Fev','Mar','Abr','Mai','Jun','Jul','Ago','Set','Out','Nov','Dez'];
    return date('d', $ts) . ' ' . $meses[(int)date('n', $ts)-1] . ' ' . date('Y', $ts);
}
function whatsapp_link(string $unidade = 'eq'): string {
    $raw = $unidade === 'gd' ? WHATSAPP_GD_RAW : WHATSAPP_EQ_RAW;
    return 'https://wa.me/' . $raw . '?text=' . rawurlencode(WHATSAPP_MSG);
}
