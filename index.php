<!DOCTYPE html>
<html lang="pt-br">
<?php
$mensagem = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = (isset($_POST["id"]) && $_POST["id"] != null) ? $_POST["id"] : "";
    $nome = (isset($_POST["nome"]) && $_POST["nome"] != null) ? $_POST["nome"] : "";
    $email = (isset($_POST["email"]) && $_POST["email"] != null) ? $_POST["email"] : "";
    $celular = (isset($_POST["celular"]) && $_POST["celular"] != null) ? $_POST["celular"] : NULL;
    $foto = null;
} else if (!isset($id)) {
    // Se não foi setad o nenhum valor para variável $id
    $id = (isset($_GET["id"]) && $_GET["id"] != null) ? $_GET["id"] : "";
    $nome = null;
    $email = null;
    $celular = null;
    $foto = "semimagem.png";
}
function formataTelefone($fone)
{
    if (!empty($fone)) {
        $fone = "(" . substr($fone, 0, 2) . ")" . " " .
            substr($fone, 2, 5) . "-" . substr($fone, 7, 4);
    } else {
        $fone = "";
    }
    return $fone;
}
try {
    include "banco.php";
    // Verificar se foi enviando dados via POST
    if (isset($_REQUEST["act"]) && $_REQUEST["act"] == "save" && $nome != "") {
        $target_dir = "img/";
        $target_file = $target_dir . basename($_FILES["foto"]["name"]);
        $foto = basename($_FILES["foto"]["name"]);
        if ($id != "") {
            $stmt = $conexao->prepare("UPDATE contatos SET nome=?, email=?, celular=?, foto=? WHERE id = ?");
            $stmt->bindParam(5, $id);
        } else {
            $stmt = $conexao->prepare("INSERT INTO contatos (nome, email, celular, foto) VALUES (?, ?, ?, ?)");
        }
        $stmt->bindParam(1, $nome);
        $stmt->bindParam(2, $email);
        $stmt->bindParam(3, $celular);
        $stmt->bindParam(4, $foto);

        if ($stmt->execute()) {
            if ($stmt->rowCount() > 0) {
                $mensagem = "";
                if ($id != "") {
                    $mensagem = "Dados atualizados com sucesso!";
                } else {
                    $mensagem = "Dados cadastrados com sucesso!";
                }
                $id = null;
                $nome = null;
                $email = null;
                $celular = null;

                move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file);
            } else {
                throw new Exception("Erro ao tentar efetivar cadastro!");
            }
        } else {
            throw new PDOException("Erro: Não foi possível executar a declaração sql!");
        }

    }
    if (isset($_REQUEST["act"]) && ($_GET["act"] == "upd" || $_GET["act"] == "view") && $id != "") {
        try {
            $stmt = $conexao->prepare("SELECT * FROM contatos WHERE id = ?");
            $stmt->bindParam(1, $id, PDO::PARAM_INT);
            if ($stmt->execute()) {
                $rs = $stmt->fetch(PDO::FETCH_OBJ);
                $id = $rs->id;
                $nome = $rs->nome;
                $email = $rs->email;
                $celular = formataTelefone($rs->celular);
                if (empty($rs->foto)) {
                    $foto = "semimagem.png";
                } else {
                    $foto = $rs->foto;
                }
            } else {
                throw new PDOException("Erro: Não foi possível executar a declaração sql");
            }
        } catch (PDOException $erro) {
            throw new PDOException("Erro: " . $erro->getMessage());
        }
    }

    if (isset($_REQUEST["act"]) && $_REQUEST["act"] == "del" && $id != "") {
        try {
            $stmt = $conexao->prepare("DELETE FROM contatos WHERE id = ?");
            $stmt->bindParam(1, $id, PDO::PARAM_INT);
            if ($stmt->execute()) {
                $mensagem = "Registo foi excluído com êxito!";
                $id = null;
            } else {
                throw new PDOException("Erro: Não foi possível executar a declaração sql");
            }
        } catch (PDOException $erro) {
            throw new PDOException("Erro: " . $erro->getMessage());
        }
    }

} catch (Exception $e) {
    echo <<<ALERT
        <div class="alert alert-danger alert-dismissible fade show container mt-2" role="alert">
            <h4>{$e->getMessage()}</h4>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    ALERT;
}

?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exemplo de PHP com PDO</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <style>
        .alinha {
            text-align: center;
        }

        .foto {
            width: 120px;
        }
    </style>
</head>

<body>
    <main class="container mt-5">
        <?php if ($mensagem): ?>
            <div class="alert alert-info alert-dismissible fade show mt-2" role="alert">
                <?php
                echo "<h5>$mensagem</h5>";
                $mensagem = "";
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
            </div>
        <?php endif; ?>
        <?php include "modal_view.php"; ?>
        <?php if (isset($_REQUEST["act"]) && $_GET["act"] == "view" && $id != ""): ?>
            <script>
                // Aguarda o documento carregar
                document.addEventListener('DOMContentLoaded', function () {
                    var meuModal = new bootstrap.Modal(document.getElementById("viewModal"));
                    meuModal.show();
                });
            </script>
            <?php
            // Se não foi setado nenhum valor para variável $id
            $id = (isset($_GET["id"]) && $_GET["id"] != null) ? $_GET["id"] : "";
            $nome = null;
            $email = null;
            $celular = null;
            $foto = "semimagem.png";
            ?>
        <?php endif; ?>
        <div class="card mb-4"><div class="card-body">
        <form action="?act=save" method="POST" name="form1" enctype="multipart/form-data">
            <h1>Agenda de contatos</h1>
            <hr>
            <div class="row ">
                <div class="col-md-10 col-lg-10 col-xl-10">
                    <input type="hidden" name="id" <?php
                    // Preenche o id no campo id com um valor "value"
                    if (isset($id) && $id != null || $id != "") {
                        echo "value=\"{$id}\"";
                    }
                    ?>>

                    <label class="form-label">Nome:</label>
                    <input type="text" class="form-control" name="nome" placeholder="Ex: Carlos Enrique" <?php
                    // Preenche o nome no campo nome com um valor "value"
                    if (isset($nome) && $nome != null || $nome != "") {
                        echo "value=\"{$nome}\"";
                    }
                    ?>>

                    <label class="form-label">E-mail:</label>
                    <input type="email" class="form-control" name="email" placeholder="Ex: carlos@exemplo.com" <?php
                    // Preenche o email no campo email com um valor "value"
                    if (isset($email) && $email != null || $email != "") {
                        echo "value=\"{$email}\"";
                    }
                    ?>>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-10 col-lg-10 col-xl-10">
                    <label class="form-label">Celular:</label>
                    <input type="tel" class="form-control" name="celular" maxlength="11"  placeholder="15 9999999" <?php
                    // Preenche o celular no campo celular com um valor "value"
                    if (isset($celular) && $celular != null || $celular != "") {
                        echo "value=\"{$celular}\"";
                    }
                    ?>>
                    <label class="form-label">Foto:</label>
                    <input type="file" class="form-control" name="foto" id="minhafoto" accept="image/*" <?php
                    // Preenche o foto no campo foto com um valor "value"
                    if (isset($foto) && $foto != null || $foto != "") {
                        echo "value=\"\"";
                    }
                    ?>>
                    <br>
                    <label class="form-label">Pré-Visualização:</label>
                    <img src="img/<?= $foto ?>" class="img-thumbnail shadow-sm foto" id="image-preview">
                    <div class="d-flex gap-2 mt-3">
                    <input type="submit" class="btn btn-primary" value="Salvar">
                    <a href="index.php" class="btn btn-success">Novo</a>
                    </div>
                    <hr>
                </div>
            </div>
        </form>
        </div>
        </div>
        <nav class="navbar bg-body-tertiary sticky-top">
            <div class="container-fluid">
                <form class="input-group needs-validation" role="search" action="?act=filtro" method="post" >
                    <input  name="filtro" class="form-control me-2" type="search" placeholder="Nome para filtrar" aria-label="Search" size="15" />
                    <button class="btn btn-outline-success" type="submit">Pesquisar</button>
                </form>
            </div>
        </nav>
        <div class="table-responsive">
        <table class="table table-secondary table-hover table-bordered table-striped">
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Nome</th>
                    <th>E-mail</th>
                    <th>Celular</th>
                    <th>Foto</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Bloco que realiza o papel do Read - recupera os dados e apresenta na tela
                try {
                    if (isset($_REQUEST["act"]) && $_REQUEST["act"] == "filtro") {
                        $filtro = $_POST["filtro"];
                        $stmt = $conexao->prepare("SELECT * FROM contatos WHERE nome like '%$filtro%'");
                        //$stmt->bindParam(1, $filtro, PDO::PARAM_STR_CHAR);
                    } else {
                        $stmt = $conexao->prepare("SELECT * FROM contatos");
                    }
                    if ($stmt->execute()) {
                        while ($rs = $stmt->fetch(PDO::FETCH_OBJ)) {
                            if (empty($rs->foto)) {
                                $foto = "semimagem.png";
                            } else {
                                $foto = $rs->foto;
                            }
                            $tel = formataTelefone($rs->celular);
                            echo <<<LINHA
                                    <tr>
                                        <td>{$rs->id}</td>
                                        <td>{$rs->nome}</td>
                                        <td>{$rs->email}</td>
                                        <td>$tel</td>
                                        <td class="alinha"><img src="img/$foto" class="img-thumbnail shadow-sm foto"></td>
                                        <td class="alinha">
                                        <div class="align-middle">
                                            <a href="?act=view&id={$rs->id}" class="btn btn-primary ">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-eye-fill" viewBox="0 0 16 16">
                                            <path d="M10.5 8a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0"/>
                                            <path d="M0 8s3-5.5 8-5.5S16 8 16 8s-3 5.5-8 5.5S0 8 0 8m8 3.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7"/>
                                            </svg>
                                            </a>
                                            &nbsp;&nbsp;&nbsp;
                                            <a href="?act=upd&id={$rs->id}" class="btn btn-secondary">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-eyedropper" viewBox="0 0 16 16">
                                            <path d="M13.354.646a1.207 1.207 0 0 0-1.708 0L8.5 3.793l-.646-.647a.5.5 0 1 0-.708.708L8.293 5l-7.147 7.146A.5.5 0 0 0 1 12.5v1.793l-.854.853a.5.5 0 1 0 .708.707L1.707 15H3.5a.5.5 0 0 0 .354-.146L11 7.707l1.146 1.147a.5.5 0 0 0 .708-.708l-.647-.646 3.147-3.146a1.207 1.207 0 0 0 0-1.708zM2 12.707l7-7L10.293 7l-7 7H2z"/>
                                            </svg>
                                            </a>
                                            &nbsp;&nbsp;&nbsp;
                                            <a href="#" class="btn btn-danger" data-bs-toggle="modal" 
                                            data-bs-target="#deleteModal" data-contato="{$rs->id}">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash3" viewBox="0 0 16 16">
                                            <path d="M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5M11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1zm1.958 1-.846 10.58a1 1 0 0 1-.997.92h-6.23a1 1 0 0 1-.997-.92L3.042 3.5zm-7.487 1a.5.5 0 0 1 .528.47l.5 8.5a.5.5 0 0 1-.998.06L5 5.03a.5.5 0 0 1 .47-.53Zm5.058 0a.5.5 0 0 1 .47.53l-.5 8.5a.5.5 0 1 1-.998-.06l.5-8.5a.5.5 0 0 1 .528-.47M8 4.5a.5.5 0 0 1 .5.5v8.5a.5.5 0 0 1-1 0V5a.5.5 0 0 1 .5-.5"/>
                                            </svg>    
                                            </a>
                                        </div>
                                        </td>
                                    </tr>\n
                                LINHA;
                        }
                    } else {
                        throw new Exception("Erro: Não foi possível recuperar os dados do banco de dados!");
                    }
                } catch (Exception $e) {
                    echo "<div class=\"alert alert-danger alert-dismissible mt-2 fade show\" role=\"alert\">
                            <h4>{$e->getMessage()}</h4>
                            <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\" aria-label=\"Close\"></button>
                        </div>";
                }
                ?>
            </tbody>
        </table>
        </div>
        <?php include "modal.php"; ?>
    </main>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script>
        const exampleModal = document.getElementById("deleteModal");
        // Evento disparado quando o modal começa a ser exibido
        exampleModal.addEventListener('show.bs.modal', (event) => {
            // Botão (link com btn) que acionou o modal
            const button = event.relatedTarget;
            // Corpo do modal para colocarmos a mensagem, referenciado pela classe de CSS
            const modalBody = exampleModal.querySelector(".modal-body");
            // Título do modal para colocarmos a mensagem, referenciado pela classe de CSS
            const modalTitle = exampleModal.querySelector(".modal-title");
            // Botão (link com btn) do modal para confirmarmos a exclusão
            const confirmDelete = document.getElementById("confirmar");
            // Extrai o ID do item armazenado no data-contato
            var idParaExcluir = button.getAttribute('data-contato');
            modalTitle.innerHTML = "Apagando contato: " + idParaExcluir;
            modalBody.innerHTML = "Deseja mesmo apagar o contato " + idParaExcluir + "?";
            confirmDelete.setAttribute("href", "?act=del&id=" + idParaExcluir);
        });
    </script>
    <script>
        const fileInput = document.getElementById('minhafoto');
        const imagePreview = document.getElementById('image-preview');
        //const uploadText = document.querySelector('.upload-text');

        fileInput.addEventListener('change', function (event) {
            const file = event.target.files[0];

            if (file) {
                let reader = new FileReader();

                reader.onload = function (e) {
                    imagePreview.src = e.target.result;
                    imagePreview.setAttribute("src", e.target.result);
                    //imagePreview.style.display = 'block'; // Mostra a imagem
                    //uploadText.style.display = 'none'; // Oculta o texto inicial
                }

                reader.readAsDataURL(file);
            }
        });
    </script>
</body>

</html>