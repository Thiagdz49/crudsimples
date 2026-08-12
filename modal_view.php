<!-- Modal -->
<?php include_once "index.php"; ?>
<div class="modal fade" id="viewModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="ModalApagar" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5 " id="ModalApagar">Contato: <?php echo $id; ?></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="textoModal">
                <div class="row">
                    <dl>
                        <dd><b>ID:</b> <?php echo $id; ?></dd>
                        <dd><b>Nome:</b> <?php echo $nome; ?></dd>
                        <dd><b>Email:</b> <?php echo $email; ?></dd>
                        <dd><b>Telefone:</b> <?php echo $celular; ?></dd>
                        <dd><b>Foto:</b> <img src="img/<?php echo $foto; ?>" class="foto img-thumbnail d-block mx-auto rounded shadow-sm"></dd>
                    </dl>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
            </div>
        </div>
    </div>
</div>