<?php
// pages/sitemap.php — sitemap.xml dinâmico
header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php
$today = date('Y-m-d');
$staticUrls = ['', 'equipamentos', 'guindastes', 'servicos', 'sobre', 'blog', 'contato', 'trabalhe-conosco'];
foreach ($staticUrls as $u) {
    echo '  <url>' . "\n";
    echo '    <loc>' . e(url($u)) . '</loc>' . "\n";
    echo '    <lastmod>' . $today . '</lastmod>' . "\n";
    echo '    <changefreq>weekly</changefreq>' . "\n";
    echo '  </url>' . "\n";
}

foreach ($pdo->query("SELECT slug, updated_at FROM equipamentos WHERE ativo = 1") as $row) {
    echo '  <url>' . "\n";
    echo '    <loc>' . e(url('equipamento?slug=' . urlencode($row['slug']))) . '</loc>' . "\n";
    echo '    <lastmod>' . e(substr($row['updated_at'], 0, 10)) . '</lastmod>' . "\n";
    echo '  </url>' . "\n";
}
foreach ($pdo->query("SELECT slug, updated_at FROM guindastes WHERE ativo = 1") as $row) {
    echo '  <url>' . "\n";
    echo '    <loc>' . e(url('guindaste?slug=' . urlencode($row['slug']))) . '</loc>' . "\n";
    echo '    <lastmod>' . e(substr($row['updated_at'], 0, 10)) . '</lastmod>' . "\n";
    echo '  </url>' . "\n";
}
foreach ($pdo->query("SELECT slug, updated_at FROM blog_posts WHERE publicado = 1") as $row) {
    echo '  <url>' . "\n";
    echo '    <loc>' . e(url('post?slug=' . urlencode($row['slug']))) . '</loc>' . "\n";
    echo '    <lastmod>' . e(substr($row['updated_at'], 0, 10)) . '</lastmod>' . "\n";
    echo '  </url>' . "\n";
}
?>
</urlset>
