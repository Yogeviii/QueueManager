<?php
require 'vendor/autoload.php';
require 'config/bootstrap.php';          // ← NEW: pulls in DB config

use Cake\ORM\TableRegistry;
use Authentication\PasswordHasher\DefaultPasswordHasher;

/* ---- EDIT to suit ---- */
$userName = '1323';
$clearPwd = '12345678';
/* ---------------------- */

$Users = TableRegistry::getTableLocator()->get('Users');
$row   = $Users->find()->where(['name' => $userName])->first();

if (!$row) {
    exit("No user called {$userName}\n");
}

$ok = (new DefaultPasswordHasher())->check($clearPwd, $row->password);
echo $ok ? "Password matches\n" : "Password DOES NOT match\n";
