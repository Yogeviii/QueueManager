<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Core\Configure;
use Cake\Log\Log;

class ReservationController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();
        $this->loadComponent('Authentication.Authentication');
        $this->Reservation = $this->fetchTable('Reservation');
    }

    /** GET /reservations – list all of the current user’s active bookings */
    public function index(): void
    {
        $userId = $this->Authentication->getIdentity()->get('id');

        $reservations = $this->Reservation
            ->find()
            ->contain(['Queues'])
            ->where([
                'Reservation.userId'     => $userId,
                'Reservation.isOccupied' => true,
            ])
            ->order(['Reservation.date' => 'ASC', 'Reservation.start' => 'ASC'])
            ->all();

        $this->set(compact('reservations'));
    }

    /** POST /reservation/cancel/{id} */
    public function cancel(int $id): void
    {
        $this->request->allowMethod(['post', 'delete']);

        $reservation = $this->Reservation->get($id);
        $currentUser = $this->Authentication->getIdentity()->get('id');

        /* --- permission check --- */
        if ($reservation->userId !== $currentUser) {
            $this->Flash->error('אין לך הרשאה לבטל הזמנה זו.');
            $this->redirect(['action' => 'index']);
            return;
        }

        /* --- update fields --- */
        $reservation->isOccupied = false;
        $reservation->userId     = null;

        /* --- save & feedback --- */
        if ($this->Reservation->save($reservation)) {
            $this->Flash->success('ההזמנה בוטלה.');
        } else {
            // log every failure for debugging
            Log::error('Cancel-reservation failed', [
                'reservationId' => $id,
                'errors'        => $reservation->getErrors()
            ]);

            // optional, dev-mode detail for the browser
            if (Configure::read('debug')) {
                $this->Flash->error(
                    'שגיאה: ' . json_encode(
                        $reservation->getErrors(),
                        JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT
                    )
                );
            } else {
                $this->Flash->error('לא ניתן היה לבטל את ההזמנה.');
            }
        }

        /* --- always end on the index page --- */
        $this->redirect(['action' => 'index']);
    }
}
