<form method="post" id="EtudesFormLogement" enctype="multipart/form-data">
    <input type="hidden" name="formName" value="EtudesFormLogement"/>
    <input type="hidden" name="ident" value="<?=$this->EtudesFormLogement->getIdent()?>"/>
    <div class="row g-3">
        <?php if($this->EtudesFormLogement->getTraite()){ ?>
            <style type="text/css">
                .titre{
                    color:gray;
                    font-weight: 500;
                }
                .valeur{
                    color:var(--LookAndFeel);
                    font-style: italic;
                }
                legend{
                    border:1px solid var(--LookAndFeel);
                    border-left: none;
                    border-right: none;
                    line-height: 25px;
                    font-weight: 500;
                }
            </style>
            <div class="row" style="font-size:14px;text-align: left;padding-top: 15px;">
                <div class="col-md-3 col-md-3 col-sm-6 col-xs-12">
                    <fieldset>
                        <legend><span class="fa fa-user"></span> Infomations civiles</legend>
                        <div class="row" style="line-height: 25px;">
                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Genre</div>
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormLogement->getTitre()) ? ucfirst($this->EtudesFormLogement->getTitre()) : '-'?></div>
                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Prénom</div>
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormLogement->getPrenom()) ? ucfirst($this->EtudesFormLogement->getPrenom()) : '-'?></div>
                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Nom</div>
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormLogement->getNom()) ? ucfirst($this->EtudesFormLogement->getNom()) : '-'?></div>
                        </div>
                    </fieldset>
                </div>
                <div class="col-md-3 col-md-3 col-sm-6 col-xs-12">
                    <fieldset>
                        <legend><span class="fa fa-location-dot"></span> Contact</legend>
                        <div class="row" style="line-height: 25px;">
                            <div class="col-md-4 col-md-4 col-sm-6 col-xs-12 titre">Email</div>
                            <div class="col-md-8 col-md-8 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormLogement->getEmail()) ? $this->EtudesFormLogement->getEmail() : '-'?></div>
                            <div class="col-md-4 col-md-4 col-sm-6 col-xs-12 titre">Telephone</div>
                            <div class="col-md-8 col-md-8 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormLogement->getTelephone()) ? $this->EtudesFormLogement->getTelephone() : '-'?></div>
                        </div>
                    </fieldset>
                </div>
                <div class="col-md-3 col-md-3 col-sm-6 col-xs-12">
                    <fieldset>
                        <legend><span class="fa fa-file"></span> Etudes</legend>
                        <div class="row" style="line-height: 25px;">
                            <div class="col-md-4 col-md-4 col-sm-6 col-xs-12 titre">Niveau actuel</div>
                            <div class="col-md-8 col-md-8 col-sm-6 col-xs-12 valeur">
                                <?php foreach ($this->Niveaux as $key=>$value) {?>
                                    <?php if($value->niv_ident==$this->EtudesFormLogement->getNiveau()) {?>
                                        <?=$value->niv_libelle?>
                                    <?php } ?>
                                <?php } ?>
                            </div>
                        </div>
                    </fieldset>
                </div>
                <div class="col-md-3 col-md-3 col-sm-6 col-xs-12">
                    <fieldset>
                        <legend><span class="fa fa-location-dot"></span> Destination</legend>
                        <div class="row" style="line-height: 25px;">
                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Pays</div>
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur">
                                <?php foreach ($this->Pays as $key=>$value) {?>
                                    <?php if ($value->pay_ident==$this->EtudesFormLogement->getPays()) {?>
                                        <?= ucfirst($value->pay_libelle)?>
                                    <?php } ?>
                                <?php } ?>
                            </div>
                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Ville</div>
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormLogement->getVille()) ? ucfirst($this->EtudesFormLogement->getVille()) : '-'?></div>
                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Université</div>
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormLogement->getUniversite()) ? ucfirst($this->EtudesFormLogement->getUniversite()) : '-'?></div>
                        </div>
                    </fieldset>
                </div>
            </div>
        <?php } else { ?>
            <div class="alert alert-info" role="alert" style="font-size:14px;">
                <span class="fa fa-info-circle"></span> Certaines informations de la demande seront récupérées directement depuis votre profil (<a href="<?=$app->getLink('membre','espace-membre',array('PParam'=>array($this->Application,'profil')))?>">voir mon profil</a>), 
                veuillez renseigner les champs qui s'affichent.
            </div>
            <?php if(sizeof($this->EtudesFormLogement->getValidator()->getErrors())>0) { ?>
            <div class="col-md-12" style="text-align: left;">
                <ul style="margin-bottom: 15px;"> <?php foreach ($this->EtudesFormLogement->getValidator()->getErrors() as $champ=>$errItem) { echo '<li style="color:red;"><i class="fa-solid fa-arrow-right"></i> '.$errItem.'</li>'; }?> </ul>
            </div>
            <?php } ?>
            <?php if(!in_array('titre',$this->exFields)) { ?>
                <div class="col-md-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                    <label for="titre">Votre genre</label>
                    <select name="titre" class="form-control chosen-select">
                        <option value="">Choisir</option>
                        <option value="homme" <?=('homme'==$this->EtudesFormLogement->getTitre() ? 'selected':'')?>>Homme</option>
                        <option value="femme" <?=('femme'==$this->EtudesFormLogement->getTitre() ? 'selected':'')?>>Femme</option>
                    </select>
                </div>
            <?php } ?>
            <?php if(!in_array('prenom',$this->exFields)) { ?>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                <label for="prenom">Prénom - officiel</label>
                <input type="text" name="prenom" class="form-control border-1 px-4" size="30" placeholder="Prénom" value="<?=$this->EtudesFormLogement->getPrenom();?>" style="height: 30px;" required="true"/>
            </div>
            <?php } ?>
            <?php if(!in_array('nom',$this->exFields)) { ?>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                <label for="nom">Nom - officiel</label>
                <input type="text" name="nom" class="form-control border-1 px-4" placeholder="Nom" value="<?=$this->EtudesFormLogement->getNom();?>" style="height: 30px;" required="true">
            </div>
            <?php } ?>
            <?php if(!in_array('email',$this->exFields)) { ?>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                <label for="email">Adresse Email</label>
                <input type="email" name="email"  class="form-control border-1 px-4" placeholder="mon-email@test.com" value="<?=$this->EtudesFormLogement->getEmail();?>" style="height: 30px;" required="true"/>
            </div>
            <?php } ?>
            <?php if(!in_array('email2',$this->exFields)) { ?>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                <label for="email2">Confirmer l'Email</label>
                <input type="email" name="email2"  class="form-control border-1 px-4" placeholder="mon-email@test.com" value="<?=$this->EtudesFormLogement->getEmail2();?>" style="height: 30px;" required="true"/>
            </div>
            <?php } ?>
            <?php if(!in_array('telephone',$this->exFields)) { ?>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                <label for="specialite">Téléphone</label>
                <input type="text" name="telephone"  class="form-control border-1 px-4" placeholder="0" value="<?=$this->EtudesFormLogement->getTelephone();?>" style="height: 35px;" required="true">
            </div>
            <?php } ?>
            <div class="col-md-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                <label for="pays">Pays d'accueil</label>
                <select name="pays" class="form-control chosen-select">
                    <option value="">Choisir</option>
                    <?php foreach ($this->Pays as $key=>$value) {?>
                        <option value="<?=$value->pay_ident?>" <?=$value->pay_ident==$this->EtudesFormLogement->getPays() ? 'selected':''?>><?=$value->pay_libelle?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-md-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                <label for="ville">Ville de destination</label>
                <input type="text" name="ville"  class="form-control border-1 px-4" placeholder="Ville" value="<?=$this->EtudesFormLogement->getVille();?>" style="height: 35px;" required="true">
            </div>
            <div class="col-lg-6 col-md-6 mt-2" style="margin-top: 0px;">
                <label for="universite">Université</label>
                <input type="text" name="universite"  class="form-control border-1 px-4" placeholder="Université" value="<?=$this->EtudesFormLogement->getUniversite();?>" style="height: 35px;" required="true">
            </div>
            <?php if(!in_array('niveau',$this->exFields)) { ?>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                <label for="niveau">Niveau d'étude actuel</label>
                <select name="niveau" class="form-control chosen-select" style="height: 35px;">
                    <option value="">Choisir</option>
                    <?php foreach ($this->Niveaux as $key=>$value) {?>
                        <option value="<?=$value->niv_ident?>" <?=$value->niv_ident==$this->EtudesFormLogement->getNiveau() ? 'selected':''?>><?=$value->niv_libelle?></option>
                    <?php } ?>
                </select>
            </div>
        <?php } ?>
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-2" style="height: 15px;"><hr style="background: #519CFF"/></div>
        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12 mt-2">
            <label for="fichiers">Attachez la copie de votre acceptation, passport ou carte d'identité</label><br/>
            <input type="file"  id="fileToUpload" name="fileToUpload[]" type="file" class="file" data-show-preview="false" accept=".jpg,.jpeg,.png,.pdf" multiple>
        </div>
        <?php } ?>
        
        <?php if($this->EtudesFormLogement->getTraite()){ ?>
        <div class="col-lg-12 col-md-12 col-sm-6 col-xs-12 mt-2">
            <div style="text-align: center;border:1px solid #EBBB57;background: wheat;border-radius: 5px;">
                <span style="font-style: italic;color:white;margin-top: 15px;">
                    <span class="fa fa-warning"></span> Cette demande à déja été traitée, vous ne pouvez plus la modifier
                </span>
            </div>
        </div>
        <?php } else { ?>
        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12 mt-2" style="text-align: right;padding-top: 15px;">
            <input type="hidden" name="antispam" id="antispam" readonly="true"/>
            <button class="btn btn btn-sm btn-primary mt-2" type="submit" style="color:white;">
                <span class="fa fa-save"></span> Enregistrer
            </button>
        </div>
        <?php } ?>

    </div>
</form>