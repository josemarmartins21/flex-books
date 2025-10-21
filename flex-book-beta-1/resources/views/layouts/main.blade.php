<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title')</title>
  <link rel="stylesheet" href="/css/style.css">
  <link rel="shortcut icon" href="/img/LOGO.png" type="image/x-icon">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
 <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11">
/*     window.confirmDelete = function (id) {
      Swal.fire({
      title: "Tem certeza que realmente pretende excluir o registro?",
      text: "Essa ação não pode ser desfeita!",
      icon: "warning",
      showCancelButton: true,
      confirmButtonColor: "#d333",
      cancelButtonColor: "#3085d6",
      confirmButtonText: "Sim!",
      cancelButtonText: "Cancelar"
      }).then((result) => {
          if (result.isConfirmed) {
              document.getElementById('delete-form-' + id).submit()
          }
      });   
  }  */ 

  </script>
<body>
  <header>
    <x-alert />
    <div class="publicidade">
          <p id="ofertas"><a href="#">Cupons e ofertas</a><a href="#"></a></p>
  
          <p id="desconto">70% de desconto em toda a loja e frete gratis - tempo limitado</p>
  
          
          <p id="lista">
            <ul>
              <li><a href="{{ route('livros.index') }}">Meus livros</a> |</li>
              <li><a href="{{ route('sobre') }}">sobre nós</a> |</li>
              <li><a href="#">Ajuda</a></li>
            </ul>
          </p>
        </div> <!-- Fim da publicdade -->                       
    <menu>
      <div id="logotipo-do-site">
        <a href="{{ route('home') }}">
          <img src="/img/LOGO.png" alt="logotipo do site">
        </a>
        <span><i class="fa-solid fa-border-all"></i> <a href="{{ route('livros.categorias') }}" class="categoria-link">Categorias</a></span>
      </div>
      
      <div id="pesquisa">
        <form action="" method="get">
            <input type="text" placeholder="Pesquise por titulo ou autor"  id="search" required>
        </form>
      </div>

      <div id="uteis">
        <a href="{{ route('livros.create') }}"><i class="fa-solid fa-upload"></i> Upload</a>
        <a href="#"><i class="fa-solid fa-user"></i>  Login</a>
        {{-- <a href="#"> <img src="./img/User.png" alt="">Login/registro</a>
        <a href="#"> <img src="./img/carrinho.png" alt="">carrinho</a> --}}
      </div>
    </menu>
    </header> <!-- Fim do header -->
    <main>
        @yield('conteudo') {{-- Conteúdo principal das paginas do site --}}
    </main> {{-- Fim do conteudo principal --}}
    
    <div id="servicos"></div>
    <footer>
    <div id="footer-topo">
      <div id="links">
        <div class="footer-container">
          <h3>Ajuda</h3>
          <ul class="footer-item" >
            <li>Contate-nos</li>
            <li>Ajuda tópicos</li>
            <li>Garantia</li>
            <li>Termos</li>
          </ul>
        </div>

        <div class="footer-container">
          <h3>Sobre nós</h3>
          <ul class="footer-item">
            <li>Sobre nós</li>
            <li>Carreiras</li>
            <li>Eventos</li>
            <li>Locais da loja</li>
          </ul>
        </div>

        <div class="footer-container">
          <h3>Links rápidos</h3>
          <ul class="footer-item">
            <li>Procurar</li>
            <li>Sobre nós</li>
            <li> Torne-se um revendedor</li>
            <li>Contate-nos</li>
            <li>Termos de Serviço</li>
          </ul>
        </div>

        <div class="footer-container">
          <h3>Conta</h3>
          <ul class="footer-item">
            <li>Minha conta</li>
            <li>Alertas de livros usados</li>
            <li>Lista de desejos</li>
            <li>Parceiros</li>
            <li>Segurança</li>
          </ul>
        </div>
      </div>

      <div id="formulario">
        <h3> Receba as últimas ofertas e <br> Atualizações por e-mail</h3>

        <div id="inscrever-se">
          <form action="{{ route('visitante.store') }}" method="POST" id="newlester">
            @csrf

            <input type="text" name="email" id="email" placeholder="Digite o email" >
            <button type="submit">Inscrever-se</button>            
          </form>
          <p>
             Ao se inscrever, você concorda com a Política de Privacidade
          </p>
        </div>
      </div>
    </div>

    <div id="footer-baixo">
      <div id="redes-sociais">
        <h3>Siga-nos</h3>

        <div id="redes">
          <a href="#"><i class="fa-brands fa-facebook"></i></a>
          <a href="#"><i class="fa-brands fa-square-x-twitter"></i></a>
          <a href="#"><i class="fa-brands fa-square-instagram"></i></a>
        </div>
      </div>

      <div id="copyright">
        <div id="img-copy">
          <img src="/img/LOGO.png" alt="Logotipo do site">
        </div>

      </div>
      
      <div id="metodos-de-pagamento">
        <p>Nós aceitamos</p>
        
        <div id="metodos">
          <a href="#"><i class="fa-brands fa-cc-visa"></i></a>
          <a href="#"><i class="fa-brands fa-cc-mastercard"></i></a>
          <a href="#"><i class="fa-brands fa-cc-paypal"></i></a>
        </div>
      </div>
    </div>
    
    <p>
      Copyright © 2025, Flex Books 
    </p>
  </footer>
  <script src="js/script.js"></script>
  </body>
</html>