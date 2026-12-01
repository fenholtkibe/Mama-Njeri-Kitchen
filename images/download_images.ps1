# Downloads the website images from Unsplash into this images folder.
# Run in PowerShell from inside the images folder:
#   powershell -ExecutionPolicy Bypass -File .\download_images.ps1

$images = @{
  "hero.jpg"      = "https://images.unsplash.com/photo-1547592180-85f173990554?auto=format&fit=crop&w=1800&q=80"
  "about.jpg"     = "https://images.unsplash.com/photo-1556911220-bff31c812dba?auto=format&fit=crop&w=1000&q=80"
  "gallery-1.jpg" = "https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&w=700&q=80"
  "gallery-2.jpg" = "https://images.unsplash.com/photo-1547592180-85f173990554?auto=format&fit=crop&w=700&q=80"
  "gallery-3.jpg" = "https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=700&q=80"
  "gallery-4.jpg" = "https://images.unsplash.com/photo-1512058564366-18510be2db19?auto=format&fit=crop&w=700&q=80"
  "gallery-5.jpg" = "https://images.unsplash.com/photo-1555939594-58d7cb561ad1?auto=format&fit=crop&w=700&q=80"
  "gallery-6.jpg" = "https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=700&q=80"
  "offer.jpg"     = "https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&w=1000&q=80"
}

foreach ($name in $images.Keys) {
  try {
    Invoke-WebRequest -Uri $images[$name] -OutFile (Join-Path $PSScriptRoot $name) -UseBasicParsing
    Write-Host "Downloaded $name" -ForegroundColor Green
  } catch {
    Write-Host "FAILED: $name - download a replacement manually and save it with this name" -ForegroundColor Red
  }
}
