<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/admin');
});

// Temporary auto-login route for debugging
Route::get('/auto-login', function () {
    $dbConfig = config('database.connections.' . config('database.default'));
    $debug = [
        'db_driver' => config('database.default'),
        'db_host' => $dbConfig['host'] ?? 'N/A',
        'db_port' => $dbConfig['port'] ?? 'N/A',
        'db_database' => $dbConfig['database'] ?? 'N/A',
        'db_username' => $dbConfig['username'] ?? 'N/A',
    ];

    try {
        $pdo = \Illuminate\Support\Facades\DB::getPdo();
        $debug['pdo_connected'] = true;
        
        // Check tables
        $tables = \Illuminate\Support\Facades\DB::select("SELECT tablename FROM pg_tables WHERE schemaname = 'public'");
        $debug['tables'] = array_map(fn($t) => $t->tablename, $tables);
        
        // Direct query
        $rawUsers = \Illuminate\Support\Facades\DB::select("SELECT id, email FROM users LIMIT 5");
        $debug['raw_users'] = $rawUsers;
        
        // Eloquent query
        $user = \App\Models\User::where('email', 'admin@admin.com')->first();
        $debug['eloquent_user'] = $user ? $user->email : 'NULL';
        
        if ($user) {
            Auth::login($user);
            return redirect('/admin');
        }
    } catch (\Exception $e) {
        $debug['error'] = $e->getMessage();
    }

    return response()->json($debug, 200, [], JSON_PRETTY_PRINT);
});
