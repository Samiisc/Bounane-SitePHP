
<?php if(sizeof($this->partenaires)>0){ ?>
    <!-- partenaires Start -->
    <div class="container-xxl py-3 wow fadeInUp" data-wow-delay="1s">
        <div class="container py-1">
            <div class="bg-white" style="padding: 3px;">
                <div class="text-center mx-auto mb-3 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
                    <h3 class="mb-3">Nos Partenaires ! </h3>
                </div>
                <div class="owl-carousel vendor-carousel">
                    <?php foreach ($this->partenaires as $k=>$v){ ?>
                        <a href="<?=empty($v->par_lien) ? '#' : $v->par_lien ?>"><img src="<?=$app->getImage($v->par_image)?>" alt="<?=$v->par_libelle?>"></a>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
    <!-- partenaires End -->
<?php } ?>
