<?php
$pageTitle = 'Unirenta Arrendamientos';
$pageDescription = 'Plataforma confiable de unirenta en México, ofreciendo servicios personalizados y de calidad';
$bodyClass = 'bg-white font-sans antialiased';
$extraPreloadScripts = [
  '/js/ui-vendor.js',
  '/js/utils-vendor.js',
  '/js/query-vendor.js',
  '/js/router-vendor.js',
];
$extraScripts = ['/js/app.js'];
$footerScripts = ['/js/downloader.js'];
$mainClass = 'min-h-screen bg-white font-sans antialiased';

require_once __DIR__ . '/../templates/header.php';
require_once __DIR__ . '/../templates/body.php';
?>
  <div id="root"></div>
</main>
<?php require_once __DIR__ . '/../templates/footer.php';
