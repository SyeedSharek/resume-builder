@echo off
REM Run the PowerShell script to create Desktop shortcuts for Telanet Hub
powershell -NoProfile -ExecutionPolicy Bypass -File "%~dp0create_shortcuts.ps1"
pause