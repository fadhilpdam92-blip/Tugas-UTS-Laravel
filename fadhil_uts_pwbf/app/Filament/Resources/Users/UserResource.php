<?php

namespace App\Filament\Resources\Users;

use App\Filament\Resources\Users\Pages\ListUsers;
use App\Models\User;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;   // ✅ gunakan Schema v5
use Filament\Tables\Table;
use Filament\Tables;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-users';
    
    protected static ?string $navigationLabel = 'Data User';
    protected static ?int $navigationSort = 4;

    /**
     * Keamanan RBAC: Hanya Admin yang bisa melihat menu ini di sidebar
     */
    public static function canViewAny(): bool
    {
        return auth()->user() && auth()->user()->role === 'admin';
    }

    /**
     * Struktur Form v5 Resmi
     */
    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            // Dikosongkan sesuai instruksi karena admin hanya memantau data
        ]);
    }

    /**
     * Struktur Table v5 Resmi
     */
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Lengkap')
                    ->searchable(),
                Tables\Columns\TextColumn::make('nickname')
                    ->label('Nama Panggilan'),
                Tables\Columns\TextColumn::make('email')
                    ->label('Email'),
                Tables\Columns\TextColumn::make('phone')
                    ->label('Nomor Telepon'),
                Tables\Columns\TextColumn::make('role')
                    ->label('Role')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'admin' => 'danger',
                        'user' => 'success',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tanggal Registrasi')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                // Dikosongkan agar tidak bisa di-edit/delete oleh admin secara langsung
            ])
            ->bulkActions([
                // Dikosongkan
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListUsers::route('/'),
        ];
    }
}
