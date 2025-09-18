<?php

    namespace App\Filament\Resources;

    use App\Filament\Resources\CtaSectionResource\Pages;
    use App\Models\CtaSection;
    use Filament\Forms;
    use Filament\Forms\Form;
    use Filament\Resources\Resource;
    use Filament\Tables;
    use Filament\Tables\Table;

    class CtaSectionResource extends Resource
    {
        protected static ?string $model = CtaSection::class;

        protected static ?string $navigationIcon = 'heroicon-o-cursor-arrow-rays';
        protected static ?string $navigationGroup = 'Menu Utama';
        protected static ?string $navigationLabel = 'CTA Section';

        public static function form(Form $form): Form
        {
            return $form
                ->schema([
                    Forms\Components\Section::make()
                        ->schema([
                            Forms\Components\TextInput::make('title')
                                ->label('Judul Utama')
                                ->required(),
                            Forms\Components\Textarea::make('subtitle')
                                ->label('Sub Judul / Deskripsi')
                                ->required(),
                            Forms\Components\TextInput::make('button_text')
                                ->label('Teks Tombol')
                                ->required(),
                            Forms\Components\TextInput::make('button_url')
                                ->label('URL Tombol')
                                ->url()
                                ->required(),
                            Forms\Components\Toggle::make('is_active')
                                ->label('Jadikan Aktif?')
                                ->helperText('Hanya satu CTA yang bisa aktif dalam satu waktu.')
                                ->required(),
                        ])
                ]);
        }

        public static function table(Table $table): Table
        {
            return $table
                ->columns([
                    Tables\Columns\TextColumn::make('title')->searchable(),
                    Tables\Columns\IconColumn::make('is_active')->boolean(),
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

        public static function getPages(): array
        {
            return [
                'index' => Pages\ListCtaSections::route('/'),
                'create' => Pages\CreateCtaSection::route('/create'),
                'edit' => Pages\EditCtaSection::route('/{record}/edit'),
            ];
        }
    }
    
