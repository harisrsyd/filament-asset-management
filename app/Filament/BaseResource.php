<?php

namespace App\Filament;

use Filament\Resources\Resource;
use Illuminate\Support\Facades\Auth;

abstract class BaseResource extends Resource
{
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = Auth::id();
        $data['updated_by'] = Auth::id();
        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();
        return $data;
    }
}
