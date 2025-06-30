
<?php
/**
 * @var \App\Model\Entity\Queue $queue The queue entity
 * @var \App\View\AppView $this
 * @var \DateTime $dateToDisplay Date object passed from the controller
 */

// --- 1. DATA PREPARATION ---
$reservationsByDate = [];
if (!empty($queue->reservation)) {
    foreach ($queue->reservation as $reservation) {
        $dateStr = $reservation->date->toDateString(); // Format: YYYY-MM-DD
        $reservationsByDate[$dateStr][] = $reservation;
    }
}

// --- 2. CALCULATE DATES FOR CALENDAR AND NAVIGATION (uses $dateToDisplay from controller) ---
$month = $dateToDisplay->format('m');
$year = $dateToDisplay->format('Y');

$firstDayOfMonth = new DateTime("{$year}-{$month}-01");
$daysInMonth = $firstDayOfMonth->format('t');
$dayOfWeekOfFirst = $firstDayOfMonth->format('w'); // 0 (for Sunday) through 6 (for Saturday)

// Calculate previous and next month for navigation links
$prevMonthDate = (clone $firstDayOfMonth)->modify('-1 month');
$nextMonthDate = (clone $firstDayOfMonth)->modify('+1 month');

// Use correct Hebrew day names for RTL layout
$daysOfWeek = ['א', 'ב', 'ג', 'ד', 'ה', 'ו', 'ש'];
?>
<!DOCTYPE html>
<html lang="he" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Queue: <?= h($queue->name) ?></title>

    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        body { background-color: #f4f7f6; }
        .queue-details { margin-top: 20px; }
        .queue-title { font-size: 2.5rem; font-weight: 700; color: #333; }
        .calendar-container { max-width: 500px; margin: auto; background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .calendar-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .calendar-header h3 { margin: 0; }
        .calendar-nav a { color: #007bff; text-decoration: none; font-size: 1.2rem; padding: 0 10px; }
        .calendar-grid { display: grid; grid-template-columns: repeat(7, 1fr); gap: 10px; }
        .calendar-day-name { font-weight: bold; text-align: center; color: #aaa; font-size: 0.8em; }
        .calendar-day { display: flex; justify-content: center; align-items: center; height: 40px; width: 40px; text-align: center; border-radius: 50%; margin: auto; }
        .calendar-day.disabled { color: #ccc; }
        .calendar-day.available a { display: flex; justify-content: center; align-items: center; width: 100%; height: 100%; color: #fff; background: #007bff; border-radius: 50%; text-decoration: none; transition: background-color 0.2s; }
        .calendar-day.available a:hover { background: #0056b3; }
        .calendar-day.empty { background: transparent; }
        .time-slots h4 { margin-bottom: 15px; }

        /* --- NEW: STYLE FOR ACTIVE TIME SLOT --- */
        .list-group-item.time-slot-btn.active {
            background-color: #28a745;
            border-color: #1e7e34;
            color: #fff;
            z-index: 2;
        }
    </style>
</head>
<body>

<div class="container mt-4">
    <div class="queue-details">
        <h1 class="queue-title text-center"><?= h($queue->name) ?></h1>
        <hr>

        <div class="row">
            <div class="col-lg-7">
                <div class="calendar-container">
                    <div class="calendar-header">
                        <div class="calendar-nav">
                             <?= $this->Html->link('<i class="fas fa-chevron-right"></i>', ['action' => 'view', $queue->id, '?' => ['month' => $nextMonthDate->format('m'), 'year' => $nextMonthDate->format('Y')]], ['escape' => false]) ?>
                        </div>
                        <h3><?= $firstDayOfMonth->format('F Y') ?></h3>
                        <div class="calendar-nav">
                            <?= $this->Html->link('<i class="fas fa-chevron-left"></i>', ['action' => 'view', $queue->id, '?' => ['month' => $prevMonthDate->format('m'), 'year' => $prevMonthDate->format('Y')]], ['escape' => false]) ?>
                        </div>
                    </div>
                    <div class="calendar-grid">
                        <?php foreach ($daysOfWeek as $day): ?>
                            <div class="calendar-day-name"><?= $day ?></div>
                        <?php endforeach; ?>
                        <?php for ($i = 0; $i < $dayOfWeekOfFirst; $i++): ?>
                            <div class="calendar-day empty"></div>
                        <?php endfor; ?>
                        <?php for ($day = 1; $day <= $daysInMonth; $day++):
                            $currentDateStr = "{$year}-{$month}-" . str_pad((string)$day, 2, '0', STR_PAD_LEFT);
                            $isAvailable = isset($reservationsByDate[$currentDateStr]);
                        ?>
                            <div class="calendar-day <?= $isAvailable ? 'available' : 'disabled' ?>">
                                <?php if ($isAvailable): ?>
                                    <a href="#" class="date-link" data-target="#slots-<?= $currentDateStr ?>"><?= $day ?></a>
                                <?php else: ?>
                                    <span><?= $day ?></span>
                                <?php endif; ?>
                            </div>
                        <?php endfor; ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <?php foreach ($reservationsByDate as $date => $reservations): ?>
                    <div class="time-slots" id="slots-<?= $date ?>" style="display:none;">
                        <h4>פגישות פנויות ל-<?= h($date) ?></h4>
                        <div class="list-group">
                            <?php foreach ($reservations as $slot): ?>
                                <button type="button" class="list-group-item list-group-item-action time-slot-btn" data-reservation-id="<?= $slot->id ?>">
                                    <?= $slot->start->format('H:i') ?> - <?= $slot->end->format('H:i') ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        
        <hr class="mt-4">
        <div class="text-center">
            <a href="#" id="book-appointment-btn" class="btn btn-primary btn-lg" disabled>קבע הזמנה</a>
        </div>
        <div class="text-center" style="margin-top: 20px;">
            <?= $this->Html->link('חזרה לכל התורים', ['action' => 'index'], ['class' => 'btn btn-secondary']) ?>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script>
$(document).ready(function() {
    // Show time slots when a date is clicked
    $('.date-link').on('click', function(e) {
        e.preventDefault();
        var targetId = $(this).data('target');

        // Reset everything when a new date is clicked
        $('.time-slots').hide();
        $('.time-slot-btn').removeClass('active');
        $('#book-appointment-btn').prop('disabled', true).data('url', '#'); // Reset button
        
        $(targetId).show();
    });

    // Handle clicking a time slot
    $('.time-slot-btn').on('click', function() {
        // 1. Manage active state for visual feedback
        $('.time-slot-btn').removeClass('active');
        $(this).addClass('active');

        // 2. Get the reservation ID from the clicked button
        var reservationId = $(this).data('reservation-id');

        // 3. Build the URL for the booking action
        var bookingUrl = '<?= $this->Url->build(['action' => 'book']) ?>/' + reservationId;

        // 4. Update the "Book" button's data and enable it
        $('#book-appointment-btn')
            .data('url', bookingUrl)
            .prop('disabled', false);
    });
    
    // Handle the final booking click
    $('#book-appointment-btn').on('click', function(e) {
        e.preventDefault();
        var bookBtn = $(this);
        if (bookBtn.prop('disabled')) {
            return;
        }
        
        // Create a temporary form to submit via POST for security
        var form = $('<form>', {
            'method': 'POST',
            'action': bookBtn.data('url')
        }).append(
            $('<input>', {
                'type': 'hidden',
                'name': '_method',
                'value': 'POST'
            })
        );

        // Add CSRF token if it exists on the page (highly recommended)
        <?php
        $token = $this->request->getAttribute('csrfToken');
        if ($token) : ?>
            form.append($('<input>', {
                'type': 'hidden',
                'name': '_csrfToken',
                'value': '<?= $token ?>'
            }));
        <?php endif; ?>

        $('body').append(form);
        form.submit();
    });
});
</script>

</body>
</html>
```