<?php

// Image URLs to download
$images = [
    'rendang.jpg' => 'https://img.freepik.com/premium-photo/closeup-beef-rendang-traditional-indonesian-dish_1282444-160262.jpg?w=2000',
    'soto-ayam.jpg' => 'http://sogood.id/wp-content/uploads/2018/08/Resep-Soto-Ayam-Goreng-Madura.jpg',
    'bakso-kuah.jpg' => 'https://asset-a.grid.id/crop/0x0:0x0/700x465/photo/2021/12/20/resep-bakso-kuah-isi-telur-puyuh-20211220113123.jpg',
    'gado-gado.png' => 'https://gezondweekmenu.nl/wp-content/uploads/2024/12/u3786375933_A_vibrant_Indonesian_Gado_Gado_salad_arranged_bea_89838137-2096-486f-816e-53dd52c40f45_1.png',
    'pempek.webp' => 'https://www.cooksifu.com/wp-content/uploads/2022/03/Pempek-Palembang.webp',
    'martabak-manis.jpg' => 'https://cdn.idntimes.com/content-images/community/2022/03/martabak-manis-resep-martabak-manis-martabak-makanan-indonesia-resep-martabak-bersarang-martabak-telfon-9cde86371d7fc78c91ae80a6ffab250e-8a2f998fc8da336850b0cc7956b13c23.jpg',
    'es-teler.jpg' => 'https://www.frisianflag.com/storage/app/media/uploaded-files/es-teler-nikmat.jpg',
    'es-campur.jpg' => 'https://cdn0-production-images-kly.akamaized.net/qSxIa6DhH4tSfPQdtDo-0vS-6R8=/0x2180:3999x4434/1200x675/filters:quality(75):strip_icc():format(jpeg)/kly-media-production/medias/3981507/original/061819300_1648783740-shutterstock_1969134643.jpg',
    'ayam-bakar.jpg' => 'https://cdn.idntimes.com/content-images/community/2022/02/cara-membuat-ayam-bakar-empuk-bumbu-meresap-resep-ayam-bakar-empuk-resep-baceman-ayam-9cde86371d7fc78c91ae80a6ffab250e-4146dd47f176123763028518fe5664b0.jpg',
    'ikan-bakar.jpg' => 'https://img.freepik.com/premium-photo/ikan-bakar_782296-9.jpg?w=2000',
    'udang-goreng.jpg' => 'https://media.suara.com/pictures/653x366/2023/03/25/79867-ilustrasi-udang-goreng-tepung-pexels.jpg',
    'cumi-goreng.jpg' => 'https://cdn.idntimes.com/content-images/community/2020/09/image-6a883969fb77d344413cff8e76f8ef37_600x400.jpg',
    'es-teh-manis.jpg' => 'https://www.astronauts.id/blog/wp-content/uploads/2023/03/Beberapa-Resep-Es-Teh-Manis-Yang-Enggak-Ngebosenin-Untuk-Buka-Puasa-1200x800.jpg',
    'es-jeruk.jpg' => 'https://img.herstory.co.id/articles/archive_20221213/minuman-segar-20221213-091555.jpg',
    'jus-alpukat.jpg' => 'https://cdns.klimg.com/kapanlagi.com/p/59858756_133695844466707_3761296559593148134_n.jpg',
    'es-kopi-susu.jpg' => 'https://img.herstory.co.id/articles/archive_20220826/kopi-20220826-125544.jpg',
    'kopi-hitam.jpg' => 'https://ciputrahospital.com/wp-content/uploads/2025/08/Manfaat-kopi-hitam-tanpa-gula-scaled.jpg',
    'es-cendol.jpg' => 'https://asset.kompas.com/crops/t3tdD3PwNMMiPxm7WKH-_qq4MmM=/0x0:1000x667/1200x800/data/photo/2023/03/12/640d6eac51567.jpg',
    'wedang-ronde.jpg' => 'https://image.idntimes.com/post/20240330/1711571178716-050d7c823376e5868043b1f6ae8078e6-8b7292098743e823cb203544367bf51c.jpg',
    'bandrek.jpg' => 'https://i.pinimg.com/736x/2c/76/ce/2c76ce1eacc47a12a02c8863fe8b1cc6.jpg',
    'soda-gembira.jpg' => 'https://img-global.cpcdn.com/recipes/6781a22aab3d66cf/680x482cq70/es-soda-gembira-foto-resep-utama.jpg',
    'es-buah.jpg' => 'https://www.frisianflag.com/storage/app/media/uploaded-files/Resep-Es-Buah-Khas-Cirebon.jpg',
    'es-doger.jpg' => 'https://img.herstory.co.id/articles/archive_20220117/es-doger-20220117-160304.jpg',
];

$targetDir = __DIR__ . '/public/images';

// Create directory if it doesn't exist
if (!is_dir($targetDir)) {
    mkdir($targetDir, 0755, true);
}

foreach ($images as $filename => $url) {
    $targetPath = $targetDir . '/' . $filename;
    
    echo "Downloading $filename from $url...\n";
    
    // Use curl to download with proper headers
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36');
    
    $data = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode === 200 && $data) {
        file_put_contents($targetPath, $data);
        echo "✓ Downloaded $filename\n";
    } else {
        echo "✗ Failed to download $filename (HTTP $httpCode)\n";
    }
}

echo "\nDownload complete!\n";
