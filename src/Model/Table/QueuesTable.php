<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Queues Model — maps to the `queues` table
 */
class QueuesTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('queues');      // DB table ⬅
        $this->setDisplayField('name'); // default printable field
        $this->setPrimaryKey('id');     // PK
        // $this->addBehavior('Timestamp'); // enable if you add created/modified

        // 👇 Corrected to use the singular 'Reservation' model name
        $this->hasMany('Reservation', [
            'foreignKey' => 'queueId',
        ]);
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('id')
            ->allowEmptyString('id', null, 'create');      // auto-increment

        $validator
            ->scalar('name')
            ->maxLength('name', 255)
            ->requirePresence('name', 'create')
            ->notEmptyString('name', 'A queue name is required.');

        return $validator;
    }
}