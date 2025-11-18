<form method="post" id="EtudesFormPreinscription" enctype="multipart/form-data">
    <input type="hidden" name="formName" value="EtudesFormPreinscription"/>
    <input type="hidden" name="ongletActif" value="<?=$this->EtudesFormPreinscription->getOngletActif()?>"/>
    <div style="border-top:0px solid white;margin-bottom: 3px;padding: 3px;border-radius: 5px;text-align: center;color:red;">
        <span style="font-size: 14px;"><i class="fa fa-info-circle"></i> Assurez-vous de disposer des frais de dossier dans un compte Ria, Western Union, Orange Money ou Wave</span>
    </div>
    <ul class="nav nav-tabs" id="myTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link <?=$this->EtudesFormPreinscription->getOngletActif()=='civilite' ? 'active' : ''?>" id="civilite-tab" data-bs-toggle="tab" data-bs-target="#civilite" type="button" role="tab" aria-controls="civilite" aria-selected="true">Civilité</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link <?=$this->EtudesFormPreinscription->getOngletActif()=='etudes' ? 'active' : ''?>" id="etudes-tab" data-bs-toggle="tab" data-bs-target="#etudes" type="button" role="tab" aria-controls="etudes" aria-selected="false">Etudes</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link <?=$this->EtudesFormPreinscription->getOngletActif()=='destination' ? 'active' : ''?>" id="destination-tab" data-bs-toggle="tab" data-bs-target="#destination" type="button" role="tab" aria-controls="destination" aria-selected="false">Destination</button>
        </li>
        <li class="nav-item" role="complements">
            <button class="nav-link <?=$this->EtudesFormPreinscription->getOngletActif()=='complements' ? 'active' : ''?>" id="complements-tab" data-bs-toggle="tab" data-bs-target="#complements" type="button" role="tab" aria-controls="complements" aria-selected="false">Compléments</button>
        </li>
        <li class="nav-item" role="attachements">
            <button class="nav-link <?=$this->EtudesFormPreinscription->getOngletActif()=='attachements' ? 'active' : ''?>" id="attachements-tab" data-bs-toggle="tab" data-bs-target="#attachements" type="button" role="tab" aria-controls="attachements" aria-selected="false">Pièces jointes</button>
        </li>
    </ul>
    <div class="tab-content" id="myTabContent">
        <div class="tab-pane show <?=$this->EtudesFormPreinscription->getOngletActif()=='civilite' ? 'active' : ''?>" id="civilite" role="tabpanel" aria-labelledby="Civilite">
            <?php if($this->Onglets['civilite']){?>
            <div class="row" style="padding-top: 15px;font-size: 14px;">
                
                <?php if(!isset($this->EtudesFormPreinscription->getValidator()->getErrors()['Erreur'])) { ?>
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
                                        <input type="email" name="emailFiltre" class="form-control border-1 bg-light px-4" placeholder="adresse email" value="<?=$app->InputPosts()->get('emailFiltre');?>" <?=($this->activated==true ? '' : 'readOnly')?> style="height: 35px;"/>
                                    </div>
                                    <div class="col-lg-2 col-md-2">
                                        <button class="btn" type="button" onclick="javascript:document.getElementById('filtre').value=1;document.getElementById('EtudesFormPreinscription').submit();" style="background:var(--LookAndFeel);color:white;width: 100%;height: 35px;">Vérifier</button>
                                    </div>
                                    <div class="col-lg-2 col-md-2">
                                        <button class="btn" type="button" onclick="javascript:window.location.assign('<?=$app->getLink('etudes','pre-inscription')?>');" style="background:var(--LookAndFeel);color:white;width: 100%;height: 35px;">Réinitialiser</button>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                <?php } ?>
                
                <?php if(sizeof($this->EtudesFormPreinscription->getValidator()->getErrors())>0) { ?>
                <div class="col-md-12" style="padding:3px;border:0px solid red;margin-bottom: 15px;padding-left:10px;">
                    <ul> <?php foreach ($this->EtudesFormPreinscription->getValidator()->getErrors() as $champ=>$errItem) { echo '<li style="color:red;"><span class="bi bi-play-fill"></span>'.$errItem.'</li>'; }?> </ul>
                </div>
                <?php } ?>
                
                <?php if(!in_array('titre',$this->exFields)) { ?>
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                    <label for="titre">Titre</label>
                    <select name="titre" class="form-control chosen-select">
                        <option value="">Votre genre</option>
                        <option value="homme" <?=('homme'==$this->EtudesFormPreinscription->getTitre() ? 'selected':'')?>>Homme</option>
                        <option value="femme" <?=('femme'==$this->EtudesFormPreinscription->getTitre() ? 'selected':'')?>>Femme</option>
                    </select>
                </div>
                <?php } ?>
                <?php if(!in_array('prenom',$this->exFields)) { ?>
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                    <label for="prenom">Prénom (officiel)</label>
                    <input type="text" name="prenom" class="form-control border-1 bg-light px-4" size="30" placeholder="Prénom" value="<?=$this->EtudesFormPreinscription->getPrenom()?>" style="height: 35px;" required="true">
                </div>
                <?php } ?>
                <?php if(!in_array('nom',$this->exFields)) { ?>
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                    <label for="nom">Nom (officiel)</label>
                    <input type="text" name="nom" class="form-control border-1 bg-light px-4" placeholder="Nom" value="<?=$this->EtudesFormPreinscription->getNom()?>" style="height: 35px;" required="true">
                </div>
                <div class="col-lg-12" style="height: 15px;">&nbsp;</div>
                <?php } ?>
                <?php if(!in_array('origine',$this->exFields)) { ?>
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                    <label for="origine">Votre pays d'origine</label>
                    <select name="origine" class="form-control" style="height: 35px;">
                        <option value="">Choisir le pays</option>
                        <?php foreach ($this->Pays as $key=>$value) {?>
                            <option value="<?=$value->pay_ident?>" <?=$value->pay_ident==$this->EtudesFormPreinscription->getOrigine() ? 'selected':''?>><?=$value->pay_libelle?></option>
                        <?php } ?>
                    </select>
                </div>
                <?php } ?>
                <?php if(!in_array('datenaissance',$this->exFields)) { ?>
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                    <label for="datenaissance">Date de naissance</label>
                    <input type="date" name="datenaissance"  class="form-control border-1 bg-light px-4" value="<?=$this->EtudesFormPreinscription->getDatenaissance()?>" style="height: 35px;" required="true">
                </div>
                <?php } ?>
                <?php if(!in_array('lieunaissance',$this->exFields)) { ?>
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                    <label for="lieunaissance">Lieu de naissance</label>
                    <input type="text" name="lieunaissance" class="form-control border-1 bg-light px-4" placeholder="Lieu de naissance" value="<?=$this->EtudesFormPreinscription->getLieunaissance()?>" style="height: 35px;" required="true">
                </div>
                <div class="col-lg-12" style="height: 15px;">&nbsp;</div>
                <?php } ?>
                <?php if(!in_array('telephone1',$this->exFields)) { ?>
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                    <label for="telephone1">N° télphone 1</label>
                    <input type="tel" name="telephone1"  class="form-control border-1 bg-light px-4" placeholder="numéro" value="<?=$this->EtudesFormPreinscription->getTelephone1()?>" style="height: 35px;">
                </div>
                <?php } ?>
                <?php if(!in_array('email',$this->exFields)) { ?>
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                    <label for="email">Adresse Email</label>
                    <input type="email" name="email"  class="form-control border-1 bg-light px-4" placeholder="monemail@test.com" value="<?=$this->EtudesFormPreinscription->getEmail()?>" onselect="javascript:return false;" ondrag="javascript:return false;" ondrop="javascript:return false" style="height: 35px;" required="true">
                </div>
                <?php } ?>
                <?php if(!in_array('telephone2',$this->exFields)) { ?>
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                    <label for="telephone2">Confirmez l'email</label>
                    <input type="email" name="telephone2"  class="form-control border-1 bg-light px-4 disableCopy" placeholder="monemail@test.com" value="<?=$this->EtudesFormPreinscription->getTelephone2()?>" style="height: 35px;" required="true">
                </div>
                <?php } ?>
                <?php if(!in_array('typepapier',$this->exFields)) { ?>
                <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12" style="text-align: left;">
                    <label for="typepapier">Type de document de voyage</label>
                    <div class="row" style="margin-top: 10px;">
                        <div class="col-lg-3"><input type="radio" name="typepapier" value="cni" <?=($this->EtudesFormPreinscription->getTypepapier()=='cni' ? 'checked' : '');?>> carte d'identité</div>
                        <div class="col-lg-3"><input type="radio" name="typepapier" value="passeport" <?=($this->EtudesFormPreinscription->getTypepapier()=='passeport' ? 'checked' : '');?>> Passeport</div>
                        <div class="col-lg-3"><input type="radio" name="typepapier" value="consulaire" <?=($this->EtudesFormPreinscription->getTypepapier()=='consulaire' ? 'checked' : '');?>> Carte consulaire</div>
                        <div class="col-lg-3"><input type="radio" name="typepapier" value="autre" <?=($this->EtudesFormPreinscription->getTypepapier()=='autre' ? 'checked' : '');?>> Autre</div>
                    </div>
                </div>
                <?php } ?>
                <?php if(!in_array('numero',$this->exFields)) { ?>
                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                    <label for="numero">Numéro de votre pièce</label>
                    <input type="text" name="numero" class="form-control border-1 bg-light px-4" placeholder="Numéro" value="<?=$this->EtudesFormPreinscription->getNumero()?>" style="height: 35px;" required="true">
                </div>
                <?php } ?>
                <?php if(!in_array('delivrepar',$this->exFields)) { ?>
                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                    <label for="delivrepar">Pays de délivrance</label>
                    <select name="delivrepar" class="form-control" style="height: 35px;">
                        <option value="">Choisir le pays</option>
                        <?php foreach ($this->Pays as $key=>$value) {?>
                            <option value="<?=$value->pay_ident?>" <?=$value->pay_ident==$this->EtudesFormPreinscription->getDelivrepar() ? 'selected':''?>><?=$value->pay_libelle?></option>
                        <?php } ?>
                    </select>
                </div>
                <?php } ?>
                <?php if(!in_array('datedelivrance',$this->exFields)) { ?>
                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                    <label for="datedelivrance">Date délivrance</label>
                    <input type="date" name="datedelivrance" class="form-control border-1 bg-light px-4" placeholder="" value="<?=$this->EtudesFormPreinscription->getDatedelivrance()?>" style="height: 35px;" required="true">
                </div>
                <?php } ?>
                <?php if(!in_array('dateexpiration',$this->exFields)) { ?>
                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                    <label for="dateexpiration">Date d'expiration</label>
                    <input type="date" name="dateexpiration" class="form-control border-1 bg-light px-4" placeholder="" value="<?=$this->EtudesFormPreinscription->getDateexpiration()?>" style="height: 35px;" required="true">
                </div>
                <div class="col-lg-12" style="height: 10px;">&nbsp;</div>
                <?php } ?>
                <?php if(!in_array('pays',$this->exFields)) { ?>
                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-6">
                    <label for="pays">Pays de résidence</label>
                    <select name="pays" class="form-control" style="height: 35px;">
                        <option value="">Choisir</option>
                        <?php foreach ($this->Pays as $key=>$value) {?>
                            <option value="<?=$value->pay_ident?>" <?=$value->pay_ident==$this->EtudesFormPreinscription->getPays() ? 'selected':''?>><?=$value->pay_libelle?></option>
                        <?php } ?>
                    </select>
                </div>
                <?php } ?>
                <?php if(!in_array('ville',$this->exFields)) { ?>
                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-6">
                    <label for="ville">Ville</label>
                    <input type="text" name="ville"  class="form-control border-1 bg-light px-4" placeholder="Ville" value="<?=$this->EtudesFormPreinscription->getVille()?>" style="height: 35px;" required="true">
                </div>
                <?php } ?>
                <?php if(!in_array('adresse',$this->exFields)) { ?>
                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                    <label for="adresse">Adresse</label>
                    <input type="text" name="adresse"  class="form-control border-1 bg-light px-4" size="100" placeholder="Adresse" value="<?=$this->EtudesFormPreinscription->getAdresse()?>" style="height: 35px;" required="true">
                </div>
                <?php } ?>
                <div class="col-lg-12" style="height: 15px;">&nbsp;</div>
                <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12" style="color:var(--LookAndFeel);padding-top: 15px;">
                    <span class="fa fa-chevron-circle-right"></span> Si vous ne voyez pas de champs à remplir, cliquez juste sur <strong>Suivant</strong>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12" style="text-align: right;">
                    <button class="btn px-5 mt-2" type="submit" style="background:var(--LookAndFeel);color:white;">Suivant <span class="bi bi-caret-right"></span></button>
                </div>
            </div>
            <?php } ?>
        </div>
        <div class="tab-pane show <?=$this->EtudesFormPreinscription->getOngletActif()=='etudes' ? 'active' : ''?>" id="etudes" role="tabpanel" aria-labelledby="Niveau">
            <?php if($this->Onglets['etudes']){?>
            <div class="row" style="padding-top: 20px;font-size: 14px;">
                               
                <?php if(!isset($this->EtudesFormPreinscription->getValidator()->getErrors()['Erreur'])) { ?>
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
                                        <input type="email" name="emailFiltre" class="form-control border-1 bg-light px-4" placeholder="adresse email" value="<?=$app->InputPosts()->get('emailFiltre');?>" <?=($this->activated==true ? '' : 'readOnly')?> style="height: 35px;"/>
                                    </div>
                                    <div class="col-lg-2 col-md-2">
                                        <button class="btn" type="button" onclick="javascript:document.getElementById('filtre').value=1;document.getElementById('EtudesFormPreinscription').submit();" style="background:var(--LookAndFeel);color:white;width: 100%;height: 35px;">Vérifier</button>
                                    </div>
                                    <div class="col-lg-2 col-md-2">
                                        <button class="btn" type="button" onclick="javascript:window.location.assign('<?=$app->getLink('etudes','pre-inscription')?>');" style="background:var(--LookAndFeel);color:white;width: 100%;height: 35px;">Réinitialiser</button>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                <?php } ?>
                
                <?php if(sizeof($this->EtudesFormPreinscription->getValidator()->getErrors())>0) { ?>
                <div class="col-md-12" style="text-align: left;">
                    <ul style="margin-bottom: 15px;"> <?php foreach ($this->EtudesFormPreinscription->getValidator()->getErrors() as $champ=>$errItem) { echo '<li style="color:red;">'.$errItem.'</li>'; }?> </ul>
                </div>
                <?php } ?>
                
                <?php if(!in_array('anneebac',$this->exFields)) { ?>
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                    <label for="anneebac">Année baccalauréat</label>
                    <select name="anneebac" class="form-control" style="height: 35px;">
                        <option value="">Choisir</option>
                        <?php for ($i=(int)date('Y')-10; $i<=(int)date('Y')+5; $i++) {?>
                            <option value="<?=$i?>" <?=$i==$this->EtudesFormPreinscription->getAnneebac() ? 'selected':''?>><?=$i?></option>
                        <?php } ?>
                    </select>
                </div>
                <?php } ?>
                <?php if(!in_array('seriebac',$this->exFields)) { ?>
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                    <label for="seriebac">Série baccalauréat</label>
                    <input type="text" name="seriebac"  class="form-control border-1 bg-light px-4" size="10" placeholder="Série" value="<?=$this->EtudesFormPreinscription->getSeriebac()?>" style="height: 35px;" required="true">
                </div>
                <?php } ?>
                <?php if(!in_array('nombrebac',$this->exFields)) { ?>
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                    <label for="nombrebac">Tentatives baccalauréat</label>
                    <input type="number" name="nombrebac"  class="form-control border-1 bg-light px-4" min="1" max="9" size="1" value="1" value="<?=$this->EtudesFormPreinscription->getNombrebac()?>" style="height: 35px;width:100%;">
                </div>
                <?php } ?>
                <?php if(!in_array('anneedernierdiplome',$this->exFields)) { ?>
                <div class="col-lg-12" style="height: 10px;">&nbsp;</div>
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                    <label for="anneedernierdiplome">Année dernier diplôme</label>
                    <select name="anneedernierdiplome" class="form-control" style="height: 35px;">
                        <option value="">Choisir</option>
                        <?php for ($i=(int)date('Y')-10; $i<=(int)date('Y')+5; $i++) {?>
                            <option value="<?=$i?>" <?=$i==$this->EtudesFormPreinscription->getAnneedernierdiplome() ? 'selected':''?>><?=$i?></option>
                        <?php } ?>
                    </select>
                </div>
                <?php } ?>
                <?php if(!in_array('paysdiplome',$this->exFields)) { ?>
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                    <label for="paysdiplome">Pays d'obtension</label>
                    <select name="paysdiplome" class="form-control" style="height: 35px;">
                        <option value="">Choisir</option>
                        <?php foreach ($this->Pays as $key=>$value) {?>
                            <option value="<?=$value->pay_ident?>" <?=$value->pay_ident==$this->EtudesFormPreinscription->getPaysdiplome() ? 'selected':''?>><?=$value->pay_libelle?></option>
                        <?php } ?>
                    </select>
                </div>
                <?php } ?>
                <?php if(!in_array('villediplome',$this->exFields)) { ?>
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                    <label for="villediplome">Ville</label>
                    <input type="text" name="villediplome"  class="form-control border-1 bg-light px-4" placeholder="Ville" value="<?=$this->EtudesFormPreinscription->getVillediplome()?>" style="height: 35px;" required="true">
                </div>
                <div class="col-lg-12" style="height: 10px;">&nbsp;</div>
                <?php } ?>
                <?php if(!in_array('nomdiplome',$this->exFields)) { ?>
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                    <label for="nomdiplome">Nom du diplôme</label>
                    <input type="text" name="nomdiplome"  class="form-control border-1 bg-light px-4" placeholder="Nom diplome" value="<?=$this->EtudesFormPreinscription->getNomdiplome()?>" style="height: 35px;" required="true">
                </div>
                <?php } ?>
                <?php if(!in_array('specialitediplome',$this->exFields)) { ?>
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                    <label for="specialitediplome">Spécialité</label>
                    <input type="text" name="specialitediplome"  class="form-control border-1 bg-light px-4" placeholder="spécialité" value="<?=$this->EtudesFormPreinscription->getSpecialitediplome()?>" style="height: 35px;" required="true">
                </div>
                <?php } ?>
                
                <?php if(!in_array('etablissementdiplome',$this->exFields)) { ?>
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                    <label for="etablissementdiplome">Etablissement</label>
                    <input type="text" name="etablissementdiplome"  class="form-control border-1 bg-light px-4" placeholder="établissement" value="<?=$this->EtudesFormPreinscription->getEtablissementdiplome()?>" style="height: 35px;" required="true">
                </div>
                <div class="col-lg-12" style="height: 15px;">&nbsp;</div>
                <?php } ?>
                <?php if(!in_array('niveauactuel',$this->exFields)) { ?>
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                    <label for="niveauactuel">Niveau d'étude actuel</label>
                    <select name="niveauactuel" class="form-control" style="height: 35px;">
                        <option value="">Choisir</option>
                        <?php foreach ($this->Niveaux as $key=>$value) {?>
                            <?php foreach ($value as $k=>$val) {?>
                                <option value="<?=$val->niv_ident?>" <?=$val->niv_ident==$this->EtudesFormPreinscription->getNiveauactuel() ? 'selected':''?>><?=$val->niv_libelle?></option>
                            <?php } ?>
                        <?php } ?>
                    </select>
                </div>
                <?php } ?>
                <?php if(!in_array('domainediplome',$this->exFields)) { ?>
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                    <label for="domainediplome">Domaine d'étude</label>
                    <input type="text" name="domainediplome"  class="form-control border-1 bg-light px-4" placeholder="Domaine étude" value="<?=$this->EtudesFormPreinscription->getDomainediplome()?>" style="height: 35px;" required="true">
                </div>
                <?php } ?>
                <?php if(!in_array('activiteactuelle',$this->exFields)) { ?>
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                    <label for="activiteactuelle">Activité actuelle</label>
                    <input type="text" name="activiteactuelle"  class="form-control border-1 bg-light px-4" size="50" placeholder="Activité" value="<?=$this->EtudesFormPreinscription->getActiviteactuelle()?>" style="height: 35px;" required="true">
                </div>
                <div class="col-lg-12" style="height: 15px;">&nbsp;</div>
                <?php } ?>
                
                <div class="col-8" style="color:var(--LookAndFeel);padding-top: 15px;">
                    <span class="fa fa-chevron-circle-right"></span> Si vous ne voyez pas de champs à remplir, cliquez juste sur <strong>Suivant</strong>
                </div>
                <div class="col-4" style="text-align: right;">
                    <button class="btn px-5 mt-2" type="submit" style="background:var(--LookAndFeel);color:white;">Suivant <span class="bi bi-caret-right"></span></button>
                </div>
            </div>
            <?php } ?>
        </div>
        <div class="tab-pane show <?=$this->EtudesFormPreinscription->getOngletActif()=='destination' ? 'active' : ''?>" id="destination" role="tabpanel" aria-labelledby="Destination">
            <?php if($this->Onglets['destination']){?>
            <div class="row" style="padding-top: 20px;font-size: 12px;">
                <?php if(sizeof($this->EtudesFormPreinscription->getValidator()->getErrors())>0) { ?>
                <div class="col-md-12" style="text-align: center;">
                    <ul style="margin-bottom: 15px;"> <?php foreach ($this->EtudesFormPreinscription->getValidator()->getErrors() as $champ=>$errItem) { echo '<li style="color:red;">'.$errItem.'</li>'; }?> </ul>
                </div>
                <?php } ?>
            </div>
            <div class="row" style="font-size:12px;">
                <div class="col-lg-3 col-md-4">
                    <label for="paysdestination">Pays de destination 1</label>
                    <select name="paysdestination" class="form-control" style="height: 35px;">
                        
                        <?php if($this->EtudesFormPreinscription->getPaysdestination()>0) { ?>
                            <?php foreach ($this->Pays as $key=>$value) {?>
                                <?php if($value->pay_ident==$this->EtudesFormPreinscription->getPaysdestination()) { ?>
                                    <option value="<?=$value->pay_ident?>" <?=$value->pay_ident==$this->EtudesFormPreinscription->getPaysdestination() ? 'selected':''?>><?=$value->pay_libelle?></option>
                                <?php } ?>
                            <?php } ?>
                        <?php } else { ?>
                                <option value="">Choisir</option>
                                <?php foreach ($this->Pays as $key=>$value) {?>
                                    <option value="<?=$value->pay_ident?>" <?=$value->pay_ident==$this->EtudesFormPreinscription->getPaysdestination() ? 'selected':''?>><?=$value->pay_libelle?></option>
                                <?php } ?>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-lg-3 col-md-4">
                    <label for="villedestination">Ville</label>
                    <input type="text" name="villedestination"  class="form-control border-1 bg-light px-4" placeholder="Ville" value="<?=$this->EtudesFormPreinscription->getVilledestination()?>" style="height: 35px;" required="true">
                </div>
                <div class="col-lg-6 col-md-6">
                    <label for="universitedestination">Université de préférence</label>
                    <input type="text" name="universitedestination"  class="form-control border-1 bg-light px-4" size="50" placeholder="Université" value="<?=$this->EtudesFormPreinscription->getUniversitedestination()?>" style="height: 35px;" required="true">
                </div>
                <div class="col-lg-12" style="height: 15px;">&nbsp;</div>
                <div class="col-lg-3 col-md-4">
                    <label for="paysdestination2">Pays de destination 2</label>
                    <select name="paysdestination2" class="form-control" style="height: 35px;">
                        <option value="">Choisir</option>
                        <?php foreach ($this->Pays as $key=>$value) {?>
                            <option value="<?=$value->pay_ident?>" <?=$value->pay_ident==$this->EtudesFormPreinscription->getPaysdestination2() ? 'selected':''?>><?=$value->pay_libelle?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-lg-3 col-md-4">
                    <label for="villedestination2">Ville</label>
                    <input type="text" name="villedestination2"  class="form-control border-1 bg-light px-4" placeholder="Ville" value="<?=$this->EtudesFormPreinscription->getVilledestination2()?>" style="height: 35px;">
                </div>
                <div class="col-lg-6 col-md-6">
                    <label for="universitedestination2">Université</label>
                    <input type="text" name="universitedestination2"  class="form-control border-1 bg-light px-4" size="50" placeholder="Université" value="<?=$this->EtudesFormPreinscription->getUniversitedestination2()?>" style="height: 35px;">
                </div>
                <div class="col-lg-12" style="height: 15px;">&nbsp;</div>
                <div class="col-lg-6 col-md-6">
                    <label for="niveauetude">Niveau choisit pour la préinscription</label>
                    <select name="niveauetude" class="form-control" style="height: 35px;">
                        <option value="">Choisir</option>
                        <?php foreach ($this->Niveaux as $key=>$value) {?>
                            <?php foreach ($value as $k=>$val) {?>
                                <option value="<?=$val->niv_ident?>" <?=$val->niv_ident==$this->EtudesFormPreinscription->getNiveauetude() ? 'selected':''?>><?=$val->niv_libelle?></option>
                            <?php } ?>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-lg-6 col-md-6">
                    <label for="specialiteetude">Spécialité souhaitée</label>
                    <input type="text" name="specialiteetude"  class="form-control border-1 bg-light px-4" size="50" placeholder="Spécialité" value="<?=$this->EtudesFormPreinscription->getSpecialiteetude()?>" style="height: 35px;" required="true">
                </div>
                <div class="col-lg-12" style="height: 15px;">&nbsp;</div>
                <div class="col-lg-6 col-md-6">
                    <label for="multidepots">Avez-vous une fois déposé pour ce pays ?</label>
                    <div class="row">
                        <div class="col-lg-3"><input type="radio" name="multidepots" value="oui" <?=($this->EtudesFormPreinscription->getMultidepots()=='oui' ? 'checked' : '');?>> Oui</div>
                        <div class="col-lg-3"><input type="radio" name="multidepots" value="non" <?=($this->EtudesFormPreinscription->getMultidepots()=='non' ? 'checked' : '');?>> Non</div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <label for="nbrmultidepots">combien de fois</label>
                    <input type="number" name="nbrmultidepots"  class="form-control border-1 bg-light px-4" min="0" max="9" size="1" placeholder="0" value="<?=$this->EtudesFormPreinscription->getNbrmultidepots()?>" style="height: 35px;width:100%;">
                </div>
                <div class="col-lg-12" style="height: 15px;">&nbsp;</div>
                <div class="col-lg-12 col-md-12">
                    <label for="conclusiondepots">Si vous avez une fois déposé pour ce pays, quelle était la conclusion ?</label>
                    <input type="text" name="conclusiondepots"  class="form-control border-1 bg-light px-4" placeholder="conclusion demarches" value="<?=$this->EtudesFormPreinscription->getConclusiondepots()?>" style="height: 35px;width:100%;">
                </div>
                <div class="col-lg-12" style="height: 15px;">&nbsp;</div>
                <div class="col-12" style="text-align: right;">
                    <button class="btn px-5 mt-2" type="submit" style="background:var(--LookAndFeel);color:white;">Suivant <span class="bi bi-caret-right"></span></button>
                </div>
            </div>
            <?php } ?>
        </div>
        <div class="tab-pane show <?=$this->EtudesFormPreinscription->getOngletActif()=='complements' ? 'active' : ''?>" id="complements" role="tabpanel" aria-labelledby="complements">
            <?php if($this->Onglets['complements']){?>
            <div class="row" style="padding-top: 20px;font-size: 12px;">
                <?php if(sizeof($this->EtudesFormPreinscription->getValidator()->getErrors())>0) { ?>
                <div class="col-md-12" style="text-align: center;">
                    <ul style="margin-bottom: 15px;"> <?php foreach ($this->EtudesFormPreinscription->getValidator()->getErrors() as $champ=>$errItem) { echo '<li style="color:red;">'.$errItem.'</li>'; }?> </ul>
                </div>
                <?php } ?>
            </div>
            <div class="row" style="font-size:12px;">
                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                    <label for="garant">Avez-vous un garant ?</label>
                    <table style="width: 100%;">
                        <tr>
                            <td>
                                <div class="col-lg-12"><input type="radio" name="garant" value="oui" <?=($this->EtudesFormPreinscription->getGarant()=='oui' ? 'checked' : '');?>> Oui</div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="col-lg-12"><input type="radio" name="garant" value="non" <?=($this->EtudesFormPreinscription->getGarant()=='non' ? 'checked' : '');?>> Non</div>
                            </td>
                        </tr>
                    </table>
                </div>
                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                    <label for="representant">Qui s'occupe de votre dossier ?</label>
                    <table style="width: 100%;">
                        <tr>
                            <td>
                                <div class="col-lg-12"><input type="radio" name="representant" value="moi" <?=($this->EtudesFormPreinscription->getRepresentant()=='moi' ? 'checked' : '');?> onclick="document.getElementById('representantnom').value='';document.getElementById('representantnom').disabled = true;document.getElementById('representanttel').value='';document.getElementById('representanttel').disabled = true;"> Moi même</div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="col-lg-12"><input type="radio" name="representant" value="representant" <?=($this->EtudesFormPreinscription->getRepresentant()=='representant' ? 'checked' : '');?> onclick="document.getElementById('representantnom').disabled = false;document.getElementById('representanttel').disabled = false;"> Mon représentant</div>
                            </td>
                        </tr>
                    </table>
                </div>
                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                    <label for="parenttel">N° Tèl d'un parent</label>
                    <input type="text" name="parenttel"  class="form-control border-1 bg-light px-4" placeholder="+221000000000" value="<?=$this->EtudesFormPreinscription->getParenttel()?>" style="height: 30px;">
                </div>
                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                    <label for="garant">Nom & prénom du représentant</label>
                    <input type="text" name="representantnom" id="representantnom" class="form-control border-1 bg-light px-4" placeholder="Prenom & nom" value="<?=$this->EtudesFormPreinscription->getRepresentantnom()?>" <?=($this->EtudesFormPreinscription->getRepresentant()=='moi' ? 'disabled="true"' : 'false');?> style="height: 30px;">
                </div>
                
                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">                        
                        <label for="garant">N° Tèl du représentant</label>
                        <input type="text" name="representanttel" id="representanttel"  class="form-control border-1 bg-light px-4" placeholder="+221000000000" value="<?=$this->EtudesFormPreinscription->getRepresentanttel()?>" <?=($this->EtudesFormPreinscription->getRepresentant()=='moi' ? 'disabled="true"' : '');?> style="height: 30px;">
                </div>
                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                    <label for="enquetebs">Comment vous nous avez connu ?</label>
                    <select name="enquetebs" class="form-control" style="height: 35px;">
                        <option value="">Choisir</option>
                        <option value="amis" <?=$this->EtudesFormPreinscription->getEnquetebs()=='amis' ? 'selected':''?>>Par un ami</option>
                        <option value="reseaux" <?=$this->EtudesFormPreinscription->getEnquetebs()=='reseaux' ? 'selected':''?>>Via les réseaux sociaux</option>
                        <option value="sites" <?=$this->EtudesFormPreinscription->getEnquetebs()=='sites' ? 'selected':''?>>Via site internet</option>
                        <option value="partenaires" <?=$this->EtudesFormPreinscription->getEnquetebs()=='partenaires' ? 'selected':''?>>Par un partenaire de Boubane Services</option>
                        <option value="autres" <?=$this->EtudesFormPreinscription->getEnquetebs()=='autres' ? 'selected':''?>>Autres</option>
                    </select> 
                </div>
                <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12 mt-2">
                    <label for="connugracea">Donnez plus de détails (Nom, Prénom, Partenaire...)</label>
                    <input type="text" name="connugracea"  class="form-control border-1 bg-light px-4" placeholder="saisir le nom" value="<?=$this->EtudesFormPreinscription->getConnugracea()?>" style="height: 35px;width:100%;">
                </div>
                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                    <label for="dejasouscripteur">Avez-vous déja un dossier chez nous ?</label>
                    <table style="width: 100%;">
                        <tr>
                            <td>
                                <div class="col-lg-3"><input type="radio" name="dejasouscripteur" value="oui" <?=($this->EtudesFormPreinscription->getDejasouscripteur()=='oui' ? 'checked' : '');?>> Oui</div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="col-lg-3"><input type="radio" name="dejasouscripteur" value="non" <?=($this->EtudesFormPreinscription->getDejasouscripteur()=='non' ? 'checked' : '');?>> Non</div>                            
                            </td>
                        </tr>
                    </table>
                </div>
                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                    <label for="souscripteurannee">Si oui, quelle année ?</label>
                    <select name="souscripteurannee" class="form-control" style="height: 35px;">
                        <option value="">Choisir</option>
                        <?php for ($i=1990; $i<=2024; $i++) {?>
                            <option value="<?=$i?>" <?=$i==$this->EtudesFormPreinscription->getSouscripteurannee() ? 'selected':''?>><?=$i?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                    <label for="souscripteurpays">Si oui, pour quel pays ?</label>
                    <select name="souscripteurpays" class="form-control" style="height: 35px;">
                        <option value="">Choisir</option>
                        <?php foreach ($this->Pays as $key=>$value) {?>
                            <option value="<?=$value->pay_ident?>" <?=$value->pay_ident==$this->EtudesFormPreinscription->getSouscripteurpays() ? 'selected':''?>><?=$value->pay_libelle?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 mt-2">
                    <label for="besoinorientation">Avez-vous besoin d'une orientation ?</label>
                    <div class="row">
                        <div class="col-lg-3"><input type="radio" name="besoinorientation" value="oui" <?=($this->EtudesFormPreinscription->getBesoinorientation()=='oui' ? 'checked' : '');?>> Oui</div>
                        <div class="col-lg-3"><input type="radio" name="besoinorientation" value="non" <?=($this->EtudesFormPreinscription->getBesoinorientation()=='non' ? 'checked' : '');?>> Non</div>
                    </div>
                </div>
                <div class="col-lg-8 col-md-8 col-sm-6 col-xs-12 mt-2">
                    <label for="canalprefere">Si oui, quel canal préférez-vous ?</label>
                    <div class="row">
                        <div class="col-lg-3"><input type="radio" name="canalprefere" value="presentiel" <?=($this->EtudesFormPreinscription->getCanalprefere()=='presentiel' ? 'checked' : '');?>> Présentiel</div>
                        <div class="col-lg-3"><input type="radio" name="canalprefere" value="telephone" <?=($this->EtudesFormPreinscription->getCanalprefere()=='telephone' ? 'checked' : '');?>> Téléphonique</div>
                        <div class="col-lg-3"><input type="radio" name="canalprefere" value="whatsapp" <?=($this->EtudesFormPreinscription->getCanalprefere()=='whatsapp' ? 'checked' : '');?>> Whatsapp</div>
                        <div class="col-lg-3"><input type="radio" name="canalprefere" value="visio" <?=($this->EtudesFormPreinscription->getCanalprefere()=='visio' ? 'checked' : '');?>> Visioconférence</div>
                    </div>
                </div>
                <div class="col-lg-12" style="height: 15px;">&nbsp;</div>
                <div class="col-12">
                    <label for="commentaires">Informations complémentaires</label>
                    <textarea name="commentaires" rows="5" style="width: 100%;"><?=$this->EtudesFormPreinscription->getCommentaires()?></textarea>
                </div>
                <div class="col-lg-12" style="height: 15px;">&nbsp;</div>
                <div class="col-12" style="text-align: right;">
                    <button class="btn px-5 mt-2" type="submit" style="background:var(--LookAndFeel);color:white;">Suivant <span class="bi bi-caret-right"></span></button>
                </div>
            </div>
            <?php } ?>
        </div>
        <div class="tab-pane show <?=$this->EtudesFormPreinscription->getOngletActif()=='attachements' ? 'active' : ''?>" id="attachements" role="tabpanel" aria-labelledby="attachements">
            <?php if($this->Onglets['attachements']){?>
            <div class="row" style="padding-top: 20px;font-size: 12px;">
                <?php if(sizeof($this->EtudesFormPreinscription->getValidator()->getErrors())>0) { ?>
                <div class="col-md-12" style="text-align: center;">
                    <ul style="margin-bottom: 15px;"> <?php foreach ($this->EtudesFormPreinscription->getValidator()->getErrors() as $champ=>$errItem) { echo '<li style="color:red;">'.$errItem.'</li>'; }?> </ul>
                </div>
                <?php } ?>
            </div>
            <div class="row" style="font-size:12px;">
                <div class="col-lg-6">
                    <label for="commentaires">Si vous avez des fichiers à partager, veuillez les attacher (jpg, png, jpeg, pdf)</label>
                    <input type="file"  id="fileToUpload" name="fileToUpload[]" class="file" data-show-preview="false" accept=".jpg,.jpeg,.png,.pdf" multiple>
                </div>
                <div class="col-lg-6" style="text-align: right;">
                    <button class="btn px-5 mt-2" type="submit" style="background:var(--LookAndFeel);color:white;">Valider <span class="bi bi-caret-right"></span></button>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
</form>