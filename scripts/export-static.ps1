# Ekspor presentasi Laravel menjadi situs statis di folder docs/.
# Folder docs/ dipakai GitHub Pages (Settings -> Pages -> branch main, folder /docs).
# Jalankan dari folder proyek:  powershell -ExecutionPolicy Bypass -File scripts\export-static.ps1
$ErrorActionPreference = 'Stop'

$root = Split-Path -Parent $PSScriptRoot
$docs = Join-Path $root 'docs'
$server = Start-Process php -ArgumentList '-S', '127.0.0.1:8123', '-t', 'public' -WorkingDirectory $root -PassThru -WindowStyle Hidden

try {
    Start-Sleep -Seconds 2
    $response = Invoke-WebRequest -Uri 'http://127.0.0.1:8123/' -UseBasicParsing -TimeoutSec 20

    New-Item -ItemType Directory -Force -Path $docs | Out-Null
    [System.IO.File]::WriteAllText(
        (Join-Path $docs 'index.html'),
        $response.Content,
        (New-Object System.Text.UTF8Encoding($false))
    )
    $destAssets = Join-Path $docs 'assets'
    if (Test-Path $destAssets) { Remove-Item -Recurse -Force $destAssets }
    Copy-Item (Join-Path $root 'public\assets') $destAssets -Recurse -Force
    Copy-Item (Join-Path $root 'public\favicon.ico') (Join-Path $docs 'favicon.ico') -Force
    Copy-Item (Join-Path $root 'public\robots.txt') (Join-Path $docs 'robots.txt') -Force
    New-Item -ItemType File -Force -Path (Join-Path $docs '.nojekyll') | Out-Null

    Write-Host 'Selesai: docs/index.html dan asetnya sudah diperbarui.'
    Write-Host 'Langkah berikutnya: git add docs && git commit -m "Perbarui situs statis" && git push'
}
finally {
    Stop-Process -Id $server.Id -Force -ErrorAction SilentlyContinue
}
