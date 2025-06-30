<?php
/**
 * Queues index view  –  shows all queues as large blue buttons.
 *
 * Expected variables:
 * @var \Cake\Collection\CollectionInterface|\App\Model\Entity\Queue[] $queues
 */
?>
<!DOCTYPE html>
<html lang="he" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Queues</title>

    <!-- Bootstrap 4 -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background: #fff; }

        .main-title {
            text-align: center;
            font-size: 2rem;
            margin-top: 40px;
            margin-bottom: 50px;
            font-weight: 600;
        }
        .queue-btn {
            background-color: #007bff;
            color: #fff;
            border: none;
            width: 100%;
            height: 70px;
            border-radius: 8px;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
            transition: background 0.25s, box-shadow 0.2s, transform 0.15s;
            text-decoration: none;        /* remove underline for <a> */
        }
        .queue-btn:hover {
            background-color: #0056b3;
            color: #fff;
            box-shadow: 0 6px 24px rgba(0,123,255,0.20);
            transform: translateY(-2px) scale(1.02);
        }
        .queue-btn:active { transform: scale(0.98); }

        .queue-col {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 30px;
        }
        @media (max-width: 768px) {
            .queue-col { margin-bottom: 16px; }
        }
    </style>
</head>
<body class="bg-white">

<div class="container">
    <h1 class="text-center font-weight-bold my-5">בחר את התור הרצוי</h1>

    <div class="row justify-content-center">
        <?php foreach ($queues as $queue): ?>
            <div class="col-md-4 col-12 mb-4 d-flex justify-content-center queue-col">
                <!-- link directly to the single-queue page -->
               <a href="<?= $this->Url->build(['controller' => 'Queues', 'action' => 'view', $queue->id]) ?>"
                   class="queue-btn btn btn-primary btn-lg w-100">
                    <?= h($queue->name) ?>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</div>

</body>
</html>
