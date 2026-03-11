<?php

/** @var yii\web\View $this */
/** @var yii\widgets\ActiveForm $form */
/** @var \rebeka\models\SignupForm $model */

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Signup';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="site-signup">
    <div class="mx-auto max-w-xl">
        <div class="card bg-base-100 shadow-sm">
            <div class="card-body gap-4">
                <h1 class="card-title text-2xl"><?= Html::encode($this->title) ?></h1>
                <p class="text-base-content/70">Please fill out the following fields to signup.</p>

                <?php $form = ActiveForm::begin([
                    'id' => 'form-signup',
                    'options' => ['class' => 'grid gap-4'],
                    'fieldConfig' => [
                        'template' => "{label}\n{input}\n{error}",
                        'labelOptions' => ['class' => 'mb-1 block text-sm font-medium'],
                        'errorOptions' => ['class' => 'mt-1 text-sm text-error'],
                    ],
                ]); ?>

                <?= $form->field($model, 'username')->textInput([
                    'autofocus' => true,
                    'class' => 'input input-bordered w-full',
                ]) ?>

                <?= $form->field($model, 'email')->textInput([
                    'class' => 'input input-bordered w-full',
                ]) ?>

                <?= $form->field($model, 'password')->passwordInput([
                    'class' => 'input input-bordered w-full',
                ]) ?>

                <div class="card-actions justify-end">
                    <?= Html::submitButton('Signup', ['class' => 'btn btn-primary', 'name' => 'signup-button']) ?>
                </div>

                <?php ActiveForm::end(); ?>
            </div>
        </div>
    </div>
</div>