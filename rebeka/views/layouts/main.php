<?php

/** @var \yii\web\View $this */
/** @var string $content */

use common\widgets\Alert;
use rebeka\assets\AppAsset;
use yii\helpers\Html;
use yii\web\View;
use yii\widgets\Breadcrumbs;

AppAsset::register($this);
$this->registerJs(<<<'JS'
(() => {
  const key = 'rebeka-theme';
  const root = document.documentElement;
  const preferred = localStorage.getItem(key);
  const initialTheme = preferred || root.getAttribute('data-theme') || 'light';
  root.setAttribute('data-theme', initialTheme);

  document.addEventListener('change', (event) => {
    const target = event.target;
    if (!(target instanceof HTMLSelectElement) || target.id !== 'theme-switcher') {
      return;
    }

    const nextTheme = target.value || 'light';
    root.setAttribute('data-theme', nextTheme);
    localStorage.setItem(key, nextTheme);
  });

  document.addEventListener('DOMContentLoaded', () => {
    const switcher = document.getElementById('theme-switcher');
    if (switcher) {
      switcher.value = initialTheme;
    }
  });
})();
JS, View::POS_HEAD);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100" data-theme="light">

<head>
  <meta charset="<?= Yii::$app->charset ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <?php $this->registerCsrfMetaTags() ?>
  <title><?= Html::encode($this->title) ?></title>
  <?php $this->head() ?>
</head>

<body class="min-h-screen bg-base-200 text-base-content">
  <?php $this->beginBody() ?>

  <header class="navbar fixed top-0 z-50 border-b border-base-300 bg-base-100/90 px-4 shadow-sm backdrop-blur">
    <div class="mx-auto flex w-full max-w-6xl flex-wrap items-center gap-3">
      <div class="flex-1">
        <?= Html::a(Html::encode(Yii::$app->name), Yii::$app->homeUrl, ['class' => 'btn btn-ghost text-lg']) ?>
      </div>

      <?php
      $currentRoute = Yii::$app->controller->route;
      $menuItems = [
        ['label' => 'Home', 'url' => ['/site/index'], 'route' => 'site/index'],
        ['label' => 'About', 'url' => ['/site/about'], 'route' => 'site/about'],
        ['label' => 'Contact', 'url' => ['/site/contact'], 'route' => 'site/contact'],
      ];
      if (Yii::$app->user->isGuest) {
        $menuItems[] = ['label' => 'Signup', 'url' => ['/site/signup'], 'route' => 'site/signup'];
      }
      ?>

      <nav class="flex flex-wrap items-center gap-2">
        <?php foreach ($menuItems as $item): ?>
          <?php $isActive = strpos($currentRoute, $item['route']) === 0; ?>
          <?= Html::a(
            $item['label'],
            $item['url'],
            ['class' => 'btn btn-sm ' . ($isActive ? 'btn-primary' : 'btn-ghost')]
          ) ?>
        <?php endforeach; ?>
      </nav>

      <div class="ml-auto flex items-center gap-2">
        <div class="hidden items-center gap-2 md:flex">
          <span class="text-sm text-base-content/70">Theme</span>
          <select id="theme-switcher" class="select select-bordered select-sm" aria-label="Theme switcher">
            <option value="light">light</option>
            <option value="dark">dark</option>
            <option value="cupcake">cupcake</option>
            <option value="corporate">corporate</option>
          </select>
        </div>

        <?php if (Yii::$app->user->isGuest): ?>
          <?= Html::a('Login', ['/site/login'], ['class' => 'btn btn-sm btn-outline btn-primary']) ?>
        <?php else: ?>
          <span class="badge badge-outline badge-primary">Hi, <?= Html::encode(Yii::$app->user->identity->username) ?></span>
          <?= Html::beginForm(['/site/logout'], 'post', ['class' => 'm-0']) ?>
          <?= Html::submitButton('Logout', ['class' => 'btn btn-sm btn-primary']) ?>
          <?= Html::endForm() ?>
        <?php endif; ?>
      </div>
    </div>
  </header>

  <main role="main" class="pt-24">
    <div class="mx-auto w-full max-w-6xl px-4 pb-8">
      <?= Breadcrumbs::widget([
        'options' => ['class' => 'breadcrumbs mb-4 text-sm'],
        'itemTemplate' => '<li>{link}</li>',
        'activeItemTemplate' => '<li>{link}</li>',
        'links' => isset($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : [],
      ]) ?>
      <?= Alert::widget() ?>
      <?= $content ?>
    </div>
  </main>

  <footer class="footer border-t border-base-300 bg-base-100 px-4 py-6 text-sm">
    <div class="mx-auto flex w-full max-w-6xl flex-wrap items-center justify-between gap-2">
      <p>&copy; <?= Html::encode(Yii::$app->name) ?> <?= date('Y') ?></p>
      <p><?= Yii::powered() ?></p>
    </div>
  </footer>

  <?php $this->endBody() ?>
</body>

</html>
<?php $this->endPage();
