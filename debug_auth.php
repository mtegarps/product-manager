<?php
// Quick login bypass script - run inside container
require '/app/vendor/autoload.php';
$app = require '/app/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Check: is the hashed cast causing issues? Let's check raw DB value
$pdo = \Illuminate\Support\Facades\DB::getPdo();
$stmt = $pdo->prepare('SELECT id, email, password FROM users WHERE email = ?');
$stmt->execute(['admin@admin.com']);
$raw = $stmt->fetch(\PDO::FETCH_ASSOC);

echo "=== RAW DB VALUE ===" . PHP_EOL;
echo "ID: " . $raw['id'] . PHP_EOL;
echo "Email: " . $raw['email'] . PHP_EOL;
echo "Password (raw): " . $raw['password'] . PHP_EOL;
echo "Password length: " . strlen($raw['password']) . PHP_EOL;

// Verify against raw DB value
echo PHP_EOL . "=== VERIFICATION ===" . PHP_EOL;
echo "password_verify('Admin1234', raw): " . (password_verify('Admin1234', $raw['password']) ? 'PASS' : 'FAIL') . PHP_EOL;
echo "password_verify('password', raw): " . (password_verify('password', $raw['password']) ? 'PASS' : 'FAIL') . PHP_EOL;

// Check: is Hash::isHashed detecting the value correctly?
echo "Hash::isHashed(raw): " . (\Illuminate\Support\Facades\Hash::isHashed($raw['password']) ? 'YES' : 'NO') . PHP_EOL;

// Let's also check: what does the model return for getAuthPassword?
$user = \App\Models\User::where('email', 'admin@admin.com')->first();
echo PHP_EOL . "=== MODEL VALUES ===" . PHP_EOL;
echo "getAuthPassword(): " . $user->getAuthPassword() . PHP_EOL;
echo "getAttribute('password'): " . $user->getAttribute('password') . PHP_EOL;
echo "getRawOriginal('password'): " . $user->getRawOriginal('password') . PHP_EOL;

echo PHP_EOL . "All three match: " . (($raw['password'] === $user->getAuthPassword() && $raw['password'] === $user->getRawOriginal('password')) ? 'YES' : 'NO') . PHP_EOL;

// Now the REAL test: simulate exactly what Filament does
echo PHP_EOL . "=== SIMULATING FILAMENT LOGIN ===" . PHP_EOL;
$guard = \Illuminate\Support\Facades\Auth::guard('web');
$provider = $guard->getProvider();

// Step 1: retrieve user by credentials
$retrievedUser = $provider->retrieveByCredentials(['email' => 'admin@admin.com', 'password' => 'Admin1234']);
echo "Retrieved user: " . ($retrievedUser ? $retrievedUser->email : 'NULL') . PHP_EOL;

// Step 2: validate credentials
if ($retrievedUser) {
    $valid = $provider->validateCredentials($retrievedUser, ['email' => 'admin@admin.com', 'password' => 'Admin1234']);
    echo "validateCredentials: " . ($valid ? 'PASS' : 'FAIL') . PHP_EOL;
    
    echo "Auth password from retrieved: " . $retrievedUser->getAuthPassword() . PHP_EOL;
    echo "Hash check on retrieved: " . (\Illuminate\Support\Facades\Hash::check('Admin1234', $retrievedUser->getAuthPassword()) ? 'PASS' : 'FAIL') . PHP_EOL;
}

// Check if there are multiple users with same email
$count = \App\Models\User::where('email', 'admin@admin.com')->count();
echo PHP_EOL . "Users with admin@admin.com: " . $count . PHP_EOL;
