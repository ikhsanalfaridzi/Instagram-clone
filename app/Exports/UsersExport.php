<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class UsersExport implements FromCollection, WithHeadings, WithMapping
{
    protected $posts;

    public function __construct($posts)
    {
        $this->posts = $posts;
    }

    public function collection()
    {
        return $this->posts;
    }

    /**
     * @var \App\Models\Post $post
     */
    public function map($post): array
    {
        // Data yang ingin Anda tampilkan per baris
        return [
            $post->id,
            asset("storage") . '/' . $post->image,
            $post->created_at->toFormattedDateString(),
        ];
    }

    public function headings(): array
    {
        // Judul kolom
        return [
            'Post ID',
            'Image Path',
            'Created At'
        ];
    }
}