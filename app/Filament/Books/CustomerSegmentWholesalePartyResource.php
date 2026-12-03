<?php

namespace App\Filament\Books;

use App\Filament\Books\CustomerSegmentWholesalePartyResource\Pages;
use App\Models\CustomerSegmentWholesaleParty;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CustomerSegmentWholesalePartyResource extends Resource
{
    protected static ?string $model = CustomerSegmentWholesaleParty::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationLabel = 'Accounts · Customer Segment Wholesale';

    protected static ?string $modelLabel = 'Accounts · Customer Segment Wholesale';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('account_name')->label('Account')->required()->maxLength(180),
                Forms\Components\TextInput::make('contact_name')->label('Contact')->required()->maxLength(180),
                Forms\Components\TextInput::make('location_name')->label('Location')->required()->maxLength(180),
                Forms\Components\TextInput::make('quantity_count')->label('Quantity')->numeric(),
                Forms\Components\TextInput::make('handler_name')->label('Handler')->required()->maxLength(180),
                Forms\Components\TextInput::make('sequence_no')->label('Sequence')->numeric(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('account_name')->label('Account')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('contact_name')->label('Contact')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('location_name')->label('Location')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('quantity_count')->label('Quantity')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('handler_name')->label('Handler')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('sequence_no')->label('Sequence')->searchable()->sortable(),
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
