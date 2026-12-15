<?php
// Converts storage/app/home-src/* (downloaded by home-assets.mjs) to public/images/home/*.webp (max 1920px wide).
@mkdir(__DIR__.'/../../public/images/home', 0777, true);
foreach (glob(__DIR__.'/../../storage/app/home-src/*.*') as $f) {
    $ext = strtolower(pathinfo($f, PATHINFO_EXTENSION));
    $name = pathinfo($f, PATHINFO_FILENAME);
    $im = match ($ext) { 'png' => imagecreatefrompng($f), 'jpg', 'jpeg' => imagecreatefromjpeg($f), 'webp' => imagecreatefromwebp($f), 'avif' => imagecreatefromavif($f), default => null };
    if (! $im) { echo "skip $f\n"; continue; }
    $w = imagesx($im); $h = imagesy($im);
    $cap = str_starts_with($name, "hero") ? 1920 : (preg_match("/^(article|way)/", $name) ? 900 : (str_starts_with($name, "side") ? 860 : (str_starts_with($name, "why-photo") ? 1100 : (str_starts_with($name, "explore") ? 1300 : (str_starts_with($name, "logo") ? 320 : 1920)))));
    if ($w > $cap) { $im = imagescale($im, $cap, (int) round($h * $cap / $w)); }
    imagepalettetotruecolor($im); imagealphablending($im, false); imagesavealpha($im, true);
    $out = __DIR__.'/../../public/images/home/'.$name.'.webp';
    imagewebp($im, $out, str_starts_with($name, 'hero') ? 80 : 84);
    printf("%s %dx%d %dKB\n", $name, imagesx($im), imagesy($im), filesize($out) / 1024);
}
