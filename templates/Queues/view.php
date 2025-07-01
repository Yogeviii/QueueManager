<?php
/**
 * templates/Queues/view.php
 *
 * @var \App\Model\Entity\Queue $queue
 * @var \DateTime               $dateToDisplay
 * @var \App\View\AppView       $this
 */

/* --- group reservations by date --- */
$reservationsByDate = [];
foreach ($queue->reservation ?? [] as $r) {
    $reservationsByDate[$r->date->toDateString()][] = $r;
}

/* --- calendar helpers --- */
$month  = $dateToDisplay->format('m');
$year   = $dateToDisplay->format('Y');

$first  = new DateTime("$year-$month-01");
$daysIn = (int)$first->format('t');
$offset = (int)$first->format('w');          // 0-6  Sun-Sat
$prev   = (clone $first)->modify('-1 month');
$next   = (clone $first)->modify('+1 month');

$daysOfWeek = ['א','ב','ג','ד','ה','ו','ש']; // RTL order
?>
<!DOCTYPE html>
<html lang="he" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= h($queue->name) ?> – בחירת תור</title>

<link rel="stylesheet"
      href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;700&display=swap"
      rel="stylesheet">

<style>
/* ===== global ===== */
body{font-family:'Heebo',sans-serif;background:#f7f9fc;}

/* ===== hero / stepper ===== */
.hero-bg{text-align:center;color:#133c55;padding:40px 0 60px;}
.hero-bg h1{font-weight:700;margin-bottom:8px;}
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

/* ===== calendar ===== */
.card-wrapper{background:#fff;border-radius:12px;padding:24px;box-shadow:0 6px 24px rgba(0,0,0,.08);}
.calendar-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;}
.calendar-nav a{color:#0d6efd;font-size:1.4rem;text-decoration:none;padding:0 6px;}
.calendar-grid{display:grid;grid-template-columns:repeat(7,1fr);gap:10px;}
.calendar-day-name{font-weight:700;text-align:center;color:#6c757d;font-size:.8rem;}
.calendar-day{display:flex;align-items:center;justify-content:center;width:40px;height:40px;border-radius:50%;margin:auto;}
.calendar-day.available a{display:flex;width:100%;height:100%;align-items:center;justify-content:center;border-radius:50%;
    background:#0d6efd;color:#fff;text-decoration:none;transition:.2s;}
.calendar-day.available a:hover{background:#0b5ed7;}
.calendar-day.disabled{color:#ced4da;}
.calendar-day.empty{background:transparent;}


.time-slot-btn{
    text-align:center;
}
/* ===== slots ===== */
.time-slots h4{margin:0 0 12px;font-size:1.1rem; text-align:right;}
.time-slot-btn{cursor:pointer;}
.time-slot-btn.active,
.time-slot-btn.active:hover,
.time-slot-btn.active:focus{
    background:#28a745 !important;border-color:#1e7e34 !important;color:#fff !important; text-align:center;
}

/* ===== action button ===== */
#book-appointment-btn[disabled]{opacity:.5;cursor:not-allowed;}
</style>
</head>

<body>

<section class="hero-bg">
    <h1><?= h($queue->name) ?></h1>
    <div class="subtitle">בחר תאריך ושעה פנויים</div>
    <ul class="stepper">
        <li class="step done"><span class="circle">1</span></li>
        <li class="step active"><span class="circle">2</span></li>
        <li class="step todo"><span class="circle">3</span></li>
    </ul>
</section>

<div class="container">

    <div class="row">
        <!-- calendar -->
        <div class="col-lg-6 mb-4">
            <div class="card-wrapper">
                <div class="calendar-header">
                    <?= $this->Html->link('<i class="fas fa-chevron-right"></i>',
                        ['action'=>'view',$queue->id,'?'=>['month'=>$next->format('m'),'year'=>$next->format('Y')]],
                        ['escape'=>false]) ?>
                    <h3 class="m-0"><?= $first->format('F Y') ?></h3>
                    <?= $this->Html->link('<i class="fas fa-chevron-left"></i>',
                        ['action'=>'view',$queue->id,'?'=>['month'=>$prev->format('m'),'year'=>$prev->format('Y')]],
                        ['escape'=>false]) ?>
                </div>

                <div class="calendar-grid">
                    <?php foreach ($daysOfWeek as $d): ?>
                        <div class="calendar-day-name"><?= $d ?></div>
                    <?php endforeach; ?>

                    <?php for($i=0;$i<$offset;$i++): ?>
                        <div class="calendar-day empty"></div>
                    <?php endfor; ?>

                    <?php for($d=1;$d<=$daysIn;$d++):
                        $dateStr="$year-$month-".str_pad($d,2,'0',STR_PAD_LEFT);
                        $has = isset($reservationsByDate[$dateStr]);
                    ?>
                        <div class="calendar-day <?= $has?'available':'disabled' ?>">
                            <?php if($has): ?>
                                <a href="#" class="date-link" data-target="#slots-<?= $dateStr ?>"><?= $d ?></a>
                            <?php else: ?><span><?= $d ?></span><?php endif; ?>
                        </div>
                    <?php endfor; ?>
                </div>
            </div>
        </div>

        <!-- time slots -->
        <div class="col-lg-6">
            <?php foreach ($reservationsByDate as $date => $list): ?>
                <div class="time-slots" id="slots-<?= $date ?>" style="display:none;">
                    <h4>פגישות פנויות ל-<?= h($date) ?></h4>
                    <div class="list-group">
                        <?php foreach ($list as $slot): ?>
                            <button type="button"
                                    class="list-group-item list-group-item-action time-slot-btn"
                                    data-reservation-id="<?= $slot->id ?>">
                                <?= $slot->start->format('H:i') ?> – <?= $slot->end->format('H:i') ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <hr>
    <div class="text-center">
        <!-- REAL button – native disabled -->
        <button id="book-appointment-btn" type="button" class="btn btn-primary btn-lg" disabled>
            קבע הזמנה
        </button>
    </div>
    <div class="text-center mt-3">
        <?= $this->Html->link('חזרה לכל התורים',['action'=>'index'],['class'=>'btn btn-secondary']) ?>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script>
$(function(){

    /* pick a date → show its slots */
    $('.date-link').on('click',function(e){
        e.preventDefault();
        $('.time-slots').hide();
        $('.time-slot-btn').removeClass('active');
        $('#book-appointment-btn').prop('disabled',true).data('url',null);

        $($(this).data('target')).show();
    });

    /* pick a slot */
    $('.time-slot-btn').on('click',function(){
        $('.time-slot-btn').removeClass('active');
        $(this).addClass('active');

        const id  = $(this).data('reservation-id');
        const url = '<?= $this->Url->build(['action'=>'book']) ?>/' + id;

        $('#book-appointment-btn')
            .data('url', url)
            .prop('disabled', false);   // works on <button>
    });

    /* submit booking */
    $('#book-appointment-btn').on('click',function(e){
        e.preventDefault();
        const url = $(this).data('url');
        if(!url || $(this).prop('disabled')) return;

        const form = $('<form>',{method:'POST',action:url});
        <?php if($token=$this->request->getAttribute('csrfToken')): ?>
        form.append($('<input>',{type:'hidden',name:'_csrfToken',value:'<?= $token ?>'}));
        <?php endif; ?>
        $('body').append(form); form.submit();
    });

});
</script>
</body>
</html>
