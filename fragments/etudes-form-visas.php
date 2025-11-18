<form method="post" id="EtudesFormVisa" enctype="multipart/form-data" onsubmit="javascript:return controlAntispam();">
    <input type="hidden" name="formName" value="EtudesFormVisa"/>
    <div class="row g-3">
        
        <?php if(!isset($this->EtudesFormVisa->getValidator()->getErrors()['Erreur'])) { ?>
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
                                <button class="btn" type="button" onclick="javascript:document.getElementById('filtre').value=1;document.getElementById('EtudesFormVisa').submit();" style="background:var(--LookAndFeel);color:white;width: 100%;height: 35px;">Vérifier</button>
                            </div>
                            <div class="col-lg-2 col-md-2">
                                <button class="btn" type="button" onclick="javascript:window.location.assign('<?=$app->getLink('etudes','demande-de-visa')?>');" style="background:var(--LookAndFeel);color:white;width: 100%;height: 35px;">Réinitialiser</button>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
        <?php } ?>
        
        <?php if(sizeof($this->EtudesFormVisa->getValidator()->getErrors())>0) { ?>
        <div class="col-md-12" style="text-align: left;">
            <ul style="margin-bottom: 15px;"> <?php foreach ($this->EtudesFormVisa->getValidator()->getErrors() as $champ=>$errItem) { echo '<li style="color:red;"><span class="bi bi-play-fill"></span>'.$errItem.'</li>'; }?> </ul>
        </div>
        <?php } ?>
        
        <?php if(!in_array('titre',$this->exFields)) { ?>
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <label for="titre">Titre</label>
            <select name="titre" class="form-control chosen-select">
                <option value="">Votre genre</option>
                <option value="homme" <?=('homme'==$this->EtudesFormVisa->getTitre() ? 'selected':'')?>>Homme</option>
                <option value="femme" <?=('femme'==$this->EtudesFormVisa->getTitre() ? 'selected':'')?>>Femme</option>
            </select>
        </div>
        <?php } ?>
        
        <?php if(!in_array('prenom',$this->exFields)) { ?>
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <label for="prenom">Prénom (officiel)</label>
            <input type="text" name="prenom" class="form-control border-1 bg-light px-4" size="30" placeholder="Prénom" value="<?=$this->EtudesFormVisa->getPrenom();?>"  required="true">
        </div>
        <?php } ?>
        
        <?php if(!in_array('nom',$this->exFields)) { ?>
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
            <label for="nom">Nom (officiel)</label>
            <input type="text" name="nom" class="form-control border-1 bg-light px-4" placeholder="Nom" value="<?=$this->EtudesFormVisa->getNom();?>"  required="true">
        </div>
        <?php } ?>
        
        <?php if(!in_array('telephone',$this->exFields)) { ?>
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <label for="telephone">Téléphone</label>
            <input type="tel" name="telephone"  class="form-control border-1 bg-light px-4" placeholder="0" value="<?=$this->EtudesFormVisa->getTelephone();?>" />
        </div>
        <?php } ?>
        
        <?php if(!in_array('email',$this->exFields)) { ?>
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <label for="email">Adresse Email</label>
            <input type="email" name="email"  class="form-control border-1 bg-light px-4" placeholder="mon-email@test.com" value="<?=$this->EtudesFormVisa->getEmail();?>"  required="true"/>
        </div>
        <?php } ?>
        
        <?php if(!in_array('email2',$this->exFields)) { ?>
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <label for="email2">Confirmer l'Email</label>
            <input type="email" name="email2"  class="form-control border-1 bg-light px-4" placeholder="mon-email@test.com" value="<?=$this->EtudesFormVisa->getEmail2();?>"  required="true"/>
        </div>
        <?php } ?>
        
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <label for="motif">Pays de destination</label>
            <select name="pays" class="form-control chosen-select">
                <option value="">Choisir</option>
                <?php foreach ($this->Pays as $key=>$value) {?>
                    <option value="<?=$value->pay_ident?>" <?=$value->pay_ident==$this->EtudesFormVisa->getPays() ? 'selected':''?>><?=$value->pay_libelle?></option>
                <?php } ?>
            </select>
        </div>
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <label for="ville">Ville de destination</label>
            <input type="text" name="ville" class="form-control border-1 bg-light px-4" placeholder="ville de destination" value="<?=$this->EtudesFormVisa->getVille();?>"  required="true">
        </div>
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <label for="universite">Université de destination</label>
            <input type="text" name="universite" size="70" class="form-control border-1 bg-light px-4" placeholder="Université" value="<?=$this->EtudesFormVisa->getUniversite();?>"  required="true">
        </div>
        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
            <table style="line-height: 10px;">
                <tr>
                    <td colspan="2"><label style="color:var(--LookAndFeel);">Avez-vous un prise en charge ?</label></td>
                </tr>
                <tr>
                    <td><input type="radio" name="priseencharge"  value="1" <?=($this->EtudesFormVisa->getPriseencharge()==1 ? 'checked' : '');?> style="height: 20px;"></td>
                    <td>Oui</td>
                </tr>
                <tr>
                    <td><input type="radio" name="priseencharge"  value="0" <?=($this->EtudesFormVisa->getPriseencharge()==0 ? 'checked' : '');?> style="height: 20px;"></td>
                    <td>Non</td>
                </tr>
            </table>  
        </div>
        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
            <table style="line-height: 10px;">
                <tr>
                    <td colspan="2"><label style="color:var(--LookAndFeel);">Avez-vous un logement ?</label></td>
                </tr>
                <tr>
                    <td><input type="radio" name="logement" value="1" <?=($this->EtudesFormVisa->getLogement()==1 ? 'checked' : '');?> style="height: 20px;"></td>
                    <td>&nbsp;Oui</td>
                </tr>
                <tr>
                    <td><input type="radio" name="logement" value="0" <?=($this->EtudesFormVisa->getLogement()==0 ? 'checked' : '');?> style="height: 20px;"></td>
                    <td>&nbsp;Non</td>
                </tr>
            </table>                                                                         
        </div>
        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
            <table style="line-height: 10px;">
                <tr>
                    <td colspan="2"><label style="color:var(--LookAndFeel);">Avez-vous un passeport ?</label></td>
                </tr>
                <tr>
                    <td><input type="radio" name="passeport" value="1" <?=($this->EtudesFormVisa->getPasseport()==1 ? 'checked' : '');?> style="height: 25px;"></td>
                    <td>&nbsp;Oui</td>
                </tr>
                <tr>
                    <td><input type="radio" name="passeport" value="0" <?=($this->EtudesFormVisa->getPasseport()==0 ? 'checked' : '');?> style="height: 22px;"></td>
                    <td>&nbsp;Non</td>
                </tr>
            </table>                                                                         
        </div>

        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
            <label for="expirationpasseport">Expiration du passeport</label>
            <input type="date" name="expirationpasseport"  class="form-control border-1 bg-light px-4" value="<?=$this->EtudesFormVisa->getExpirationpasseport();?>" style="height: 40px;">
        </div>

        <div class="col-lg-12 col-md-12">
            <label for="commentaire">Informations complémentaires</label>
            <div class="row">
                <textarea name="commentaire" rows="5" class="border-1" style="width: 100%;"><?=$this->EtudesFormVisa->getCommentaire();?></textarea>
            </div>
        </div>

        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="height: 10px;line-height: 10px;margin-top: 5px;">&nbsp;</div>
        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
            <label for="fichiers">Attachez la copie de l'attestation d'admission et du passeport ou carte d'identité</label>
            <input type="file"  id="fileToUpload" name="fileToUpload[]" class="file" data-show-preview="false" accept=".jpg,.jpeg,.png,.pdf" multiple>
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