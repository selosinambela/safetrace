<?php
// Requires Composer; no database connection or persistent writes.
require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\{User, CaseRecord};
use App\Policies\CaseRecordPolicy;

$policy = new CaseRecordPolicy;
$case = new CaseRecord(['assigned_to'=>99]);
foreach ([
    ['satgas', true, true],
    ['satgas', false, false],
    ['chair', true, false],
    ['officer', true, false],
    ['admin', true, false],
    ['unknown', true, false],
    [null, true, false],
] as [$role, $active, $allowed]) {
    $user = new User(['role'=>$role, 'is_active'=>$active]);
    $user->id = 99;
    foreach (['view', 'update'] as $action) {
        if ($policy->$action($user, $case) !== $allowed) {
            throw new RuntimeException("Unexpected $action permission for role ".($role ?? 'null'));
        }
    }
}
$user = new User(['role'=>User::STAFF_ROLE, 'is_active'=>true]);
$user->id = 100;
if (!$policy->view($user, $case)) {
    throw new RuntimeException('Satgas must access cases without assignment');
}
echo "PASS: active Satgas can access cases without assignment; inactive, legacy and unknown roles denied.\n";
