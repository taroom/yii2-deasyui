<?php

/** @var yii\web\View $this */

use yii\helpers\Html;

$this->title = 'About';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="site-about">
    <div class="card bg-base-100 shadow-sm">
        <div class="card-body gap-4">
            <h1 class="card-title text-2xl"><?= Html::encode($this->title) ?></h1>
            <p class="text-base-content/70">
                This is the About page. You may modify the following file to customize its content.
            </p>
            <div class="rounded-box bg-base-200 p-3 font-mono text-sm">
                <?= Html::encode(__FILE__) ?>
            </div>
        </div>
    </div>
</div>