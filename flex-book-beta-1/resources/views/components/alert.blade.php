@if (session('error'))
   <p>{{ session('error') }}</p>
@endif

@if (@session('success'))
   
@endif

@if ($errors->any())
<div class="error">
    @foreach ($errors->all() as $erro)
            <p>{{ $erro }}</p>
    @endforeach
        </div>
@endif
