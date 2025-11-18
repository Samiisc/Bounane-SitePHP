<div class="row g-5">
    <div class="col-lg-12">
        <div class="tab-content">
            <div id="instructions" class="tab-pane fade show p-0 active">
                <div class="row">
                    <!-- section title -->
                    <div class="col-md-12">
                        <div class="section-title" style="margin-bottom: 15px;text-align: center;">
                            <h5 class="title" style="color:var(--LookAndFeel);display: block;">Annonces</h5>
                            <h5 class="title" style="color:var(--LookAndFeel);font-size: 12px;">Création simple d'annonces</h5>
                        </div>
                    </div>
                    <?php foreach ($this->Immobiliers as $key=>$val) { ?>
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="destination-item position-relative overflow-hidden mb-2">
                                <img class="img-fluid" src="<?=$app->getImage($val->typ_image)?>" alt="" style="height: 220px !important;">
                                <a class="destination-overlay text-white text-decoration-none" href="<?=$app->getLink('immobiliers','publier-une-annonce',array('PParam'=>array(strtolower($val->typ_libelle))))?>" style="text-align: center;">
                                    <h5 class="text-white"><?=$val->typ_libelle?></h5>
                                    <span><?=$val->typ_commentaires?></span>
                                </a>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>