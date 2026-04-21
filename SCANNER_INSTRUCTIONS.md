# Camera scanner — local dependency

If the QR scanner doesn't load in the browser, download the `html5-qrcode` library to `public/js` so the app can fall back to a local copy.

PowerShell (Windows):
```powershell
mkdir -Force public\js
Invoke-WebRequest -Uri "https://unpkg.com/html5-qrcode@2.3.4/dist/html5-qrcode.min.js" -OutFile "public\js\html5-qrcode.min.js"
```

Git Bash / WSL / curl:
```bash
mkdir -p public/js
curl -L -o public/js/html5-qrcode.min.js "https://unpkg.com/html5-qrcode@2.3.4/dist/html5-qrcode.min.js"
```

After downloading, refresh the dashboard page and click "Mulai". The UI shows `Library: loaded from local file` when successful.
