<?php

namespace App\Filament\Pages;

use Filament\Facades\Filament;
use Filament\Pages\Page;
use Filament\Panel;
use Illuminate\Support\Facades\Auth;
use BackedEnum;

class Logout extends Page
{
    protected static string $routePath = '/logout';

    protected static ?string $navigationLabel = 'Logout';

    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-arrow-left-on-rectangle';

    protected static ?int $navigationSort = 3;

    public function mount(): void
    {
        Auth::guard(Filament::getAuthGuard())->logout();

        request()->session()->invalidate();
        request()->session()->regenerateToken();

        redirect(Filament::getLoginUrl());
    }
}
