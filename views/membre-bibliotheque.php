<div class="container-xxl py-5" style="margin-top: 15px !important;">
    <div class="container" style="padding-top: 20px;">
        <div class="row"> 
            
            <div class="col-3">
                
            </div>
            
            <?php if(sizeof ($this->fichiersList)>0) { ?>
            <div class="col-9">
                <div class="row"> 
                    <div class="col-12" style="margin-bottom: 20px;">
                        <form method="post" enctype="multipart/form-data">
                            <input type="hidden" name="formName" value="BibliothequeMembre"/>
                            <div class="row">
                                <div class="col-9">
                                    <div class="upload-btn-wrapper" style="width: 100%;text-align: center;margin-top: 15px;display: inline-block !important">
                                        <button class="btne" style="width: 100%;background:var(--LookAndFeel);color:white;">Choisir depuis mon ordinateur</button>
                                        <input id="fileToUpload" name="fileToUpload[]" type="file" class="file" data-show-preview="false" accept=".gif,.jpg,.jpeg,.png,.docx,.txt,.pdf" style="display: inline-block" multiple/>
                                    </div>
                                </div>
                                <div class="col-3">
                                    <div class="upload-btn-wrapper" style="width: 100%;text-align: center;margin-top: 15px;display: inline-block !important">
                                        <input type="submit" class="btne" style="background:var(--LookAndFeel);color:white;float: right;" value="Charger les fichiers"/>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    
                    <?php if(sizeof($this->BibliothequeMembre->getValidator()->getErrors())>0) { ?>
                        <div class="col-lg-12" style="padding-bottom: 20px;text-align: center;">
                            <ul style="line-height: 20px;"> <?php foreach ($this->BibliothequeMembre->getValidator()->getErrors() as $champ=>$errItem) { echo '<li style="color:#D10024 !important;">'.$champ.' : '.$errItem.'</li>'; }?> </ul>
                        </div>
                    <?php } ?>
                    
                    <?php foreach ($this->fichiersList as $key=>$value) { ?>
                    <div class="col-2" style="margin-bottom: 15px;text-align: center;border:0px solid gray;">
                        <div>
                            <?php if(substr($key, -4) == '.gif' || substr($key, -4) == '.png' || substr($key, -4) == '.jpg' || substr($key, -5) == '.jpeg') {?>
                                <img src="../../<?=$value?>" class="img-thumbnail" style="height: 100px;width: 80%;" alt="<?=$key?>" data-bs-toggle="tooltip" data-bs-placement="top" title="<?=$key?>"/>
                            <?php } else { ?>
                                <?php if(substr($key, -5) == '.docx' || substr($key, -4) == '.doc') { ?>
                                    <img src="<?=$app->getImage('word.png')?>" class="img-thumbnail" style="height: 100px;width: 80%;" data-bs-toggle="tooltip" data-bs-placement="top" alt="<?=$key?>" title="<?=$key?>"/>
                                <?php } elseif(substr($key, -4) == '.pdf') { ?>
                                    <img src="<?=$app->getImage('pdf.png')?>" class="img-thumbnail" style="height: 100px;width: 80%;" data-bs-toggle="tooltip" data-bs-placement="top" alt="<?=$key?>" title="<?=$key?>"/>
                                <?php } elseif(substr($key, -4) == '.txt') { ?>
                                    <img src="<?=$app->getImage('text.jpg')?>" class="img-thumbnail" style="height: 100px;width: 80%;" data-bs-toggle="tooltip" data-bs-placement="top" alt="<?=$key?>" title="<?=$key?>"/>
                                <?php } else { ?>
                                    <span class="fa fa-file fa-4x"></span>
                                <?php } ?>
                            <?php } ?>
                            <div style="width: 100%;margin-top: 5px;">
                                <span class="bi bi-trash-fill img-thumbnail ico-bib"></span>
                                <span class="bi bi-eye-fill img-thumbnail ico-bib"></span>
                                <span class="bi bi-download img-thumbnail ico-bib"></span>
                            </div>
                        </div>
                    </div>
                    <?php } ?>
                </div>
            </div>
            <?php } ?>
            
            <div class="col-9">
                
                    <?php if(sizeof ($this->fichiersList)==0) { ?>
                        <p style="padding-top: 20px; color:gray;font-size: 18pt;"> 
                            Vous n'avez aucun fichier dans votre bibliothéque,<br/> cliquez sur le bouton pour charger
                        </p>
                        <form method="post" enctype="multipart/form-data">
                            <input type="hidden" name="formName" value="BibliothequeMembre"/>
                            <div class="row">
                                <div class="col-6">
                                    <div class="upload-btn-wrapper" style="width: 100%;text-align: center;margin-top: 15px;display: inline-block !important">
                                        <button class="btne" style="width: 100%;background:var(--LookAndFeel);color:white;">Choisir depuis mon ordinateur</button>
                                        <input id="fileToUpload" name="fileToUpload[]" type="file" class="file" data-show-preview="false" accept=".gif,.jpg,.jpeg,.png,.docx,.txt,.pdf" style="display: inline-block" multiple/>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="upload-btn-wrapper" style="width: 50%;text-align: center;margin-top: 15px;display: inline-block !important">
                                        <input type="submit" class="btne" style="background:var(--LookAndFeel);color:white;float: right;" value="Charger les fichiers"/>
                                    </div>
                                </div>
                            </div>
                        </form>
                    <?php } ?>
                
            </div>
            
        </div>
    </div>
</div>
