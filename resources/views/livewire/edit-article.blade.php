<div>
    <div>
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-6">



                @if (session('message'))
                    <div class="alert alert-success">
                        {{ session('message') }}
                    </div>
                @endif


                <form class="shadow p-5 rounded-5 bg-secondary"
                wire:submit='updateArticle'

                >
<!-- /resources/views/post/create.blade.php -->

<!-- Create Post Form -->
                    <div class="mb-3">
                        <label for="title" class="form-label">Titolo Articolo</label>
                        <input wire:model.live="title" type="text" class="form-control" id="title" aria-describedby="emailHelp">
                        <div class="text-danger fw-bold">@error('title') {{ $message }} @enderror</div>

                    </div>
                        <div class="mb-3">
                        <label for="subtitle" class="form-label">Sottotitolo Articolo</label>
                        <input wire:model="subtitle" type="text" class="form-control" id="subtitle" aria-describedby="emailHelp">
                            <div>@error('subtitle') {{ $message }} @enderror</div>
                    </div>
                        <div class="mb-3">
                        <label for="body" class="form-label">Corpo Articolo</label>
                        <textarea wire:model="body" class="form-control" id="body" cols="30" rows="10"></textarea>
                              <div>@error('body') {{ $message }} @enderror</div>

                    </div>

                    <button type="submit" class="btn btn-primary">Crea Articolo</button>
                </form>
            </div>
        </div>
    </div>








</div>

</div>
