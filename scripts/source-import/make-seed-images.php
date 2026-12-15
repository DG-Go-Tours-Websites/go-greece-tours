<?php
// Converts the photos listed in seed-images.json (downloaded from gogreecetours.com into the folder given as argument 1)
// into database/seed-images/{stem}.jpg (max 2560px wide, quality 88) and writes credits.json.
// Usage: php scripts/source-import/make-seed-images.php <folder-with-downloaded-photos>
$src = $argv[1]; $out = __DIR__.'/../../database/seed-images';
$map = json_decode(file_get_contents(__DIR__.'/seed-images.json'), true);
foreach (glob("$out/*") as $f) { is_file($f) && unlink($f); }
$credits = [];
foreach ($map as $stem => [$file, $alt]) {
    $p = "$src/$file"; $i = getimagesize($p);
    $im = match ($i[2]) { IMAGETYPE_JPEG => imagecreatefromjpeg($p), IMAGETYPE_PNG => imagecreatefrompng($p), IMAGETYPE_WEBP => imagecreatefromwebp($p) };
    $w = min($i[0], 2560); $h = (int) round($i[1] * $w / $i[0]);
    $d = imagecreatetruecolor($w, $h); imagecopyresampled($d, $im, 0, 0, 0, 0, $w, $h, $i[0], $i[1]);
    imagejpeg($d, "$out/$stem.jpg", 88);
    $credits[] = ['slug' => $stem, 'type' => 'owner', 'title' => $file, 'alt' => $alt, 'page' => 'https://gogreecetours.com/wp-content/uploads/'.$file, 'artist' => 'Go Greece Tours',
        'license' => 'Supplied by the site owner from gogreecetours.com (rights confirmed by the owner 2026-12-15). Several images look AI-generated: [CONFIRM: origin and licence of each]', 'license_url' => ''];
    echo "$stem <- $file ($w x $h)\n";
}
file_put_contents("$out/credits.json", json_encode($credits, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
