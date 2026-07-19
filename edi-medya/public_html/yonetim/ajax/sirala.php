<?php
/**
 * Sürükle-bırak sıralama kaydı (tablo bazlı, whitelist'li).
 * POST JSON: {"tablo": "unluler"|"hizmetler", "sira": [id, id, ...]}
 *            — dizideki konum = yeni sira değeri; tablo verilmezse "unluler".
 * CSRF: X-CSRF başlığı. Dönüş: {"ok":true} veya {"ok":false,"hata":"..."}.
 */

require_once __DIR__ . '/../inc/auth.php';

header('Content-Type: application/json; charset=utf-8');

if (!girisYapildi()) {
    http_response_code(401);
    echo json_encode(['ok' => false, 'hata' => 'Oturum yok.']);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'hata' => 'Sadece POST.']);
    exit;
}
csrf_dogrula();

$govde = json_decode(file_get_contents('php://input'), true);
$tablo = $govde['tablo'] ?? 'unluler';
if (!in_array($tablo, ['unluler', 'hizmetler'], true)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'hata' => 'Geçersiz tablo.']);
    exit;
}
$idler = $govde['sira'] ?? null;
if (!is_array($idler) || $idler === [] || array_filter($idler, fn($v) => !is_int($v) && !ctype_digit((string)$v))) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'hata' => 'Geçersiz sıra listesi.']);
    exit;
}

$pdo = db();
$pdo->beginTransaction();
try {
    $st = $pdo->prepare("UPDATE $tablo SET sira = ? WHERE id = ?");
    foreach (array_values($idler) as $konum => $unluId) {
        $st->execute([$konum + 1, (int)$unluId]);
    }
    $pdo->commit();
} catch (Throwable $e) {
    $pdo->rollBack();
    http_response_code(500);
    echo json_encode(['ok' => false, 'hata' => 'Kayıt başarısız.']);
    exit;
}

echo json_encode(['ok' => true]);
