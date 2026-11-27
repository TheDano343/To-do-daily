<?php

use Livewire\Component;

use Livewire\Attributes\Rule;
use Livewire\WithPagination;

use App\Models\Tarea;
use App\Models\Estado;

new class extends Component
{   
    use WithPagination;
    protected $paginationTheme = 'bootstrap';

    public $busqueda = '';

    public $users_id;

    #[Rule('required')]
    public $estados_id;
    
    public $categorias;

    public $estados;
    
    public $edit_mode=false;
    
    public $tarea_Id;

    public function edit($id)
    {
        $tarea = Tarea::find($id);

        $this->edit_mode = true;
        $this->estados_id = $tarea->estados_id;

        $this->tarea_Id = $id;
    }

    public function update()
    {
        $this->validate();

        $tarea = Tarea::find($this->tarea_Id);

        $tarea->update([
            'estados_id' => $this->estados_id,
        ]);

        session()->flash('update','Tarea actualizado');
        $this->resetInputFields();
        $this->edit_mode = false;
    }

    public function resetInputFields()
    {
        $this->estados_id = '';
    }

     public function cancelUpdate()
    {
        $this->edit_mode=false;
        $this->resetInputFields();
    }

    // public function render()
    // {
    //     $this->estados = Estado::all();

    //         $tareas = Tarea::where('users_id', auth()->id())
    //         ->where('estados_id', 1)
    //         ->orWhere('nombre_tarea', 'like', "%$this->busqueda%")
    //         ->orderBy('categorias_id', 'asc')
    //         ->paginate(10);
    //         return view('pages.dashboard.dashboard',compact('tareas'));
    // }

    public function render()
    {
    $this->estados = Estado::all();

    $tareas = Tarea::where('users_id', auth()->id())
        ->where('estados_id', 1)
        ->when($this->busqueda, function ($query) 
        {
            $query->where('nombre_tarea', 'like', '%' . $this->busqueda . '%');
        })
        ->orderBy('categorias_id', 'asc')
        ->paginate(10);

        return view('pages.dashboard.dashboard', compact('tareas'));
    }

};
?>

<div class="container mt-3">

    <div>
        @if (session()->has('message'))
        <div class="alert alert-success">
            {{session('message')}}
        </div>
        @endif

        @if($edit_mode)
        @include('pages.dashboard.edit')
        @endif

        <div class="input-group mb-3 pt-3">
            <span class="input-group-text bg-transparent border-0">Buscar</span>
            <input type="search" class="form-control" wire:model.live="busqueda" placeholder="Ingresa una busqueda">
        </div>

        <div class="text-end">
            <button class="btn btn-success mt-3" wire:click="$refresh">Refrescar</button>
        </div>

        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Tarea</th>
                    <th>Categoria</th>
                    <th>Estatus</th>
                    <th width="150px">Accion</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tareas as $tarea)
                <tr>
                    <td>{{$tarea->nombre_tarea}}</td>
                    <td>{{$tarea->Categoria->nombre_categoria}}</td>
                    <td>{{$tarea->Estado->nombre_estado}}</td>
                    <td>
                        <button wire:click="edit({{$tarea->idTarea}})"
                            class="btn btn-primary btn-sm">Actualizar</button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="d-flex flex-wrap justify-content-center">
        {{ $tareas->links() }}
    </div>
</div>