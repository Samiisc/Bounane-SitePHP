<style type="text/css">
    .divLabel{
        font-size: 11px;
        width: 50%;
        display: inline-block;
    }
    label{
        display: inline-block;
        font-size: 11px;
    }
    .chosen-container-single .chosen-single {
        height: 30px !important;
    }
    .resume .description{
        width: 100%;
        margin-left: auto;
        margin-right: auto;
    }
    .nav-link{
        padding-left: 5px;
        padding-right: 5px;
    }
    nav {
	/*position: relative;*/
	/*margin: 5px;*/
	width: 100%;
        background: var(--LookAndFeel);
        border-radius: 2px;
    }
    nav ul {
        list-style: none;
        margin: 0;
        padding: 0;
    }
    nav ul li {
      /* Sub Menu */
    }
    nav ul li a {
        display: block;
        padding: 10px 15px;
        color: #fff;
        text-decoration: none;
        -webkit-transition: 0.2s linear;
        -moz-transition: 0.2s linear;
        -ms-transition: 0.2s linear;
        -o-transition: 0.2s linear;
        transition: 0.2s linear;
    }
    nav ul li a:hover {
        background: #1d4f71;
        color: #fff;
    }
    nav ul li a .fa {
        width: 16px;
        text-align: center;
        margin-right: 5px;
        float:right;
    }
    nav ul ul {
        background: rgba(0, 0, 0, 0.2);
    }
    nav ul li ul li a {
        border-left: 4px solid transparent;
        padding: 10px 20px;
    }
    nav ul li ul li a:hover {
        border-left: 4px solid #3498db;
    }
    tbody{
        font-size:13px;
    }
    td{
        padding:0px;
    }
</style>
<!-- About Start -->
<div class="container-xxl py-5" style="padding-top: 5px !important;">
    <div class="container">
        <div class="row g-5 align-items-start">
            <div class="col-lg-12" style="padding-left: 15px;padding-right: 15px;">
                <div class="row">
                    <div class="col-lg-2 col-md-3 col-sm-6 col-xs-6" style="text-align: left;padding-left: 0px;padding-right: 0px;">
                        <img src="<?=$app->getImage('logo.jpg')?>" style="width: 100%;height: 47px;border-color:var(--LookAndFeel);margin-top: 3px; " class="img-thumbnail"/>
                    </div>
                    <div class="col-lg-10 col-md-9 col-sm-6 col-xs-6" style="padding: 2px;padding-left: 15px;padding-right: 15px;">
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="vertical-align: middle;border:1px solid #DEE2E6;font-size: 14pt;text-align: center;min-height: 47px;line-height: 45px;background: var(--LookAndFeel);color:white;">
                                <?=$this->Titre?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-12" style="margin-top: 15px;padding-left: 5px;padding-right: 7px;">
                <div class="row">
                    <div class="col-lg-2" style="padding-right: 0px;">
                        <nav class="animated">
                            <ul>
                                <li><a href='<?=$app->getLink('admin','immobiliers-dashboard',array('PParam'=>array('utilisateurs')))?>'>Utilisateurs</a></li>
                                <li><a href='<?=$app->getLink('admin','immobiliers-dashboard',array('PParam'=>array('type-immobiliers')))?>'>Biens immobiliers</a></li>
                                <li><a href='<?=$app->getLink('admin','immobiliers-dashboard',array('PParam'=>array('type-annonces')))?>'>Type d'annonces</a></li>
                                <li class='sub-menu'>
                                    <a href='#'>Annonces<div class='fa fa-caret-down right'></div></a>
                                    <ul>
                                        <li><a href='<?=$app->getLink('admin','immobiliers-dashboard',array('PParam'=>array('annonces-bailleurs')))?>'>Bailleurs</a></li>
                                        <li><a href='<?=$app->getLink('admin','immobiliers-dashboard',array('PParam'=>array('annonces-clients')))?>'>Clients</a></li>
                                    </ul>
                                </li>
                                <li class='sub-menu'>
                                    <a href='#'>Terrains<div class='fa fa-caret-down right'></div></a>
                                    <ul>
                                        <li><a href='<?=$app->getLink('admin','immobiliers-dashboard',array('PParam'=>array('nature-de-terrains')))?>'>natures</a></li>
                                        <li><a href='<?=$app->getLink('admin','immobiliers-dashboard',array('PParam'=>array('type-de-proprietes')))?>'>propriétés</a></li>
                                        <li><a href='<?=$app->getLink('admin','immobiliers-dashboard',array('PParam'=>array('type-de-valorisations')))?>'>Valorisations</a></li>
                                    </ul>
                                </li>
                                <li><a href='<?=$app->getLink('admin','immobiliers-dashboard',array('PParam'=>array('declaration-de-biens')))?>'>Déclarations de biens</a></li>
                                <li class='sub-menu'>
                                    <a href='#'>Location matériels<div class='fa fa-caret-down right'></div></a>
                                    <ul>
                                        <li><a href='<?=$app->getLink('admin','immobiliers-dashboard',array('PParam'=>array('materiels-en-location')))?>'>Offres</a></li>
                                        <li><a href='<?=$app->getLink('admin','immobiliers-dashboard',array('PParam'=>array('demandes-de-materiels')))?>'>Demandes</a></li>
                                    </ul>
                                </li>
                                <li class='sub-menu'>
                                    <a href='#'>Localisation<div class='fa fa-caret-down right'></div></a>
                                    <ul>
                                        <li><a href='<?=$app->getLink('admin','immobiliers-dashboard',array('PParam'=>array('regions')))?>'>Régions</a></li>
                                        <li><a href='<?=$app->getLink('admin','immobiliers-dashboard',array('PParam'=>array('villes')))?>'>Villes</a></li>
                                    </ul>
                                </li>
                                <li><a href='<?=$app->getLink('admin','immobiliers-dashboard',array('PParam'=>array('mails-envoyes')))?>'>Mails envoyés</a></li>
                                <li><a href='<?=$app->getLink('admin','immobiliers-dashboard',array('PParam'=>array('alertes-utilisateurs')))?>'>Alertes Annonces</a></li>
                            </ul>
                        </nav>
                    </div>
                    <div class="col-lg-10">
                        <div class="tab-content col-lg-10" id="v-pills-tabContent" style="border: 0px solid red;width:100%;">
                        <?php if($this->action=='utilisateurs'){ ?>
                            <table id="example" class="table table-striped table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th style="text-align: center;width:5%;">N°</th>
                                        <th>Prénom</th>
                                        <th>Nom</th>
                                        <th>Inscription</th>
                                        <th>E-mail</th>
                                        <th style="text-align: center;width:5%;">Actif</th>
                                        <th style="text-align: center;width:10%;">Actions</th>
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
                                            <td style="text-align: center;">
                                                <div class="form-check form-switch" style="display: inline-block;">
                                                    <input type="checkbox" value="1" name="activeUser" role="switch"  class="form-check-input" id="statut" <?=($value['mem_actif']==1 ? 'checked' : '')?> style="width: 40px;height: 20px;border-color: var(--LookAndFeel);"/>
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
                            </table>
                        <?php } elseif ($this->action=='type-immobiliers') {?>
                            <table id="example" class="table table-striped table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th style="text-align: center;width:5%;">N°</th>
                                        <th style="width:15%;">Libelé</th>
                                        <th>Commentaires</th>
                                        <th style="text-align: center;width:5%;">Actif</th>
                                        <th style="text-align: center;width:10%;">Actions</th>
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
                            </table>
                        <?php } elseif ($this->action=='type-annonces') { ?>
                            <table id="example" class="table table-striped table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th style="text-align: center;width:5%;">N°</th>
                                        <th>Libelé</th>
                                        <th style="text-align: center;width:10%;">Actions</th>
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
                            </table>
                        <?php } elseif ($this->action=='annonces-bailleurs') {?>
                            <table id="example" class="table table-striped table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th style="text-align: center;width:5%;">N°</th>
                                        <th style="width:10%;">Création</th>
                                        <th>Auteur</th>
                                        <th style="width:15%;">E-mail</th>
                                        <th style="width:12%;">Téléphone</th>
                                        <th style="width:10%;">Type</th>
                                        <th style="width:11%;">Nature</th>
                                        <th style="text-align: center;width:5%;">Actif</th>
                                        <th style="text-align: center;width:10%;">Actions</th>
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
                            </table>
                        <?php } elseif ($this->action=='annonces-clients') {?>
                            <table id="example" class="table table-striped table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th style="text-align: center;width:5%;">N°</th>
                                        <th style="width:10%;">Création</th>
                                        <th>Auteur</th>
                                        <th style="width:15%;">E-mail</th>
                                        <th style="width:12%;">Téléphone</th>
                                        <th style="width:10%;">Type</th>
                                        <th style="width:12%;">Nature</th>
                                        <th style="text-align: center;width:5%;">Actif</th>
                                        <th style="text-align: center;width:10%;">Actions</th>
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
                            </table>
                        <?php } elseif($this->action=='nature-de-terrains') {?>
                            <table id="example" class="table table-striped table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th style="text-align: center;width:5%;">N°</th>
                                        <th>Libelé</th>
                                        <th style="text-align: center;width:10%;">Actions</th>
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
                            </table>
                        <?php } elseif($this->action=='type-de-proprietes') {?>
                            <table id="example" class="table table-striped table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th style="text-align: center;width:5%;">N°</th>
                                        <th>Libelé</th>
                                        <th style="text-align: center;width:10%;">Actions</th>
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
                            </table>
                        <?php } elseif($this->action=='type-de-valorisations') {?>
                            <table id="example" class="table table-striped table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th style="text-align: center;width:5%;">N°</th>
                                        <th>Libelé</th>
                                        <th style="text-align: center;width:10%;">Actions</th>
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
                            </table>
                        <?php } elseif($this->action=='declaration-de-biens') {?>
                            <table id="example" class="table table-striped table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th style="text-align: center;width:5%;">N°</th>
                                        <th>Création</th>
                                        <th>Auteur</th>
                                        <th>E-mail</th>
                                        <th>Téléphone</th>
                                        <th>Type</th>
                                        <th style="width:12%;">Nature</th>
                                        <th style="text-align: center;width:5%;">Approb.</th>
                                        <th style="text-align: center;width:10%;">Actions</th>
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
                            </table>
                        <?php } elseif($this->action=='materiels-en-location') {?>
                            <table id="example" class="table table-striped table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th style="text-align: center;width:5%;">N°</th>
                                        <th>Type matériel</th>
                                        <th>Libellé</th>
                                        <th>Descriptions</th>
                                        <th style="text-align: center;width:10%;">Actions</th>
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
                            </table>
                        <?php } elseif($this->action=='demandes-de-materiels') {?>
                            <table id="example" class="table table-striped table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th style="text-align: center;width:5%;">N°</th>
                                        <th>Type</th>
                                        <th>Matériel</th>
                                        <th>Société</th>
                                        <th>Email</th>
                                        <th>Téléphone</th>
                                        <th>Contact</th>
                                        <th>Téléphone</th>
                                        <th style="text-align: center;width:10%;">Actions</th>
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
                            </table>
                        <?php } elseif($this->action=='regions') {?>
                            <table id="example" class="table table-striped table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th style="text-align: center;width:5%;">N°</th>
                                        <th>Libellé</th>
                                        <th>Latitude</th>
                                        <th>Logitude</th>
                                        <th style="text-align: center;width:3%;">Villes</th>
                                        <th style="text-align: center;width:10%;">Actions</th>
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
                                                <a href="<?=$app->getLink('admin','immobiliers-dashboard',array('PParam'=>array('villes'),'RParam'=>array($value['pay_ident'],$value['reg_ident'])))?>" class="btn btn-success" id="displayTypeImmobiliers" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;">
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
                            </table>
                        <?php } elseif($this->action=='villes') {?>
                            <table id="example" class="table table-striped table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th style="text-align: center;width:5%;">N°</th>
                                        <th>Libellé</th>
                                        <th>Latitude</th>
                                        <th>Logitude</th>
                                        <th style="text-align: center;width:3%;">&nbsp;</th>
                                        <th style="text-align: center;width:10%;">Actions</th>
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
                                                <a href="<?=$app->getLink('admin','immobiliers-dashboard',array('PParam'=>array('regions'),'RParam'=>array('rid'=>$value['reg_ident'])))?>" class="btn btn-success" id="displayTypeImmobiliers" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;">
                                                    <i class="fa fa-reply" style="color:white"></i>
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
                            </table>
                        <?php } elseif($this->action=='mails-envoyes') {?>
                            <table id="example" class="table table-striped table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th style="text-align: center;width:5%;">N°</th>
                                        <th>Libellé</th>
                                        <th>Date</th>
                                        <th style="width:15%;">Expéditeur</th>
                                        <th style="width:15%;">Destinataire</th>
                                        <th style="text-align: center;width:9%;">Actions</th>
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
                            </table>
                        <?php } elseif($this->action=='alertes-utilisateurs') {?>
                            <table id="example" class="table table-striped table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th style="text-align: center;width:5%;">N°</th>
                                        <th>Pseudo</th>
                                        <th>E-mail</th>
                                        <th>Nature</th>
                                        <th>Type</th>
                                        <th>Région</th>
                                        <th>Ville</th>
                                        <th>Quartier</th>
                                        <th style="text-align: center;width:10%;">Actions</th>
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
                            </table>
                        <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="importmap">
    {
        "imports": {
            "ckeditor5": "../../../public/ckeditor5/ckeditor5.js",
            "ckeditor5/": "../../../public/ckeditor5/"
        }
    }
</script>
<script type="module">
        import {
            ClassicEditor,
            Essentials,
            Paragraph,
            Bold,
            Italic,
            Font
        } from 'ckeditor5';
        ClassicEditor
                .create( document.querySelector('#resume' ), {
                    plugins: [ Essentials, Paragraph, Bold, Italic, Font ],
                    toolbar: [
                            'undo', 'redo', '|', 'bold', 'italic', '|',
                            'fontSize', 'fontFamily', 'fontColor', 'fontBackgroundColor'
                    ]
                } )
                .then( editor => {
                    window.editor = editor;
                } )
                .catch( error => {
                    console.error( error );
                } );
        ClassicEditor
                .create( document.querySelector('#description' ), {
                    plugins: [ Essentials, Paragraph, Bold, Italic, Font ],
                    toolbar: [
                            'undo', 'redo', '|', 'bold', 'italic', '|',
                            'fontSize', 'fontFamily', 'fontColor', 'fontBackgroundColor'
                    ]
                } )
                .then( editor => {
                    window.editor = editor;
                } )
                .catch( error => {
                    console.error( error );
                } );

    $('.sub-menu ul').hide();
    $(".sub-menu a").click(function () {
        $(this).parent(".sub-menu").children("ul").slideToggle("100");
        $(this).find(".right").toggleClass("fa-caret-up fa-caret-down");
    });
    new DataTable('#example', {
        responsive: true,
        pageLength: 10,
        language: {
            info: 'Affichage de _PAGE_ sur _PAGES_ pages',
            infoEmpty: 'Auncun enregistrement',
            infoFiltered: '(Affichage de _MAX_ lignes)',
            lengthMenu: 'Affichage de _MENU_ enregistrements par page',
            zeroRecords: 'Aucune information - désolé',
            search: 'Recherche'
        }
    });
</script>