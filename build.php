<?php
/**
 * Génère la version statique (HTML) du portfolio dans /docs pour GitHub Pages.
 * Usage :  php build.php      (à relancer après chaque modification)
 */
chdir(__DIR__);
$out = __DIR__ . '/docs';

function render($file, $get = []) {
    $_GET = $get;
    ob_start();
    (function () use ($file) { require $file; })();
    return ob_get_clean();
}
function fixLinks($html) {
    $html = preg_replace('/projet\.php\?p=([a-z0-9-]+)/', 'projet-$1.html', $html);
    $html = str_replace(['href="index.php#', 'href="index.php"'], ['href="index.html#', 'href="index.html"'], $html);
    return $html;
}
function rcopy($src, $dst) {
    @mkdir($dst, 0755, true);
    foreach (scandir($src) as $f) {
        if ($f === '.' || $f === '..') continue;
        is_dir("$src/$f") ? rcopy("$src/$f", "$dst/$f") : copy("$src/$f", "$dst/$f");
    }
}
function rclean($dir) {
    if (!is_dir($dir)) return;
    foreach (array_diff(scandir($dir), ['.', '..']) as $f) is_dir("$dir/$f") ? rclean("$dir/$f") : unlink("$dir/$f");
    rmdir($dir);
}

rclean($out);
mkdir($out, 0755, true);
rcopy(__DIR__ . '/assets', $out . '/assets');
file_put_contents("$out/.nojekyll", '');

file_put_contents("$out/index.html", fixLinks(render(__DIR__ . '/index.php')));
require __DIR__ . '/config.php';
foreach ($projects as $p) {
    file_put_contents("$out/projet-{$p['slug']}.html", fixLinks(render(__DIR__ . '/projet.php', ['p' => $p['slug']])));
}
echo "OK : " . (1 + count($projects)) . " pages générées dans /docs\n";
