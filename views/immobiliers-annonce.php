<!-- Search Start -->
<div class="container-fluid booking mt-5 pb-5" id="searchBar" style="padding-bottom: 0px !important;">
    <div class="container pb-5" style="padding-bottom: 0px !important;">
          <?php include ($app->includeFile('immobiliers-search')); ?>  
    </div>
</div>
<!-- Search End -->

<div class="container-xxl py-5" style="padding-bottom: 0px !important;">
    <div class="container" style="padding-left: 0px; padding-right: 0px;">
        <input type="hidden" value="bsrv-k-immo" id="favoriteName"/>
        <input type="hidden" value="<?=$this->Annonce->ann_ident?>" id="favoriteValue"/>
        <!-- SECTION -->
        <div class="section">
            <!-- container -->
            <div class="container" style="padding: 0px !important;">
                <!-- row -->
                <div class="row">
                    
                    <!-- Product thumb imgs -->
                    <div class="col-md-2  col-md-pull-5">
                        <div id="product-imgs">
                            <?php if(sizeof($this->Annonce->ann_vignettes)>0){?>
                                <?php foreach($this->Annonce->ann_vignettes as $key=>$value){?>
                                    <?php if((isset($value['bib_vignette']) && $value['bib_vignette']) || (isset($value['bib_main']) && $value['bib_main'])){?>
                                        <div class="product-preview">
                                            <img src="<?=(!empty($value['bib_nom_objet']) && file_exists($app->InputConfigs()->get('directories')['uploads'].'MEM'.$this->Annonce->ann_member.'/'.$value['bib_nom_objet']) ? '../'.$app->InputConfigs()->get('directories')['uploads'].'MEM'.$this->Annonce->ann_member.'/'.$value['bib_nom_objet'] : $app->getImage($value['bib_nom_objet']))?>" alt="" style="min-height: 120px;max-height: 131px;" onclick="document.getElementById('img-active').src='<?=(!empty($value['bib_nom_objet']) && file_exists($app->InputConfigs()->get('directories')['uploads'].'MEM'.$this->Annonce->ann_member.'/'.$value['bib_nom_objet']) ? '../'.$app->InputConfigs()->get('directories')['uploads'].'MEM'.$this->Annonce->ann_member.'/'.$value['bib_nom_objet'] : $app->getImage($this->Annonce->typ_image))?>'"/>
                                        </div>
                                    <?php } ?>
                                <?php } ?>
                            <?php } ?>
                        </div>
                    </div>
                    <!-- /Product thumb imgs -->
                    
                    <!-- Product main img -->
                    <div class="col-md-5 col-md-push-2">
                        <div id="product-main-img">
                            <?php if(sizeof($this->Annonce->ann_vignettes)>0){?>
                                <?php foreach($this->Annonce->ann_vignettes as $key=>$value){?>
                                    <?php if(isset($value['bib_main']) && $value['bib_main']){?>
                                        <img src="<?=(!empty($value['bib_nom_objet']) && file_exists($app->InputConfigs()->get('directories')['uploads'].'MEM'.$this->Annonce->ann_member.'/'.$value['bib_nom_objet']) ? '../'.$app->InputConfigs()->get('directories')['uploads'].'/MEM'.$this->Annonce->ann_member.'/'.$value['bib_nom_objet'] : $app->getImage($value['bib_nom_objet']))?>" id="img-active" alt="" style="max-height: 400px;border:1px solid var(--LookAndFeel);"/>
                                    <?php } ?>
                                <?php } ?>
                            <?php } ?>
                        </div>
                        
                        <div class="row">
                            <div class="col-lg-12" style="padding-top: 7px;">
                                <div style="font-size: 8pt;border:0px solid red;vertical-align: top;display: block;color: var(--LookAndFeel);">
                                    <div style="text-align: center;">
                                        <span style="float: left;"><?=$this->Annonce->dateDebut?></span>
                                        <span><?=($this->Annonce->expiration>0) ? 'expire dans '.$this->Annonce->expiration.' jours' : '<span style="color:red;">Annonce expirée</span>'?></span>
                                        <span style="float: right;"><?=$this->Annonce->dateFin?></span>
                                    </div>
                                    <div>
                                        <span class="bi bi-caret-down-fill"></span>
                                        <span class="bi bi-caret-down-fill" style="float: right;"></span>
                                    </div>
                                </div>
                                
                                <div class="progress" style="margin-bottom: 5px;">
                                    <div class="progress-bar bg-<?=($this->Annonce->percent<=50) ? 'success' : (($this->Annonce->percent>50 && $this->Annonce->percent<=80) ? 'warning' : 'danger')?> active" role="progressbar"
                                    aria-valuenow="<?=$this->Annonce->percent?>" aria-valuemin="0" aria-valuemax="100" style="width:<?=$this->Annonce->percent?>%"><?=$this->Annonce->percent?>%</div>
                                </div>
                                
                                <fieldset style="margin-top: 20px;">
                                    <legend><span class="fa fa-map-marker-alt me-2" style="color:var(--LookAndFeel);"></span> Localisation </legend>
                                    <hr style="color: var(--LookAndFeel);padding-top: 0px;margin-top: 5px;margin-bottom: 10px;"/>
                                    <div style="font-size: 14px;">
                                        <div style="width: 100%; border-bottom: 1px dashed #DBDEE1;line-height: 25px;">
                                            <strong>Region:</strong>: <span style="float: right;"><?=$this->Annonce->reg_libelle?></span>
                                        </div>
                                        <div style="width: 100%; border-bottom: 1px dashed #DBDEE1;line-height: 25px;">
                                            <strong>Ville:</strong> <span style="float: right;"><?=$this->Annonce->vil_libelle?></span>
                                        </div>
                                        <div style="width: 100%; border-bottom: 1px dashed #DBDEE1;line-height: 25px;">
                                            <strong>Quartier:</strong>: <span style="float: right;"><?=$this->Annonce->qua_libelle?></span>
                                        </div>
                                    </div>
                                </fieldset>
                                
                                <div class="d-inline-flex align-items-end" style="height: 35px;width: 100%;margin-top: 10px;text-align: center;">
                                    <?php if(is_null($app->InputCookies()->get('bsrv-k-immo')) || !in_array($this->Annonce->ann_ident, explode('-',$app->InputCookies()->get('bsrv-k-immo')))) { ?>
                                        <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-4" href="#">
                                            <i class="bi bi-heart-fill fw-normal" data-bs-toggle="tooltip" data-bs-placement="top" title="Ajouter aux favoris"  onclick="addFavorite('bsrv-k-immo','<?=$this->Annonce->ann_ident?>')" style="width: 45px;"></i>
                                        </a>
                                    <?php } else { ?>
                                        <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-4" href="#" style="background: var(--LookAndFeel);">
                                            <i class="bi bi-heart-fill fw-normal" data-bs-toggle="tooltip" data-bs-placement="top" title="Déja dans vos favoris" id="addFavorite" style="color: white;width: 45px;"></i>
                                        </a>
                                    <?php } ?>
                                    <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-4" href="https://www.twitter.com/<?=$this->FContacts->Twitter?>" style="width: 45px;">
                                        <i class="bi bi-twitter fw-normal" data-bs-toggle="tooltip" data-bs-placement="top" title="Partager sur twitter"></i>
                                    </a>
                                    <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-4" href="https://www.facebook.com/<?=$this->FContacts->Facebook?>" style="width: 45px;">
                                        <i class="bi bi-facebook fw-normal" data-bs-toggle="tooltip" data-bs-placement="top" title="Partager sur facebook"></i>
                                    </a>
                                    <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-4" href="https://linkedin.com/in/<?=$this->FContacts->Linkedin?>" style="width: 45px;">
                                        <i class="bi bi-linkedin fw-normal" data-bs-toggle="tooltip" data-bs-placement="top" title="Partager sur linkedin"></i>
                                    </a>
                                    <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-4" href="https://www.instagram.com/<?=$this->FContacts->Instagram?>" style="width: 45px;">
                                        <i class="bi bi-instagram fw-normal" data-bs-toggle="tooltip" data-bs-placement="top" title="Partager sur instagram"></i>
                                    </a>
                                    <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-4" href="<?=$app->getLink('immobiliers','emvoyer-message-email',array('PParam'=>array($this->Annonce->ann_ident)));?>" style="width: 45px;">
                                        <i class="bi bi-envelope-at-fill fw-normal" data-bs-toggle="tooltip" data-bs-placement="top" title="Envoyer un message"></i>
                                    </a>
                                    <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-4" href="<?=$app->getLink('immobiliers','envoyer-message-whatsapp',array('PParam'=>array($this->Annonce->ann_ident)));?>" style="width: 45px;">
                                        <i class="bi bi-whatsapp fw-normal" data-bs-toggle="tooltip" data-bs-placement="top" title="Contacter via whatsapp"></i>
                                    </a>
                                    <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-4" href="skype:<?=$this->FContacts->Skype?>?chat&amp;topic=<?=$app->getLink('immobiliers','details-annonce',array('PParam'=>array($this->Annonce->ann_ident)));?>" style="width: 45px;">
                                        <i class="bi bi-skype fw-normal" data-bs-toggle="tooltip" data-bs-placement="top" title="Contacter via Skype"></i>
                                    </a>
                                    <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-4" id="telAnnonceur" href="tel:+<?=$this->FContacts->Mobile?>" style="width: 45px;">
                                        <i class="bi bi-telephone-forward-fill fw-normal" data-bs-toggle="tooltip" data-bs-placement="top" title="Appeler l'annonceur"></i>
                                    </a>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                    <!-- /Product main img -->

                    <!-- Product details -->
                    <div class="col-md-5">
                        <div class="product-details">
                            <h2 class="product-name" style="font-size:14px;"><?=$this->Annonce->ann_libelle?></h2>
                            <div>
                                <h3 class="product-price" style="width: 100%;font-size:14px;">
                                    <?=$this->Annonce->nat_libelle?> <span class="bi bi-chevron-right"></span>
                                    <?=$this->Annonce->typ_libelle?> <span class="bi bi-chevron-right"></span>
                                    <span style="float: right;"><?=number_format($this->Annonce->ann_montant_max, 2, ",", " ")?> FCFA </span>
                                </h3>
                            </div>
                            <p style="text-align: justify;font-style:italic;font-size: 12px;">
                                <?=isset($this->Annonce->stu_resume) ? $this->Annonce->stu_resume : ''?>
                                <?=isset($this->Annonce->cha_resume) ? $this->Annonce->cha_resume : ''?>
                                <?=isset($this->Annonce->app_resume) ? $this->Annonce->app_resume : ''?>
                                <?=isset($this->Annonce->vill_resume) ? $this->Annonce->vill_resume : ''?>
                                <?=isset($this->Annonce->ter_resume) ? $this->Annonce->ter_resume : ''?>
                                <?=isset($this->Annonce->bur_resume) ? $this->Annonce->bur_resume : ''?>
                            </p>
                            <div class="product-options">
                                <fieldset>
                                    <legend>
                                        <?php if($this->Annonce->client){ ?>
                                            <span class="fa fa-chevron-circle-right me-2" style="color:var(--LookAndFeel);"></span>Résumé de la demande
                                        <?php } else { ?>
                                            <span class="fa fa-cogs me-2" style="color:var(--LookAndFeel);"></span>Détails techniques
                                        <?php } ?>
                                        <hr style="color: var(--LookAndFeel);padding-top: 0px;margin-top: 5px;"/>
                                    </legend>
                                    <?php 
                                        if($this->Annonce->client){
                                            include ($app->includeFile('Details_Clients'));
                                        } else {
                                            include ($app->includeFile('Details_'.trim($this->Annonce->typ_libelle))); 
                                        }
                                    ?>
                                </fieldset>
                            </div>
                            <div class="product-options">
                                <fieldset>
                                    <legend>
                                        <span class="fa fa-download" style="color:var(--LookAndFeel);"></span> Fichiers attachés
                                        <hr style="color: var(--LookAndFeel);padding-top: 0px;margin-top: 5px;"/>
                                    </legend>
                                    <?php if(sizeof($this->Annonce->ann_vignettes)>0){?>
                                        <?php foreach($this->Annonce->ann_vignettes as $key=>$value){?>
                                            <?php if(isset($value['bib_document']) && $value['bib_document']){?>
                                                <a href="?dwl=<?=$app->InputConfigs()->get('directories')['uploads'].'/MEM'.$this->Annonce->ann_member.'/'.$value['bib_nom_objet']?>" class="btn btn-default" style="border:1px solid #e5b67f;width: auto;font-size:12px;margin-right: 5px;margin-top: 3px;">
                                                    <i class="bi bi-file-earmark-text"></i> <?=$value['bib_nom_objet']?>
                                                </a>
                                            <?php } ?>
                                        <?php } ?>
                                    <?php } else { ?>
                                        <i>Aucun fichier attaché pour cette annonce</i>
                                    <?php } ?> 
                                </fieldset>
                            </div>
                        </div>
                    </div>
                    <!-- /Product details -->
                    
                    <div class="col-lg-12 col-md-12" style="text-align: justify;">
                        <nav>
                            <div class="nav nav-tabs" id="nav-tab" role="tablist">
                              <button class="nav-link active" id="nav-home-tab" data-bs-toggle="tab" data-bs-target="#nav-home" type="button" role="tab" aria-controls="nav-home" aria-selected="true">Description</button>
                            </div>
                        </nav>
                        <div class="tab-content" id="nav-tabContent">
                            <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab" style="line-height: 30px;padding-top:10px;">
                                <?=isset($this->Annonce->stu_description) ? $this->Annonce->stu_description : ''?>
                                <?=isset($this->Annonce->cha_description) ? $this->Annonce->cha_description : ''?>
                                <?=isset($this->Annonce->app_description) ? $this->Annonce->app_description : ''?>
                                <?=isset($this->Annonce->vill_description) ? $this->Annonce->vill_description : ''?>
                                <?=isset($this->Annonce->ter_description) ? $this->Annonce->ter_description : ''?>
                                <?=isset($this->Annonce->bur_description) ? $this->Annonce->bur_description : ''?>
                                <?=isset($this->Annonce->cli_description) ? $this->Annonce->cli_description : ''?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Alert annonces -->
<div class="container-xxl py-5" style="padding-bottom: 0px !important;border-bottom: 3px solid var(--LookAndFeel);background: #edf1ff;border-top: 2px solid #E4E7ED;">
    <div class="container">
        <?php include ($app->includeFile('immobiliers-alertes')); ?>
    </div>
</div>
<!-- Liste des annonces -->
<div class="container-xxl py-3" style="padding-bottom: 0px !important;border-bottom: 3px solid var(--LookAndFeel);background: #FFF;border-top: 2px solid #E4E7ED;">
    <div class="container" style="padding-left: 0px; padding-right: 0px;">
        <?php include ($app->includeFile('immobiliers-liste-annonces')); ?>
    </div>
</div>