<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

abstract class Controller
{
    /**
     * Save an uploaded image into public/uploads and return its relative path.
     */
    protected function uploadPublicImage(
        Request $request,
        string $field = 'image',
        string $prefix = 'item',
        ?string $fallback = null
    ): ?string {
        if (! $request->hasFile($field)) {
            return $fallback;
        }

        $uploadDir = public_path('uploads');
        File::ensureDirectoryExists($uploadDir);

        $file = $request->file($field);
        $filename = $prefix.'_'.Str::uuid().'.'.$file->getClientOriginalExtension();
        $file->move($uploadDir, $filename);

        return 'uploads/'.$filename;
    }
}
