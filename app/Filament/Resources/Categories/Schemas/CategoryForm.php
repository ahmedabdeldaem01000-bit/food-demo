<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Category details')
                ->schema([
                    TextInput::make('name')
                        ->label('Name (English)')
                        ->required()
                        ->maxLength(255)
                        ->unique(ignoreRecord: true),
                    TextInput::make('name_ar')
                        ->label('Name (Arabic)')
                        ->required()
                        ->maxLength(255),
                    FileUpload::make('image')
                        ->image()
                        ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                        ->maxSize((int) config('media.images.category.max_upload_kilobytes'))
                        ->automaticallyResizeImagesMode('contain')
                        ->automaticallyResizeImagesToWidth((string) config('media.images.category.max_dimension'))
                        ->automaticallyResizeImagesToHeight((string) config('media.images.category.max_dimension'))
                        ->imageEditor()
                        ->disk('public')
                        ->directory('images/categories')
                        ->visibility('public'),
                ])
                ->columns(2),
        ]);
    }
}
