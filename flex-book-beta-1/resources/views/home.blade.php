@extends('layouts.main')
@section('titulo', 'Flex Books')

@section('conteudo')
    <section id="hero">
        <div id="conteudo">
          <p>Livro de best-sellers internacionalmente</p>
          <h1>Plano de 2 Semanas para saltar Sua cura </h1>
          <span> Confira o  novo livro do Dr.Martin para descobrir como <p>se manter saudável e apoior o corpo.</p></span>
          <a href="#">Conheça nossos best-sellers <img src="/img/Frame.png" width="12px" alt=""></a>
        </div>

        <div id="imagem-hero">
          <img src="/img/book.png" alt="imagem do livro" id="livro">
        </div> 
      </section> <!-- Fim do hero  -->

      <section id="categorias">
        <h2>Compra por categoria</h2>

        <div id="categoria-container">          
          <div class="circulo-imagem">
              <div class="card-categoria">
                <img src="img/1 1(2).png" alt="">
              </div>       
              <span>Suspense e suspense</span>
          </div>
          
          <div class="circulo-imagem">
              <div class="card-categoria">
                <img src="img/1 1(3).png" alt="">
              </div>
              <span>Midia Social</span>
           
          </div>
          
          <div class="circulo-imagem">
              <div class="card-categoria">
                <img src="img/1 1(4).png" alt="">
              </div>
              <span>Ficção Moderna</span>
           
          </div>
          
          <div class="circulo-imagem">
              <div class="card-categoria">
                <img src="img/1 1.png" alt="">
              </div>
              <span>Ficção e Fantasia</span>
            
          </div>
          
          <div class="circulo-imagem">
            <div class="card-categoria">
                <img src="img/1.png" alt="">
            </div>
            <span>História</span>
          
          </div> 
        </div>
      </section> <!-- Fim da cateogria -->
      
      <section id="hot">
        <div id="hot-conteudo">
          <p>
            20% de desconto em livros <br> selecionados 
          </p>
          <h2>Best-seller <br> Livros de não ficção!</h2>
          <a href="#">Comprar agora</a>
        </div>

        <div id="hot-img">
          <img src="/img/1 1(2).png" alt="livro em alta">
        </div>
      </section> <!-- Fim da secção do que está em alta -->

<section id="recem-chegados">
    <h2>Recem chegados</h2>
    <div id="recem-chegados-container">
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
              <img src="./img/1 1(2).png" alt="">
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
  <h2>Ofertas do dia 20: 15: 45: 32</h2>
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
  <h2> Livros mais vendidos</h2>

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
              <img src="./img/1 1(2).png" alt="">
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
              <img src="./img/1 1(2).png" alt="">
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