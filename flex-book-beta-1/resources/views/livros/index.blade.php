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
                        <td style="font-weight: bold"> {{ $loop->index + 1 }} </td>
                        <td>{{ $livro->titulo }}</td>
                        <td>{{ $livro->categoria }}</td>
                        <td>{{ $livro->autor }}</td>
                        <td>{{ $livro->data_lancamento->format('d/m/Y') }}</td>
                        <td class="acoes">
                            <a href="{{ route('livros.edit', ['livro' => $livro->id]) }}" class="update"><i class="fa-solid fa-pen-to-square"></i></a>
                            
                            <form action="{{ route('livros.destroy', ['livro' => $livro->id]) }}" method="post" id="delete-form-{{ $livro->id }}">
                                @csrf
                                @method("DELETE")
                                <i class="fa-solid fa-trash-can"  onclick="confirmDelete({{ $livro->id }}, {{ $livro->titulo }})"></i>
                            </form>
                        </td>
                    </tr>
                    @empty
                        <div class="void">
                            <h3 style="padding-left: 10px">Ainda nenhum livro foi publicado!</h3>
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