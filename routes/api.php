<?php
use Illuminate\Support\Facades\Route;

use App\Models\Design;
use Illuminate\Http\Request;

Route::get('/design/{id}/images', function ($id) {
    // Eager Load للميديا لتسريع الطلب
    $design = Design::with('media')->findOrFail($id);
    $images = $design->getMedia('project_images')->map(fn($media) => [
        'id' => $media->id,
        'full' => $media->getUrl(),
        'thumb' => $media->getUrl('thumb'),
    ]);

    return response()->json(['images' => $images]);
});
