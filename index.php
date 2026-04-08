<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>DocConvert — Conversor de Documentos</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="theme-toggle">
  <span class="toggle-label">Tema</span>
  <label class="switch">
    <input type="checkbox" id="theme-toggle">
    <span class="slider"></span>
  </label>
</div>

<div class="wrap">
  <header>
    <div class="badge">docxConvert v1.0.2</div>
    <h1>Convierte<br>tu <span>documento.</span></h1>
    <p class="subtitle">Word (DOCX/DOC) a PDF — directo en tu servidor local.</p>
  </header>

  <div id="alert-container"></div>

  <div class="card" id="form-card">
    <form id="conv-form">
      <div class="step-label" data-n="1">Selecciona tu archivo</div>
      <div class="dropzone" id="dropzone">
        <input type="file" name="documento" id="file-input" accept=".docx,.doc" required>
        <span class="dz-icon">📂</span>
        <div class="dz-label">Arrastra aqui o haz clic para seleccionar</div>
        <div class="dz-hint">.docx &nbsp;·&nbsp; .doc</div>
      </div>
      <div id="file-name-display" class="file-name-display hidden">
        <span class="file-icon">📄</span>
        <span id="file-name-text">—</span>
      </div>

      <div class="divider"></div>

      <div class="step-label" data-n="2">Formato de salida</div>

      <button type="submit" class="btn" id="btn-submit">Convertir a PDF</button>

      <div id="progress-wrap">
        <div class="progress-bar-bg">
          <div class="progress-bar-fill"></div>
        </div>
        <div class="progress-text">Procesando conversion, por favor espera…</div>
      </div>
    </form>
  </div>

  <div class="info-box">
    <strong>Como funciona?</strong> El archivo se procesa localmente usando LibreOffice. No se sube nada a internet, garantizando privacidad y seguridad. Recuerda que el servidor debe tener LibreOffice instalado y configurado para que la conversion funcione correctamente. 
  </div>

  <footer>
    <span>AppServ · PHP</span>
    <span>conversor</span>
  </footer>
</div>

<script src="js/app.js"></script>
</body>
</html>
