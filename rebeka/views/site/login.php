<?php

/** @var yii\web\View $this */
/** @var yii\widgets\ActiveForm $form */
/** @var \common\models\LoginForm $model */

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Login';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="site-login">
    <div class="mx-auto max-w-xl">
        <div class="card bg-base-100 shadow-sm">
            <div class="card-body gap-4">
                <h1 class="card-title text-2xl"><?= Html::encode($this->title) ?></h1>
                <p class="text-base-content/70">Please fill out the following fields to login.</p>

                <?php $form = ActiveForm::begin([
                    'id' => 'login-form',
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
                    'placeholder' => 'Username',
                ]) ?>

                <?= $form->field($model, 'password')->passwordInput([
                    'class' => 'input input-bordered w-full',
                    'placeholder' => 'Password',
                ]) ?>

                <?= $form->field($model, 'rememberMe', [
                    'template' => "<label class=\"label cursor-pointer justify-start gap-3\">{input}<span class=\"label-text\">Remember me</span></label>\n{error}",
                ])->checkbox([
                    'class' => 'checkbox checkbox-primary',
                    'label' => false,
                ]) ?>

                <div class="text-sm text-base-content/70">
                    If you forgot your password you can <?= Html::a('reset it', ['site/request-password-reset'], ['class' => 'link link-primary']) ?>.
                    <br>
                    Need new verification email? <?= Html::a('Resend', ['site/resend-verification-email'], ['class' => 'link link-primary']) ?>
                </div>

                <div class="card-actions justify-end">
                    <?= Html::submitButton('Login', ['class' => 'btn btn-primary', 'name' => 'login-button']) ?>
                </div>

                <?php ActiveForm::end(); ?>
            </div>
        </div>
    </div>
</div>