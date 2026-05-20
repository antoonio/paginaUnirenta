(function () {
  const IVA_RATE = 0.16;
  const AVAILABLE_TERMS = [24, 36, 48, 60];

  // Calibrated from the provided PDF:
  // $200,000 with IVA, 18% down payment, 48 months, 1% residual => $5,768.70 monthly with IVA.
  const MONTHLY_RATE = 0.02400221383943394;

  // Calibrated from the provided PDF:
  // $200,000 with IVA and 18% down payment => $48,856.70 initial payment + contract opening expenses.
  const START_FEE_RATE = 0.0642835;

  const moneyFormatter = new Intl.NumberFormat('es-MX', {
    style: 'currency',
    currency: 'MXN',
    minimumFractionDigits: 2,
    maximumFractionDigits: 2
  });

  const numberFormatter = new Intl.NumberFormat('es-MX', {
    minimumFractionDigits: 0,
    maximumFractionDigits: 0
  });

  const form = document.getElementById('quoteForm');
  if (!form) return;

  const fields = {
    clientKey: document.getElementById('clientKey'),
    clientName: document.getElementById('clientName'),
    clientCompany: document.getElementById('clientCompany'),
    clientEmail: document.getElementById('clientEmail'),
    clientPhone: document.getElementById('clientPhone'),
    executiveCode: document.getElementById('executiveCode'),
    advisorName: document.getElementById('advisorName'),
    advisorContact: document.getElementById('advisorContact'),
    assetName: document.getElementById('assetName'),
    assetType: document.getElementById('assetType'),
    assetValue: document.getElementById('assetValue'),
    insuranceValue: document.getElementById('insuranceValue'),
    term: document.getElementById('term'),
    residual: document.getElementById('residual'),
    downPayment: document.getElementById('downPayment')
  };

  const outputs = {
    downPayment: document.getElementById('downPaymentOutput'),
    summaryTitle: document.getElementById('summaryTitle'),
    monthlyTotal: document.getElementById('monthlyTotal'),
    initialTotal: document.getElementById('initialTotal'),
    residualTotal: document.getElementById('residualTotal'),
    insuranceTotal: document.getElementById('insuranceTotal'),
    resultsCount: document.getElementById('resultsCount'),
    resultsTable: document.getElementById('resultsTable')
  };

  let activeStep = 1;
  let lastResults = [];

  function parseAmount(value) {
    const normalized = String(value || '').replace(/[^\d.-]/g, '');
    const amount = Number(normalized);
    return Number.isFinite(amount) ? amount : 0;
  }

  function money(value) {
    return moneyFormatter.format(Number.isFinite(value) ? value : 0);
  }

  function percent(value) {
    return `${Number(value || 0).toFixed(2)}%`;
  }

  function round(value) {
    return Math.round((Number(value) + Number.EPSILON) * 100) / 100;
  }

  function pmt(presentValue, futureValue, months, rate) {
    if (!months || months <= 0) return 0;
    if (!rate) return (presentValue - futureValue) / months;
    const discount = Math.pow(1 + rate, -months);
    return (presentValue - futureValue * discount) * rate / (1 - discount);
  }

  function readData() {
    const assetGross = parseAmount(fields.assetValue.value);
    const insuranceGross = parseAmount(fields.insuranceValue.value);
    const downPct = Number(fields.downPayment.value || 0) / 100;
    const residualPct = Number(fields.residual.value || 0) / 100;
    const selectedTerm = fields.term.value ? Number(fields.term.value) : null;

    return {
      clientKey: fields.clientKey.value.trim(),
      clientName: fields.clientName.value.trim(),
      clientCompany: fields.clientCompany.value.trim(),
      clientEmail: fields.clientEmail.value.trim(),
      clientPhone: fields.clientPhone.value.trim(),
      executiveCode: fields.executiveCode.value.trim(),
      advisorName: fields.advisorName.value.trim(),
      advisorContact: fields.advisorContact.value.trim(),
      assetName: fields.assetName.value.trim(),
      assetType: fields.assetType.value,
      assetGross,
      assetNet: assetGross / (1 + IVA_RATE),
      insuranceGross,
      selectedTerm,
      downPct,
      residualPct
    };
  }

  function computeQuote(data, term) {
    const downNet = data.assetNet * data.downPct;
    const initialGross = data.assetGross * data.downPct + data.assetGross * START_FEE_RATE;
    const initialNet = initialGross / (1 + IVA_RATE);
    const residualNet = data.assetNet * data.residualPct;
    const financedNet = Math.max(data.assetNet - downNet, 0);
    const monthlyNet = pmt(financedNet, residualNet, term, MONTHLY_RATE);
    const monthlyGross = monthlyNet * (1 + IVA_RATE);
    const residualGross = residualNet * (1 + IVA_RATE);

    return {
      term,
      downNet,
      initialGross,
      initialNet,
      initialIva: initialGross - initialNet,
      residualNet,
      residualGross,
      residualIva: residualGross - residualNet,
      financedNet,
      monthlyNet,
      monthlyIva: monthlyGross - monthlyNet,
      monthlyGross
    };
  }

  function getTerms(data) {
    return data.selectedTerm ? [data.selectedTerm] : AVAILABLE_TERMS;
  }

  function preferredResult(data, results) {
    if (!results.length) return null;
    if (data.selectedTerm) return results.find((result) => result.term === data.selectedTerm) || results[0];
    return results.find((result) => result.term === 48) || results[0];
  }

  function renderQuote() {
    const data = readData();
    const terms = getTerms(data);
    lastResults = terms.map((term) => computeQuote(data, term));
    const featured = preferredResult(data, lastResults);

    outputs.downPayment.textContent = `${Math.round(data.downPct * 100)}%`;
    outputs.summaryTitle.textContent = `${data.assetName || 'Equipo'} · ${featured ? `${featured.term} meses` : 'sin plazo'}`;
    outputs.monthlyTotal.textContent = money(featured ? featured.monthlyGross : 0);
    outputs.initialTotal.textContent = money(featured ? featured.initialGross : 0);
    outputs.residualTotal.textContent = money(featured ? featured.residualGross : 0);
    outputs.insuranceTotal.textContent = money(data.insuranceGross);
    outputs.resultsCount.textContent = lastResults.length === 1 ? '1 opción' : `${lastResults.length} opciones`;
    outputs.resultsTable.innerHTML = lastResults.map((result, index) => `
      <div class="quote-result-row">
        <div>
          <strong>${result.term}</strong>
          <span>meses</span>
        </div>
        <div>
          <strong>${money(result.monthlyGross)}</strong>
          <span>Pago inicial ${money(result.initialGross)}</span>
        </div>
        <button type="button" data-download-pdf="${index}">PDF</button>
      </div>
    `).join('');
  }

  function setStep(step) {
    activeStep = step;
    document.querySelectorAll('[data-step-panel]').forEach((panel) => {
      panel.hidden = panel.getAttribute('data-step-panel') !== String(step);
    });
    document.querySelectorAll('[data-step-button]').forEach((button) => {
      button.classList.toggle('is-active', button.getAttribute('data-step-button') === String(step));
    });
  }

  function validatePanel(step) {
    const panel = document.querySelector(`[data-step-panel="${step}"]`);
    const required = panel ? panel.querySelectorAll('[data-required]') : [];
    let valid = true;
    required.forEach((input) => {
      const field = input.closest('.quote-field');
      const isEmpty = !String(input.value || '').trim();
      const invalidAmount = input.id === 'assetValue' && parseAmount(input.value) <= 0;
      const isInvalid = isEmpty || invalidAmount;
      field && field.classList.toggle('is-invalid', isInvalid);
      if (isInvalid) valid = false;
    });
    return valid;
  }

  function formatAmountInput(input) {
    const value = parseAmount(input.value);
    input.value = value ? numberFormatter.format(value) : '';
  }

  function safe(value, fallback) {
    const text = String(value || '').trim();
    return text || fallback || '[]';
  }

  function formatPdfDate(date) {
    const months = ['ene', 'feb', 'mar', 'abr', 'may', 'jun', 'jul', 'ago', 'sep', 'oct', 'nov', 'dic'];
    const day = String(date.getDate()).padStart(2, '0');
    const month = months[date.getMonth()];
    const year = String(date.getFullYear()).slice(-2);
    return `${day}-${month}-${year}`;
  }

  function escapePdfText(value) {
    return String(value)
      .replace(/[\u2013\u2014]/g, '-')
      .replace(/[^\x00-\xff]/g, '?')
      .replace(/\\/g, '\\\\')
      .replace(/\(/g, '\\(')
      .replace(/\)/g, '\\)');
  }

  function pdfBytesFromString(binary) {
    const bytes = new Uint8Array(binary.length);
    for (let index = 0; index < binary.length; index += 1) {
      bytes[index] = binary.charCodeAt(index) & 0xff;
    }
    return bytes;
  }

  function buildPdf(data, result) {
    let content = '';
    const text = (x, y, value, size) => {
      content += `BT /F1 ${size || 9} Tf ${x} ${y} Td (${escapePdfText(value)}) Tj ET\n`;
    };
    const line = (x1, y1, x2, y2) => {
      content += `${x1} ${y1} m ${x2} ${y2} l S\n`;
    };

    const clientName = safe(data.clientName);
    const company = safe(data.clientCompany, '');
    const reference = safe(data.clientKey);
    const advisor = safe(data.advisorName);
    const contact = safe(data.advisorContact);
    const email = safe(data.clientEmail);
    const executive = safe(data.executiveCode);
    const today = formatPdfDate(new Date());

    text(168, 760, 'UNIRENTA ARRENDAMIENTOS, S.A. DE C.V.', 10);
    text(235, 746, 'Tihuatlan No. 41 - 502', 8);
    text(178, 734, 'Col. San Jeronimo Aculco, 10400 Mexico, CDMX', 8);
    text(226, 722, 'Tel. 555668-0850 y 555668-0840', 8);
    text(226, 710, 'E-mail: correo@unirenta.com.mx', 8);
    text(195, 682, 'COTIZACION DE ARRENDAMIENTO PURO', 11);
    line(38, 672, 574, 672);

    text(38, 646, `No. de Referencia: ${reference}`, 8);
    text(326, 646, `Tipo de activo: ${safe(data.assetType)}`, 8);
    text(486, 646, `Fecha: ${today}`, 8);
    text(38, 624, `Nombre del cliente: ${clientName}`, 8);
    if (company) text(126, 612, company, 8);
    text(38, 592, 'Calle y numero: []', 8);
    text(38, 578, 'Colonia: []', 8);
    text(38, 564, 'Ciudad: []', 8);
    text(360, 578, `Tel.: ${safe(data.clientPhone)}`, 8);
    text(360, 564, `Correo cliente: ${email}`, 8);
    text(38, 542, `Atendido por: ${advisor}`, 8);
    text(360, 542, `Contacto: ${contact}`, 8);
    text(38, 528, `Codigo ejecutivo: ${executive}`, 8);

    text(38, 498, `Equipo: ${safe(data.assetName)}`, 9);
    text(402, 498, `Valor con I.V.A.: ${money(data.assetGross)}`, 9);
    line(38, 486, 574, 486);

    text(38, 462, 'A la firma del contrato se pagara:', 9);
    text(236, 438, 'Valor Neto', 8);
    text(346, 438, 'I.V.A.', 8);
    text(456, 438, 'Valor Total', 8);
    line(220, 432, 548, 432);

    text(54, 412, 'a) Pago Inicial:', 9);
    text(236, 412, money(round(result.initialNet)), 9);
    text(346, 412, money(round(result.initialIva)), 9);
    text(456, 412, money(round(result.initialGross)), 9);

    text(236, 386, money(round(result.monthlyNet)), 9);
    text(346, 386, money(round(result.monthlyIva)), 9);
    text(456, 386, money(round(result.monthlyGross)), 9);
    text(54, 386, 'b) Mensualidades:', 9);
    text(70, 372, `${result.term} mensualidades`, 8);

    text(38, 334, 'Al termino del contrato, la arrendataria podra optar por:', 9);
    text(54, 310, 'Comprar el equipo a valor comercial menos bonificaciones:', 8);
    text(72, 294, `Valor Residual: ${money(round(result.residualNet))} mas I.V.A.`, 8);
    text(54, 270, 'Firmar un nuevo contrato de arrendamiento puro a partir del Valor Residual.', 8);
    text(54, 246, 'Devolver el equipo en buenas condiciones a la arrendadora.', 8);

    text(38, 210, 'Notas:', 9);
    text(54, 194, '1) El seguro del equipo debera ser contratado a traves de la arrendadora con cargo a la arrendataria.', 7);
    text(54, 180, `2) El seguro anual cobertura amplia de contado para este equipo: ${money(data.insuranceGross)}`, 7);
    text(54, 166, '3) Seguro multianual financiado cobertura amplia al plazo del contrato, pago mensual: []', 7);
    text(54, 152, '4) Seguro financiado con poliza multianual, coberturas de 100%, 80% y 75% de valor factura.', 7);
    text(54, 138, '5) La renta es fija.', 7);
    text(54, 124, '6) Esta cotizacion requiere de autorizacion y podra ser modificada sin previo aviso.', 7);

    text(86, 74, 'Atentamente', 9);
    text(444, 74, 'Conforme', 9);
    line(54, 52, 230, 52);
    line(374, 52, 548, 52);
    text(58, 38, 'Unirenta Arrendamientos, S.A. de C.V.', 8);
    text(430, 38, clientName, 8);

    const objects = [
      '',
      '<< /Type /Catalog /Pages 2 0 R >>',
      '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
      '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >>',
      '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>',
      `<< /Length ${content.length} >>\nstream\n${content}endstream`
    ];

    let pdf = '%PDF-1.4\n';
    const offsets = [0];
    for (let index = 1; index < objects.length; index += 1) {
      offsets[index] = pdf.length;
      pdf += `${index} 0 obj\n${objects[index]}\nendobj\n`;
    }
    const xref = pdf.length;
    pdf += `xref\n0 ${objects.length}\n0000000000 65535 f \n`;
    for (let index = 1; index < objects.length; index += 1) {
      pdf += `${String(offsets[index]).padStart(10, '0')} 00000 n \n`;
    }
    pdf += `trailer\n<< /Size ${objects.length} /Root 1 0 R >>\nstartxref\n${xref}\n%%EOF`;
    return pdfBytesFromString(pdf);
  }

  function downloadPdf(result) {
    const data = readData();
    const bytes = buildPdf(data, result);
    const blob = new Blob([bytes], { type: 'application/pdf' });
    const url = URL.createObjectURL(blob);
    const link = document.createElement('a');
    const asset = safe(data.assetName, 'equipo').replace(/[^\w-]+/g, '_').replace(/^_+|_+$/g, '');
    const stamp = new Date().toISOString().replace(/[-:T]/g, '').slice(0, 12);
    link.href = url;
    link.download = `UNIRENTA - COTIZACION ${asset}_${stamp}.pdf`;
    document.body.appendChild(link);
    link.click();
    link.remove();
    window.setTimeout(() => URL.revokeObjectURL(url), 1000);
  }

  document.querySelectorAll('[data-step-button]').forEach((button) => {
    button.addEventListener('click', () => {
      const target = Number(button.getAttribute('data-step-button'));
      if (target === 2 && !validatePanel(1)) return;
      setStep(target);
    });
  });

  document.querySelector('[data-next-step]').addEventListener('click', () => {
    if (!validatePanel(1)) return;
    setStep(2);
  });

  document.querySelector('[data-prev-step]').addEventListener('click', () => {
    setStep(1);
  });

  document.getElementById('generateQuote').addEventListener('click', () => {
    if (!validatePanel(2)) return;
    renderQuote();
    const data = readData();
    if (data.selectedTerm && lastResults.length) {
      downloadPdf(lastResults[0]);
    } else {
      document.querySelector('.quote-results').scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }
  });

  outputs.resultsTable.addEventListener('click', (event) => {
    const button = event.target.closest('[data-download-pdf]');
    if (!button) return;
    const index = Number(button.getAttribute('data-download-pdf'));
    if (lastResults[index]) downloadPdf(lastResults[index]);
  });

  Object.values(fields).forEach((field) => {
    field.addEventListener('input', renderQuote);
    field.addEventListener('change', renderQuote);
  });

  [fields.assetValue, fields.insuranceValue].forEach((field) => {
    field.addEventListener('blur', () => {
      formatAmountInput(field);
      renderQuote();
    });
  });

  renderQuote();
})();
