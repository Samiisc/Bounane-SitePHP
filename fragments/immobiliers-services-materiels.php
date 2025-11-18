<!-- vignettes materiel à vendre / louer -->
<div class="row g-0 gx-5 wow fadeInUp" data-wow-delay="0.3s">
    <div class="col-md-12" style="">
        <div class="section-title" style="padding-top:30px;margin-bottom: 15px;text-align: center;">
            <h5 class="title" style="color:var(--LookAndFeel);display: block;">Matériels</h5>
            <h5 class="title" style="color:var(--LookAndFeel);font-size: 12px;"><?=$sous_titre?></h5>
        </div>
    </div>
    <div class="tab-content" id="pills-tabContent">
        <div id="pills-locations" class="tab-pane fade show active" role="tabpanel" aria-labelledby="pills-locations-tab" style="padding: 5px;border-radius: 5px;">
            <div class="row g-4">
                <?php if(sizeof($this->listMateriels)>0) { ?>
                    <?php foreach ($this->listMateriels as $k=>$value) { ?>
                    <div class="col-lg-3 col-md-4 col-sm-6 col-sm-12">
                        <div class="property-item rounded overflow-hidden">
                            <div class="position-relative overflow-hidden">
                                <a href="<?=$app->getLink('immobiliers','location-de-materiels',array('RParam'=>array($value->mat_ident)))?>">
                                    <img class="img-thumbnail" src="<?=$app->getImage($value->mat_image)?>" alt="" style="height: 150px;">
                                </a>
                                <div class="rounded-top position-absolute start-0 bottom-0 mx-4 pt-1 px-3" style="background:var(--LookAndFeel); color:#fff;text-align: center;margin-left: 40%;">
                                    <?=$value->mat_libelle?>
                                </div>
                            </div>
                            <div class="d-flex" style="border:1px solid #f7dbcd;border-top:none;background:var(--LookAndFeel);line-height: 10px;">
                                &nbsp;
                            </div>
                        </div>
                    </div>
                    <?php } ?>
                <?php } else { ?>
                    <div class="col-lg-12" style="color:gray;line-height: 15px;text-align: center;">
                        <i>Aunne annonnce de vente / location de matériel n'est disponible en ce moment.</i>
                    </div>
                <?php }  ?>
            </div>
        </div>
    </div>
</div>