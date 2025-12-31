# PowerShell script to create Desktop shortcuts for VSCode and CMD pointing to the Telanet Hub folder
$folder = 'D:\laragon\www\telanet-hub'
$desktop = [Environment]::GetFolderPath('Desktop')

# Locate VS Code executable (user-installed or system-installed)
$codePath = Join-Path $env:LOCALAPPDATA 'Programs\Microsoft VS Code\Code.exe'
if (!(Test-Path $codePath)) {
    $codePath = 'C:\Program Files\Microsoft VS Code\Code.exe'
}

$ws = New-Object -ComObject WScript.Shell

# Create VS Code shortcut
$vscShortcut = $ws.CreateShortcut((Join-Path $desktop 'Telanet Hub - VSCode.lnk'))
$vscShortcut.TargetPath = $codePath
$vscShortcut.Arguments = "`"$folder`""
$vscShortcut.WorkingDirectory = $folder
$vscShortcut.IconLocation = $codePath
$vscShortcut.Save()

# Create CMD shortcut (starts with the folder as 'Start in')
$cmdShortcut = $ws.CreateShortcut((Join-Path $desktop 'Telanet Hub - CMD.lnk'))
$cmdShortcut.TargetPath = Join-Path $env:windir 'System32\cmd.exe'
$cmdShortcut.WorkingDirectory = $folder
$cmdShortcut.IconLocation = "$env:windir\System32\cmd.exe"
$cmdShortcut.Save()

Write-Output "Shortcuts created on Desktop: 'Telanet Hub - VSCode.lnk' and 'Telanet Hub - CMD.lnk'."