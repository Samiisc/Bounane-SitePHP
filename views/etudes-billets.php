<!-- Carousel Start -->
<div class="container-fluid px-0 mb-5">
    <?php include ($app->includeFile('falcon-slider')); ?>
</div>
<!-- Carousel End -->

<!-- About Start -->
<div class="container-xxl py-5" style="padding-top: 5px !important;">
    <div class="container">
        <div class="row g-5 align-items-start">
            <div class="col-lg-3 col-md-3 col-sm-3 col-md-12" style="vertical-align: top;margin-top: 10px;">
                <div class="accordion" id="accordionPanelsStayOpenExample" >
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="panelsStayOpen-headingOne">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseOne" aria-expanded="true" aria-controls="panelsStayOpen-collapseOne" style="background: var(--LookAndFeel);color:white;font-size:15px;">
                                <span class="bi bi-filter-left"></span> &nbsp;Pays de destination
                            </button>
                        </h2>
                        <div id="panelsStayOpen-collapseOne" class="accordion-collapse collapse show" aria-labelledby="panelsStayOpen-headingOne">
                            <div class="accordion-body" style="padding-left: 2px;padding-right: 2px;">
                                <?php include ($app->includeFile('list-pays')); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-9 col-md-9 col-sm-9 col-xs-12" style="border:0px solid #000;margin-top: 10px;">
                
                <div class="container" style="padding-left: 0px; padding-right: 0px;padding-top: 10px;">
                    
                    <div class="tab-content" id="pills-tabContent">
                        <div id="pills-locations" class="tab-pane fade show active" role="tabpanel" aria-labelledby="pills-locations-tab">
                            <div class="row g-4">
                                
                                <div class="col-ld-12" style="padding: 0px;">
                                    <?php include ($app->includeFile('system-contact-bandeau')); ?>
                                </div>
                                
                                <hr style="color: var(--LookAndFeel);margin-top:5px;"/>
                                
                                <div class="col-lg-12" style="padding: 0px;">
                                    <?php include ($app->includeFile('etudes-articles-slider')); ?>
                                </div>
                                
                                <!-- presentation End -->
                                <div class="col-ld-12" data-wow-delay="0.1s" style="margin-top: 0px;">
                                    <div class="container py-2" style="padding: 0px;">
                                        <div class="row g-5">
                                            <div class="col-lg-12" style="padding:11px;padding-top: 0px;padding-bottom: 0px;">
                                                <!--div class="section-title position-relative pb-3 mb-2">
                                                    <h5 class="fw-bold text-primary text-uppercase mb-3">Achetez votre billet d'avion</h5>
                                                    <!--h4 class="mb-0"></h4>
                                                </div-->
                                                <p class="mb-2" style="text-align: justify;padding:10px; background: var(--SecondaryLookAndFeel);border:1px solid var(--LookAndFeel);">
                                                    <a href="<?=$app->base()?>">BOUBANE-Services</a> dispose d'un carnet d'adresse fournit au niveaux des ambassades. Nous savons qu'il
                                                    n'est point facile de s'y retrouver avec le nombre élevé de conditions d'obtension imposées d'un pays à l'autre, c'est pourquoi nous sommes là pour
                                                    vous accompagner depuis la constitution de votre dossier jusqu'a l'obtention du "Graal".
                                                </p>
                                            </div>
                                            
                                            <div class="col-lg-12"style="padding:11px;margin-top: 0px;padding-top: 0px;">
                                                <ul class="nav nav-tabs" id="nav-tab" role="tablist" style="border-color: white;">
                                                    <li class="nav-item" style="width:100%;text-align: center;">
                                                        <a class="nav-link active" id="nav-preins-tab" data-bs-toggle="tab" data-bs-target="#nav-preins" type="button" role="tab" aria-controls="nav-preins" aria-selected="true" style="background: var(--LookAndFeel);color:white;border-color: var(--LookAndFeel);border-bottom-color: #FFF;font-size:16px;">
                                                            <span class="fa fa-edit"></span> Demande de billet d'avion
                                                        </a>
                                                    </li>
                                                </ul>
                                                <div class="tab-content" id="nav-tabContent1">
                                                    <div class="tab-pane fade show active" id="nav-preins" role="tabpanel" aria-labelledby="nav-preins-tab" style="padding: 20px;padding-top:30px;border:1px solid var(--LookAndFeel);">
                                                        
                                                        <!-- formulaire demande de billet d'avion -->
                                                        <?php include ($app->includeFile('etudes-form-billets')); ?>
                                                        <!-- formulaire demande de billet d'avion -->
                                                        
                                                    </div>
                                                </div>
                                                
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                        
                    </div>
                </div>
                
            </div>
        </div>
    </div>
</div>
<!-- About End -->

<!-- Temoignage client Start -->
<?php include ($app->includeFile('list-temoignages')); ?>
<!-- Temoignage client End -->

<!-- partenaires Start -->
<?php include ($app->includeFile('list-partenaires')); ?>
<!-- partenaires End -->
