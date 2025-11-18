<form method="post" id="EtudesFormVisa" enctype="multipart/form-data">
    <input type="hidden" name="formName" value="EtudesFormVisa"/>
    <input type="hidden" name="ident" value="<?=$this->EtudesFormVisa->getIdent()?>"/>
    <div class="row g-3">
        <?php if($this->EtudesFormVisa->getTraite()){ ?>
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
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormVisa->getTitre()) ? ucfirst($this->EtudesFormVisa->getTitre()) : '-'?></div>
                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Prénom</div>
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormVisa->getPrenom()) ? ucfirst($this->EtudesFormVisa->getPrenom()) : '-'?></div>
                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Nom</div>
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormVisa->getNom()) ? ucfirst($this->EtudesFormVisa->getNom()) : '-'?></div>
                        </div>
                    </fieldset>
                </div>
                <div class="col-md-4 col-md-4 col-sm-6 col-xs-12">
                    <fieldset>
                        <legend><span class="fa fa-edit"></span> Contact</legend>
                        <div class="row" style="line-height: 25px;">
                            <div class="col-md-4 col-md-4 col-sm-6 col-xs-12 titre">Email</div>
                            <div class="col-md-8 col-md-8 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormVisa->getEmail()) ? $this->EtudesFormVisa->getEmail() : '-'?></div>
                            <div class="col-md-4 col-md-4 col-sm-6 col-xs-12 titre">Telephone</div>
                            <div class="col-md-8 col-md-8 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormVisa->getTelephone()) ? $this->EtudesFormVisa->getTelephone() : '-'?></div>
                        </div>
                    </fieldset>
                </div>
                <div class="col-md-5 col-md-5 col-sm-6 col-xs-12">
                    <fieldset>
                        <legend><span class="fa fa-file"></span> Etudes</legend>
                        <div class="row" style="line-height: 25px;">
                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Destination</div>
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur">
                                <?php foreach ($this->Pays as $key=>$value) {?>
                                    <?php if ($value->pay_ident==$this->EtudesFormVisa->getPays()) {?>
                                        <?= ucfirst($value->pay_libelle)?>
                                    <?php } ?>
                                <?php } ?>
                            </div>
                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Ville</div>
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormVisa->getVille()) ? ucfirst($this->EtudesFormVisa->getVille()) : '-'?></div>
                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Université</div>
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormVisa->getUniversite()) ? ucfirst($this->EtudesFormVisa->getUniversite()) : '-'?></div>
                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Prise en charge</div>
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur"><?=(empty($this->EtudesFormVisa->getPriseencharge()) || (int)$this->EtudesFormVisa->getPriseencharge()==0) ? 'Non' : 'Oui'?></div>
                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Logement</div>
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur"><?=(empty($this->EtudesFormVisa->getLogement()) || (int)$this->EtudesFormVisa->getLogement()==0) ? 'Non' : 'Oui'?></div>
                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Passport</div>
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur"><?=(empty($this->EtudesFormVisa->getPasseport()) || (int)$this->EtudesFormVisa->getPasseport()==0) ? 'Non' : 'Oui'?></div>
                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Fin validité</div>
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormVisa->getExpirationpasseport()) ? $this->EtudesFormVisa->getExpirationpasseport() : '-'?></div>
                            
                        </div>
                    </fieldset>
                </div>
            </div>
        <?php } else { ?>
        <div class="alert alert-info" role="alert" style="font-size:14px;">
            <span class="fa fa-info-circle"></span> Certaines informations de la demande seront récupérées directement depuis votre profil (<a href="<?=$app->getLink('membre','espace-membre',array('PParam'=>array($this->Application,'profil')))?>">voir mon profil</a>), 
            veuillez renseigner les champs qui s'affichent.
        </div>
        <?php if(sizeof($this->EtudesFormVisa->getValidator()->getErrors())>0) { ?>
        <div class="col-md-12" style="text-align: left;">
            <ul style="margin-bottom: 15px;"> <?php foreach ($this->EtudesFormVisa->getValidator()->getErrors() as $champ=>$errItem) { echo '<li style="color:red;"><i class="fa-solid fa-arrow-right"></i> '.$errItem.'</li>'; }?> </ul>
        </div>
        <?php } ?>
        
        <?php if(!in_array('titre',$this->exFields)) { ?>
            <div class="col-md-3 col-md-3 col-sm-6 col-xs-12 mt2">
                <label for="titre">Votre genre</label>
                <select name="titre" class="form-control chosen-select">
                    <option value="">Choisir</option>
                    <option value="homme" <?=('homme'==$this->EtudesFormOrientation->getTitre() ? 'selected':'')?>>Homme</option>
                    <option value="femme" <?=('femme'==$this->EtudesFormOrientation->getTitre() ? 'selected':'')?>>Femme</option>
                </select>
            </div>
        <?php } ?>
        <?php if(!in_array('prenom',$this->exFields)) { ?>
        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt2">
            <label for="prenom">Prénom - officiel</label>
            <input type="text" name="prenom" class="form-control border-1 px-4" placeholder="Prénom" value="<?=$this->EtudesFormVisa->getPrenom();?>" required="true"/>
        </div>
        <?php } ?>
        <?php if(!in_array('nom',$this->exFields)) { ?>
        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt2">
            <label for="nom">Nom - officiel</label>
            <input type="text" name="nom" class="form-control border-1 px-4" placeholder="Nom" value="<?=$this->EtudesFormVisa->getNom();?>" required="true">
        </div>
        <?php } ?>
        <?php if(!in_array('email',$this->exFields)) { ?>
        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt2">
            <label for="email">Adresse Email</label>
            <input type="email" name="email"  class="form-control border-1 px-4" placeholder="mon-email@test.com" value="<?=$this->EtudesFormVisa->getEmail();?>" required="true"/>
        </div>
        <?php } ?>
        <?php if(!in_array('email2',$this->exFields)) { ?>
        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt2">
            <label for="email2">Confirmer l'Email</label>
            <input type="email" name="email2"  class="form-control border-1 px-4" placeholder="mon-email@test.com" value="<?=$this->EtudesFormVisa->getEmail2();?>" required="true"/>
        </div>
        <?php } ?>
        <?php if(!in_array('telephone',$this->exFields)) { ?>
        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt2">
            <label for="specialite">Téléphone</label>
            <input type="text" name="telephone"  class="form-control border-1 px-4" placeholder="0" value="<?=$this->EtudesFormVisa->getTelephone();?>" required="true">
        </div>
        <?php } ?>
        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt2">
            <label for="motif">Pays de destination</label>
            <select name="pays" class="form-control chosen-select">
                <option value="">Choisir</option>
                <?php foreach ($this->Pays as $key=>$value) {?>
                    <option value="<?=$value->pay_ident?>" <?=$value->pay_ident==$this->EtudesFormVisa->getPays() ? 'selected':''?>><?=$value->pay_libelle?></option>
                <?php } ?>
            </select>
        </div>
        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt2">
            <label for="ville">Ville de destination</label>
            <input type="text" name="ville" class="form-control border-1 px-4" placeholder="ville de destination" value="<?=$this->EtudesFormVisa->getVille();?>" required="true">
        </div>
        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt2">
            <label for="universite">Université de destination</label>
            <input type="text" name="universite" size="70" class="form-control border-1 px-4" placeholder="Université" value="<?=$this->EtudesFormVisa->getUniversite();?>" required="true">
        </div>
        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt2">
            <label style="color:var(--LookAndFeel);">Avez-vous une prise en charge ?</label>
            <div class="row" style="padding-left: 10px;padding-right: 10px;">
                <div class="col-lg-12 col-md-12 col-sm-12 col-sm-12">
                    <div class="row radioBox">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-sm-12">
                            <input type="radio" name="priseencharge"  value="1" <?=($this->EtudesFormVisa->getPriseencharge()==1 ? 'checked' : '');?>/>
                            Oui
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-sm-12">
                            <input type="radio" name="priseencharge"  value="0" <?=($this->EtudesFormVisa->getPriseencharge()==0 ? 'checked' : '');?>/>
                            Non
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt2">
            <label style="color:var(--LookAndFeel);">Avez-vous un logement ?</label>
            <div class="row" style="padding-left: 10px;padding-right: 10px;">
                <div class="col-lg-12 col-md-12 col-sm-12 col-sm-12">
                    <div class="row radioBox">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-sm-12">
                            <input type="radio" name="logement" value="1" <?=($this->EtudesFormVisa->getLogement()==1 ? 'checked' : '');?>/>
                            Oui
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-sm-12">
                            <input type="radio" name="logement" value="0" <?=($this->EtudesFormVisa->getLogement()==0 ? 'checked' : '');?>/>
                            Non
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php if(!in_array('passeport',$this->exFields)) { ?>
        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt2">
            <label style="color:var(--LookAndFeel);">Avez-vous un passeport ?</label>
            <div class="row" style="padding-left: 10px;padding-right: 10px;">
                <div class="col-lg-12 col-md-12 col-sm-12 col-sm-12">
                    <div class="row radioBox">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-sm-12">
                            <input type="radio" name="passeport" value="1" <?=($this->EtudesFormVisa->getPasseport()==1 ? 'checked' : '');?>/>
                            Oui
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-sm-12">
                            <input type="radio" name="passeport" value="0" <?=($this->EtudesFormVisa->getPasseport()==0 ? 'checked' : '');?> onclick="document.getElementById('expirationpasseport').value='yyyy/mm/dd'"/>
                            Non
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php } ?>
        <?php if(!in_array('expirationpasseport',$this->exFields)) { ?>
        <div class="col-md-3 col-md-3 col-sm-6 col-xs-12 mt2">
            <label for="expirationpasseport">Expiration du passeport</label>
            <input type="date" name="expirationpasseport" id="expirationpasseport" class="form-control border-1 px-4" value="<?=$this->EtudesFormVisa->getExpirationpasseport();?>"/>
        </div>
        <?php } ?>
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-2" style="height: 15px;"><hr style="background: #519CFF"/></div>
        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12 mt-2">
            <label for="fichiers">Attachez la copie de l'attestation d'admission et du passeport ou carte d'identité</label><br/>
            <input type="file"  id="fileToUpload" name="fileToUpload[]" class="file" data-show-preview="false" accept=".jpg,.jpeg,.png,.pdf" multiple>
        </div>
        <?php } ?>
        
        <?php if($this->EtudesFormVisa->getTraite()){ ?>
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
            <button class="btn btn btn-sm btn-primary px-5 mt-2" type="submit" style="color:white;">
                <span class="fa fa-save"></span> Enregistrer
            </button>
        </div>
        <?php } ?>
    </div>
</form>