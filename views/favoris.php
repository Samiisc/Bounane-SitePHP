<?php if ($this->Application=='immobiliers') { ?>
    <!-- Search Start -->
    <div class="container-fluid booking mt-5 pb-5" id="searchBar" style="padding-bottom: 0px !important;">
        <div class="container pb-5" style="padding-bottom: 0px !important;">
              <?php include ($app->includeFile('immobiliers-search')); ?>  
        </div>
    </div>
    <!-- Search End -->
    
    <!-- About Start -->
    <div class="container-xxl py-5" style="padding-top: 5px !important;">
        <div class="container">
            <div class="row g-5 align-items-start">

                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="border:0px solid #000;">

                    <div class="container" style="padding-left: 0px; padding-right: 0px;">
                        <div class="row g-0 gx-5" style="">
                            <div class="col-lg-5" style="">
                                <div class="text-start mx-auto mb-5" data-wow-delay="0.1s">
                                    <h4 class="mb-3" style="color:var(--LookAndFeel);"> <span class="bi bi-list"> Ma liste de favoris</span></h4>
                                </div>
                            </div>
                        </div>
                        <div class="tab-content" id="pills-tabContent">
                            
                            <div id="pills-ventes" class="tab-pane fade show active" role="tabpanel" aria-labelledby="pills-ventes-tab">
                                <div class="row g-4">
                                    <?php foreach ($this->Favoris as $key=>$value){ ?>
                                        <?php include ($app->includeFile('immobiliers-annonce')); ?>
                                    <?php } ?>
                                </div>
                            </div>
                            
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <!-- Section Annonces liste -->
    <?php include ($app->includeFile('immobiliers-liste-annonces')); ?>
<?php } ?>

