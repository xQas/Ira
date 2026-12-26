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

if (isset($argv[1], $argv[2])) {
    chdir($root);
    ob_start();
    require $root . '/' . $argv[1];
    $html = ob_get_clean();

    $html = preg_replace(
        '/(\bhref=["\'][^"\']+)\.php(["\'])/i',
        '$1.html$2',
        $html
    );

    file_put_contents($root . '/_site/' . $argv[2] . '.html', $html);
    exit(0);
}

foreach ($pages as $output => $source) {
    $command = escapeshellarg(PHP_BINARY) . ' '
        . escapeshellarg(__FILE__) . ' '
        . escapeshellarg($source) . ' '
        . escapeshellarg($output);

    passthru($command, $status);

    if ($status !== 0) {
        exit($status);
    }
}
