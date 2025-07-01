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

    /* --- ADD THIS RULE FOR RTL TEXT ALIGNMENT --- */
    .login-form[dir="rtl"] {
        text-align: right;
    }

    .submit{
        text-align: center;
    }
     .login-form fieldset {
        direction: rtl;   
        text-align: center;   /* places label on the right of its block */
    }

    /* 2) force label text to line-up on the right edge */
    .login-form fieldset label {
        text-align: right;
        display: block;      /* keeps Bootstrap form-control spacing */
    }
</style>

<div class="login-wrapper">
    <div class="row justify-content-center w-100">
        <div class="col-md-6 col-lg-5">
            <div class="login-form">
                <?= $this->Flash->render() ?>
                <h3 style="text-align: center; font-weight:700; margin-bottom:30px"><?= __('כניסה') ?></h3>
                <?= $this->Form->create() ?>
                <fieldset>
                    <?= $this->Form->control('name', [
                        'required' => true,
                        'label' => __('שם'),
                        'class' => 'form-control'
                    ]) ?>
                    <?= $this->Form->control('password', [
                        'required' => true,
                        'label' => __('סיסמה'),
                        'class' => 'form-control'
                    ]) ?>
                </fieldset>
                <?= $this->Form->submit(__('התחבר'), ['class' => 'btn btn-danger mt-3']) ?>
                <?= $this->Form->end() ?>
                <hr>
                <div style="text-align: right; margin-top: 20px;">
                    
                <?= $this->Html->link(__('הרשמה למשתמש חדש'), ['action' => 'add']) ?>
                </div>
            </div>
        </div>
    </div>
</div>