<!-- Begin Page Content -->
    <div class="container-fluid">
        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h4 mb-0 text-gray-800">
                <?php foreach ($this->Bredcrum['Tableau de bord'] as $key=>$value) {?>
                    <span class="bi bi-chevron-right" style="color:var(--LookAndFeel);"></span>
                    <a href="<?=$app->getLink($value['route'],$value['view'],array('PParam'=>$value['PParam'],'RParam'=>$value['RParam']))?>"> <?=$value['label']?></a>
                <?php } ?>
            </h1>
            <a href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array('synchronisation')))?>" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                class="fas fa-rotate fa-sm text-white-50"></i> Synchronisation des comptes
            </a>
        </div>
        
        <!-- Content Row -->
        <?php if($app->getRoute()->getRouteName()=='admin') { ?>
            <?php include ($app->includeFile('admin'.((is_null($app->InputGets()->get('application')) || empty($app->InputGets()->get('application'))) ? '' : '-'.$app->InputGets()->get('application')).'-dashboard'));?>
        <?php } ?>
    </div>