<?php
require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo 'Roles: '.implode(',', \App\Models\Role::pluck('name')->toArray()).PHP_EOL;
foreach(\App\Models\Role::all() as $r){
    $emails = \App\Models\User::where('role_id',$r->id)->pluck('email')->implode(', ');
    echo $r->name.': '.$emails.PHP_EOL;
}