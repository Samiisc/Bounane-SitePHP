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
    tbody > td{
        text-align:left;
        font-size: 12px;
        font-weight: normal;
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
                <a class="nav-link" href="#" style="text-align: center;">
                    <i class="fa fa-fw fa-user-circle"></i>
                    <span>Mon espace membre</span>
                </a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-dark btn" style="font-size:18px;text-align: center;border-bottom:1px solid whitesmoke;border-top:1px solid whitesmoke;border-radius: 0px;background: #F8F9FC;">
                <?php if($this->Application=='' || $this->Application=='-') { ?>
                <span class="fa fa-globe" style="color: var(--LookAndFeel);"></span>
                <?php } elseif($this->Application=='etudes') { ?>
                <span class="fas fa-graduation-cap fa-1x" style="color: var(--LookAndFeel);"></span>
                <?php } elseif($this->Application=='immobiliers') { ?>
                <span class="fas fa-building-columns fa-1x" style="color: var(--LookAndFeel);"></span>
                <?php } elseif($this->Application=='voyages') { ?>
                <span class="fas fa-plane-departure fa-1x" style="color: var(--LookAndFeel);"></span>
                <?php } else { ?>
                <span class="fa-brands fa-searchengin fa-1x" style="color: var(--LookAndFeel);"></span>
                <?php } ?>                    
                </span> <?=($this->Application!='' && $this->Application!='-') ? ucfirst($this->Application) : 'Mes applications'?>
                <span class="bi bi-chevron-right" style="float: right;color: var(--LookAndFeel);"></span>
            </div>

            <!-- Nav Item - conditionnelle -->
            <?php if($app->getRoute()->getRouteName()=='membre') { ?>
                <?php if($this->Application=='-') {?>
                    <div class="row" style="padding: 5px;">
                        <div class="col-xl-12 col-md-12 mb-2" style="margin-top: 10px;">
                            <div class="card border-left-danger shadow h-5 py-2">
                                <div class="card-body" style="padding:5px;">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col-auto">
                                            <i class="fas fa-graduation-cap fa-2x border-danger" style="color:#E85343;border:1px solid gray;padding:3px;border-radius: 5px;"></i>
                                        </div>
                                        <div class="col mr-3" style="text-align: left;padding-left: 5px;">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">  Etudes <span class="fa fa-check-square fa-2x" style="color:green;float: right;"></span> </div>
                                            <div class="h6 mb-0 font-weight-bold text-gray-800">
                                                <a href="<?=$app->getLink('membre','espace-membre',array('PParam'=>array('etudes')));?>">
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
                                            <i class="fas fa-building-columns fa-2x border-warning" style="color:#F3C23E;border:1px solid gray;padding:3px;border-radius: 5px;width: 50px;"></i>
                                        </div>
                                        <div class="col mr-3" style="text-align: left;padding-left: 5px;">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">  Immobiliers  <span class="fa fa-warning fa-2x" style="color:#ff9633;float: right;"></span> </div>
                                            <div class="h6 mb-0 font-weight-bold text-gray-800">
                                                <a href="<?=$app->getLink('membre','espace-membre',array('PParam'=>array('immobiliers')));?>">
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
                                            <i class="fas fa-plane-departure fa-2x border-dark"  style="color:#5A5C69;border:1px solid gray;padding:3px;border-radius: 5px;width: 50px;"></i>
                                        </div>
                                        <div class="col mr-3" style="text-align: left;padding-left: 5px;">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase"> Voyages  <span class="fa fa-warning fa-2x" style="color:#ff9633;float: right;"></span> </div>
                                            <div class="h6 font-weight-bold text-gray-800">
                                                <a href="<?=$app->getLink('membre','espace-membre',array('PParam'=>array('voyages')));?>">
                                                    <span style="color:rosybrown;">Tableau de bord</span>
                                                </a>
                                            </div> 
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-12 col-md-12 mb-2" style="margin-top: 10px;">
                            <div class="card border-left-primary shadow h-5 py-2">
                                <div class="card-body" style="padding:5px;">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col-auto">
                                            <i class="fa-brands fa-searchengin fa-2x  border-primary"  style="color:#61C98B;border:1px solid gray;padding:3px;border-radius: 5px;width: 50px;"></i>
                                        </div>
                                        <div class="col mr-3" style="text-align: left;padding-left: 5px;">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">  Emplois <span class="fa fa-warning fa-2x" style="color:#ff9633;float: right;"></span> </div>
                                            <div class="h6 mb-0 font-weight-bold text-gray-800">
                                                <a href="<?=$app->getLink('membre','espace-membre',array('PParam'=>array('emplois')));?>">
                                                    <span style="color:rosybrown;">Tableau de bord</span>
                                                </a>
                                            </div> 
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php } else { ?>
                    <?php include ($app->includeFile($this->Application.'-dashboard-menu'));?>
                <?php } ?>
            <?php } ?>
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
                        <i class="fa fa-gauge-high"></i> Mon tableau de bord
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
                                <a class="dropdown-item" href="<?=$app->getLink('membre','espace-membre',array('PParam'=>array($this->Application,'profil')))?>">
                                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Mon profile
                                </a>
                                <div class="dropdown-divider"></div>
                                <?php if($app->InputSessions()->get('isAdmin')){?>
                                    <?php if($this->Application=='-'){?>
                                        <a class="dropdown-item" href="<?=$app->getLink('admin','espace-admin')?>">
                                            <i class="fas fa-list fa-sm fa-fw mr-2 text-gray-400"></i>Accès admin
                                        </a>
                                    <?php } else {?>
                                        <a class="dropdown-item" href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application)))?>">
                                            <i class="fas fa-list fa-sm fa-fw mr-2 text-gray-400"></i>Accès admin
                                        </a>
                                    <?php } ?>
                                <?php } ?>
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

    <!-- Bootstrap core JavaScript-->
    <!-- script src="vendor/jquery/jquery.min.js"></script-->
    <!-- script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script-->

    <!-- Core plugin JavaScript-->
    <!-- script src="vendor/jquery-easing/jquery.easing.min.js"></script-->

    <!-- Custom scripts for all pages-->
    <!-- script src="js/sb-admin-2.min.js"></script-->

    <!-- Page level plugins -->
    <!-- script src="vendor/chart.js/Chart.min.js"></script-->

    <!-- Page level custom scripts -->
    <!-- script src="js/demo/chart-area-demo.js"></script-->
    <!-- script src="js/demo/chart-pie-demo.js"></script-->

</div>