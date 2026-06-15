<div>
    {{-- Success is as dangerous as failure. --}}
<div class="container my-4">
    <div class="row">
        <div class="col-12 col-md-6">
               <h2> Sono un componente Livewire</h2>
        </div>
    </div>

</div>

<div class="display-3">{{ $count }}</div>

    <button wire:click="increment" class="btn btn-primary">+</button>
 {{-- Onclick di JS --}}
    <button wire:click="decrement" class="btn btn-danger">-</button>
    <button wire:click="incrementByNum({{$myNum}})" class="btn btn-info">+{{ $myNum }}</button>

</div>
