<?php

namespace App\Filament\Resources\Users\Pages; // Perbaikan mutlak: Menyesuaikan folder fisik di komputermu

use App\Filament\Resources\Users\UserResource;
use Filament\Resources\Pages\ListRecords;

class ListUsers extends ListRecords
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Dikosongkan agar tidak ada tombol tambah data baru
        ];
    }

    /**
     * Blokir akses langsung via URL bagi user biasa
     */
    public function mount(): void
    {
        abort_unless(auth()->user() && auth()->user()->role === 'admin', 403, 'Akses ditolak / forbidden');
        
        parent::mount();
    }
}