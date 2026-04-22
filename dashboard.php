<?php
session_start();

if(isset($_SESSION['acesso'])){
    if($_SESSION['acesso'] === 1){
        // Acesso permitido
    }else{
        $_SESSION['erro'] = "Acesso inválido! Por favor, faça o login novamente.";
        header('Location: login.php');
        exit;
    }
}else{
    $_SESSION['erro'] = "Acesso inválido! Por favor, faça o login novamente.";
    header('Location: login.php');
    exit;
}
?>

<!doctype html>
<html lang="pt-br">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <title>...:::DASHBOARD SISTEMA:::...</title>    
  </head>
  
  <body>
    
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
          <div class="container-fluid">
            <a class="navbar-brand" href="dashboard.php"><i class="bi bi-house-door"></i> 
            <?php echo ($_SESSION['nivel_de_acesso'] == 1) ? "Painel do Administrador" : "Painel do Cliente"; ?>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
              <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
              
              <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <?php if($_SESSION['nivel_de_acesso'] == 1){ ?>    
                    
                    <li class="nav-item dropdown">
                      <a class="nav-link dropdown-toggle" href="#" id="dropUser" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-person"></i> Usuários
                      </a>
                      <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#cadastrousuarioModal">Cadastrar</a></li>
                        <li><a class="dropdown-item" href="#" onclick="Listar_Usuarios()">Listar</a></li>
                      </ul>
                    </li>

                    <li class="nav-item dropdown">
                      <a class="nav-link dropdown-toggle" href="#" id="dropProd" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-boxes"></i> Produtos
                      </a>
                      <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#cadastroprodutoModal">Cadastrar</a></li>
                        <li><a class="dropdown-item" href="#" onclick="Listar_Produtos()">Listar</a></li>
                      </ul>
                    </li>

                    <li class="nav-item dropdown">
                      <a class="nav-link dropdown-toggle" href="#" id="dropCli" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-people"></i> Clientes
                      </a>
                      <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#cadastroclienteModal">Cadastrar</a></li>
                        <li><a class="dropdown-item" href="#" onclick="Listar_Clientes()">Listar</a></li>
                      </ul>
                    </li>
                    
                <?php } ?>
              </ul>
              
              <button class="btn btn-outline-primary" type="button" data-bs-toggle="modal" data-bs-target="#confirmesairModal">Sair</button>
    
            </div>
          </div>
        </nav>
        
        <div class="container-fluid mt-3">
            <span id="iframe"></span>
        </div>
        
        <script type="text/javascript">
            // Inicializa com os cards
            document.getElementById("iframe").innerHTML='<iframe scrolling="no" width="100%" height="500" src="cards.php" name="cards"></iframe>';
            
            function Listar_Usuarios(){
                document.getElementById("iframe").innerHTML='<iframe scrolling="no" width="100%" height="500" src="listar_usuarios.php" name="cards"></iframe>';
            }
            function Listar_Produtos(){
                document.getElementById("iframe").innerHTML='<iframe scrolling="no" width="100%" height="500" src="listar_produtos.php" name="cards"></iframe>';
            }
            function Listar_Clientes(){
                document.getElementById("iframe").innerHTML='<iframe scrolling="no" width="100%" height="500" src="listar_clientes.php" name="cards"></iframe>';
            }
        </script>
        
        <footer class="py-2 my-0 border-top fixed-bottom bg-light">
            <p class="text-center text-muted">&copy; 2026 Dev: Davi Holanda Pereira Falcão</p>
        </footer>
        
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    
  </body>
</html>

<div class="modal fade" id="confirmesairModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Sair</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">Deseja sair do sistema?</div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Não</button>
        <a href="login.php" class="btn btn-primary">Sim</a>
      </div>
    </div>  
  </div>
</div>

<div class="modal fade" id="cadastrousuarioModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Cadastro de Usuário</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form method="POST" action="cadastro_usuario.php">
          <div class="modal-body">
            <div class="mb-3">
                <label class="form-label">Usuário:</label>
                <input type="text" class="form-control" name="usuario" placeholder="nome de usuário" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Senha:</label>
                <input type="password" class="form-control" name="senha" placeholder="senha de acesso" required>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
            <button type="submit" class="btn btn-primary">Salvar</button>
          </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="cadastroprodutoModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Cadastro de Produto</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form method="POST" action="cadastro_produtos.php">
          <div class="modal-body">
            <div class="mb-3">
                <label class="form-label">Nome do Produto:</label>
                <input type="text" class="form-control" name="produto" placeholder="ex: Teclado Mecânico" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Preço:</label>
                <input type="number" step="0.01" class="form-control" name="preco" placeholder="0.00" required>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
            <button type="submit" class="btn btn-primary">Salvar Produto</button>
          </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="cadastroclienteModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Cadastro de Cliente</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form method="POST" action="cadastro_cliente.php">
          <div class="modal-body">
            <div class="mb-3">
                <label class="form-label">Nome Completo:</label>
                <input type="text" class="form-control" name="nome_cliente" placeholder="Nome do cliente" required>
            </div>
            <div class="mb-3">
                <label class="form-label">E-mail / Telefone:</label>
                <input type="text" class="form-control" name="contato" placeholder="contato" required>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
            <button type="submit" class="btn btn-primary">Salvar Cliente</button>
          </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="sucessoModal" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header text-white bg-success">
          <h5 class="modal-title"><i class="bi bi-check-lg"></i> Sucesso!</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">Operação realizada com sucesso!</div>
      </div>
    </div>
</div>

<div class="modal fade" id="erroModal" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header text-white bg-danger">
          <h5 class="modal-title"><i class="bi bi-x-lg"></i> Erro!</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">Erro na operação! Verifique os dados.</div>
      </div>
    </div>
</div>

<?php
// PHP para abrir os modais de feedback baseado na URL
$status_params = ['insert_usuario', 'insert_produto', 'insert_cliente'];
foreach($status_params as $param){
    if(isset($_GET[$param])){
        $modal = ($_GET[$param] === 'true') ? '#sucessoModal' : '#erroModal';
        echo "<script>$(document).ready(function() { $('$modal').modal('show'); });</script>";
        break;
    }
}
?>