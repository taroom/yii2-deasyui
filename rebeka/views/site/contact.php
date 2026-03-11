<?php

/** @var yii\web\View $this */
/** @var yii\widgets\ActiveForm $form */
/** @var \rebeka\models\ContactForm $model */

use yii\captcha\Captcha;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Contact';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="site-contact">
    <div class="mx-auto max-w-2xl">
        <div class="card bg-base-100 shadow-sm">
            <div class="card-body gap-4">
                <h1 class="card-title text-2xl"><?= Html::encode($this->title) ?></h1>
                <p class="text-base-content/70">
                    If you have business inquiries or other questions, please fill out the following form to contact us.
                </p>

                <?php $form = ActiveForm::begin([
                    'id' => 'contact-form',
                    'options' => ['class' => 'grid gap-4'],
                    'fieldConfig' => [
                        'template' => "{label}\n{input}\n{error}",
                        'labelOptions' => ['class' => 'mb-1 block text-sm font-medium'],
                        'errorOptions' => ['class' => 'mt-1 text-sm text-error'],
                    ],
                ]); ?>

                <?= $form->field($model, 'name')->textInput([
                    'autofocus' => true,
                    'class' => 'input input-bordered w-full',
                ]) ?>

                <?= $form->field($model, 'email')->textInput([
                    'class' => 'input input-bordered w-full',
                ]) ?>

                <?= $form->field($model, 'subject')->textInput([
                    'class' => 'input input-bordered w-full',
                ]) ?>

                <?= $form->field($model, 'body')->textarea([
                    'rows' => 6,
                    'class' => 'textarea textarea-bordered w-full',
                ]) ?>

                <?= $form->field($model, 'verifyCode')->widget(Captcha::class, [
                    'template' => '<div class="grid gap-3 md:grid-cols-[180px_1fr]"><div class="rounded-box bg-base-200 p-2">{image}</div><div>{input}</div></div>',
                    'options' => ['class' => 'input input-bordered w-full', 'placeholder' => 'Verification code'],
                ]) ?>

                <div class="card-actions justify-end">
                    <?= Html::submitButton('Submit', ['class' => 'btn btn-primary', 'name' => 'contact-button']) ?>
                </div>

                <?php ActiveForm::end(); ?>
            </div>
        </div>
    </div>
</div>