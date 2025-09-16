<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    // GET /api/images/{dir}
    public function index(Request $request, string $dir)
    {
        // позволяваме само конкретни директории (безопасност)
        $allowed = ['meals', 'categories'];
        if (!in_array($dir, $allowed, true)) {
            return response()->json(['message' => 'Not allowed'], 403);
        }

        // файловете са в storage/app/public/<dir>
        $files = Storage::disk('public')->files($dir);

        // (по желание) сортиране по дата на модификация – най-новите първо
        usort($files, fn($a, $b) =>
            Storage::disk('public')->lastModified($b) <=> Storage::disk('public')->lastModified($a)
        );

        // връщаме масив от относителни пътища (както очаква фронтендът)
        return response()->json($files);
    }
}
