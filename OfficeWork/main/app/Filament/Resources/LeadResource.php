<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LeadResource\Pages;
use App\Jobs\SendRegistrationInviteJob;
use App\Mail\DemoRegisterationMail;
use App\Mail\SendRegistrationInvite;
use App\Models\Admin\Lead;
use Filament\Forms;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class LeadResource extends Resource
{
    protected static ?string $model = Lead::class;

    protected static ?string $navigationIcon = 'heroicon-o-bolt';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('full_name')
                    ->required()
                    ->label('Full Name')
                    ->placeholder('Enter first name')
                    ->required(),

                TextInput::make('email')
                    ->email()
                    ->label('Email Address')
                    ->placeholder('Enter email address')
                    ->required(),

                TextInput::make('no_of_employees')
                ->label('No. of Employees')
                ->placeholder('Enter no. of employees')
                ->required(),

                TextInput::make('phone_number')
                    ->label('Phone Number')
                    ->tel()
                    ->placeholder('+1 555 123 4567')
                    ->required()
                    ->rule('regex:/^\+?[0-9]{7,15}$/'),
                    
                TextInput::make('business_website')
                    ->label('Business Website')
                    ->placeholder('Enter business name'),

                Grid::make(1)
                ->schema([
                    Forms\Components\CheckboxList::make('items')
                        ->label('What Items do you Repair?')
                        ->options([
                            'phones' => 'Phone',
                            'computer' => 'Computer',
                            'tablets' => 'Tablets',
                            'digital cameras' => 'Digital Cameras',
                            'gaming consoles' => 'Gaming Consoles',
                            'smart watches' => 'Smart Watches',
                            'drones' => 'Drones',
                            'other' => 'Other',
                        ])
                        ->columns(6)
                        ->gridDirection('row')
                ]),

                Forms\Components\Select::make('status')
                    ->options([
                        'new' => 'New',
                        'contacted' => 'Contacted',
                        'interested' => 'Interested',
                        'meeting booked' => 'Meeting Booked',
                        'meeting completed' => 'Meeting Completed',
                        'demo booked' => 'Demo Booked',
                        'demo completed' => 'Demo Completed',
                        'invitation sent' => 'Invitation Sent',
                        'qualified' => 'Qualified',
                        'closed' => 'Closed',
                        'cancelled' => 'Cancelled',
                    ])
                    ->native(false),
                TextInput::make('previous_system')
                    ->required()
                    ->label('What system are you using currently?'),

                Forms\Components\Textarea::make('additional')
                    ->label('Anything else you would like us to know?')
                    ->rows(3)
                    ->cols(20),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('full_name')->searchable()->sortable(),
                TextColumn::make('email')->searchable()->sortable()
                    ->copyable()
                    ->copyMessage('Email address copied')
                    ->copyMessageDuration(1500),
                TextColumn::make('no_of_employees')
                ->label('No. of Employees')
                ->sortable(),
                TextColumn::make('phone_number')
                ->label('Phone Number')
                ->sortable(),
                SelectColumn::make('status')
                    ->options([
                        'new' => 'New',
                        'contacted' => 'Contacted',
                        'interested' => 'Interested',
                        'meeting booked' => 'Meeting Booked',
                        'meeting completed' => 'Meeting Completed',
                        'demo booked' => 'Demo Booked',
                        'demo completed' => 'Demo Completed',
                        'invitation sent' => 'Invitation Sent',
                        'qualified' => 'Qualified',
                        'closed' => 'Closed',
                        'cancelled' => 'Cancelled',
                    ])
                    ->selectablePlaceholder(false)
                    ->afterStateUpdated(function (string $state, $record) {
                        $record->update(['status' => $state]);
                    }),
                TextColumn::make('created_at')->searchable()->sortable(),
                TextColumn::make('updated_at')->searchable()->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'new' => 'New',
                        'contacted' => 'Contacted',
                        'interested' => 'Interested',
                        'meeting booked' => 'Meeting Booked',
                        'meeting completed' => 'Meeting Completed',
                        'demo booked' => 'Demo Booked',
                        'demo completed' => 'Demo Completed',
                        'invitation sent' => 'Invitation Sent',
                        'qualified' => 'Qualified',
                        'closed' => 'Closed',
                        'cancelled' => 'Cancelled',
                    ])
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\Action::make('Send Registration Invite')
                        ->icon('heroicon-o-paper-airplane')
                    ->action(function(Lead $record) {
                        DB::transaction(function () use ($record) {
                            $token = bin2hex(random_bytes(32));
                            $record->invitation_token = $token;
                            $record->status = 'invitation sent';
                            $record->save();

                            dispatch(new SendRegistrationInviteJob($record));
                        });
                    }),
                    Tables\Actions\DeleteAction::make(),
                ]),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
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
            'index' => Pages\ListLeads::route('/'),
            'create' => Pages\CreateLead::route('/create'),
            'edit' => Pages\EditLead::route('/{record}/edit'),
        ];
    }
}
