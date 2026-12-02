<?php

namespace App\Filament\Books;

use App\Filament\Books\RetailFormBuilderPartyResource\Pages;
use App\Models\RetailFormBuilderParty;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RetailFormBuilderPartyResource extends Resource
{
    protected static ?string $model = RetailFormBuilderParty::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationLabel = 'Accounts · Retail Form Builder';

    protected static ?string $modelLabel = 'Accounts · Retail Form Builder';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('shopper_name')->label('Shopper')->required()->maxLength(180),
                Forms\Components\TextInput::make('loyalty_code')->label('Loyalty code')->required()->maxLength(180),
                Forms\Components\TextInput::make('visit_count')->label('Visits')->numeric(),
                Forms\Components\Toggle::make('opted_in')->label('Opted in'),
                Forms\Components\Textarea::make('shopper_note')->label('Shopper note')->rows(4)->columnSpanFull(),
                Forms\Components\DatePicker::make('opened_on')->label('Opened'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('shopper_name')->label('Shopper')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('loyalty_code')->label('Loyalty code')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('visit_count')->label('Visits')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('opted_in')->label('Opted in')->boolean(),
                Tables\Columns\TextColumn::make('shopper_note')->label('Shopper note')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('opened_on')->label('Opened')->date()->sortable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
