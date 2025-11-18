<div class="modal fade" tabindex="-1" id="bibliotheque">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ma bibliothèque d'images</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" style="">
                <form name="bibliotheque" id="bibliotheque">
                    <div class="row">
                        <?php foreach ($this->fichiersList as $key=>$value) { ?>
                            <?php if(in_array(substr($value, -4),array('.gif','.png','.jpg')) || in_array(substr($value, -5),array('.jpeg'))) { ?>
                            <div class="col-3" style="margin-bottom: 10px;">
                                <input type="radio" name="nomImage" id="key<?=$key?>" value="<?=$key?>" class="input-hidden" />
                                <label for="key<?=$key?>">
                                    <img src="../<?=$value?>" class="img-thumbnail" style="height: 100px;width: 100%;" alt="<?=$key?>" title="<?=$key?>"/>
                                </label>
                            </div>
                            <?php } ?>
                        <?php } ?>
                        
                        <?php if(sizeof ($this->fichiersList)==0) { ?>
                            <p> 
                                Vous n'avez pas d'images, vous pouvez en charger en vous rendant dans votre 
                                <a href="<?=$app->getLink('membre','ma-bibliotheque',array('PParam'=>array($this->Application)));?>" style="color: var(--LookAndFeel);">
                                    bibliothèque
                                </a>
                            </p>
                        <?php } ?>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btne"style="background:var(--LookAndFeel);color:white;" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btne" style="background:var(--LookAndFeel);color:white;float: right;" onclick="javascript:selectedImage();">Sélectionner</button>
            </div>
        </div>
    </div>
</div>