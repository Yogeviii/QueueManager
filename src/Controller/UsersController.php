<?php
declare(strict_types=1);

namespace App\Controller;


use Cake\Log\Log;

class UsersController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();
        $this->Users = $this->fetchTable('Users');
        $this->Reservations = $this->fetchTable('Reservation');
    }

    public function beforeFilter(\Cake\Event\EventInterface $event)
    {
        parent::beforeFilter($event);
        $this->Authentication->addUnauthenticatedActions(['login', 'add']);
    }

public function login()
{


    $this->request->allowMethod(['get', 'post']);
    $result = $this->Authentication->getResult();



    if ($result->isValid()) {


        $userId = $this->Authentication
                       ->getIdentity()
                       ->get('id');


        $hasReservation = $this->Reservations      
            ->exists([
                'userId'     => $userId,
                'isOccupied' => true,
            ]);


        $default = $hasReservation
            ? ['controller' => 'Reservations', 'action' => 'index']
            : ['controller' => 'Queues',       'action' => 'index'];

        $redirect = $this->request->getQuery('redirect', $default);

        return $this->redirect($redirect);
    }

    if ($this->request->is('post') && !$result->isValid()) {
        $this->Flash->error(__('שם משתמש או ססמא שגויים'));
    }
}

    public function logout()
    {
        $result = $this->Authentication->getResult();
        if ($result->isValid()) {
            $this->Authentication->logout();
            $this->Flash->success(__('התנתקת בהצלחה.'));
        }
        return $this->redirect(['action' => 'login']);
    }

    public function add()
    {
        $user = $this->Users->newEmptyEntity();
        if ($this->request->is('post')) {
            $user = $this->Users->patchEntity($user, $this->request->getData());
            if ($this->Users->save($user)) {
                $this->Flash->success(__('נרשמת בהצלחה!'));
                return $this->redirect(['action' => 'login']);
            }
            $this->Flash->error(__('The user could not be saved. Please, try again.'));
        }
        $this->set(compact('user'));
    }
}