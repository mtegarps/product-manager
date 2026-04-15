<?php
require '/app/vendor/autoload.php';
$app = require '/app/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$user = \App\Models\User::where('email', 'admin@admin.com')->first();
echo "User found: " . ($user ? "YES" : "NO") . PHP_EOL;

if ($user) {
    echo "Password hash: " . $user->password . PHP_EOL;
    echo "Verify Admin1234: " . (\Illuminate\Support\Facades\Hash::check('Admin1234', $user->password) ? 'PASS' : 'FAIL') . PHP_EOL;
    echo "Verify password: " . (\Illuminate\Support\Facades\Hash::check('password', $user->password) ? 'PASS' : 'FAIL') . PHP_EOL;
}
