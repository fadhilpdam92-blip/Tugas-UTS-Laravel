<?php

namespace App\Filament\Pages;

use BackedEnum;
use Filament\Auth\Pages\EditProfile as FilamentEditProfile;
use Filament\Facades\Filament;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class EditProfile extends FilamentEditProfile
{
    protected static bool $isDiscovered = false;
    protected static ?string $title = 'Profil Pengguna';
    protected static ?string $navigationLabel = 'Profil';
    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-user';
    protected static ?int $navigationSort = 2;
    protected static ?string $description = 'Kelola informasi akun dan keamanan akun Anda.';
    protected static string $layout = 'filament-panels::components.layout.index';

    public static function isSimple(): bool
    {
        return false;
    }

    public function form(Schema $schema): Schema
    {
        $schema = parent::defaultForm($schema);

        return $schema
            ->components([
                Section::make('Profil Pengguna')
                    ->description(self::$description)
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('nickname')
                                    ->label('Nama Panggilan')
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('phone')
                                    ->label('Nomor Telepon')
                                    ->tel()
                                    ->required()
                                    ->maxLength(50),
                            ]),
                    ]),
                Section::make('Keamanan Akun')
                    ->schema([
                        TextInput::make('currentPassword')
                            ->label('Password Lama')
                            ->password()
                            ->belowContent('Masukkan password saat ini jika ingin mengganti password.')
                            ->autocomplete('current-password')
                            ->currentPassword(guard: Filament::getAuthGuard())
                            ->revealable(filament()->arePasswordsRevealable())
                            ->required(fn (Get $get): bool => filled($get('password')))
                            ->dehydrated(false),

                        TextInput::make('password')
                            ->label('Password Baru')
                            ->password()
                            ->autocomplete('new-password')
                            ->revealable(filament()->arePasswordsRevealable())
                            ->helperText('Password baru minimal 8 karakter.')
                            ->rule(Password::min(8))
                            ->showAllValidationMessages()
                            ->dehydrated(fn ($state): bool => filled($state))
                            ->dehydrateStateUsing(fn ($state): string => Hash::make($state))
                            ->live(debounce: 500)
                            ->nullable(),

                        TextInput::make('passwordConfirmation')
                            ->label('Konfirmasi Password Baru')
                            ->password()
                            ->autocomplete('new-password')
                            ->revealable(filament()->arePasswordsRevealable())
                            ->required(fn (Get $get): bool => filled($get('password')))
                            ->dehydrated(false),
                    ]),
            ]);
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data = parent::mutateFormDataBeforeSave($data);

        if (empty($data['password'])) {
            unset($data['password'], $data['passwordConfirmation'], $data['currentPassword']);
        }

        return $data;
    }

    public function save(): void
    {
        $this->validate([ 
            'data.nickname' => ['required', 'string', 'max:255'],
            'data.phone' => ['required', 'string', 'max:50'],
            'data.password' => ['nullable', 'string', 'min:8'],
            'data.passwordConfirmation' => ['required_with:data.password', 'same:data.password'],
        ], [
            'data.password.min' => 'Password baru minimal 8 karakter.',
            'data.passwordConfirmation.same' => 'Konfirmasi password tidak cocok.',
            'data.passwordConfirmation.required_with' => 'Konfirmasi password tidak cocok.',
        ]);

        parent::save();

        Notification::make()
            ->success()
            ->title('Berhasil')
            ->body('Profil berhasil diperbarui.')
            ->send();
    }
}
