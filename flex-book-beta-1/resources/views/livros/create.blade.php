@extends('layouts.main')
@section('title', 'Publicar um livro')

@section('conteudo')
    <section id="create">
 <div class="form-container">
    <h2>Cadastrar Livro</h2>
    <form action="" method="post" enctype="multipart/form-data">
        @csrf

        <div class="form-control">
            <label for="livro">Livro</label>
            <input type="file" name="livro" id="livro" required accept=".pdf">
        </div>
        <div class="form-control">
            <label for="titulo">Titulo</label>
            <input type=" text" placeholder="Titulo" name="titulo" id="titulo" maxlength="50">
        </div>
        <div class="form-control">
            <label for="categoria">Categoria</label>
            <select id="categoria" name="categoria" required>
            <option value="" selected>Seleciona uma categoria </option>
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
            <textarea name="descricao" id="descricao" cols="40" rows="10">

            </textarea>
        </div>
        <div class="form-control">
            <label for="autor">Autor</label>
            <input type="text" name="autor" id="autor" placeholder="Nome do autor">
        </div> 
        <div class="form-control">
            <label for="data_lancamento">Data de lançamento</label>
            <input type="date"  name="data_lancamento" id="data_lancamento">
        </div>
        <div class="form-control">
            <label for="imagem">Capa do livro</label>
            <input type="file" name="imagem" id="imagem">
        </div>
        <div class="form-control">
            <button type="submit">Cadastrar</button>
        </div>
    </form>
 </div>

    </section>
@endsection