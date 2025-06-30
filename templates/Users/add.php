<style>
    .login-wrapper {
        display: flex;
        align-items: center;
        justify-content: center;
        padding-top: 5vh;
    }
    .login-form {
        background: #fff;
        padding: 40px;
        border-radius: 8px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        width: 100%;
    }
    .login-form .input {
        display: block;
        margin-bottom: 1.5rem;
    }
    .login-form .input label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: bold;
    }
    .login-form[dir="rtl"] {
        text-align: right;
    }

    .submit{
        text-align: center;
    }
</style>

<div class="login-wrapper">
    <div class="row justify-content-center w-100">
        <div class="col-md-6 col-lg-5">
            <div dir="rtl" class="login-form">
                <?= $this->Flash->render() ?>
                <h3 style="text-align: center; font-weight:700; margin-bottom:30px"><?= __('הרשמה') ?></h3>
                
                <?= $this->Form->create($user) ?>
                <fieldset>
                    <legend><?= __('צור חשבון חדש') ?></legend>
                    <?= $this->Form->control('name', [
                        'required' => true,
                        'label' => __('שם'),
                        'class' => 'form-control',
                        'type' => 'text', // <-- Explicitly set the type to text
                    ]) ?>
                    <?= $this->Form->control('password', [
                        'required' => true,
                        'label' => __('סיסמה'),
                        'class' => 'form-control'
                    ]) ?>
                </fieldset>
                
                <?= $this->Form->submit(__('הרשם'), ['class' => 'btn btn-primary mt-3']) ?>
                <?= $this->Form->end() ?>
                <hr>
                
                <?= $this->Html->link(__('כבר יש לך חשבון? התחבר'), ['action' => 'login']) ?>
            </div>
        </div>
    </div>
</div>