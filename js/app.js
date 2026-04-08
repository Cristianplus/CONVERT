(function() {
  const toggle = document.getElementById('theme-toggle');
  const html = document.documentElement;

  const saved = localStorage.getItem('theme');
  if (saved === 'light') {
    html.setAttribute('data-theme', 'light');
    toggle.checked = true;
  }

  toggle.addEventListener('change', () => {
    if (toggle.checked) {
      html.setAttribute('data-theme', 'light');
      localStorage.setItem('theme', 'light');
    } else {
      html.removeAttribute('data-theme');
      localStorage.setItem('theme', 'dark');
    }
  });

  const input = document.getElementById('file-input');
  const display = document.getElementById('file-name-display');
  const nameText = document.getElementById('file-name-text');
  const dropzone = document.getElementById('dropzone');
  const form = document.getElementById('conv-form');
  const btnSub = document.getElementById('btn-submit');
  const progress = document.getElementById('progress-wrap');
  const alertContainer = document.getElementById('alert-container');

  function showAlert(type, msg) {
    const icon = type === 'success' ? '&#10003;' : '!';
    alertContainer.innerHTML = '<div class="alert alert-' + type + '"><span>' + icon + '</span><div>' + msg + '</div></div>';
  }

  function clearAlerts() {
    alertContainer.innerHTML = '';
  }

  input.addEventListener('change', () => {
    if (input.files[0]) {
      nameText.textContent = input.files[0].name;
      display.style.display = 'flex';
      display.classList.remove('hidden');
    }
  });

  ['dragover','dragenter'].forEach(e => dropzone.addEventListener(e, ev => {
    ev.preventDefault();
    dropzone.classList.add('drag-over');
  }));

  ['dragleave','drop'].forEach(e => dropzone.addEventListener(e, ev => {
    ev.preventDefault();
    dropzone.classList.remove('drag-over');
    if (ev.dataTransfer && ev.dataTransfer.files[0]) {
      input.files = ev.dataTransfer.files;
      nameText.textContent = ev.dataTransfer.files[0].name;
      display.style.display = 'flex';
      display.classList.remove('hidden');
    }
  }));

  form.addEventListener('submit', (e) => {
    e.preventDefault();
    
    if (!input.files[0]) {
      showAlert('error', 'Selecciona un archivo primero.');
      return;
    }

    btnSub.disabled = true;
    btnSub.textContent = 'Convirtiendo…';
    progress.style.display = 'block';
    clearAlerts();

    const formData = new FormData();
    formData.append('documento', input.files[0]);
    formData.append('formato', 'pdf');

    fetch('convert.php', {
      method: 'POST',
      body: formData
    })
    .then(res => {
      if (res.redirected) {
        const url = new URL(res.url);
        return { success: true, file: url.searchParams.get('file') };
      }
      const url = new URL(res.url);
      if (url.searchParams.has('error')) {
        return { success: false, error: url.searchParams.get('error') };
      }
      if (url.searchParams.has('file')) {
        return { success: true, file: url.searchParams.get('file') };
      }
      return { success: false, error: 'Error desconocido' };
    })
    .then(data => {
      progress.style.display = 'none';
      if (data.success) {
        showAlert('success', '¡Conversión completada!');
        btnSub.textContent = 'Descargar';
        btnSub.disabled = false;
        btnSub.onclick = () => {
          window.location.href = 'download.php?file=' + encodeURIComponent(data.file);
        };
      } else {
        showAlert('error', data.error || 'La conversion fallo.');
        btnSub.disabled = false;
        btnSub.textContent = 'Convertir a PDF';
      }
    })
    .catch(err => {
      progress.style.display = 'none';
      showAlert('error', 'Error de conexion.');
      btnSub.disabled = false;
      btnSub.textContent = 'Convertir a PDF';
    });
  });
})();
