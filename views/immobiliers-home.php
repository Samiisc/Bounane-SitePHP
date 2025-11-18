<!-- Slider Start -->
<div class="container-fluid px-0 mb-5" style="margin-bottom: 0px !important;">
    <?php include ($app->includeFile('falcon-slider')); ?>
</div>
<!-- Slider End -->


<!-- Search Start -->
<div class="container-fluid booking mt-5 pb-5" id="searchBar" style="margin-top: 0px !important;padding-bottom: 0px !important;">
    <div class="container pb-5" style="padding-bottom: 0px !important;">
          <?php include ($app->includeFile('immobiliers-search')); ?>  
    </div>
</div>
<!-- Search End -->

<!-- large gamme de bien immobiliers  Start -->
<div class="container-xxl py-5" style="padding-top: 0px !important;">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6  wow fadeInUp" data-wow-delay="0.1s">
                <div class="about-img position-relative overflow-hidden p-5 pe-0">
                    <img class="img-fluid w-100" src="../public/images/about.jpg">
                </div>
            </div>
            <div class="col-lg-6  wow fadeInUp" data-wow-delay="0.5s">
                <h2 class="display-6 mb-0"  style="margin-top: 0px !important;">
                    Profitez d'une large gamme de <span class="" style="color:var(--LookAndFeel);">biens</span> immobiliers
                </h2>
                <p class="mb-4">
                    Fort de notre forte expérience dans le domaine de l'immobilier et de notre réseau tout aussi large, nous vous proposons de vous accompagner dans 
                    l'acquisition de vos biens immobiliers.<br/>
                    <span style="width: 100%;text-align: center;">
                        «Nous <span class="" style="color:var(--LookAndFeel);">sommes là</span> 
                        pour <span class="" style="color:var(--LookAndFeel);">satisfaire</span> vos 
                        <span class="" style="color:var(--LookAndFeel);">désires</span>».
                    </span>
                </p>
                
                <h3><span class="bi bi-list me-3"> TOP</span>Catégories</h3>
                
                <div class="row">
                    
                    <?php foreach ($this->top['immobiliers'] as $key=>$value){ ?>
                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12" style="margin-bottom: 5px;">
                        <p class="topcategorie">
                            <a href="<?=$app->getLink('immobiliers','resultas-recherches',array('PParam'=>array(null,strtolower($value['libelle']))))?>">
                                <span class="bi bi-check-circle"></span> <?=$value['libelle']?> (<span class="nbrcateg">+<?=$value['nombre']?></span>)
                            </a>
                        </p>
                    </div>
                    <?php } ?>
                    
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <hr style="color:var(--LookAndFeel);"/>
                    </div>
                    
                    <?php foreach ($this->top['operations'] as $key=>$value){ ?>
                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12" style="margin-bottom: 5px;">
                            <p class="topcategorie">
                                <a href="<?=$app->getLink('immobiliers','resultas-recherches',array('PParam'=>array(strtolower($value['libelle']),null)))?>">
                                    <span class="bi bi-check-circle"></span> <?=$value['libelle']?> (<span class="nbrcateg">+<?=$value['nombre']?></span>)
                                </a>
                            </p>
                        </div>
                    <?php } ?>
                    
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <hr style="color:var(--LookAndFeel);"/>
                    </div>
                    
                    <?php foreach ($this->top['localisations'] as $key=>$value){ ?>
                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12" style="margin-bottom: 5px;">
                            <p class="topcategorie">
                                <a href="#">
                                    <span class="bi bi-check-circle"></span> <?=$value['libelle']?> (<span class="nbrcateg">+<?=$value['nombre']?></span>)
                                </a>
                            </p>
                        </div>
                    <?php } ?>
                    
                </div>
                
                <a class="btn py-3 px-5 mt-3" href="<?=$app->getLink('immobiliers','faire-une-annonce')?>" style="background:var(--LookAndFeel);color:white;float: right;">
                    Faire une demande
                </a>
            </div>
        </div>
    </div>
</div>


<!-- dernieres annonces -->
<div class="container-fluid booking pt-3 pb-5" id="" style="background: #edf1ff;">
    <div class="container">
        <?php include ($app->includeFile('immobiliers-dernieres-annonces')); ?>
    </div>
</div>

<!-- Liste des annonces -->
<div class="container-xxl py-3" style="padding-bottom: 0px !important;border-bottom: 3px solid var(--LookAndFeel);background: #FFF;border-top: 2px solid #E4E7ED;">
    <div class="container" style="padding-left: 0px; padding-right: 0px;">
        <?php include ($app->includeFile('immobiliers-liste-annonces')); ?>
    </div>
</div>