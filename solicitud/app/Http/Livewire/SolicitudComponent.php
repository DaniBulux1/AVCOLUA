<?php    

namespace App\Http\Livewire;

use Livewire\Component;

class SolicitudComponent extends Component
{
    public $nombre;
    public $dpi;

    // 👇 ESTE método debe existir y ser público
    public function guardar()
    {
        // Validación de ejemplo
        $this->validate([
            'nombre' => 'required|string|max:255',
            'dpi' => 'required|numeric',
        ]);

        // Guardado en la base de datos (si tienes un modelo Solicitud)
        // Solicitud::create([
        //     'nombre' => $this->nombre,
        //     'dpi' => $this->dpi,
        // ]);

        // Mensaje de confirmación
        session()->flash('success', 'Solicitud guardada con éxito ✅');
    }

    public function render()
    {
        return view('livewire.solicitud-component');
    }
}
