<div class="row g-0 gx-5 align-items-start" style="margin-bottom: 15px;">
    <div class="col-lg-5" style="">
        <div class="text-start mx-auto mb-5 wow" data-wow-delay="0.1s">
            <h3 class="display-6 mb-3" style="color:var(--LookAndFeel);">Sélectionnez le type de bien immobilier</h3>
        </div>
    </div>
    <div class="col-lg-7 text-start text-lg-end wow" data-wow-delay="0.1s">
        <ul class="nav nav-pills d-inline-flex justify-content-end mb-2">
            <?php foreach ($this->typeImmobiliers as $k=>$v) { ?>
                <?php if($v->typ_table!='immobiliers_clients'){ ?>
                    <li class="nav-item me-2 mb-2">
                        <a class="btn btn-outline-primary <?=$this->typeBien==strtolower($v->typ_libelle) ? 'active' : ''?>" data-bs-toggle="pill" href="#<?= strtolower($v->typ_libelle)?>" onclick="location.href='<?=$app->getLink('immobiliers','publier-une-annonce',array('PParam'=>array_merge($this->pparams,array(strtolower($v->typ_libelle)))))?>'">
                            <?=$v->typ_libelle?>
                        </a>
                    </li>
                <?php } ?>
                <?php if ($v->typ_table=='immobiliers_clients' && $this->typeUser == 'client') { ?>
                    <li class="nav-item me-2 mb-2">
                        <a class="btn btn-outline-primary <?=$this->typeBien==strtolower($v->typ_libelle) ? 'active' : ''?>" data-bs-toggle="pill" href="#<?= strtolower($v->typ_libelle)?>" onclick="location.href='<?=$app->getLink('immobiliers','publier-une-annonce',array('PParam'=>array_merge($this->pparams,array(strtolower($v->typ_libelle)))))?>'">
                            <?=$v->typ_libelle?>
                        </a>
                    </li>
                <?php } ?>
            <?php } ?>
            <?php if ($this->typeUser == 'client') { ?> 
                <li class="nav-item me-2 mb-2">
                    <a class="btn btn-outline-primary <?=$this->typeBien=='autres' ? 'active' : ''?>" data-bs-toggle="pill" href="href="#autres" onclick="location.href='<?=$app->getLink('immobiliers','publier-une-annonce',array('PParam'=> array_merge($this->pparams,array('autres'))))?>'">
                        Autres
                    </a>
                </li>
            <?php } ?>
        </ul>
    </div>
    
    <?php if($this->lock){ ?>
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <strong><i class="fa fa-warning"></i> Attention</strong> : Votre URL semble ne pas être la bonne pour passer votre annonce, <a href="<?=$app->getLink('immobiliers','faire-une-annonce')?>" style="color:var(--LookAndFeel);font-weight: bold;">cliquez-ici</a> pour faire votre choix dans l'écran qui va s'afficher.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
    <?php } ?>
    
    <?php if(sizeof($this->currentForm->getValidator()->getErrors())>0) { ?>
    <div class="col-lg-12">
        <div class="row"> 
            <div class="col-lg-12">
                <div id="login-alert" class="alert alert-danger col-sm-12" style="font-weight: lighter;font-size: 12pt;">
                    <ul style="line-height: 20px;"> <?php foreach ($this->currentForm->getValidator()->getErrors() as $champ=>$errItem) { echo '<li style="color:#D10024 !important;">'.$champ.' : '.$errItem.'</li>'; }?> </ul>
                </div>
            </div>
        </div>
    </div>
    <?php } ?>
    <div class="col-lg-12">
        <div class="tab-content">
            <?php if(in_array ($this->typeBien, $this->listImmobiliers)) { ?>
                <div id="<?=$this->typeBien?>" class="tab-pane fade show p-0 active">
                    <div class="row">
                       <div class="col-lg-12">
                            <?php if(in_array($this->typeUser, array('bailleur')) && in_array($this->typeAnn, array('vente','location'))) { ?>
                                <?php include ($app->includeFile($this->formView)); ?>  
                            <?php } if(in_array($this->typeUser, array('client')) && in_array($this->typeAnn, array('achat','location'))) { ?>
                                <?php include ($app->includeFile('immobiliers-annoncer-clients')); ?> 
                            <?php }  ?>
                        </div>
                    </div>
                </div>
            <?php } else { ?>
                <div id="instructions" class="tab-pane fade show p-0 active">
                    <div class="row">
                        <?php foreach ($this->typeImmobiliers as $key=>$val) { ?>
                            <?php if ($val->typ_table!='immobiliers_clients') { ?>
                            <div class="col-lg-4 col-md-6 mb-4">
                                <div class="destination-item position-relative overflow-hidden mb-2">
                                    <img class="img-fluid" src="<?=$app->getImage($val->typ_image)?>" alt="" style="height: 220px !important;">
                                    <a class="destination-overlay text-white text-decoration-none" href="<?=$app->getLink('immobiliers','publier-une-annonce',array('PParam'=>array_merge($this->pparams,array(strtolower($val->typ_libelle)))))?>" style="text-align: center;">
                                        <h5 class="text-white"><?=$val->typ_libelle?></h5>
                                        <span><?=$val->typ_commentaires?></span>
                                    </a>
                                </div>
                            </div>
                            <?php } ?>
                            <?php if ($val->typ_table=='immobiliers_clients' && $this->typeUser == 'client') { ?>
                                <div class="col-lg-4 col-md-6 mb-4">
                                    <div class="destination-item position-relative overflow-hidden mb-2">
                                        <img class="img-fluid" src="<?=$app->getImage($val->typ_image)?>" alt="" style="height: 220px !important;">
                                        <a class="destination-overlay text-white text-decoration-none" href="<?=$app->getLink('immobiliers','publier-une-annonce',array('PParam'=>array_merge($this->pparams,array(strtolower($val->typ_libelle)))))?>" style="text-align: center;">
                                            <h5 class="text-white"><?=$val->typ_libelle?></h5>
                                            <span><?=$val->typ_commentaires?></span>
                                        </a>
                                    </div>
                                </div>
                            <?php } ?>
                        <?php } ?>
                    </div>
                </div>
            <?php } ?>
        </div> 
    </div>
    
</div>
