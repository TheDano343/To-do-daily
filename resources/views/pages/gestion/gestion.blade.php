<?php

use Livewire\Component;

use Livewire\Attributes\Rule;

use App\Models\Tarea;
use App\Models\Categoria;

new class extends Component
{
    #[Rule('required|unique:tareas')]
    public $nombre_tarea;

    public $busqueda = '';
    
    public $users_id;

    #[Rule('required')]
    public $categorias_id;

    public $estados_id;
    
    public $categorias;
    
    public $edit_mode=false;
    
    public $tarea_Id;

    public function store()
    {
        $this->validate();

        Tarea::create([
            'nombre_tarea' => $this->nombre_tarea,
            'users_id' => auth()->id(),
            'categorias_id' => $this->categorias_id,
            'estados_id' => 1
        ]);

        session()->flash('success','Tarea publicado');
        $this->resetInputFields(); 
    }

    public function edit($id)
    {
        $tarea = Tarea::find($id);

        $this->edit_mode = true;
        $this->nombre_tarea = $tarea->nombre_tarea;
        $this->categorias_id = $tarea->categorias_id;

        $this->tarea_Id = $id;
    }

    public function update()
    {
        $this->validate();

        $tarea = Tarea::find($this->tarea_Id);

        $tarea->update([
            'nombre_tarea' => $this->nombre_tarea,
            'categorias_id' => $this->categorias_id,
        ]);

        session()->flash('update','Tarea actualizado');
        $this->resetInputFields();
        $this->edit_mode = false;
    }

    public function resetInputFields()
    {
        $this->nombre_tarea = '';
        $this->categorias_id = '';

    }

     public function cancelUpdate()
    {
        $this->edit_mode=false;
        $this->resetInputFields();
    }

    public function delete($id)
    {
        $tarea = Tarea::find($id);
        $tarea->delete();
        session()->flash('destroy','Tarea eliminado');
    }

    public function render()
    {
        $this->categorias = Categoria::all();

        $tareas = Tarea::where('users_id', auth()->id())
        ->when($this->busqueda, function ($query) 
        {
            $query->where('nombre_tarea', 'like', '%' . $this->busqueda . '%');
        })
        ->orderBy('categorias_id', 'asc')
        ->paginate(10);
        return view('pages.gestion.gestion', compact('tareas'));

        // return view('pages.gestion.gestion',
        // [
        //     'tareas' =>  Tarea::where('users_id', auth()->id())
        //     ->latest()
        //     ->get()
        // ]);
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
        @include('pages.gestion.edit')
        @else
        @include('pages.gestion.create')
        @endif


        <div class="input-group mb-3 pt-3">
            <span class="input-group-text bg-transparent border-0">Buscar</span>
            <input type="search" class="form-control" wire:model.live="busqueda" placeholder="Ingresa una busqueda">
        </div>

        <div class="text-end">
            <button class="btn btn-success mt-3" wire:click="$refresh"><svg xmlns="http://www.w3.org/2000/svg"
                    width="16" height="16" fill="currentColor" class="bi bi-bootstrap-reboot" viewBox="0 0 16 16">
                    <path
                        d="M1.161 8a6.84 6.84 0 1 0 6.842-6.84.58.58 0 1 1 0-1.16 8 8 0 1 1-6.556 3.412l-.663-.577a.58.58 0 0 1 .227-.997l2.52-.69a.58.58 0 0 1 .728.633l-.332 2.592a.58.58 0 0 1-.956.364l-.643-.56A6.8 6.8 0 0 0 1.16 8z" />
                    <path
                        d="M6.641 11.671V8.843h1.57l1.498 2.828h1.314L9.377 8.665c.897-.3 1.427-1.106 1.427-2.1 0-1.37-.943-2.246-2.456-2.246H5.5v7.352zm0-3.75V5.277h1.57c.881 0 1.416.499 1.416 1.32 0 .84-.504 1.324-1.386 1.324z" />
                </svg></button>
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
                        <button wire:click="edit({{$tarea->idTarea}})" class="btn btn-primary btn-sm">Editar</button>
                        <button wire:click="delete({{$tarea->idTarea}})" class="btn btn-danger btn-sm">Eliminar</button>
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