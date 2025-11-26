<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

$emails = ['admin@parqueo.com','usuario1@parqueo.com','usuario2@parqueo.com'];
foreach($emails as $email){
    $u = User::where('email',$email)->first();
    if($u){
        $u->password = Hash::make('admin123');
        $u->save();
        echo "Updated: $email\n";
    } else {
        echo "Not found: $email\n";
    }
}
