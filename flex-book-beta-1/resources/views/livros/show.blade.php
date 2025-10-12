@extends('layouts.main')
@section('title', ucfirst($livro->titulo))

@section('conteudo')
<section id="show">
    <div id="show-container">
        <div id="show-img">
            <img src="https://www.apa.org/pubs/books/images/3844102-475.gif" alt="">
        </div>

        <div id="show-info">
            <h2>Talking About Sex in <br> Psychotherapy</h2>
            <p>Publicado por: <strong>Josimar Martins</strong></p>
            <span id="data-publicacao"><strong>Data de publicação: {{ $livro->created_at?->format("d/m/Y, h:i") }}</strong></span>
            <div id="downlod-read">
                <a href="#" class="baixar">Baixar</a>
                <a href="/02 - Instalacao do Servidor MySQL.pdf" class="ler">Ler</a>
            </div>
        </div>

    </div>
    
    <hr>

    <div id="descricao">
        <h2>Acerca do livro</h2>
        <p>
            Lorem ipsum dolor sit amet consectetur adipisicing elit. Repellendus error explicabo molestias voluptatem porro reiciendis fugiat ipsam hic blanditiis quasi, ipsum dolor expedita? Minus quis
        </p>
        <p>
            provident reiciendis, adipisci iure quo!
            Lorem ipsum dolor sit amet consectetur adipisicing elit. A officiis eveniet totam obcaecati nemo magni accusamus reprehenderit iure vel explicabo, molestiae repellat cum quasi commodi eligendi. Voluptatum asperiores modi aliquam!
        </p>
        <p>
            Lorem ipsum dolor sit amet consectetur adipisicing elit. Obcaecati, placeat culpa nostrum consequatur amet id! Consequuntur dolorum doloremque esse iste reiciendis delectus obcaecati sed nisi incidunt, alias iure quasi. Blanditiis.
        </p>
    </div>
</section>
@endsection