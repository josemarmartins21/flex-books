@if (@session('error'))
    <script>
        alert('Não foi possivel carrgar o livro.')
    </script>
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
