<?php

return [
    App\Providers\AppServiceProvider::class,
    App\Providers\Filament\AdminPanelProvider::class,
];
return $panel
    ->default()
    ->id('admin')
    ->path('admin')
    ->login()
    ->registration() 

    