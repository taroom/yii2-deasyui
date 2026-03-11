<?php

/** @var yii\web\View $this */
/** @var string $name */
/** @var string $message */
/** @var Exception $exception */

use yii\helpers\Html;

$this->title = $name;
?>
<div class="site-error">
    <div class="mx-auto max-w-2xl">
        <div class="card bg-base-100 shadow-sm">
            <div class="card-body gap-4">
                <h1 class="card-title text-2xl"><?= Html::encode($this->title) ?></h1>

                <div class="alert alert-error">
                    <span><?= nl2br(Html::encode($message)) ?></span>
                </div>

                <p class="text-base-content/80">
                    The above error occurred while the Web server was processing your request.
                </p>
                <p class="text-base-content/80">
                    Please contact us if you think this is a server error. Thank you.
                </p>
            </div>
        </div>
    </div>
</div>