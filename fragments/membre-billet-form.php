<form method="post" id="EtudesFormBillet" enctype="multipart/form-data">
    <input type="hidden" name="formName" value="EtudesFormBillet"/>
    <input type="hidden" name="ident" value="<?=$this->EtudesFormBillet->getIdent()?>"/>
    <div class="row g-3">
        <?php if($this->EtudesFormBillet->getTraite()){ ?>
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
                <div class="col-md-4 col-md-4 col-sm-6 col-xs-12">
                    <fieldset>
                        <legend><span class="fa fa-user"></span> Infomations civiles</legend>
                        <div class="row" style="line-height: 25px;">
                            <div class="col-md-4 col-md-4 col-sm-6 col-xs-12 titre">Genre</div>
                            <div class="col-md-8 col-md-8 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormBillet->getTitre()) ? ucfirst($this->EtudesFormBillet->getTitre()) : '-'?></div>
                            <div class="col-md-4 col-md-4 col-sm-6 col-xs-12 titre">Prénom</div>
                            <div class="col-md-8 col-md-8 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormBillet->getPrenom()) ? ucfirst($this->EtudesFormBillet->getPrenom()) : '-'?></div>
                            <div class="col-md-4 col-md-4 col-sm-6 col-xs-12 titre">Nom</div>
                            <div class="col-md-8 col-md-8 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormBillet->getNom()) ? ucfirst($this->EtudesFormBillet->getNom()) : '-'?></div>
                            <div class="col-md-4 col-md-4 col-sm-6 col-xs-12 titre">Email</div>
                            <div class="col-md-8 col-md-8 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormBillet->getEmail()) ? $this->EtudesFormBillet->getEmail() : '-'?></div>
                            <div class="col-md-4 col-md-4 col-sm-6 col-xs-12 titre">Telephone</div>
                            <div class="col-md-8 col-md-8 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormBillet->getTelephone()) ? $this->EtudesFormBillet->getTelephone() : '-'?></div>
                        </div>
                    </fieldset>
                </div>
                
                <div class="col-md-4 col-md-4 col-sm-6 col-xs-12">
                    <fieldset>
                        <legend><span class="fa fa-file"></span> Informations voyage</legend>
                        <div class="row" style="line-height: 25px;">
                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Pays destination</div>
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur">
                                <?php foreach ($this->Pays as $key=>$value) {?>
                                    <?php if ($value->pay_ident==$this->EtudesFormBillet->getPays()) {?>
                                        <?= ucfirst($value->pay_libelle)?>
                                    <?php } ?>
                                <?php } ?>
                            </div>
                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Ville destination</div>
                            <div class="col-md-7 col-md-6 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormBillet->getVille()) ? ucfirst($this->EtudesFormBillet->getVille()) : '-'?></div>
                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Compagnie</div>
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur">
                                <?php foreach ($this->Compagnies as $key=>$value) {?>
                                    <?php if ($value->voc_ident==$this->EtudesFormBillet->getCompagnies()) {?>
                                        <?= ucfirst($value->voc_libelle)?>
                                    <?php } ?>
                                <?php } ?>
                            </div>
                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Type voyage</div>
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormBillet->getTypevoyage()) ? $this->EtudesFormBillet->getTypevoyage() : '-'?></div>
                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Date départ</div>
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormBillet->getDatevoyage()) ? $this->EtudesFormBillet->getDatevoyage() : '-'?></div>
                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Date retour</div>
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormBillet->getDateretour()) ? $this->EtudesFormBillet->getDateretour() : '-'?></div>
                        </div>
                    </fieldset>
                </div>
                
                <div class="col-md-4 col-md-4 col-sm-6 col-xs-12">
                    <fieldset>
                        <legend><span class="fa fa-file"></span> Autres détails</legend>
                        <div class="row" style="line-height: 25px;">
                            <div class="col-md-8 col-md-8 col-sm-8 col-xs-12 titre">Assurance voyage</div>
                            <div class="col-md-4 col-md-4 col-sm-4 col-xs-12 valeur"><?=!empty($this->EtudesFormBillet->getAssurance()) ? ucfirst($this->EtudesFormBillet->getAssurance()) : '-'?></div>
                            <div class="col-md-8 col-md-8 col-sm-8 col-xs-12 titre">Visite médicale</div>
                            <div class="col-md-4 col-md-4 col-sm-4 col-xs-12 valeur"><?=!empty($this->EtudesFormBillet->getVisitemedicale()) ? ucfirst($this->EtudesFormBillet->getVisitemedicale()) : '-'?></div>
                            <div class="col-md-8 col-md-8 col-sm-8 col-xs-12 titre">Contact sur place</div>
                            <div class="col-md-4 col-md-4 col-sm-4 col-xs-12 valeur"><?=!empty($this->EtudesFormBillet->getAccueil()) ? ($this->EtudesFormBillet->getAccueil()==1 ? 'Oui' : 'Non') : '-'?></div>
                        </div>
                    </fieldset>
                </div>
            </div>
        <?php } else { ?>
            <div class="alert alert-info" role="alert" style="font-size:14px;">
                <i class="bi bi-info-circle-fill"></i> Seules les données que nous ne disposons pas vous sont demandées, les autres informations sont puisées de vos données de profil <a href="<?=$app->getLink('membre','espace-membre',array('PParam'=>array($this->Application,'profil')))?>">disponible ici</a>
            </div>
            <?php if(sizeof($this->EtudesFormBillet->getValidator()->getErrors())>0) { ?>
            <div class="col-md-12" style="text-align: left;">
                <ul style="margin-bottom: 15px;"> <?php foreach ($this->EtudesFormBillet->getValidator()->getErrors() as $champ=>$errItem) { echo '<li style="color:red;"><i class="fa-solid fa-arrow-right"></i> '.$errItem.'</li>'; }?> </ul>
            </div>
            <?php } ?>
            <?php if(!in_array('titre',$this->exFields)) { ?>
                <div class="col-md-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                    <label for="titre">Votre genre</label>
                    <select name="titre" class="form-control chosen-select">
                        <option value="">Choisir</option>
                        <option value="homme" <?=('homme'==$this->EtudesFormBillet->getTitre() ? 'selected':'')?>>Homme</option>
                        <option value="femme" <?=('femme'==$this->EtudesFormBillet->getTitre() ? 'selected':'')?>>Femme</option>
                    </select>
                </div>
            <?php } ?>
            <?php if(!in_array('prenom',$this->exFields)) { ?>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                <label for="prenom">Prénom - officiel</label>
                <input type="text" name="prenom" class="form-control border-1 px-4" size="30" placeholder="Prénom" value="<?=$this->EtudesFormBillet->getPrenom();?>" style="height: 30px;" required="true"/>
            </div>
            <?php } ?>
            <?php if(!in_array('nom',$this->exFields)) { ?>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                <label for="nom">Nom - officiel</label>
                <input type="text" name="nom" class="form-control border-1 px-4" placeholder="Nom" value="<?=$this->EtudesFormBillet->getNom();?>" style="height: 30px;" required="true">
            </div>
            <?php } ?>
            <?php if(!in_array('email',$this->exFields)) { ?>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                <label for="email">Adresse Email</label>
                <input type="email" name="email"  class="form-control border-1 px-4" placeholder="mon-email@test.com" value="<?=$this->EtudesFormBillet->getEmail();?>" style="height: 30px;" required="true"/>
            </div>
            <?php } ?>
            <?php if(!in_array('email2',$this->exFields)) { ?>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                <label for="email2">Confirmer l'Email</label>
                <input type="email" name="email2"  class="form-control border-1 px-4" placeholder="mon-email@test.com" value="<?=$this->EtudesFormBillet->getEmail2();?>" style="height: 30px;" required="true"/>
            </div>
            <?php } ?>
            <?php if(!in_array('telephone',$this->exFields)) { ?>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                <label for="specialite">Téléphone</label>
                <input type="text" name="telephone"  class="form-control border-1 px-4" placeholder="0" value="<?=$this->EtudesFormBillet->getTelephone();?>" style="height: 35px;" required="true">
            </div>
            <?php } ?>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                <label for="pays">Pays de destination</label>
                <select name="pays" class="form-control chosen-select">
                    <option value="">Choisir</option>
                    <?php foreach ($this->Pays as $key=>$value) {?>
                        <option value="<?=$value->pay_ident?>" <?=$value->pay_ident==$this->EtudesFormBillet->getPays() ? 'selected':''?>><?=$value->pay_libelle?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                <label for="ville">Ville de destination</label>
                <input type="text" name="ville" class="form-control border-1 px-4" placeholder="ville de destination" value="<?=$this->EtudesFormBillet->getVille();?>" style="height: 35px;" required="true">
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                <label for="compagnies">compagnie aérienne</label>
                <select name="compagnies" class="form-control chosen-select">
                    <option value="">Choisir</option>
                    <?php foreach ($this->Compagnies as $key=>$value) {?>
                        <option value="<?=$value->voc_ident?>" <?=($value->voc_ident==$this->EtudesFormBillet->getCompagnies() ? 'selected' : '')?>><?=$value->voc_libelle?></option>
                    <?php } ?>
                </select>
            </div>

            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                <label for="typevoyage">Type de billet</label>
                <div class="row" style="padding-left: 10px;padding-right: 10px;">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-sm-12">
                        <div class="row radioBox">
                            <div class="col-lg-5 col-md-5 col-sm-6 col-sm-12">
                                <input type="radio" name="typevoyage" id="typebilletOn"  value="aller" <?=($this->EtudesFormBillet->getTypevoyage()=='aller' ? 'checked' : '');?>/>
                                Aller
                            </div>
                            <div class="col-lg-7 col-md-7 col-sm-6 col-sm-12">
                                <input type="radio" name="typevoyage" id="typebilletOff" value="aller-retour" <?=($this->EtudesFormBillet->getTypevoyage()=='aller-retour' ? 'checked' : '');?>/>
                                Aller-Retour
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                <label for="datevoyage">Date de départ</label>
                <input type="date" name="datevoyage" id="datevoyage"  class="form-control border-1 px-4" value="<?=$this->EtudesFormBillet->getDatevoyage();?>" style="height: 35px;" required="true">
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                <label for="dateretour">Date de retour</label>
                <input type="date" name="dateretour" id="dateretour" class="form-control border-1 px-4" value="<?=$this->EtudesFormBillet->getDateretour();?>" style="height: 35px;">
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                <label for="escale">Options du voyage</label>
                <div class="row" style="padding-left: 10px;padding-right: 10px;">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-sm-12">
                        <div class="row radioBox">
                            <div class="col-lg-6 col-md-6 col-sm-6 col-sm-12">
                                <input type="radio" name="escale"  value="1" <?=($this->EtudesFormBillet->getEscale()==1 ? 'checked' : '');?>/>
                                Avec escale
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-sm-12">
                                <input type="radio" name="escale"  value="0" <?=($this->EtudesFormBillet->getEscale()==0 ? 'checked' : '');?>/>
                                Vol direct
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                <label for="assurance">Assurance voyage</label>
                <div class="row" style="padding-left: 10px;padding-right: 10px;">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-sm-12">
                        <div class="row radioBox">
                            <div class="col-lg-6 col-md-6 col-sm-6 col-sm-12">
                                <input type="radio" name="assurance"  value="oui" <?=($this->EtudesFormBillet->getAssurance()=='oui' ? 'checked' : '');?>/>
                                J'en ai une
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-sm-12">
                                <input type="radio" name="assurance"  value="non" <?=($this->EtudesFormBillet->getAssurance()=='non' ? 'checked' : '');?>/>
                                J'en ai pas
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 mt-2">
                <label for="visitemedicale">Visite médicale</label>
                <div class="row" style="padding-left: 10px;padding-right: 10px;">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-sm-12">
                        <div class="row radioBox">
                            <div class="col-lg-6 col-md-6 col-sm-6 col-sm-12">
                                <input type="radio" name="visitemedicale"  value="oui" <?=($this->EtudesFormBillet->getVisitemedicale()=='oui' ? 'checked' : '');?>/>
                                Effectuée
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-sm-12">
                                <input type="radio" name="visitemedicale"  value="non" <?=($this->EtudesFormBillet->getVisitemedicale()=='non' ? 'checked' : '');?>/>
                                Non effectuée
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 mt-2">
                <label for="accueil">Accueil sur place</label>
                <div class="row" style="padding-left: 10px;padding-right: 10px;">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-sm-12">
                        <div class="row radioBox">
                            <div class="col-lg-6 col-md-6 col-sm-6 col-sm-12">
                                <input type="radio" name="accueil"  value="0" <?=($this->EtudesFormBillet->getAccueil()==0 ? 'checked' : '');?>/>
                                J'ai quelqu'un
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-sm-12">
                                <input type="radio" name="accueil"  value="1" <?=($this->EtudesFormBillet->getAccueil()==1 ? 'checked' : '');?>/>
                                Je n'ai personne
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-2" style="height: 15px;"><hr style="background: #519CFF"/></div>
            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12 mt-2">
                <label for="fichiers">Attachez la copie de votre passport et de votre visa</label>
                <input type="file"  id="fileToUpload" name="fileToUpload[]" type="file" class="file" data-show-preview="false" accept=".jpg,.jpeg,.png,.pdf" multiple>
            </div>
        <?php } ?>
        
        <?php if($this->EtudesFormBillet->getTraite()){ ?>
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