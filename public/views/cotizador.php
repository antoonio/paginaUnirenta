<?php
$pageTitle = 'Cotizador | Unirenta Arrendamientos';
$pageDescription = 'Cotiza arrendamientos puros con datos de cliente, activo, plazo, pago inicial y descarga la cotización en PDF.';
$bodyClass = 'quote-body';
$mainClass = 'quote-page';
$extraStyles = ['/css/cotizador.css'];
$footerScripts = ['/js/cotizador.js'];

require_once __DIR__ . '/../templates/header.php';
require_once __DIR__ . '/../templates/body.php';
$activeNav = 'cotizador';
require_once __DIR__ . '/../templates/navbar.php';
?>
    <section class="quote-hero">
      <div class="quote-hero__copy">
        <p class="quote-kicker">Cotizador</p>
        <h1>Arrendamiento puro claro, rápido y descargable.</h1>
        <p>Captura los datos del cliente y del activo, revisa la mensualidad estimada y genera una cotización PDF lista para enviar.</p>
      </div>
    </section>

    <section class="quote-workspace">
      <form class="quote-form" id="quoteForm" novalidate>
        <div class="quote-stepper" aria-label="Progreso">
          <button class="quote-step is-active" type="button" data-step-button="1">
            <span>1</span>
            Datos personales
          </button>
          <button class="quote-step" type="button" data-step-button="2">
            <span>2</span>
            Datos de arrendamiento
          </button>
        </div>

        <section class="quote-panel" data-step-panel="1">
          <div class="quote-panel__header">
            <p>Sección 1 de 2</p>
            <h2>Datos personales</h2>
          </div>

          <label class="quote-field quote-field--full">
            <span>¿Ya cuentas con una clave de cliente?</span>
            <input id="clientKey" name="clientKey" type="text" placeholder="Clave de cliente">
          </label>

          <div class="quote-grid">
            <label class="quote-field">
              <span>Nombre</span>
              <input id="clientName" name="clientName" type="text" value="ANA" data-required>
            </label>
            <label class="quote-field">
              <span>Empresa o apellido</span>
              <input id="clientCompany" name="clientCompany" type="text" value="SEGUROS">
            </label>
          </div>

          <div class="quote-grid">
            <label class="quote-field">
              <span>Correo</span>
              <input id="clientEmail" name="clientEmail" type="email" value="anam@dwgurpa.com">
            </label>
            <label class="quote-field">
              <span>Teléfono</span>
              <input id="clientPhone" name="clientPhone" type="tel" value="5588996644" data-required>
            </label>
          </div>

          <label class="quote-field quote-field--full">
            <span>Cód. ejecutivo</span>
            <input id="executiveCode" name="executiveCode" type="text" placeholder="Código ejecutivo">
          </label>

          <details class="quote-details">
            <summary>Datos del asesor</summary>
            <div class="quote-grid">
              <label class="quote-field">
                <span>Atendido por</span>
                <input id="advisorName" name="advisorName" type="text" placeholder="Nombre del asesor">
              </label>
              <label class="quote-field">
                <span>Contacto</span>
                <input id="advisorContact" name="advisorContact" type="text" placeholder="Teléfono o correo">
              </label>
            </div>
          </details>

          <div class="quote-actions">
            <button class="quote-button quote-button--primary" type="button" data-next-step>Siguiente</button>
          </div>
        </section>

        <section class="quote-panel" data-step-panel="2" hidden>
          <div class="quote-panel__header">
            <p>Sección 2 de 2</p>
            <h2>Datos de arrendamiento</h2>
          </div>

          <div class="quote-grid">
            <label class="quote-field">
              <span>Equipo</span>
              <input id="assetName" name="assetName" type="text" value="AUDIO" data-required>
            </label>
            <label class="quote-field">
              <span>Tipo de activo</span>
              <select id="assetType" name="assetType" data-required>
                <option>Montacargas</option>
                <option>Vehículos</option>
                <option>Maquinaria</option>
                <option>Equipo de cómputo</option>
                <option>Equipo médico</option>
                <option>Equipo industrial</option>
                <option>Otros</option>
              </select>
            </label>
          </div>

          <div class="quote-grid">
            <label class="quote-field">
              <span>Valor con I.V.A.</span>
              <input id="assetValue" name="assetValue" type="text" inputmode="decimal" value="200,000" data-required>
            </label>
            <label class="quote-field">
              <span>Seguro anual de contado</span>
              <input id="insuranceValue" name="insuranceValue" type="text" inputmode="decimal" value="25,000">
            </label>
          </div>

          <div class="quote-grid">
            <label class="quote-field">
              <span>Plazo</span>
              <select id="term" name="term">
                <option value="">Todos los plazos</option>
                <option value="24">24 meses</option>
                <option value="36">36 meses</option>
                <option value="48" selected>48 meses</option>
                <option value="60">60 meses</option>
              </select>
            </label>
            <label class="quote-field">
              <span>Valor residual</span>
              <select id="residual" name="residual">
                <option value="1" selected>1.00%</option>
                <option value="5">5.00%</option>
                <option value="10">10.00%</option>
                <option value="15">15.00%</option>
              </select>
            </label>
          </div>

          <div class="quote-range">
            <div>
              <span>Pago inicial</span>
              <strong><output id="downPaymentOutput">18%</output></strong>
            </div>
            <input id="downPayment" name="downPayment" type="range" min="15" max="45" step="1" value="18">
            <div class="quote-range__ticks" aria-hidden="true">
              <span>15%</span><span>20%</span><span>25%</span><span>30%</span><span>35%</span><span>40%</span><span>45%</span>
            </div>
          </div>

          <p class="quote-note">Si no seleccionas un plazo, se generan cotizaciones para todas las opciones.</p>

          <div class="quote-actions quote-actions--split">
            <button class="quote-button quote-button--ghost" type="button" data-prev-step>Regresar</button>
            <button class="quote-button quote-button--primary" type="button" id="generateQuote">Generar</button>
          </div>
        </section>
      </form>

      <aside class="quote-summary" aria-live="polite">
        <div class="quote-summary__header">
          <p>Resumen</p>
          <h2 id="summaryTitle">AUDIO · 48 meses</h2>
        </div>

        <div class="quote-total">
          <span>Mensualidad estimada</span>
          <strong id="monthlyTotal">$5,768.70</strong>
          <small>Incluye I.V.A.</small>
        </div>

        <div class="quote-summary__list">
          <div>
            <span>Pago inicial + gastos</span>
            <strong id="initialTotal">$48,856.70</strong>
          </div>
          <div>
            <span>Valor residual + I.V.A.</span>
            <strong id="residualTotal">$2,000.00</strong>
          </div>
          <div>
            <span>Seguro anual</span>
            <strong id="insuranceTotal">$25,000.00</strong>
          </div>
        </div>

        <div class="quote-results">
          <div class="quote-results__head">
            <h3>Cotizaciones</h3>
            <span id="resultsCount">1 opción</span>
          </div>
          <div id="resultsTable" class="quote-results__table"></div>
        </div>

        <p class="quote-disclaimer">Cotización informativa sujeta a autorización y cambios sin previo aviso.</p>
      </aside>
    </section>

    <footer class="quote-footer">
      <img src="/img/unirenta-logo.png" alt="Unirenta">
      <span>Unirenta Arrendamientos, S.A. de C.V.</span>
      <a href="/aviso-privacidad">Aviso de privacidad</a>
    </footer>
</main>
<?php require_once __DIR__ . '/../templates/footer.php';
