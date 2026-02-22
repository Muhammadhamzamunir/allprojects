<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BusinessResource\Pages;
use App\Filament\Resources\BusinessResource\RelationManagers;
use App\Models\Business;
use App\Models\Tenant;
use Filament\Forms;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Wizard;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\CheckboxColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class BusinessResource extends Resource
{
    protected static ?string $model = Tenant::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office-2';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Grid::make()->schema([
                    Wizard::make([
                        Wizard\Step::make('Personal Information')
                            ->schema([
                                Grid::make()->schema([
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

                                    // Password
                                    TextInput::make('password')
                                        ->password()
                                        ->label('Password')
                                        ->required()
                                        ->placeholder('Enter a secure password')
                                        ->default(''),

                                ])->columns(2)
                            ]),
                        Wizard\Step::make('Business Information')
                            ->schema([
                                Grid::make()->schema([
                                    TextInput::make('domain')
                                        ->required()
                                        ->prefix('https://')
                                        ->suffix('.fixitize.com')
                                        ->label('Store URL'),

                                    TextInput::make('application_key')
                                        ->required()
                                        ->label('Application Key'),

                                    TextInput::make('business_name')
                                        ->required()
                                        ->label('Business Name')
                                        ->placeholder('Enter Business'),
                                    TextInput::make('business_name')
                                        ->required()
                                        ->label('Branch Name')
                                        ->placeholder('Enter Business'),
                                ])->columns(2)
                            ])
                    ]),
                ])->columns(1),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('business_name'),
                TextColumn::make('full_name'),
                TextColumn::make('email')
                    ->copyable()
                    ->copyMessage('Email address copied')
                    ->copyMessageDuration(1500),
                TextColumn::make('domain.domain'),
                CheckboxColumn::make('is_active'),
                TextColumn::make('application_key')
                    ->copyable()
                    ->copyMessage('Application Key copied')
                    ->copyMessageDuration(1500),
                TextColumn::make('created_at'),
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
            'index' => Pages\ListBusinesses::route('/'),
            'create' => Pages\CreateBusiness::route('/create'),
            'edit' => Pages\EditBusiness::route('/{record}/edit'),
        ];
    }
}
