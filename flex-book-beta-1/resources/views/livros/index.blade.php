@extends('layouts.main')
@section('title', 'Publicar um livro')

@section('conteudo')
<section id="dashboard">
    <div class="paginate">
    </div>
        <div id="table">
            <table>
                <caption>Livros</caption>
                <thead>
                    <tr>
                        <th>id</th>
                        <th>Titulo</th>
                        <th>Categoria</th>
                        <th>Autor</th>
                        <th>Data de lançamento</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($livros as $livro)
                    <tr>
                        <td style="font-weight: bold"> {{ $livro->id }} </td>
                        <td>{{ $livro->titulo }}</td>
                        <td>{{ $livro->categoria }}</td>
                        <td>{{ $livro->autor }}</td>
                        <td>{{ $livro->data_lancamento->format('d/m/Y') }}</td>
                        <td>
                            <a href="#">Editar</a>
                            <a href="#">Apagar</a>
                        </td>
                    </tr>
                    @empty
                        <div class="void">
                            Nenhum livro encontrado
                        </div>
                    @endforelse
                </tbody>
            </table>
            <div class="pagination">
                {{ $livros->links() }}
            </div>
        </div>  

    </section>
@endsection