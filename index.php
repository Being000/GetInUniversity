<?php
require_once __DIR__ . "/data.php";

function h($str) {
  return htmlspecialchars($str ?? "", ENT_QUOTES, "UTF-8");
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>GetInUniversity — выбор ВУЗа</title>
  <link rel="stylesheet" href="styles.css" />
</head>
<body>

<header class="topbar">
  <div class="container topbar__inner">
    <div class="brand">
      <div class="brand__logo">GIU</div>
      <div class="brand__text">
        <div class="brand__name">GetInUniversity</div>
        <div class="brand__sub">Платформа выбора университета в Казахстане</div>
      </div>
    </div>
  </div>
</header>

<main class="container">
  <section class="hero">
    <div class="hero__content">
      <h1>Выбери свой университет осознанно</h1>
      <p>
        GetItUniversity — это каталог популярных ВУЗов Казахстана.
        Выбирай несколько университетов и сравнивай их по ключевым параметрам.
      </p>
      <div class="hero__badges">
        <span class="badge">Каталог ВУЗов</span>
        <span class="badge">Сравнение</span>
        <span class="badge">Для абитуриентов</span>
      </div>
    </div>
  </section>

  <section class="section-head">
    <h2>Популярные университеты</h2>
    <p>Поставь галочки у 2–4 ВУЗов и нажми «Сравнить выбранные».</p>
  </section>

  <form class="compare-form" action="compare.php" method="get">
    <div class="compare-bar">
      <button class="btn" type="submit">Сравнить выбранные</button>
      <span class="muted">Рекомендация: 2–4 ВУЗа для удобного сравнения</span>
    </div>

    <section class="grid">
      <?php foreach ($universities as $id => $u): ?>
        <div class="card card--selectable">

          <div class="card__top">
            <div class="card__logo"><?php echo h($u["logo"]); ?></div>

            <div class="card__titles">
              <div class="card__short"><?php echo h($u["short"]); ?></div>
              <div class="card__name"><?php echo h($u["name"]); ?></div>
            </div>

            <div class="card__right">
              <label class="compare-inline">
                <input
                  class="compare-check"
                  type="checkbox"
                  name="ids[]"
                  value="<?php echo h($id); ?>"
                />
                <span>Сравнить</span>
              </label>

              <span class="pill"><?php echo h($u["city"]); ?></span>
            </div>
          </div>

          <div class="card__tagline">
            <?php echo h($u["tagline"]); ?>
          </div>

          <div class="card__programs">
            <?php foreach (array_slice($u["programs"], 0, 3) as $p): ?>
              <span class="mini"><?php echo h($p); ?></span>
            <?php endforeach; ?>
          </div>

          <a class="card__cta-link" href="university.php?id=<?php echo urlencode($id); ?>">
            Смотреть ВУЗ →
          </a>

        </div>
      <?php endforeach; ?>
    </section>
  </form>
</main>

<footer class="footer">
  <div class="container footer__inner">
    <div>© <?php echo date("Y"); ?> GetInUniversity </div>
    <div class="muted">Проект для школьной команды</div>
  </div>
</footer>

</body>
</html>
