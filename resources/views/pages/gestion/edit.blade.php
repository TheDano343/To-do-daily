<form wire:submit="update">
    
    <div class="form-group">

        <label>Tarea</label>
        <textarea class="form-control" rows="1" wire:model='nombre_tarea'></textarea>
        @error('nombre_tarea')
        <span class="text-danger">{{$message}}</span>
        @enderror

    </div>

    <div class="form-group">
            <label for="">Categoria</label>
                <select  wire:model='categorias_id' class="form-control">
                    <option value="">Selecciona una categoria</option>
                    @foreach($categorias as $categoria)
                    <option value="{{$categoria->idCaterogia}}">{{$categoria->nombre_categoria}}</option>
                    @endforeach
                </select>
                @error('categorias_id')
                    <span class="text-danger">{{$message}}</span>
                @enderror
        </div>

    <button wire:click.prevent="update()" class="btn btn-success mt-3">Actualizar</button>
    <button wire:click.prevent="cancelUpdate()" class="btn btn-danger mt-3">Cancelar</button>

</form>