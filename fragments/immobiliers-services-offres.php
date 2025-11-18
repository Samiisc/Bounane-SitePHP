<div class="row g-5" style="">
    <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
        <div class="position-relative overflow-hidden rounded ps-5 pt-5 h-100" style="min-height: 400px;">
            <img class="position-absolute w-100 h-50" src="<?=$app->getImage('chantier.jpg')?>" alt="" style="border:1px solid var(--LookAndFeel);object-fit: cover;min-height: 430px;">
            <div class="position-absolute top-0 start-0 rounded pe-3 pb-3" style="width: 200px; height: 200px;background: var(--LookAndFeel);">
                <div class="d-flex flex-column justify-content-center text-center bg-white rounded h-100 p-3" style="border:1px solid var(--LookAndFeel);">
                    <h1 class="mb-0" style="color:var(--LookAndFeel);">25</h1>
                    <h2 class="" style="color:var(--LookAndFeel);">Ans</h2>
                    <h5 class="mb-0" style="color:var(--LookAndFeel);">d'expérience</h5>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.5s">
        <div class="h-50">
            <h1 class="display-6 mb-2" style="font-size: 22pt;">Conseils <span class="" style="color:var(--LookAndFeel);">Accompagnement</span> Courtage Pour la <span class="" style="color:var(--LookAndFeel);">Gestion</span> et <span class="" style="color:var(--LookAndFeel);">Transaction</span> immobilière</h1>
            <p class="mb-4">
                Gérez tout sans bouger de votre fauteuil, nous vous accompagnons sur l'ensemble de vos activités immobilières
            </p>
            <div class="row g-4 mb-2">

                <div class="col-lg-4 col-md-6 mb-2">
                    <div class="destination-item position-relative overflow-hidden mb-2">
                        <img class="img-fluid" src="<?=$app->getImage('cle_en_main.jpg')?>" alt="" style="height: 120px !important;">
                        <a class="destination-overlay text-white text-decoration-none" href="<?=$app->getLink('immobiliers','demande-de-services',array('PParam'=>array('location')))?>" style="text-align: center;font-size:12px;">
                            <h6 class="text-white" style="margin-bottom: 0px;">Location</h6>
                            <span>Contrat de location</span>
                        </a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-2">
                    <div class="destination-item position-relative overflow-hidden mb-2">
                        <img class="img-fluid" src="<?=$app->getImage('contrat_gerance.jpg')?>" alt="" style="height: 120px !important;">
                        <a class="destination-overlay text-white text-decoration-none" href="<?=$app->getLink('immobiliers','demande-de-services',array('PParam'=>array('gerance')))?>" style="text-align: center;font-size:12px;">
                            <h6 class="text-white" style="margin-bottom: 0px;">Gérance</h6>
                            <span>Contrat de gestion</span>
                        </a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-2">
                    <div class="destination-item position-relative overflow-hidden mb-2">
                        <img class="img-fluid" src="<?=$app->getImage('contrat_gerance.jpg')?>" alt="" style="height: 120px !important;">
                        <a class="destination-overlay text-white text-decoration-none" href="<?=$app->getLink('immobiliers','demande-de-services',array('PParam'=>array('transaction')))?>" style="text-align: center;font-size:12px;">
                            <h6 class="text-white" style="margin-bottom: 0px;">Transaction</h6>
                            <span>Services de notaire</span>
                        </a>
                    </div>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top: 0px;">
                    <fieldset>
                        <legend style="font-weight: bold;">Nos services</legend>
                        <div class="row" style="">
                            <div class="col-sm-5 py-2">
                                <h6 class="mb-2"> <i class="fa fa-chevron-circle-right me-3" style="color:var(--LookAndFeel);"></i> Etude et construction</h6>
                                <h6 class="mb-2"> <i class="fa fa-chevron-circle-right me-3" style="color:var(--LookAndFeel);"></i> Finition </h6>
                            </div>
                            <div class="col-sm-4 py-2">
                                <h6 class="mb-2"> <i class="fa fa-chevron-circle-right me-3" style="color:var(--LookAndFeel);"></i> Modification </h6>
                                <h6 class="mb-2"> <i class="fa fa-chevron-circle-right me-3" style="color:var(--LookAndFeel);"></i> Réparation </h6>
                            </div>
                            <div class="col-sm-3 py-2">
                                <h6 class="mb-2"> <i class="fa fa-chevron-circle-right me-3" style="color:var(--LookAndFeel);"></i> Entretiens </h6>
                                <h6 class="mb-2"> <i class="fa fa-chevron-circle-right me-3" style="color:var(--LookAndFeel);"></i> Notariat </h6>
                            </div>
                        </div>
                    </fieldset>
                </div>
                <div class="col-sm-12">
                    <div class="row">
                        <div class="col-sm-4">
                            <div style="font-weight: bold;">Ligne fixe</div>
                            <h6 class="text-primary mb-0" style="font-size: 14px;">
                                <span class="bi bi-telephone-forward-fill" style="color:var(--LookAndFeel);"></span> +<?=$this->FContacts->Fixe?>
                            </h6>
                        </div>
                        <div class="col-sm-4">
                            <div style="font-weight: bold;">Ligne mobile</div>
                            <h6 class="text-primary mb-0" style="font-size: 14px;">
                                <span class="bi bi-phone-fill" style="color:var(--LookAndFeel);"></span> +<?=$this->FContacts->Mobile?>
                            </h6>
                        </div>
                        <div class="col-sm-4">
                            <!--a class="btn py-2" href="https://wa.me/<?//=$this->FContacts->Whatsapp?>?text=test" target="_blank" style="background:var(--LookAndFeel);color:white;width: 100%;font-size: 12px;">
                                <span class="bi bi-whatsapp"> Whatsapp</span>
                            </a-->
                            <div style="font-weight: bold;">Whatsapp</div>
                            <h6 class="text-primary mb-0" style="font-size: 14px;">
                                <span class="bi bi-whatsapp" style="color:var(--LookAndFeel);"></span> +<?=$this->FContacts->Whatsapp?>
                            </h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>