@extends('layouts.main')
@section('title', ucwords($categoria))

@section('conteudo')
    <section id="categoria">
        <x-alert />
        <h2>{{ ucwords($categoria) }}</h2>

        <div class="categoria-container">
        @if (count($livros) > 0)
            @foreach ($livros as $livro)
            <a class="categoria-livro" href="/livros/{{ $livro?->id }}">
                <div class="img-categoria">
                    <img src="https://www.apa.org/pubs/books/images/3844102-475.gif" alt="">
                </div>

                <h3>{{ $livro->titulo }}</h3>
            </a>
            @endforeach
            @else
                <img src="/img/void.png" alt="Nada encontrado">
                <h2>Ainda sem livros de {{ $categoria }}</h2>
            @endif
        </div>
    </section>
@endsection