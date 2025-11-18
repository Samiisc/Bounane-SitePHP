<!-- Carousel Start -->
<div class="container-fluid px-0 mb-5">
    <?php include ($app->includeFile('falcon-slider')); ?>
</div>
<!-- Carousel End -->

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
                            <div class="row g-4" style="padding-top: 15px;">
                                
                                <div class="col-ld-12" style="padding: 0px;">
                                    <?php include ($app->includeFile('system-contact-bandeau')); ?>
                                </div>
                                
                                <hr style="color: var(--LookAndFeel);margin-top:5px;"/>
                                
                                <div class="col-lg-12" style="padding: 0px;">
                                    <?php include ($app->includeFile('etudes-articles-slider')); ?>
                                </div>

                                <div class="col-lg-12"style="margin-top: 10px;padding: 0px;font-size: 14px;">
                                    <div style="background: #f89c0e;border:1px solid red;">
                                        <div style="padding: 10px;">
                                            <form method="post" id="SelectPaysForm">
                                                <input type="hidden" name="formName" value="SelectPaysForm"/>
                                                <select name="payscible" id="payscible" class="chosen-select" style="width:100%;border-color:#f89c0e;" onchange="javascript:validateChangePays(<?=$this->EtudesFormPreinscription->getPaysdestination()?>)">
                                                    <option value="0">Selectionnez le pays pour voir la liste des documents requis</option>
                                                    <?php foreach ($this->Pays as $key=>$value) {?>
                                                        <option value="<?=$value->pay_ident?>" <?=$value->pay_ident==$this->EtudesFormPreinscription->getPaysdestination() ? 'selected':''?>><?=$value->pay_libelle?></option>
                                                    <?php } ?>
                                                </select>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                
                                <?php if(!empty($this->EtudesFormPreinscription->getPaysdestination())){ ?>
                                    <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                                        <?php foreach ($this->Cycles as $key=>$value) {?>
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link <?=$key==0 ? 'active':''?>" id="pills-<?=$key?>-tab" data-bs-toggle="pill" data-bs-target="#pills-<?=$key?>" type="button" role="tab" aria-controls="pills-<?=$key?>" aria-selected="true"><?=$value->etc_libelle?></button>
                                            </li>
                                        <?php } ?>
                                    </ul>
                                    <div class="tab-content" id="pills-tabContent" style="margin-top: 0px;padding: 0px;">
                                        <?php foreach ($this->Cycles as $key=>$value) {?>
                                        <div class="tab-pane fade show <?=$key==0 ? 'active':''?>" id="pills-<?=$key?>" role="tabpanel" aria-labelledby="pills-<?=$key?>-tab">
                                            <div class="row">
                                                <?php if(isset($this->Niveaux[$value->etc_ident])){ ?>
                                                    <?php foreach ($this->Niveaux[$value->etc_ident] as $cle=>$valeur) {?>
                                                        <div class="col-md-6 col-lg-6 col-sm-4" style="margin-bottom: 0px;">                                                            
                                                            <div class="accordion" id="accordionExample<?=$cle?>">
                                                                <div class="accordion-item" style="border:0px;">
                                                                    <h2 class="accordion-header" id="heading<?=$cle?>">
                                                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?=$cle?>" aria-expanded="false" aria-controls="collapse<?=$cle?>" style="color: var(--LookAndFeel);margin-bottom: 10px;border: 1px solid var(--LookAndFeel);">
                                                                            <span class="fa fa-chevron-circle-right"></span>&nbsp;<?=$valeur->niv_libelle;?>
                                                                        </button>
                                                                    </h2>
                                                                    <div id="collapse<?=$cle?>" class="accordion-collapse collapse" aria-labelledby="heading<?=$cle?>" data-bs-parent="#accordionExample<?=$cle?>">
                                                                        <div class="accordion-body" style="padding: 5px;">
                                                                            <?php if(isset($this->Conditions[$valeur->niv_code])){ ?>
                                                                                <?php foreach ($this->Conditions[$valeur->niv_code] as $k=>$val) {?>
                                                                                    <div style="font-size: 9pt;"><i class="fa fa-check text-primary me-2"></i> <?=$val['eco_libelle']?></div>
                                                                                <?php } ?>
                                                                            <?php } ?>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    <?php } ?>
                                                <?php } ?>
                                            </div>
                                        </div>
                                        <?php } ?>
                                    </div>
                                <?php } ?>
                                
                                <div class="col-lg-12"style="margin-top: 5px;padding: 0px;">
                                    <ul class="nav nav-tabs" id="nav-tab" role="tablist" style="border-color: white;">
                                        <li class="nav-item" style="width:100%;text-align: center;">
                                            <a class="nav-link active" id="nav-preins-tab" data-bs-toggle="tab" data-bs-target="#nav-preins" type="button" role="tab" aria-controls="nav-preins" aria-selected="true" style="background: var(--LookAndFeel);color:white;border-color: var(--LookAndFeel);border-bottom-color: #FFF;">
                                                <span class="fa fa-edit"></span> Formulaire de pré-inscription 
                                            </a>
                                            <div style="border-top:0px solid white;margin-top: 3px;margin-bottom: 3px;padding-top: 3px;background: #F36C00;padding: 3px;border-radius: 5px;">
                                                <span style="color:white;font-size: 16px;"><i class="fa fa-info-circle"></i> Assurez-vous de disposer des frais de dossier dans un compte Ria, Western Union, Orange Money ou Wave</span>
                                            </div>
                                        </li>
                                    </ul>
                                    <div class="tab-content" id="nav-tabContent1">
                                        <div class="tab-pane fade show active" id="nav-preins" role="tabpanel" aria-labelledby="nav-preins-tab" style="padding: 20px;border:1px solid var(--LookAndFeel);">
                                            <!-- formulaire demande de preinscriptions -->
                                            <?php include ($app->includeFile('etudes-form-preinscriptions')); ?>
                                            <!-- formulaire demande de preinscriptions -->
                                            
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