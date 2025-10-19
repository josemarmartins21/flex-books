@extends('layouts.main')
@section('title', ucfirst($livro->titulo))

@section('conteudo')
<section id="show">
    <div id="show-container">
        <div id="show-img">
            <img src="/uploads/{{ $livro->imagem }}" alt="{{ $livro->titulo }}">
        </div>

        <div id="show-info">
            <h2>{{ $livro->titulo }}</h2>
            <p>Publicado por: <strong>Josimar Martins</strong></p>
            <span id="data-publicacao"><strong>Data de publicação: {{ $livro->created_at?->format("d/m/Y, h:i") }}</strong></span>
            <div id="downlod-read">
                <a href="{{ route('livros.contarDonwload', ['id' => $livro->id]) }}" class="baixar" download="{{ $livro->titulo }}.pdf">Baixar</a>
                <a href="/uploads/livros/{{ $livro->livro }}" class="ler">Ler</a>
            </div>
        </div>

    </div>
    
    <hr>

    <div id="descricao">
        <h2>Acerca do livro</h2>
        <p>
            {{ $livro->descricao }}
        </p>
        
    </div>
</section>
@endsection