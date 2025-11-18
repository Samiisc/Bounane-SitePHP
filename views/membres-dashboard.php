<!-- Page Heading -->

    
    <!-- Begin Page Content -->
    <div class="container-fluid">
        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h4 mb-0 text-gray-800">
                <span class="bi bi-chevron-right" style="color:var(--LookAndFeel);"></span> 
                <a href="<?=$app->getLink('membre','espace-membre',array('PParam'=>array($this->Application)))?>"> Tableau de bord </a>
                <?php if(!empty($app->InputGets()->get('operation'))){ ?>
                    <span class="bi bi-chevron-right" style="color:var(--LookAndFeel);"></span> 
                <a href="<?=$app->getLink('membre','espace-membre',array('PParam'=>array($this->Application,$app->InputGets()->get('operation'))))?>"> <?= $this->Bredcrum[$app->InputGets()->get('operation')]?> </a>
                <?php } ?>
            </h1>
            <a href="<?=$app->getLink('membre','espace-membre',array('PParam'=>array('')))?>" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                class="fas fa-cogs fa-md text-white-600"></i> Mes appliations
            </a>
        </div>

        <!-- Content Row -->
        <?php if($app->getRoute()->getRouteName()=='membre') { ?>
            <?php if($this->Application!='-') { ?>
                <?php include ($app->includeFile($this->Application.'-dashboard-view'));?>
            <?php } else { ?>
                <div class="row">
                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" style="background: #fff;padding: 20px;">
                        
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="border: 2px dotted var(--LookAndFeel);">
                                <p style="text-align: justify;">Bonjour cher membre, <br/>certaines fonctionnalités du système sont en cours de maintenance pour améliorer 
                                    la qualité des services que nous mettons à votre disposition.</p>
                                <p>
                                    les signes suivants permettent de distinguer les tableaux de bord qui sont opérationnels de ceux qui ne le sont pas:<br/>&nbsp;<br/>
                                    <span class="fa fa-check-square fa-1x" style="color:green;"></span> Opérationnel <br/>
                                    <span class="fa fa-warning fa-1x" style="color:#ff9633;"></span> En maintenance
                                </p>
                            </div>
                        </div>
                        
                    </div>
                    <div class="col-lg-9 col-md-9 col-sm-6 col-xs-12" style="text-align: center;background: #fff;">
                        <img src="<?=$app->getImage('maintenance.jpg')?>" alt="Maintenance" style="max-height: 400px;width: 60%;"/>
                    </div>
                </div>
            <?php } ?>
        <?php } ?>
    </div>

