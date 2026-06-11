@echo off
echo Creating refresh shortcut on desktop...
powershell -Command "$WshShell = New-Object -comObject WScript.Shell; $Shortcut = $WshShell.CreateShortcut([Environment]::GetFolderPath('Desktop') + '\Refresh Absensi.lnk'); $Shortcut.TargetPath = '%~dp0refresh.bat'; $Shortcut.WorkingDirectory = '%~dp0'; $Shortcut.Save()"
echo Done!
pause 