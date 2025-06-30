<?php
/**
 * @var \App\Model\Entity\Reservation $reservation
 * @var \App\View\AppView $this
 */
?>
<!DOCTYPE html>
<html lang="he" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>אישור הזמנה</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .confirmation-box {
            max-width: 600px;
            margin: 50px auto;
            padding: 40px;
            background: #fff;
            border: 1px solid #28a745;
            border-radius: 10px;
            text-align: center;
        }
        .confirmation-box h1 {
            color: #28a745;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="confirmation-box">
        <h1>✔ ההזמנה אושרה</h1>
        <p class="lead">פרטי הפגישה שלך נקבעה בהצלחה.</p>
        <hr>
        <h4><strong>תור:</strong> <?= h($reservation->queue->name) ?></h4>
        <p><strong>תאריך:</strong> <?= $reservation->date->format('d/m/Y') ?></p>
        <p><strong>שעה:</strong> <?= $reservation->start->format('H:i') ?> - <?= $reservation->end->format('H:i') ?></p>
        <hr>

        <?= $this->Form->postLink(
            'בטל הזמנה',
            ['action' => 'cancel', $reservation->id],
            ['class' => 'btn btn-danger mt-3', 'confirm' => 'האם אתה בטוח שברצונך לבטל את ההזמנה?']
        ) ?>
    </div>
</div>

</body>
</html>