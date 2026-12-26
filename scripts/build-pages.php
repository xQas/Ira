<?php
$root = dirname(__DIR__);
chdir($root);

$pages = [
    'index' => 'index.php',
    'aboutme' => 'aboutme.php',
    'contact' => 'contact.php',
    'courses' => 'courses.php',
    'gallery' => 'gallery.php',
    'offer' => 'offer.php',
    'technique' => 'technique.php',
];

foreach ($pages as $output => $source) {
    ob_start();
    require $root . '/' . $source;
    $html = ob_get_clean();

    // Linki nawigacyjne muszą prowadzić do wyrenderowanych plików HTML.
    $html = preg_replace(
        '/(\bhref=["\'][^"\']+)\.php(["\'])/i',
        '$1.html$2',
        $html
    );

    file_put_contents($root . '/_site/' . $output . '.html', $html);
}
