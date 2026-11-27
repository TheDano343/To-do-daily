<form wire:submit="store">
    
    <div class="form-group">

        <label>Tarea</label>
        <textarea class="form-control" rows="1" wire:model='nombre_tarea'></textarea>
        @error('nombre_tarea')
        <span class="text-danger">{{$message}}</span>
        @enderror

    </div>

    <div class="form-group">
            <label for="">Carpeta</label>
                <select  wire:model='categorias_id' class="form-control">
                    <option selected>Selecciona una carpeta</option>
                    @foreach($categorias as $categoria)
                    <option value="{{$categoria->idCaterogia}}">{{$categoria->nombre_categoria}}</option>
                    @endforeach
                </select>
                @error('categorias_id')
                    <span class="text-danger">{{$message}}</span>
                @enderror
        </div>

    <button class="btn btn-success mt-3">Enviar</button>

</form>