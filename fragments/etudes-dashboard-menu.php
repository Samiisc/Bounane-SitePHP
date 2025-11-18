<li class="nav-item">
    <a class="nav-link" href="<?=$app->getLink('membre','espace-membre',array('PParam'=>array($this->Application,'orientations')))?>" aria-expanded="true" aria-controls="collapse1">
        <i class="fas fa-fw fa-directions"></i>        <span>Orientation</span> <span class="fa fa-chevron-right" style="float: right;line-height: 25px;"></span>
    </a>
</li>
<!-- Nav Item - Pages preinscription -->
<li class="nav-item">
    <a class="nav-link" href="<?=$app->getLink('membre','espace-membre',array('PParam'=>array($this->Application,'preinscriptions')))?>" aria-expanded="true" aria-controls="collapse2">
        <i class="fas fa-fw fa-edit"></i>        <span>Préinscription</span> <span class="fa fa-chevron-right" style="float: right;line-height: 25px;"></span>
    </a>
</li>
<!-- Nav Item - Pages visas -->
<li class="nav-item">
    <a class="nav-link" href="<?=$app->getLink('membre','espace-membre',array('PParam'=>array($this->Application,'visas')))?>" aria-expanded="true" aria-controls="collapse3">
        <i class="fas fa-fw fa-contact-card"></i>        <span>Demandes visas</span> <span class="fa fa-chevron-right" style="float: right;line-height: 25px;"></span>
    </a>
</li>

<!-- Nav Item - Utilities Collapse Menu -->
<li class="nav-item">
    <a class="nav-link" href="<?=$app->getLink('membre','espace-membre',array('PParam'=>array($this->Application,'logements')))?>" aria-expanded="true" aria-controls="collapse4">
        <i class="fas fa-fw fa-bed"></i>        <span>Logement</span> <span class="fa fa-chevron-right" style="float: right;line-height: 25px;"></span>
    </a>
</li>

<!-- Nav Item - Utilities Collapse Menu -->
<li class="nav-item">
    <a class="nav-link" href="<?=$app->getLink('membre','espace-membre',array('PParam'=>array($this->Application,'bourses')))?>" aria-expanded="true" aria-controls="collapse5">
        <i class="fas fa-hand-holding-usd"></i>        <span>Bourses & aides</span> <span class="fa fa-chevron-right" style="float: right;line-height: 25px;"></span>
    </a>
</li>

<!-- Nav Item - Utilities Collapse Menu -->
<li class="nav-item">
    <a class="nav-link" href="<?=$app->getLink('membre','espace-membre',array('PParam'=>array($this->Application,'billets')))?>" aria-expanded="true" aria-controls="collapseUtilities">
        <i class="fas fa-fw fa-plane-departure"></i>        <span>Billets d'avion</span> <span class="fa fa-chevron-right" style="float: right;line-height: 25px;"></span>
    </a>
</li>

<!-- Divider -->
<hr class="sidebar-divider">

<!-- Divider -->
<hr class="sidebar-divider d-none d-md-block">