<?php
// Açık oda listesi. Odayı kuran oyuncu 5 sn'de bir kalp atışı yollar; 20 sn sessiz kalan oda listeden düşer.
// GET: listeyi verir. POST {id,n,p,m,g,k,d,c,gk,f,z} ekler/günceller, {id,bye:1} siler.
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
$file = __DIR__ . '/data/rooms.json';
if (!is_dir(dirname($file))) mkdir(dirname($file), 0755, true);
$h = fopen($file, 'c+');
flock($h, LOCK_EX);
$rooms = json_decode(stream_get_contents($h) ?: '[]', true) ?: [];
$now = time();
$rooms = array_filter($rooms, fn($r) => $now - $r['t'] < 20);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $d = json_decode(file_get_contents('php://input'), true) ?: [];
    $id = (string)($d['id'] ?? '');
    if (preg_match('/^golgol-v2-(oda-[A-Z]{4}|lobi)$/', $id)) {
        if (!empty($d['bye'])) unset($rooms[$id]);
        elseif (isset($rooms[$id]) || count($rooms) < 100) $rooms[$id] = [
            'id' => $id,
            'n' => mb_substr(trim(strip_tags((string)($d['n'] ?? ''))), 0, 28),
            'p' => max(1, min(8, (int)($d['p'] ?? 1))),
            'm' => max(2, min(8, (int)($d['m'] ?? 4))),
            'g' => empty($d['g']) ? 0 : 1,
            'k' => empty($d['k']) ? 0 : 1,
            'd' => in_array((int)($d['d'] ?? 2), [2, 3, 5]) ? (int)$d['d'] : 2,
            'c' => empty($d['c']) ? 0 : 1,
            'gk' => empty($d['gk']) ? 0 : 1,
            'f' => max(0, min(2, (int)($d['f'] ?? 0))),
            'z' => max(0, min(2, (int)($d['z'] ?? 1))),
            't' => $now,
        ];
    }
}
ftruncate($h, 0);
rewind($h);
fwrite($h, json_encode($rooms, JSON_UNESCAPED_UNICODE));
fflush($h);
flock($h, LOCK_UN);
fclose($h);
echo json_encode(array_values(array_map(fn($r) => array_diff_key($r, ['t' => 1]), $rooms)), JSON_UNESCAPED_UNICODE);
