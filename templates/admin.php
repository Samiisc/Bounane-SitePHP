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
<style type="text/css">
    th{
        text-align:left;
    }
    td{
        text-align:left;
        font-size: 13px;
    }
    legend{
        color:var(--LookAndFeel);
        text-align: left;
        font-size: 13px;
    }
    .accordion-button:focus{
        border-color:#F8F9FC;
    }
    #dt-search-0{
        display: inline-block;
        width: auto;
    }
    #dt-length-0{
        display: inline-block;
        width: auto;
    }
    .divLabel{
        display:inline-block;
        width: 50%;
        text-align: left;
    }
    thead th{
        font-size: 14px;
    }
</style>
<div id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar" style="background: var(--LookAndFeel);">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?=$app->getLink('etudes','home')?>">
                <img src="<?=$app->getImage('logo.jpg')?>" alt="" class="img-thumbnail" style="max-height: 50px;width: 100%;border-radius: 10px;padding:0px;"/>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item active">
                <a class="nav-link" href="index.html">
                    <i class="fa fa-fw fa-cogs"></i>
                    <span>Espace Administrateur</span>
                </a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">
            <!-- Heading -->
            <div class="sidebar-dark btn" style="font-size:18px;text-align: center;border-bottom:1px solid whitesmoke;border-top:1px solid whitesmoke;border-radius: 0px;background: #F8F9FC;">
                <?php if($this->Application=='') { ?>
                <span class="fa fa-globe" style="color: var(--LookAndFeel);"></span>
                <?php } elseif($this->Application=='etudes') { ?>
                <span class="fas fa-graduation-cap fa-1x" style="color: var(--LookAndFeel);"></span>
                <?php } elseif($this->Application=='immobiliers') { ?>
                <span class="fas fa-building-columns fa-1x" style="color: var(--LookAndFeel);"></span>
                <?php } elseif($this->Application=='voyages') { ?>
                <span class="fas fa-plane-departure fa-1x" style="color: var(--LookAndFeel);"></span>
                <?php } elseif($this->Application=='emplois') { ?>
                <span class="fa-brands fa-searchengin fa-1x" style="color: var(--LookAndFeel);"></span>
                <?php } else { ?>
                <span class="fa fa-rotate fa-1x" style="color: var(--LookAndFeel);"></span>
                <?php } ?>                    
                </span> <?=($this->Application!='' ? ucfirst($this->Application) : 'Mes Sites Webs')?>
                <span class="bi bi-chevron-right" style="float: right;color: var(--LookAndFeel);"></span>
            </div>
            
            <div class="row" style="padding: 5px;">
                <?php if(empty(trim($app->InputGets()->get('application'))) || $app->InputGets()->get('application')=='synchronisation'){ ?>
                <div class="col-xl-12 col-md-12 mb-2" style="margin-top: 10px;">
                    <div class="card border-left-danger shadow h-5 py-2">
                        <div class="card-body" style="padding:5px;">
                            <div class="row no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-graduation-cap fa-2x" style="color:#E85343;"></i>
                                </div>
                                <div class="col mr-3">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                        Etudes
                                    </div>
                                    <div class="h6 mb-0 font-weight-bold text-gray-800">
                                        <a href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array('etudes')));?>">
                                            <span style="color:rosybrown;">Tableau de bord</span>
                                        </a>
                                    </div> 
                                </div>
                            </div>
                        </div>
                    </div>
                </div> 
                <div class="col-xl-12 col-md-12 mb-2" style="margin-top: 10px;">
                    <div class="card border-left-warning shadow h-5 py-2">
                        <div class="card-body" style="padding:5px;">
                            <div class="row no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-building-columns fa-2x" style="color:#F3C23E;"></i>
                                </div>
                                <div class="col mr-3">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                        Immobiliers
                                    </div>
                                    <div class="h6 mb-0 font-weight-bold text-gray-800">
                                        <a href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array('immobiliers')));?>">
                                            <span style="color:rosybrown;">Tableau de bord</span>
                                        </a>
                                    </div> 
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-12 col-md-12 mb-2" style="margin-top: 10px;">
                    <div class="card border-left-dark shadow h-5 py-2">
                        <div class="card-body" style="padding:5px;">
                            <div class="row no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-plane-departure fa-2x"  style="color:#5A5C69;"></i>
                                </div>
                                <div class="col mr-3">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                        Voyages
                                    </div>
                                    <div class="h6 mb-0 font-weight-bold text-gray-800">
                                        <a href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array('voyages')));?>">
                                            <span style="color:rosybrown;">Tableau de bord</span>
                                        </a>
                                    </div> 
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-12 col-md-12 mb-2" style="margin-top: 10px;">
                    <div class="card border-left-success shadow h-5 py-2">
                        <div class="card-body" style="padding:5px;">
                            <div class="row no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fa-brands fa-searchengin fa-2x"  style="color:#61C98B;"></i>
                                </div>
                                <div class="col mr-3">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                        Emplois
                                    </div>
                                    <div class="h6 mb-0 font-weight-bold text-gray-800">
                                        <a href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array('emplois')));?>">
                                            <span style="color:rosybrown;">Tableau de bord</span>
                                        </a>
                                    </div> 
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php } else { ?>
                <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar" style="background: var(--LookAndFeel);">
                    <li class="nav-item">
                        <a class="nav-link" href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'pays')))?>" data-target="#" aria-expanded="false" aria-controls="groupe utilisateurs"  style="padding-top: 7px;padding-bottom: 7px;">
                            <i class="fa-solid fa-location-dot fa-2x" style="color:white;"></i> <span>Localisations / Pays</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'utilisateurs')))?>" data-target="#" aria-expanded="false" aria-controls="groupe utilisateurs"  style="padding-top: 7px;padding-bottom: 7px;">
                            <i class="fa-solid fa-users-gear fa-2x" style="color:white;"></i> <span>Utilisateurs</span>
                        </a>
                    </li>
                    <?php if($app->InputGets()->get('application')=='etudes') { ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'annees')))?>" data-target="#" aria-expanded="false" aria-controls="groupe utilisateurs"  style="padding-top: 7px;padding-bottom: 7px;">
                                <i class="fa-solid fa-calendar-days fa-2x" style="color:white;"></i> <span>Années académiques</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'cycles')))?>" data-target="#" aria-expanded="false" aria-controls="groupe utilisateurs"  style="padding-top: 7px;padding-bottom: 7px;">
                                <i class="fa-solid fa-building-columns fa-2x" style="color:white;"></i> <span>Cycles études</span>
                            </a>
                        </li>
                        <!--li class="nav-item">
                            <a class="nav-link" href="<?//=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'niveaux')))?>" data-target="#" aria-expanded="false" aria-controls="groupe utilisateurs"  style="padding-top: 7px;padding-bottom: 7px;">
                                <i class="fa-solid fa-ticket fa-2x" style="color:white;"></i> <span>Niveaux études</span>
                            </a>
                        </li-->
                        <li class="nav-item">
                            <a class="nav-link" href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'demandes-bourses')))?>" data-target="#" aria-expanded="false" aria-controls="groupe utilisateurs"  style="padding-top: 7px;padding-bottom: 7px;">
                                <i class="fa-solid fa-file-pen fa-2x" style="color:white;"></i> <span>Demandes de bourses</span>
                            </a>
                        </li>    
                        <li class="nav-item">
                            <a class="nav-link" href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'demandes-orientations')))?>" data-target="#" aria-expanded="false" aria-controls="groupe utilisateurs"  style="padding-top: 7px;padding-bottom: 7px;">
                                <i class="fa-solid fa-exchange fa-2x" style="color:white;"></i> <span>Demandes d'orientation</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'demandes-logements')))?>" data-target="#" aria-expanded="false" aria-controls="groupe utilisateurs"  style="padding-top: 7px;padding-bottom: 7px;">
                                <i class="fa-solid fa-bed-pulse fa-2x" style="color:white;"></i> <span>Demandes de logement</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'demandes-preinscriptions')))?>" data-target="#" aria-expanded="false" aria-controls="groupe utilisateurs"  style="padding-top: 7px;padding-bottom: 7px;">
                                <i class="fa-solid fa-graduation-cap fa-2x" style="color:white;"></i> <span>Demandes préinscription</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'demandes-visas')))?>" data-target="#" aria-expanded="false" aria-controls="groupe utilisateurs"  style="padding-top: 7px;padding-bottom: 7px;">
                                <i class="fa-solid fa-vcard fa-2x" style="color:white;"></i> <span>Demandes visas</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'demandes-billets')))?>" data-target="#" aria-expanded="false" aria-controls="groupe utilisateurs"  style="padding-top: 7px;padding-bottom: 7px;">
                                <i class="fa-solid fa-plane-departure fa-2x" style="color:white;"></i> <span>Demandes billets</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'contrats-engagement')))?>" data-target="#" aria-expanded="false" aria-controls="groupe utilisateurs"  style="padding-top: 7px;padding-bottom: 7px;">
                                <i class="fa-solid fa-handshake fa-2x" style="color:white;"></i> <span>Contrats d'engagement</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'demandes-paiement')))?>" data-target="#" aria-expanded="false" aria-controls="groupe utilisateurs"  style="padding-top: 7px;padding-bottom: 7px;">
                                <i class="fa-solid fa-dollar-sign fa-2x" style="color:white;"></i> <span>Demandes de paiement</span>
                            </a>
                        </li>
                    <?php } elseif($app->InputGets()->get('application')=='immobiliers') { ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'type-immobiliers')))?>" data-target="#" aria-expanded="false" aria-controls="groupe utilisateurs"  style="padding-top: 7px;padding-bottom: 7px;">
                                <i class="fa-solid fa-building-columns fa-2x" style="color:white;"></i> <span>Type immobiliers</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'type-annonces')))?>" data-target="#" aria-expanded="false" aria-controls="groupe utilisateurs"  style="padding-top: 7px;padding-bottom: 7px;">
                                <i class="fa-solid fa-ticket fa-2x" style="color:white;"></i> <span>Type annonces</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'declaration-de-biens')))?>" data-target="#" aria-expanded="false" aria-controls="groupe utilisateurs"  style="padding-top: 7px;padding-bottom: 7px;">
                                <i class="fa-solid fa-file-pen fa-2x" style="color:white;"></i> <span>Déclarations de biens</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#annonces" aria-expanded="true" aria-controls="annonces"  style="padding-top: 7px;padding-bottom: 7px;">
                                <i class="fa-solid fa-bullhorn fa-2x" style="color:white;"></i> <span>Annonces</span>
                            </a>
                            <div id="annonces" class="collapse" aria-labelledby="Liste des annonces" data-parent="#accordionSidebar">
                                <div class="bg-white py-2 collapse-inner rounded">
                                    <a class="collapse-item" href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'annonces-bailleurs')))?>">Bailleurs</a>
                                    <a class="collapse-item" href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'annonces-clients')))?>">Clients</a>
                                </div>
                            </div>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#terrains" aria-expanded="true" aria-controls="terrains"  style="padding-top: 7px;padding-bottom: 7px;">
                                <i class="fa-solid fa-mountain-sun fa-2x" style="color:white;"></i>
                                <span>Terrains</span>
                            </a>
                            <div id="terrains" class="collapse" aria-labelledby="Liste des terrains" data-parent="#accordionSidebar">
                                <div class="bg-white py-2 collapse-inner rounded">
                                    <a class="collapse-item" href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'nature-de-terrains')))?>">Natures</a>
                                    <a class="collapse-item" href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'type-de-proprietes')))?>">Propriétés</a>
                                    <a class="collapse-item" href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'type-de-valorisations')))?>">Valorisations</a>
                                </div>
                            </div>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#locations" aria-expanded="true" aria-controls="locations"  style="padding-top: 7px;padding-bottom: 7px;">
                                <i class="fa-solid fa-toolbox fa-2x" style="color:white;"></i>
                                <span>Matériels</span>
                            </a>
                            <div id="locations" class="collapse" aria-labelledby="Location de materiels" data-parent="#accordionSidebar">
                                <div class="bg-white py-2 collapse-inner rounded">
                                    <a class="collapse-item" href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'materiels-en-location')))?>">Offres</a>
                                    <a class="collapse-item" href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'demandes-de-materiels')))?>">Demandes</a>
                                </div>
                            </div>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'alertes-utilisateurs')))?>" data-target="#" aria-expanded="false" aria-controls="groupe utilisateurs"  style="padding-top: 7px;padding-bottom: 7px;">
                                <i class="fa-solid fa-bell fa-2x" style="color:white;"></i> <span>Alertes Annonces</span>
                            </a>
                        </li>
                    <?php } elseif($app->InputGets()->get('application')=='voyages') { ?>

                    <?php } elseif($app->InputGets()->get('application')=='emplois') { ?>

                    <?php } else { ?>
                        Menu inconnu
                    <?php }  ?>
                    
                    <!-- Menu Commun -->
                    <li class="nav-item">
                        <a class="nav-link" href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'contact-utilisateurs')))?>" data-target="#" aria-expanded="false" aria-controls="groupe utilisateurs"  style="padding-top: 7px;padding-bottom: 7px;">
                            <i class="fa-solid fa-edit fa-2x" style="color:white;"></i> <span>Contact utilisateurs</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'demandes-partenaires')))?>" data-target="#" aria-expanded="false" aria-controls="groupe utilisateurs"  style="padding-top: 7px;padding-bottom: 7px;">
                            <i class="fa-solid fa-business-time" style="color:white;"></i> <span>Demande de partenariat</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'mails-envoyes')))?>" data-target="#" aria-expanded="false" aria-controls="groupe utilisateurs"  style="padding-top: 7px;padding-bottom: 7px;">
                            <i class="fa-solid fa-envelope-circle-check fa-2x" style="color:white;"></i> <span>Mails envoyés</span>
                        </a>
                    </li>
                </ul>
                <?php }  ?>
            </div>

            <!-- Divider -->
            <hr class="sidebar-divider">
            
            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">


        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light topbar mb-4 static-top shadow" style="background: var(--LookAndFeel);border-left: 1px solid white;">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>
                    
                    <div style="width:80%;color:white;font-size: 20px;text-align: center;font-family: cursive;">
                        <i class="fa fa-gauge-high"></i> Tableau de bord
                    </div>
                    <!-- Topbar Search >
                    <form
                        class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
                        <div class="input-group">
                            <input type="text" class="form-control bg-light border-0 small" placeholder="Search for..."
                                aria-label="Search" aria-describedby="basic-addon2">
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="button">
                                    <i class="fas fa-search fa-sm"></i>
                                </button>
                            </div>
                        </div>
                    </form-->

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">

                        <!-- Nav Item - Search Dropdown (Visible Only XS) -->
                        <li class="nav-item dropdown no-arrow d-sm-none">
                            <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-search fa-fw"></i>
                            </a>
                            <!-- Dropdown - Messages -->
                            <div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in"
                                aria-labelledby="searchDropdown">
                                <form class="form-inline mr-auto w-100 navbar-search">
                                    <div class="input-group">
                                        <input type="text" class="form-control bg-light border-0 small"
                                            placeholder="Search for..." aria-label="Search"
                                            aria-describedby="basic-addon2">
                                        <div class="input-group-append">
                                            <button class="btn btn-primary" type="button">
                                                <i class="fas fa-search fa-sm"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </li>

                        <!-- Nav Item - Alerts -->
                        <!--li class="nav-item dropdown no-arrow mx-1">
                            <a class="nav-link dropdown-toggle" href="#" id="alertsDropdown" role="button"
                               data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-bell fa-fw"  style="color: white;"></i>
                                <!-- Counter - Alerts >
                                <span class="badge badge-danger badge-counter">3+</span>
                            </a>
                            <!-- Dropdown - Alerts >
                            <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="alertsDropdown">
                                <h6 class="dropdown-header">
                                    Alerts Center
                                </h6>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="mr-3">
                                        <div class="icon-circle bg-primary">
                                            <i class="fas fa-file-alt text-white"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="small text-gray-500">December 12, 2019</div>
                                        <span class="font-weight-bold">A new monthly report is ready to download!</span>
                                    </div>
                                </a>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="mr-3">
                                        <div class="icon-circle bg-success">
                                            <i class="fas fa-donate text-white"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="small text-gray-500">December 7, 2019</div>
                                        $290.29 has been deposited into your account!
                                    </div>
                                </a>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="mr-3">
                                        <div class="icon-circle bg-warning">
                                            <i class="fas fa-exclamation-triangle text-white"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="small text-gray-500">December 2, 2019</div>
                                        Spending Alert: We've noticed unusually high spending for your account.
                                    </div>
                                </a>
                                <a class="dropdown-item text-center small text-gray-500" href="#">Show All Alerts</a>
                            </div>
                        </li-->

                        <!-- Nav Item - Messages -->
                        <!--li class="nav-item dropdown no-arrow mx-1">
                            <a class="nav-link dropdown-toggle" href="#" id="messagesDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-envelope fa-fw"  style="color: white;"></i>
                                <!-- Counter - Messages >
                                <span class="badge badge-danger badge-counter">7</span>
                            </a>
                            <!-- Dropdown - Messages >
                            <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="messagesDropdown">
                                <h6 class="dropdown-header">
                                    Message Center
                                </h6>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="dropdown-list-image mr-3">
                                        <img class="rounded-circle" src="img/undraw_profile_1.svg"
                                            alt="...">
                                        <div class="status-indicator bg-success"></div>
                                    </div>
                                    <div class="font-weight-bold">
                                        <div class="text-truncate">Hi there! I am wondering if you can help me with a
                                            problem I've been having.</div>
                                        <div class="small text-gray-500">Emily Fowler · 58m</div>
                                    </div>
                                </a>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="dropdown-list-image mr-3">
                                        <img class="rounded-circle" src="img/undraw_profile_2.svg"
                                            alt="...">
                                        <div class="status-indicator"></div>
                                    </div>
                                    <div>
                                        <div class="text-truncate">I have the photos that you ordered last month, how
                                            would you like them sent to you?</div>
                                        <div class="small text-gray-500">Jae Chun · 1d</div>
                                    </div>
                                </a>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="dropdown-list-image mr-3">
                                        <img class="rounded-circle" src="img/undraw_profile_3.svg"
                                            alt="...">
                                        <div class="status-indicator bg-warning"></div>
                                    </div>
                                    <div>
                                        <div class="text-truncate">Last month's report looks great, I am very happy with
                                            the progress so far, keep up the good work!</div>
                                        <div class="small text-gray-500">Morgan Alvarez · 2d</div>
                                    </div>
                                </a>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="dropdown-list-image mr-3">
                                        <img class="rounded-circle" src="https://source.unsplash.com/Mv9hjnEUHR4/60x60"
                                            alt="...">
                                        <div class="status-indicator bg-success"></div>
                                    </div>
                                    <div>
                                        <div class="text-truncate">Am I a good boy? The reason I ask is because someone
                                            told me that people say this to all dogs, even if they aren't good...</div>
                                        <div class="small text-gray-500">Chicken the Dog · 2w</div>
                                    </div>
                                </a>
                                <a class="dropdown-item text-center small text-gray-500" href="#">Read More Messages</a>
                            </div>
                        </li-->

                        <div class="topbar-divider d-none d-sm-block"></div>

                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-white-600 small" style="color:white;"><?=$this->member->prenom.' '.$this->member->nom?></span>
                                <img class="img-profile rounded-circle"
                                    src="<?=$app->getImage('avatar.png')?>">
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="#">
                                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Mon profile
                                </a>
                                <div class="dropdown-divider"></div>
                                <?php $appli = ($this->Application=='synchronisation' ? '-' : $this->Application)?>
                                <a class="dropdown-item" href="<?=$app->getLink('membre','espace-membre',array('PParam'=>array($appli)))?>">
                                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Espace membre
                                </a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="<?=$app->getLink('authentification','deconnexion',array('PParam'=>array($this->Application)))?>" data-toggle="modal" data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Logout
                                </a>
                            </div>
                        </li>
                    </ul>
                </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <?php include ($this->getFile()); ?>

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright Boubane services 2024</span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->
    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Prêt à quitter ?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Cliquez sur le bouton "Déconnexion" ci-dessous si vous voulez fermer votre cession.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Annuler</button>
                    <a class="btn btn-primary" href="<?=$app->getLink('authentification','deconnexion',array('PParam'=>array(strtolower($this->Application))));?>">Déconnexion</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap core JavaScript>
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript>
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages>
    <script src="js/sb-admin-2.min.js"></script>

    <!-- Page level plugins>
    <script src="vendor/chart.js/Chart.min.js"></script>

    <!-- Page level custom scripts>
    <script src="js/demo/chart-area-demo.js"></script>
    <script src="js/demo/chart-pie-demo.js"></script-->

</div>