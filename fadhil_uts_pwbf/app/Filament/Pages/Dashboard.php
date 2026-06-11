<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as FilamentDashboard;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Html;
use Filament\Schemas\Schema;

class Dashboard extends FilamentDashboard
{
    protected static ?int $navigationSort = 1;
    protected static ?string $navigationLabel = 'Dashboard';

    public function getTitle(): string
    {
        $user = auth()->user();

        if ($user && method_exists($user, 'isAdmin') && $user->isAdmin()) {
            return 'Admin Dashboard';
        }

        return 'User Dashboard';
    }

    public function content(Schema $schema): Schema
    {
        $user = auth()->user();

        return $schema
            ->components([
                Html::make(fn () => $this->getHeroHtml($user)),
                Grid::make(3)
                    ->schema([
                        Html::make(fn () => $this->getStatCardHtml('Tingkat Hak Akses', e($user->role), 'admin')),
                        Html::make(fn () => $this->getStatCardHtml('Nama Panggilan', e($user->nickname), 'user')),
                        Html::make(fn () => $this->getStatCardHtml('Nomor Kontak', e($user->phone), 'phone')),
                    ]),
            ]);
    }

    protected function getHeroHtml($user): string
    {
        $name = e($user->name);
        $roleLabel = $user->isAdmin() ? 'Admin' : 'User';
        $subtitle = $user->isAdmin()
            ? 'Sistem kendali hak akses berbasis Role-Based Access Control (RBAC) aktif. Anda memegang kendali penuh atas manajemen pangkalan data.'
            : 'Selamat datang di ruang kerja Anda. Anda dapat melihat informasi akun dan hak akses yang diberikan.';

        return <<<HTML
<div class="rounded-3xl overflow-hidden bg-linear-to-r from-blue-700 to-blue-500 text-white shadow-xl">
    <div class="px-8 py-10">
        <p class="text-sm uppercase tracking-[0.24em] text-blue-100/80">{$roleLabel} Dashboard</p>
        <h1 class="mt-4 text-3xl font-semibold">Selamat Datang Kembali, {$name}!</h1>
        <p class="mt-4 max-w-2xl text-sm leading-6 text-blue-100/90">{$subtitle}</p>
    </div>
</div>
HTML;
    }

    protected function getStatCardHtml(string $title, string $value, string $type): string
    {
        $icon = match ($type) {
            'admin' => '👑',
            'user' => '👤',
            'phone' => '📞',
            default => 'ℹ️',
        };

        return <<<HTML
<div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
    <div class="flex items-center gap-3">
        <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-slate-100 text-lg">{$icon}</div>
        <div>
            <p class="text-sm font-medium text-slate-500">{$title}</p>
            <p class="mt-2 text-xl font-semibold text-slate-900">{$value}</p>
        </div>
    </div>
</div>
HTML;
    }

}
