@extends('layouts.main')
@section('title', 'Flex Books')

@section('conteudo')
    <section id="hero">
        <div id="conteudo">
          
          <p>Livro de best-sellers internacionalmente</p>
          <h1>Plano de 2 Semanas para saltar Sua cura </h1>
          <span> Confira o  novo livro do {{ $livro_destacado[0]->autor }} para descobrir como <p>se manter saudável e apoior o corpo.</p></span>
          <a href="#">Conheça nossos best-sellers <img src="/img/Frame.png" width="12px" alt=""></a>

        </div>

        <div id="imagem-hero">
          <img src="/img/book.png" alt="imagem do livro" id="livro">
        </div> 
      </section> <!-- Fim do hero  -->

      <section id="categorias">
        <x-alert />
        <h2>Livro por categoria</h2>
        <div id="categoria-container">          
          <div class="circulo-imagem">
              <a class="card-categoria" href="/livro/desenvolvimento pessoal">
                <img src="img/1 1(2).png" alt="">
              </a>       
              <span>Desenvolvimento pessoal</span>
          </div>
          
          <div class="circulo-imagem">
              <a class="card-categoria" href="/livro/biografia">
                <img src="img/1 1(3).png" alt="">
              </a>
              <span>biografia</span>
           
          </div>
          
          <div class="circulo-imagem">
              <a class="card-categoria" href="/livro/tecnologia">
                <img src="img/1 1(4).png" alt="">
              </a>
              <span>Tecnologia</span>
           
          </div>
          
          <div class="circulo-imagem">
              <a class="card-categoria" href="/livro/romance">
                <img src="img/1 1.png" alt="">
              </a>
              <span>Romance</span>
            
          </div>
          
          <div class="circulo-imagem">
            <a class="card-categoria" href="/livro/educacao">
                <img src="img/1.png" alt="">
            </a>
            <span>Educacao</span>
          
          </div> 
        </div>
      </section> <!-- Fim da cateogria -->
      
      <section id="hot">
        <div id="hot-conteudo">
          <p>
            O livro mais baixado este mês
          </p>
          <h2>Best-seller <br> Livros de não ficção!</h2>
          <a href="#">Saber mais</a>
        </div>

        <div id="hot-img">
          <img src="/img/1 1(2).png" alt="livro em alta">
        </div>
      </section> <!-- Fim da secção do que está em alta -->

<section id="recem-chegados">
    <h2>Recem publicados</h2>
    <div id="recem-chegados-container">
        <div class="recem-chegados-card">
            <div class="img-recem-chegado">
              <img src="./img/1 1(2).png" alt="">
            </div>

            <div class="recem-info">
              <span>Por Sabela Hupter</span>
              <h3>A História do sucesso</h3>
              <span>2020-05-07</span>
            </div>
         </div>
        <div class="recem-chegados-card">
            <div class="img-recem-chegado">
              <img src="./img/1 1(3).png" alt="">
            </div>

            <div class="recem-info">
              <span>Por Sabela Hupter</span>
              <h3>A História do sucesso</h3>
              <span>KZ 170,00 </span>
            </div>
         </div>
        <div class="recem-chegados-card">
            <div class="img-recem-chegado">
              <img src="./img/1 1.png" alt="">
            </div>

            <div class="recem-info">
              <span>Por Sabela Hupter</span>
              <h3>A História do sucesso</h3>
              <span>KZ 170,00 </span>
            </div>
         </div>
        <div class="recem-chegados-card">
            <div class="img-recem-chegado">
              <img src="./img/1 1(4).png" alt="">
            </div>

            <div class="recem-info">
              <span>Por Sabela Hupter</span>
              <h3>A História do sucesso</h3>
              <span>KZ 170,00 </span>
            </div>
         </div>
        <div class="recem-chegados-card">
            <div class="img-recem-chegado">
              <img src="./img/1 1(3).png" alt="">
            </div>

            <div class="recem-info">
              <span>Por Sabela Hupter</span>
              <h3>A História do sucesso</h3>
              <span>KZ 170,00 </span>
            </div>
         </div>
    </div>
</section> {{-- Fim da secção de descontos -}}

{{-- Este comentário aqui não dá para ver pelo devTools --}}
<section id="ofertas-do-dia">
  <h2>Recomendados</h2>
  <div id="ofertas-container">
    <div class="card-oferta">
      <div class="oferta-img">
        <img src="/img/1 1(4).png" alt="oferta de livro">
      </div>

      <div class="oferta-conteudo">
        <span>Por Arthur Gonzalez</span>
        <h3>Um Deus que odeia mulheres</h3>

        <p>
          <span>Já vendido: 21/99</span>
          <div class="barra-container">
            <div class="barra">
            </div>
          </div>
          <a href="#">Adicionar ao carrinho</a>
        </p>
      </div>  
    </div>
    <div class="card-oferta">
      <div class="oferta-img">
        <img src="/img/1 1(4).png" alt="oferta de livro">
      </div>

      <div class="oferta-conteudo">
        <span>Por Arthur Gonzalez</span>
        <h3>Um Deus que odeia mulheres</h3>

        <p>
          <span>Já vendido: 21/99</span>
          <div class="barra-container">
            <div class="barra">
            </div>
          </div>
          <a href="#">Adicionar ao carrinho</a>
        </p>
      </div>  
    </div>
    <div class="card-oferta">
      <div class="oferta-img">
        <img src="/img/1 1(4).png" alt="oferta de livro">
      </div>

      <div class="oferta-conteudo">
        <span>Por Arthur Gonzalez</span>
        <h3>Um Deus que odeia mulheres</h3>

        <p>
          <span>Já vendido: 21/99</span>
          <div class="barra-container">
            <div class="barra">
            </div>
          </div>
          <a href="#">Adicionar ao carrinho</a>
        </p>
      </div>  
    </div>
  </div>
</section> {{-- Fim da secção ofertas --}}

<section id="mais-vendidos">
  <h2>Best-sellers</h2>

  <div id="mais-vendidos-container">
    <div id="mais-vendidos-lista">
        <ul>
          <li>Biografias históricas</li>
          <li>Líderes e notáveis</li>
          <li>Biografias modernas</li>
          <li>Biografias esportivas</li>
          <li>Biografias dos Estados Unidos</li>
          <li> Ação e aventura</li>
        </ul>

        <div id="ver-mais">
          <a href="#">Veja mais</a>
        </div>
    </div>

    <div id="livros-mais-vendidos">
    <div class="recem-chegados-card">
            <div class="img-mais-vendido">
              <img src="./img/1 1(4).png" alt="">
            </div>

            <div class="recem-info">
              <span>Por Sabela Hupter</span>
              <h3>A História do sucesso</h3>
              <span>KZ 170,00 </span>
            </div>
         </div>
    <div class="recem-chegados-card">
            <div class="img-mais-vendido">
              <img src="./img/1 1(2).png" alt="">
            </div>

            <div class="recem-info">
              <span>Por Sabela Hupter</span>
              <h3>A História do sucesso</h3>
              <span>KZ 170,00 </span>
            </div>
         </div>
    <div class="recem-chegados-card">
            <div class="img-mais-vendido">
              <img src="./img/1 1.png" alt="">
            </div>

            <div class="recem-info">
              <span>Por Sabela Hupter</span>
              <h3>A História do sucesso</h3>
              <span>KZ 170,00 </span>
            </div>
         </div>
    <div class="recem-chegados-card">
            <div class="img-mais-vendido">
              <img src="./img/1 1(3).png" alt="">
            </div>

            <div class="recem-info">
              <span>Por Sabela Hupter</span>
              <h3>A História do sucesso</h3>
              <span>KZ 170,00 </span>
            </div>
         </div>
    </div>
    </div>
</section> {{-- Fim da secção livros mais vendidos --}}

<section id="ultimas-colecoes">
  <h2>Últimas coleções</h2>

  <div id="ultimas-colecoes-container">
     <div class="recem-chegados-card">
            <div class="img-recem-chegado">
              <img src="./img/1 1(2).png" alt="">
            </div>

            <div class="recem-info">
              <span>Por Sabela Hupter</span>
              <h3>A História do sucesso</h3>
              <span>KZ 170,00 </span>
            </div>
         </div>
        <div class="recem-chegados-card">
            <div class="img-recem-chegado">
              <img src="./img/1 1(4).png" alt="">
            </div>

            <div class="recem-info">
              <span>Por Sabela Hupter</span>
              <h3>A História do sucesso</h3>
              <span>KZ 170,00 </span>
            </div>
         </div>
        <div class="recem-chegados-card">
            <div class="img-recem-chegado">
              <img src="./img/1 1.png" alt="">
            </div>

            <div class="recem-info">
              <span>Por Sabela Hupter</span>
              <h3>A História do sucesso</h3>
              <span>KZ 170,00 </span>
            </div>
         </div>
        <div class="recem-chegados-card">
            <div class="img-recem-chegado">
              <img src="./img/1 1(3).png" alt="">
            </div>

            <div class="recem-info">
              <span>Por Sabela Hupter</span>
              <h3>A História do sucesso</h3>
              <span>KZ 170,00 </span>
            </div>
         </div>
        <div class="recem-chegados-card">
            <div class="img-recem-chegado">
              <img src="./img/1 1(4).png" alt="">
            </div>

            <div class="recem-info">
              <span>Por Sabela Hupter</span>
              <h3>A História do sucesso</h3>
              <span>KZ 170,00 </span>
            </div>
         </div>
  </div>
</section> {{-- Fim da secção últimas coleções --}}
@endsection