<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;

class VerificationController extends Controller
{
    /**
     * Verify document authenticity by hash.
     */
    public function verify(string $hash)
    {
        $document = Document::with('category')->where('unique_hash', $hash)->first();

        return view('verify', [
            'document' => $document,
            'isValid' => $document !== null,
        ]);
    }
}
