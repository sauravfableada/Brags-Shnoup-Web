<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = \App\Models\User::find(135);
if (!$user) {
    echo "User 135 not found\n";
} else {
    echo "ID: " . $user->id . "\n";
    echo "Name: " . $user->name . "\n";
    echo "Avatar: " . $user->avatar . "\n";
    echo "Avatar URL: " . $user->avatar_url . "\n";
}
