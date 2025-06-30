<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;
// --- THIS IS THE FIX ---
// Change from 'Cake\Auth\...' to 'Authentication\PasswordHasher\...'
use Authentication\PasswordHasher\DefaultPasswordHasher;

class User extends Entity
{
    protected $_accessible = [
        'name' => true,
        'password' => true,
    ];

    protected $_hidden = [
        'password',
    ];

    protected function _setPassword(string $password) : ?string
    {
        if (strlen($password) > 0) {
            // This now uses the correct hasher from the Authentication plugin
            return (new DefaultPasswordHasher())->hash($password);
        }
        return null;
    }
}