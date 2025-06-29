<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateAppointments extends BaseMigration
{
    /**
     * Change Method.
     *
     * More information on this method is available here:
     * https://book.cakephp.org/migrations/4/en/migrations.html#the-change-method
     * @return void
     */
    public function change(): void
    {
        $table = $this->table('appointments');
        $table->addColumn('doctor_id', 'integer', ['null' => false])
              ->addColumn('doctor_name', 'string', ['limit' => 100, 'null' => false])
              ->addColumn('appointment_date', 'date', ['null' => false])
              ->addColumn('appointment_time', 'time', ['null' => false])
              ->addColumn('patient_name', 'string', ['limit' => 100, 'null' => false])
              ->addColumn('patient_phone', 'string', ['limit' => 20, 'null' => true])
              ->addColumn('status', 'string', ['limit' => 20, 'default' => 'booked', 'null' => false])
              ->addColumn('notes', 'text', ['null' => true])
              ->addColumn('created', 'datetime', ['default' => 'CURRENT_TIMESTAMP'])
              ->addColumn('modified', 'datetime', ['default' => 'CURRENT_TIMESTAMP'])
              ->addIndex(['doctor_id'])
              ->addIndex(['appointment_date'])
              ->addIndex(['appointment_time'])
              ->addIndex(['doctor_id', 'appointment_date', 'appointment_time'], ['unique' => true])
              ->create();
    }
}
