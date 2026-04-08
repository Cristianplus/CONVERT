# DocConvert — Conversor Word ↔ PDF
### Para AppServ (Apache + PHP 7.3 + MySQL) en Windows

---

## 📁 Instalación

1. Copia toda la carpeta `conversor/` a:
   ```
   C:\AppServ\www\conversor\
   ```

2. Asegúrate de que existan estas subcarpetas (créalas si no existen):
   ```
   C:\AppServ\www\conversor\uploads\
   C:\AppServ\www\conversor\converted\
   ```

3. Abre en tu navegador:
   ```
   http://localhost/conversor/
   ```

---

## ⚙️ Requisito indispensable: LibreOffice

Este proyecto usa **LibreOffice** para hacer las conversiones de formato.
Es gratuito y muy confiable.

### Cómo instalar LibreOffice:
1. Ve a: https://www.libreoffice.org/download/libreoffice/
2. Descarga la versión para **Windows (64-bit)**
3. Instala normalmente (siguiente → siguiente → instalar)
4. Ruta por defecto:
   ```
   C:\Program Files\LibreOffice\program\soffice.exe
   ```
   El script detecta esta ruta automáticamente.

---

## 🔄 Conversiones soportadas

| Archivo de entrada | Formato de salida | Estado   |
|--------------------|-------------------|----------|
| .docx              | PDF               | ✅ Sí    |
| .doc               | PDF               | ✅ Sí    |
| .pdf               | DOCX              | ✅ Sí*   |

> *La calidad de PDF→DOCX depende del PDF. PDFs con texto seleccionable
> se convierten bien. PDFs escaneados (imágenes) pueden tener resultados
> variables — para esos se necesitaría OCR adicional.

---

## 🛡️ Seguridad implementada

- Validación de extensión + tipo MIME real del archivo
- Límite de tamaño: 20 MB por archivo
- Nombre del archivo sanitizado (sin caracteres peligrosos)
- Archivos temporales eliminados automáticamente después de 1 hora
- Bloqueo de acceso directo a carpeta `uploads/` vía .htaccess
- Sin base de datos necesaria

---

## 🐛 Solución de problemas

### "La conversión falló"
- Verifica que LibreOffice esté instalado
- Revisa el archivo `converted/last_error.log` para ver el error exacto
- Asegúrate de que el usuario de Apache tenga permisos de ejecución

### "No se pudo guardar el archivo"
- La carpeta `uploads/` necesita permisos de escritura
- Clic derecho → Propiedades → Seguridad → dar control total a "Todos"

### El .htaccess no funciona
- En AppServ, habilita `mod_rewrite`:
  Abre `C:\AppServ\Apache24\conf\httpd.conf`
  Busca `AllowOverride None` y cámbialo a `AllowOverride All`
  Reinicia Apache desde el panel de AppServ

---

## 📂 Estructura del proyecto

```
conversor/
├── index.php       ← Interfaz principal
├── convert.php     ← Lógica de conversión
├── download.php    ← Descarga segura del resultado
├── .htaccess       ← Seguridad y límites PHP
├── uploads/        ← Archivos subidos (temporal)
├── converted/      ← Archivos convertidos (se limpian solos)
└── README.md       ← Este archivo
```

---

Hecho con PHP 7.3 · Apache · LibreOffice · Sin dependencias externas.
