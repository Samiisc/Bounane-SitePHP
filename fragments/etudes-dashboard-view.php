<style type="text/css">
    tbody{
        font-size:13px;
    }
    tr{
        text-align: left;
    }
    td{
        padding:0px;
    }
    label{
        margin-bottom: 0px;
    }
</style>
<?php if($app->getRoute()->isViewNameEquals('espace-membre') && empty($app->InputGets()->get('operation'))) { ?>
    <?php if($this->DisplayProfilForm) { ?>
    <div class="card shadow mb-4 accordion" id="accordionExample">
        <div class="accordion-item">
            <h2 class="card-header accordion-header" id="headingOne" style="padding: 0px;">
                <button class="font-weight-bold text-primary accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne" style="background: #F8F9FC;">
                    <span class="fa fa-user" style="color:#E74A3B;"></span> &nbsp;Mise à jour de votre profil
                </button>
            </h2>
            <div id="collapseOne" class="accordion-collapse collapsed" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                <div class="card-body accordion-body" style="text-align: left;">
                    <div class="alert alert-warning" role="alert" style="font-size:14px;">
                        Si vous voyez ce bloc, cela veut dire que votre profil n'est pas bien renseigné pour vous permettre de ne plus resaisir les mêmes informations à chaque fois 
                        que vous souhaitez soumettre une demande. Faites le maintenant pour ne plus avoir à saisir les meme informations.
                    </div>
                    <form method="post" id="MemberProfilForm">
                    <input type="hidden" name="formName" value="MemberProfilForm"/>
                    <input type="hidden" name="ident" value="<?=$this->Profil->getIdent()?>"/>
                    <input type="hidden" name="membre" value="<?=$this->Profil->getMembre()?>"/>
                    <div class="row">
                        <?php if(empty($this->Profil->getTitre()) || $this->Profil->getTitre()=='NULL'){ ?>
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                            <label for="titre">Genre</label>
                            <select name="titre" class="form-control chosen-select">
                                <option value="">Choisir</option>
                                <option value="homme" <?=('homme'==$this->Profil->getTitre() ? 'selected':'')?>>Homme</option>
                                <option value="femme" <?=('femme'==$this->Profil->getTitre() ? 'selected':'')?>>Femme</option>
                            </select>
                        </div>
                        <?php } ?>
                        <?php if(empty($this->Profil->getPrenom()) || $this->Profil->getPrenom()=='NULL'){ ?>
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                            <label for="prenom">Prénom - officiel</label>
                            <input type="text" name="prenom" class="form-control" size="30" placeholder="Prénom" value="<?=($this->Profil->getPrenom()=='NULL' ? '' : $this->Profil->getPrenom());?>" style="height: 35px;"/>
                        </div>
                        <?php } ?>
                        <?php if(empty($this->Profil->getNom()) || $this->Profil->getNom()=='NULL'){ ?>
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                            <label for="nom">Nom - officiel</label>
                            <input type="text" name="nom" class="form-control" size="30" placeholder="Nom" value="<?=($this->Profil->getNom()=='NULL' ? '' : $this->Profil->getNom());?>" style="height: 35px;"/>
                        </div>
                        <?php } ?>
                        <?php if(empty($this->Profil->getTelephone()) || $this->Profil->getTelephone()=='NULL'){ ?>
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                            <label for="telephone">Téléphone</label>
                            <input type="tel" name="telephone"  class="form-control" size="20" placeholder="0" value="<?=($this->Profil->getTelephone()=='NULL' ? 0 : $this->Profil->getTelephone());?>" style="height: 35px;"/>
                        </div>
                        <?php } ?>
                        <?php if(empty($this->Profil->getEmail()) || $this->Profil->getEmail()=='NULL'){ ?>
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                            <label for="email">Adresse Email</label>
                            <input type="email" name="email"  class="form-control" size="40" placeholder="mon-email@test.com" value="<?=($this->Profil->getEmail()=='NULL' ? '' : $this->Profil->getEmail());?>" style="height: 35px;"/>
                        </div>
                        <?php } ?>
                        <?php if(empty($this->Profil->getPaysorigine()) || $this->Profil->getPaysorigine()=='NULL'){ ?>
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                            <label for="paysorigine">Pays d'origine</label>
                            <select name="paysorigine" class="form-control"   style="height: 30px;padding-top: 2px;">
                                <option value="">Choisir le pays</option>
                                <?php foreach ($this->Pays as $key=>$value) {?>
                                    <option value="<?=$value->pay_ident?>" <?=$value->pay_ident==$this->Profil->getPaysorigine() ? 'selected':''?>><?=$value->pay_libelle?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <?php } ?>
                        <?php if(empty($this->Profil->getPaysresidence()) || $this->Profil->getPaysresidence()=='NULL'){ ?>
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                            <label for="paysresidence">Pays de résidence</label>
                            <select name="paysresidence" class="form-control"   style="height: 30px;padding-top: 2px;">
                                <option value="">Choisir le pays</option>
                                <?php foreach ($this->Pays as $key=>$value) {?>
                                    <option value="<?=$value->pay_ident?>" <?=$value->pay_ident==$this->Profil->getPaysresidence() ? 'selected':''?>><?=$value->pay_libelle?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <?php } ?>
                        <?php if(empty($this->Profil->getVille()) || $this->Profil->getVille()=='NULL'){ ?>
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                            <label for="ville">Ville</label>
                            <input type="text" name="ville"  class="form-control" size="40" placeholder="Ville" value="<?=($this->Profil->getVille()=='NULL' ? '' : $this->Profil->getVille());?>" style="height: 35px;"/>
                        </div>
                        <?php } ?>
                        <?php if(empty($this->Profil->getAdresse()) || $this->Profil->getAdresse()=='NULL'){ ?>
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                            <label for="adresse">Adresse</label>
                            <input type="text" name="adresse"  class="form-control" size="100" placeholder="Adresse" value="<?=($this->Profil->getAdresse()=='NULL' ? '' : $this->Profil->getAdresse());?>" style="height: 35px;"/>
                        </div>
                        <?php } ?>
                        <?php if(empty($this->Profil->getDatenaissance()) || $this->Profil->getDatenaissance()=='NULL'){ ?>
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                            <label for="datenaissance">Date de naissance</label>
                            <input type="date" name="datenaissance"  class="form-control" value="<?=($this->Profil->getDatenaissance()=='NULL' ? '' : $this->Profil->getDatenaissance());?>" style="height: 35px;"/>
                        </div>
                        <?php } ?>
                        <?php if(empty($this->Profil->getLieunaissance()) || $this->Profil->getLieunaissance()=='NULL'){ ?>
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                            <label for="lieunaissance">Lieu de naissance</label>
                            <input type="text" name="lieunaissance"  class="form-control" size="100" placeholder="Adresse" value="<?=($this->Profil->getLieunaissance()=='NULL' ? '' : $this->Profil->getLieunaissance());?>" style="height: 35px;"/>
                        </div>
                        <?php } ?>
                        
                        <?php if(empty($this->Profil->getPapiertype()) || $this->Profil->getPapiertype()=='NULL'){ ?>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 mt-2" style="padding-left: 25px;padding-right: 25px;">
                            <label for="papiertype">Pièce : Type</label>
                            <div class="row radioBox">
                                <div class="col-lg-3"><input type="radio" name="papiertype" value="cni" <?=($this->Profil->getPapiertype()=='cni' ? 'checked' : '');?>> CNI</div>
                                <div class="col-lg-3"><input type="radio" name="papiertype" value="passeport" <?=($this->Profil->getPapiertype()=='passeport' ? 'checked' : '');?>> Passeport</div>
                                <div class="col-lg-3"><input type="radio" name="papiertype" value="consulaire" <?=($this->Profil->getPapiertype()=='consulaire' ? 'checked' : '');?>> Consulaire</div>
                                <div class="col-lg-3"><input type="radio" name="papiertype" value="autre" <?=($this->Profil->getPapiertype()=='autre' ? 'checked' : '');?>> Autre</div>
                            </div>
                        </div>
                        <?php } ?>
                        <?php if(empty($this->Profil->getPapiernumero()) || $this->Profil->getPapiernumero()=='NULL'){ ?>
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                            <label for="papiernumero">Pièce : Numéro</label>
                            <input type="text" name="papiernumero" class="form-control" size="20" placeholder="Numéro" value="<?=($this->Profil->getPapiernumero()=='NULL' ? '' : $this->Profil->getPapiernumero());?>" style="height: 35px;"/>
                        </div>
                        <?php } ?>
                        <?php if(empty($this->Profil->getPapierpays()) || $this->Profil->getPapierpays()=='NULL'){ ?>
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                            <label for="papierpays">Pièce : Pays délivrance</label>
                            <select name="papierpays" class="form-control"  style="height: 30px;padding-top: 2px;">
                                <option value="">Choisir le pays</option>
                                <?php foreach ($this->Pays as $key=>$value) {?>
                                    <option value="<?=$value->pay_ident?>" <?=$value->pay_ident==$this->Profil->getPapierpays() ? 'selected':''?>><?=$value->pay_libelle?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <?php } ?>
                        <?php if(empty($this->Profil->getPapierdebut()) || $this->Profil->getPapierdebut()=='NULL'){ ?>
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                            <label for="papierdebut">Pièce : Date délivrance</label>
                            <input type="date" name="papierdebut" class="form-control" size="20" placeholder="" value="<?=($this->Profil->getPapierdebut()=='NULL' ? '' : $this->Profil->getPapierdebut());?>" style="height: 35px;"/>
                        </div>
                        <?php } ?>
                        <?php if(empty($this->Profil->getPapierfin()) || $this->Profil->getPapierfin()=='NULL'){ ?>
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                            <label for="papierfin">Pièce : Date expiration</label>
                            <input type="date" name="papierfin" class="form-control" size="20" placeholder="" value="<?=($this->Profil->getPapierfin()=='NULL' ? '' : $this->Profil->getPapierfin());?>" style="height: 35px;"/>
                        </div>
                        <?php } ?>
                        <?php if(empty($this->Profil->getPassportfin()) || $this->Profil->getPassportfin()=='NULL'){ ?>
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                            <label for="passportfin">Expiration du passeport</label>
                            <input type="date" name="passportfin"  class="form-control" value="<?=($this->Profil->getPassportfin()=='NULL' ? '' : $this->Profil->getPassportfin());?>" style="height: 40px;">
                        </div>
                        <?php } ?>
                        
                        <?php if(empty($this->Profil->getBacannee()) || $this->Profil->getBacannee()=='NULL'){ ?>
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                            <label for="bacannee">Baccalauréat : Année</label>
                            <select name="bacannee" class="form-control"  style="height: 30px;padding-top: 2px;">
                                <option value="">Choisir</option>
                                <?php for ($i=(int)date('Y')-10; $i<=(int)date('Y')+5; $i++) {?>
                                    <option value="<?=$i?>" <?=$i==$this->Profil->getBacannee() ? 'selected':''?>><?=$i?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <?php } ?>
                        <?php if(empty($this->Profil->getBacserie()) || $this->Profil->getBacserie()=='NULL'){ ?>
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                            <label for="bacserie">Baccalauréat : Série</label>
                            <input type="text" name="bacserie"  class="form-control" size="10" placeholder="Série" value="<?=($this->Profil->getBacserie()=='NULL' ? '' : $this->Profil->getBacserie());?>" style="height: 35px;"/>
                        </div>
                        <?php } ?>
                        <?php if(empty($this->Profil->getBactentatives()) || $this->Profil->getBactentatives()=='NULL'){ ?>
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                            <label for="bactentatives">Baccalauréat : Tentatives</label>
                            <input type="number" name="bactentatives"  class="form-control" min="1" max="9" size="1" value="1" value="<?=($this->Profil->getBactentatives()=='NULL' ? 1 : $this->Profil->getBactentatives());?>" style="height: 35px;width:100%;">
                        </div>
                        <?php } ?>
                        <?php if(empty($this->Profil->getDernierdiplome()) || $this->Profil->getDernierdiplome()=='NULL'){ ?>
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                            <label for="dernierdiplome">Dernier diplôme : Titre</label>
                            <input type="text" name="dernierdiplome"  class="form-control" size="20" placeholder="Nom diplome" value="<?=($this->Profil->getDernierdiplome()=='NULL' ? '' : $this->Profil->getDernierdiplome());?>" style="height: 35px;"/>
                        </div>
                        <?php } ?>
                        <?php if(empty($this->Profil->getDiplomeannee()) || $this->Profil->getDiplomeannee()=='NULL'){ ?>
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                            <label for="diplomeannee">Dernier diplôme : Année</label>
                            <select name="diplomeannee" class="form-control"  style="height: 30px;padding-top: 2px;">
                            <option value="">Choisir</option>
                                <?php for ($i=(int)date('Y')-10; $i<=(int)date('Y')+5; $i++) {?>
                                    <option value="<?=$i?>" <?=$i==$this->Profil->getDiplomeannee() ? 'selected':''?>><?=$i?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <?php } ?>
                        <?php if(empty($this->Profil->getDiplomedomaine()) || $this->Profil->getDiplomedomaine()=='NULL'){ ?>
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                            <label for="diplomedomaine">Dernier diplôme : Domaine</label>
                            <input type="text" name="diplomedomaine"  class="form-control" size="20" placeholder="Domaine étude" value="<?=($this->Profil->getDiplomedomaine()=='NULL' ? '' : $this->Profil->getDiplomedomaine());?>" style="height: 35px;"/>
                        </div>
                        <?php } ?>
                        <?php if(empty($this->Profil->getSpecialite()) || $this->Profil->getSpecialite()=='NULL'){ ?>
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                            <label for="specialite">Dernier diplôme : Spécialité</label>
                            <input type="text" name="specialite"  class="form-control" size="20" placeholder="Spécialité étude" value="<?=($this->Profil->getSpecialite()=='NULL' ? '' : $this->Profil->getSpecialite());?>" style="height: 35px;"/>
                        </div>
                        <?php } ?>
                        <?php if(empty($this->Profil->getDiplomeetablissement()) || $this->Profil->getDiplomeetablissement()=='NULL'){ ?>
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                            <label for="diplomeetablissement">Dernier diplôme : Etablissement</label>
                            <input type="text" name="diplomeetablissement"  class="form-control" size="20" placeholder="Etablissement" value="<?=($this->Profil->getDiplomeetablissement()=='NULL' ? '' : $this->Profil->getDiplomeetablissement());?>" style="height: 35px;"/>
                        </div>
                        <?php } ?>                        
                        <?php if(empty($this->Profil->getDiplomepays()) || $this->Profil->getDiplomepays()=='NULL'){ ?>
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                            <label for="diplomepays">Dernier diplôme : Pays</label>
                            <select name="diplomepays" class="form-control"  style="height: 30px;padding-top: 2px;">
                                <option value="">Choisir</option>
                                <?php foreach ($this->Pays as $key=>$value) {?>
                                    <option value="<?=$value->pay_ident?>" <?=$value->pay_ident==$this->Profil->getDiplomepays() ? 'selected':''?>><?=$value->pay_libelle?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <?php } ?>
                        <?php if(empty($this->Profil->getDiplomeville()) || $this->Profil->getDiplomeville()=='NULL'){ ?>
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                            <label for="diplomeville">Dernier diplôme : Ville</label>
                            <input type="text" name="diplomeville"  class="form-control" size="20" placeholder="Ville" value="<?=($this->Profil->getDiplomeville()=='NULL' ? '' : $this->Profil->getDiplomeville())?>" style="height: 35px;"/>
                        </div>
                        <?php } ?>
                        <?php if(empty($this->Profil->getNiveau()) || $this->Profil->getNiveau()=='NULL'){ ?>
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                            <label for="niveau">Niveau actuel</label>
                            <select name="niveau" class="form-control" style="height: 35px;">
                                <option value="">Choisir</option>
                                <?php foreach ($this->Niveaux as $key=>$value) {?>
                                    <option value="<?=$value->niv_ident?>" <?=$value->niv_ident==$this->Profil->getNiveau() ? 'selected':''?>><?=$value->niv_libelle?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <?php } ?>
                        <?php if(empty($this->Profil->getActiviteactuelle()) || $this->Profil->getActiviteactuelle()=='NULL'){ ?>
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                            <label for="activiteactuelle">Activité actuelle</label>
                            <input type="text" name="activiteactuelle"  class="form-control" size="50" placeholder="Activité" value="<?=($this->Profil->getActiviteactuelle()=='NULL' ? '' : $this->Profil->getActiviteactuelle())?>" style="height: 35px;"/>
                        </div>
                        <?php } ?>
                        
                        <div class="col-12">&nbsp;</div>
                        <div class="col-lg-8 col-md-8 col-sm-7 col-xs-12 mt-2" style="font-style: italic;font-size: 13px;padding-top: 20px;">
                            <input type="checkbox" value="1" name="traite" role="switch"  checked style="width: 25px;border-color: var(--LookAndFeel);" onclick="return false;"/>
                            <span style="color:var(--LookAndFeel);">&nbsp;En cliquant sur mettre à jour, vous certifiez l'exactitude des informations fournies</span>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-5 col-xs-12 mt-2" style="text-align: right;">
                            <button class="btn px-5 mt-2" type="submit" style="background:var(--LookAndFeel);color:white;">Mettre à jour</button>
                        </div>
                    </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php } ?>
<div class="row">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1"> Accueil & orientations </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <span class="badge bg-danger" style="border-radius: 20px;"><?=$this->Compteur->nbrOrientations?></span> 
                             <a href="<?=$app->getLink('membre', 'espace-membre',array('PParam'=>array('etudes','orientations')))?>"> <span style="color:rosybrown;">Demandes</span> </a> 
                        </div> 
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-fw fa-directions fa-2x text-gray-300"></i>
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
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1"> Préinscriptions </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <span class="badge bg-danger" style="border-radius: 20px;"><?=$this->Compteur->nbrPreinscriptions?></span> 
                            <a href="<?=$app->getLink('membre', 'espace-membre',array('PParam'=>array('etudes','preinscriptions')))?>"> <span style="color:rosybrown;">Demandes</span></a>
                        </div> 
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-fw fa-edit fa-2x text-gray-300"></i>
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
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1"> Demandes de visas </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <span class="badge bg-danger" style="border-radius: 20px;"><?=$this->Compteur->nbrVisas?></span> 
                            <a href="<?=$app->getLink('membre', 'espace-membre',array('PParam'=>array('etudes','visas')))?>"> <span style="color:rosybrown;">Demandes</span></a>
                        </div> 
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-fw fa-contact-card fa-2x text-gray-300"></i>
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
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1"> Bourses & aides </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <span class="badge bg-danger" style="border-radius: 20px;"><?=$this->Compteur->nbrBourses?></span> 
                            <a href="<?=$app->getLink('membre', 'espace-membre',array('PParam'=>array('etudes','bourses')))?>"> <span style="color:rosybrown;">Demandes</span></a>
                        </div> 
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-hand-holding-usd fa-2x text-gray-300"></i>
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
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1"> Billets d'avion </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <span class="badge bg-danger" style="border-radius: 20px;"><?=$this->Compteur->nbrBillets?></span> 
                            <a href="<?=$app->getLink('membre', 'espace-membre',array('PParam'=>array('etudes','billets')))?>"> <span style="color:rosybrown;">Demandes</span></a>
                        </div> 
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-fw fa-plane-departure fa-2x text-gray-300"></i>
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
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1"> Logements </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <span class="badge bg-danger" style="border-radius: 20px;"><?=$this->Compteur->nbrLogements?></span> 
                            <a href="<?=$app->getLink('membre', 'espace-membre',array('PParam'=>array('etudes','logements')))?>"> <span style="color:rosybrown;">Demandes</span> </a>
                        </div> 
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-fw fa-bed fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php  } else {  ?>
    <!-- DataTales Example -->
    <?php  if($app->InputGets()->get('operation') != 'profil') { ?>
    <div class="card shadow mb-4 accordion" id="accordionExample">
        <div class="accordion-item">
            <h2 class="card-header accordion-header" id="headingOne" style="padding: 0px;">
                <button class="font-weight-bold text-primary accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne" style="background: #F8F9FC;">
                    <span class="fa fa-edit" style="color:#E74A3B;"></span> &nbsp;Affichage / Création / Modification
                </button>
            </h2>
            <div id="collapseOne" class="accordion-collapse collapsed" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                <div class="card-body accordion-body" style="text-align: left;">
                    <?php  if(!empty($app->InputGets()->get('operation')) && $app->InputGets()->get('operation')=='preinscriptions') { ?>
                        <?php include ($app->includeFile('membre-preinscription-form'));?>
                    <?php  } ?>
                    <?php  if(!empty($app->InputGets()->get('operation')) && $app->InputGets()->get('operation')=='orientations') { ?>
                        <?php include ($app->includeFile('membre-orientation-form'));?>
                    <?php  } ?>
                    <?php  if(!empty($app->InputGets()->get('operation')) && $app->InputGets()->get('operation')=='visas') { ?>
                        <?php include ($app->includeFile('membre-visa-form'));?>
                    <?php  } ?>
                    <?php  if(!empty($app->InputGets()->get('operation')) && $app->InputGets()->get('operation')=='logements') { ?>
                        <?php include ($app->includeFile('membre-logement-form'));?>
                    <?php  } ?>
                    <?php  if(!empty($app->InputGets()->get('operation')) && $app->InputGets()->get('operation')=='billets') { ?>
                        <?php include ($app->includeFile('membre-billet-form'));?>
                    <?php  } ?>
                    <?php  if(!empty($app->InputGets()->get('operation')) && $app->InputGets()->get('operation')=='bourses') { ?>
                        <?php include ($app->includeFile('membre-bourse-form'));?>
                    <?php  } ?>
                </div>
            </div>
        </div>
    </div>
    <?php  } ?>
    
    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-header py-2" style="line-height: 40px;">
            <h6 class="m-0 font-weight-bold text-primary" style="display: inline-block;">
                <span class="fa fa-list" style="color:#E74A3B;"></span> <?=$this->Bredcrum[$app->InputGets()->get('operation')]?>
            </h6>
            <?php  if($app->InputGets()->get('operation') != 'profil') { ?>
                <a href="<?=$app->getLink('membre','espace-membre',array('PParam'=>array($this->Application,$app->InputGets()->get('operation')),'RParam'=>array('xid'=>0)))?>" class="btn btn-sm btn-primary" id="" style="height: 35px;line-height: 20px;padding: 5px;font-size: 12px;float: right;" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Nouvelle demande">
                    <i class="fa fa-edit" style="color:white"></i> Créer
                </a>
            <?php  } ?>
        </div>
        <div class="card-body">
            <?php  if($app->InputGets()->get('operation') == 'profil') { ?>
                <style type="text/css">
                    .titre{
                        color:gray;
                        font-weight: 500;
                    }
                    .valeur{
                        color:var(--LookAndFeel);
                        font-style: italic;
                    }
                    legend{
                        border:1px solid var(--LookAndFeel);
                        border-left: none;
                        border-right: none;
                        line-height: 25px;
                        font-weight: 500;
                    }
                </style>
                <div class="row" style="font-size:14px;text-align: left;">
                    <div class="col-md-4 col-md-4 col-sm-6 col-xs-12">
                        <fieldset>
                            <legend><span class="fa fa-user"></span> Infomations civiles</legend>
                            <div class="row" style="line-height: 25px;">
                                <div class="col-md-4 col-md-4 col-sm-6 col-xs-12 titre">Origine</div>
                                <div class="col-md-8 col-md-8 col-sm-6 col-xs-12 valeur">
                                    <?php foreach ($this->Pays as $key=>$value) {?>
                                        <?php if ($value->pay_ident==$this->MemberProfilForm->getPaysorigine()) {?>
                                            <?= ucfirst($value->pay_libelle)?>
                                        <?php } ?>
                                    <?php } ?>
                                </div>
                                <div class="col-md-4 col-md-4 col-sm-6 col-xs-12 titre">Genre</div>
                                <div class="col-md-8 col-md-8 col-sm-6 col-xs-12 valeur"><?=(($this->MemberProfilForm->getTitre() != 'NULL' && !empty($this->MemberProfilForm->getTitre())) ? ucfirst($this->MemberProfilForm->getTitre()) : '-')?></div>
                                <div class="col-md-4 col-md-4 col-sm-6 col-xs-12 titre">Prénom</div>
                                <div class="col-md-8 col-md-8 col-sm-6 col-xs-12 valeur"><?=(($this->MemberProfilForm->getPrenom() != 'NULL' && !empty($this->MemberProfilForm->getPrenom())) ? ucfirst($this->MemberProfilForm->getPrenom()) : '-')?></div>
                                <div class="col-md-4 col-md-4 col-sm-6 col-xs-12 titre">Nom</div>
                                <div class="col-md-8 col-md-8 col-sm-6 col-xs-12 valeur"><?=(($this->MemberProfilForm->getNom() != 'NULL' && !empty($this->MemberProfilForm->getNom())) ? ucfirst($this->MemberProfilForm->getNom()) : '-')?></div>
                                <div class="col-md-4 col-md-4 col-sm-6 col-xs-12 titre">Né le</div>
                                <div class="col-md-8 col-md-8 col-sm-6 col-xs-12 valeur"><?=(($this->MemberProfilForm->getDatenaissance() != 'NULL' && !empty($this->MemberProfilForm->getDatenaissance())) ? $this->MemberProfilForm->getDatenaissance() : '-')?></div>
                                <div class="col-md-4 col-md-4 col-sm-6 col-xs-12 titre">Lieux</div>
                                <div class="col-md-8 col-md-8 col-sm-6 col-xs-12 valeur"><?=(($this->MemberProfilForm->getLieunaissance() != 'NULL' && !empty($this->MemberProfilForm->getLieunaissance())) ? ucfirst($this->MemberProfilForm->getLieunaissance()) : '-')?></div>
                            </div>
                        </fieldset>
                    </div>
                    <div class="col-md-4 col-md-4 col-sm-6 col-xs-12">
                        <fieldset>
                            <legend><span class="fa fa-location-dot"></span> Résidence et contact</legend>
                            <div class="row" style="line-height: 25px;">
                                <div class="col-md-4 col-md-4 col-sm-6 col-xs-12 titre">Résidence</div>
                                <div class="col-md-8 col-md-8 col-sm-6 col-xs-12 valeur">
                                    <?php foreach ($this->Pays as $key=>$value) {?>
                                        <?php if ($value->pay_ident==$this->MemberProfilForm->getPaysresidence()) {?>
                                            <?= ucfirst($value->pay_libelle)?>
                                        <?php } ?>
                                    <?php } ?>
                                </div>
                                <div class="col-md-4 col-md-4 col-sm-6 col-xs-12 titre">Ville</div>
                                <div class="col-md-8 col-md-8 col-sm-6 col-xs-12 valeur"><?=(($this->MemberProfilForm->getVille() != 'NULL' && !empty($this->MemberProfilForm->getVille())) ? ucfirst($this->MemberProfilForm->getVille()) : '-')?></div>
                                <div class="col-md-4 col-md-4 col-sm-6 col-xs-12 titre">Email</div>
                                <div class="col-md-8 col-md-8 col-sm-6 col-xs-12 valeur"><?=(($this->MemberProfilForm->getEmail() != 'NULL' && !empty($this->MemberProfilForm->getEmail())) ? $this->MemberProfilForm->getEmail() : '-')?></div>
                                <div class="col-md-4 col-md-4 col-sm-6 col-xs-12 titre">Telephone</div>
                                <div class="col-md-8 col-md-8 col-sm-6 col-xs-12 valeur"><?=(($this->MemberProfilForm->getTelephone() != 'NULL' && !empty($this->MemberProfilForm->getTelephone())) ? $this->MemberProfilForm->getTelephone() : '-')?></div>
                                <div class="col-md-4 col-md-4 col-sm-6 col-xs-12 titre">Adresse</div>
                                <div class="col-md-8 col-md-8 col-sm-6 col-xs-12 valeur"><?=(($this->MemberProfilForm->getAdresse() != 'NULL' && !empty($this->MemberProfilForm->getAdresse())) ? $this->MemberProfilForm->getAdresse() : '-')?></div>
                            </div>
                        </fieldset>
                    </div>
                    <div class="col-md-4 col-md-4 col-sm-6 col-xs-12">
                        <fieldset>
                            <legend><span class="fa fa-file"></span> Document de voyage</legend>
                            <div class="row" style="line-height: 25px;">
                                <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Type</div>
                                <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur"><?=(($this->MemberProfilForm->getPapiertype() != 'NULL' && !empty($this->MemberProfilForm->getPapiertype())) ? ucfirst($this->MemberProfilForm->getPapiertype()) : '-')?></div>
                                <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Numéro</div>
                                <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur"><?=(($this->MemberProfilForm->getPapiernumero() != 'NULL' && !empty($this->MemberProfilForm->getPapiernumero())) ? $this->MemberProfilForm->getPapiernumero() : '-')?></div>
                                <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Délivé (au/en)</div>
                                <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur">
                                    <?php foreach ($this->Pays as $key=>$value) {?>
                                        <?php if ($value->pay_ident==$this->MemberProfilForm->getPapierpays()) {?>
                                            <?= ucfirst($value->pay_libelle)?>
                                        <?php } ?>
                                    <?php } ?>
                                </div>
                                <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Délivré le</div>
                                <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur"><?=(($this->MemberProfilForm->getPapierdebut() != 'NULL' && !empty($this->MemberProfilForm->getPapierdebut())) ? $this->MemberProfilForm->getPapierdebut() : '-')?></div>
                                <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Expire le</div>
                                <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur"><?=(($this->MemberProfilForm->getPapierfin() != 'NULL' && !empty($this->MemberProfilForm->getPapierfin())) ? $this->MemberProfilForm->getPapierfin() : '-')?></div>
                                <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Validité passport</div>
                                <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur"><?=(($this->MemberProfilForm->getPassportfin() != 'NULL' && !empty($this->MemberProfilForm->getPassportfin())) ? $this->MemberProfilForm->getPassportfin() : '-')?></div>
                            </div>
                        </fieldset>
                    </div>
                    <div class="col-md-12 col-md-12 col-sm-12 col-xs-12">&nbsp;</div>
                    <div class="col-md-12 col-md-12 col-sm-12 col-xs-12">
                        <fieldset>
                            <legend> <span class="fa fa-graduation-cap"></span> Etudes</legend>
                            <div class="row" style="line-height: 25px;">
                                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                    <div class="row">
                                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 titre">Année BAC</div>
                                        <div class="col-lg-8 col-md-8 col-sm-6 col-xs-12 valeur"><?=(($this->MemberProfilForm->getBacannee() != 'NULL' && !empty($this->MemberProfilForm->getBacannee())) ? ucfirst($this->MemberProfilForm->getBacannee()) : '-')?></div>
                                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 titre">Série BAC</div>
                                        <div class="col-lg-8 col-md-8 col-sm-6 col-xs-12 valeur"><?=(($this->MemberProfilForm->getBacserie() != 'NULL' && !empty($this->MemberProfilForm->getBacserie())) ? $this->MemberProfilForm->getBacserie() : '-')?></div>
                                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 titre">Tentatives</div>
                                        <div class="col-lg-8 col-md-8 col-sm-6 col-xs-12 valeur"><?=(($this->MemberProfilForm->getBactentatives() != 'NULL' && !empty($this->MemberProfilForm->getBactentatives())) ? $this->MemberProfilForm->getBactentatives() : '-')?></div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                    <div class="row">
                                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 titre">Diplôme</div>
                                        <div class="col-lg-8 col-md-8 col-sm-6 col-xs-12 valeur"><?=(($this->MemberProfilForm->getDernierdiplome() != 'NULL' && !empty($this->MemberProfilForm->getDernierdiplome())) ? ucfirst($this->MemberProfilForm->getDernierdiplome()) : '-')?></div>
                                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 titre">Domaine</div>
                                        <div class="col-lg-8 col-md-8 col-sm-6 col-xs-12 valeur"><?=(($this->MemberProfilForm->getDiplomedomaine() != 'NULL' && !empty($this->MemberProfilForm->getDiplomedomaine())) ? $this->MemberProfilForm->getDiplomedomaine() : '-')?></div>
                                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 titre">Année</div>
                                        <div class="col-lg-8 col-md-8 col-sm-6 col-xs-12 valeur"><?=(($this->MemberProfilForm->getDiplomeannee() != 'NULL' && !empty($this->MemberProfilForm->getDiplomeannee())) ? $this->MemberProfilForm->getDiplomeannee() : '-')?></div>
                                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 titre">Pays</div>
                                        <div class="col-lg-8 col-md-8 col-sm-6 col-xs-12 valeur">
                                            <?php foreach ($this->Pays as $key=>$value) {?>
                                                <?php if ($value->pay_ident==$this->MemberProfilForm->getDiplomepays()) {?>
                                                    <?= ucfirst($value->pay_libelle)?>
                                                <?php } ?>
                                            <?php } ?>
                                        </div>
                                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 titre">Ville</div>
                                        <div class="col-lg-8 col-md-8 col-sm-6 col-xs-12 valeur"><?=(($this->MemberProfilForm->getDiplomeville() != 'NULL' && !empty($this->MemberProfilForm->getDiplomeville())) ? $this->MemberProfilForm->getDiplomeville() : '-')?></div>
                                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 titre">Etablissement</div>
                                        <div class="col-lg-8 col-md-8 col-sm-6 col-xs-12 valeur"><?=(($this->MemberProfilForm->getDiplomeetablissement() != 'NULL' && !empty($this->MemberProfilForm->getDiplomeetablissement())) ? $this->MemberProfilForm->getDiplomeetablissement() : '-')?></div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                    <div class="row">
                                        <div class="col-lg-5 col-md-5 col-sm-6 col-xs-12 titre">Niveau acuel</div>
                                        <div class="col-lg-7 col-md-7 col-sm-6 col-xs-12 valeur">
                                            <?php foreach ($this->Niveaux as $key=>$value) {?>
                                                <?php if ($value->niv_ident==$this->MemberProfilForm->getNiveau()) {?>
                                                    <?= ucfirst($value->niv_libelle)?>
                                                <?php } ?>
                                            <?php } ?>
                                        </div>
                                        <div class="col-lg-5 col-md-5 col-sm-6 col-xs-12 titre">Spécialité</div>
                                        <div class="col-lg-7 col-md-7 col-sm-6 col-xs-12 valeur"><?=(($this->MemberProfilForm->getSpecialite() != 'NULL' && !empty($this->MemberProfilForm->getSpecialite())) ? $this->MemberProfilForm->getSpecialite() : '-')?></div>
                                        <div class="col-lg-5 col-md-5 col-sm-6 col-xs-12 titre">Activité actuelle</div>
                                        <div class="col-lg-7 col-md-7 col-sm-6 col-xs-12 valeur"><?=(($this->MemberProfilForm->getActiviteactuelle() != 'NULL' && !empty($this->MemberProfilForm->getActiviteactuelle())) ? $this->MemberProfilForm->getActiviteactuelle() : '-')?></div>
                                    </div>
                                </div>
                            </div>
                        </fieldset>
                    </div>
                    <div class="col-md-12 col-md-12 col-sm-12 col-xs-12">&nbsp;</div>
                      
                    <div class="col-md-12 col-md-12 col-sm-12 col-xs-12">
                        <fieldset>
                            <legend><span class="fa fa-edit"></span> Metrre à jour votre mot de passe</legend>
                            <div class="row" style="line-height: 25px;">
                                <form method="post" name="MemberPasswordForm" id="MemberPasswordForm">
                                    <input type="hidden" name="formName" value="MemberPasswordForm"/>
                                    <div class="row" style="line-height: 25px;">
                                        <?php if(sizeof($this->MemberPasswordForm->getValidator()->getErrors())>0) { ?>
                                        <div class="col-md-12" style="text-align: left;">
                                            <ul style="margin-bottom: 15px;font-style: italic;font-size:12px;"> <?php foreach ($this->MemberPasswordForm->getValidator()->getErrors() as $champ=>$errItem) { echo '<li style="color:red;"><i class="fa-solid fa-arrow-right"></i> '.$errItem.'</li>'; }?> </ul>
                                        </div>
                                        <?php } ?>
                                        <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12">
                                            <label for="mdp1">Nouveau mot de passe</label>
                                            <input type="password" name="passwd1"  id="passwd1" class="form-control" value="" style="height: 35px;" required="true">
                                        </div>
                                        <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12">
                                            <label for="mdp1">Confirmer le mot de passe</label>
                                            <input type="password" name="passwd2"  id="passwd2" class="form-control" value="" style="height: 35px;" required="true">
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                                            <label for="mdp3">&nbsp;</label>
                                            <button class="btn btn btn-sm btn-primary px-5 mt-0" type="submit" style="color:white;">
                                                Valider
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </fieldset>
                    </div>
                </div>
            <?php  } else { ?>
            <table id="datatable" class="table table-responsive table-bordered" style="width:100%">
                <?php  if(!empty($app->InputGets()->get('operation')) && $app->InputGets()->get('operation')=='preinscriptions') { ?>
                    <thead>
                        <tr>
                            <th scope="col">N°</th>
                            <th scope="col">Date</th>
                            <th scope="col">Pays</th>
                            <th scope="col">Ville</th>
                            <th scope="col">Université</th>
                            <th scope="col">Niveau</th>
                            <th scope="col" style="width: 7%;text-align: center;">Montant</th>
                            <th scope="col" style="width: 9%;text-align: center;">Recus</th>
                            <th scope="col" style="width: 10%;text-align: center;">Contrat</th>
                            <th scope="col" style="width: 6%;text-align: center;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($this->Preinscriptions as $k=>$v) { ?>
                            <tr>
                                <td><?=$k+1?></td>
                                <td><?=$v->epc_date_creation?></td>
                                <td><?=$v->pay_libelle?></td>
                                <td><?=$v->epd_ville_destination?></td>
                                <td><?=$v->epd_universite_destination?></td>
                                <td><?=$v->niv_libelle?></td>
                                <td style="text-align: center;"><?=number_format($v->epa_montant,0,0,' ')?></td>
                                <td style="text-align: center;">
                                    <?php if(!is_null($v->epa_reference) && !empty($v->epa_reference) && (string)$v->epa_reference!='NULL' && trim($v->epa_reference)!=''){?>
                                        <a href="<?=$app->getLink('etudes','impression-recus',array('PParam'=>array($v->epa_operation,$v->epc_dossier,$v->epa_reference),'RParam'=>array(md5(2))))?>" target="_blank" class="btn btn-info" id="" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Afficher le reçu">
                                            <i class="bi bi-file-earmark-pdf-fill" style="padding:2px;"></i> PDF
                                        </a>
                                    <?php } else {?>
                                        <span class="fa fa-remove" style="color:red;"></span> <i>Impayé</i>
                                    <?php } ?>
                                </td>
                                <td style="text-align: center;">
                                    <?php if(!empty($v->epa_reference)){?>
                                        <?php if($v->epa_approuve){?>
                                            <a href="<?=$app->getLink('etudes','impression-recus',array('PParam'=>array($v->epa_operation,$v->epc_dossier,$v->epa_reference),'RParam'=>array(md5(1))))?>" target="_blank" class="btn btn-info" id="" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Télécharger le fichier">
                                                <i class="bi bi-file-earmark-pdf-fill" style="padding:2px;"></i> PDF
                                            </a>
                                        <?php } else { ?>
                                            <a href="<?=$app->getLink('etudes','validation-engagement',array('PParam'=>array($v->epa_operation,$v->epc_dossier,$v->epa_reference)))?>" target="_blank" class="btn btn-info" id="" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;border-color:var(--LookAndFeel);color:white;" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Signer le contrat">
                                                <i class="fa fa-edit" style="padding:2px;"></i> Signer
                                            </a>
                                        <?php } ?>
                                    <?php } else { ?>
                                        <span class="fa fa-warning" style="color:#EBBB57;"></span> <i>En attente</i>
                                    <?php } ?>
                                </td>
                                <td style="text-align: center;">
                                    <a href="<?=$app->getLink('membre','espace-membre',array('PParam'=>array($this->Application,$app->InputGets()->get('operation')),'RParam'=>array('xid'=>$v->epc_ident)))?>" class="btn btn-success" id="" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Modifier la demande">
                                        <i class="fa fa-edit" style="color:white"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                <?php  } elseif(!empty($app->InputGets()->get('operation')) && $app->InputGets()->get('operation')=='orientations') { ?>
                    <thead>
                        <tr>
                            <th scope="col">N°</th>
                            <th scope="col">Votre dipôme</th>
                            <th scope="col">Spécialité</th>
                            <th scope="col">Niveau actuel</th>
                            <th scope="col">Pays choisi</th>
                            <th scope="col">Date</th>
                            <th scope="col" style="width: 5%;">Traité</th>
                            <th scope="col" style="width: 8%;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($this->Orientations as $k=>$v) { ?>
                            <tr>
                                <td><?=$k+1?></td>
                                <td><?=$v->eto_diplome?></td>
                                <td><?=$v->eto_specialite?></td>
                                <td><?=$v->niv_libelle?></td>
                                <td><?=$v->pay_libelle?></td>
                                <td><?=$v->eto_date_creation?></td>
                                <td style="text-align: center;">
                                    <div class="form-check form-switch" onclick="return false;" style="display: inline-block;" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="<?=($v->eto_traite==1 ? 'Traité' : 'Non traité')?>">
                                        <input type="checkbox" value="1" name="traite" role="switch"  class="form-check-input" <?=($v->eto_traite==1 ? 'checked' : '')?> style="width: 40px;height: 20px;border-color: var(--LookAndFeel);"/>
                                    </div>
                                </td>
                                <td style="text-align: center;">
                                    <a href="<?=$app->getLink('membre','espace-membre',array('PParam'=>array($this->Application,$app->InputGets()->get('operation')),'RParam'=>array('xid'=>$v->eto_ident)))?>" class="btn btn-success" id="" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Modifier la demande">
                                        <i class="fa fa-edit" style="color:white"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                <?php  } elseif(!empty($app->InputGets()->get('operation')) && $app->InputGets()->get('operation')=='visas') { ?>
                    <thead>
                        <tr>
                            <th scope="col">N°</th>
                            <th scope="col">Pays</th>
                            <th scope="col">Ville</th>
                            <th scope="col">Universté</th>
                            <th scope="col">Date</th>
                            <th scope="col" style="width: 5%;">PP</th>
                            <th scope="col" style="width: 5%;">LOG</th>
                            <th scope="col" style="width: 5%;">PEC</th>
                            <th scope="col" style="width: 5%;">Traité</th>
                            <th scope="col" style="width: 5%;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($this->Visas as $k=>$v) { ?>
                            <tr>
                                <td><?=$k+1?></td>
                                <td><?=$v->pay_libelle?></td>
                                <td><?=$v->vov_ville?></td>
                                <td><?=$v->vov_universite?></td>
                                <td><?=$v->vov_date_creation?></td>
                                <td style="text-align: center;"><?=($v->vov_passeport==1 ? '<span class="fa fa-check" style="color:green"></span>' : '<span class="fa fa-remove" style="color:red"></span>')?></td>
                                <td style="text-align: center;"><?=($v->vov_logement==1 ? '<span class="fa fa-check"  style="color:green"></span>' : '<span class="fa fa-remove" style="color:red"></span>')?></td>
                                <td style="text-align: center;"><?=($v->vov_prise_encharge==1 ? '<span class="fa fa-check"  style="color:green"></span>' : '<span class="fa fa-remove" style="color:red"></span>')?></td>
                                <td style="text-align: center;">
                                    <div class="form-check form-switch" onclick="return false;"  style="display: inline-block;" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="<?=($v->vov_traite==1 ? 'Traité' : 'Non traité')?>">
                                        <input type="checkbox" value="1" name="traite" role="switch"  class="form-check-input" <?=($v->vov_traite==1 ? 'checked' : '')?> style="width: 40px;height: 20px;border-color: var(--LookAndFeel);"/>
                                    </div>
                                </td>
                                <td style="text-align: center;">
                                    <a href="<?=$app->getLink('membre','espace-membre',array('PParam'=>array($this->Application,$app->InputGets()->get('operation')),'RParam'=>array('xid'=>$v->vov_ident)))?>" class="btn btn-success" id="" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Modifier la demande">
                                        <i class="fa fa-edit" style="color:white"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                <?php  } elseif(!empty($app->InputGets()->get('operation')) && $app->InputGets()->get('operation')=='billets') { ?>
                    <thead>
                        <tr>
                            <th scope="col">N°</th>
                            <th scope="col">Pays</th>
                            <th scope="col">Ville</th>
                            <th scope="col">Type</th>
                            <th scope="col">Départ</th>
                            <th scope="col">Retour</th>
                            <th scope="col">Compagnie</th>
                            <th scope="col">Création</th>
                            <th scope="col" style="width: 5%;">Traité</th>
                            <th scope="col" style="width: 5%;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($this->Billets as $k=>$v) { ?>
                            <tr>
                                <td><?=$k+1?></td>
                                <td><?=$v->pay_libelle?></td>
                                <td><?=$v->vob_ville?></td>
                                <td><?=$v->vob_type_voyage?></td>
                                <td><?=$v->vob_date_voyage?></td>
                                <td><?=$v->vob_date_retour?></td>
                                <td><?=$v->voc_libelle?></td>
                                <td><?=$v->vob_date_creation?></td>
                                <td style="text-align: center;">
                                    <div class="form-check form-switch" onclick="return false;" style="display: inline-block;" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="<?=($v->vob_traite==1 ? 'Traité' : 'Non traité')?>">
                                        <input type="checkbox" value="1" name="traite" role="switch"  class="form-check-input" <?=($v->vob_traite==1 ? 'checked' : '')?> style="width: 40px;height: 20px;border-color: var(--LookAndFeel);"/>
                                    </div>
                                </td>
                                <td style="text-align: center;">
                                    <a href="<?=$app->getLink('membre','espace-membre',array('PParam'=>array($this->Application,$app->InputGets()->get('operation')),'RParam'=>array('xid'=>$v->vob_ident)))?>" class="btn btn-success" id="" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Modifier la demande">
                                        <i class="fa fa-edit" style="color:white"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                <?php  } elseif(!empty($app->InputGets()->get('operation')) && $app->InputGets()->get('operation')=='logements') { ?>
                    <thead>
                        <tr>
                            <th scope="col">N°</th>
                            <th scope="col">Pays</th>
                            <th scope="col">Ville</th>
                            <th scope="col">Universté</th>
                            <th scope="col">Niveau</th>
                            <th scope="col">Création</th>
                            <th scope="col" style="width: 5%;">Traité</th>
                            <th scope="col" style="width: 5%;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($this->Logements as $k=>$v) { ?>
                            <tr>
                                <td><?=$k+1?></td>
                                <td><?=$v->pay_libelle?></td>
                                <td><?=$v->etl_ville?></td>
                                <td><?=$v->etl_universite?></td>
                                <td><?=$v->niv_libelle?></td>
                                <td><?=$v->etl_date_creation?></td>
                                <td style="text-align: center;">
                                    <div class="form-check form-switch"  onclick="return false;" style="display: inline-block;" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="<?=($v->etl_traite==1 ? 'Traité' : 'Non traité')?>">
                                        <input type="checkbox" value="1" name="traite" role="switch"  class="form-check-input" <?=($v->etl_traite==1 ? 'checked' : '')?> style="width: 40px;height: 20px;border-color: var(--LookAndFeel);"/>
                                    </div>
                                </td>
                                <td style="text-align: center;">
                                    <a href="<?=$app->getLink('membre','espace-membre',array('PParam'=>array($this->Application,$app->InputGets()->get('operation')),'RParam'=>array('xid'=>$v->etl_ident)))?>" class="btn btn-success" id="" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Modifier la demande">
                                        <i class="fa fa-edit" style="color:white"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                <?php  } elseif(!empty($app->InputGets()->get('operation')) && $app->InputGets()->get('operation')=='bourses') { ?>
                    <thead>
                        <tr>
                            <th scope="col">N°</th>
                            <th scope="col">Pays</th>
                            <th scope="col">Ville</th>
                            <th scope="col">Universté</th>
                            <th scope="col">Niveau</th>
                            <th scope="col">Spécialité</th>
                            <th scope="col">Type</th>
                            <th scope="col">Création</th>
                            <th scope="col" style="width: 5%;">Traité</th>
                            <th scope="col" style="width: 5%;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($this->Bourses as $k=>$v) { ?>
                            <tr>
                                <td><?=$k+1?></td>
                                <td><?=$v->pay_libelle?></td>
                                <td><?=$v->etb_ville?></td>
                                <td><?=$v->etb_universite?></td>
                                <td><?=$v->niv_libelle?></td>
                                <td><?=$v->etb_specialite?></td>
                                <td><?=$v->etb_type_bourse?></td>
                                <td><?=$v->etb_date_creation?></td>
                                <td style="text-align: center;">
                                    <div class="form-check form-switch"  onclick="return false;" style="display: inline-block;" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="<?=($v->etb_traite==1 ? 'Traité' : 'Non traité')?>">
                                        <input type="checkbox" value="1" name="traite" role="switch"  class="form-check-input" <?=($v->etb_traite==1 ? 'checked' : '')?> style="width: 40px;height: 20px;border-color: var(--LookAndFeel);"/>
                                    </div>
                                </td>
                                <td style="text-align: center;">
                                    <a href="<?=$app->getLink('membre','espace-membre',array('PParam'=>array($this->Application,$app->InputGets()->get('operation')),'RParam'=>array('xid'=>$v->etb_ident)))?>" class="btn btn-success" id="" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Modifier la demande">
                                        <i class="fa fa-edit" style="color:white"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                <?php  }  ?>
            </table>
            <?php  } ?>
        </div>
    </div>
<?php  }  ?>
<?php  if($app->getRoute()->isViewNameEquals('mes-demandes-orientation') && $app->InputGets()->get('commande')=='lister') { ?>
    <?php if(!is_null($this->listOrientations)) { ?>
        <!-- DataTales Example -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <span class="fa fa-list" style="color:#E74A3B;"></span> Historique de vos demandes d'orientations
                </h6>
            </div>
            <div class="card-body">
                
                <table id="example" class="table table-striped table-bordered" style="width:100%">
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
    <?php } ?>
<?php } ?>

<script type="text/javascript">
    jQuery(document).ready(function(){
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
    });
</script>