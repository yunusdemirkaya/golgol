<?php
// GolGol sunucu rölesi: doğrudan WebRTC kurulamayan oyuncuların (mobil veri, katı NAT) paketleri
// posta kutusu dosyalarıyla taşınır. POST {me, out:[{to,d}]}: out alıcıların kutusuna eklenir,
// yanıt olarak me'nin kutusundaki [{f,d}] mesajlar döner ve kutu boşalır.
header('Content-Type: application/json');
header('Cache-Control: no-store');
$in = json_decode(file_get_contents('php://input', false, null, 0, 131072));   // nesne olarak: {} [] ye dönüşmesin
$ok = fn($id) => is_string($id) && preg_match('/^[A-Za-z0-9-]{1,64}$/', $id);
if (!is_object($in) || !$ok($in->me ?? null)) { http_response_code(400); exit('[]'); }

$dir = __DIR__ . '/data/relay';
if (!is_dir($dir)) { @mkdir($dir, 0755, true); @file_put_contents("$dir/.htaccess", "Require all denied\n"); }
$me = $in->me;

foreach (array_slice(is_array($in->out ?? null) ? $in->out : [], 0, 100) as $m) {
    if (!is_object($m) || !$ok($m->to ?? null) || !isset($m->d) || $m->to === $me) continue;
    $f = "$dir/{$m->to}.q";
    if (@filesize($f) > 262144) continue;   // alıcı okumuyor: kutu taşmasın
    file_put_contents($f, json_encode(['f' => $me, 'd' => $m->d]) . "\n", FILE_APPEND | LOCK_EX);
}

$out = [];
$f = "$dir/$me.q";
if (is_file($f) && ($h = fopen($f, 'c+'))) {
    flock($h, LOCK_EX);
    $s = stream_get_contents($h);
    ftruncate($h, 0);
    flock($h, LOCK_UN);
    fclose($h);
    foreach (explode("\n", $s) as $l) if ($l !== '' && ($j = json_decode($l))) $out[] = $j;
}
// terk edilmiş kutular arada bir silinir
if (mt_rand(0, 300) === 0) foreach (glob("$dir/*.q") ?: [] as $q) if (filemtime($q) < time() - 180) @unlink($q);
echo json_encode($out);
