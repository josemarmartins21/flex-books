@extends('layouts.main')
@section('title', 'Flex Books - Categorias')

@section('conteudo')
<section id="categorias-show-container">
    <div id="banner-categoria"></div>
    <div id="categoria-content">
        <h2>Categoria</h2>
        <h3>Genêro</h3>

        <div id="categorias-card">
            @forelse ($categorias as $categoria)
                <a href="{{ route('categorias.show_categoria', ['categoria' => $categoria->id]) }}" class="categoria" style="background-image: url('/img/fundos/{{ $categoria->imagem }}.jpg')">
                    <h3>{{ ucwords($categoria->nome) }}</h3>
                </a>
                
            @empty
                <h2>Nenhum categoria encontrada</h2>
            @endforelse
        </div>

        <div id="generos-destacados-container">
            <h2>Coleções em destaque</h2>
        </div>
    </div>
</section> 
@endsection
