@extends('layouts.main')
@section('titulo', 'Flex Books')

@section('conteudo')
    <section id="categoria">
        <h2>{{ ucwords($categoria) }}</h2>

        <div class="categoria-container">
            <a class="categoria-livro" href="/livros/{{ $livros[0]->id??'' }}">
                <div class="img-categoria">
                    <img src="https://www.apa.org/pubs/books/images/3844102-475.gif" alt="">
                </div>

                <h3>Talking About Sex in Psychotherapy</h3>
            </a>
            <a class="categoria-livro" href="#">
                <div class="img-categoria">
                    <img src="https://www.apa.org/images/3842665-150_tcm7-339676.gif" alt="">
                </div>

                <h3>Talking About Sex in Psychotherapy</h3>
            </a>
            <a class="categoria-livro" href="#">
                <div class="img-categoria">
                    <img src="https://www.apa.org/images/3844744-150_tcm7-337339.gif" alt="">
                </div>

                <h3>Talking About Sex in Psychotherapy</h3>
            </a>
            <a class="categoria-livro" href="#">
                <div class="img-categoria">
                    <img src="https://www.apa.org/pubs/books/images/3843310-475.gif" alt="">
                </div>

                <h3>Talking About Sex in Psychotherapy</h3>
            </a>
            <a class="categoria-livro" href="#">
                <div class="img-categoria">
                    <img src="https://www.apa.org/pubs/books/images/3843310-475.gif" alt="">
                </div>

                <h3>Talking About Sex in Psychotherapy</h3>
            </a>
            <a class="categoria-livro" href="#">
                <div class="img-categoria">
                    <img src="https://www.apa.org/pubs/books/images/3843310-475.gif" alt="">
                </div>

                <h3>Talking About Sex in Psychotherapy</h3>
            </a>
            <a class="categoria-livro" href="#">
                <div class="img-categoria">
                    <img src="https://www.apa.org/pubs/books/images/3843310-475.gif" alt="">
                </div>

                <h3>Talking About Sex in Psychotherapy</h3>
            </a>
            <a class="categoria-livro" href="#">
                <div class="img-categoria">
                    <img src="https://www.apa.org/pubs/books/images/3843310-475.gif" alt="">
                </div>

                <h3>Talking About Sex in Psychotherapy</h3>
            </a>
            <a class="categoria-livro" href="/livros/{id}">
                <div class="img-categoria">
                    <img src="https://www.apa.org/pubs/books/images/3843310-475.gif" alt="">
                </div>

                <h3>Talking About Sex in Psychotherapy</h3>
            </a>
        </div>
    </section>
@endsection