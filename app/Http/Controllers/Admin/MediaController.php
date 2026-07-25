<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\File;

class MediaController extends Controller
{
    /**
     * Show the media gallery.
     */
    public function index(Request $request)
    {
        $category = $request->get('category', 'all');
        $query = Media::orderBy('created_at', 'desc');

        if ($category !== 'all') {
            $query->where('category', $category);
        }

        $media = $query->paginate(24);
        $categories = ['all' => 'All', 'general' => 'General', 'hero' => 'Hero Background', 'gallery' => 'Gallery', 'service' => 'Services'];

        return view('admin.media.index', compact('media', 'categories', 'category'));
    }

    /**
     * Upload a file.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'file' => ['required', 'file', 'max:10240', 'mimes:jpg,jpeg,png,webp,gif,svg,mp4,webm,mov'],
            'title' => ['nullable', 'string', 'max:255'],
            'category' => ['required', 'string', 'in:general,hero,gallery,service'],
        ]);

        $file = $validated['file'];
        $fileName = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
        $path = $file->storeAs('uploads', $fileName, 'public');

        $media = Media::create([
            'title' => $validated['title'] ?? $file->getClientOriginalName(),
            'file_path' => $path,
            'file_name' => $fileName,
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
            'category' => $validated['category'],
        ]);

        return redirect()->route('admin.media.index')
            ->with('success', 'File uploaded: ' . $media->title);
    }

    /**
     * Delete a media file.
     */
    public function destroy(Media $medium)
    {
        Storage::disk('public')->delete($medium->file_path);
        $medium->delete();

        return redirect()->route('admin.media.index')
            ->with('success', 'File deleted.');
    }

    /**
     * Set a media file as hero background.
     */
    public function setHero(Request $request, Media $medium)
    {
        $request->validate([
            'type' => ['required', 'in:image,video'],
        ]);

        $settingKey = $request->type === 'video' ? 'hero_video' : 'hero_poster';
        SiteSetting::set($settingKey, $medium->file_path);
        SiteSetting::set('hero_bg_type', $request->type);

        return redirect()->route('admin.media.index')
            ->with('success', ucfirst($request->type) . ' set as hero background!');
    }
}
