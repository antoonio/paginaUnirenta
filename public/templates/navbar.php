<?php
$activeNav = $activeNav ?? '';
$navBaseClass = 'text-white/80 hover:text-[#D4A843] text-sm font-medium transition-colors duration-200';
$navActiveClass = 'text-[#D4A843] text-sm font-semibold transition-colors duration-200';
$navClass = static function (string $key) use ($activeNav, $navBaseClass, $navActiveClass): string {
    return $activeNav === $key ? $navActiveClass : $navBaseClass;
};
?>
<nav class="fixed top-0 left-0 right-0 z-50 bg-[#0B2545]/95 backdrop-blur-md border-b border-white/10">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex items-center justify-between h-16 lg:h-20">
      <a href="/" class="flex items-center gap-2 text-white font-bold text-xl tracking-tight">
        <img src="/img/unirenta-logo.png" class="h-10 sm:h-12 w-auto" alt="Unirenta">
      </a>
      <div class="hidden lg:flex items-center gap-8">
        <a href="/" class="<?= $navClass('inicio') ?>">Inicio</a>
        <a href="/#nosotros" class="<?= $navClass('nosotros') ?>">Nosotros</a>
        <a href="/#compromiso" class="<?= $navClass('compromiso') ?>">Compromiso</a>
        <a href="/#logros" class="<?= $navClass('logros') ?>">Logros</a>
        <a href="/#beneficios" class="<?= $navClass('beneficios') ?>">Beneficios</a>
        <a href="/cotizador" class="<?= $navClass('cotizador') ?>">Cotizador</a>
        <a href="/formatos" class="<?= $navClass('formatos') ?>">Formatos</a>
        <a href="/#contacto">
          <button class="bg-[#D4A843] hover:bg-[#c49a3a] text-[#0B2545] font-semibold px-6 inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 h-10 py-2">Contáctanos</button>
        </a>
      </div>
      <div class="lg:hidden flex items-center gap-4">
        <a href="/" class="<?= $navClass('inicio') ?>">Inicio</a>
        <a href="/cotizador" class="<?= $navClass('cotizador') ?>">Cotizador</a>
        <a href="/formatos" class="<?= $navClass('formatos') ?>">Formatos</a>
      </div>
    </div>
  </div>
</nav>
