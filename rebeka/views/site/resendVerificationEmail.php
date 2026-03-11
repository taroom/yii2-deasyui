<?php

/** @var yii\web\View $this */
/** @var yii\widgets\ActiveForm $form */
/** @var \rebeka\models\ResendVerificationEmailForm $model */

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Resend verification email';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="site-resend-verification-email">
    <div class="mx-auto max-w-xl">
        <div class="card bg-base-100 shadow-sm">
            <div class="card-body gap-4">
                <h1 class="card-title text-2xl"><?= Html::encode($this->title) ?></h1>
                <p class="text-base-content/70">Please fill out your email. A verification email will be sent there.</p>

                <?php $form = ActiveForm::begin([
                    'id' => 'resend-verification-email-form',
                    'options' => ['class' => 'grid gap-4'],
                    'fieldConfig' => [
                        'template' => "{label}\n{input}\n{error}",
                        'labelOptions' => ['class' => 'mb-1 block text-sm font-medium'],
                        'errorOptions' => ['class' => 'mt-1 text-sm text-error'],
                    ],
                ]); ?>

                <?= $form->field($model, 'email')->textInput([
                    'autofocus' => true,
                    'class' => 'input input-bordered w-full',
                ]) ?>

                <div class="card-actions justify-end">
                    <?= Html::submitButton('Send', ['class' => 'btn btn-primary']) ?>
                </div>

                <?php ActiveForm::end(); ?>
            </div>
        </div>
    </div>
</div>