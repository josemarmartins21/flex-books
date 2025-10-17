@extends('layouts.main')
@section('title', 'Editar ' . $livro->titulo)

@section('conteudo')
<section id="create">
 <div class="form-container">
    <h2>Editar {{ $livro->titulo }}</h2>
    <form action="{{ route('livros.update', ['livro' => $livro->id]) }}" method="post" enctype="multipart/form-data">
        @method("PUT")
        @csrf
        <x-alert />
        <div class="form-control">
            <label for="livro">Livro</label>
            <input type="file" name="livro" id="livro"  accept=".pdf" value="{{ old('livro', $livro->livro) }}">
        </div>
        <div class="form-control">
            <label for="titulo">Titulo</label>
            <input type=" text" placeholder="Titulo" name="titulo" id="titulo" maxlength="50" value="{{ old('titulo', $livro->titulo) }}">
        </div>
        <div class="form-control">
            <label for="categoria">Categoria</label>
            <select id="input-categoria" name="categoria">
            <option value="{{ old('categoria', $livro->categoria) }}" selected>Seleciona uma categoria</option>
            <option value="romance">Romance</option>
            <option value="fantasia">Fantasia</option>
            <option value="ficcao-cientifica">Ficção científica</option>
            <option value="autoajuda">Autoajuda</option>
            <option value="biografia">Biografia</option>
            <option value="educacao">Educação</option>
            <option value="tecnologia">Tecnologia</option>
            </select>
        </div>
        <div class="form-control">
            <label for="descricao">Descrição</label>
            <textarea name="descricao" id="descricao" cols="40" rows="10" >
                {{ old('descricao', $livro->descricao) }}
            </textarea>
        </div>
        <div class="form-control">
            <label for="autor">Autor</label>
            <input type="text" name="autor" id="autor" placeholder="Nome do autor" value="{{ old('autor', $livro->autor) }}">
        </div> 
        <div class="form-control">
            <label for="data_lancamento">Data de lançamento</label>
            <input type="date"  name="data_lancamento" id="data_lancamento" value="{{ old('data_lancamento', $livro->data_lancamento->format('Y-m-d')) }}">
        </div>
        <div class="form-control">
            <label for="imagem">Capa do livro</label>
            <input type="file" name="imagem" id="imagem" value="{{ old('imagem', $livro->imagem) }}">
        </div>
        <div class="form-control">
            <button type="submit">Cadastrar</button>
        </div>
    </form>
 </div>

    </section>
@endsection