<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;
use App\Http\Livewire\TarjetaComponent;
use App\Http\Livewire\ReferenciasComponent;
use App\Http\Livewire\SolicitudComponent;// 👈 importa tu componente
class AppServiceProvider extends ServiceProvider

{
 
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // 👇 registramos el componente con el nombre que usarás en Blade
        Livewire::component('tarjeta-component', TarjetaComponent::class);
        Livewire::component('referencias-component', ReferenciasComponent::class);// 👈 registra tu componente
        Livewire::component('solicitud-component', SolicitudComponent::class);// 👈 registra tu componente
    }

}
