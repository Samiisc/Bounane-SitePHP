<form method="post" id="EtudesFormBourse" enctype="multipart/form-data" onsubmit="javascript:return controlAntispam();">
    <input type="hidden" name="formName" value="EtudesFormBourse"/>
    <div class="row g-3">
        
        <?php if(!isset($this->EtudesFormBourse->getValidator()->getErrors()['Erreur'])) { ?>
            <div class="col-lg-12 col-md-12" style="margin-top:0px;margin-bottom: 10px;">
                <div style="border: 1px dashed red;font-style: italic;background: whitesmoke;padding:5px;">
                    <?php if($app->InputPosts()->get('Filled')!='' && $app->InputPosts()->get('Filled')){?>
                        Nous avons détecté l'existance d'un compte actif et nous avons pré-rempli certains champs avec vos informations connues, vous pouvez corriger si nécessaires.
                    <?php } else {?>
                        Si vous nous avez déja une fois envoyé une demande, veuillez saisir votre adresse mail pour que certaines informations ne vous soient plus redemandées, ce procédé permet de 
                        réduire le nombre de champs à remplir.
                        <div class="row" style="margin-top:5px;">
                            <div class="col-lg-8 col-md-8">
                                <input type="hidden" name="filtre" id="filtre" value="0"/>
                                <input type="email" name="emailFiltre" class="form-control border-1 bg-light px-4" placeholder="adresse email" value="<?=$app->InputPosts()->get('emailFiltre');?>" <?=($this->activated==true ? '' : 'readOnly')?> />
                            </div>
                            <div class="col-lg-2 col-md-2">
                                <button class="btn" type="button" onclick="javascript:document.getElementById('filtre').value=1;document.getElementById('EtudesFormBourse').submit();" style="background:var(--LookAndFeel);color:white;width: 100%;height: 35px;">Vérifier</button>
                            </div>
                            <div class="col-lg-2 col-md-2">
                                <button class="btn" type="button" onclick="javascript:window.location.assign('<?=$app->getLink('etudes','bourses-et-aides')?>');" style="background:var(--LookAndFeel);color:white;width: 100%;height: 35px;">Réinitialiser</button>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
        <?php } ?>
        
        <?php if(sizeof($this->EtudesFormBourse->getValidator()->getErrors())>0) { ?>
        <div class="col-md-12" style="text-align: left;">
            <ul style="margin-bottom: 15px;"> <?php foreach ($this->EtudesFormBourse->getValidator()->getErrors() as $champ=>$errItem) { echo '<li style="color:red;"><span class="bi bi-play-fill"></span>'.$errItem.'</li>'; }?> </ul>
        </div>
        <?php } ?>
        
        <?php if(!in_array('titre',$this->exFields)) { ?>
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <label for="titre">Votre genre</label>
            <select name="titre" class="form-control chosen-select">
                <option value="">Votre genre</option>
                <option value="homme" <?=('homme'==$this->EtudesFormBourse->getTitre() ? 'selected':'')?>>Homme</option>
                <option value="femme" <?=('femme'==$this->EtudesFormBourse->getTitre() ? 'selected':'')?>>Femme</option>
            </select>
        </div>
        <?php } ?>
        <?php if(!in_array('prenom',$this->exFields)) { ?>
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <label for="prenom">Prénom (officiel)</label>
            <input type="text" name="prenom" class="form-control border-1 bg-light px-4" size="30" placeholder="Prénom" value="<?=$this->EtudesFormBourse->getPrenom();?>"  required="true">
        </div>
        <?php } ?>
        <?php if(!in_array('nom',$this->exFields)) { ?>
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <label for="nom">Nom (officiel)</label>
            <input type="text" name="nom" class="form-control border-1 bg-light px-4" placeholder="Nom" value="<?=$this->EtudesFormBourse->getNom();?>"  required="true">
        </div>
        <?php } ?>
        <?php if(!in_array('telephone',$this->exFields)) { ?>
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <label for="telephone">Téléphone</label>
            <input type="tel" name="telephone"  class="form-control border-1 bg-light px-4" placeholder="0" value="<?=$this->EtudesFormBourse->getTelephone();?>" />
        </div>
        <?php } ?>
        <?php if(!in_array('email',$this->exFields)) { ?>
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <label for="email">Adresse Email</label>
            <input type="email" name="email"  class="form-control border-1 bg-light px-4" placeholder="mon-email@test.com" value="<?=$this->EtudesFormBourse->getEmail();?>"  required="true"/>
        </div>
        <?php } ?>
        <?php if(!in_array('email2',$this->exFields)) { ?>
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <label for="email2">Confirmer l'Email</label>
            <input type="email" name="email2"  class="form-control border-1 bg-light px-4" placeholder="mon-email@test.com" value="<?=$this->EtudesFormBourse->getEmail2();?>"  required="true"/>
        </div>
        <?php } ?>
        <?php if(!in_array('niveau',$this->exFields)) { ?>
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <label for="niveau">Niveau d'étude</label>
            <select name="niveau" class="form-control chosen-select">
                <option value="">Choisir</option>
                <?php foreach ($this->Niveaux as $key=>$value) {?>
                    <option value="<?=$value->niv_ident?>" <?=$value->niv_ident==$this->EtudesFormBourse->getNiveau() ? 'selected':''?>><?=$value->niv_libelle?></option>
                <?php } ?>
            </select>
        </div>
        <?php } ?>
        <?php if(!in_array('specialite',$this->exFields)) { ?>
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <label for="specialite">Spécialité</label>
            <input type="text" name="specialite"  class="form-control border-1 bg-light px-4" placeholder="Spécialité" value="<?=$this->EtudesFormBourse->getSpecialite();?>"  required="true">
        </div>
        <?php } ?>
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <label for="pays">Pays d'acceptation</label>
            <select name="pays" class="form-control chosen-select">
                <option value="">Choisir</option>
                <?php foreach ($this->Pays as $key=>$value) {?>
                    <option value="<?=$value->pay_ident?>" <?=$value->pay_ident==$this->EtudesFormBourse->getPays() ? 'selected':''?>><?=$value->pay_libelle?></option>
                <?php } ?>
            </select>
        </div>
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <label for="ville">Ville</label>
            <input type="text" name="ville"  class="form-control border-1 bg-light px-4" placeholder="Ville" value="<?=$this->EtudesFormBourse->getVille();?>"  required="true">
        </div>
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <label for="universite">Université</label>
            <input type="text" name="universite"  class="form-control border-1 bg-light px-4" placeholder="Université" value="<?=$this->EtudesFormBourse->getUniversite();?>"  required="true">
        </div>

        
        <div class="col-lg-6 col-md-6 col-sm-8 col-xs-12">
            <label for="typebourse">Type de bourses & aides</label>
            <div class="row" style="margin-top: 10px;">
                <div class="col-lg-3"><input type="radio" name="typebourse" value="bourse" <?=($this->EtudesFormBourse->getTypebourse()=='bourse' ? 'checked' : '');?>> Bourse</div>
                <div class="col-lg-3"><input type="radio" name="typebourse" value="aide" <?=($this->EtudesFormBourse->getTypebourse()=='aide' ? 'checked' : '');?>> Aide</div>
                <div class="col-lg-6"><input type="radio" name="typebourse" value="recherche" <?=($this->EtudesFormBourse->getTypebourse()=='recherche' ? 'checked' : '');?>> Recherches</div>
            </div>
        </div>
        <div class="col-lg-6 col-md-6 col-sm-4 col-xs-12">&nbsp;</div>
        
        <div class="col-lg-12 col-md-12">
            <label for="commentaire">Informations complémentaires</label>
            <div class="row">
                <textarea name="commentaire" rows="5" class="border-1" style="width: 100%;"><?=$this->EtudesFormBourse->getCommentaire()?></textarea>
            </div>
        </div>
        
        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
            <label for="fichiers">Attachez la copie de votre acceptation, passport ou carte d'identité</label>
            <input type="file"  id="fileToUpload" name="fileToUpload[]" type="file" class="file" data-show-preview="false" accept=".jpg,.jpeg,.png,.pdf" multiple>
        </div>
        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
            <label for="nbr3">
                Antispam : <span style="color:red">Combien font 
                <div id="nbr1" style="display: inline-block"><?=random_int(5, 9)?></div>
                <div id="op" style="display: inline-block"><?=$this->operations[random_int(0, 2)]?></div> 
                <div id="nbr2" style="display: inline-block"><?=random_int(1, 4)?></div></font> 
            </label>
            <input type="text"  id="nbr3" name="nbr3" class="form-control border-1 bg-light px-4" required="true">
        </div>
        <!--div class="col-12">
            <p class="mb-2" style="text-align: justify;">
                <hr/>
                Aprés réception de votre besoin, <a href="<?//=$app->base()?>">BOUBANE-Services</a> vous contactera sous 24h pour vous 
                fournir le maximun de conseils et d'informations pour le traitement de votre dossier de demande de bourses & aides.
            </p>
        </div-->
        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" style="text-align: right;padding-top: 20px;">
            <input type="hidden" name="antispam" id="antispam" readonly="true"/>
            <button class="btn px-5 mt-2" type="submit" style="background:var(--LookAndFeel);color:white;">Envoyer la demande</button>
        </div>
    </div>
</form>