<?php
// Taruh di C:\laragon\www\event-kampus, lalu jalankan: php buat_poster.php

require __DIR__.'/vendor/autoload.php';
$app = require __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$folder = storage_path('app/public/posters');
if (!is_dir($folder)) mkdir($folder, 0777, true);

$font = 'C:/Windows/Fonts/arialbd.ttf';
$warna = [[78,115,223], [121,82,179], [28,200,138], [231,74,59], [54,185,204], [230,145,20]];

function tengah($img, $ukuran, $y, $warna, $font, $teks) {
    $k = imagettfbbox($ukuran, 0, $font, $teks);
    $x = (int) ((600 - ($k[2] - $k[0])) / 2);
    imagettftext($img, $ukuran, 0, $x, $y, $warna, $font, $teks);
}

foreach (App\Models\Event::all() as $i => $e) {
    $judul = $e->nama_event ?? $e->judul ?? $e->title ?? $e->name ?? 'Event Kampus';

    if (empty($e->poster)) {
        $e->poster = Illuminate\Support\Str::slug($judul).'.jpg';
        $e->save();
    }

    $file = $folder.'/'.basename($e->poster);
    if (file_exists($file)) {
        echo "Sudah ada: ".basename($file).PHP_EOL;
        continue;
    }

    [$r, $g, $b] = $warna[$i % count($warna)];
    $img = imagecreatetruecolor(600, 800);
    $latar = imagecolorallocate($img, $r, $g, $b);
    $putih = imagecolorallocate($img, 255, 255, 255);
    imagefill($img, 0, 0, $latar);
    imagesetthickness($img, 6);
    imagerectangle($img, 30, 30, 570, 770, $putih);

    tengah($img, 20, 140, $putih, $font, 'EVENT KAMPUS');

    $y = 340;
    foreach (explode("\n", wordwrap($judul, 16, "\n", true)) as $baris) {
        tengah($img, 36, $y, $putih, $font, $baris);
        $y += 65;
    }

    tengah($img, 18, 700, $putih, $font, 'Daftar Sekarang!');

    imagejpeg($img, $file, 90);
    echo "Dibuat: ".basename($file).PHP_EOL;
}
