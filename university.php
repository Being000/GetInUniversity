<?php
require_once __DIR__ . "/data.php";

$id = isset($_GET["id"]) ? $_GET["id"] : "";
$id = strtolower(trim($id));

$uni = $universities[$id] ?? null;

function h($str) {
  return htmlspecialchars($str ?? "", ENT_QUOTES, "UTF-8");
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?php echo $uni ? h($uni["short"]) . " — GetItUniversity" : "ВУЗ не найден"; ?></title>
  <link rel="stylesheet" href="styles.css" />
</head>
<body>

<header class="topbar">
  <div class="container topbar__inner">
    <a class="brand brand--link" href="index.php">
      <div class="brand__logo">GIU</div>
      <div class="brand__text">
        <div class="brand__name">GetItUniversity</div>
        <div class="brand__sub">Вернуться к каталогу</div>
      </div>
    </a>
  </div>
</header>

<main class="container">
  <?php if (!$uni): ?>
    <section class="notfound">
      <h1>ВУЗ не найден</h1>
      <p class="muted">Проверь ссылку или вернись в каталог.</p>
      <a class="btn" href="index.php">На главную</a>
    </section>
  <?php else: ?>
    <section class="uni-hero">
      <div class="uni-hero__logo"><?php echo h($uni["logo"]); ?></div>
      <div class="uni-hero__info">
        <div class="uni-hero__short"><?php echo h($uni["short"]); ?></div>
        <h1 class="uni-hero__name"><?php echo h($uni["name"]); ?></h1>
        <div class="uni-hero__meta">
          <span class="pill"><?php echo h($uni["city"]); ?></span>
          <span class="pill pill--soft"><?php echo h($uni["tagline"]); ?></span>
        </div>
        <a class="link" href="<?php echo h($uni["website"]); ?>" target="_blank" rel="noreferrer">
          Официальный сайт
        </a>
      </div>
    </section>

    <section class="two-col">
      <div class="box">
        <h3>Описание</h3>
        <p><?php echo h($uni["description"]); ?></p>
      </div>

      <div class="box">
        <h3>Популярные направления (пример)</h3>
        <div class="chips">
          <?php foreach ($uni["programs"] as $p): ?>
            <span class="mini"><?php echo h($p); ?></span>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Блок 360° / Street View (способ 1 — без API-ключа) -->
      <?php if (!empty($uni["streetview_src"])): ?>
        <div class="box">
          <h3>Кампус в 360°</h3>
          <iframe
            src="<?php echo h($uni['streetview_src']); ?>"
            width="100%"
            height="360"
            style="border:0; border-radius: 14px;"
            allowfullscreen=""
            loading="lazy">
          </iframe>
          <p class="muted" style="margin-top:10px;">
            Если панорама не отображается, попробуйте выбрать другую точку Street View рядом с входом.
          </p>
        </div>
      <?php endif; ?>

      <div class="box">
        <h3>Ориентиры по поступлению</h3>
        <ul>
          <?php foreach ($uni["admission"] as $a): ?>
            <li><?php echo h($a); ?></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div class="box">
        <h3>Что добавить дальше</h3>
        <ul>
          <li>Гранты и стоимость</li>
          <li>Общежитие</li>
          <li>Контакты приемной комиссии</li>
          <li>Сроки приема документов</li>
          <li>Отзывы студентов</li>
        </ul>
      </div>
    </section>

    <div class="backline">
      <a class="btn btn--ghost" href="index.php">← Назад к университетам</a>
      <a class="btn btn--ghost" href="compare.php?ids[]=<?php echo urlencode($id); ?>">
        Перейти к сравнению
      </a>
    </div>
  <?php endif; ?>
</main>

<footer class="footer">
  <div class="container footer__inner">
    <div>© <?php echo date("Y"); ?> GetItUniversity </div>
  </div>
</footer>

</body>
</html>
