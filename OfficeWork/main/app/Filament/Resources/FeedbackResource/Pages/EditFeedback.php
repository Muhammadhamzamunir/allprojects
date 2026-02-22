<?php

namespace App\Filament\Resources\FeedbackResource\Pages;

use App\Filament\Resources\FeedbackResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditFeedback extends EditRecord
{
    protected static string $resource = FeedbackResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function afterSave()
    {
        $record = $this->record;
        $replyContent = $this->data['reply_content'] ?? null;

        if ($replyContent) {
            \App\Models\Admin\Feedback::create([
                'type' => 'comment',
                'title' => '',
                'comment' => $this->data['reply_content'],
                'created_by' => [
                    'user_id' => auth()->id(),
                    'user_name' => auth()->user()->full_name,
                ],
                'parent_id' => $record->id,
            ]);
        }
        $this->redirect($this->getResource()::getUrl('edit', ['record' => $record]));
    }
}
