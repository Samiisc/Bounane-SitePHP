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

<!-- Search Start -->
<div class="container-fluid booking mt-5 " id="searchBar" style="padding-bottom: 0px !important;">
    <div class="container " style="padding-bottom: 0px !important;">
        <div class="row">
            <div class="col-lg-6 col-md-6" style="margin-bottom: 20px;">
                <div style="background: #31b0d5;color:white;border-radius: 5px;border:1px solid var(--LookAndFeel);">
                    <div style="height: 35px;line-height: 35px;text-align: center;font-size: 18pt;">
                        Je suis client(e)
                    </div>
                    <div class="row" style="background: white;">
                        <div class="col-lg-4" style="padding-top: 5px;">
                            <img src="<?=$app->getImage ('immo-avatar.png')?>" style="max-height: 150px;"/>
                        </div>
                        <div class="col-lg-8" style="text-align: center;">
                            <a class="btn py-3 px-5 mt-3" href="<?=$app->getLink('immobiliers','publier-une-annonce',array('PParam'=>array('client','achat')))?>" style="background:var(--LookAndFeel);color:white;width: 100%;">
                                Je veux acheter un bien
                            </a>
                            <br/>
                            <a class="btn py-3 px-5 mt-3" href="<?=$app->getLink('immobiliers','publier-une-annonce',array('PParam'=>array('client','location')))?>" style="background:var(--LookAndFeel);color:white;width: 100%;">
                                Je veux louer un bien
                            </a>
                        </div>
                    </div>
                    <div style="line-height: 10px;">&nbsp;</div>
                </div>
            </div>
            <div class="col-lg-6 col-md-6">
                <div style="background: #33cc33;color:white;border-radius: 5px;border:1px solid var(--LookAndFeel);">
                    <div style="height: 35px;line-height: 35px;text-align: center;font-size: 18pt;">
                        Je suis propriétaire
                    </div>
                    <div class="row" style="background: white;">
                        <div class="col-lg-4" style="padding-top: 5px;">
                            <img src="<?=$app->getImage ('immo-avatar.png')?>" style="max-height: 150px;"/>
                        </div>
                        <div class="col-lg-8" style="text-align: center;">
                            <a class="btn py-3 px-5 mt-3" href="<?=$app->getLink('immobiliers','publier-une-annonce',array('PParam'=>array('bailleur','vente')))?>" style="background:var(--LookAndFeel);color:white;width: 100%;">
                                Je veux vendre un bien
                            </a>
                            <br/>
                            <a class="btn py-3 px-5 mt-3" href="<?=$app->getLink('immobiliers','publier-une-annonce',array('PParam'=>array('bailleur','location')))?>" style="background:var(--LookAndFeel);color:white;width: 100%;">
                                Je veux louer un bien
                            </a>
                        </div>
                    </div>
                    <div style="line-height: 10px;">&nbsp;</div>
                </div>
            </div>
        </div>
        <div>&nbsp;</div>
          <?php //include ($app->includeFile('immobiliers-annoncer-common')); ?>  
    </div>
</div>

<!-- Liste des annonces -->
<div class="container-xxl py-3" style="padding-bottom: 0px !important;border-bottom: 3px solid var(--LookAndFeel);background: whitesmoke;border-top: 2px solid #E4E7ED;">
    <div class="container" style="padding-left: 0px; padding-right: 0px;">
        <?php include ($app->includeFile('immobiliers-liste-annonces')); ?>
    </div>
</div>

    