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
    }

    public function beforeFilter(\Cake\Event\EventInterface $event)
    {
        parent::beforeFilter($event);
        $this->Authentication->addUnauthenticatedActions(['login', 'add']);
    }

 public function login()
{
    if ($this->request->is('post')) {
    Log::warning(
        sprintf(
            'Login – user "%s" – valid: %s – IP %s',
            $this->request->getData('name'),
            $this->Authentication->getResult()->isValid() ? 'yes' : 'no',
            $this->request->clientIp()
        )
    );
}
    $this->request->allowMethod(['get','post']);
    $result = $this->Authentication->getResult();
   


    // Log every POST attempt once – never log raw passwords!
    if ($this->request->is('post')) {
        $this->log(
            sprintf(
                'Login attempt – user: "%s" – success: %s – IP: %s',
                $this->request->getData('name'),
                $result->isValid() ? 'yes' : 'no',
                $this->request->clientIp()
            ),
            $result->isValid() ? 'info' : 'warning'
        );
    }

    if ($result->isValid()) {
        $redirect = $this->request->getQuery('redirect', [
            'controller' => 'Queues',
            'action'     => 'index',
        ]);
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
                $this->Flash->success(__('The user has been saved. You can now log in.'));
                return $this->redirect(['action' => 'login']);
            }
            $this->Flash->error(__('The user could not be saved. Please, try again.'));
        }
        $this->set(compact('user'));
    }
}