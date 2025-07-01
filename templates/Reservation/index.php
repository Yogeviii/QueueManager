<?php
use Cake\I18n\FrozenTime;
/* templates/Reservations/index.php */
?>
<!DOCTYPE html>
<html lang="he" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>ההזמנות שלי</title>

<link rel="stylesheet"
      href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
<link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;700&display=swap"
      rel="stylesheet">

<style>
body{font-family:'Heebo',sans-serif;background:#f7f9fc;}

.hero-title{font-weight:700;letter-spacing:.4px;margin:40px 0 30px;}

/* card */
.res-card{
    background:#fff;border-radius:12px;padding:26px;text-align:center;
    box-shadow:0 6px 24px rgba(0,0,0,.06);height:100%;
}
.res-card p{margin-bottom:.6rem;}
.res-card p strong{font-weight:700;}

.btn-center{display:block;margin:0 auto;}

.empty-note{color:#6c757d;font-size:1.1rem;text-align:center;margin-bottom:40px;}
</style>
</head>

<body>

<div class="container">

    <h2 class="hero-title text-center">ההזמנות הקיימות שלך</h2>

    <?php if (!$reservations->isEmpty()): ?>
        <div class="row justify-content-center">
            <?php foreach ($reservations as $r): ?>
                <div class="col-lg-4 col-md-6 mb-4 d-flex">
                    <!-- d-flex lets the card stretch full column height -->
                    <div class="res-card w-100">
                        <p><strong>תור ל:</strong> <?= h($r->queue->name) ?></p>

                        <p><strong>תאריך:</strong>
                           <?= $r->date->i18nFormat('dd/MM/yyyy') ?></p>

                        <p><strong>שעה:</strong>
                           <?= FrozenTime::parse($r->start)->i18nFormat('HH:mm') ?>
                           – <?= FrozenTime::parse($r->end)->i18nFormat('HH:mm') ?></p>

                        <?= $this->Form->postLink(
                            'בטל הזמנה',
                            ['action' => 'cancel', $r->id],
                            [
                                'confirm' => 'האם אתה בטוח?',
                                'class'   => 'btn btn-danger btn-center mt-3'
                            ]
                        ) ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p class="empty-note">אין לך הזמנות פעילות כרגע.</p>
    <?php endif; ?>

    <?= $this->Html->link(
        'לקביעת הזמנה חדשה',
        ['controller' => 'Queues', 'action' => 'index'],
        ['class' => 'btn btn-primary btn-center mb-5']
    ) ?>
</div>

</body>
</html>
