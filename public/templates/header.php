<?php
$pageTitle = $pageTitle ?? 'Unirenta Arrendamientos';
$pageDescription = $pageDescription ?? 'Plataforma confiable de unirenta en México, ofreciendo servicios personalizados y de calidad';
$bodyClass = $bodyClass ?? 'bg-white font-sans antialiased text-[#4A5568]';
$assetVersion = $assetVersion ?? '';
if ($assetVersion === '') {
    $assetFile = __DIR__ . '/../js/app.js';
    if (is_file($assetFile)) {
        $assetVersion = '?v=' . filemtime($assetFile);
    }
}
function asset_path(string $path): string {
    global $assetVersion;
    $version = $assetVersion;
    $assetFile = __DIR__ . '/..' . $path;
    if (is_file($assetFile)) {
        $version = '?v=' . filemtime($assetFile);
    }
    return htmlspecialchars($path . $version, ENT_QUOTES, 'UTF-8');
}
?>
<!doctype html>
<html lang="es">
  <head>
    <meta charset="UTF-8" />
    <link rel="icon" type="image/png" href="/img/DefaultAppLogo.png" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <meta name="description" content="<?= htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8') ?>" />
    <meta name="author" content="Atoms" />

    <meta property="og:title" content="<?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?>" />
    <meta property="og:description" content="<?= htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8') ?>" />
    <meta property="og:type" content="website" />

    <link rel="stylesheet" crossorigin href="<?= asset_path('/css/style.css') ?>" />

    <?php if (!empty($extraStyles) && is_array($extraStyles)): ?>
      <?php foreach ($extraStyles as $style): ?>
        <link rel="stylesheet" crossorigin href="<?= asset_path($style) ?>" />
      <?php endforeach; ?>
    <?php endif; ?>

    <?php if (!empty($extraPreloadScripts) && is_array($extraPreloadScripts)): ?>
      <?php foreach ($extraPreloadScripts as $script): ?>
        <link rel="modulepreload" crossorigin href="<?= asset_path($script) ?>">
      <?php endforeach; ?>
    <?php endif; ?>

    <?php if (!empty($extraScripts) && is_array($extraScripts)): ?>
      <?php foreach ($extraScripts as $script): ?>
        <script type="module" crossorigin src="<?= asset_path($script) ?>"></script>
      <?php endforeach; ?>
    <?php endif; ?>
  </head>
  <body class="<?= htmlspecialchars($bodyClass, ENT_QUOTES, 'UTF-8') ?>">
