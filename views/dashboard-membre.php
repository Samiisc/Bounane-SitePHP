<!-- Page Heading -->

    
    <!-- Begin Page Content -->
    <div class="container-fluid">

        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h4 mb-0 text-gray-800">
                <?php if(sizeof($this->Bredcrum['Tableau de bord'])>0) {?>
                    <span class="bi bi-chevron-double-right"></span> <a href="<?=$app->getLink($this->Bredcrum['Tableau de bord']['route'],'espace-membre',array('PParam'=>array($this->Bredcrum['Tableau de bord']['application'])))?>"> Tableau de bord </a>
                    <?php if(isset($this->Bredcrum['Tableau de bord']['view']) && $this->Bredcrum['Tableau de bord']['view']!='espace-membre') {?>
                    <span class="bi bi-chevron-double-right"></span> <a href="<?=$app->getLink($this->Bredcrum['Tableau de bord']['route'],$this->Bredcrum['Tableau de bord']['view'],array('PParam'=>array($this->Bredcrum['Tableau de bord']['application'])))?>"> <?= ucfirst($this->Bredcrum['Tableau de bord']['view'])?> </a>
                    <?php } ?>
                    <?php if(isset($this->Bredcrum['Tableau de bord']['commande']) && $this->Bredcrum['Tableau de bord']['commande'] !='') {?>
                        <span class="bi bi-chevron-double-right"></span> <a href="<?=$app->getLink($this->Bredcrum['Tableau de bord']['route'],$this->Bredcrum['Tableau de bord']['view'],array('PParam'=>array($this->Bredcrum['Tableau de bord']['application'],$this->Bredcrum['Tableau de bord']['commande'])))?>"> <?=ucfirst($this->Bredcrum['Tableau de bord']['commande'])?> </a>
                    <?php } ?>
                <?php } ?>
            </h1>
            <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                class="fas fa-download fa-sm text-white-50"></i> Generate Report
            </a>
        </div>

        <!-- Content Row -->
        <?php if($app->getRoute()->getViewName()=='espace-membre') { ?>
        <div class="row">
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-primary shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                    Accueil & orientations
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    <span class="badge bg-danger" style="border-radius: 20px;"><?=$this->Compteur->nbrOrientations?></span> <span style="color:rosybrown;">Demandes</span>
                                </div> 
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-edit fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-info shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                    Préinscriptions
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    <span class="badge bg-danger" style="border-radius: 20px;"><?=$this->Compteur->nbrPreinscriptions?></span> <span style="color:rosybrown;">Demandes</span>
                                </div> 
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-edit fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-success shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                    Demandes de visas
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    <span class="badge bg-danger" style="border-radius: 20px;"><?=$this->Compteur->nbrVisas?></span> <span style="color:rosybrown;">Demandes</span>
                                </div> 
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-edit fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-warning shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                    Bourses & aides
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    <span class="badge bg-danger" style="border-radius: 20px;"><?=$this->Compteur->nbrBourses?></span> <span style="color:rosybrown;">Demandes</span>
                                </div> 
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-edit fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-danger shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                    Billets d'avion
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    <span class="badge bg-danger" style="border-radius: 20px;"><?=$this->Compteur->nbrBillets?></span> <span style="color:rosybrown;">Demandes</span>
                                </div> 
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-edit fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-dark shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                    Logements
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    <span class="badge bg-danger" style="border-radius: 20px;"><?=$this->Compteur->nbrLogements?></span> <span style="color:rosybrown;">Demandes</span>
                                </div> 
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-edit fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php } ?>
        <?php if($app->getRoute()->getViewName()=='demande-orientation') { ?>
            <?php if(!is_null($this->listOrientations)) { ?>
                <!-- DataTales Example -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <span class="fa fa-list" style="color:#E74A3B;"></span> Historique de vos demandes d'orientations
                        </h6>
                    </div>
                        <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>N°</th>
                                        <th>Votre dipôme</th>
                                        <th>Spécialité</th>
                                        <th>Niveau actuel</th>
                                        <th>Pays choisi</th>
                                        <th>Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($this->listOrientations as $k=>$v) { ?>
                                        <tr>
                                            <th><?=$k+1?></th>
                                            <th><?=$v->eto_diplome?></th>
                                            <th><?=$v->eto_specialite?></th>
                                            <th><?=$v->eto_niveau?></th>
                                            <th><?=$v->eto_pays?></th>
                                            <th><?=$v->eto_date_creation?></th>
                                            <th></th>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            <?php } ?>
        <?php } ?>
        
    </div>

