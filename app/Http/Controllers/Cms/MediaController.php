<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Cms\Media;
use App\Models\Cms\MediaFolder;
use App\Services\FileUploadService;
use App\Support\Audit;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MediaController extends Controller
{
    public function index(Request $request)
    {
        $folders = MediaFolder::orderBy('name')->get();
        $activeFolder = $request->query('folder')
            ? $folders->firstWhere('id', (int) $request->query('folder'))
            : null;

        $media = Media::query()
            ->when($activeFolder, fn ($q) => $q->where('media_folder_id', $activeFolder->id))
            ->latest()
            ->paginate(24)
            ->withQueryString();

        return view('cms.media.index', compact('folders', 'activeFolder', 'media'));
    }

    public function store(Request $request, FileUploadService $uploads)
    {
        $request->validate([
            'files' => ['required', 'array'],
            'files.*' => ['image', 'max:10240'],
            'media_folder_id' => ['nullable', 'exists:media_folders,id'],
        ]);

        foreach ($request->file('files') as $file) {
            $url = $uploads->storeCloud($file, 'image');
            [$w, $h] = @getimagesize($file->getRealPath()) ?: [null, null];

            Media::create([
                'media_folder_id' => $request->input('media_folder_id'),
                'disk' => 'cloud',
                'path' => ltrim($url, '/'),
                'url' => $url,
                'mime' => $file->getClientMimeType(),
                'size' => $file->getSize(),
                'width' => $w ?: null,
                'height' => $h ?: null,
                'original_name' => $file->getClientOriginalName(),
                'alt' => Str::headline(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)),
            ]);
        }
        Audit::log('cms.media.uploaded');

        return back()->with('status', 'Media uploaded.');
    }

    public function update(Request $request, Media $medium)
    {
        $medium->update($request->validate([
            'alt' => ['nullable', 'string', 'max:255'],
            'title' => ['nullable', 'string', 'max:255'],
            'media_folder_id' => ['nullable', 'exists:media_folders,id'],
        ]));

        return back()->with('status', 'Media details saved.');
    }

    public function destroy(Media $medium, FileUploadService $uploads)
    {
        $uploads->deleteCloud($medium->url);
        $medium->delete();
        Audit::log('cms.media.deleted', $medium);

        return back()->with('status', 'Media deleted.');
    }

    public function folderStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'parent_id' => ['nullable', 'exists:media_folders,id'],
        ]);

        MediaFolder::create($data + ['slug' => Str::slug($data['name'])]);

        return back()->with('status', 'Folder created.');
    }

    public function folderDestroy(MediaFolder $folder)
    {
        $folder->delete();

        return back()->with('status', 'Folder deleted.');
    }
}
