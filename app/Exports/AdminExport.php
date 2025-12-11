<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection; 
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping; 

class AdminExport implements FromCollection, WithHeadings, WithMapping // <-- 2. Tambahkan
{
    /**
     * @var \Illuminate\Support\Collection
     */
    protected $users;

    // 3. Buat constructor untuk menerima data dari controller
    public function __construct($users)
    {
        $this->users = $users;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        // 4. Kembalikan koleksi yang sudah diterima
        return $this->users;
    }

    /**
     * @var User $user
     * @return array
     */
    public function map($user): array
    {
        // 5. Ini adalah fungsi 'map'. Kita ubah 1 objek User menjadi 1 array
        return [
            $user->id,
            $user->name,
            $user->email,
            $user->role,
            $user->created_at->toFormattedDateString(), // Format tanggal agar lebih rapi
        ];
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        // Judul kolom tetap sama
        return [
            'ID',
            'Name',
            'Email',
            'Role',
            'Joined At'
        ];
    }
}