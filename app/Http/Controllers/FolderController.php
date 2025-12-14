<?php

namespace App\Http\Controllers;

use App\Models\Folder;
use Illuminate\Http\Request;
use ZipArchive;
use Illuminate\Support\Facades\Storage;

class FolderController extends Controller
{
    // READ - List all folders
    public function index() {
        $folders = Folder::with(['children', 'files'])->where('user_id', auth()->id())->whereNull('parent_id')->get();
        return response()->json($folders);
    }

    // CREATE - Create new folder
    public function store(Request $request) {
        $request->validate(['name' => 'required|string|max:255']);
        
        $folder = Folder::create([
            'name' => $request->name,
            'parent_id' => $request->parent_id,
            'user_id' => auth()->id()
        ]);

        return response()->json($folder, 201);
    }

    // READ - Show single folder
    public function show($id) {
        $folder = Folder::with(['files', 'children'])->findOrFail($id);
        return response()->json($folder);
    }

    // UPDATE - Rename folder
    public function update(Request $request, $id) {
        $folder = Folder::findOrFail($id);
        $folder->update($request->only(['name', 'parent_id']));
        return response()->json($folder);
    }

    // DELETE - Delete folder
    public function destroy($id) {
        $folder = Folder::findOrFail($id);
        $folder->delete();
        return response()->json(['message' => 'Folder deleted']);
    }

    // DOWNLOAD - Download folder as ZIP
    public function download($id) {
        $folder = Folder::with(['files', 'children'])->findOrFail($id);
        
        // Create temporary ZIP file
        $zipFileName = $folder->name . '_' . time() . '.zip';
        $zipPath = storage_path('app/temp/' . $zipFileName);
        
        // Ensure temp directory exists
        if (!file_exists(storage_path('app/temp'))) {
            mkdir(storage_path('app/temp'), 0755, true);
        }
        
        $zip = new ZipArchive;
        
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
            // Add files and subfolders recursively
            $this->addFolderToZip($zip, $folder, '');
            $zip->close();
            
            // Download and delete temp file
            return response()->download($zipPath, $zipFileName)->deleteFileAfterSend(true);
        }
        
        return response()->json(['error' => 'Failed to create ZIP file'], 500);
    }
    
    // Helper method to recursively add folder contents to ZIP
    private function addFolderToZip($zip, $folder, $parentPath) {
        $currentPath = $parentPath ? $parentPath . '/' . $folder->name : $folder->name;
        
        // Add folder to ZIP (empty folder)
        $zip->addEmptyDir($currentPath);
        
        // Add all files in this folder
        foreach ($folder->files as $file) {
            $filePath = storage_path('app/public/' . $file->path);
            if (file_exists($filePath)) {
                $zip->addFile($filePath, $currentPath . '/' . $file->name);
            }
        }
        
        // Recursively add subfolders
        foreach ($folder->children as $subfolder) {
            $subfolderWithData = Folder::with(['files', 'children'])->find($subfolder->id);
            $this->addFolderToZip($zip, $subfolderWithData, $currentPath);
        }
    }
}
