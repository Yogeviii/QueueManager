<?php
/**
 * templates/Queues/index.php
 *
 * @var \App\Model\Entity\Queue[]|\Cake\Collection\CollectionInterface $queues
 */
?>
<!DOCTYPE html>
<html lang="he" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>הזמנת תורים</title>

    <!-- Bootstrap 4 -->
    <link rel="stylesheet"
          href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">

    <!-- Google font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;700&display=swap"
          rel="stylesheet">

    <style>
    /* ===== overall page ===== */
    body            { background:#f7f9fc; font-family:'Heebo', sans-serif; }
    .hero-title     { font-weight:700; letter-spacing:.5px; }
    hr.divider      { width:80px; border-top:3px solid #0d6efd; margin:1.5rem auto 3rem; }

    /* ===== queue button ===== */
    .queue-card {
        display:flex; align-items:center; justify-content:center;
        height:84px;  border-radius:12px;
        background:#0d6efd; color:#fff; font-size:1.15rem; font-weight:500;
        box-shadow:0 4px 24px rgba(13,110,253,.16);
        transition:transform .15s, box-shadow .15s, background .2s;
        text-decoration:none;
    }
    .queue-card:hover {
        background:#0b5ed7; color:#fff;
        transform:translateY(-4px) scale(1.03);
        box-shadow:0 10px 32px rgba(13,110,253,.28);
    }
    .queue-card:active { transform:scale(.96); }

    @media (max-width:576px){
        .queue-col  { padding:0 .75rem; }
        .queue-card { height:64px; font-size:1rem; }
    }

    /* ===== stepper ===== */
    .stepper{
        display:flex; justify-content:center; align-items:center;
        margin:40px 0; padding:0;
        gap:56px;                         /* equal space between circles */
    }
    .stepper li{ list-style:none; display:flex; align-items:center; position:relative; }

    /* connector bar */
    .stepper li:not(:last-child)::after{
        content:''; position:absolute; inset-inline-end:-56px; top:50%;
        width:56px; height:2px; background:#0d3c7d; transform:translateY(-50%);
    }

    .stepper .circle{
        width:46px; height:46px; border-radius:50%;
        display:flex; align-items:center; justify-content:center;
        font-weight:700; font-size:1.25rem;         /* fills circle nicely */
        border:2px solid #0d3c7d; color:#0d3c7d; background:#fff;
    }

    /* hide labels on mobile (not used here but ready if you add) */
    .stepper .label{ display:none; }
    @media (min-width:576px){
        .stepper .circle{ margin-bottom:4px; }
        .stepper li     { flex-direction:column; }
        .stepper .label{ display:block; font-size:.85rem; margin-top:6px; }
    }

    /* state colours */
    .stepper .active .circle{ background:#0d3c7d; color:#fff; }
    .stepper .done   .circle{ background:#fff;    color:#0d3c7d; }
    .stepper .todo   .circle{ border-color:#ced4da; color:#ced4da; }
    .stepper .todo   + li::after{ background:#ced4da; }
    </style>
</head>

<body>

<div class="container py-5">

    <!-- page title -->
    <h1 class="hero-title text-center mb-1">בחר את התור הרצוי</h1>
    <hr class="divider">

    <!-- stepper -->
    <ul class="stepper">
        <li class="step active"><span class="circle">1</span></li>
        <li class="step todo"><span class="circle">2</span></li>
        <li class="step todo"><span class="circle">3</span></li>
    </ul>

    <!-- grid of queues -->
    <div class="row justify-content-center">
        <?php foreach ($queues as $queue): ?>
            <div class="col-lg-3 col-md-4 col-sm-6 col-12 mb-4 queue-col">
                <a href="<?= $this->Url->build(['controller'=>'Queues','action'=>'view', $queue->id]) ?>"
                   class="queue-card w-100 text-center">
                    <?= h($queue->name) ?>
                </a>
            </div>
        <?php endforeach; ?>
    </div>

</div>

</body>
</html>
