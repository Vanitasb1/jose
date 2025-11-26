<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\DB;

echo "DB_DATABASE=" . env('DB_DATABASE') . "\n";
try {
    $u = User::where('email', 'admin@parqueo.com')->first();
    if (!$u) {
        echo "NOTFOUND\n";
        exit(1);
    }

    echo "FOUND|email=" . $u->email . "|role=" . $u->role . "\n";
    echo "hash=" . $u->password . "\n";
    echo password_verify('admin123', $u->password) ? "PW OK\n" : "PW FAIL\n";

    // List tables
    $tables = DB::select('SHOW TABLES');
    echo "TABLES:\n";
    foreach ($tables as $t) {
        $vals = array_values((array)$t);
        echo " - " . $vals[0] . "\n";
    }
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    exit(1);
}
