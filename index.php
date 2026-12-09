<?php
$containerId = gethostname();
$phpVersion  = phpversion();
$mysqlReady  = extension_loaded('pdo_mysql') ? 'ENABLED ✓' : 'NOT LOADED ✕';
$serverTime  = date('H:i:s');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Live Container Demo</title>
  <style>
    body { background: #0f0e26; color: #e2e8f0; font-family: monospace; text-align: center; padding-top: 40px; }
    .card { border: 2px solid #00ffcc; background: #17163b; display: inline-block; padding: 30px 45px; border-radius: 12px; text-align: left; max-width: 480px; }
    h1 { color: #00ffcc; margin-top: 0; text-align: center; }
    .meme { width: 100%; max-height: 240px; object-fit: contain; border-radius: 8px; margin-bottom: 15px; display: block; }
    .tag { color: #fbbf24; font-weight: bold; }
    .ok  { color: #4ade80; font-weight: bold; }
  </style>
</head>
<body>
  <div class="card">
    <h1>It Works on My Container!</h1>
    <img src="https://miro.medium.com/v2/1*F-eut6f66_38GDLGkxAJsg.png" alt="Docker Meme" class="meme">
    <p><span class="tag">Container ID:</span> <?= $containerId ?></p>
    <p><span class="tag">Runtime:</span> PHP <?= $phpVersion ?> + Apache</p>
    <p><span class="tag">PDO MySQL Driver:</span> <span class="ok"><?= $mysqlReady ?></span></p>
    <p><span class="tag">Live Server Time:</span> <?= $serverTime ?></p>
  </div>
</body>
</html>