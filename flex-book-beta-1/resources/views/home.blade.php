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
      <div id="oferta-img">
        <img src="/img/1 1(4).png" alt="oferta de livro">
      </div>

      <div id="oferta-conteudo">
        <span>Por Arthur Gonzalez</span>
        <h3>Um Deus que odeia mulheres</h3>

        <p>
          <span>Já vendido: 21/99</span>
          <div id="barra">

          </div>
          <a href="#">Adicionar ao carrinho</a>
        </p>
      </div>  
    </div>

    <div class="card-oferta">
      <div id="oferta-img">
        <img src="/img/1 1(4).png" alt="oferta de livro">
      </div>

      <div id="oferta-conteudo">
        <span>Por Arthur Gonzalez</span>
        <h3>Um Deus que odeia mulheres</h3>

        <p>
          <span>Já vendido: 21/99</span>
          <div id="barra">

          </div>
          <a href="#">Adicionar ao carrinho</a>
        </p>
      </div>  
    </div>
    
    <div class="card-oferta">
      <div id="oferta-img">
        <img src="/img/1 1(4).png" alt="oferta de livro">
      </div>

      <div id="oferta-conteudo">
        <span>Por Arthur Gonzalez</span>
        <h3>Um Deus que odeia mulheres</h3>

        <p>
          <span>Já vendido: 21/99</span>
          <div id="barra">

          </div>
          <a href="#">Adicionar ao carrinho</a>
        </p>
      </div>  
    </div>
   
  </div>
</section>


       

  <div class="ofertas">
    <h1> Ofertas <span> 20:15:45:32</span></h1>
    <img src="./img/1 1(4).png" alt="">
    <p> Por Arthur Conzalez</p>
    <h3> Um Deus que odeia mulheres</h3>
    <span> KZ 170,00</span>
    <button> adicionar ao carrinho <img src="" alt=""></button>
  </div>


  <div class="ofertas1">
    <img src="./img/Rectangle 4173(3).png" alt="">
    <p>  Por Arthur Conzalez</p>
    <h3> Um Deus que odeia mulheres</h3>
    <span> KZ 170,00</span>
    <button>adicionar ao carrinho</button>


    <div class="ofertas">
      <h1> Ofertas <span> 20:15:45:32</span></h1>
      <img src="./img/1 1(4).png" alt="">
      <p> Por Arthur Conzalez</p>
      <h3> Um Deus que odeia mulheres</h3>
      <span> KZ 170,00</span>
      <button> adicionar ao carrinho <img src="" alt=""></button>
    </div>


    <div class="ofertas1">
      <img src="./img/Rectangle 4173(3).png" alt="">
      <p>  Por Arthur Conzalez</p>
      <h3> Um Deus que odeia mulheres</h3>
      <span> KZ 170,00</span>
      <button>adicionar ao carrinho</button>

         
        
          <div class="livros_vendidos">
            <h1> Livros mais vendidos</h1>
            <p> Biografias Históricas</p>
           <p> Lideres e notaveis <img src="./img/Frame.png" alt=""></p> 
            <p>  Biografias modernas</p>
            <p>  Biografias esportivas</p>
            <p> Biografias dos Estados Unidos</p>
            <p> Acao e aventura</p>
            <p>Veja mais ></p>

            <div class="livros1200">
              <img src="./img/Rectangle 4173(3).png" alt="">
              <p> Por Glenna Berge</p>
              <strong> Cercado por idiotas</strong>
              <p> KZ 120,00</p>
            </div>

            <div class="livros1300">
              
              <img src="./img/1.png" alt="">
              <img src="./img/NEXT.png" alt=""> 
            
              <p> Por Gilberto Mils</p>
              <strong> casa do ceu e rephp artisaspiracao</strong>
              <P> KZ 80,00</P>
            </div>

          </div>

        </div>
      </div>
  
    <div class="ultimas">
      <h1>Ultimas colecoes</h1>
      <div class="lista-vendas">
        <img src="./img/1 1(3).png" alt="">
        <p> <i> Arthur Conzalez</i></p>
        <strong> A historia do sucesso</strong>
        <span> <P>KZ 170,OO </P></span>
      </div>

       <div class="LIVRO-TEXTO">
        <img src="./img/1 1(4).png" alt="">
        <p> <i> Por Sabela Hupter</i></p>
        <strong> um Deus que odeia mulheres</strong>
        <p>KZ 99,OOO</p>
       </div>

       <div class="LIVRO2">
        <img src="./img/1 1(4).png" alt="">
        <p><i> Por Dona Chambers</i></p>
        <strong> A licao da doenca</strong>
        <p> KZ 14500</p>
       </div>
    </div>

@endsection