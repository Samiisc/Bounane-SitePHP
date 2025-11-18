<li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapse1"
        aria-expanded="true" aria-controls="collapse1">
        <i class="fas fa-fw fa-cog"></i>
        <span>Studios</span>
    </a>
    <div id="collapse1" class="collapse" aria-labelledby="heading1" data-parent="#accordionSidebar">
        <div class="bg-white py-2 collapse-inner rounded">
            <a class="collapse-item" href="<?=$app->getLink('membre','studios',array('PParam'=>array($this->Application,'creer')))?>">Nouveau studio</a>
            <a class="collapse-item" href="<?=$app->getLink('membre','studios',array('PParam'=>array($this->Application,'lister')))?>">Voir mes studios</a>
        </div>
    </div>
</li>
<!-- Nav Item - Pages preinscription -->
<li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapse2"
        aria-expanded="true" aria-controls="collapse2">
        <i class="fas fa-fw fa-edit"></i>
        <span>Appartements</span>
    </a>
    <div id="collapse2" class="collapse" aria-labelledby="heading2" data-parent="#accordionSidebar">
        <div class="bg-white py-2 collapse-inner rounded">
            <a class="collapse-item" href="buttons.html">Nouvelle préinscription</a>
            <a class="collapse-item" href="cards.html">Mes préinscriptions</a>
        </div>
    </div>
</li>
<!-- Nav Item - Pages visas -->
<li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapse3"
        aria-expanded="true" aria-controls="collapse3">
        <i class="fas fa-fw fa-contact-card"></i>
        <span>Maisons & Villas</span>
    </a>
    <div id="collapse3" class="collapse" aria-labelledby="heading3" data-parent="#accordionSidebar">
        <div class="bg-white py-2 collapse-inner rounded">
            <a class="collapse-item" href="buttons.html">Nouveau studio</a>
            <a class="collapse-item" href="cards.html">Mes studios</a>
        </div>
    </div>
</li>

<!-- Nav Item - Utilities Collapse Menu -->
<li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseUtilities"
        aria-expanded="true" aria-controls="collapseUtilities">
        <i class="fas fa-bed"></i>
        <span>Bureaux</span>
    </a>
    <div id="collapseUtilities" class="collapse" aria-labelledby="headingUtilities"
        data-parent="#accordionSidebar">
        <div class="bg-white py-2 collapse-inner rounded">
            <a class="collapse-item" href="utilities-color.html">Demande de logment</a>
            <a class="collapse-item" href="utilities-border.html">Ma liste de demandes</a>
        </div>
    </div>
</li>

<!-- Nav Item - Utilities Collapse Menu -->
<li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseUtilities"
        aria-expanded="true" aria-controls="collapseUtilities">
        <i class="fas fa-hand-holding-usd"></i>
        <span>Terrains</span>
    </a>
    <div id="collapseUtilities" class="collapse" aria-labelledby="headingUtilities"
        data-parent="#accordionSidebar">
        <div class="bg-white py-2 collapse-inner rounded">
            <a class="collapse-item" href="utilities-color.html">Faire une demande</a>
            <a class="collapse-item" href="utilities-border.html">Historique des mes demandes</a>
        </div>
    </div>
</li>

<!-- Nav Item - Utilities Collapse Menu -->
<li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseUtilities"
        aria-expanded="true" aria-controls="collapseUtilities">
        <i class="fas fa-fw fa-plane-departure"></i>
        <span>Billets d'avion</span>
    </a>
    <div id="collapseUtilities" class="collapse" aria-labelledby="headingUtilities"
        data-parent="#accordionSidebar">
        <div class="bg-white py-2 collapse-inner rounded">
            <a class="collapse-item" href="utilities-color.html">Achat de billet d'avion</a>
            <a class="collapse-item" href="utilities-border.html">Ma liste de billets</a>
        </div>
    </div>
</li>

<!-- Divider -->
<hr class="sidebar-divider">

<!-- Divider -->
<hr class="sidebar-divider d-none d-md-block">