@extends('layouts.main')
@section('title', ucwords($nome_categoria))

@section('conteudo')
    <section id="categoria">
        <x-alert />
        <h2><x-voltar /> {{ ucwords($nome_categoria) }}</h2>

        <div class="categoria-container">
            @forelse ($livros as $livro)
            <a class="categoria-livro" href="{{ route('livros.show', ['livro' => $livro->id]) }}">
                <div class="img-categoria">
                    <img src="/uploads/{{ $livro->imagem }}" alt="">
                </div>

                <h3>{{ $livro->titulo }}</h3>
            </a> 
            @empty
                <img src="/img/void.png" alt="Nada encontrado">
                <h2>Ainda sem livros de {{ $nome_categoria }}</h2>
                
            @endforelse 
            <div class="pagination">
                {{ $livros->links() }}
            </div>
        </div>
    </section>
@endsection