<!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($bio['title']) ?></title>
<meta name="description" content="<?= e($bio['description'] !== '' ? $bio['description'] : $bio['title']) ?>">
<meta property="og:title" content="<?= e($bio['title']) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;600;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
</head>
<body>
<div class="bio-page" style="--bio:<?= e($bio['color']) ?>">
  <div class="bio-card">
    <div class="bio-avatar"><?= e(mb_strtoupper(mb_substr($bio['title'], 0, 1))) ?></div>
    <h1><?= e($bio['title']) ?></h1>
    <?php if ($bio['description'] !== ''): ?><p><?= nl2br(e($bio['description'])) ?></p><?php endif; ?>
    <?php foreach ($items as $it): ?>
      <a class="bio-link" href="<?= e(short_url((string)$it['code'])) ?>" target="_blank" rel="noopener nofollow"><?= e($it['label']) ?></a>
    <?php endforeach; ?>
    <div class="bio-foot">Tạo bằng <a href="/"><?= e(cfg('site_name')) ?></a></div>
  </div>
</div>
</body>
</html>
