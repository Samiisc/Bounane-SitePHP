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
            <div class="col-lg-3 col-md-3 col-sm-3 col-md-12" style="vertical-align: top;">
                <div class="accordion" id="accordionPanelsStayOpenExample" >
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="panelsStayOpen-headingOne">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseOne" aria-expanded="true" aria-controls="panelsStayOpen-collapseOne">
                                <span class="bi bi-filter-left"></span> Filtrer les résultats
                            </button>
                        </h2>
                        <div id="panelsStayOpen-collapseOne" class="accordion-collapse collapse show" aria-labelledby="panelsStayOpen-headingOne">
                            <div class="accordion-body">
                                <?php if(sizeof($this->Filtre)==0){ ?>
                                    <i>
                                        Le filtre sur les résultats n'est disponibles que si vous spécifiez un type d'annonces comme:<br/>
                                        <ol>
                                            <?php foreach ($this->Immobiliers as $key=>$value){ ?>
                                                <li> <i class="bi bi-check me-3"></i> <?=$value->typ_libelle?> </li>
                                            <?php } ?>
                                        </ol>
                                    </i>
                                <?php } else { ?>
                                    <form method="post">
                                      
                                        <input type="hidden" name="operation" value="<?=$this->ImmobiliersSearchForm->getOperation()?>"/>
                                        <input type="hidden" name="immobilier" value="<?=$this->ImmobiliersSearchForm->getImmobilier()?>"/>
                                        <input type="hidden" name="region" value="<?=$this->ImmobiliersSearchForm->getRegion()?>"/>
                                        <input type="hidden" name="ville" value="<?=$this->ImmobiliersSearchForm->getVille()?>"/>
                                        <input type="hidden" name="quartier" value="<?=$this->ImmobiliersSearchForm->getQuartier()?>"/>
                                        <input type="hidden" name="mntMin" value="<?=$this->ImmobiliersSearchForm->getMntMin()?>"/>
                                        <input type="hidden" name="mntMax" value="<?=$this->ImmobiliersSearchForm->getMntMax()?>"/>
                                        
                                        <?php foreach ($this->Immobiliers as $key=>$value) { ?>
                                            <?php if(isset($this->Filtre[$value->typ_libelle])){ ?>
                                                <input type="hidden" name="formName" value="ImmobiliersFiltre<?=$value->typ_libelle?>"/>
                                                <?php include ($app->includeFile('immobiliers-filtre-'. strtolower(trim($value->typ_libelle)))); ?> 
                                            <?php } ?>
                                        <?php } ?>
                                                
                                        <button id="btn-search" type="submit" style="margin-top: 10px;background: var(--LookAndFeel);border-color: var(--LookAndFeel);">
                                            <span class="bi bi-check mb-5"></span> Appliquer
                                        </button>
                                    </form>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-9 col-md-9 col-sm-9 col-xs-12" style="border:0px solid #000;">
                <!-- BREADCRUMB -->
                <div id="breadcrumb" class="section" style="margin-bottom: 10px;background: var(--LookAndFeel);color:white;">
                    <!-- container -->
                    <div class="container">
                        <!-- row -->
                        <div class="row">
                            <div class="col-md-12">
                                <ul class="breadcrumb-tree">
                                    <?=sizeof($this->Breadcrumb)==0 ? 'Affichage de...' : '';?>
                                    <?php foreach ($this->Breadcrumb as $key=>$value) { ?>
                                        <li class="breadcrumb-item"> <a href="#" onclick="reloadSearchResults(<?=$key?>)"><?=$value->libelle?></a> </li>
                                    <?php } ?>
                                </ul>
                                <span style="float: right;"><?=(sizeof($this->Annonces['Location'])+sizeof($this->Annonces['Vente'])+sizeof($this->Annonces['Achat']))?> résultat(s)</span>
                            </div>
                        </div>
                        <!-- /row -->
                    </div>
                    <!-- /container -->
		</div>
                
                <div class="container" style="padding-left: 0px; padding-right: 0px;">
                    <div class="row g-0 gx-5" style="">
                        <div class="col-lg-4" style="">
                            <div class="text-start mx-auto mb-5" data-wow-delay="0.1s">
                                <h4 class="mb-3" style="color:var(--LookAndFeel);font-size:20px;"> <span class="bi bi-list"> Liste des annonces</span></h4>
                            </div>
                        </div>
                        <div class="col-lg-8 text-start text-lg-end" data-wow-delay="0.1s" style="padding-right: 15px;">
                            <ul class="nav nav-pills justify-content-end mb-3" id="pills-tab" role="tablist">
                                <li class="nav-item me-2" role="presentation">
                                    <button class="nav-link active" id="pills-locations-tab" data-bs-toggle="pill" data-bs-target="#pills-locations" type="button" role="tab" aria-controls="pills-locations" aria-selected="true">Locations (<?=sizeof($this->Annonces['Location'])?>)</button>
                                </li>
                                <li class="nav-item me-2" role="presentation">
                                    <button class="nav-link" id="pills-ventes-tab" data-bs-toggle="pill" data-bs-target="#pills-ventes" type="button" role="tab" aria-controls="pills-ventes" aria-selected="false">Ventes (<?=sizeof($this->Annonces['Vente'])?>)</button>
                                </li>
                                <li class="nav-item me-2" role="presentation">
                                    <button class="nav-link" id="pills-achats-tab" data-bs-toggle="pill" data-bs-target="#pills-achats" type="button" role="tab" aria-controls="pills-achats" aria-selected="false">Annonces clients (<?=sizeof($this->Annonces['Achat'])?>)</button>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="tab-content" id="pills-tabContent">
                        <div id="pills-locations" class="tab-pane fade show active" role="tabpanel" aria-labelledby="pills-locations-tab">
                            <div class="row g-4">
                                <?php 
                                    foreach ($this->Annonces['Location'] as $key=>$value){ 
                                        if(!in_array($value->ann_ident, $this->IdsAnnCli)) {
                                            $value->typ_libelle = ucfirst(strtolower($value->typ_libelle)).' à louer';
                                            include ($app->includeFile('immobiliers-annonce')); 
                                        }
                                    } 
                                ?>
                            </div>
                        </div>
                        <div id="pills-ventes" class="tab-pane fade" role="tabpanel" aria-labelledby="pills-ventes-tab">
                            <div class="row g-4">
                                <?php 
                                    foreach ($this->Annonces['Vente'] as $key=>$value){ 
                                        if(!in_array($value->ann_ident, $this->IdsAnnCli)) {
                                            $value->typ_libelle = ucfirst($value->typ_libelle).' à vendre';
                                            include ($app->includeFile('immobiliers-annonce')); 
                                        }
                                    } 
                                ?>
                            </div>
                        </div>
                        <div id="pills-achats" class="tab-pane fade" role="tabpanel" aria-labelledby="pills-achats-tab">
                            <div class="row g-4">
                                <?php 
                                    foreach ($this->Annonces['Achat'] as $key=>$value){ 
                                        if(in_array($value->ann_ident, $this->IdsAnnCli)) { 
                                            $value->typ_image = $value->ann_image;
                                            $value->typ_libelle = 'Cherche '.strtolower($value->typ_libelle).' à vendre';
                                            include ($app->includeFile('immobiliers-annonce')); 
                                        }
                                    } 
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
</div>
<!-- About End -->
<!-- Section alertes annonces -->
<!-- Alert annonces -->
<div class="container-xxl py-5" style="padding-bottom: 0px !important;border-bottom: 3px solid var(--LookAndFeel);background: #edf1ff;border-top: 2px solid #E4E7ED;">
    <div class="container">
        <?php include ($app->includeFile('immobiliers-alertes')); ?>
    </div>
</div>

