<?php
// Imagen de prueba dinámica para Docker
header('Content-Type: image/svg+xml');
header('Cache-Control: no-cache');
header('Access-Control-Allow-Origin: *');

echo '<?xml version="1.0" encoding="UTF-8"?>
<svg width="300" height="200" xmlns="http://www.w3.org/2000/svg">
  <rect width="100%" height="100%" fill="#28a745"/>
  <circle cx="150" cy="100" r="50" fill="#ffffff"/>
  <text x="150" y="105" font-family="Arial" font-size="16" fill="#28a745" text-anchor="middle" font-weight="bold">DOCKER</text>
  <text x="150" y="125" font-family="Arial" font-size="12" fill="#28a745" text-anchor="middle">FIXED!</text>
  <text x="150" y="175" font-family="Arial" font-size="10" fill="#ffffff" text-anchor="middle">Generated: ' . date('H:i:s') . '</text>
</svg>';
?>