<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Appointment Entity
 *
 * @property int $id
 * @property int $doctor_id
 * @property string $doctor_name
 * @property \Cake\I18n\Date $appointment_date
 * @property \Cake\I18n\Time $appointment_time
 * @property string $patient_name
 * @property string|null $patient_phone
 * @property string $status
 * @property string|null $notes
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 */
class Appointment extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'doctor_id' => true,
        'doctor_name' => true,
        'appointment_date' => true,
        'appointment_time' => true,
        'patient_name' => true,
        'patient_phone' => true,
        'status' => true,
        'notes' => true,
        'created' => true,
        'modified' => true,
    ];

    /**
     * Fields that are excluded from JSON versions of the entity.
     *
     * @var list<string>
     */
    protected array $_hidden = [
    ];

    /**
     * Virtual field that combines appointment date and time for easier handling
     *
     * @return string|null
     */
    protected function _getSlotDatetime(): ?string
    {
        if ($this->appointment_date && $this->appointment_time) {
            return $this->appointment_date->format('Y-m-d') . ' ' . $this->appointment_time->format('H:i:s');
        }
        
        return null;
    }

    /**
     * Get formatted appointment date and time
     *
     * @return string|null
     */
    protected function _getFormattedDateTime(): ?string
    {
        if ($this->appointment_date && $this->appointment_time) {
            return $this->appointment_date->format('M d, Y') . ' at ' . $this->appointment_time->format('g:i A');
        }
        
        return null;
    }

    /**
     * Get formatted appointment date
     *
     * @return string|null
     */
    protected function _getFormattedDate(): ?string
    {
        if ($this->appointment_date) {
            return $this->appointment_date->format('M d, Y');
        }
        
        return null;
    }

    /**
     * Get formatted appointment time
     *
     * @return string|null
     */
    protected function _getFormattedTime(): ?string
    {
        if ($this->appointment_time) {
            return $this->appointment_time->format('g:i A');
        }
        
        return null;
    }

    /**
     * Check if appointment is today
     *
     * @return bool
     */
    protected function _getIsToday(): bool
    {
        if ($this->appointment_date) {
            return $this->appointment_date->format('Y-m-d') === date('Y-m-d');
        }
        
        return false;
    }

    /**
     * Check if appointment is in the past
     *
     * @return bool
     */
    protected function _getIsPast(): bool
    {
        if ($this->appointment_date && $this->appointment_time) {
            $appointmentDateTime = $this->appointment_date->format('Y-m-d') . ' ' . $this->appointment_time->format('H:i:s');
            return strtotime($appointmentDateTime) < time();
        }
        
        return false;
    }

    /**
     * Check if appointment is upcoming (future)
     *
     * @return bool
     */
    protected function _getIsUpcoming(): bool
    {
        return !$this->is_past;
    }

    /**
     * Get status badge class for UI styling
     *
     * @return string
     */
    protected function _getStatusBadgeClass(): string
    {
        return match ($this->status) {
            'booked' => 'badge-primary',
            'confirmed' => 'badge-success',
            'completed' => 'badge-info',
            'cancelled' => 'badge-danger',
            default => 'badge-secondary'
        };
    }

    /**
     * Get human-readable status
     *
     * @return string
     */
    protected function _getStatusLabel(): string
    {
        return match ($this->status) {
            'booked' => 'Booked',
            'confirmed' => 'Confirmed',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled',
            default => ucfirst($this->status ?? '')
        };
    }
}
