<!-- Carousel Start -->
<div class="container-fluid px-0 mb-5">
    <?php include ($app->includeFile('falcon-slider')); ?>
</div>
<!-- Carousel End -->

<!-- Booking Start -->
<!--div class="container-fluid booking mt-5 pb-5" style="padding-bottom: 5px !important;">
    <div class="container pb-5" style="padding-bottom: 10px !important;">
        <div class="bg-light-form shadow" style="padding: 30px;">
            <div class="row align-items-center" style="min-height: 60px;">
                <div class="col-md-10">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="mb-3 mb-md-0">
                                <select class="custom-select px-4" style="height: 47px;">
                                    <option selected>Destination</option>
                                    <option value="1">Destination 1</option>
                                    <option value="2">Destination 1</option>
                                    <option value="3">Destination 1</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3 mb-md-0">
                                <div class="date" id="date1" data-target-input="nearest">
                                    <input type="date" class="form-control p-4 datetimepicker-input" placeholder="Depart Date" data-target="#date1" data-toggle="datetimepicker"/>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3 mb-md-0">
                                <div class="date" id="date2" data-target-input="nearest">
                                    <input type="date" class="form-control p-4 datetimepicker-input" placeholder="Return Date" data-target="#date2" data-toggle="datetimepicker"/>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3 mb-md-0">
                                <select class="custom-select px-4" style="height: 47px;">
                                    <option selected>Duration</option>
                                    <option value="1">Duration 1</option>
                                    <option value="2">Duration 1</option>
                                    <option value="3">Duration 1</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <button class="btn-block" type="submit" style="height: 47px; margin-top: -2px;border-radius: 5px;">Submit</button>
                </div>
            </div>
        </div>
    </div>
</div-->
<!-- Booking End -->

<!--Alert Screen Messgae-->
<?php include ($app->includeFile('view-alert-message')); ?>


<!-- About Start -->
<div class="container-xxl py-5" style="padding-top: 5px !important;">
    <div class="container">
        <div class="row g-5 align-items-start">
            <div class="col-lg-3 col-md-3 col-sm-3 col-md-12" style="vertical-align: top;margin-top: 10px;">
                <div class="accordion" id="accordionPanelsStayOpenExample" >
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="panelsStayOpen-headingOne">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseOne" aria-expanded="true" aria-controls="panelsStayOpen-collapseOne" style="background: var(--LookAndFeel);color:white;font-weight: bolder;">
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
                <!-- BREADCRUMB -->
                <!--div id="breadcrumb" class="section" style="margin-bottom: 10px;background: var(--LookAndFeel);color:white;border-radius: 5px;">
                    <!-- container >
                    <div class="container">
                        <!-- row >
                        <div class="row">
                            <div class="col-md-12">
                                <ul class="breadcrumb-tree">
                                    Home <span class="fa fa-chevron-right fa-4"></span> 
                                    
                                </ul>
                            </div>
                        </div>
                        <!-- /row >
                    </div>
                    <!-- /container >
		</div-->
                
                <div class="container" style="padding-left: 0px; padding-right: 0px;padding-top: 10px;">
                    <div class="tab-content" id="pills-tabContent">
                        <div id="pills-locations" class="tab-pane fade show active" role="tabpanel" aria-labelledby="pills-locations-tab">
                            <div class="row g-4">
                                
                                <!-- présentation -->
                                <div class="row">
                                    <div class="col-md-4 col-lg-4 col-sm-4 d-flex align-items-center mt-0 wow zoomIn" data-wow-delay="0.6s"  style="padding-right: 0px;padding-left: 0px;">
                                        <div class="bg-primary d-flex align-items-center justify-content-center rounded" style="width: 30px; height: 20px;">
                                            <i class="fa fa-phone-alt text-white"></i>
                                        </div>
                                        <div class="ps-4">
                                            <!--h6 class="mb-2">Nous appeler</h6-->
                                            <h6 class="text-primary mb-0">+<?=$this->FContacts->Fixe?></h6>
                                        </div>
                                    </div>
                                    <div class=" col-md-6 col-lg-6 col-sm-6 d-flex align-items-center mt-0 wow zoomIn" data-wow-delay="0.6s">
                                        <div class="bg-primary d-flex align-items-center justify-content-center rounded" style="width: 30px; height: 20px;">
                                            <i class="fa fa-envelope text-white"></i>
                                        </div>
                                        <div class="ps-4">
                                            <!--h6 class="mb-2">Nous contacter</h6-->
                                            <h6 class="text-primary mb-0"><?=$this->FContacts->Email?></h6>
                                        </div>
                                    </div>
                                    <div class="col-md-2 col-lg-2 col-sm-2 d-flex align-items-center mt-2 wow zoomIn" data-wow-delay="0.6s" style="padding-right: 0px;padding-left: 0px;">
                                        <div class="d-flex align-items-center mb-2">
                                            <div class="ps-4">
                                                <a class="btn py-2" href="https://wa.me/<?=$this->FContacts->Whatsapp?>?text=test" target="_blank" style="background:var(--LookAndFeel);color:white;width: 100%;font-size: 14px;">
                                                    <span class="bi bi-whatsapp"> whatsapp</span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <hr style="color:var(--LookAndFeel)"/>
                                    
                                    <?php if(sizeof($this->niveaux)>0) { ?>
                                        <div class="col-md-12 col-lg-12 col-sm-12 col-sm-12" style="background-color: #7a81a8;line-height: 40px;">
                                            <div class="row">
                                                <?php foreach ($this->niveaux as $key=>$value) { ?>
                                                <div class="col-md-<?=12/sizeof($this->niveaux)?> col-lg-<?=12/sizeof($this->niveaux)?> col-sm-6 col-xs-12 wow zoomIn" data-wow-delay="0.6s" style="text-align: center;">
                                                    <span class="bi bi-check2-circle" style="color:white;"></span> 
                                                    <a href="<?=$app->getLink('etudes','pre-inscription',array('PParam'=>array($this->pays),'RParam'=>array($value['pni_ident'])))?>" style="color:white;">&nbsp;<?=$value['niv_libelle']?></a>
                                                </div>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    <?php } ?>
                                    
                                    <hr style="color:var(--LookAndFeel); margin-top: 15px;"/>
                                    
                                    <div class="col-md-3 col-lg-3 col-sm-3 col-sm-12 align-items-start mt-2 wow zoomIn" data-wow-delay="0.6s" style="">
                                        <div class="card testimonial-card" style="border: 1px solid #7A81A8;border-radius: 3px;">
                                            <div class="card-up" style="background-color: #7a81a8;"></div>
                                            <div class="avatar mx-auto bg-white">
                                                <img src="<?=$app->getImage('avatar.png')?>" class="rounded-circle img-fluid" style="width: 95%;height: 55px;"/>
                                            </div>
                                            <div class="card-body" style="padding: 2px;text-align: center;">
                                                <h4 style="font-size: 10px;font-weight: bold;"><?=$this->utilisateur->prenom?> <br/> <?=$this->utilisateur->nom?></h4>
                                                <hr  style="margin-bottom: 0px;margin-top: 0px;"/>
                                            </div>
                                        </div>
                                        <?php if($this->utilisateur->ident==0){ ?>
                                            <hr style="color:var(--LookAndFeel)"/>
                                            <div class="col-lg-12" style="text-align: justify;border:1px solid #E9ECEF;padding:5px;">
                                                <i>Si vous avez déja un compte utilisateur, veuillez d'abord vous connecter <a href="#">par ici</a>, sinon, veuillez saisir le champ Email dans le formulaire d'envoi des dossiers</i>
                                            </div>
                                        <?php } ?>
                                        <hr style="color:var(--LookAndFeel)"/>
                                        <div class="col-lg-12" style="color:red;border:1px solid #E9ECEF;padding:5px;"> 
                                            <i><b>NB-1 :</b> Toutes les pièces administratives doivent être légalisées</i>
                                            <hr style="color:var(--LookAndFeel)"/>
                                            <i><b>NB-2 :</b> Seuls les documents de type *.doc,*.docx et *.pdf sont acceptés </i>
                                        </div>
                                    </div>
                                    <div class="col-md-9 col-lg-9 col-sm-9 col-sm-12  align-items-start mt-2 wow zoomIn" data-wow-delay="0.6s" style="vertical-align: top;">
                                        <div class="row">
                                            <div class="section-title position-relative pb-3 mb-3">
                                                <h4 class="mb-0"><?= ucfirst($this->pays)?>, ouverture d'un dossier de pré-inscription en <?= strtolower($this->niveau->niv_libelle)?></h4>
                                            </div>

                                            <div class="col-lg-12">
                                                
                                                <?php if(sizeof($this->EtudesFormPreinscription->getValidator()->getErrors())>0) { ?>
                                                <div class="col-lg-12" style="padding-left: 10px;padding-right: 10px;">
                                                    <div id="login-alert" class="alert alert-danger col-sm-12" style="font-weight: lighter;font-size: 12pt;">
                                                        <ul style="line-height: 20px;"> <?php foreach ($this->EtudesFormPreinscription->getValidator()->getErrors() as $champ=>$errItem) { echo '<li style="color:#D10024 !important;">'.$champ.' : '.$errItem.'</li>'; }?> </ul>
                                                    </div>
                                                </div>
                                                <?php } ?>
                                                
                                                <form enctype="multipart/form-data" method="post" id="preinscriptionForm">
                                                    <div class="mb-3">
                                                        <input type="hidden" name="user" value="<?=$this->utilisateur->ident?>"/>
                                                        <input type="hidden" name="formName" value="EtudesFormPreinscription"/>
                                                        <?php if($this->utilisateur->ident==0){ ?>
                                                            <label for="exampleInputEmail1" class="form-label" style="color:var(--LookAndFeel);font-size:13px;">Adresse email</label>
                                                            <input type="email" name="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                                                            <div id="emailHelp" class="form-text">Vous recevrez une copie du dossier ainsi que des autres conditions.</div>
                                                        <?php } ?>
                                                    </div>
                                                    <?php foreach ($this->conditions as $key=>$value) {?>
                                                    <div class="col-lg-12 mb-3 divSep">
                                                        <fieldset>
                                                            <legend style="color:var(--LookAndFeel);font-size:13px;"> <span class="fa fa-play" aria-hidden="true"></span> <?=$value->eco_libelle?></legend>
                                                            <?php for($i=0; $i<$value->epnc_nombre; $i++) { ?>
                                                                <div class="input-group mb-0">
                                                                    <label class="input-group-text" for="inputGroupFile01" style="color:var(--LookAndFeel);">Fichier <?=($i+1)?></label>
                                                                    <input type="file" class="form-control" name="documents[<?=$value->epnc_ident?>][]" accept=".docx,.pdf">
                                                                </div>
                                                            <?php } ?>
                                                        </fieldset>
                                                    </div>
                                                    <?php } ?>
                                                    
                                                    <div class="col-md-12 col-lg-12 col-sm-12 col-sm-12 align-items-center" style="text-align: center;padding: 10px;border-bottom: 1px solid var(--LookAndFeel)">
                                                        <input type="submit" class="btn px-5 mt-0" style="background:var(--LookAndFeel);color:white;z-index:20000;" value="Demande de pré-inscription" onclick="submitPreinscription();"/>
                                                    </div>
                                                </form>
                                            </div>
                                            
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-12 col-lg-12 col-sm-12 col-sm-12  wow fadeInUp" data-wow-delay="0.5s" style="padding-top: 15px;">
                                        
                                            <div class="h-50">
                                                <div class="row g-4 mb-2">
                                                    <div class="col-sm-4">
                                                        <div class="destination-item position-relative overflow-hidden mb-2">
                                                            <img class="img-fluid" src="<?=$app->getImage('cle_en_main.jpg')?>" alt="" style="height: 100px !important;">
                                                            <a class="destination-overlay text-white text-decoration-none" href="" style="text-align: center;left:20px;right: 20px;top: 10px;bottom: 10px;">
                                                                <h5 class="text-white" style="margin-bottom: 5px;">Location</h5>
                                                                <span>Contrat de location</span>
                                                            </a>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-4">
                                                        <div class="destination-item position-relative overflow-hidden mb-2">
                                                            <img class="img-fluid" src="<?=$app->getImage('contrat_gerance.jpg')?>" alt="" style="height: 100px !important;">
                                                            <a class="destination-overlay text-white text-decoration-none" href="" style="text-align: center;left:20px;right: 20px;top: 10px;bottom: 10px;">
                                                                <h5 class="text-white" style="margin-bottom: 5px;">Gérance</h5>
                                                                <span>Contrat de gestion</span>
                                                            </a>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-4">
                                                        <div class="destination-item position-relative overflow-hidden mb-2">
                                                            <img class="img-fluid" src="<?=$app->getImage('contrat_gerance.jpg')?>" alt="" style="height: 100px !important;">
                                                            <a class="destination-overlay text-white text-decoration-none" href="" style="text-align: center;left:20px;right: 20px;top: 10px;bottom: 10px;">
                                                                <h5 class="text-white" style="margin-bottom: 5px;">Transaction</h5>
                                                                <span>Services de notaire</span>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                                <p class="mb-4">&nbsp;</p>
                                            </div>
                                        
                                    </div>
                                    
                                    
                                </div>
                                
                            </div>
                        </div>
                    </div>
                </div>
                
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top: 10px;">
                
            </div>
        </div>
    </div>
</div>
<!-- About End -->

<!-- Temoignage client Start -->
<?php include ($app->includeFile('list-temoignages')); ?>
<!-- Temoignage client End -->