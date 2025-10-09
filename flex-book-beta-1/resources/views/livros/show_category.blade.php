@extends('layouts.main')
@section('titulo', 'Flex Books')

@section('conteudo')
    <section id="categoria">
        <h2>{{ $livros[0]->categoria }}</h2>
    </section>
@endsection