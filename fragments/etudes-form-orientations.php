<form method="post" id="EtudesFormOrientation" enctype="multipart/form-data" onsubmit="javascript:return controlAntispam();">
    <input type="hidden" name="formName" value="EtudesFormOrientation"/>
    <div class="row g-3">
        
        <?php if(!isset($this->EtudesFormOrientation->getValidator()->getErrors()['Erreur'])) { ?>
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
                                <button class="btn" type="button" onclick="javascript:document.getElementById('filtre').value=1;document.getElementById('EtudesFormOrientation').submit();" style="background:var(--LookAndFeel);color:white;width: 100%;height: 35px;">Vérifier</button>
                            </div>
                            <div class="col-lg-2 col-md-2">
                                <button class="btn" type="button" onclick="javascript:window.location.assign('<?=$app->getLink('etudes','accueil-et-orientation')?>');" style="background:var(--LookAndFeel);color:white;width: 100%;height: 35px;">Réinitialiser</button>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
        <?php } ?>
        
        <?php if(sizeof($this->EtudesFormOrientation->getValidator()->getErrors())>0) { ?>
        <div class="col-md-12" style="text-align: left;">
            <ul style="margin-bottom: 15px;"> <?php foreach ($this->EtudesFormOrientation->getValidator()->getErrors() as $champ=>$errItem) { echo '<li style="color:red;"><span class="bi bi-play-fill"></span>'.$errItem.'</li>'; }?> </ul>
        </div>
        <?php } ?>
        
        <?php if(!in_array('titre',$this->exFields)) { ?>
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <label for="titre">Titre</label>
            <select name="titre" class="form-control chosen-select">
                <option value="">Votre genre</option>
                <option value="homme" <?=('homme'==$this->EtudesFormOrientation->getTitre() ? 'selected':'')?>>Homme</option>
                <option value="femme" <?=('femme'==$this->EtudesFormOrientation->getTitre() ? 'selected':'')?>>Femme</option>
            </select>
        </div>
        <?php } ?>
        
        <?php if(!in_array('prenom',$this->exFields)) { ?>
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
            <label for="prenom">Prénom (officiel)</label>
            <input type="text" name="prenom" class="form-control border-1 bg-light px-4" size="30" placeholder="Prénom" value="<?=$this->EtudesFormOrientation->getPrenom();?>" required="true"/>
        </div>
        <?php } ?>
        
        <?php if(!in_array('nom',$this->exFields)) { ?>
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
            <label for="nom">Nom (officiel)</label>
            <input type="text" name="nom" class="form-control border-1 bg-light px-4" placeholder="Nom" value="<?=$this->EtudesFormOrientation->getNom();?>" required="true">
        </div>
        <?php } ?>
        
        <?php if(!in_array('telephone',$this->exFields)) { ?>
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <label for="telephone">Téléphone</label>
            <input type="tel" name="telephone"  class="form-control border-1 bg-light px-4" placeholder="0" value="<?=$this->EtudesFormOrientation->getTelephone();?>" />
        </div>
        <?php } ?>
        
        <?php if(!in_array('email',$this->exFields)) { ?>
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <label for="email">Adresse Email</label>
            <input type="email" name="email"  class="form-control border-1 bg-light px-4" placeholder="mon-email@test.com" value="<?=$this->EtudesFormOrientation->getEmail();?>" required="true"/>
        </div>
        <?php } ?>
        
        <?php if(!in_array('email2',$this->exFields)) { ?>
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <label for="email2">Confirmer l'Email</label>
            <input type="email" name="email2"  class="form-control border-1 bg-light px-4" placeholder="mon-email@test.com" value="<?=$this->EtudesFormOrientation->getEmail2();?>" required="true"/>
        </div>
        <?php } ?>
        
        <?php if(!in_array('anneebac',$this->exFields)) { ?>
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <label for="anneebac">Année baccalauréat</label>
            <select name="anneebac" class="form-control chosen-select" >
                <option value="0">Choisir</option>
                <?php for ($i=(int)date('Y')-10; $i<=(int)date('Y')+5; $i++) {?>
                    <option value="<?=$i?>" <?=$i==$this->EtudesFormOrientation->getAnneebac() ? 'selected':''?>><?=$i?></option>
                <?php } ?>
            </select>
        </div>
        <?php } ?>
        
        <?php if(!in_array('seriebac',$this->exFields)) { ?>
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <label for="seriebac">Série baccalauréat</label>
            <input type="text" name="seriebac"  class="form-control border-1 bg-light px-4" size="10" placeholder="Série" value="<?=$this->EtudesFormOrientation->getSeriebac()?>" >
        </div>
        <?php } ?>
        
        <?php if(!in_array('nombrebac',$this->exFields)) { ?>
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <label for="nombrebac">Tentatives baccalauréat</label>
            <input type="number" name="nombrebac"  class="form-control border-1 bg-light px-4" min="1" max="9" size="1" value="1" value="<?=$this->EtudesFormOrientation->getNombrebac()?>" style="height: 35px;width:100%;">
        </div>
        <?php } ?>
        
        <?php if(!in_array('diplome',$this->exFields)) { ?>
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <label for="diplome">Dernier diplôme</label>
            <input type="text" name="diplome"  class="form-control border-1 bg-light px-4" placeholder="Diplôme" value="<?=$this->EtudesFormOrientation->getDiplome();?>" required="true">
        </div>
        <?php } ?>
        
        <?php if(!in_array('specialite',$this->exFields)) { ?>
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <label for="specialite">Spécialité</label>
            <input type="text" name="specialite"  class="form-control border-1 bg-light px-4" placeholder="Spécialité" value="<?=$this->EtudesFormOrientation->getSpecialite();?>" required="true">
        </div>
        <?php } ?>
        
        <?php if(!in_array('niveau',$this->exFields)) { ?>
        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
            <label for="secteur">Niveau d'étude actuel</label>
            <select name="niveau" class="form-control chosen-select">
                <option value="">Choisir</option>
                <?php foreach ($this->Niveaux as $key=>$value) {?>
                    <option value="<?=$value->niv_ident?>" <?=$value->niv_ident==$this->EtudesFormOrientation->getNiveau() ? 'selected':''?>><?=$value->niv_libelle?></option>
                <?php } ?>
            </select>
        </div>
        <?php } ?>
        
        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
            <label for="pays">Pays de préférence</label>
            <select name="pays" class="form-control chosen-select">
                <option value="">Choisir</option>
                <?php foreach ($this->Pays as $key=>$value) {?>
                    <option value="<?=$value->pay_ident?>" <?=$value->pay_ident==$this->EtudesFormOrientation->getPays() ? 'selected':''?>><?=$value->pay_libelle?></option>
                <?php } ?>
            </select>
        </div>
        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
            <label for="canal">Par quel canal souhaitez-vous être contacté ?</label>
            <div class="row" style="padding-top: 8px;font-size:12px;">
                <div class="col-lg-3"><input type="radio" name="canal" value="presentiel" <?=($this->EtudesFormOrientation->getCanal()=='presentiel' ? 'checked' : '');?>> Présentiel</div>
                <div class="col-lg-3"><input type="radio" name="canal" value="telephone" <?=($this->EtudesFormOrientation->getCanal()=='telephone' ? 'checked' : '');?>> Téléphonique</div>
                <div class="col-lg-3"><input type="radio" name="canal" value="whatsapp" <?=($this->EtudesFormOrientation->getCanal()=='whatsapp' ? 'checked' : '');?>> Whatsapp</div>
                <div class="col-lg-3"><input type="radio" name="canal" value="visio" <?=($this->EtudesFormOrientation->getCanal()=='visio' ? 'checked' : '');?>> Visioconférence</div>
            </div>
        </div>
        
        <div class="col-lg-12 col-md-12">
            <label for="commentaire">Informations complémentaires</label>
            <textarea name="commentaire" rows="5" class="border-1" style="width: 100%;"><?=$this->EtudesFormOrientation->getCommentaire()?></textarea>
        </div>
        
        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12" style="text-align: left;">
            <label for="fichiers">Attachez si vous avez des fichiers à partager</label>
            <input type="file"  id="fileToUpload" name="fileToUpload[]" class="file" data-show-preview="false" accept=".jpg,.jpeg,.png,.pdf" multiple>
        </div>
        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
            <label for="nbr3">
                Antispam : <span style="color:red">Combien font 
                <div id="nbr1" style="display: inline-block"><?=random_int(5, 9)?></div> 
                <div id="op" style="display: inline-block"><?=$this->operations[random_int(0, 2)]?></div> 
                <div id="nbr2" style="display: inline-block"><?=random_int(1, 4)?></div></font> 
            </label>
            <input type="text"  id="nbr3" name="nbr3" class="form-control border-1 bg-light px-4"  required="true">
        </div>
        <!--div class="col-12">
            <p class="mb-2" style="text-align: justify;">
                <hr/>
                Aprés réception de votre besoin, <a href="<?//=$app->base()?>">BOUBANE-Services</a> vous contactera sous 24h pour vous communiquer une 
                date d'entrevue visant à vous fournir le maximun de conseils et d'informations pour l'ouverture de votre dossier de préinscription.
            </p>
        </div-->
        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" style="text-align: right;padding-top: 20px;">
            <input type="hidden" name="antispam" id="antispam" readonly="true"/>
            <button class="btn px-5 mt-2" type="submit" style="background:var(--LookAndFeel);color:white;">Envoyer la demande</button>
        </div>
    </div>
</form>