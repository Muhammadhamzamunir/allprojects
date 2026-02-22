<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Spatie\Permission\Models\Role;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        if ($this->record) {
            $data['role'] = $this->record->roles->first()->id ?? null; // Get the role ID
        }

        $data['password'] = $data['password'] ?? '';
        $data['timezone'] = $data['timezone'] ?? 'UTC';

        return $data;
    }
    protected function mutateFormDataBeforeSave(array $data): array
    {
        $roleId = $data['role'] ?? null;
        unset($data['role']);

        return $data;
    }

    protected function afterSave(): void
    {
        $roleId = $this->data['role'] ?? null;

        if ($roleId) {
            $role = Role::find($roleId);
            if ($role) {
                $this->record->syncRoles([$role->name]);
            }
        }
    }
    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
