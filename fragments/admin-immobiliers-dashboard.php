<div class="row">
    <div class="tab-content col-lg-12" id="v-pills-tabContent" style="border: 0px solid red;width:100%;">
        
        <?php if(!is_null($app->inputGets()->get('typeObjet')) && !empty($app->inputGets()->get('typeObjet')) && !in_array($app->inputGets()->get('typeObjet'), array('annonces','terrains','materiels','localisations'))) { ?>
        <div class="card shadow mb-4 accordion" id="accordionExample">
            <div class="accordion-item">
                <h2 class="card-header py-3 accordion-header" id="headingOne">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne" style="background: #F8F9FC;">
                        <span class="fa fa-edit" style="color:#E74A3B;"></span> Création / Modification
                    </button>
                </h2>
                <div id="collapseOne" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                    <div class="card-body accordion-body">
                  
                        <form method="post" name="AdminOperationsForm">
                            <input type="hidden" name="formName" value=""/>
                            <input type="hidden" name="ident" vale="0"/>
                            <div class="row">

                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                    <fieldset>
                                        <legend style="color:var(--LookAndFeel);text-align: left;font-size: 13px;">Prénom</legend>
                                        <input type="text" name="prenom" id="prenom" class="form-control" value="" aria-describedby="Prenom" style="height: 33px;margin-bottom: 0px;width: 100%;">
                                    </fieldset>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                    <fieldset>
                                        <legend>Nom</legend>
                                        <input type="text" name="nom" id="nom" class="form-control" value="" aria-describedby="Prenom" style="height: 33px;margin-bottom: 0px;width: 100%;">
                                    </fieldset>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                    <fieldset>
                                        <legend>E-mail</legend>
                                        <input type="email" name="login" id="login" class="form-control" value="" aria-describedby="Prenom" style="height: 33px;margin-bottom: 0px;width: 100%;">
                                    </fieldset>
                                </div>
                                <div class="col-lg-9 col-md-9 col-sm-9 col-xs-12" style="text-align: right;margin-bottom: 5px;">
                                    <button type="button" class="btn px-5 mt-3" id="AdmRenvMessIns" style="background:var(--LookAndFeel);color:white;"> 
                                        <i class="fa-solid fa-envelope-circle-check"></i> Renvoyer le mail d'inscription 
                                    </button>
                                </div>
                                
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="text-align: right;margin-bottom: 5px;">
                                    <button type="submit" class="btn px-5 mt-3" style="background:var(--LookAndFeel);color:white;width: 100%;">
                                        <i class="fa-regular fa-floppy-disk"></i> Enregistrer
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php } ?>
                
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <span class="<?=(empty($app->inputGets()->get('typeObjet')) || in_array($app->inputGets()->get('typeObjet'), array('materiels','localisations','annonces','terrains'))) ? 'fa fa-cogs' : 'fa fa-list' ?>" style="color:#E74A3B;"></span> <?=$this->Titre?>
                </h6>
            </div>
            <div class="card-body">
            <?php if(!empty($app->inputGets()->get('typeObjet'))) { ?>
                <?php if($app->inputGets()->get('typeObjet')=='annonces') { ?>
                <div class="row">
                    <div class="col-xl-3 col-md-6 mb-2" style="margin-top: 10px;">
                        <div class="card border-left-success shadow h-5 py-2">
                            <div class="card-body" style="padding:5px;">
                                <div class="row no-gutters align-items-center">
                                    <div class="col-auto">
                                        <i class="fa-solid fa-bell fa-2x text-gray-300"  style="color:#61C98B;"></i>
                                    </div>
                                    <div class="col mr-3">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Annonces</div>
                                        <div class="h6 mb-0 font-weight-bold text-gray-800">
                                            <span class="badge bg-danger" style="border-radius: 18px;">0</span> 
                                            <a href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'annonces-bailleurs')));?>">
                                                <span style="color:rosybrown;font-size: 16px;">Offres fournisseurs</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-2" style="margin-top: 10px;">
                        <div class="card border-left-success shadow h-5 py-2">
                            <div class="card-body" style="padding:5px;">
                                <div class="row no-gutters align-items-center">
                                    <div class="col-auto">
                                        <i class="fa-solid fa-bell fa-2x text-gray-300"  style="color:#61C98B;"></i>
                                    </div>
                                    <div class="col mr-3">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Annonces</div>
                                        <div class="h6 mb-0 font-weight-bold text-gray-800">
                                            <span class="badge bg-danger" style="border-radius: 18px;">0</span> 
                                            <a href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'annonces-clients')));?>">
                                                <span style="color:rosybrown;font-size: 16px;">Demandes clients</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php } elseif($app->inputGets()->get('typeObjet')=='materiels') { ?>
                    <div class="row">
                        <div class="col-xl-3 col-md-6 mb-2" style="margin-top: 10px;">
                            <div class="card border-left-success shadow h-5 py-2">
                                <div class="card-body" style="padding:5px;">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col-auto">
                                            <i class="fa-solid fa-toolbox fa-2x text-gray-300"  style="color:#61C98B;"></i>
                                        </div>
                                        <div class="col mr-3">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Matériels</div>
                                            <div class="h6 mb-0 font-weight-bold text-gray-800">
                                                <span class="badge bg-danger" style="border-radius: 18px;">0</span> 
                                                <a href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'materiels-en-location')));?>">
                                                    <span style="color:rosybrown;font-size: 16px;">Offres de location</span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6 mb-2" style="margin-top: 10px;">
                            <div class="card border-left-success shadow h-5 py-2">
                                <div class="card-body" style="padding:5px;">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col-auto">
                                            <i class="fa-solid fa-toolbox fa-2x text-gray-300"  style="color:#61C98B;"></i>
                                        </div>
                                        <div class="col mr-3">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Matériels</div>
                                            <div class="h6 mb-0 font-weight-bold text-gray-800">
                                                <span class="badge bg-danger" style="border-radius: 18px;">0</span> 
                                                <a href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'demandes-de-materiels')));?>">
                                                    <span style="color:rosybrown;font-size: 16px;">Demandes location</span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php } elseif($app->inputGets()->get('typeObjet')=='terrains') { ?>
                    <div class="row">
                        <div class="col-xl-3 col-md-6 mb-2" style="margin-top: 10px;">
                            <div class="card border-left-success shadow h-5 py-2">
                                <div class="card-body" style="padding:5px;">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col-auto">
                                            <i class="fa-solid fa-mountain-sun fa-2x text-gray-300"  style="color:#61C98B;"></i>
                                        </div>
                                        <div class="col mr-3">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Terrains</div>
                                            <div class="h6 mb-0 font-weight-bold text-gray-800">
                                                <span class="badge bg-danger" style="border-radius: 18px;">0</span> 
                                                <a href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'nature-de-terrains')));?>">
                                                    <span style="color:rosybrown;font-size: 16px;">Natures terrains</span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6 mb-2" style="margin-top: 10px;">
                            <div class="card border-left-success shadow h-5 py-2">
                                <div class="card-body" style="padding:5px;">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col-auto">
                                            <i class="fa-solid fa-mountain-sun fa-2x text-gray-300"  style="color:#61C98B;"></i>
                                        </div>
                                        <div class="col mr-3">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Terrains</div>
                                            <div class="h6 mb-0 font-weight-bold text-gray-800">
                                                <span class="badge bg-danger" style="border-radius: 18px;">0</span> 
                                                <a href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'type-de-proprietes')));?>">
                                                    <span style="color:rosybrown;font-size: 16px;">Types propriétés</span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6 mb-2" style="margin-top: 10px;">
                            <div class="card border-left-success shadow h-5 py-2">
                                <div class="card-body" style="padding:5px;">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col-auto">
                                            <i class="fa-solid fa-mountain-sun fa-2x text-gray-300"  style="color:#61C98B;"></i>
                                        </div>
                                        <div class="col mr-3">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Terrains</div>
                                            <div class="h6 mb-0 font-weight-bold text-gray-800">
                                                <span class="badge bg-danger" style="border-radius: 18px;">0</span> 
                                                <a href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'type-de-valorisations')));?>">
                                                    <span style="color:rosybrown;font-size: 16px;">Type valorisations</span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php }  else { ?>
                    <table id="datatable" class="table table-striped table-bordered" style="width:100%">
                        <?php if($app->inputGets()->get('typeObjet')=='utilisateurs') { ?>
                        <thead>
                            <tr>
                                <th scope="col" style="text-align: center;width:5%;">N°</th>
                                <th scope="col">Prénom</th>
                                <th scope="col">Nom</th>
                                <th scope="col">Inscription</th>
                                <th scope="col">E-mail</th>
                                <th scope="col" style="text-align: center;width:9%;">Activités</th>
                                <th scope="col" style="text-align: center;width:9%;">Actions</th>
                                <th scope="col" style="text-align: center;width:5%;">Actif</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($this->Utilisateurs as $key=>$value){ ?>
                                <tr>
                                    <td style="text-align: center;width:5%;"><?=$value['mem_ident']?></td>
                                    <td><?=$value['mem_prenom']?></td>
                                    <td><?=$value['mem_nom']?></td>
                                    <td><?=$value['mem_dateins']?></td>
                                    <td><?=$value['mem_email']?></td>
                                    <td style="text-align: center;"><?=($value['activity']==1 ? '<i class="fa fa-check" style="color:green"></i>' : '<i class="fa fa-remove" style="color:red"></i>')?></td>
                                    <td style="text-align: center;">
                                        <button type="button" class="btn btn-warning" id="displayTypeImmobiliers" onclick="AdmLoadSingleRecord('<?=$value['mem_ident']?>')" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Modifier" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;">
                                            <i class="fa fa-edit" style="color:white"></i>
                                        </button>
                                        <button type="button" class="btn btn-danger" id="displayUser" onclick="AdmDeleteSingleRecord('<?=$value['mem_ident']?>')" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Supprimer" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;">
                                            <i class="fa fa-trash" style="color:white"></i>
                                        </button>
                                    </td>
                                    <td style="text-align: center;">
                                        <div class="form-check form-switch" style="display: inline-block;" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Activer / désactiver">
                                            <input type="checkbox" value="1" name="<?='statutActif'.$value['mem_ident']?>" role="switch"  class="form-check-input" id="<?='statutActif'.$value['mem_ident']?>" onChange="AdmChangeStatut('<?=$value['mem_ident']?>','mem_actif')" <?=(!empty($value['mem_actif']) ? 'checked' : '')?> style="width: 40px;height: 20px;border-color: var(--LookAndFeel);"/>
                                        </div>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                        <?php } elseif($app->inputGets()->get('typeObjet')=='pays'){ ?>
                        <thead>
                            <tr>
                                <th scope="col" style="text-align: center;width:5%;">N°</th>
                                <th scope="col">Libellé</th>
                                <th scope="col" style="text-align: center;width:14%;">Actions</th>
                                <th scope="col" style="text-align: center;width:7%;">Actif</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($this->Pays as $key=>$value){ ?>
                                <tr>
                                    <td style="text-align: center;"><?=$value['pay_ident']?></td>
                                    <td><?=$value['pay_libelle']?></td>
                                    <td style="text-align: center;">
                                        <a href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'regions'),'RParam'=>array($value['pay_ident'])))?>" class="btn btn-success" id="displayTypeImmobiliers" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Liste des régions">
                                            <i class="fa fa-list-numeric" style="color:white"></i>
                                        </a>
                                        <button type="button" class="btn btn-info" id="displayTypeImmobiliers" onclick="AdmDisplaySingleRecord('<?=$this->Application?>','<?=$app->inputGets()->get('typeObjet')?>','<?=$value['pay_ident']?>')" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Visualiser" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;">
                                            <i class="fa fa-eye" style="color:white"></i>
                                        </button>
                                        <button type="button" class="btn btn-warning" id="displayTypeImmobiliers" onclick="AdmLoadSingleRecord('<?=$this->Application?>','<?=$app->inputGets()->get('typeObjet')?>','<?=$value['pay_ident']?>')" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Modifier" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;">
                                            <i class="fa fa-edit" style="color:white"></i>
                                        </button>
                                        <button type="button" class="btn btn-danger" id="displayUser" onclick="AdmDeleteSingleRecord('<?=$this->Application?>','<?=$app->inputGets()->get('typeObjet')?>','<?=$value['pay_ident']?>')" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Supprimer">
                                            <i class="fa fa-trash" style="color:white"></i>
                                        </button>
                                    </td>
                                    <td style="text-align: center;">
                                        <div class="form-check form-switch" style="display: inline-block;" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Activer / désactiver">
                                            <input type="checkbox" value="1" name="<?='statutActif'.$value['pay_ident']?>" role="switch"  class="form-check-input" id="<?='statutActif'.$value['pay_ident']?>" onChange="AdmChangeStatut('<?=$this->Application?>','<?=$app->inputGets()->get('typeObjet')?>','<?=$value['pay_ident']?>','pay_etudes')" <?=(!empty($value['pay_etudes']) ? 'checked' : '')?> style="width: 40px;height: 20px;border-color: var(--LookAndFeel);"/>
                                        </div>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                        <?php } elseif($app->inputGets()->get('typeObjet')=='type-immobiliers'){ ?>
                        <thead>
                            <tr>
                                <th scope="col" style="text-align: center;width:5%;">N°</th>
                                <th scope="col" style="width:15%;">Libelé</th>
                                <th scope="col">Commentaires</th>
                                <th scope="col" style="text-align: center;width:5%;">Actif</th>
                                <th scope="col" style="text-align: center;width:10%;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($this->typeImmobiliers as $key=>$value){ ?>
                                <tr>
                                    <td style="text-align: center;"><?=$value['typ_ident']?></td>
                                    <td><?=$value['typ_libelle']?></td>
                                    <td><?=$value['typ_commentaires']?></td>
                                    <td style="text-align: center;">
                                        <div class="form-check form-switch" style="display: inline-block;">
                                            <input type="checkbox" value="1" name="activeTypeImmobiliers" role="switch"  class="form-check-input" id="statut" <?=($value['typ_actif']==1 ? 'checked' : '')?> style="width: 40px;height: 20px;border-color: var(--LookAndFeel);"/>
                                        </div>
                                    </td>
                                    <td style="text-align: center;">
                                        <button type="button" class="btn btn-info" id="displayTypeImmobiliers" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;">
                                            <i class="fa fa-edit" style="color:white"></i>
                                        </button>
                                        <button type="button" class="btn btn-danger" id="deleteTypeImmobiliers" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;">
                                            <i class="fa fa-trash" style="color:white"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                        <?php } elseif($app->inputGets()->get('typeObjet')=='type-annonces'){ ?>
                        <thead>
                            <tr>
                                <th scope="col" style="text-align: center;width:5%;">N°</th>
                                <th scope="col">Libelé</th>
                                <th scope="col" style="text-align: center;width:10%;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($this->typeAnnonces as $key=>$value){ ?>
                                <tr>
                                    <td style="text-align: center;"><?=$value['nat_ident']?></td>
                                    <td><?=$value['nat_libelle']?></td>
                                    <td style="text-align: center;">
                                        <button type="button" class="btn btn-info" id="displayTypeImmobiliers" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;">
                                            <i class="fa fa-edit" style="color:white"></i>
                                        </button>
                                        <button type="button" class="btn btn-danger" id="deleteTypeImmobiliers" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;">
                                            <i class="fa fa-trash" style="color:white"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                        <?php } elseif($app->inputGets()->get('typeObjet')=='annonces-bailleurs'){ ?>
                        <thead>
                            <tr>
                                <th scope="col"  style="text-align: center;width:5%;">N°</th>
                                <th scope="col"  style="width:10%;">Création</th>
                                <th scope="col">Auteur</th>
                                <th scope="col"  style="width:15%;">E-mail</th>
                                <th scope="col"  style="width:12%;">Téléphone</th>
                                <th scope="col"  style="width:10%;">Type</th>
                                <th scope="col"  style="width:11%;">Nature</th>
                                <th scope="col"  style="text-align: center;width:5%;">Actif</th>
                                <th scope="col"  style="text-align: center;width:10%;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($this->annoncesBailleurs as $key=>$value){ ?>
                                <tr>
                                    <td style="text-align: center;width:5%;"><?=$value['ann_ident']?></td>
                                    <td><?=date_format(date_create($value['ann_creation']),'d-m-Y')?></td>
                                    <td><?=$value['mem_prenom'].' '.$value['mem_nom']?></td>
                                    <td><?=$value['mem_email']?></td>
                                    <td><?=($value['ann_numero1']!=0 ? $value['ann_numero1'] : ($value['ann_numero2']==0 ? 0 : $value['ann_numero2']))?></td>
                                    <td><?=$value['nat_libelle']?></td>
                                    <td><?=$value['typ_libelle']?></td>
                                    <td>
                                       <div class="form-check form-switch" style="display: inline-block;">
                                            <input type="checkbox" value="1" name="activeUser" role="switch"  class="form-check-input" id="statut" <?=($value['ann_actif']==1 ? 'checked' : '')?> style="width: 40px;height: 20px;border-color: var(--LookAndFeel);"/>
                                        </div> 
                                    </td>
                                    <td style="text-align: center;">
                                        <button type="button" class="btn btn-info" id="displayUser" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;">
                                            <i class="fa fa-edit" style="color:white"></i>
                                        </button>
                                        <button type="button" class="btn btn-danger" id="deleteUser" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;">
                                            <i class="fa fa-trash" style="color:white"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                        <?php } elseif($app->inputGets()->get('typeObjet')=='annonces-clients'){ ?>
                        <thead>
                            <tr>
                                <th scope="col" style="text-align: center;width:5%;">N°</th>
                                <th scope="col" style="width:10%;">Création</th>
                                <th scope="col">Auteur</th>
                                <th scope="col" style="width:15%;">E-mail</th>
                                <th scope="col" style="width:12%;">Téléphone</th>
                                <th scope="col" style="width:10%;">Type</th>
                                <th scope="col" style="width:12%;">Nature</th>
                                <th scope="col" style="text-align: center;width:5%;">Actif</th>
                                <th scope="col" style="text-align: center;width:10%;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($this->annoncesClients as $key=>$value){ ?>
                                <tr>
                                    <td style="text-align: center;width:5%;"><?=$value['ann_ident']?></td>
                                    <td><?=date_format(date_create($value['ann_creation']),'d-m-Y')?></td>
                                    <td><?=$value['mem_prenom'].' '.$value['mem_nom']?></td>
                                    <td><?=$value['mem_email']?></td>
                                    <td><?=($value['ann_numero1']!=0 ? $value['ann_numero1'] : ($value['ann_numero2']==0 ? 0 : $value['ann_numero2']))?></td>
                                    <td><?=$value['nat_libelle']?></td>
                                    <td><?=$value['typ_libelle']?></td>
                                    <td>
                                       <div class="form-check form-switch" style="display: inline-block;">
                                            <input type="checkbox" value="1" name="activeUser" role="switch"  class="form-check-input" id="statut" <?=($value['ann_actif']==1 ? 'checked' : '')?> style="width: 40px;height: 20px;border-color: var(--LookAndFeel);"/>
                                        </div> 
                                    </td>
                                    <td style="text-align: center;">
                                        <button type="button" class="btn btn-info" id="displayUser" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;">
                                            <i class="fa fa-edit" style="color:white"></i>
                                        </button>
                                        <button type="button" class="btn btn-danger" id="deleteUser" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;">
                                            <i class="fa fa-trash" style="color:white"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                        <?php } elseif($app->inputGets()->get('typeObjet')=='nature-de-terrains'){ ?>
                        <thead>
                            <tr>
                                <th scope="col" style="text-align: center;width:5%;">N°</th>
                                <th scope="col">Libelé</th>
                                <th scope="col" style="text-align: center;width:10%;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($this->natureTerrains as $key=>$value){ ?>
                                <tr>
                                    <td style="text-align: center;"><?=$value['itn_ident']?></td>
                                    <td><?=$value['itn_libelle']?></td>
                                    <td style="text-align: center;">
                                        <button type="button" class="btn btn-info" id="displayTypeImmobiliers" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;">
                                            <i class="fa fa-edit" style="color:white"></i>
                                        </button>
                                        <button type="button" class="btn btn-danger" id="deleteTypeImmobiliers" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;">
                                            <i class="fa fa-trash" style="color:white"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                        <?php } elseif($app->inputGets()->get('typeObjet')=='type-de-proprietes'){ ?>
                        <thead>
                            <tr>
                                <th scope="col" style="text-align: center;width:5%;">N°</th>
                                <th scope="col">Libelé</th>
                                <th scope="col" style="text-align: center;width:10%;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($this->proprieteTerrains as $key=>$value){ ?>
                                <tr>
                                    <td style="text-align: center;"><?=$value['itp_ident']?></td>
                                    <td><?=$value['itp_libelle']?></td>
                                    <td style="text-align: center;">
                                        <button type="button" class="btn btn-info" id="displayTypeImmobiliers" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;">
                                            <i class="fa fa-edit" style="color:white"></i>
                                        </button>
                                        <button type="button" class="btn btn-danger" id="deleteTypeImmobiliers" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;">
                                            <i class="fa fa-trash" style="color:white"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                        <?php } elseif($app->inputGets()->get('typeObjet')=='type-de-valorisations'){ ?>
                        <thead>
                            <tr>
                                <th scope="col" style="text-align: center;width:5%;">N°</th>
                                <th scope="col">Libelé</th>
                                <th scope="col" style="text-align: center;width:10%;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($this->valorisationTerrains as $key=>$value){ ?>
                                <tr>
                                    <td style="text-align: center;"><?=$value['itv_ident']?></td>
                                    <td><?=$value['itv_libelle']?></td>
                                    <td style="text-align: center;">
                                        <button type="button" class="btn btn-info" id="displayTypeImmobiliers" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;">
                                            <i class="fa fa-edit" style="color:white"></i>
                                        </button>
                                        <button type="button" class="btn btn-danger" id="deleteTypeImmobiliers" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;">
                                            <i class="fa fa-trash" style="color:white"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                        <?php } elseif($app->inputGets()->get('typeObjet')=='declaration-de-biens'){ ?>
                        <thead>
                            <tr>
                                <th scope="col" style="text-align: center;width:5%;">N°</th>
                                <th scope="col">Création</th>
                                <th scope="col">Auteur</th>
                                <th scope="col">E-mail</th>
                                <th scope="col">Téléphone</th>
                                <th scope="col">Type</th>
                                <th scope="col" style="width:12%;">Nature</th>
                                <th scope="col" style="text-align: center;width:5%;">Approb.</th>
                                <th scope="col" style="text-align: center;width:10%;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($this->declarationBiens as $key=>$value){ ?>
                                <tr>
                                    <td style="text-align: center;width:5%;"><?=$value['dec_ident']?></td>
                                    <td><?=date_format(date_create($value['dec_creation']),'d-m-Y')?></td>
                                    <td><?=$value['dec_bailleur_prenom'].' '.$value['dec_bailleur_nom']?></td>
                                    <td><?=$value['dec_bailleur_adresse_email']?></td>
                                    <td><?=($value['dec_bailleur_telephone']!=0 ? $value['dec_bailleur_telephone'] : ($value['dec_bailleur_contact1_telephone']==0 ? 0 : $value['dec_bailleur_contact1_telephone']))?></td>
                                    <td><?=$value['nat_libelle']?></td>
                                    <td><?=$value['typ_libelle']?></td>
                                    <td style="text-align: center;">
                                        <?=($value['dec_bailleur_approbation']==1 ? '<i class="fa fa-check-circle" style="color:green"></i>' : '<i class="fa fa-remove" style="color:red"></i>')?>
                                    </td>
                                    <td style="text-align: center;">
                                        <button type="button" class="btn btn-info" id="displayUser" data-bs-toggle="tooltip" data-bs-placement="top" title="Modifier" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;">
                                            <i class="fa fa-edit" style="color:white"></i>
                                        </button>
                                        <button type="button" class="btn btn-danger" id="deleteUser" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;">
                                            <i class="fa fa-trash" style="color:white"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                        <?php } elseif($app->inputGets()->get('typeObjet')=='materiels-en-location'){ ?>
                        <thead>
                            <tr>
                                <th scope="col" style="text-align: center;width:5%;">N°</th>
                                <th scope="col">Type matériel</th>
                                <th scope="col">Libellé</th>
                                <th scope="col">Descriptions</th>
                                <th scope="col" style="text-align: center;width:10%;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($this->materielLocation as $key=>$value){ ?>
                                <tr>
                                    <td style="text-align: center;"><?=$value['mat_ident']?></td>
                                    <td><?=$value['mat_type']?></td>
                                    <td><?=$value['mat_libelle']?></td>
                                    <td><?=$value['mat_description']?></td>
                                    <td style="text-align: center;">
                                        <button type="button" class="btn btn-info" id="displayTypeImmobiliers" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;">
                                            <i class="fa fa-edit" style="color:white"></i>
                                        </button>
                                        <button type="button" class="btn btn-danger" id="deleteTypeImmobiliers" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;">
                                            <i class="fa fa-trash" style="color:white"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                        <?php } elseif($app->inputGets()->get('typeObjet')=='demandes-de-materiels'){ ?>
                        <thead>
                            <tr>
                                <th scope="col" style="text-align: center;width:5%;">N°</th>
                                <th scope="col">Type</th>
                                <th scope="col">Matériel</th>
                                <th scope="col">Société</th>
                                <th scope="col">Email</th>
                                <th scope="col">Téléphone</th>
                                <th scope="col">Contact</th>
                                <th scope="col">Téléphone</th>
                                <th scope="col" style="text-align: center;width:10%;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($this->demandesMateriels as $key=>$value){ ?>
                                <tr>
                                    <td style="text-align: center;"><?=$value['loc_ident']?></td>
                                    <td><?=$value['mat_libelle']?></td>
                                    <td><?=$value['loc_libelle_materiel']?></td>
                                    <td><?=$value['loc_societe']?></td>
                                    <td><?=$value['loc_societe_email']?></td>
                                    <td><?=$value['loc_societe_telephone']?></td>
                                    <td><?=$value['loc_personne']?></td>
                                    <td><?=$value['loc_personne_telephone']?></td>
                                    <td style="text-align: center;">
                                        <button type="button" class="btn btn-info" id="displayTypeImmobiliers" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;">
                                            <i class="fa fa-edit" style="color:white"></i>
                                        </button>
                                        <button type="button" class="btn btn-danger" id="deleteTypeImmobiliers" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;">
                                            <i class="fa fa-trash" style="color:white"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                        <?php } elseif($app->inputGets()->get('typeObjet')=='regions'){ ?>
                        <thead>
                            <tr>

                                <th scope="col" style="text-align: center;width:5%;">N°</th>
                                <th scope="col">Libellé</th>
                                <th scope="col">Latitude</th>
                                <th scope="col">Logitude</th>
                                <th scope="col" style="text-align: center;width:3%;">Villes</th>
                                <th scope="col" style="text-align: center;width:10%;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($this->Regions as $key=>$value){ ?>
                                <tr>
                                    <td style="text-align: center;"><?=$value['reg_ident']?></td>
                                    <td><?=$value['reg_libelle']?></td>
                                    <td><?=$value['reg_latitude']?></td>
                                    <td><?=$value['reg_longitude']?></td>
                                    <td style="text-align: center;">
                                        <a href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'villes'),'RParam'=>array($value['pay_ident'],$value['reg_ident'])))?>" class="btn btn-success" id="displayTypeImmobiliers" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;">
                                            <i class="fa fa-list-numeric" style="color:white"></i>
                                        </a>
                                    </td>
                                    <td style="text-align: center;">
                                        <button type="button" class="btn btn-info" id="displayTypeImmobiliers" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;">
                                            <i class="fa fa-edit" style="color:white"></i>
                                        </button>
                                        <button type="button" class="btn btn-danger" id="deleteTypeImmobiliers" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;">
                                            <i class="fa fa-trash" style="color:white"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                        <?php } elseif($app->inputGets()->get('typeObjet')=='villes'){ ?>
                        <thead>
                            <tr>
                                <th scope="col" style="text-align: center;width:5%;">N°</th>
                                <th scope="col">Libellé</th>
                                <th scope="col">Latitude</th>
                                <th scope="col">Logitude</th>
                                <th scope="col" style="text-align: center;width:10%;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($this->Villes as $key=>$value){ ?>
                                <tr>
                                    <td style="text-align: center;"><?=$value['vil_ident']?></td>
                                    <td><?=$value['vil_libelle']?></td>
                                    <td><?=$value['vil_latitude']?></td>
                                    <td><?=$value['vil_longitude']?></td>
                                    <td style="text-align: center;">
                                        <button type="button" class="btn btn-info" id="displayTypeImmobiliers" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;">
                                            <i class="fa fa-edit" style="color:white"></i>
                                        </button>
                                        <button type="button" class="btn btn-danger" id="deleteTypeImmobiliers" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;">
                                            <i class="fa fa-trash" style="color:white"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                        <?php } elseif($app->inputGets()->get('typeObjet')=='mails-envoyes'){ ?>
                        <thead>
                            <tr>
                                <th scope="col" style="text-align: center;width:5%;">N°</th>
                                <th scope="col">Objet</th>
                                <th scope="col">Date</th>
                                <th scope="col" style="width:15%;">Expéditeur</th>
                                <th scope="col" style="width:15%;">Destinataire</th>
                                <th scope="col" style="text-align: center;width:9%;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($this->Mails as $key=>$value){ ?>
                                <tr>
                                    <td style="text-align: center;"><?=$value['mai_ident']?></td>
                                    <td><?=$value['mai_operation']?></td>
                                    <td><?=date_format(date_create($value['mai_date']),"d-m-Y H:i")?></td>
                                    <td><?=$value['mai_expediteur']?></td>
                                    <td><?=$value['mai_destinataire']?></td>
                                    <td style="text-align: center;">
                                        <button type="button" class="btn btn-info" id="displayTypeImmobiliers" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;">
                                            <i class="fa fa-edit" style="color:white"></i>
                                        </button>
                                        <button type="button" class="btn btn-danger" id="deleteTypeImmobiliers" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;">
                                            <i class="fa fa-trash" style="color:white"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                        <?php } elseif($app->inputGets()->get('typeObjet')=='alertes-utilisateurs'){ ?>
                        <thead>
                            <tr>
                                <th scope="col" style="text-align: center;width:5%;">N°</th>
                                <th scope="col">Pseudo</th>
                                <th scope="col">E-mail</th>
                                <th scope="col">Nature</th>
                                <th scope="col">Type</th>
                                <th scope="col">Région</th>
                                <th scope="col">Ville</th>
                                <th scope="col">Quartier</th>
                                <th scope="col" style="text-align: center;width:10%;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($this->AlertesImmobiliers as $key=>$value){ ?>
                                <tr>
                                    <td style="text-align: center;"><?=$value['ale_ident']?></td>
                                    <td><?=$value['ale_pseudo']?></td>
                                    <td><?=$value['ale_email']?></td>
                                    <td><?=$value['ale_nature']?></td>
                                    <td><?=$value['ale_type']?></td>
                                    <td><?=$value['ale_region']?></td>
                                    <td><?=$value['ale_ville']?></td>
                                    <td><?=$value['ale_quartier']?></td>
                                    <td style="text-align: center;">
                                        <button type="button" class="btn btn-info" id="displayTypeImmobiliers" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;">
                                            <i class="fa fa-edit" style="color:white"></i>
                                        </button>
                                        <button type="button" class="btn btn-danger" id="deleteTypeImmobiliers" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;">
                                            <i class="fa fa-trash" style="color:white"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                        <?php } elseif($app->inputGets()->get('typeObjet')=='contact-utilisateurs'){ ?>
                        <thead>
                            <tr>
                                <th scope="col" style="text-align: center;width:5%;">N°</th>
                                <th scope="col">Pseudo</th>
                                <th scope="col">E-mail</th>
                                <th scope="col">Date</th>
                                <th scope="col">Objet</th>
                                <th scope="col" style="text-align: center;width:10%;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($this->ContactUtilisateurs as $key=>$value){ ?>
                                <tr>
                                    <td style="text-align: center;"><?=$value['ident']?></td>
                                    <td><?=$value['pseudo']?></td>
                                    <td><?=$value['email']?></td>
                                    <td><?=$value['datecontact']?></td>
                                    <td><?=$value['sujet']?></td>
                                    <td style="text-align: center;">
                                        <button type="button" class="btn btn-info" id="displayTypeImmobiliers" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;">
                                            <i class="fa fa-edit" style="color:white"></i>
                                        </button>
                                        <button type="button" class="btn btn-danger" id="deleteTypeImmobiliers" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;">
                                            <i class="fa fa-trash" style="color:white"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                        <?php } elseif($app->inputGets()->get('typeObjet')=='demandes-partenaires'){ ?>
                        <thead>
                            <tr>
                                <th scope="col" style="text-align: center;width:5%;">N°</th>
                                <th scope="col">Société</th>
                                <th scope="col">Représentant</th>
                                <th scope="col">Motif</th>
                                <th scope="col">Téléphone</th>
                                <th scope="col">Email</th>
                                <th scope="col" style="width:10%;">Date</th>
                                <th scope="col" style="text-align: center;width:10%;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($this->DemandesPartenariat as $key=>$value){ ?>
                                <tr>
                                    <td style="text-align: center;"><?=$value['cpa_ident']?></td>
                                    <td><?=$value['cpa_societe']?></td>
                                    <td><?=$value['cpa_nom']?></td>
                                    <td><?=$value['cpa_motif']?></td>
                                    <td><?=$value['cpa_telephone']?></td>
                                    <td><?=$value['cpa_email']?></td>
                                    <td><?=$value['cpa_date']?></td>
                                    <td style="text-align: center;">
                                        <button type="button" class="btn btn-info" id="displayTypeImmobiliers" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;">
                                            <i class="fa fa-edit" style="color:white"></i>
                                        </button>
                                        <button type="button" class="btn btn-danger" id="deleteTypeImmobiliers" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;">
                                            <i class="fa fa-trash" style="color:white"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                        <?php } else { ?>
                        <?php } ?>
                    </table>
                <?php } ?>
            <?php } else { ?>
                <div class="row">
                    <div class="col-xl-3 col-md-6 mb-2" style="margin-top: 10px;">
                        <div class="card border-left-success shadow h-5 py-2">
                            <div class="card-body" style="padding:5px;">
                                <div class="row no-gutters align-items-center">
                                    <div class="col-auto">
                                        <i class="fa-solid fa-users-gear fa-2x text-gray-300"  style="color:#61C98B;"></i>
                                    </div>
                                    <div class="col mr-3">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1"><?=strtoupper($this->Application)?></div>
                                        <div class="h6 mb-0 font-weight-bold text-gray-800">
                                            <span class="badge bg-danger" style="border-radius: 18px;">0</span> 
                                            <a href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'utilisateurs')));?>">
                                                <span style="color:rosybrown;">Utilisateurs</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-2" style="margin-top: 10px;">
                        <div class="card border-left-success shadow h-5 py-2">
                            <div class="card-body" style="padding:5px;">
                                <div class="row no-gutters align-items-center">
                                    <div class="col-auto">
                                        <i class="fa-solid fa-building-columns fa-2x text-gray-300"  style="color:#61C98B;"></i>
                                    </div>
                                    <div class="col mr-3">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1"><?=strtoupper($this->Application)?></div>
                                        <div class="h6 mb-0 font-weight-bold text-gray-800">
                                            <span class="badge bg-danger" style="border-radius: 18px;">0</span> 
                                            <a href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'type-immobiliers')));?>">
                                                <span style="color:rosybrown;">Types de biens</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-2" style="margin-top: 10px;">
                        <div class="card border-left-success shadow h-5 py-2">
                            <div class="card-body" style="padding:5px;">
                                <div class="row no-gutters align-items-center">
                                    <div class="col-auto">
                                        <i class="fa-solid fa-ticket fa-2x text-gray-300"  style="color:#61C98B;"></i>
                                    </div>
                                    <div class="col mr-3">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1"><?=strtoupper($this->Application)?></div>
                                        <div class="h6 mb-0 font-weight-bold text-gray-800">
                                            <span class="badge bg-danger" style="border-radius: 18px;">0</span> 
                                            <a href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'type-annonces')));?>">
                                                <span style="color:rosybrown;">Types d'annonces</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-2" style="margin-top: 10px;">
                        <div class="card border-left-success shadow h-5 py-2">
                            <div class="card-body" style="padding:5px;">
                                <div class="row no-gutters align-items-center">
                                    <div class="col-auto">
                                        <i class="fa-solid fa-file-pen fa-2x text-gray-300"  style="color:#61C98B;"></i>
                                    </div>
                                    <div class="col mr-3">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1"><?=strtoupper($this->Application)?></div>
                                        <div class="h6 mb-0 font-weight-bold text-gray-800">
                                            <span class="badge bg-danger" style="border-radius: 18px;">0</span> 
                                            <a href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'declaration-de-biens')));?>">
                                                <span style="color:rosybrown;">Gérance</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-2" style="margin-top: 10px;">
                        <div class="card border-left-success shadow h-5 py-2">
                            <div class="card-body" style="padding:5px;">
                                <div class="row no-gutters align-items-center">
                                    <div class="col-auto">
                                        <i class="fa-solid fa-bullhorn fa-2x text-gray-300"  style="color:#61C98B;"></i>
                                    </div>
                                    <div class="col mr-3">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1"><?=strtoupper($this->Application)?></div>
                                        <div class="h6 mb-0 font-weight-bold text-gray-800">
                                            <a href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'annonces')));?>">
                                                <span style="color:rosybrown;">Annonces</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-2" style="margin-top: 10px;">
                        <div class="card border-left-success shadow h-5 py-2">
                            <div class="card-body" style="padding:5px;">
                                <div class="row no-gutters align-items-center">
                                    <div class="col-auto">
                                        <i class="fa-solid fa-mountain-sun fa-2x text-gray-300"  style="color:#61C98B;"></i>
                                    </div>
                                    <div class="col mr-3">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1"><?=strtoupper($this->Application)?></div>
                                        <div class="h6 mb-0 font-weight-bold text-gray-800">
                                            <a href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'terrains')));?>">
                                                <span style="color:rosybrown;">Terrains</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-2" style="margin-top: 10px;">
                        <div class="card border-left-success shadow h-5 py-2">
                            <div class="card-body" style="padding:5px;">
                                <div class="row no-gutters align-items-center">
                                    <div class="col-auto">
                                        <i class="fa-solid fa-toolbox fa-2x text-gray-300"  style="color:#61C98B;"></i>
                                    </div>
                                    <div class="col mr-3">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1"><?=strtoupper($this->Application)?></div>
                                        <div class="h6 mb-0 font-weight-bold text-gray-800">
                                            <a href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'materiels')));?>">
                                                <span style="color:rosybrown;font-size: 16px;">Matériels</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-2" style="margin-top: 10px;">
                        <div class="card border-left-success shadow h-5 py-2">
                            <div class="card-body" style="padding:5px;">
                                <div class="row no-gutters align-items-center">
                                    <div class="col-auto">
                                        <i class="fa-solid fa-location-dot fa-2x text-gray-300"  style="color:#61C98B;"></i>
                                    </div>
                                    <div class="col mr-3">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1"><?=strtoupper($this->Application)?></div>
                                        <div class="h6 mb-0 font-weight-bold text-gray-800">
                                            <span class="badge bg-danger" style="border-radius: 18px;">0</span> 
                                            <a href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'localisations')));?>">
                                                <span style="color:rosybrown;font-size: 16px;">Pays</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-2" style="margin-top: 10px;">
                        <div class="card border-left-success shadow h-5 py-2">
                            <div class="card-body" style="padding:5px;">
                                <div class="row no-gutters align-items-center">
                                    <div class="col-auto">
                                        <i class="fa-solid fa-bell fa-2x text-gray-300"  style="color:#61C98B;"></i>
                                    </div>
                                    <div class="col mr-3">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1"><?=strtoupper($this->Application)?></div>
                                        <div class="h6 mb-0 font-weight-bold text-gray-800">
                                            <span class="badge bg-danger" style="border-radius: 18px;">0</span> 
                                            <a href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'alertes-utilisateurs')));?>">
                                                <span style="color:rosybrown;font-size: 16px;">Alertes annonces</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-2" style="margin-top: 10px;">
                        <div class="card border-left-success shadow h-5 py-2">
                            <div class="card-body" style="padding:5px;">
                                <div class="row no-gutters align-items-center">
                                    <div class="col-auto">
                                        <i class="fa-solid fa-envelope-circle-check fa-2x text-gray-300"  style="color:#61C98B;"></i>
                                    </div>
                                    <div class="col mr-3">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Communications</div>
                                        <div class="h6 mb-0 font-weight-bold text-gray-800">
                                            <span class="badge bg-danger" style="border-radius: 18px;">0</span> 
                                            <a href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'mails-envoyes')));?>">
                                                <span style="color:rosybrown;font-size: 16px;">Mails envoyés</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-2" style="margin-top: 10px;">
                        <div class="card border-left-success shadow h-5 py-2">
                            <div class="card-body" style="padding:5px;">
                                <div class="row no-gutters align-items-center">
                                    <div class="col-auto">
                                        <i class="fa-solid fa-edit fa-2x text-gray-300"  style="color:#61C98B;"></i>
                                    </div>
                                    <div class="col mr-3">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Communications</div>
                                        <div class="h6 mb-0 font-weight-bold text-gray-800">
                                            <span class="badge bg-danger" style="border-radius: 18px;">0</span> 
                                            <a href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'contact-utilisateurs')));?>">
                                                <span style="color:rosybrown;font-size: 16px;">Mails utilisateurs</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-2" style="margin-top: 10px;">
                        <div class="card border-left-success shadow h-5 py-2">
                            <div class="card-body" style="padding:5px;">
                                <div class="row no-gutters align-items-center">
                                    <div class="col-auto">
                                        <i class="fa-solid fa-business-time fa-2x text-gray-300"  style="color:#61C98B;"></i>
                                    </div>
                                    <div class="col mr-3">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Communications</div>
                                        <div class="h6 mb-0 font-weight-bold text-gray-800">
                                            <span class="badge bg-danger" style="border-radius: 18px;">0</span> 
                                            <a href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'demandes-partenaires')));?>">
                                                <span style="color:rosybrown;font-size: 16px;">Mails partenariat</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
            </div>
        </div>
    </div>
</div>