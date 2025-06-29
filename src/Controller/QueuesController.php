<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * @property \App\Model\Table\QueuesTable $Queues
 */
class QueuesController extends AppController
{
    /**
     * Map the .json extension (or Accept: application/json)
     * to Cake\View\JsonView.
     */
    protected array $viewClasses = [
        'json' => 'Cake\View\JsonView',
    ];

    public function initialize(): void
    {
        parent::initialize();

        // Modern table loading (replaces loadModel())
        $this->Queues = $this->fetchTable('Queues');
    }

    /**
     * GET /queues             → HTML list
     * GET /queues.json        → JSON list (same data)
     * GET /queues  (Accept: application/json) → JSON too
     */
    public function index(): void
    {
        $queues = $this->Queues
            ->find()
            ->select(['id', 'name'])
            ->orderAsc('name')
            ->all();

        $this->set(compact('queues'));

        // JsonView will read this and output tidy JSON
        $this->viewBuilder()->setOption('serialize', ['queues']);
    }
}
