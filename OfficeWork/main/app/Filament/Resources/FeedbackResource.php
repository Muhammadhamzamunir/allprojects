<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FeedbackResource\Pages;
use App\Filament\Resources\FeedbackResource\RelationManagers;
use App\Models\Feedback;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Form;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class FeedbackResource extends Resource
{
    protected static ?string $model = \App\Models\Admin\Feedback::class;

    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-left-right';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('status')
                    ->options([
                        'submitted' => 'Submitted',
                        'under review' => 'Under Review',
                        'planned' => 'Planned',
                        'in_development' => 'In Development',
                        'delivered' => 'Delivered',
                    ])
                    ->selectablePlaceholder(false),

                Forms\Components\View::make('comment')
                    ->view('filament.components.markdown-view')
                    ->label('Comment')
                    ->columnSpan(2)
                    ->dehydrated(false)
                    ->viewData([
                        'title' => $form->getRecord()->title ?? '',
                        'comment' => $form->getRecord()->comment ?? '',
                        'replies' => $form->getRecord()->replies ?? '',
                        'status' => $form->getRecord()->status ?? '',
                        'type' => $form->getRecord()->type ?? '',
                        'created_by' => $form->getRecord()->created_by['user_name'] ?? '',
                        'created_at' => $form->getRecord()->created_at ?? '',
                    ]),

                MarkdownEditor::make('reply_content')
                    ->label('Leave your reply here')
                    ->placeholder('Enter your reply')
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->query(\App\Models\Admin\Feedback::where('type', '!=', 'comment'))
            ->columns([
                TextColumn::make('uid')->label('Ticket#')->searchable()->sortable(),
                TextColumn::make('title')
                    ->description(function ($record) {
                        return $record->created_by['user_name'];
                    })->html(),

                TextColumn::make('type')
                    ->formatStateUsing(fn ($state) => ucfirst($state))
                    ->badge(fn ($record) => ucfirst($record->type))->sortable(),

                SelectColumn::make('status')
                    ->options([
                        'submitted' => 'Submitted',
                        'under review' => 'Under Review',
                        'planned' => 'Planned',
                        'in development' => 'In Development',
                        'delivered' => 'Delivered',
                    ])
                    ->selectablePlaceholder(false)
                    ->afterStateUpdated(function (string $state, $record) {
                        $record->update(['status' => $state]);
                    }),
                TextColumn::make('up votes')
                ->getStateUsing(function ($record) {
                    return $record->votes()->where('is_upvote', true)->count();  // Get the count of related votes
                })
                ->default(0),

                TextColumn::make('down votes')
                    ->getStateUsing(function ($record) {
                        return $record->votes()->where('is_upvote', false)->count();  // Get the count of related votes
                    })
                    ->default(0),

                TextColumn::make('replies')
                    ->getStateUsing(function ($record) {
                        return $record->replies()->count();  // Get the count of related votes
                    })
                    ->default(0),

                TextColumn::make('created_at')
                    ->getStateUsing(function ($record) {
                        return \Illuminate\Support\Carbon::parse($record->created_at)->format('M j g:iA');
                    })->searchable()->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make('reply')
                    ->label('Reply')
                    ->icon('heroicon-o-chat-bubble-left-right')
                    ->tooltip('Reply to feedback'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])->defaultSort('created_at', 'desc');
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Section::make('Feedback Details')
                    ->schema([
                        TextEntry::make('title')
                            ->label('Feedback Title')
                            ->formatStateUsing(fn ($state) => $state ?? 'No title provided')
                            ->columns(1),

                        TextEntry::make('comment')
                            ->label('Comment')
                            ->markdown()
                            ->formatStateUsing(fn ($state) => $state ?? 'No comment provided')
                            ->columns(2),

                        \Filament\Infolists\Components\Grid::make(2)
                            ->schema([
                                TextEntry::make('type')
                                    ->label('Other')
                                    ->formatStateUsing(function ($record) {
                                        return $record->created_by['user_name']. ' '. $record->created_at. ' '. ucfirst($record->type);
                                    })
                                    ->columns(2),

                                TextEntry::make('status')
                                    ->label('Status')
                                    ->formatStateUsing(fn ($state) => ucfirst($state) ?? 'No title provided')
                                    ->badge()
                                    ->color(fn (string $state): string => match ($state) {
                                        'submitted' => 'gray',
                                        'under review' => 'warning',
                                        'planned' => 'info',
                                        'in development' => 'primary',
                                        'delivered' => 'success',
                                        default => 'secondary',
                                    }),
                                TextEntry::make('up_votes')
                                    ->label('Up Votes')
                                    ->getStateUsing(fn ($record) => $record->votes()->where('is_upvote', true)->count())
                                    ->default(0),
                                TextEntry::make('down_votes')
                                    ->label('Down Votes')
                                    ->getStateUsing(fn ($record) => $record->votes()->where('is_upvote', false)->count())
                                    ->default(0),
                            ]),

                    ]),

                Section::make('Reply')
                    ->schema([
                        TextEntry::make('reply_content')
                            ->label('Admin Reply')
                            ->markdown()
                            ->default('No reply provided'),
                    ])
                    ->extraAttributes(['class' => 'border border-gray-300 rounded-lg p-4'])
                    ->headerActions([
                        \Filament\Infolists\Components\Actions\Action::make('edit_reply')
                            ->label('Edit Reply')
                            ->form([
                                MarkdownEditor::make('reply_content')
                                    ->label('Admin Reply')
                                    ->placeholder('Enter your reply')
                                    ->default(fn ($record) => $record->reply_content)
                                    ->required(),
                            ])
                            ->action(function ($record, array $data) {
                                $record->update(['reply_content' => $data['reply_content']]);
                            })
                            ->modalHeading('Edit Admin Reply')
                            ->modalSubmitActionLabel('Save Reply')
                            ->color('primary')
                            ->icon('heroicon-o-pencil'),
                    ]),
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
            'index' => Pages\ListFeedback::route('/'),
            'create' => Pages\CreateFeedback::route('/create'),
            'edit' => Pages\EditFeedback::route('/{record}/edit'),
        ];
    }
}
