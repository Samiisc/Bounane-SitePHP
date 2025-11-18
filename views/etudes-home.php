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
                                <span class="bi bi-filter-left"></span> &nbsp;Pays de destinations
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
                                
                                <!-- présentation -->
                                <div class="col-lg-7">
                                    <div class="section-title position-relative pb-3 mb-3">
                                        <h5 class="fw-bold text-primary text-uppercase mb-3">Boubane services, c'est...</h5>
                                        <h5 class="mb-0">Plus de 10 ans d'expérience dans l'accompagnement des étudiants.</h5>
                                    </div>
                                    <p class="mb-2">
                                        Nous sommes un cabinet de prestations de services créé en 2012 par son président directeur général, Mr Jean Christophe Tama BOUBANE 
                                        dont le siège est situé à la Résidence Mariama BA x-Rue 16 Bis Médina Dakar Sénégal. Nous offrons les services suivants : <br/>
                                        <h6 class="mb-2"> <i class="fa fa-chevron-circle-right text-primary me-3"></i> préinscriptions/réinscription, </h6>
                                        <h6 class="mb-2"> <i class="fa fa-chevron-circle-right text-primary me-3"></i> logements, </h6>
                                        <h6 class="mb-2"> <i class="fa fa-chevron-circle-right text-primary me-3"></i> bourses/aides, </h6>
                                        <h6 class="mb-2"> <i class="fa fa-chevron-circle-right text-primary me-3"></i> accompagnement, </h6>
                                    </p>
                                </div>
                                <div class="col-lg-5" style="min-height: 200px;">
                                    <div class="position-relative h-100">
                                        <img class="position-absolute w-100 rounded img-thumbnail" data-wow-delay="0.9s" src="<?=$app->getImage('etudiante.jpg')?>" style="height: 95%;">
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    Tout ceci, au profit des étudiants élèves et jeunes professionnels avec le concours de ses partenaires nationaux et internationaux 
                                    apte a l′intégration dans le monde du travail.
                                </div>
                                <div class="col-lg-12" style="text-align: center;">
                                        <h5 class="fw-bold text-primary text-uppercase mb-2">Nos services</h5>
                                        <!--h5 class="mb-0">vous disposez du meilleur accompagnement pour la réussite de votre projet d'étude</h5-->
                                </div>
                                <div class="col-lg-6">
                                    <div class="row">
                                        <div class="col-lg-5" style="margin-bottom: 10px;">
                                            <img src="<?=$app->getImage('accueil.jpg')?>" class="img-thumbnail" style="height: 100px;"/>
                                        </div>
                                        <div class="col-lg-7" style="text-align: justify;">
                                            <a href="<?=$app->getLink('etudes','accueil-et-orientation')?>" style="font-size:14px;text-align: justify;">
                                                <span class="bi bi-chevron-double-left"></span>
                                                Vous avez un projet <b>d'étude</b> mais vous ne savez pas
                                                par où <b>commencer</b>, nous pouvons vous <b>orienter</b>.
                                                <span class="bi bi-chevron-double-right"></span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="row">
                                        <div class="col-lg-5" style="margin-bottom: 10px;">
                                            <img src="<?=$app->getImage('preinscription.jpg')?>" class="img-thumbnail" style="height: 100px;"/>
                                        </div>
                                        <div class="col-lg-7">
                                            <a href="<?=$app->getLink('etudes','pre-inscription')?>" style="font-size:14px;text-align: justify;">
                                                <span class="bi bi-chevron-double-left"></span>
                                                Vous avez un projet <b>d'étude</b>, nous pouvons vous <b>accompagner</b> pour 
                                                obtenir votre <b>inscription</b> dans les meilleurs universités
                                                <span class="bi bi-chevron-double-right"></span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-lg-6">
                                    <div class="row">
                                        <div class="col-lg-5" style="margin-bottom: 10px;">
                                            <img src="<?=$app->getImage('logement.png')?>" class="img-thumbnail" style="min-height: 100px;"/>
                                        </div>
                                        <div class="col-lg-7" style="text-align: justify;">
                                            <a href="<?=$app->getLink('etudes','logement')?>" style="font-size:14px;text-align: justify;">
                                                <span class="bi bi-chevron-double-left"></span>
                                                Vous avez un projet de <b>voyage</b> et la question du <b>logement</b> n'est pas encore règlée
                                                , nous pouvons vous <b>accompagner</b>.
                                                <span class="bi bi-chevron-double-right"></span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="row">
                                        <div class="col-lg-5" style="margin-bottom: 10px;">
                                            <img src="<?=$app->getImage('bourses.jpg')?>" class="img-thumbnail" style="height: 100px;"/>
                                        </div>
                                        <div class="col-lg-7">
                                            <a href="<?=$app->getLink('etudes','bourses-et-aides')?>" style="font-size:14px;text-align: justify;">
                                                <span class="bi bi-chevron-double-left"></span>
                                                Vous avez une <b>acceptation</b> dans un établissement, nous vous <b>accompagnons</b> pour l'obtention de bourses / aides.
                                                <span class="bi bi-chevron-double-right"></span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-lg-6">
                                    <div class="row">
                                        <div class="col-lg-5">
                                            <img src="<?=$app->getImage('visa.jpg')?>" class="img-thumbnail" style="height: 100px;"/>
                                        </div>
                                        <div class="col-lg-7">
                                            <a href="<?=$app->getLink('etudes','demande-de-visa')?>" style="font-size:14px;text-align: justify;">
                                                <span class="bi bi-chevron-double-left"></span>
                                                Vous avez une <strong>acceptation</strong> dans un établissement, 
                                                nous vous accompagnons pour <b>l'obtention</b> du <b>VISA</b>.
                                                <span class="bi bi-chevron-double-right"></span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="row">
                                        <div class="col-lg-5">
                                            <img src="<?=$app->getImage('billet.jpg')?>" class="img-thumbnail" style="height: 100px;"/>
                                        </div>
                                        <div class="col-lg-7">
                                            <a href="<?=$app->getLink('etudes','achat-billet-avion')?>" style="font-size:14px;text-align: justify;">
                                                <span class="bi bi-chevron-double-left"></span>
                                                Vous êtes étudiant et vous avez déja votre <b>VISA d'études</b>, 
                                                nous vous <b>aidons</b> à trouver un <b>billet d'avion</b> à votre <b>budget</b>.
                                                <span class="bi bi-chevron-double-right"></span>
                                            </a>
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
