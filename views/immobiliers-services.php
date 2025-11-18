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

<!-- Autres services -->
<?php if(!empty($app->InputGets()->get('action'))) { ?>
    <!-- Section offre de services -->
    <div class="container-xxl py-5" style="padding-top: 15px !important;padding-bottom: 20px !important;">
        <div class="container">
            <?php include ($app->includeFile('immobiliers-services-contrat')); ?>
        </div>
    </div>
<?php } else { ?>
    <!-- Section offre de services -->
    <div class="container-xxl py-5" style="padding-top: 15px !important;padding-bottom: 20px !important;">
        <div class="container">
            <?php include ($app->includeFile('immobiliers-services-offres')); ?>
        </div>
    </div>
    <!-- Section location de matériels -->
    <?php $sous_titre='Nos matériels de construction à louer'?>
    <div class="container-xxl py-5" style="padding-top: 15px !important;padding-bottom: 20px !important;margin-bottom: 30px;">
        <div class="container">
            <?php include ($app->includeFile('immobiliers-services-materiels')); ?>
        </div>
    </div>
    <!-- Section alertes annonces -->
    <div class="container-xxl py-5" style="padding-bottom: 0px !important;border-bottom: 3px solid var(--LookAndFeel);background: #edf1ff;border-top: 2px solid #E4E7ED;">
        <div class="container">
            <?php include ($app->includeFile('immobiliers-alertes')); ?>
        </div>
    </div>
<?php } ?>