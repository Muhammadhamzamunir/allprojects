<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $roleId = $data['role'] ?? null;
        unset($data['role']); // Remove role from the user table data

        return $data;
    }

    protected function afterSave(): void
    {
        $roleId = $this->data['role'] ?? null;

        if ($roleId) {
            $role = Role::find($roleId);
            if ($role) {
                $this->record->syncRoles([$role->name]); // Assign the role to the user
            }
        }
    }
}
