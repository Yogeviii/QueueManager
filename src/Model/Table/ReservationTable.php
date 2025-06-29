<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;
use Cake\ORM\RulesChecker;

/**
 * Reservations Model — maps to the `reservation` table
 */
class ReservationTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        // core table settings
        $this->setTable('reservation');   // DB table ⬅
        $this->setPrimaryKey('id');       // PK
        $this->setDisplayField('id');     // default printable field

        // behaviours (uncomment if you later add created / modified columns)
        // $this->addBehavior('Timestamp');

        // ─── Associations ─────────────────────────────────────────────────────
        $this->belongsTo('Queues', [
            'foreignKey' => 'queueId',
            'joinType'   => 'INNER',
        ]);

        // If you have a users table, keep this.  Otherwise remove.
        $this->belongsTo('Users', [
            'foreignKey' => 'userId',
            'joinType'   => 'LEFT',
        ]);
    }

    /**
     * Default validation rules.
     */
    public function validationDefault(Validator $validator): Validator
    {
        // id
        $validator
            ->integer('id')
            ->allowEmptyString('id', null, 'create');   // auto-increment

        // start & end (TIME)
        $validator
            ->time('start')
            ->requirePresence('start', 'create')
            ->notEmptyTime('start', 'Start time is required.');

        $validator
            ->time('end')
            ->requirePresence('end', 'create')
            ->notEmptyTime('end', 'End time is required.');

        // date (DATE)
        $validator
            ->date('date')
            ->requirePresence('date', 'create')
            ->notEmptyDate('date', 'A reservation date is required.');

        // queueId
        $validator
            ->integer('queueId')
            ->requirePresence('queueId', 'create')
            ->notEmptyString('queueId', 'A queue reference is required.');

        // userId
        $validator
            ->integer('userId')
            ->allowEmptyString('userId');   // allow null if guest bookings are OK

        // isOccupied (TINYINT(1) = boolean)
        $validator
            ->boolean('isOccupied')
            ->requirePresence('isOccupied', 'create')
            ->notEmptyString('isOccupied');

        return $validator;
    }

    /**
     * Application integrity rules.
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        // FK: queueId must exist in queues
        $rules->add($rules->existsIn(['queueId'], 'Queues'));

        // FK: userId must exist in users (remove if you don’t have a users table)
        $rules->add($rules->existsIn(['userId'], 'Users'), ['errorField' => 'userId']);

        // Example uniqueness rule: prevent duplicate reservation on same queue/date/start
        // $rules->add(
        //     $rules->isUnique(['queueId', 'date', 'start']),
        //     ['errorField' => 'start', 'message' => 'Slot already taken.']
        // );

        return $rules;
    }
}
