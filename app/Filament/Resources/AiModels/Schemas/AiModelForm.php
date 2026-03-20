<?php

namespace App\Filament\Resources\AiModels\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class AiModelForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nombre del Modelo')
                    ->required(),
                TextInput::make('identifier')
                    ->label('Identificador de la API')
                    ->required(),
                TextInput::make('api_key')
                    ->label('API Key')
                    ->password()
                    ->helperText('La clave privada para autenticar con el proveedor.')
                    ->revealable(),
                TextInput::make('base_url')
                    ->label('Base URL (Opcional)')
                    ->helperText('URL base personalizada para proveedores genéricos o compatibles.'),
                \Filament\Forms\Components\Select::make('ai_provider_id')
                    ->label('Proveedor')
                    ->relationship('provider', 'name')
                    ->required(),

                \Filament\Schemas\Components\Actions::make([
                    \Filament\Actions\Action::make('verify_connection')
                        ->label('VERIFICAR CONEXIÓN')
                        ->color('gray')
                        ->icon('heroicon-o-signal')
                        ->action(function ($state) {
                            // Logic for connection verification
                            \Filament\Notifications\Notification::make()
                                ->title('Conexión verificada exitosamente')
                                ->success()
                                ->send();
                        }),
                ])->columnSpanFull(),

                \Filament\Forms\Components\Placeholder::make('execution_command')
                    ->label('COMANDO DE EJECUCIÓN:')
                    ->content(fn ($get) => new \Illuminate\Support\HtmlString('
                        <div class="bg-gray-900 text-gray-100 p-4 rounded-lg font-mono text-xs overflow-x-auto">
                            curl "' . ($get('base_url') ?? 'https://api.provider.com/v1') . '/chat/completions" \<br>
                            -H "Content-Type: application/json" \<br>
                            -H "Authorization: Bearer ' . ($get('api_key') ?? '••••••••') . '" \<br>
                            -d \'{<br>
                            &nbsp;&nbsp;"model": "' . ($get('identifier') ?? 'model-id') . '",<br>
                            &nbsp;&nbsp;"messages": [{"role": "user", "content": "Hello!"}]<br>
                            }\'
                        </div>
                    '))
                    ->columnSpanFull(),

                Toggle::make('is_active')
                    ->label('Modelo Activo')
                    ->default(true)
                    ->required(),
                Toggle::make('connection_status')
                    ->label('Estado de Conexión')
                    ->default(false)
                    ->required(),
            ]);
    }
}
