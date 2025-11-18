<div class="container-xxl bg-white" style="padding: 0px;">
    
    <!-- barre supérieurs -->
    <div class="info-entete">
        <div class="container">
            <div class="row">
                <?php if($this->Headers->affichageInformations && sizeof($this->AlerteInfos)>0) { ?>
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <?php include ($app->includeFile('system-alerts-informations')); ?>
                    </div>
                <?php } ?>
                <?php if(sizeof($app->getAppMessage ())>0) {?>
                <script type="text/javascript">
                    alertify.set('notifier','position', 'top-center');
                    <?php if($app->getAppMessage ()['level']=='success') {?>
                        alertify.success('<?=$app->getAppMessage ()['message']?>');
                    <?php } ?>
                    <?php if($app->getAppMessage ()['level']=='warning') {?>
                        alertify.warning('<?=$app->getAppMessage ()['message']?>');
                    <?php } ?>
                    <?php if($app->getAppMessage ()['level']=='danger') {?>
                        alertify.error('<?=$app->getAppMessage ()['message']?>');
                    <?php } ?>
                </script>
                <?php } ?>
            </div>
            <div class="row entete">
                <div class="col-lg-7 col-md-12 col-sm-12 text-center text-lg-start">
                    <div class="d-inline-flex align-items-center" style="height: 45px;">
                        <small class="me-3 text-light"><i class="bi bi-geo-alt-fill me-2"></i><?=$this->FContacts->Adresse?></small>
                        <small class="me-3 text-light"><i class="bi bi-telephone-inbound-fill me-2"></i>+<?=$this->FContacts->Fixe?></small>
                        <small class="text-light"><i class="bi bi-envelope-at-fill me-2"></i><?=$this->FContacts->Email?></small>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 text-center text-lg-end">
                    <div class="d-inline-flex align-items-center" style="height: 45px;">
                        <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-2" href="https://www.twitter.com/<?=$this->FContacts->Twitter?>" target="_blank"><i class="bi bi-twitter fw-normal"></i></a>
                        <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-2" href="https://www.facebook.com/<?=$this->FContacts->Facebook?>" target="_blank"><i class="bi bi-facebook fw-normal"></i></a>
                        <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-2" href="https://linkedin.com/in/<?=$this->FContacts->Linkedin?>" target="_blank"><i class="bi bi-linkedin fw-normal"></i></a>
                        <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-2" href="https://www.instagram.com/<?=$this->FContacts->Instagram?>" target="_blank"><i class="bi bi-instagram fw-normal"></i></a>
                        <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-2" href="https://www.youtube.com/<?=$this->FContacts->Youtube?>" target="_blank"><i class="bi bi-youtube fw-normal"></i></a>
                        <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle" href="https://wa.me/<?=$this->FContacts->Whatsapp?>?text=test" target="_blank"><i class="bi bi-whatsapp fw-normal"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 col-sm-6 text-right">
                    <div class="d-inline-flex align-items-center" style="height: 45px;float: right;">
                        <form>
                            <select class="form-select" style="width: 100%;z-index: 20000000;">
                                <option>Francais</option>
                                <option>Anglais</option>
                                <option>Espagnol</option>
                            </select>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- fin -->

    <!-- Spinner Start -->
    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;"></div>
    </div>
    <!-- Spinner End -->

    <!-- Navbar Start -->
    <div class="container-fluid bg-white sticky-top">
        <div class="container appMenu">
            <nav class="navbar navbar-expand-lg bg-white navbar-light py-2 py-lg-0">
                <a href="<?=$app->base().'/home.xhtml'?>" class="navbar-brand">
                    <img class="img-fluid logo" src="<?=$app->getImage('logo.jpg')?>" alt="Logo" style="max-height: 50px;width: 150px;border-radius: 10px;margin-top: 5px;">
                    <div id="appName"><?=$this->Application?></div>
                </a>
                <button type="button" class="navbar-toggler ms-auto me-0" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarCollapse">
                    <div class="navbar-nav ms-auto">                        
                        <?php if($app->getRoute()->getRouteName()=='immobiliers') {?>
                            <a href="<?=$app->getLink($app->getRoute()->getRouteName())?>" class="nav-item nav-link <?=$app->getRoute()->isViewNameEquals('home') ? 'active' : ''?>">Accueil</a>
                            <a href="<?=$app->getLink($app->getRoute()->getRouteName(),'faire-une-annonce')?>" class="nav-item nav-link <?=($app->getRoute()->isViewNameEquals('faire-une-annonce') || $app->getRoute()->isViewNameEquals('publier-une-annonce')) ? 'active' : ''?>">Publier une annonce</a>
                            <a href="<?=$app->getLink($app->getRoute()->getRouteName(),'resultas-recherches')?>" class="nav-item nav-link <?=$app->getRoute()->isViewNameEquals('resultas-recherches') ? 'active' : ''?>">Nos biens immobiliers</a>
                            <a href="<?=$app->getLink($app->getRoute()->getRouteName(),'demande-de-services')?>" class="nav-item nav-link <?=$app->getRoute()->isViewNameEquals('demande-de-services') ? 'active' : ''?>">Nos services</a>
                            <?php if(!is_null($app->InputCookies()->get('bsrv-k-immo')) && strlen($app->InputCookies()->get('bsrv-k-immo'))>0) {?>
                                <a href="<?=$app->getLink($app->getRoute()->getRouteName(),'mes-favoris')?>" class="nav-item nav-link">
                                    <span class="badge rounded-pill" style="background: var(--LookAndFeel)">Favoris +<?=sizeof(explode('-',$app->InputCookies()->get('bsrv-k-immo')))?></span>
                                </a>
                            <?php } ?>
                        <?php } ?>

                        <?php if($app->getRoute()->getRouteName()=='etudes') {?>
                            <a href="<?=$app->getLink($app->getRoute()->getRouteName(),'accueil-et-orientation')?>" class="nav-item nav-link <?=$app->getRoute()->isViewNameEquals('accueil-et-orientation') ? 'active' : ''?>">Orientation</a>
                            <a href="<?=$app->getLink($app->getRoute()->getRouteName(),'pre-inscription')?>" class="nav-item nav-link <?=$app->getRoute()->isViewNameEquals('pre-inscription') ? 'active' : ''?>">Préinscription</a>
                            <a href="<?=$app->getLink($app->getRoute()->getRouteName(),'demande-de-visa')?>" class="nav-item nav-link <?=$app->getRoute()->isViewNameEquals('demande-de-visa') ? 'active' : ''?>">Visa</a>
                            <a href="<?=$app->getLink($app->getRoute()->getRouteName(),'achat-billet-avion')?>" class="nav-item nav-link <?=$app->getRoute()->isViewNameEquals('achat-billet-avion') ? 'active' : ''?>">Billet d'avion</a>
                            <a href="<?=$app->getLink($app->getRoute()->getRouteName(),'logement')?>" class="nav-item nav-link <?=$app->getRoute()->isViewNameEquals('logement') ? 'active' : ''?>">Logement</a>
                            <a href="<?=$app->getLink($app->getRoute()->getRouteName(),'bourses-et-aides')?>" class="nav-item nav-link <?=$app->getRoute()->isViewNameEquals('bourses-et-aides') ? 'active' : ''?>">Bourses & aides</a>
                        <?php } ?>

                        <?php if($app->getRoute()->getRouteName()=='voyages') {?>
                            <a href="<?=$app->getLink($app->getRoute()->getRouteName(),'ajouter-un-etablissement')?>" class="nav-item nav-link <?=$app->getRoute()->isViewNameEquals('ajouter-un-etablissement') ? 'active' : ''?>">Ajouter Etablissement</a>
                            <a href="<?=$app->getLink($app->getRoute()->getRouteName(),'listes-etablissements')?>" class="nav-item nav-link <?=$app->getRoute()->isViewNameEquals('listes-etablissements') ? 'active' : ''?>">Nos Etablissements</a>
                        <?php } ?>

                        <?php if($app->getRoute()->getRouteName()=='emplois') {?>
                            <a href="<?=$app->getLink($app->getRoute()->getRouteName(),'ajouter-une-offre')?>" class="nav-item nav-link <?=$app->getRoute()->isViewNameEquals('ajouter-une-offre') ? 'active' : ''?>">Ajouter une offre</a>
                            <a href="<?=$app->getLink($app->getRoute()->getRouteName(),'Offres')?>" class="nav-item nav-link <?=$app->getRoute()->isViewNameEquals('Offres') ? 'active' : ''?>">Offres</a>
                        <?php } ?>

                    </div>
                    
                    <?php if($app->memberAccess()){?>
                        <div class="border-start ps-4 d-none d-lg-block">
                            <div class="nav-item dropdown" style="">
                                <a href="#" ><span class="fa fa-user" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"></span> <?=$this->member->prenom.' '.$this->member->nom?></a>
                                <div class="dropdown-menu bg-light rounded-0 m-0">
                                    <a href="<?=$app->getLink('membre','espace-membre',array('PParam'=>array($app->getRoute()->getRouteName())));?>" class="dropdown-item"> Espace membre </a>
                                    <?php if($app->InputSessions()->get('isAdmin') && !$app->InputSessions()->get('admin')){?>
                                    <a href="<?=$app->getLink('authentification','acces-admin',array('PParam'=>array(strtolower($this->Application))));?>" class="dropdown-item"> Accès admin </a>
                                    <?php } ?>
                                    <?php if($app->InputSessions()->get('admin')){?>
                                        <a href="<?=$app->getLink('admin','espace-admin');?>" class="dropdown-item"> Espace admin </a>
                                    <?php } ?>
                                    <a href="<?=$app->getLink('authentification','deconnexion',array('PParam'=>array(strtolower($this->Application))));?>" class="dropdown-item"> Déconnexion </a>
                                </div>
                            </div>
                        </div>
                    <?php } else {?>
                        <div class="border-start ps-4 d-none d-lg-block">
                            <div class="nav-item dropdown" style="">
                                <a href="#" ><i class="fa fa-user" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"></i> Membre</a>
                                <div class="dropdown-menu bg-light rounded-0 m-0">
                                    <a href="<?=$app->getLink('authentification','acces-membres',array('PParam'=>array(strtolower($this->Application))));?>" class="dropdown-item"> Connexion </a>
                                    <a href="<?=$app->getLink('authentification','inscription-membres',array('PParam'=>array(strtolower($this->Application))));?>" class="dropdown-item"> Insription </a>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                    
                    
                </div>
            </nav>
        </div>
    </div>
    <!-- Navbar End -->

    <?php include ($this->getFile()); ?>

    <!-- ***** Pied de page ***** -->
    <footer style="padding: 0px;bottom: 0;position: relative;">
        <div class="container">
            <div class="row" style="padding-top: 20px;">
                <div class="col-3" style="text-align: left;padding-top: 0px;">
                    <a href="<?=$app->base().'/home.xhtml'?>" class="logo">
                        <img src="<?=$app->getImage('logo.jpg')?>" alt="" class="img-thumbnail" style="max-height: 50px;width: 150px;border-radius: 10px;padding:0px;"/>
                    </a>
                    <div style="color: white;font-size: 14px;line-height: 25px;">
                        <i class="bi bi-envelope-fill fw-normal"></i> <?=$this->FContacts->Email?> <br/>
                        <i class="bi bi-skype fw-normal"></i> <?=$this->FContacts->Skype?> <br/>
                        <i class="bi bi-telephone-fill fw-normal"></i> <?=$this->FContacts->Fixe?> <br/>
                        <i class="bi bi-phone fw-normal"></i> <?=$this->FContacts->Mobile?> <br/>
                        <i class="bi bi-whatsapp fw-normal"></i> <?=$this->FContacts->Whatsapp?> <br/>
                    </div>
                    <div class="d-inline-flex align-items-center" style="height: 45px;">
                        <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-2" href="https://www.twitter.com/<?=$this->FContacts->Twitter?>" target="_blank"><i class="bi bi-twitter fw-normal"></i></a>
                        <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-2" href="https://www.facebook.com/<?=$this->FContacts->Facebook?>" target="_blank"><i class="bi bi-facebook fw-normal"></i></a>
                        <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-2" href="https://linkedin.com/in/<?=$this->FContacts->Linkedin?>" target="_blank"><i class="bi bi-linkedin fw-normal"></i></a>
                        <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-2" href="https://www.instagram.com/<?=$this->FContacts->Instagram?>" target="_blank"><i class="bi bi-instagram fw-normal"></i></a>
                        <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-2" href="https://www.youtube.com/<?=$this->FContacts->Youtube?>" target="_blank"><i class="bi bi-youtube fw-normal"></i></a>
                        <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle" href="https://wa.me/<?=$this->FContacts->Whatsapp?>?text=test" target="_blank"><i class="bi bi-whatsapp fw-normal"></i></a>
                    </div>
                </div>
                <div class="col-2" style="font-size: 14px;">
                    <h6 style="border-bottom: 1px solid white;text-align: left;padding-bottom: 5px;">Nos services</h6>
                    <div style="line-height: 25px;margin-top: 10px;text-align: left;">
                        <a href="<?=$app->getLink('immobiliers')?>" target="_blank" style="color:white;display: block;"><span class="bi bi-chevron-right"> Immobilier</span></a>
                        <a href="<?=$app->getLink('emplois')?>" target="_blank" style="color:white;display: block;"><span class="bi bi-chevron-right"> Emplois</span></a>
                        <a href="<?=$app->getLink('etudes')?>" target="_blank" style="color:white;display: block;"><span class="bi bi-chevron-right"> Etudes</span></a>
                        <a href="<?=$app->getLink('voyages')?>" target="_blank" style="color:white;display: block;"><span class="bi bi-chevron-right"> Voyages</span></a>
                        <a href="<?=$app->getLink('home','nos-conseils')?>" target="_blank" style="color:white;display: block;"><span class="bi bi-chevron-right"> Conseils</span></a>
                    </div>
                </div>
                <div class="col-2" style="font-size: 14px;">
                    <h6 style="border-bottom: 1px solid white;text-align: left;padding-bottom: 5px;">Liens utils</h6>
                    <div style="line-height: 25px;margin-top: 10px;text-align: left;">
                        <a href="<?=$app->getLink('home','a-propos-de-nous')?>" style="color:white;display: block;"><span class="bi bi-chevron-right"> Qui sommes nous ?</span></a>
                        <a href="<?=$app->getLink('home','partenaires')?>" style="color:white;display: block;"><span class="bi bi-chevron-right"> Nos partenaires</span></a>
                        <a href="<?=$app->getLink('home','contrat-de-services')?>" style="color:white;display: block;"><span class="bi bi-chevron-right"> Contrat de service</span></a>
                        <a href="<?=$app->getLink('home','confidentialites')?>" style="color:white;display: block;"><span class="bi bi-chevron-right"> Confidentialité</span></a>
                        <a href="<?=$app->getLink('home','mentions-legales')?>" style="color:white;display: block;"><span class="bi bi-chevron-right"> Mentions légales</span></a>
                        <a href="<?=$app->getLink('home','plan-du-site')?>" style="color:white;display: block;"><span class="bi bi-chevron-right"> Plan du site</span></a>
                    </div>
                </div>
                <div class="col-5" style="font-size: 14px;">
                    <h6 style="border-bottom: 1px solid white;text-align: left;padding-bottom: 5px;">Lettre d'information</h6>
                    <div style="line-height: 25px;margin-top: 10px;text-align: left;">
                        Pour rester informé des promotions et des nouveautés concernant nos services, veuillez renseigner votre adresse email.<br/>
                        <form class="form-control" method="post" role="form" style="background: none;">
                            <div class="input-group mb-3" style="margin-top:1rem!important;">
                                <input type="text" class="form-control" placeholder="votreemail@domaine.com" aria-label="Recipient" aria-describedby="button-addon2">
                                <button class="btn btn-outline-secondary" type="button" id="button-addon2" style="background: #597081;color:white;">
                                    <img src="<?=$app->getImage('notify-but.png')?>" alt="S'abonner" style="height: 20px;width: 20px;"/> M'abonner
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-12" style="border-top: 1px solid white;padding-top:10px;color:black;padding-bottom: 10px;text-align: left;font-size: 14px;margin-top:20px;">
                    © <a href="<?=$app->getLink('a-propos')?>" style="color:white;">Boubane-services</a>, Tous Droits Réservés. conception <a href="https://owavision.com" target="_blank" style="color:white;">OWA Tech</a>
                    <span style="float: right;">
                        <a href="<?=$app->base()?>" style="color:white;">Accueil</a> <i class="bi bi-chevron-right fw-normal" style="color:#597081;"></i>
                        <a href="<?=$app->getLink('home','cookies')?>" style="color:white;">Cookies</a> <i class="bi bi-chevron-right fw-normal" style="color:#597081;"></i>
                        <a href="<?=$app->getLink('home','aides')?>" style="color:white;">Aide</a> <i class="bi bi-chevron-right fw-normal" style="color:#597081;"></i>
                        <a href="<?=$app->getLink('home','faqs')?>" style="color:white;">FAQs</a>
                    </span>
                </div>
            </div>
        </div>
    </footer>
    <!-- ***** fin ***** -->
    
    <!-- Dialog bibliotheque -->
    <?php include ($app->includeFile('bibliotheque')); ?>
    
    <!-- boutton TOP -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>
</div>

<!--fixed social side bar-->
<div class="icon-bar">
    <a href="https://wa.me/<?=$this->FContacts->Whatsapp?>?text=test" class="whatsapp" target="_blank"><i class="bi bi-whatsapp"></i></a>
    <a href="https://www.facebook.com/<?=$this->FContacts->Facebook?>" class="facebook" target="_blank"><i class="bi bi-facebook"></i></a>
    <a href="https://www.twitter.com/<?=$this->FContacts->Twitter?>" class="twitter" target="_blank"><i class="bi bi-twitter"></i></a>
    <a href="https://www.instagram.com/<?=$this->FContacts->Instagram?>" class="instagram" target="_blank"><i class="bi bi-instagram"></i></a>
    <a href="https://linkedin.com/in/<?=$this->FContacts->Linkedin?>" class="linkedin" target="_blank"><i class="bi bi-linkedin"></i></a>
    <a href="https://www.youtube.com/<?=$this->FContacts->Youtube?>" class="youtube" target="_blank"><i class="bi bi-youtube"></i></a>
</div>

<?=$app->writelogs ();?>