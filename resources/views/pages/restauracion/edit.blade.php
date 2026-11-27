<form wire:submit="update">

    <div class="form-group">
            <label for="">Estado</label>
                <select  wire:model='estados_id' class="form-control">
                    <option value="">Selecciona una categoria</option>
                    @foreach($estados as $estado)
                    <option value="{{$estado->idEstado}}">{{$estado->nombre_estado}}</option>
                    @endforeach
                </select>
                @error('estados_id')
                    <span class="text-danger">{{$message}}</span>
                @enderror
    </div>

    <button wire:click.prevent="update()" class="btn btn-success mt-3">Actualizar</button>
    <button wire:click.prevent="cancelUpdate()" class="btn btn-danger mt-3">Cancelar</button>

</form>