@extends('layouts.main')
@section('title', 'Publicar um livro')

@section('conteudo')
    <section id="create">
        <h1>Publique um livro</h1>
        <div id="create-container">
            <form action="" method="post">
                <div class="form-group">
                    <label for="titulo">Titulo</label>
                    <input type="text" name="titulo" id="titulo" placeholder="Digite o titulo do livro">
                </div>
                <div class="form-group">
                    <label for="categoria">Categoria</label>
                    <select name="categoria" id="categoria" required>
                        <option value="romance" selected>Escola uma categoria</option>
                        <option value="romance" >Romance</option>
                        <option value="ficcao">Ficção</option>
                        <option value="aventura">Aventura</option>
                        <option value="fantasia">Fantasia</option>
                        <option value="biografia">Biografia</option>
                        <option value="historia">História</option>
                        <option value="ciencia">Ciência</option>
                        <option value="autoajuda">Autoajuda</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="descricao">Descrição do livro</label> <br>
                    <textarea name="" id="" cols="40" rows="10" placeholder="Descreva o livro"></textarea>
                </div>
                <div class="form-group">
                    <label for="data_lancamento">Data de lançamento</label>
                    <input type="date" name="" id="">
                </div>
                <div class="form-group">
                    <label for="imagem">Imagem do livro</label>
                    <input type="file" name="imagem_livro" id="imagem_livro">
                </div>
                <div class="form-group">
                    <label for="livro"></label>
                    <input type="file" name="livro" id="livro">
                </div>
                <div class="form-group">
                    <label for="best_seller">O livro é best seller?</label>
                    <input type="checkbox" name="best_seller" id="best_seller">
                </div>
            </form>
        </div>
    </section>
@endsection