<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Referencia;

class ReferenciasComponent extends Component
{
    public $asociado_id, $tipo, $nombre, $telefono, $fue_localizado, $conoce_asociado, $lo_recomienda, $parentesco, $observaciones;

    public function guardar()
    {
        $this->validate([
            'asociado_id' => 'required|integer',
            'tipo' => 'required|string',
            'nombre' => 'required|string',
            'telefono' => 'nullable|string'
        ]);

        Referencia::create([
            'asociado_id' => $this->asociado_id,
            'tipo' => $this->tipo,
            'nombre' => $this->nombre,
            'telefono' => $this->telefono,
            'fue_localizado' => $this->fue_localizado,
            'conoce_asociado' => $this->conoce_asociado,
            'lo_recomienda' => $this->lo_recomienda,
            'parentesco' => $this->parentesco,
            'observaciones' => $this->observaciones
        ]);

        session()->flash('message', 'Referencia guardada correctamente ✅');
        $this->reset();
    }

    public function render()
    {
       return view('livewire.referencias-component');
    }
}
