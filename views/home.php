<!-- ***** Main Banner Area Start ***** -->
<section id="section-1">
    <?php include ($app->includeFile('orion-slider')); ?>
</section>
<!-- ***** Main Banner Area End ***** -->

<div class="visit-country" style="margin-bottom: 5px;">
    <div class="container">
        <div class="row">
            <div class="col-lg-7" style="background: #F0F8FF;background-size: cover;">
                <div class="section-title position-relative pb-3 mb-2">
                    <h3 class="fw-bold text-uppercase">BOUBANE-Services</h3>
                    <h4 class="mb-0">Votre fournisseur de services de proximité</h4>
                </div>
                <p class="mb-4" style="text-align: justify;">
                    Le groupe <a href="<?=$app->base()?>">BOUBANE-Services</a> est une entreprise de prestations de services, créé en 2012 au Sénégal. 
                    Leader dans l’accompagnement des élèves et étudiants dans leurs projets d’études (Préinscriptions/Réinscriptions, Logements, Bourses d’études/Aides, 
                    Visa, Formations/Stages etc.). Le groupe <a href="<?=$app->base()?>">BOUBANE-Services</a> s'est aussi lancé dans le domaine de l’Immobilier, de l’Emploi et de Voyage. 
                    Il inscrit depuis sa création dans une dynamique de performance...
                    <div style="text-align: right;padding-bottom: 10px;">
                        <a href="<?=$app->getLink('home','a-propos-de-nous');?>" class="btn px-5 mt-2" style="background:var(--LookAndFeel);color:white;">
                            Lire la suite <i class="bi bi-chevron-double-right"></i>
                        </a>
                    </div>
                </p>
            </div>
            <div class="col-lg-5" style="max-height: 400px;">
                <div class="position-relative h-100">
                    <img class="position-absolute w-100 h-100 rounded wow zoomIn" data-wow-delay="0.9s" src="public/images/siege.jpg" style="object-fit: cover;">
                </div>
            </div>
        </div>
        <div class="row" style="background: #F8F9FA;margin-top: 5px;">
            <div class="col-lg-12" style="margin-top: 30px;">
                <h3 style="margin-bottom: 20px;">
                    <span class="bi bi-gear-fill"></span> Nos services
                </h3>
                <div class="items wow zoomIn" data-wow-delay="0.2s">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="item">
                                <div class="row">
                                    <div class="col-lg-4 col-sm-5">
                                        <div class="image">
                                            <img src="public/images/etudiants.jpg" alt="" class="img-thumbnail" style="min-height: 120px;">
                                        </div>
                                    </div>
                                    <div class="col-lg-8 col-sm-7">
                                        <div class="right-content">
                                            <h4><a href="#">Tags études</a></h4>
                                            <div class="tags-block">
                                                <a href="<?=$app->getLink('etudes','accueil-et-orientation')?>" class="tags-block-link">Orientation</a>
                                                <a href="<?=$app->getLink('etudes','pre-inscription')?>" class="tags-block-link">Pré-inscription</a>
                                                <a href="<?=$app->getLink('etudes','bourses-et-aides')?>" class="tags-block-link">Bourses & aides</a>
                                                <a href="<?=$app->getLink('etudes','logement')?>" class="tags-block-link">Logement étudiant</a>
                                                <a href="<?=$app->getLink('etudes','demande-de-visa')?>" class="tags-block-link">Demande de visa</a>
                                                <a href="<?=$app->getLink('etudes','achat-billet-avion')?>" class="tags-block-link">Billet d'avion</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="item">
                                <div class="row">
                                    <div class="col-lg-4 col-sm-5">
                                        <div class="image">
                                            <img src="public/images/icon-emplois-jobs.jpg" alt="" class="img-thumbnail" style="min-height: 120px;">
                                        </div>
                                    </div>
                                    <div class="col-lg-8 col-sm-7">
                                        <div class="right-content">
                                            <h4><a href="#">Tags emplois</a></h4>
                                            <div class="tags-block">
                                                <a href="#" class="tags-block-link">Candidats</a>
                                                <a href="#" class="tags-block-link">Recruteurs</a>
                                                <a href="#" class="tags-block-link">Saisir une candidature</a>
                                                <a href="#" class="tags-block-link">Trouver des offres</a>
                                                <a href="#" class="tags-block-link">Trouver des candidats</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="item">
                                <div class="row">
                                    <div class="col-lg-4 col-sm-5">
                                        <div class="image">
                                            <img src="<?=$app->getImage('icon-immo-immeuble.jpg')?>" alt="" class="img-thumbnail" style="min-height: 120px;">
                                        </div>
                                    </div>
                                    <div class="col-lg-8 col-sm-7">
                                        <div class="right-content">
                                            <h4><a href="#">Tags immobiliers</a></h4>
                                            <!--div class="main-button">
                                                <a href="about.html">Explore More</a>
                                            </div>
                                            <p>Woox Travel is a professional Bootstrap 5 theme HTML CSS layout for your website. You can use this layout for your commercial work.</p-->
                                            <div class="tags-block">
                                                <a href="#" class="tags-block-link">Terrains</a>
                                                <a href="#" class="tags-block-link">Appartements</a>
                                                <a href="#" class="tags-block-link">Immeubles</a>
                                                <a href="#" class="tags-block-link">Studios</a>
                                                <a href="#" class="tags-block-link">Chambres</a>
                                                <a href="#" class="tags-block-link">Maisons</a>
                                                <a href="#" class="tags-block-link">Bureaux</a>
                                                <a href="#" class="tags-block-link">Pubier annonce</a>
                                            </div>
                                            <!--ul class="info">
                                                <li><i class="fa fa-user"></i> 8.66 Mil People</li>
                                                <li><i class="fa fa-globe"></i> 41.290 km2</li>
                                                <li><i class="fa fa-home"></i> $1.100.200</li>
                                            </ul>
                                            <div class="text-button">
                                                <a href="about.html">Need Directions ? <i class="fa fa-arrow-right"></i></a>
                                            </div-->
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-6">
                            <div class="item last-item">
                                <div class="row">
                                    <div class="col-lg-4 col-sm-5">
                                        <div class="image">
                                            <img src="public/images/icon-voyages-new.jpg" alt="" style="border: 1px solid #E8EAED;min-height: 120px;" class="img-thumbnail">
                                        </div>
                                    </div>
                                    <div class="col-lg-8 col-sm-7">
                                        <div class="right-content">
                                            <h4><a href="#">Tags voyages</a></h4>
                                            <div class="tags-block">
                                                    <a href="#" class="tags-block-link">Réservations</a>
                                                    <a href="#" class="tags-block-link">Avions</a>
                                                    <a href="#" class="tags-block-link">Trains</a>
                                                    <a href="#" class="tags-block-link">Véhicules</a>
                                                    <a href="#" class="tags-block-link">Bateaux</a>
                                                    <a href="#" class="tags-block-link">Hotels</a>
                                                    <a href="#" class="tags-block-link">Destinations</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- pagination -->
                        <!--div class="col-lg-12">
                            <ul class="page-numbers">
                                <li><a href="#"><i class="fa fa-arrow-left"></i></a></li>
                                <li><a href="#">1</a></li>
                                <li class="active"><a href="#">2</a></li>
                                <li><a href="#">3</a></li>
                                <li><a href="#"><i class="fa fa-arrow-right"></i></a></li>
                            </ul>
                        </div-->
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</div>

<!-- Temoignage client Start -->
<?php include ($app->includeFile('list-temoignages')); ?>
<!-- Temoignage client End -->

<!-- partenaires Start -->
<?php include ($app->includeFile('list-partenaires-home')); ?>
<!-- partenaires End -->
