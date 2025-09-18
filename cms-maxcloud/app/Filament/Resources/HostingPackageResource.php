<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HostingPackageResource\Pages;
use App\Filament\Resources\HostingPackageResource\RelationManagers;
use App\Models\HostingPackage;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class HostingPackageResource extends Resource
{
    protected static ?string $model = HostingPackage::class;

    protected static ?string $navigationIcon = 'heroicon-o-server-stack';
    protected static ?string $navigationGroup = 'Menu Utama';
    protected static ?string $navigationLabel = 'Paket Hosting';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Textarea::make('description') // Textarea untuk deskripsi
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('price')
                    ->required()
                    ->numeric()
                    ->prefix('Rp'),
                Forms\Components\TextInput::make('cpu_cores')
                    ->required()
                    ->numeric()
                    ->label('CPU Cores'),
                Forms\Components\TextInput::make('memory')
                    ->required()
                    ->numeric()
                    ->label('Memory (GB)'),
                Forms\Components\TextInput::make('storage')
                    ->required()
                    ->numeric()
                    ->label('Storage (GB)'),
                Forms\Components\TextInput::make('bandwidth') // Field baru untuk bandwidth
                    ->required()
                    ->numeric()
                    ->label('Bandwidth (TB)'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->searchable(),
                Tables\Columns\TextColumn::make('price')->money('IDR')->sortable(),
                Tables\Columns\TextColumn::make('cpu_cores')->label('CPU')->sortable(),
                Tables\Columns\TextColumn::make('memory')->label('RAM (GB)')->sortable(),
                Tables\Columns\TextColumn::make('storage')->label('Storage (GB)')->sortable(),
                Tables\Columns\TextColumn::make('bandwidth')->label('Bandwidth (TB)')->sortable(),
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
            'index' => Pages\ListHostingPackages::route('/'),
            'create' => Pages\CreateHostingPackage::route('/create'),
            'edit' => Pages\EditHostingPackage::route('/{record}/edit'),
        ];
    }
}

