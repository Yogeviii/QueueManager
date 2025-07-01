<?php
/**
 * templates/Reservations/book.php   (confirmation step)
 *
 * @var \App\Model\Entity\Reservation $reservation
 * @var \App\View\AppView            $this
 */
?>
<!DOCTYPE html>
<html lang="he" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>אישור הזמנה</title>

<link rel="stylesheet"
      href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
<link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;700&display=swap"
      rel="stylesheet">

<style>
body{font-family:'Heebo',sans-serif;background:#f7f9fc;}

/* ===== stepper ===== */
.stepper{display:flex;justify-content:center;align-items:center;margin:30px 0;gap:56px;padding:0;}
.stepper li{list-style:none;display:flex;align-items:center;position:relative;}
.stepper li:not(:last-child)::after{content:'';position:absolute;inset-inline-end:-56px;top:50%;
    width:56px;height:2px;background:#0d3c7d;transform:translateY(-50%);}
.stepper .circle{width:46px;height:46px;border-radius:50%;display:flex;align-items:center;justify-content:center;
    font-weight:700;font-size:1.25rem;border:2px solid #0d3c7d;color:#0d3c7d;background:#fff;}
.stepper .active .circle{background:#0d3c7d;color:#fff;}
.stepper .done   .circle{background:#fff;color:#0d3c7d;}
.stepper .todo   .circle{border-color:#ced4da;color:#ced4da;}
.stepper .todo+li::after{background:#ced4da;}

/* ===== confirmation box ===== */
.confirmation-box{max-width:620px;margin:40px auto;padding:40px;background:#fff;
    border:1px solid #28a745;border-radius:12px;text-align:center;box-shadow:0 6px 24px rgba(0,0,0,.06);}
.confirmation-box h1{color:#28a745;font-weight:700;font-size:2rem;margin-bottom:6px;}
</style>
</head>

<body>

<!-- stepper -->
<section>
    <ul class="stepper">
        <li class="step done"><span class="circle">1</span></li>
        <li class="step done"><span class="circle">2</span></li>
        <li class="step active"><span class="circle">✔</span></li>
    </ul>
</section>

<div class="container">
    <div class="confirmation-box">
        <h1>✔ ההזמנה אושרה</h1>
        <p class="lead mb-4">פרטי הפגישה שלך נקבעו בהצלחה.</p>

        <h4><strong>תור:</strong> <?= h($reservation->queue->name) ?></h4>
        <p><strong>תאריך:</strong> <?= $reservation->date->format('d/m/Y') ?></p>
        <p><strong>שעה:</strong> <?= $reservation->start->format('H:i') ?> – <?= $reservation->end->format('H:i') ?></p>

        <hr>
    <div style="margin: auto;width: 30%; display: flex; flex-direction: column; justify-content: center; gap: 10px;">
        <!-- NEW: book another appointment -->
        <?= $this->Html->link(
            'קבע עוד תורים',
            ['controller' => 'Queues', 'action' => 'index'],
            ['class' => 'btn btn-primary']
        ) ?>

        <!-- existing cancel button -->
        <?= $this->Form->postLink(
            'בטל הזמנה',
            ['action' => 'cancel', $reservation->id],
            [
                'class'   => 'btn btn-danger',
                'confirm' => 'האם אתה בטוח שברצונך לבטל את ההזמנה?'
            ]
        ) ?>
        <div>
    </div>
</div>

</body>
</html>
