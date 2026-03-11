<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\CheckboxList;
use Spatie\Permission\Models\Role;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        // Form bileşenlerini tanımla
        $components = [];
        
        // Kullanıcı adı alanı
        $components[] = TextInput::make('name')
            ->label('Ad Soyad')
            ->required()
            ->maxLength(255);
            
        // Email alanı - unique kontrolü ile
        $components[] = TextInput::make('email')
            ->label('E-posta')
            ->email()
            ->required()
            ->unique(ignoreRecord: true)
            ->maxLength(255);
            
        // Şifre alanı - sadece yeni kayıtta zorunlu
        $passwordField = TextInput::make('password')
            ->label('Şifre')
            ->password()
            ->minLength(8);
            
        if (request()->routeIs('*.create')) {
            $passwordField->required();
        }
        $components[] = $passwordField;
        
        // Rol seçimi
        $roleOptions = Role::all()->pluck('name', 'name')->toArray();
        $components[] = CheckboxList::make('roles')
            ->label('Roller')
            ->relationship('roles', 'name')
            ->options($roleOptions)
            ->columns(2);
            
        return $schema->components($components);
    }
}
