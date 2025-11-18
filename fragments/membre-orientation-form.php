<form method="post" id="EtudesFormOrientation" enctype="multipart/form-data">
    <input type="hidden" name="formName" value="EtudesFormOrientation"/>
    <input type="hidden" name="ident" value="<?=$this->EtudesFormOrientation->getIdent()?>"/>
    <div class="row g-3">
        <?php if($this->EtudesFormOrientation->getTraite()){ ?>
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
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormOrientation->getTitre()) ? ucfirst($this->EtudesFormOrientation->getTitre()) : '-'?></div>
                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Prénom</div>
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormOrientation->getPrenom()) ? ucfirst($this->EtudesFormOrientation->getPrenom()) : '-'?></div>
                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Nom</div>
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormOrientation->getNom()) ? ucfirst($this->EtudesFormOrientation->getNom()) : '-'?></div>
                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Résidence</div>
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur">
                                <?php foreach ($this->Pays as $key=>$value) {?>
                                    <?php if ($value->pay_ident==$this->EtudesFormOrientation->getPays()) {?>
                                        <?= ucfirst($value->pay_libelle)?>
                                    <?php } ?>
                                <?php } ?>
                            </div>
                        </div>
                    </fieldset>
                </div>
                <div class="col-md-4 col-md-4 col-sm-6 col-xs-12">
                    <fieldset>
                        <legend><span class="fa fa-location-dot"></span> Contact</legend>
                        <div class="row" style="line-height: 25px;">
                            <div class="col-md-4 col-md-4 col-sm-6 col-xs-12 titre">Canal préféré</div>
                            <div class="col-md-8 col-md-8 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormOrientation->getCanal()) ? ucfirst($this->EtudesFormOrientation->getCanal()) : '-'?></div>
                            <div class="col-md-4 col-md-4 col-sm-6 col-xs-12 titre">Email</div>
                            <div class="col-md-8 col-md-8 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormOrientation->getEmail()) ? $this->EtudesFormOrientation->getEmail() : '-'?></div>
                            <div class="col-md-4 col-md-4 col-sm-6 col-xs-12 titre">Telephone</div>
                            <div class="col-md-8 col-md-8 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormOrientation->getTelephone()) ? $this->EtudesFormOrientation->getTelephone() : '-'?></div>
                        </div>
                    </fieldset>
                </div>
                <div class="col-md-5 col-md-5 col-sm-6 col-xs-12">
                    <fieldset>
                        <legend><span class="fa fa-file"></span> Etudes</legend>
                        <div class="row" style="line-height: 25px;">
                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Année BAC</div>
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormOrientation->getAnneebac()) ? $this->EtudesFormOrientation->getAnneebac() : '-'?></div>
                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Série BAC</div>
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormOrientation->getSeriebac()) ? $this->EtudesFormOrientation->getSeriebac() : '-'?></div>
                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Tentatives BAC</div>
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormOrientation->getNombrebac()) ? $this->EtudesFormOrientation->getNombrebac() : '-'?></div>
                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Dernier diplôme</div>
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormOrientation->getDiplome()) ? ucfirst($this->EtudesFormOrientation->getDiplome()) : '-'?></div>
                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Spécialité</div>
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormOrientation->getSpecialite()) ? ucfirst($this->EtudesFormOrientation->getSpecialite()) : '-'?></div>
                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Niveau actuel</div>
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur">
                                <?php foreach ($this->Niveaux as $key=>$value) {?>
                                    <?php if($value->niv_ident==$this->EtudesFormOrientation->getNiveau()) {?>
                                        <?=$value->niv_libelle?>
                                    <?php } ?>
                                <?php } ?>
                            </div>
                        </div>
                    </fieldset>
                </div>
            </div>
        <?php } else { ?>
        <div class="col-md-12">
            <div class="alert alert-info" role="alert" style="font-size:14px;">
                <span class="fa fa-info-circle"></span> Certaines informations sont récupérées directement depuis votre profil (<a href="<?=$app->getLink('membre','espace-membre',array('PParam'=>array($this->Application,'profil')))?>">voir mon profil</a>), 
                veuillez renseigner les champs qui s'affichent.
            </div>
        </div>
        <?php if(sizeof($this->EtudesFormOrientation->getValidator()->getErrors())>0) { ?>
        <div class="col-md-12" style="text-align: left;">
            <ul style="margin-bottom: 15px;"> <?php foreach ($this->EtudesFormOrientation->getValidator()->getErrors() as $champ=>$errItem) { echo '<li style="color:red;"><i class="fa-solid fa-arrow-right"></i> '.$errItem.'</li>'; }?> </ul>
        </div>
        <?php } ?>

        <?php if(!in_array('titre',$this->exFields)) { ?>
            <div class="col-md-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                <label for="titre">Votre genre</label>
                <select name="titre" class="form-control chosen-select">
                    <option value="">Choisir</option>
                    <option value="homme" <?=('homme'==$this->EtudesFormOrientation->getTitre() ? 'selected':'')?>>Homme</option>
                    <option value="femme" <?=('femme'==$this->EtudesFormOrientation->getTitre() ? 'selected':'')?>>Femme</option>
                </select>
            </div>
        <?php } ?>
        <?php if(!in_array('prenom',$this->exFields)) { ?>
        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
            <label for="prenom">Prénom - officiel</label>
            <input type="text" name="prenom" class="form-control border-1 px-4" size="30" placeholder="Prénom" value="<?=$this->EtudesFormOrientation->getPrenom();?>" style="height: 30px;" required="true"/>
        </div>
        <?php } ?>
        <?php if(!in_array('nom',$this->exFields)) { ?>
        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
            <label for="nom">Nom - officiel</label>
            <input type="text" name="nom" class="form-control border-1 px-4" placeholder="Nom" value="<?=$this->EtudesFormOrientation->getNom();?>" style="height: 30px;" required="true">
        </div>
        <?php } ?>
        <?php if(!in_array('email',$this->exFields)) { ?>
        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
            <label for="email">Adresse Email</label>
            <input type="email" name="email"  class="form-control border-1 px-4" placeholder="mon-email@test.com" value="<?=$this->EtudesFormOrientation->getEmail();?>" style="height: 30px;" required="true"/>
        </div>
        <?php } ?>
        <?php if(!in_array('email2',$this->exFields)) { ?>
        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
            <label for="email2">Confirmer l'Email</label>
            <input type="email" name="email2"  class="form-control border-1 px-4" placeholder="mon-email@test.com" value="<?=$this->EtudesFormOrientation->getEmail2();?>" style="height: 30px;" required="true"/>
        </div>
        <?php } ?>
        <?php if(!in_array('telephone',$this->exFields)) { ?>
        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
            <label for="telephone">Téléphone</label>
            <input type="tel" name="telephone"  class="form-control border-1 px-4" placeholder="0" value="<?=$this->EtudesFormOrientation->getTelephone();?>" style="height: 30px;"/>
        </div>
        <?php } ?>
        <?php if(!in_array('anneebac',$this->exFields)) { ?>
        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
            <label for="anneebac">Baccalauréat : Année</label>
            <select name="anneebac" class="form-control chosen-select" style="height: 35px;width: 100%;">
                <option value="0">Choisir</option>
                <?php for ($i=(int)date('Y')-10; $i<=(int)date('Y')+5; $i++) {?>
                    <option value="<?=$i?>" <?=$i==$this->EtudesFormOrientation->getAnneebac() ? 'selected':''?>><?=$i?></option>
                <?php } ?>
            </select>
        </div>
        <?php } ?>
        <?php if(!in_array('seriebac',$this->exFields)) { ?>
        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
            <label for="seriebac">Baccalauréat : Série</label>
            <input type="text" name="seriebac"  class="form-control border-1 px-4" size="10" placeholder="Série" value="<?=$this->EtudesFormOrientation->getSeriebac()?>" style="height: 30px;">
        </div>
        <?php } ?>
        <?php if(!in_array('nombrebac',$this->exFields)) { ?>
        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
            <label for="nombrebac">Baccalauréat : Tentatives</label>
            <input type="number" name="nombrebac"  class="form-control border-1 px-4" min="0" max="9" size="1" value="<?=$this->EtudesFormOrientation->getNombrebac()?>" style="height: 30px;width:100%;">
        </div>
        <?php } ?>
        <?php if(!in_array('diplome',$this->exFields)) { ?>
        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
            <label for="diplome">Dernier diplôme : Titre</label>
            <input type="text" name="diplome"  class="form-control border-1 px-4" placeholder="Diplôme" value="<?=$this->EtudesFormOrientation->getDiplome();?>" style="height: 30px;" required="true">
        </div>
        <?php } ?>
        <?php if(!in_array('specialite',$this->exFields)) { ?>
        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
            <label for="specialite">Dernier diplôme : Spécialité</label>
            <input type="text" name="specialite"  class="form-control border-1 px-4" placeholder="Spécialité" value="<?=$this->EtudesFormOrientation->getSpecialite();?>" style="height: 30px;" required="true">
        </div>
        <?php } ?>
        <?php if(!in_array('niveau',$this->exFields)) { ?>
        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
            <label for="secteur">Niveau d'étude actuel</label>
            <select name="niveau" class="form-control chosen-select" style="height: 35px;">
                <option value="">Choisir</option>
                <?php foreach ($this->Niveaux as $key=>$value) {?>
                    <option value="<?=$value->niv_ident?>" <?=$value->niv_ident==$this->EtudesFormOrientation->getNiveau() ? 'selected':''?>><?=$value->niv_libelle?></option>
                <?php } ?>
            </select>
        </div>
        <?php } ?>
        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
            <label for="pays">Pays de préférence</label>
            <select name="pays" class="form-control chosen-select" style="height: 35px;">
                <option value="">Choisir</option>
                <?php foreach ($this->Pays as $key=>$value) {?>
                    <option value="<?=$value->pay_ident?>" <?=$value->pay_ident==$this->EtudesFormOrientation->getPays() ? 'selected':''?>><?=$value->pay_libelle?></option>
                <?php } ?>
            </select>
        </div>
        
        <div class="col-lg-9 col-md-9 col-sm-12 col-xs-12 mt-2">
            <label for="canal">Par quel canal souhaitez-vous être contacté ?</label>
            <div class="row" style="padding-left: 10px;padding-right: 10px;">
                <div class="col-lg-12 col-md-12 col-sm-12 col-sm-12">
                    <div class="row radioBox">
                        <div class="col-lg-3 col-md-3 col-sm-6 col-sm-12">
                            <input type="radio" name="canal" value="presentiel" <?=($this->EtudesFormOrientation->getCanal()=='presentiel' ? 'checked' : '');?>/>
                            Présentiel
                        </div>
                        <div class="col-lg-3 col-md-3 col-sm-6 col-sm-12">
                            <input type="radio" name="canal" value="telephone" <?=($this->EtudesFormOrientation->getCanal()=='telephone' ? 'checked' : '');?>/>
                            Téléphonique
                        </div>
                        <div class="col-lg-3 col-md-3 col-sm-6 col-sm-12">
                            <input type="radio" name="canal" value="whatsapp" <?=($this->EtudesFormOrientation->getCanal()=='whatsapp' ? 'checked' : '');?>/>
                            Whatsapp
                        </div>
                        <div class="col-lg-3 col-md-3 col-sm-6 col-sm-12">
                            <input type="radio" name="canal" value="visio" <?=($this->EtudesFormOrientation->getCanal()=='visio' ? 'checked' : '');?>/>
                            Visioconférence
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-2" style="height: 15px;"><hr style="background: #519CFF"/></div>
        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12 mt-2">
            <label for="fichiers">Attachez si vous avez des fichiers à partager</label>
            <input type="file"  id="fileToUpload" name="fileToUpload[]" class="file" data-show-preview="false" accept=".jpg,.jpeg,.png,.pdf" multiple>
        </div>
        <?php } ?>
        
        <?php if($this->EtudesFormOrientation->getTraite()){ ?>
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