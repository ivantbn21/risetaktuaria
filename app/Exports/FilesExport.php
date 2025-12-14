<?php

namespace App\Exports;

use App\Models\File;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class FilesExport implements FromCollection, WithHeadings, WithMapping
{
    protected $starred;
    protected $folderId;

    public function __construct($starred = false, $folderId = null)
    {
        $this->starred = $starred;
        $this->folderId = $folderId;
    }

    public function collection()
    {
        $query = File::with(['folder'])->where('user_id', auth()->id())->where('is_trashed', false);
        
        if ($this->starred) {
            $query->where('is_starred', true);
        }
        
        if ($this->folderId) {
            $query->where('folder_id', $this->folderId);
        }
        
        return $query->get();
    }

    public function headings(): array
    {
        return ['Name', 'Size (KB)', 'Type', 'Folder', 'Starred', 'Created At'];
    }

    public function map($file): array
    {
        return [
            $file->name,
            round($file->size / 1024, 2),
            $file->type ?? 'Unknown',
            $file->folder->name ?? 'Root',
            $file->is_starred ? 'Yes' : 'No',
            $file->created_at->format('Y-m-d H:i:s'),
        ];
    }
}
