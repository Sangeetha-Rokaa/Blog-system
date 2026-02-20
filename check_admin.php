<?php
require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

// Get database connection
use Illuminate\Support\Facades\DB;
use App\Models\User;

$user = User::where('email', 'Sangeetharoka41@gmail.com')->first();

if ($user) {
    echo "Admin user found:\n";
    echo "Name: " . $user->name . "\n";
    echo "Email: " . $user->email . "\n";
    echo "Is Admin: " . ($user->is_admin ? 'Yes' : 'No') . "\n";
    echo "Password hash: " . substr($user->password, 0, 20) . "...\n\n";
    
    // Test with the password
    echo "Testing password '123456':\n";
    if (\Illuminate\Support\Facades\Hash::check('123456', $user->password)) {
        echo "✓ Password matches!\n";
    } else {
        echo "✗ Password does not match\n";
        echo "Updating password...\n";
        $user->update(['password' => \Illuminate\Support\Facades\Hash::make('123456')]);
        echo "✓ Password updated!\n";
    }
} else {
    echo "Admin user not found. Creating new admin...\n";
    User::create([
        'name' => 'Admin',
        'email' => 'Sangeetharoka41@gmail.com',
        'password' => \Illuminate\Support\Facades\Hash::make('123456'),
        'is_admin' => true,
    ]);
    echo "✓ Admin user created!\n";
}
?>
