<!-- SECTION -->
<div class="row g-5">
    <div class="section" style="padding-top: 0px;padding-top: 0px;">
        <!-- container -->
        <div class="container" style="">
            <!-- row -->
            <div class="row">

                <!-- section title -->
                <div class="col-md-12">
                    <div class="section-title" style="margin-bottom: 15px;text-align: center;">
                        <h5 class="title" style="color:var(--LookAndFeel);display: block;">Annonces</h5>
                        <h5 class="title" style="color:var(--LookAndFeel);font-size: 12px;"><?=$this->titreFragment?></h5>
                    </div>
                </div>
                <!-- /section title -->
                <?php foreach ($this->listeAnnonces as $key=>$value) { ?>
                    <div class="col-md-4 col-xs-6">
                        <div class="section-title">
                            <h4 class="title"><?=$key?></h4>
                            <div class="section-nav">
                                <div id="slick-nav-<?=$key?>" class="products-slick-nav"></div>
                            </div>
                        </div>
                        <div class="products-widget-slick" data-nav="#slick-nav-<?=$key?>">
                        <?php
                            $itemsPerPage=3;
                            $cpt = $ind = 0;
                            $nbrPages = ceil(sizeof($this->listeAnnonces)/$itemsPerPage);
                            for ($i=0; $i<$nbrPages; $i++) {
                        ?>
                            <div>
                                <?php for ($j=0; $j<$itemsPerPage; $j++) { ?>
                                    <div class="product-widget" style="border-color: #e5b67f;margin-top: 10px;margin-bottom: 10px;">
                                        <div class="product-img" style="padding:2px;">
                                            <img src="<?=file_exists($app->InputConfigs()->get('directories')['uploads'].'MEM'.$value[$ind]->ann_member.'/'.$value[$ind]->ann_image) ? '../'.$app->InputConfigs()->get('directories')['uploads'].'/MEM'.$value[$ind]->ann_member.'/'.$value[$ind]->ann_image : $app->getImage($value[$ind]->typ_image)?>" class="img-thumbnail" alt="" style="height: 57px;">
                                        </div>
                                        <div class="product-body">
                                            <p class="product-category" style="padding-right: 5px;">
                                                <?=$value[$ind]->typ_libelle?>
                                                <span class="bi bi-geo-alt-fill" style="float: right;text-transform: lowercase;"> <?=$value[$ind]->reg_libelle?> > <?=$value[$ind]->vil_libelle?> </span> 
                                            </p>
                                            <h3 class="product-name" style="margin: 0 0 0 !important;text-transform: lowercase !important;">
                                                <a href="<?=$app->getLink('immobiliers','details-annonce',array('RParam'=>array($value[$ind]->ann_ident)));?>"><?=$value[$ind]->ann_libelle?></a>
                                            </h3>
                                            <h4 class="product-price"><span style="color:#8D99AE;">Montant :</span> <?=number_format($value[$ind]->ann_montant_max, 2, ",", " ")?> FCFA</h4>
                                        </div>
                                    </div>
                                    <?php
                                        $ind++;
                                        if($j==($itemsPerPage-1) || $j==(sizeof($value)-1)){
                                            break;
                                        }
                                    ?>
                                <?php } ?>
                            </div>
                        <?php } ?>
                        </div>
                    </div>
                <?php } ?>
            </div>
            <!-- /row -->
        </div>
        <!-- /container -->
    </div>
</div>
<!-- /SECTION -->