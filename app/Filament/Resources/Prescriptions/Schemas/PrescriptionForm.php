<?php

namespace App\Filament\Resources\Prescriptions\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\MarkdownEditor;

class PrescriptionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
            MarkdownEditor::make('content')
            ]);
    }
}
