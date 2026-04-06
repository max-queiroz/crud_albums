<?php 

include_once(__DIR__ . "/../../controller/formatoController.php");
require_once("../../util/auth.php");

//Carregar a lista de formatos para exibir no input:select
$formatoCont = new formatoController();
$formatos = $formatoCont->listar();
//print_r($formatos);
?>

<?php 
    //include_once(__DIR__ . "/../albums/inserir.php");
    include_once(__DIR__ . "/../include/header.php");
?>    

<h3 class="text-center"><?php echo ($album ? 'Alterar' : 'Inserir') ?> 
Álbum</h3>

<div class="row">
    <div class="col-6 offset-md-3">        
        <form method="POST" action="">

            <div class="form-group">
                <label for="inpNome">Nome:</label>
                <input class="form-control" type="text" name="nome" id="inpNome"
                    value="<?php echo ( $album ? $album->getNome() : '' ) ?>">
            </div>

            <div class="form-group">
                <label for="inpArtista">Artista/banda:</label>
                <input class="form-control" type="text" name="artista" id="inpArtista"
                    value="<?php echo ( $album ? $album->getArtista() : '' ) ?>">
            </div>


            <div class="form-group">
                <label for="inpAno">Ano:</label>
                <input class="form-control" type="number" name="ano" id="inpAno"
                    style="width: 100px;"
                    value="<?php echo ( $album ? $album->getAno() : '' )?>">
            </div>

            <div class="form-group">
                <label for="inpEdicao">Edição:</label>
                <select class="form-control" name="edicao" id="inpEdicao">
                    <option value="">---Selecione a edição ---</option>
                    <option value="N"
                        <?php echo ($album && $album->getEdicao() == 'N' ? 'selected' : '') ?> 
                    >Nacional</option>
                    
                    <option value="I"
                        <?php echo ($album && $album->getEdicao() == 'I' ? 'selected' : '') ?> 
                    >Importada</option>
                </select>
            </div>

            <div class="form-group">
                <label for="inpFormato">Formato:</label>
                <select class="form-control" name="formato" id="inpFormato">
                    <option value="">---Selecione o formato:---</option>
                    <?php foreach($formatos as $f): ?>
                        <option value="<?= $f->getId() ?>" 
                            <?php if($album && $album->getFormato() && 
                                        $album->getFormato()->getId() == $f->getId())
                                        echo 'selected';
                            ?>

                        >
                            <?= $f->getNome() ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="text-center">
            <button class="btn btn-success" type="submit">Gravar</button>
            <button class="btn btn-secondary" type="reset">Limpar</button>
            <a class="btn btn-warning" href="listar.php">Voltar</a>
            </div>

            <input type="hidden" name="id_album" 
                value="<?php echo ( $album ? $album->getId() : '' ) ?>">
            <input type="hidden" name="submetido" value="1">
        </form>

    </div>

    <div class="col-6">
        <?php if($msgErros): ?>
            <div class="alert alert-danger" >
                <?= $msgErros ?>      
            </div>
        <?php endif; ?>
    </div>
</div>

<?php 
    include_once(__DIR__ . "/../include/footer.php");
?> 