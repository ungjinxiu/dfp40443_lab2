<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';
$workshops = getWorkshops();
$totalFee = totalFee($workshops);
?>
<!DOCTYPE html>
<html lang="ms">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title><?= htmlspecialchars(APP_NAME) ?></title>
 <link rel="stylesheet"
 href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
 <main class="container py-4">
 <h1 class="h3"><?= htmlspecialchars(APP_NAME) ?> (Versi <?= htmlspecialchars(APP_VERSION) ?>)</h1>
 <div class="table-responsive">
 <table class="table table-bordered">
 <thead>
 <tr><th>Kod</th><th>Nama Bengkel</th><th>Jam</th><th>Yuran</th></tr>
 </thead>
 <tbody>
 <?php foreach ($workshops as $w): ?>
 <tr>
 <td><?= htmlspecialchars($w['code']) ?></td>
<td><?= htmlspecialchars($w['title']) ?></td>
<td><?= (int) $w['hours'] ?></td>
<td><?= htmlspecialchars(formatRinggit((float) $w['fee'])) ?></td>
 </tr>
 <?php endforeach; ?>
 </tbody>
 </table>
 <p class="fw-bold mt-2">Jumlah Yuran / Total Fee: <?= htmlspecialchars(formatRinggit($totalFee)) ?></p>
 </div>
 </main>
</body>
</html>