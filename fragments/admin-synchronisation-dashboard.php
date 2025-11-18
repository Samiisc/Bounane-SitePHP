<div class="row">
    <div class="tab-content col-lg-12" id="v-pills-tabContent" style="border: 0px solid red;width:100%;">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary" style="line-height: 20px;">
                    <span class="fa fa-list" style="color:#E74A3B;"></span> Liste des comptes
                    <a href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application),'RParam'=>array('xid'=>md5(0))))?>" class="btn btn-primary" id="" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;float: right;" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Tout synchroniser">
                        <i class="fa fa-rotate" style="color:white"></i> Tout synchroniser
                    </a>
                </h6>
            </div>
            <div class="card-body">
                <table id="datatable" class="table table-striped table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th scope="col" style="text-align: center;width:5%;">N°</th>
                            <th scope="col">Email</th>
                            <th scope="col">Prénom</th>
                            <th scope="col">Nom</th>
                            <th scope="col" style="width:10%;">Statut</th>
                            <th scope="col" style="text-align: center;width:5%;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($this->Profils as $key=>$value){ ?>
                        <tr>
                            <td style="text-align: center;width:5%;"><?=$value['id']?></td>
                            <td><?=$key?></td>
                            <td><?=$value['prenom']?></td>
                            <td><?=$value['nom']?></td>
                            <td>
                                <?=($value['nbrJours']<0 ? '<i class="bi bi-x-square" style="color:red"> Jamais</i>' : (($value['nbrJours']>=0 && $value['nbrJours']<=2)? '<i class="bi bi-check-square-fill" style="color:green"> Complète</i>' : '<i class="bi bi-exclamation-square-fill" style="color:#f89c0e"> Récente</i>'))?>
                            </td>
                            <td style="text-align: center;">
                                <a href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application),'RParam'=>array('xid'=>$value['ident'])))?>" class="btn btn-info" id="" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Synchroniser le compte">
                                    <i class="fa fa-rotate" style="color:white"></i>
                                </a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>