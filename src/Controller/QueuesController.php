<?php
declare(strict_types=1);

namespace App\Controller;

// This line fixes the error
use Cake\ORM\Query;

/**
 * @property \App\Model\Table\QueuesTable $Queues
 * @property \App\Model\Table\ReservationsTable $Reservations
 */
class QueuesController extends AppController
{
    /** Map .json to JsonView */
    // In QueuesController.php

    protected $viewClasses = ['json' => 'Cake\View\JsonView'];

    public function initialize(): void
    {
        parent::initialize();
        $this->Queues = $this->fetchTable('Queues');
        $this->loadComponent('Authentication.Authentication');
    }

    public function index(): void
    {
        $queues = $this->Queues
            ->find()
            ->select(['id', 'name'])
            ->orderAsc('name')
            ->all();

        $this->set(compact('queues'));
        $this->viewBuilder()->setOption('serialize', ['queues']);
    }

    public function view(int $id): void
    {
        $month = $this->request->getQuery('month', date('m'));
        $year = $this->request->getQuery('year', date('Y'));
        $dateToDisplay = new \DateTime("{$year}-{$month}-01");

        $queue = $this->Queues->get(
            $id,
            [
                'contain' => [
                    'Reservation' => function (Query $query) { // 'Query' is now recognized
                        return $query->where(['Reservation.isOccupied' => false]);
                    }
                ]
            ]
        );

        $this->set(compact('queue', 'dateToDisplay'));
        $this->viewBuilder()->setOption('serialize', ['queue']);
    }

    public function book(int $reservationId): void
    {
        $reservationsTable = $this->fetchTable('Reservation');
        $reservation = $reservationsTable->get(
            $reservationId,
            ['contain' => ['Queues']]
        );

        if ($this->request->is(['post', 'put'])) {

        
            $userId = $this->Authentication
                        ->getIdentity()         
                        ->get('id');           

      
            $reservation->isOccupied = true;
            $reservation->userId     = $userId;  

    
            if ($reservationsTable->save($reservation)) {
                $this->Flash->success('ההזמנה נקבעה בהצלחה!');
                $this->set(compact('reservation'));
                $this->render('book');
                return;
            }
            $this->Flash->error('לא ניתן היה לקבוע את ההזמנה. אנא נסה שוב.');
        }

        $this->set(compact('reservation'));
    }

    public function cancel(int $reservationId): void
    {
        $this->getRequest()->allowMethod(['post', 'delete']);
        $reservationsTable = $this->fetchTable('Reservation');
        $reservation = $reservationsTable->get($reservationId);

        $reservation->isOccupied = false;
        if ($reservationsTable->save($reservation)) {
            $this->Flash->success('ההזמנה בוטלה.');
        } else {
            $this->Flash->error('לא ניתן היה לבטל את ההזמנה.');
        }

        $this->redirect(['action' => 'index']);
    }
}