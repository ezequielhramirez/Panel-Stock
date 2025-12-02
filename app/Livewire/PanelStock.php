<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\On;
use App\Models\Producto;
use App\Events\StockActualizado;
use Illuminate\Support\Facades\Log;

class PanelStock extends Component
{
    public $productos;
    public $stockInputs = [];
    
    // Propiedades para CRUD
    public $mostrarModal = false;
    public $editandoProducto = null;
    public $nombre = '';
    public $descripcion = '';
    public $stock = 0;
    public $precio = 0;
    
    protected $rules = [
        'nombre' => 'required|string|max:255',
        'descripcion' => 'nullable|string',
        'stock' => 'required|integer|min:0',
        'precio' => 'required|numeric|min:0',
    ];
    
    public function mount()
    {
        $this->cargarProductos();
    }

    public function cargarProductos()
    {
        $this->productos = Producto::all();
        // Inicializar inputs de stock
        foreach ($this->productos as $producto) {
            $this->stockInputs[$producto->id] = $producto->stock;
        }
    }

    #[On('actualizarStock')]
    public function actualizarStock($productoId, $nuevoStock = null)
    {
        try {
            // Si no se proporciona stock, usar el del input
            if ($nuevoStock === null) {
                $nuevoStock = $this->stockInputs[$productoId] ?? 0;
            }

            $producto = Producto::find($productoId);
            
            if (!$producto) {
                $this->dispatch('mostrarNotificacion', 'Producto no encontrado', 'error');
                return;
            }
            
            $nuevoStock = (int)$nuevoStock;
            if ($nuevoStock < 0) {
                $this->dispatch('mostrarNotificacion', 'El stock no puede ser negativo', 'error');
                return;
            }

            $stockAnterior = $producto->stock;
            $producto->update(['stock' => $nuevoStock]);
            
            // Emitir evento de stock actualizado para otras pestañas
            event(new StockActualizado($producto));
            
            // Actualizar la lista local
            $this->cargarProductos();
            
            // Notificación se maneja por WebSocket para evitar duplicados
            
        } catch (\Exception $e) {
            $this->dispatch('mostrarNotificacion', 'Error: ' . $e->getMessage(), 'error');
        }
    }

    #[On('stockActualizadoRemoto')]
    public function stockActualizadoRemoto($event = [])
    {
        // Recargar productos cuando se recibe un evento remoto
        $this->cargarProductos();
        
        // No mostrar notificación aquí porque ya se maneja en el frontend
        // para evitar duplicados
    }

    public function eliminarProducto($productoId)
    {
        try {
            $producto = Producto::find($productoId);
            if ($producto) {
                $nombre = $producto->nombre;
                
                // Emitir evento ANTES de eliminar (para que otras pestañas tengan los datos)
                event(new StockActualizado($producto, 'deleted'));
                
                $producto->delete();
                $this->cargarProductos();
                
                // No mostrar notificación aquí, se maneja por WebSocket para evitar duplicados
            }
        } catch (\Exception $e) {
            $this->dispatch('mostrarNotificacion', 'Error al eliminar: ' . $e->getMessage(), 'error');
        }
    }

    // CRUD Methods
    public function abrirModalCrear()
    {
        $this->resetearFormulario();
        $this->mostrarModal = true;
    }

    public function abrirModalEditar($productoId)
    {
        $producto = Producto::find($productoId);
        if ($producto) {
            $this->editandoProducto = $producto->id;
            $this->nombre = $producto->nombre;
            $this->descripcion = $producto->descripcion;
            $this->stock = $producto->stock;
            $this->precio = $producto->precio;
            $this->mostrarModal = true;
        }
    }

    public function guardarProducto()
    {
        $this->validate();

        try {
            if ($this->editandoProducto) {
                // Actualizar producto existente
                $producto = Producto::find($this->editandoProducto);
                $producto->update([
                    'nombre' => $this->nombre,
                    'descripcion' => $this->descripcion,
                    'stock' => $this->stock,
                    'precio' => $this->precio,
                ]);
                
                // Emitir evento de actualización
                event(new StockActualizado($producto));
                
                // Notificación se maneja por WebSocket para evitar duplicados
            } else {
                // Crear nuevo producto
                $producto = Producto::create([
                    'nombre' => $this->nombre,
                    'descripcion' => $this->descripcion,
                    'stock' => $this->stock,
                    'precio' => $this->precio,
                ]);
                
                // Emitir evento de nuevo producto
                event(new StockActualizado($producto, 'created'));
                
                // Notificación se maneja por WebSocket para evitar duplicados
            }

            $this->cerrarModal();
            $this->cargarProductos();

        } catch (\Exception $e) {
            $this->dispatch('mostrarNotificacion', 'Error: ' . $e->getMessage(), 'error');
        }
    }

    public function cerrarModal()
    {
        $this->mostrarModal = false;
        $this->resetearFormulario();
    }

    private function resetearFormulario()
    {
        $this->editandoProducto = null;
        $this->nombre = '';
        $this->descripcion = '';
        $this->stock = 0;
        $this->precio = 0;
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.panel-stock');
    }
}
