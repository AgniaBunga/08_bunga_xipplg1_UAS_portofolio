<?php

namespace App\Filament\Admin\Resources\Profiles\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;

class ProfilesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user_id')->sortable(),
                TextColumn::make('username')->searchable(),
                ImageColumn::make('foto_profil'),
                TextColumn::make('ringkasan_bio'),
                TextColumn::make('professional_visi'),
                TextColumn::make('professional_misi'),
                TextColumn::make('location'),
                TextColumn::make('date_of_birth')->date(),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([]);
    }
}