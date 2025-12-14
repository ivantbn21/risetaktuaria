<?php

namespace App\Http\Controllers;

use App\Models\File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FileController extends Controller
{
    // READ - List all files
    public function index(Request $request) {
        $query = File::with(['folder', 'user'])->where('user_id', auth()->id());
        
        // Filter by starred
        if ($request->starred) {
            $query->where('is_starred', true)->where('is_trashed', false);
        }
        
        // Filter by trashed
        if ($request->trashed) {
            $query->where('is_trashed', true);
        }
        
        // Exclude trashed files from normal views
        if (!$request->trashed) {
            $query->where('is_trashed', false);
        }
        
        // Search filter
        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        
        // Folder filter
        if ($request->folder_id) {
            $query->where('folder_id', $request->folder_id);
        }
        
        return response()->json($query->get());
    }

    // CREATE - Upload file
    public function store(Request $request) {
        $request->validate([
            'file' => 'required|file|max:10240',
            'folder_id' => 'nullable|exists:folders,id'
        ]);

        $uploadedFile = $request->file('file');
        $path = $uploadedFile->store('uploads', 'public');

        $file = File::create([
            'name' => $uploadedFile->getClientOriginalName(),
            'path' => $path,
            'type' => $uploadedFile->getMimeType(),
            'size' => $uploadedFile->getSize(),
            'folder_id' => $request->folder_id,
            'user_id' => auth()->id()
        ]);

        return response()->json($file, 201);
    }

    // READ - Show single file
    public function show($id) {
        $file = File::with(['folder', 'events'])->findOrFail($id);
        return response()->json($file);
    }

    // UPDATE - Rename file
    public function update(Request $request, $id) {
        $file = File::findOrFail($id);
        $file->update($request->only(['name', 'description', 'tags', 'folder_id']));
        return response()->json($file);
    }

    // UPDATE - Star/Unstar file
    public function toggleStar($id) {
        $file = File::findOrFail($id);
        $file->update(['is_starred' => !$file->is_starred]);
        return response()->json($file);
    }

    // UPDATE - Move to trash
    public function trash($id) {
        $file = File::findOrFail($id);
        $file->update(['is_trashed' => true]);
        return response()->json(['message' => 'File moved to trash']);
    }

    // UPDATE - Restore from trash
    public function restore($id) {
        $file = File::findOrFail($id);
        $file->update(['is_trashed' => false]);
        return response()->json(['message' => 'File restored successfully']);
    }

    // DELETE - Permanent delete
    public function destroy($id) {
        $file = File::findOrFail($id);
        Storage::disk('public')->delete($file->path);
        $file->forceDelete();
        return response()->json(['message' => 'File deleted permanently']);
    }

    // DELETE - Bulk delete
    public function bulkDelete(Request $request) {
        $ids = $request->ids;
        File::whereIn('id', $ids)->each(function($file) {
            Storage::disk('public')->delete($file->path);
            $file->forceDelete();
        });
        return response()->json(['message' => 'Files deleted']);
    }
}
