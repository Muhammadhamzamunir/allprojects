<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Filament\Resources\UserResource\RelationManagers;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Spatie\Permission\Models\Role;

class UserResource extends Resource
{
    protected static ?string $model = \App\Models\Admin\User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // First Name (Required)
                TextInput::make('first_name')
                    ->required()
                    ->label('First Name')
                    ->placeholder('Enter first name'),

                // Last Name
                TextInput::make('last_name')
                    ->label('Last Name')
                    ->placeholder('Enter last name'),

                // Email
                TextInput::make('email')
                    ->email()
                    ->label('Email Address')
                    ->placeholder('Enter email address')
                    ->required(),

                // Phone Number
                TextInput::make('phone')
                    ->tel()
                    ->label('Phone Number')
                    ->placeholder('Enter phone number'),

                // Role (Dropdown)
                Select::make('role')
                    ->options(
                        Role::pluck('name', 'id')
                            ->mapWithKeys(function ($name, $id) {
                                return [$id => ucwords($name)];
                            })
                            ->toArray()
                    )
                    ->label('Role')
                    ->required(),

                // Password
                TextInput::make('password')
                    ->password()
                    ->label('Password')
                    ->required()
                    ->placeholder('Enter a secure password')
                    ->default(''),

                // Time Zone
                TextInput::make('timezone')
                    ->label('Time Zone')
                    ->placeholder('Enter time zone (e.g., UTC, GMT+5)')
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('full_name'),
                TextColumn::make('email')
                    ->copyable()
                    ->copyMessage('Email address copied')
                    ->copyMessageDuration(1500),
                TextColumn::make('phone')
                    ->copyable()
                    ->copyMessage('Phone copied')
                    ->copyMessageDuration(1500),
                TextColumn::make('roles.name')
                    ->label('Role')
                    ->formatStateUsing(fn ($state) => ucwords($state)),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])->defaultSort('created_at', 'desc');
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
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
