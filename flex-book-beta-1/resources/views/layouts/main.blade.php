<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Flex Books</title>
  <link rel="stylesheet" href="/css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
  <div class="publicidade">
        <p id="ofertas"><a href="#">Cupons e ofertas</a><a href="#"></a></p>

        <p id="desconto">70% de desconto em toda a loja e frete gratis - tempo limitado</p>


        <p id="lista">
          <ul>
            <li><a href="#">Lista de desejos</a> |</li>
            <li><a href="#">sobre nos</a> |</li>
            <li><a href="#">Ajuda</a></li>
          </ul>
      </p>
  </div> <!-- Fim da publicdade -->                       
  <header>
    <menu>
      <div id="logotipo-do-site">
        <img src="img/LOGO.png" alt="logotipo do site">
        <span><i class="fa-solid fa-border-all"></i> <strong>Categorias</strong></span>
      </div>
      
      <div id="pesquisa">
        <form action="" method="get">
            <input type="text" placeholder="Pesquise por titulo ou autor"  id="search" required>
        </form>
      </div>

      <div id="uteis">
        <a href="#"><i class="fa-solid fa-cart-shopping"></i>  Carrinho</a>
        <a href="#"><i class="fa-solid fa-user"></i>  Login</a>
        {{-- <a href="#"> <img src="./img/User.png" alt="">Login/registro</a>
        <a href="#"> <img src="./img/carrinho.png" alt="">carrinho</a> --}}
      </div>
    </menu>
    </header> <!-- Fim do header -->
    <main>
        @yield('conteudo') {{-- Conteúdo principal das paginas do site --}}
    </main>
            <!-- Footer da pagina-->
             <footer>
              <div class="ajuda">
                <h3>Ajuda</h3>
                <p>Ajuda</p>
                <p>Contate-nos</p>
                <p>Ajuda de topicos</p>
                <p>Garantia</p>
                <p>Envio</p>
                <p>  pick up da loja</p>
                <p> Termos</p>
              </div>
              <div class="explorar">
                <h3>Explorar</h3>
                <p>sobre nos</p>
                <p> Carreiras</p>
                <p> Locais de loja</p>
                <p> Eventos</p>
                <p> Cartoes-presente</p>
                <p>Sitemap</p>
              </div>
              <div class="links">
                <h3> Conta</h3>
                <p> Minha conta</p>
                <p>Alertas de livros usados</p>
                <p>listas de desejos</p>
                <p>Parceiros</p>
                <p>Seguranca</p>
              </div>
              <!--Formulario para o envio de mensagens-->

              <div class="footerinput">
                <h3> Receba as ultimas ofertas e actualizacoes por e-mail</h3>
                  <div class="input">
                    <input type="text" placeholder="Digite email" >
                    <button>inscreva-se</button>
                  </div>
                  <p>  Ao se inscrever, voce concorda com a politica de Privacidade</p>
              </div>
             </footer>
             <div class="footer">
              <div class="primeirofooter">
                <p>Siga-nos</p>
                <ul class="footer_socials">
                  <li>
                    <a href=""> <i class="ri-facebook-fill" > </i></a>
                  </li>
                  <li>
                    <a href=""> <i class="ri-twitter-fill"></i></a>
                  </li>
                  <li>
                    <a href=""> <i class="ri-linkedin-fill"></i></a>
                  </li>
                  <li>
                    <a href=""> <i class="ri-google-fill "></i></a>
                  </li>
              </ul>
          </div>
          <div class="segundofooter">
            <img src="./img/LOGO.png" alt="">
          </div>
          <div class="terceiroicon">
            <p> Nos aceitamos</p>
            <img src="./img/payment 1.png" alt="">
          </div>
        </div>
      <div class="copy">
        <p>Copyright &Copf; 2025, </p>
      </div>
    </footer>

  </body>
</html>