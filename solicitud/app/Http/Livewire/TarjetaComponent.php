<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Solicitud;


class TarjetaComponent extends Component
{
    public $nombre_asociado, $dpi_asociado, $direccion_asociado, $estado_civil_asociado, $id_asociado;
    public $telefono_asociado, $celular_asociado, $email_asociado;

    public $nombre_conyugue, $dpi_conyugue, $direccion_conyugue, $telefono_conyugue, $celular_conyugue, $email_conyugue;

    public $ocupacion, $ocupacion_otro, $cargo, $empresa, $direccion_empresa, $telefono_empresa;

    public $monto, $nombre_tarjeta, $nota, $usuario_consulta, $email_consulta;
   
    public $dpi;

    public function buscarPorDPI()

    {
        // Aquí se debe de poner la lógica de búsqueda por DPI
        // Ejemplo simple:
        // $this->resultado = User::where('dpi', $this->dpi)->first();

        session()->flash('message', "Buscando DPI: {$this->dpi}");
    }


    public function render()
    {
        return view('livewire.tarjeta-component');
    }
    
}
