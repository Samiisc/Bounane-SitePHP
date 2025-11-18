<!-- About Start -->
<div class="container-xxl py-5" style="padding-top: 5px !important;margin-top: 40px;">
    <div class="container">
        <div class="row g-5 align-items-start">
            
            <?php if (sizeof($this->viewMsg)>0){ ?>
                <div class="col-lg-12 col-md-12 col-sm-12 col-md-12">
                    <div class="alert alert-<?=$this->viewMsg['level']?> alert-dismissible fade show" role="alert">
                        <?php if ($this->viewMsg['level']=='info'){ ?> <strong><span class="fa fa-info-circle"></span> Information : </strong> <?php } ?>
                        <?php if ($this->viewMsg['level']=='warning'){ ?> <strong><span class="fa fa-warning"></span> Attention : </strong> <?php } ?>
                        <?php if ($this->viewMsg['level']=='success'){ ?> <strong><span class="fa fa-check-circle"></span> Succès : </strong> <?php } ?>
                        <?php if ($this->viewMsg['level']=='error'){ ?> <strong><span class="fa fa-stop-circle"></span> Erreur : </strong> <?php } ?>
                        <?=$this->viewMsg['message']?>
                    </div>
                </div>
            <?php } ?>
            
            <?php if (sizeof($this->Annonce)>0 && sizeof($this->viewMsg)==0){ ?>
                <div class="col-lg-12 col-md-12 col-sm-12 col-md-12">
                    <div class="alert alert-info alert-dismissible fade show" role="alert">
                        <strong><span class="fa fa-info-circle"></span> Information : </strong> 
                        Pour contacter l'annonceur, vous devez renseigner votre numéro de téléphone et indiquer votre date de préférence pour la visite, nous vous contacterons dès que votre demande sera recue.                    
                    </div>
                </div>
            <?php } ?>
            
            <div class="col-lg-3 col-md-3 col-sm-3 col-md-12" style="vertical-align: top;margin-top:15px;">
                <?php if (sizeof($this->Annonce)>0){ ?>
                    
                    <div class="property-item rounded overflow-hidden">
                        <div class="position-relative overflow-hidden">
                            <a href="<?=$app->getLink('immobiliers','details-annonce',array('RParam'=>array($this->Annonce[0]->ann_ident)))?>">
                                <img class="img-fluid" src="<?=((!empty($this->Annonce[0]->ann_image) && file_exists($app->InputConfigs()->get('directories')['uploads'].'MEM'.$this->Annonce[0]->ann_member.'/'.$this->Annonce[0]->ann_image)) ? '../../'.$app->InputConfigs()->get('directories')['uploads'].'MEM'.$this->Annonce[0]->ann_member.'/'.$this->Annonce[0]->ann_image : $app->getImage($this->Annonce[0]->typ_image))?>" alt="" style="max-height: 200px;">
                            </a>
                            <div class="bg-white rounded-top position-absolute start-0 bottom-0 mx-4 pt-1 px-3" style="color:var(--LookAndFeel);">
                                <?=$this->Annonce[0]->typ_libelle?>
                            </div>
                        </div>
                        <div class="p-4 pb-0 align-items-end" style="border: 1px solid #f7dbcd;border-top:none;font-size: 10pt !important;min-height: 160px;">
                            <h6 class="mb-3" style="color:var(--LookAndFeel);">
                                <?=$this->Annonce[0]->ann_montant_max?> FCFA
                            </h6>
                            <a class="d-block h5 mb-2" href="<?=$app->getLink('immobiliers','details-annonce',array('RParam'=>array($this->Annonce[0]->ann_ident)))?>" style="font-size: 12pt !important;">
                                <?=$this->Annonce[0]->ann_libelle?>
                            </a>
                            <p style="font-size: 10pt !important;line-height: 20px;">
                                <i class="fa fa-map-marker-alt me-2" style="color:var(--LookAndFeel);"></i>
                                <a href="<?=$app->getLink('immobiliers','resultas-recherches',array('RParam'=>array('regionId'=>$this->Annonce[0]->ann_region)))?>"><?=$this->Annonce[0]->reg_libelle?></a> - 
                                <a href="<?=$app->getLink('immobiliers','resultas-recherches',array('RParam'=>array('villeId'=>$this->Annonce[0]->ann_ville)))?>"><?=$this->Annonce[0]->vil_libelle?></a> - 
                                <a href="<?=$app->getLink('immobiliers','resultas-recherches',array('RParam'=>array('quartierId'=>$this->Annonce[0]->ann_quartier)))?>"><?=$this->Annonce[0]->qua_libelle?></a>
                            </p>
                        </div>
                        <div class="d-flex" style="background: #f7dbcd;border-top:1px solid var(--LookAndFeel);padding-left:5px;padding-right:5px;">
                            <small class="flex-fill text-center py-2" style="margin-right: 5px;"> 
                                <a href="tel:+<?=$this->FContacts->Mobile?>" class="btn btn-default btn-outline-light"  id="telAnnonceur<?=$this->Annonce[0]->ann_region==0 ? '_' : ''?>" style="border:1px solid var(--LookAndFeel);text-align: center;height: 25px;padding-top:0px;width: 100%;" data-bs-toggle="tooltip" data-bs-placement="top" title="Appeler l'annonceur"> 
                                    <i class="bi bi-telephone-forward fw-normal" style="color:var(--LookAndFeel);"></i> 
                                </a> 
                            </small>
                            <small class="flex-fill text-center py-2" style="margin-right: 5px;"> 
                                <a href="skype:<?=$this->FContacts->Skype?>?chat&amp;topic=<?=$app->getLink('immobiliers','details-annonce',array('RParam'=>array($this->Annonce[0]->ann_ident)));?>" class="btn btn-default btn-outline-light"  id="" style="border:1px solid var(--LookAndFeel);text-align: center;height: 25px;padding-top:0px;width: 100%;" data-bs-toggle="tooltip" data-contact-id="<?=$this->FContacts->Skype?>" data-bs-placement="top" title="Contact via Skype"> 
                                    <i class="bi bi-skype fw-normal" style="color:var(--LookAndFeel);"></i> 
                                </a> 
                            </small>
                            <small class="flex-fill text-center py-2"> 
                                <a href="<?=$app->getLink('immobiliers','envoyer-message-whatsapp',array('PParam'=>array($this->Annonce[0]->ann_ident)));?>" class="btn btn-default btn-outline-light" style="border:1px solid var(--LookAndFeel);text-align: center;height: 25px;padding-top:0px;width: 100%;" data-bs-toggle="tooltip" data-bs-placement="top" title="Discuter via whatsapp"> 
                                    <i class="bi bi-whatsapp fw-normal" style="color:var(--LookAndFeel);"></i> 
                                </a> 
                            </small>
                        </div>
                    </div>
                    
                <?php } ?>
                
                <a class="btn py-3 px-5 mt-3" href="https://wa.me/<?=$this->FContacts->Whatsapp?>?text=test" target="_blank" style="background:var(--LookAndFeel);color:white;width: 100%;">
                    <span class="bi bi-whatsapp"> Whatsapp direct</span>
                </a>
                
            </div>
            
            <div class="col-lg-9 col-md-9 col-sm-9 col-xs-12" style="margin-top: 15px;">
                <div class="row">
                    
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" style="border:0px solid #000;">
                        <div style="border-top: 1px solid var(--LookAndFeel);border-bottom: 1px solid var(--LookAndFeel);height: 40px; line-height: 40px;text-align: center;color:var(--LookAndFeel);bottom:0;">
                            <span class="bi bi-envelope-at-fill"> Contacter l'annonceur</span>
                        </div>
                        
                        <form method="post">
                            <input type="hidden" name="formName" value="UserMessages"/>
                            <input type="hidden" name="formId" value="2"/>
                            <div class="row" style="padding-top:32px;min-height: 365px;">
                                <?php if(sizeof($this->UserMessages->getValidator()->getErrors())>0 && $this->UserMessages->getFormId()==2) { ?>
                                    <div class="col-md-12" style="text-align: center;">
                                        <ul style="margin-bottom: 15px;"> <?php foreach ($this->UserMessages->getValidator()->getErrors() as $champ=>$errItem) { echo '<li style="color:red;">'.$errItem.'</li>'; }?> </ul>
                                    </div>
                                <?php } ?>
                                
                                <fieldset style="width: 100%;margin-bottom: 10px;">
                                    <legend>Pour une visite</legend>
                                    <div class="row" style="width:100%;padding:5px;padding-top:0px;">
                                        <label for="dateRV">Date & Heure</label>
                                        <div class="col-lg-6 col-md-6 col-sm-6">
                                            <input type="date" name="dateRV" value="<?=!empty($this->UserMessages->getMeu_dateRV()) ? $this->UserMessages->getMeu_dateRV() : ''?>" class="form-control"/>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-6">
                                            <input type="time" name="heureRV" value="<?=!empty($this->UserMessages->getMeu_heureRV()) ? $this->UserMessages->getMeu_heureRV() : ''?>" class="form-control" style="max-width: 90px;"/>
                                        </div>
                                    </div>
                                </fieldset>
                                
                                <fieldset>
                                    <legend>Pour plus d'information</legend>
                                    <div class="row" style="width:100%;padding:5px;padding-top:0px;">
                                        <div class="col-lg-6 col-md-6" style="padding: 5px;">
                                            <input type="checkbox" name="infoPhoto" value="1" <?=$this->UserMessages->getMeu_infoPhoto()>0 ? 'checked' : ''?>/> Plus de photos
                                        </div>
                                        <div class="col-lg-6 col-md-6" style="padding: 5px;">
                                            <input type="checkbox" name="infoTexte" value="1" <?=$this->UserMessages->getMeu_infoTexte()>0 ? 'checked' : ''?>/> Plus de détails
                                        </div>
                                        <div class="col-lg-12 col-md-12" style="padding: 5px;">
                                            <input type="tel" name="telephoneExp"  value="<?=!empty($this->UserMessages->getMeu_telephoneExp()) ? $this->UserMessages->getMeu_telephoneExp() : ''?>" class="form-control" placeholder="221779673328" />
                                        </div>
                                        <div class="col-lg-12 col-md-12" style="padding: 5px;">
                                            <input type="email" name="email"  value="<?=(!empty($this->UserMessages->getEmail()) && $this->UserMessages->getFormId()==2) ? $this->UserMessages->getEmail() : ''?>" class="form-control" placeholder="Votre adresse email">
                                        </div>
                                    </div>
                                </fieldset>
                                
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <input type="submit" class="btn py-2 px-5 mt-3 w-100"  style="background:var(--LookAndFeel);color:white;float: right;"/>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" style="border:0px solid #000;">
                        <div style="border-top: 1px solid var(--LookAndFeel);border-bottom: 1px solid var(--LookAndFeel);height: 40px; line-height: 40px;text-align: center;color:var(--LookAndFeel)">
                            <span class="bi bi-send-plus-fill"> Envoyer l'annonce à un ami </span>
                        </div>
                        <form method="post">
                            <input type="hidden" name="formName" value="UserMessages"/>
                            <input type="hidden" name="formId" value="3"/>
                            <div class="row g-3" style="padding-top:35px;min-height: 380px;">
                                <?php if(sizeof($this->UserMessages->getValidator()->getErrors())>0 && $this->UserMessages->getFormId()==3) { ?>
                                    <div class="col-md-12" style="text-align: center;">
                                        <ul style="margin-bottom: 15px;"> <?php foreach ($this->UserMessages->getValidator()->getErrors() as $champ=>$errItem) { echo '<li style="color:red;">'.$errItem.'</li>'; }?> </ul>
                                    </div>
                                <?php } ?>
                                <fieldset>
                                    <legend>Expéditeur</legend>
                                    <div class="col-lg-6 col-md-6" style="padding: 5px;">
                                        <input type="text" name="prenom" value="<?=!empty($this->UserMessages->getMea_prenomExp()) ? $this->UserMessages->getMea_prenomExp() : ''?>" class="form-control" placeholder="Votre prénom" required="true">
                                    </div>
                                    <div class="col-lg-6 col-md-6" style="padding: 5px;">
                                        <input type="text" name="nom" value="<?=!empty($this->UserMessages->getMea_nomExp()) ? $this->UserMessages->getMea_nomExp() : ''?>" class="form-control" placeholder="Votre nom" required="true">
                                    </div>
                                    <div class="col-lg-12 col-md-12" style="padding: 5px;">
                                        <input type="email" name="email" value="<?=(!empty($this->UserMessages->getEmail()) && $this->UserMessages->getFormId()==3) ? $this->UserMessages->getEmail() : ''?>" class="form-control" placeholder="Votre adresse email" required="true">
                                    </div>
                                </fieldset>
                                <fieldset>
                                    <legend>Destinataire</legend>
                                    <div class="col-md-12" style="padding: 5px;">
                                        <input type="email" name="emailDest" value="<?=!empty($this->UserMessages->getMea_emailDest()) ? $this->UserMessages->getMea_emailDest() : ''?>"  class="form-control" placeholder="Adresse email destinataire" required="true">
                                    </div>
                                </fieldset>

                                
                            </div>
                            <div class="row">
                            <div class="col-12">
                                    <button class="btn py-2 px-5 mt-3 w-100"  style="background:var(--LookAndFeel);color:white;float: right;">Envoyez</button>
                                </div>
                            </div>
                        </form>
                    </div>
                    
                </div>
            </div>
            
            
            
        </div>
    </div>
</div>
