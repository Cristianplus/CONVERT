@echo off
cd /d "C:\Program Files\LibreOffice\program"
start /b /wait soffice.exe --headless --convert-to %1 --outdir "%2" "%3"
