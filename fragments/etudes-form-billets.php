<form method="post" id="EtudesFormBillet" enctype="multipart/form-data"  onsubmit="javascript:return controlAntispam();">
    <input type="hidden" name="formName" value="EtudesFormBillet"/>
    <div class="row g-3">
        
        <?php if(!isset($this->EtudesFormBillet->getValidator()->getErrors()['Erreur'])) { ?>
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
                                <button class="btn" type="button" onclick="javascript:document.getElementById('filtre').value=1;document.getElementById('EtudesFormBillet').submit();" style="background:var(--LookAndFeel);color:white;width: 100%;height: 35px;">Vérifier</button>
                            </div>
                            <div class="col-lg-2 col-md-2">
                                <button class="btn" type="button" onclick="javascript:window.location.assign('<?=$app->getLink('etudes','achat-billet-avion')?>');" style="background:var(--LookAndFeel);color:white;width: 100%;height: 35px;">Réinitialiser</button>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
        <?php } ?>
        
        <?php if(sizeof($this->EtudesFormBillet->getValidator()->getErrors())>0) { ?>
        <div class="col-md-12" style="text-align: left;">
            <ul style="margin-bottom: 15px;"> <?php foreach ($this->EtudesFormBillet->getValidator()->getErrors() as $champ=>$errItem) { echo '<li style="color:red;"><span class="bi bi-play-fill"></span>'.$errItem.'</li>'; }?> </ul>
        </div>
        <?php } ?>
        <?php if(!in_array('titre',$this->exFields)) { ?>
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <label for="titre">Titre</label>
            <select name="titre" class="form-control chosen-select">
                <option value="">Votre genre</option>
                <option value="homme" <?=('homme'==$this->EtudesFormBillet->getTitre() ? 'selected':'')?>>Homme</option>
                <option value="femme" <?=('femme'==$this->EtudesFormBillet->getTitre() ? 'selected':'')?>>Femme</option>
            </select>
        </div>
        <?php } ?>
        <?php if(!in_array('prenom',$this->exFields)) { ?>
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <label for="prenom">Prenom (officiel)</label>
            <input type="text" name="prenom" class="form-control border-1 bg-light px-4" size="30" placeholder="Prénom" value="<?=$this->EtudesFormBillet->getPrenom();?>" required="true">
        </div>
        <?php } ?>
        <?php if(!in_array('nom',$this->exFields)) { ?>
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <label for="nom">Nom (officiel)</label>
            <input type="text" name="nom" class="form-control border-1 bg-light px-4" placeholder="Nom" value="<?=$this->EtudesFormBillet->getNom();?>" required="true">
        </div>
        <?php } ?>
        <?php if(!in_array('telephone',$this->exFields)) { ?>
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <label for="telephone">Téléphone</label>
            <input type="tel" name="telephone"  class="form-control border-1 bg-light px-4" placeholder="0" value="<?=$this->EtudesFormBillet->getTelephone();?>"/>
        </div>
        <?php } ?>
        <?php if(!in_array('email',$this->exFields)) { ?>
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <label for="email">Adresse Email</label>
            <input type="email" name="email"  class="form-control border-1 bg-light px-4" placeholder="mon-email@test.com" value="<?=$this->EtudesFormBillet->getEmail();?>" required="true"/>
        </div>
        <?php } ?>
        <?php if(!in_array('email2',$this->exFields)) { ?>
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <label for="email2">Confirmer l'Email</label>
            <input type="email" name="email2"  class="form-control border-1 bg-light px-4" placeholder="mon-email@test.com" value="<?=$this->EtudesFormBillet->getEmail2();?>" required="true"/>
        </div>
        <?php } ?>
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <label for="motif">Pays de destination</label>
            <select name="pays" class="form-control chosen-select">
                <option value="">Choisir</option>
                <?php foreach ($this->Pays as $key=>$value) {?>
                    <option value="<?=$value->pay_ident?>" <?=$value->pay_ident==$this->EtudesFormBillet->getPays() ? 'selected':''?>><?=$value->pay_libelle?></option>
                <?php } ?>
            </select>
        </div>
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <label for="compagnies">Compagnie aérienne</label>
            <select name="compagnies" class="form-control chosen-select">
                <option value="">Choisir</option>
                <?php foreach ($this->Compagnies as $key=>$value) {?>
                    <option value="<?=$value->voc_ident?>" <?=($value->voc_ident==$this->EtudesFormBillet->getCompagnies() ? 'selected' : '')?>><?=$value->voc_libelle?></option>
                <?php } ?>
            </select>
        </div>
        <div class="col-lg-4 col-md-2 col-sm-6 col-xs-12">
            <label for="ville">Ville de destination</label>
            <input type="text" name="ville" class="form-control border-1 bg-light px-4" placeholder="ville de destination" value="<?=$this->EtudesFormBillet->getVille();?>" required="true">
        </div>
        
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <label for="typebillet">Type de billet</label>
            <table style="line-height: 10px;width:100%;">
                <tr>
                    <td><input type="radio" name="typevoyage" id="typebilletOn"  value="aller" <?=($this->EtudesFormBillet->getTypevoyage()=='aller' ? 'checked' : '');?> style="height: 25px;"></td>
                    <td>Aller simple</td>
                    <td><input type="radio" name="typevoyage" id="typebilletOff" value="aller-retour" <?=($this->EtudesFormBillet->getTypevoyage()=='aller-retour' ? 'checked' : '');?> style="height: 25px;"></td>
                    <td>Aller-Retour</td>
                </tr>
            </table>
        </div>
        
        <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
            <label for="datevoyage">Date de départ</label>
            <input type="date" name="datevoyage" id="datevoyage"  class="form-control border-1 bg-light px-4" value="<?=$this->EtudesFormBillet->getDatevoyage();?>"  required="true">
        </div>
        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
            <label for="dateretour">Date de retour</label>
            <input type="date" name="dateretour" id="dateretour" class="form-control border-1 bg-light px-4" value="<?=$this->EtudesFormBillet->getDateretour();?>"  required="true">
        </div>
        
        <div class="col-md-12 col-sm-12 col-xs-12" style="height: 10px;line-height: 10px;margin-top: 5px;">&nbsp;</div>
        <div class="col-lg-3 col-md-3 col-sm-6">
            <label for="assurance">Assurance voyage</label>
            <div style="display: inline-block"><input type="radio" name="assurance"  value="oui" <?=($this->EtudesFormBillet->getAssurance()=='oui' ? 'checked' : '');?>></div>
            <div style="display: inline-block;padding-left: 5px;"> J'en ai</div><br/>
            <div style="display: inline-block"><input type="radio" name="assurance"  value="non" <?=($this->EtudesFormBillet->getAssurance()=='non' ? 'checked' : '');?>></div> 
            <div style="display: inline-block;padding-left: 5px;"> J'en ai pas</div>
        </div>
        <div class="col-lg-3 col-md-3 col-sm-6">
            <label for="visitemedicale">Visite médicale</label>
            <div style="display: inline-block"><input type="radio" name="visitemedicale"  value="oui" <?=($this->EtudesFormBillet->getVisitemedicale()=='oui' ? 'checked' : '');?>></div> 
            <div style="display: inline-block;padding-left: 5px;"> J'en ai fais</div><br/>
            <div style="display: inline-block"><input type="radio" name="visitemedicale"  value="non" <?=($this->EtudesFormBillet->getVisitemedicale()=='non' ? 'checked' : '');?>></div> 
            <div style="display: inline-block;padding-left: 5px;"> J'en ai pas fais</div>
        </div>
        <div class="col-lg-3 col-md-3 col-sm-6">
            <label for="dateretour">Options du voyage</label>
            <div style="display: inline-block"><input type="radio" name="escale"  value="1" <?=($this->EtudesFormBillet->getEscale()==1 ? 'checked' : '');?>></div> 
            <div style="display: inline-block;padding-left: 5px;"> Avec escale</div><br/>
            <div style="display: inline-block"><input type="radio" name="escale"  value="0" <?=($this->EtudesFormBillet->getEscale()==0 ? 'checked' : '');?>></div> 
            <div style="display: inline-block;padding-left: 5px;"> Vol direct</div>
        </div>
        <div class="col-lg-3 col-md-3 col-sm-6">
            <label for="dateretour">Accueil sur place</label>
            <div style="display: inline-block"><input type="radio" name="accueil" value="0" <?=($this->EtudesFormBillet->getAccueil()==0 ? 'checked' : '');?>></div> 
            <div style="display: inline-block;padding-left: 5px;"> J'ai quelqu'un</div><br/>
            <div style="display: inline-block"><input type="radio" name="accueil" value="1" <?=($this->EtudesFormBillet->getAccueil()==1 ? 'checked' : '');?>></div> 
            <div style="display: inline-block;padding-left: 5px;"> Je n'ai personne</div>
        </div>

        <div class="col-lg-12 col-md-12">
            <label for="commentaire">Informations complémentaires</label>
            <div class="row">
                <textarea name="commentaire" rows="5" class="border-1" style="height: 100px;"><?=$this->EtudesFormBillet->getCommentaire();?></textarea>
            </div>
        </div>
        
        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
            <label for="fichiers">Attachez la copie de votre passport et de votre visa</label>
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
                Aprés réception de votre demande, <a href="<?//=$app->base()?>">BOUBANE-Services</a> procédera à l'étude et vous contactera sous 24h 
                pour vous demander plus d'information si nécessaire ou le cas échéant vous informer de l'ouvertude de votre dossier.
            </p>
        </div-->
        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" style="text-align: right;padding-top: 20px;">
            <input type="hidden" name="antispam" id="antispam" readonly="true"/>
            <button class="btn px-5 mt-2" type="submit" style="background:var(--LookAndFeel);color:white;">Envoyer la demande</button>
        </div>
    </div>
</form>