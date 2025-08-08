<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\AkomodasiSubmission;

echo "=== CHECKING SUBMISSIONS PHOTOS ===\n\n";

$submissions = AkomodasiSubmission::with('user')->get();
foreach ($submissions as $submission) {
    echo "ID: {$submission->id}\n";
    echo "Nama: {$submission->nama}\n";
    echo "User: " . ($submission->user ? $submission->user->name : 'NULL') . "\n";
    echo "Status: {$submission->status}\n";
    echo "Foto DB: " . ($submission->foto ?: 'NULL') . "\n";
    
    if ($submission->foto) {
        $fullPath = storage_path('app/public/' . $submission->foto);
        $publicPath = public_path('storage/' . $submission->foto);
        $urlPath = asset('storage/' . $submission->foto);
        
        echo "Storage Path: {$fullPath} - " . (file_exists($fullPath) ? 'EXISTS' : 'NOT FOUND') . "\n";
        echo "Public Path: {$publicPath} - " . (file_exists($publicPath) ? 'EXISTS' : 'NOT FOUND') . "\n";
        echo "URL Path: {$urlPath}\n";
    }
    echo "Created: {$submission->created_at}\n";
    echo "---\n";
}
