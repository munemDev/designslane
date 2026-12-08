<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    public function index(Request $request)
    {
        return view('admin.media.index', [
            'items' => Media::query()
                ->when(trim((string) $request->query('q')), fn ($q, $t) => $q->where('original_name', 'like', '%'.$t.'%')->orWhere('alt', 'like', '%'.$t.'%'))
                ->latest()->paginate(36)->withQueryString(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'files' => ['required', 'array', 'max:20'],
            'files.*' => ['file', 'mimes:jpg,jpeg,png,webp,gif,svg,mp4,webm,pdf', 'max:20480'],
            'alt' => ['nullable', 'string', 'max:200'],
        ]);

        foreach ($request->file('files') as $file) {
            $path = $file->store('media/'.now()->format('Y/m'), 'public');
            Media::query()->create([
                'path' => '/storage/'.$path,
                'original_name' => mb_substr($file->getClientOriginalName(), 0, 255),
                'mime' => $file->getMimeType() ?? 'application/octet-stream',
                'size' => $file->getSize(),
                'alt' => $request->input('alt'),
            ]);
        }

        return back()->with('status', count($request->file('files')).' file(s) uploaded.');
    }

    public function destroy(Media $media)
    {
        Storage::disk('public')->delete(ltrim(substr($media->path, strlen('/storage/')), '/'));
        $media->delete();

        return back()->with('status', 'File deleted.');
    }
}
