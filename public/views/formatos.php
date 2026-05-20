<?php
$pageTitle = 'Formatos y Requisitos | Unirenta Arrendamientos';
$pageDescription = 'Descarga las solicitudes y conoce los requisitos para iniciar tu arrendamiento con Unirenta.';
$bodyClass = 'bg-white font-sans antialiased text-[#4A5568]';
$mainClass = 'min-h-screen bg-white font-sans antialiased';

$formats = [
    [
        'title' => 'Solicitud de arrendamiento para personas morales',
        'description' => 'Formato para empresas y sociedades que desean iniciar una operación de arrendamiento.',
        'href' => '/formats/solicituddearrendamientopersonasmorales.pdf',
    ],
    [
        'title' => 'Solicitud de arrendamiento para personas físicas',
        'description' => 'Formato para personas físicas con actividad empresarial o interesados individuales.',
        'href' => '/formats/solicituddearrendamientopersonasfisicas.pdf',
    ],
    [
        'title' => 'Relación patrimonial',
        'description' => 'Documento de soporte para presentar información patrimonial y financiera.',
        'href' => '/formats/relacionpatrimonial.pdf',
    ],
];

require_once __DIR__ . '/../templates/header.php';
require_once __DIR__ . '/../templates/body.php';
$activeNav = 'formatos';
require_once __DIR__ . '/../templates/navbar.php';
?>
    <section class="relative pt-32 pb-20 bg-[#0B2545] overflow-hidden">
      <div class="absolute inset-0 bg-gradient-to-br from-[#0B2545]/95 via-[#0B2545]/80 to-[#13315C]"></div>
      <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
          <div>
            <p class="text-[#D4A843] font-semibold mb-4">Formatos y requisitos</p>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold text-white leading-tight mb-6">Comienza tu arrendamiento con la documentación lista</h1>
            <p class="text-white text-lg font-medium leading-relaxed max-w-2xl">
              Obtén una autorización rápida de 48 a 72 horas. Solo necesitas llenar la solicitud correspondiente y cubrir la lista de requisitos indicada.
            </p>
          </div>
          <div class="bg-white/10 border border-white/10 rounded-lg p-8">
            <div class="grid sm:grid-cols-2 gap-6">
              <div>
                <p class="text-3xl font-bold text-[#D4A843]">48-72 h</p>
                <p class="text-white/70 text-sm mt-2">Tiempo estimado de autorización</p>
              </div>
              <div>
                <p class="text-3xl font-bold text-[#D4A843]">3</p>
                <p class="text-white/70 text-sm mt-2">Formatos descargables</p>
              </div>
            </div>
            <div class="h-[1px] bg-white/10 my-8"></div>
            <p class="text-white/80 leading-relaxed">
              Utilice Acrobat Reader para llenar e imprimir los documentos. Nuestro equipo puede apoyarte durante el proceso.
            </p>
          </div>
        </div>
      </div>
    </section>

    <section class="py-20 bg-[#F0F4F8]">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mb-12">
          <h2 class="text-3xl font-bold text-[#0B2545] mb-4">Descarga de formatos</h2>
          <p class="text-[#4A5568] leading-relaxed">
            Selecciona el documento que corresponde a tu perfil y consérvalo junto con la información solicitada para agilizar tu trámite.
          </p>
        </div>
        <div class="grid lg:grid-cols-3 gap-6">
          <?php foreach ($formats as $format): ?>
            <article class="bg-white border border-gray-300 rounded-lg p-6 shadow-sm flex flex-col">
              <div class="w-12 h-12 bg-[#0B2545] rounded-lg flex items-center justify-center mb-6">
                <span class="text-[#D4A843] font-bold text-sm">PDF</span>
              </div>
              <h3 class="text-xl font-bold text-[#0B2545] mb-3"><?= htmlspecialchars($format['title'], ENT_QUOTES, 'UTF-8') ?></h3>
              <p class="text-[#4A5568] leading-relaxed mb-6 flex-1"><?= htmlspecialchars($format['description'], ENT_QUOTES, 'UTF-8') ?></p>
              <a href="<?= htmlspecialchars($format['href'], ENT_QUOTES, 'UTF-8') ?>" download target="_blank" rel="noopener" class="inline-flex items-center justify-center h-11 px-5 rounded-md bg-[#D4A843] hover:bg-[#c49a3a] text-[#0B2545] font-semibold transition-colors">
                Descargar formato
              </a>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <section class="py-20 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-12">
          <div class="border-t-2 border-[#D4A843] pt-8">
            <h2 class="text-2xl font-bold text-[#0B2545] mb-4">Recomendaciones</h2>
            <p class="text-[#4A5568] leading-relaxed">
              Es necesario que el equipo en arrendamiento reciba mantenimiento adecuado para garantizar el funcionamiento y conservación de los bienes. Los pagos de tenencia, verificaciones, impuestos, primas de seguro y multas son cubiertos por el cliente y deben pagarse puntualmente.
            </p>
          </div>
          <div class="border-t-2 border-[#D4A843] pt-8">
            <h2 class="text-2xl font-bold text-[#0B2545] mb-4">Seguro</h2>
            <p class="text-[#4A5568] leading-relaxed">
              Es necesario que los bienes arrendados estén asegurados con una póliza de seguro de cobertura amplia y con endoso preferente a nombre de Unirenta Arrendamientos, S.A. de C.V. Nuestras propuestas de seguro, tanto de contado como financiado, son altamente competitivas. Pregunta por nuestros beneficios y precios.
            </p>
          </div>
        </div>
      </div>
    </section>

    <section class="py-16 bg-[#0B2545]">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-8">
        <div>
          <h2 class="text-3xl font-bold text-white mb-3">¿Listo para iniciar?</h2>
          <p class="text-white/70 max-w-2xl">Envíanos tus documentos o contáctanos para recibir acompañamiento en tu solicitud.</p>
        </div>
        <a href="/#contacto" class="inline-flex items-center justify-center h-11 px-6 rounded-md bg-[#D4A843] hover:bg-[#c49a3a] text-[#0B2545] font-semibold transition-colors">Contactar a Unirenta</a>
      </div>
    </section>

    <footer class="bg-[#0B2545] py-12 border-t border-white/10">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="border-t border-white/10 pt-8 flex flex-col sm:flex-row justify-between items-center gap-4">
          <p class="text-white/40 text-sm">© <?= date('Y') ?> Unirenta. Todos los derechos reservados.</p>
          <div class="flex gap-6 text-white/40 text-sm">
            <a href="/aviso-privacidad" class="hover:text-[#D4A843] transition-colors">Aviso de privacidad</a>
          </div>
        </div>
      </div>
    </footer>
</main>
<?php require_once __DIR__ . '/../templates/footer.php';
