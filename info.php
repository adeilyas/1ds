<?php
// Konfigurasi Standar Minimal (Prediksi Laravel 13)
$min_php = "8.3.0";
$required_extensions = [
    'bcmath', 'ctype', 'curl', 'dom', 'fileinfo', 
    'filter', 'hash', 'mbstring', 'openssl', 'pcre', 
    'pdo', 'session', 'tokenizer', 'xml', 'zip'
];

function getCheck($condition) {
    return $condition ? "<span style='color: #22c55e;'>✔</span>" : "<span style='color: #ef4444;'>✘</span>";
}

echo "<style>
    body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f0f2f5; padding: 40px; }
    .container { max-width: 600px; background: white; margin: auto; padding: 30px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
    h1 { text-align: center; color: #1a202c; margin-bottom: 30px; border-bottom: 2px solid #3b82f6; padding-bottom: 10px; }
    .item { display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #f1f5f9; }
    .label { font-weight: 600; color: #4a5568; }
    .status { font-weight: bold; font-size: 1.2em; }
    .ext-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 5px; margin-top: 10px; }
    .ext-item { font-size: 0.9em; background: #f8fafc; padding: 5px 10px; border-radius: 5px; border: 1px solid #e2e8f0; }
</style>";

echo "<div class='container'>";
echo "<h1>Laravel 13 Ready?</h1>";

// --- CEK CORE TOOLING ---
echo "<h3>Core Environment</h3>";

// PHP
$php_ok = version_compare(PHP_VERSION, $min_php, '>=');
echo "<div class='item'><span class='label'>PHP Version (" . PHP_VERSION . ") min: $min_php</span> <span class='status'>" . getCheck($php_ok) . "</span></div>";

// Composer
$composer_out = shell_exec('composer --version 2>&1');
$composer_ok = str_contains($composer_out, 'Composer version');
echo "<div class='item'><span class='label'>Composer Installed</span> <span class='status'>" . getCheck($composer_ok) . "</span></div>";

// Node.js
$node_out = shell_exec('node -v 2>&1');
$node_ok = (bool)$node_out;
echo "<div class='item'><span class='label'>Node.js Installed (" . trim($node_out) . ")</span> <span class='status'>" . getCheck($node_ok) . "</span></div>";

// Database
try {
    $db = new PDO("mysql:host=localhost", "root", "");
    $db_ok = true;
} catch (Exception $e) { $db_ok = false; }
echo "<div class='item'><span class='label'>Database Connection (MySQL)</span> <span class='status'>" . getCheck($db_ok) . "</span></div>";

// --- CEK EXTENSIONS ---
echo "<h3>PHP Extensions</h3>";
echo "<div class='ext-grid'>";
foreach ($required_extensions as $ext) {
    $has_ext = extension_loaded($ext);
    echo "<div class='ext-item'>" . getCheck($has_ext) . " $ext</div>";
}
echo "</div>";

// KESIMPULAN
if ($php_ok && $composer_ok && $node_ok && $db_ok) {
    echo "<div style='margin-top:30px; background:#dcfce7; color:#166534; padding:15px; border-radius:8px; text-align:center; font-weight:bold;'>🚀 SERVER ANDA SIAP UNTUK LARAVEL 13!</div>";
} else {
    echo "<div style='margin-top:30px; background:#fee2e2; color:#991b1b; padding:15px; border-radius:8px; text-align:center; font-weight:bold;'>⚠️ BEBERAPA KOMPONEN PERLU DIPERBAIKI.</div>";
}

echo "</div>";
