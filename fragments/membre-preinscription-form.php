<?php if($this->EtudesFormPreinscription->getTraite() || $this->EtudesFormPreinscription->getApprouver()){ ?>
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
    <div class="row" style="font-size:14px;text-align: left;padding-top: 15px;">
        <div class="col-md-8 col-md-8 col-sm-6 col-xs-12" style="margin-bottom: 15px;">
            <fieldset>
                <legend><span class="fa fa-user"></span> Civilité</legend>
                <div class="row" style="line-height: 25px;">
                    <div class="col-md-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="row">
                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Genre</div>
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormPreinscription->getTitre()) ? ucfirst($this->EtudesFormPreinscription->getTitre()) : '-'?></div>
                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Prénom</div>
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormPreinscription->getPrenom()) ? ucfirst($this->EtudesFormPreinscription->getPrenom()) : '-'?></div>
                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Nom</div>
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormPreinscription->getNom()) ? ucfirst($this->EtudesFormPreinscription->getNom()) : '-'?></div>
                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Origine</div>
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur">
                                <?php foreach ($this->Pays as $key=>$value) {?>
                                    <?php if ($value->pay_ident==$this->EtudesFormPreinscription->getOrigine()) {?>
                                        <?= ucfirst($value->pay_libelle)?>
                                    <?php } ?>
                                <?php } ?>
                            </div>
                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Né le</div>
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormPreinscription->getDatenaissance()) ? $this->EtudesFormPreinscription->getDatenaissance() : '-'?></div>
                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Lieu</div>
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormPreinscription->getLieunaissance()) ? ucfirst($this->EtudesFormPreinscription->getLieunaissance()) : '-'?></div>
                        </div>
                    </div>
                    <div class="col-md-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="row">
                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Résidence</div>
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur">
                                <?php foreach ($this->Pays as $key=>$value) {?>
                                    <?php if ($value->pay_ident==$this->EtudesFormPreinscription->getPays()) {?>
                                        <?= ucfirst($value->pay_libelle)?>
                                    <?php } ?>
                                <?php } ?>
                            </div>
                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Ville</div>
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormPreinscription->getVille()) ? ucfirst($this->EtudesFormPreinscription->getVille()) : '-'?></div>
                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Adresse</div>
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormPreinscription->getAdresse()) ? ucfirst($this->EtudesFormPreinscription->getAdresse()) : '-'?></div>
                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Email</div>
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormPreinscription->getEmail()) ? $this->EtudesFormPreinscription->getEmail() : '-'?></div>
                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Téléphone</div>
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormPreinscription->getTelephone1()) ? $this->EtudesFormPreinscription->getTelephone1() : '-'?></div>
                        </div>
                    </div>
                </div>
            </fieldset>
        </div>
        <div class="col-md-4 col-md-4 col-sm-6 col-xs-12" style="margin-bottom: 15px;">
            <fieldset>
                <legend><span class="fa fa-graduation-cap"></span> Documents de voyage</legend>
                <div class="row" style="line-height: 25px;">
                    <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Type document</div>
                    <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormPreinscription->getTypepapier()) ? ucfirst($this->EtudesFormPreinscription->getTypepapier()) : '-'?></div>
                    <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Numéro</div>
                    <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormPreinscription->getNumero()) ? $this->EtudesFormPreinscription->getNumero() : '-'?></div>
                    <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Date de début</div>
                    <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormPreinscription->getDatedelivrance()) ? $this->EtudesFormPreinscription->getDatedelivrance() : '-'?></div>
                    <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Date de fin</div>
                    <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormPreinscription->getDateexpiration()) ? $this->EtudesFormPreinscription->getDateexpiration() : '-'?></div>
                    <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Pays d'émition</div>
                    <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur">
                        <?php foreach ($this->Pays as $key=>$value) {?>
                            <?php if ($value->pay_ident==$this->EtudesFormPreinscription->getDelivrepar()) {?>
                                <?= ucfirst($value->pay_libelle)?>
                            <?php } ?>
                        <?php } ?>
                    </div>
                </div>
            </fieldset>
        </div>
        <div class="col-md-12 col-md-12 col-sm-12 col-xs-12" style="margin-bottom: 15px;">
            <fieldset>
                <legend><span class="fa fa-graduation-cap"></span> Etudes</legend>
                <div class="row" style="line-height: 25px;">
                    <div class="col-md-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="row">
                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Année BAC</div>
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur">
                                <?php for ($i=(int)date('Y')-10; $i<=(int)date('Y')+5; $i++) {?>
                                    <?php if ($i==$this->EtudesFormPreinscription->getAnneebac()) {?>
                                        <?=$i?>
                                    <?php } ?>
                                <?php } ?>
                            </div>
                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Série BAC</div>
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormPreinscription->getSeriebac()) ? ucfirst($this->EtudesFormPreinscription->getSeriebac()) : '-'?></div>
                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Nb Tentatives</div>
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormPreinscription->getNombrebac()) ? $this->EtudesFormPreinscription->getNombrebac() : '-'?></div>
                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Dernier diplôme</div>
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormPreinscription->getNomdiplome()) ? ucfirst($this->EtudesFormPreinscription->getNomdiplome()) : '-'?></div>
                            
                        </div>
                    </div>
                    <div class="col-md-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="row">
                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Année diplôme</div>
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur">
                                <?php for ($i=(int)date('Y')-10; $i<=(int)date('Y')+5; $i++) {?>
                                    <?php if ($i==$this->EtudesFormPreinscription->getAnneedernierdiplome()) {?>
                                        <?=$i?>
                                    <?php } ?>
                                <?php } ?>
                            </div>
                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Domaine études</div>
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormPreinscription->getDomainediplome()) ? ucfirst($this->EtudesFormPreinscription->getDomainediplome()) : '-'?></div>
                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Spécialité</div>
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormPreinscription->getSpecialitediplome()) ? ucfirst($this->EtudesFormPreinscription->getSpecialitediplome()) : '-'?></div>
                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Pays obtention</div>
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur">
                                <?php foreach ($this->Pays as $key=>$value) {?>
                                    <?php if ($value->pay_ident==$this->EtudesFormPreinscription->getPaysdiplome()) {?>
                                        <?= ucfirst($value->pay_libelle)?>
                                    <?php } ?>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="row">
                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Ville</div>
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormPreinscription->getVillediplome()) ? ucfirst($this->EtudesFormPreinscription->getVillediplome()) : '-'?></div>
                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Etablissement</div>
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormPreinscription->getEtablissementdiplome()) ? ucfirst($this->EtudesFormPreinscription->getEtablissementdiplome()) : '-'?></div>
                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Niveau actuel</div>
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur">
                                <?php foreach ($this->Niveaux as $key=>$value) {?>
                                    <?php foreach ($value as $k=>$val) {?>
                                        <?php if ($val->niv_ident==$this->EtudesFormPreinscription->getNiveauactuel()) {?>
                                            <?= ucfirst($val->niv_libelle)?>
                                        <?php } ?>
                                    <?php } ?>
                                <?php } ?>
                            </div>
                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Activité actuelle</div>
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormPreinscription->getActiviteactuelle()) ? ucfirst($this->EtudesFormPreinscription->getActiviteactuelle()) : '-'?></div>
                        </div>
                    </div>
                </div>
            </fieldset>
        </div>
        <div class="col-md-12 col-md-12 col-sm-12 col-xs-12" style="margin-bottom: 15px;">
            <fieldset>
                <legend><span class="fa fa-location-pin"></span> Destinations</legend>
                <div class="row" style="line-height: 25px;">
                    <div class="col-md-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="row">
                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Pays - choix 1</div>
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur">
                                <?php foreach ($this->Pays as $key=>$value) {?>
                                    <?php if ($value->pay_ident==$this->EtudesFormPreinscription->getPaysdestination()) {?>
                                        <?= ucfirst($value->pay_libelle)?>
                                    <?php } ?>
                                <?php } ?>
                            </div>
                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Ville - choix 1</div>
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormPreinscription->getVilledestination()) ? ucfirst($this->EtudesFormPreinscription->getVilledestination()) : '-'?></div>
                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Etablissement</div>
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormPreinscription->getUniversitedestination()) ? ucfirst($this->EtudesFormPreinscription->getUniversitedestination()) : '-'?></div>

                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Pays - choix 2</div>
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur">
                                <?php foreach ($this->Pays as $key=>$value) {?>
                                    <?php if ($value->pay_ident==$this->EtudesFormPreinscription->getPaysdestination2()) {?>
                                        <?= ucfirst($value->pay_libelle)?>
                                    <?php } ?>
                                <?php } ?>
                            </div>
                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Ville - choix 2</div>
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormPreinscription->getVilledestination2()) ? ucfirst($this->EtudesFormPreinscription->getVilledestination2()) : '-'?></div>
                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Etablissement</div>
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormPreinscription->getUniversitedestination2()) ? ucfirst($this->EtudesFormPreinscription->getUniversitedestination2()) : '-'?></div>
                        </div>
                    </div>
                    <div class="col-md-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="row">
                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Niveau cible</div>
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur">
                                <?php foreach ($this->Niveaux as $key=>$value) {?>
                                    <?php foreach ($value as $k=>$val) {?>
                                        <?php if ($val->niv_ident==$this->EtudesFormPreinscription->getNiveauetude()) {?>
                                            <?= ucfirst($val->niv_libelle)?>
                                        <?php } ?>
                                    <?php } ?>
                                <?php } ?>
                            </div>
                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Spécialité</div>
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormPreinscription->getSpecialiteetude()) ? ucfirst($this->EtudesFormPreinscription->getSpecialiteetude()) : '-'?></div>
                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Avez-vous déja un dossier ?</div>
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormPreinscription->getMultidepots()) ? ucfirst($this->EtudesFormPreinscription->getMultidepots()) : '-'?></div>
                        </div>
                    </div>
                    <div class="col-md-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="row">
                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Combien de fois ?</div>
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormPreinscription->getNbrmultidepots()) ? ucfirst($this->EtudesFormPreinscription->getNbrmultidepots()) : '0'?></div>
                            <div class="col-md-5 col-md-5 col-sm-6 col-xs-12 titre">Issue du précédent dossier</div>
                            <div class="col-md-7 col-md-7 col-sm-6 col-xs-12 valeur"><?=!empty($this->EtudesFormPreinscription->getConclusiondepots()) ? ucfirst($this->EtudesFormPreinscription->getConclusiondepots()) : '-'?></div>
                        </div>
                    </div>
                </div>
            </fieldset>
        </div>
        <div class="col-md-12 col-md-12 col-sm-12 col-xs-12" style="margin-bottom: 15px;">
            <fieldset>
                <legend><span class="fa fa-info-circle"></span> Compléments</legend>
                <div class="row" style="line-height: 25px;">
                    <div class="col-md-5 col-md-5 col-sm-12 col-xs-12">
                        <div class="row">
                            <div class="col-md-7 col-md-7 col-sm-8 col-xs-12 titre">J'ai un garant ?</div>
                            <div class="col-md-5 col-md-5 col-sm-4 col-xs-12 valeur"><?=!empty($this->EtudesFormPreinscription->getGarant()) ? ucfirst($this->EtudesFormPreinscription->getGarant()) : '-'?></div>
                            <div class="col-md-7 col-md-7 col-sm-8 col-xs-12 titre">Tèl d'un parent</div>
                            <div class="col-md-5 col-md-5 col-sm-4 col-xs-12 valeur"><?=!empty($this->EtudesFormPreinscription->getParenttel()) ? $this->EtudesFormPreinscription->getParenttel() : '-'?></div>
                            <div class="col-md-7 col-md-7 col-sm-8 col-xs-12 titre">Porteur du dossier</div>
                            <div class="col-md-5 col-md-5 col-sm-4 col-xs-12 valeur"><?=!empty($this->EtudesFormPreinscription->getRepresentant()) ? ucfirst($this->EtudesFormPreinscription->getRepresentant()) : '-'?></div>
                            <div class="col-md-7 col-md-7 col-sm-8 col-xs-12 titre">Représentant légal</div>
                            <div class="col-md-5 col-md-5 col-sm-4 col-xs-12 valeur"><?=!empty($this->EtudesFormPreinscription->getRepresentantnom()) ? ucfirst($this->EtudesFormPreinscription->getRepresentantnom()) : '-'?></div>
                            <div class="col-md-7 col-md-7 col-sm-8 col-xs-12 titre">Tèl du représentant</div>
                            <div class="col-md-5 col-md-5 col-sm-4 col-xs-12 valeur"><?=!empty($this->EtudesFormPreinscription->getRepresentanttel()) ? $this->EtudesFormPreinscription->getRepresentanttel() : $this->EtudesFormPreinscription->getTelephone1()?></div>
                            <div class="col-md-7 col-md-7 col-sm-8 col-xs-12 titre">Besoin d'une orientation ?</div>
                            <div class="col-md-5 col-md-5 col-sm-4 col-xs-12 valeur"><?=!empty($this->EtudesFormPreinscription->getBesoinorientation()) ? $this->EtudesFormPreinscription->getBesoinorientation() : '-'?></div>
                        </div>
                    </div>
                    <div class="col-md-7 col-md-7 col-sm-12 col-xs-12">
                        <div class="row">
                            <div class="col-md-7 col-md-7 col-sm-8 col-xs-12 titre">Comment avez-vous connu Boubane-Services ?</div>
                            <div class="col-md-5 col-md-5 col-sm-4 col-xs-12 valeur"><?=!empty($this->EtudesFormPreinscription->getEnquetebs()) ? ucfirst($this->EtudesFormPreinscription->getEnquetebs()) : '-'?></div>
                            <div class="col-md-7 col-md-7 col-sm-8 col-xs-12 titre">Donnez plus de détails</div>
                            <div class="col-md-5 col-md-5 col-sm-4 col-xs-12 valeur"><?=!empty($this->EtudesFormPreinscription->getConnugracea()) ? ucfirst($this->EtudesFormPreinscription->getConnugracea()) : '-'?></div>
                            <div class="col-md-7 col-md-7 col-sm-8 col-xs-12 titre">Avez-vous déja un dossier chez nous ?</div>
                            <div class="col-md-5 col-md-5 col-sm-4 col-xs-12 valeur"><?=!empty($this->EtudesFormPreinscription->getDejasouscripteur()) ? ucfirst($this->EtudesFormPreinscription->getDejasouscripteur()) : '-'?></div>
                            <div class="col-md-7 col-md-7 col-sm-8 col-xs-12 titre">Si oui, quelle année ?</div>
                            <div class="col-md-5 col-md-5 col-sm-4 col-xs-12 valeur"><?=!empty($this->EtudesFormPreinscription->getSouscripteurannee()) ? $this->EtudesFormPreinscription->getSouscripteurannee() : '-'?></div>
                            <div class="col-md-7 col-md-7 col-sm-8 col-xs-12 titre">Si oui, pour quel pays ?</div>
                            <div class="col-md-5 col-md-5 col-sm-4 col-xs-12 valeur">
                                <?php if (empty($this->EtudesFormPreinscription->getSouscripteurpays())) {?>
                                -
                                <?php } else {?>
                                    <?php foreach ($this->Pays as $key=>$value) {?>
                                        <?php if ($value->pay_ident==$this->EtudesFormPreinscription->getSouscripteurpays()) {?>
                                            <?= ucfirst($value->pay_libelle)?>
                                        <?php } ?>
                                    <?php } ?>
                                <?php } ?>
                            </div>
                            <div class="col-md-7 col-md-7 col-sm-8 col-xs-12 titre">Canal de communication préférez ?</div>
                            <div class="col-md-5 col-md-5 col-sm-4 col-xs-12 valeur"><?=!empty($this->EtudesFormPreinscription->getBesoinorientation()) ? $this->EtudesFormPreinscription->getCanalprefere() : '-'?></div>
                        </div>
                    </div>
                </div>
            </fieldset>
        </div>
        <div class="col-md-12 col-md-12 col-sm-12 col-xs-12" style="margin-bottom: 15px;">
            <div class="col-lg-12" style="font-style: italic;color:#EBBB57;background: #F8F9FC;font-size:14px;text-align: center;padding: 3px;border: 1px dotted #EBBB57;">
                <span class="fa fa-warning"></span> Cette demande ne peut plus être modifier car elle est déja traitée et approuvée
            </div>
        </div>
    </div>
<?php } else { ?>
<form method="post" name="EtudesFormPreinscription" id="EtudesFormPreinscription" enctype="multipart/form-data">
    <input type="hidden" name="formName" value="EtudesFormPreinscription"/>
    <input type="hidden" name="ongletActif" value="<?=$this->EtudesFormPreinscription->getOngletActif()?>"/>
    <input type="hidden" name="ident" value="<?=$this->EtudesFormPreinscription->getIdent()?>"/>
    <input type="hidden" name="ongletModif" id="ongletModif" value="<?=$this->EtudesFormPreinscription->getOngletActif()?>"/>
    <ul class="nav nav-tabs" id="myTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link <?=$this->EtudesFormPreinscription->getOngletActif()=='civilite' ? 'active' : ''?>" id="civilite-tab" data-bs-toggle="tab" data-bs-target="#civilite" type="button" role="tab" aria-controls="civilite" aria-selected="true"  onclick="document.forms['EtudesFormPreinscription']['ongletModif'].value='civilite';">Civilité</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link <?=$this->EtudesFormPreinscription->getOngletActif()=='etudes' ? 'active' : ''?>" id="etudes-tab" data-bs-toggle="tab" data-bs-target="#etudes" type="button" role="tab" aria-controls="etudes" aria-selected="false" onclick="document.forms['EtudesFormPreinscription']['ongletModif'].value='etudes';">Etudes</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link <?=$this->EtudesFormPreinscription->getOngletActif()=='destination' ? 'active' : ''?>" id="destination-tab" data-bs-toggle="tab" data-bs-target="#destination" type="button" role="tab" aria-controls="destination" aria-selected="false" onclick="document.forms['EtudesFormPreinscription']['ongletModif'].value='destination';">Destination</button>
        </li>
        <li class="nav-item" role="complements">
            <button class="nav-link <?=$this->EtudesFormPreinscription->getOngletActif()=='complements' ? 'active' : ''?>" id="complements-tab" data-bs-toggle="tab" data-bs-target="#complements" type="button" role="tab" aria-controls="complements" aria-selected="false" onclick="document.forms['EtudesFormPreinscription']['ongletModif'].value='complements';">Compléments</button>
        </li>
        <li class="nav-item" role="attachements">
            <button class="nav-link <?=$this->EtudesFormPreinscription->getOngletActif()=='attachements' ? 'active' : ''?>" id="attachements-tab" data-bs-toggle="tab" data-bs-target="#attachements" type="button" role="tab" aria-controls="attachements" aria-selected="false" onclick="document.forms['EtudesFormPreinscription']['ongletModif'].value='attachements';">Pièces jointes</button>
        </li>
    </ul>
    <div class="tab-content" id="myTabContent">
        <div class="tab-pane show <?=$this->EtudesFormPreinscription->getOngletActif()=='civilite' ? 'active' : ''?>" id="civilite" role="tabpanel" aria-labelledby="Civilite">
            <?php if($this->Onglets['civilite']) { ?>
            <div class="row" style="padding-top: 20px;font-size: 12px;">
                <div class="alert alert-info" role="alert" style="font-size:14px;">
                    <span class="fa fa-info-circle"></span> Certaines informations peuvent être récupérées directement depuis votre profil (<a href="<?=$app->getLink('membre','espace-membre',array('PParam'=>array($this->Application,'profil')))?>">voir mon profil</a>), 
                    veuillez renseigner juste les champs qui s'affichent.
                </div>
                
                <?php if(sizeof($this->EtudesFormPreinscription->getValidator()->getErrors())>0) { ?>
                <div class="col-md-12" style="text-align: left;">
                    <ul> <?php foreach ($this->EtudesFormPreinscription->getValidator()->getErrors() as $champ=>$errItem) { echo '<li style="color:red;"><i class="fa-solid fa-arrow-right"></i> '.$errItem.'</li>'; }?> </ul>
                </div>
                <?php } ?>
                
                <?php if(!in_array('titre',$this->exFields)) { ?>
                    <div class="col-md-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                        <label for="titre">Votre genre</label>
                        <select name="titre" class="form-control"  style="height: 30px;padding-top: 2px;">
                            <option value="">Choisir</option>
                            <option value="homme" <?=('homme'==$this->EtudesFormPreinscription->getTitre() ? 'selected':'')?>>Homme</option>
                            <option value="femme" <?=('femme'==$this->EtudesFormPreinscription->getTitre() ? 'selected':'')?>>Femme</option>
                        </select>
                    </div>
                <?php } ?>
                <?php if(!in_array('prenom',$this->exFields)) { ?>
                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                    <label for="prenom">Prénom - officiel</label>
                    <input type="text" name="prenom" class="form-control border-1" size="30" placeholder="Prénom" value="<?=$this->EtudesFormPreinscription->getPrenom();?>" style="height: 30px;" required="true"/>
                </div>
                <?php } ?>
                <?php if(!in_array('nom',$this->exFields)) { ?>
                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                    <label for="nom">Nom - officiel</label>
                    <input type="text" name="nom" class="form-control border-1" placeholder="Nom" value="<?=$this->EtudesFormPreinscription->getNom();?>" style="height: 30px;" required="true">
                </div>
                <?php } ?>
                <?php if(!in_array('email',$this->exFields)) { ?>
                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                    <label for="email">Adresse Email</label>
                    <input type="email" name="email"  class="form-control border-1" placeholder="mon-email@test.com" value="<?=$this->EtudesFormPreinscription->getEmail();?>" style="height: 30px;" required="true"/>
                </div>
                <?php } ?>
                <?php if(!in_array('telephone2',$this->exFields)) { ?>
                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                    <label for="telephone2">Confirmer l'Email</label>
                    <input type="email" name="telephone2"  class="form-control border-1" placeholder="mon-email@test.com" value="<?=$this->EtudesFormPreinscription->getTelephone2();?>" style="height: 30px;" required="true"/>
                </div>
                <?php } ?>
                <?php if(!in_array('datenaissance',$this->exFields)) { ?>
                <div class="col-md-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                    <label for="datenaissance">Date de naissance</label>
                    <input type="date" name="datenaissance"  class="form-control border-1" value="<?=$this->EtudesFormPreinscription->getDatenaissance()?>" style="height: 30px;" required="true">
                </div>
                <?php } ?>
                <?php if(!in_array('lieunaissance',$this->exFields)) { ?>
                <div class="col-md-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                    <label for="lieunaissance">Lieu de naissance</label>
                    <input type="text" name="lieunaissance" class="form-control border-1" placeholder="Lieu de naissance" value="<?=$this->EtudesFormPreinscription->getLieunaissance()?>" style="height: 30px;" required="true">
                </div>
                <?php } ?>
                <?php if(!in_array('telephone1',$this->exFields)) { ?>
                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                        <label for="telephone1">N° télphone</label>
                        <input type="tel" name="telephone1"  class="form-control border-1" placeholder="numéro" value="<?=$this->EtudesFormPreinscription->getTelephone1()?>" style="height: 30px;">
                    </div>
                <?php } ?>
                <?php if(!in_array('origine',$this->exFields)) { ?>
                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                    <label for="origine" style="line-height: 5px;">Votre pays d'origine</label>
                    <select name="origine" class="form-control"  style="height: 30px;padding-top: 2px;">
                        <option value="">Choisir le pays</option>
                        <?php foreach ($this->Pays as $key=>$value) {?>
                            <option value="<?=$value->pay_ident?>" <?=$value->pay_ident==$this->EtudesFormPreinscription->getOrigine() ? 'selected':''?>><?=$value->pay_libelle?></option>
                        <?php } ?>
                    </select>
                </div>
                <?php } ?>
                <?php if(!in_array('pays',$this->exFields)) { ?>
                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                    <label for="pays">Pays de résidence</label>
                    <select name="pays" class="form-control"  style="height: 30px;padding-top: 2px;">
                        <option value="">Choisir</option>
                        <?php foreach ($this->Pays as $key=>$value) {?>
                            <option value="<?=$value->pay_ident?>" <?=$value->pay_ident==$this->EtudesFormPreinscription->getPays() ? 'selected':''?>><?=$value->pay_libelle?></option>
                        <?php } ?>
                    </select>
                </div>
                <?php } ?>
                <?php if(!in_array('ville',$this->exFields)) { ?>
                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                    <label for="ville">Ville</label>
                    <input type="text" name="ville"  class="form-control border-1" placeholder="Ville" value="<?=$this->EtudesFormPreinscription->getVille()?>" style="height: 30px;" required="true">
                </div>
                <?php } ?>
                <?php if(!in_array('adresse',$this->exFields)) { ?>
                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 mt-2">
                    <label for="adresse">Adresse</label>
                    <input type="text" name="adresse"  class="form-control border-1" size="100" placeholder="Adresse" value="<?=$this->EtudesFormPreinscription->getAdresse()?>" style="height: 30px;" required="true">
                </div>
                <?php } ?>
                <?php if(!in_array('typepapier',$this->exFields)) { ?>
                <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12 mt-2" style="padding-left: 25px;padding-right: 25px;">
                    <label for="typepapier">Votre document de voyage</label>
                    <div class="row radioBox">
                        <div class="col-lg-2"><input type="radio" name="typepapier" value="cni" <?=($this->EtudesFormPreinscription->getTypepapier()=='cni' ? 'checked' : '');?>> CNI</div>
                        <div class="col-lg-4"><input type="radio" name="typepapier" value="passeport" <?=($this->EtudesFormPreinscription->getTypepapier()=='passeport' ? 'checked' : '');?>> Passeport</div>
                        <div class="col-lg-4"><input type="radio" name="typepapier" value="consulaire" <?=($this->EtudesFormPreinscription->getTypepapier()=='consulaire' ? 'checked' : '');?>> Carte consulaire</div>
                        <div class="col-lg-2"><input type="radio" name="typepapier" value="autre" <?=($this->EtudesFormPreinscription->getTypepapier()=='autre' ? 'checked' : '');?>> Autre</div>
                    </div>
                </div>
                <?php } ?>
                <?php if(!in_array('numero',$this->exFields)) { ?>
                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                    <label for="numero">Numéro de votre pièce</label>
                    <input type="text" name="numero" class="form-control border-1" placeholder="Numéro" value="<?=$this->EtudesFormPreinscription->getNumero()?>" style="height: 30px;" required="true">
                </div>
                <?php } ?>
                <?php if(!in_array('delivrepar',$this->exFields)) { ?>
                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                    <label for="delivrepar">Pays de délivrance</label>
                    <select name="delivrepar" class="form-control" style="height: 30px;padding-top: 2px;">
                        <option value="">Choisir le pays</option>
                        <?php foreach ($this->Pays as $key=>$value) {?>
                            <option value="<?=$value->pay_ident?>" <?=$value->pay_ident==$this->EtudesFormPreinscription->getDelivrepar() ? 'selected':''?>><?=$value->pay_libelle?></option>
                        <?php } ?>
                    </select>
                </div>
                <?php } ?>
                <?php if(!in_array('datedelivrance',$this->exFields)) { ?>
                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                    <label for="datedelivrance">Date délivrance</label>
                    <input type="date" name="datedelivrance" class="form-control border-1" placeholder="" value="<?=$this->EtudesFormPreinscription->getDatedelivrance()?>" style="height: 30px;" required="true">
                </div>
                <?php } ?>
                <?php if(!in_array('dateexpiration',$this->exFields)) { ?>
                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                    <label for="dateexpiration">Date d'expiration</label>
                    <input type="date" name="dateexpiration" class="form-control border-1" placeholder="" value="<?=$this->EtudesFormPreinscription->getDateexpiration()?>" style="height: 30px;" required="true">
                </div>
                <?php } ?>
                <?php if($this->EtudesFormPreinscription->getTraite() || $this->EtudesFormPreinscription->getApprouver()){ ?>
                    <div class="col-12" style="text-align: right;padding-top: 15px;">
                    <?php if($this->EtudesFormPreinscription->getTraite() && !$this->EtudesFormPreinscription->getApprouver()) { ?>
                        <div style="font-style: italic;color:#EBBB57;background: #F8F9FC;font-size:14px;text-align: left;padding: 3px;border: 1px dotted #EBBB57;">
                            <span class="fa fa-warning"></span> Cette demande ne peut plus être modifier car le paiement des 
                            frais à déja été recu, veuillez approuver maintenant le contrat d'engagement en cliquant sur le lien 
                            <a href="<?=$app->getLink($this->Application,'validation-engagement',array('PParam'=>array($app->InputGets()->get('operation'),$this->EtudesFormPreinscription->getDossier(),$this->EtudesFormPreinscription->getReference())))?>">
                                <span class="bi bi-play-fill"></span> Approuver mon contrat d'engagement
                            </a>
                        </div>
                    <?php } else { ?>
                        <div style="font-style: italic;color:#EBBB57;background: #F8F9FC;font-size:14px;text-align: center;padding: 3px;border: 1px dotted #EBBB57;">
                            <span class="fa fa-warning"></span> Cette demande ne peut plus être modifier car elle est déja traitée et approuvée
                        </div>
                    <?php } ?>
                    </div>
                <?php } else { ?>
                    <?php if((int)$app->InputGets()->get('xid')>0) { ?>
                    <div class="col-12" style="line-height: 15px;">&nbsp;</div>
                    <div class="col-12" style="text-align: right;">
                        <span style="font-style: italic;color:#EBBB57;font-size:14px;float: left;padding-top: 15px;">
                            <span class="fa fa-warning"></span> Vous pouvez payer les frais de dossier par Wave, Orange Money ou RIA
                        </span>
                        <button class="btn btn btn-sm btn-primary px-5 mt-2" type="submit" style="color:white;">
                            <span class="fa fa-edit"></span> Modifier
                        </button>
                    </div>
                    <?php } else {?>
                        <div class="col-12" style="line-height: 15px;">&nbsp;</div>
                        <div class="col-8" style="color:var(--LookAndFeel);">
                            <span class="fa fa-chevron-circle-right"></span> Si vous ne voyez pas de champs à remplir, cliquez juste sur <strong>Suivant</strong>
                        </div>
                        <div class="col-4" style="text-align: right;">
                            <button class="btn btn btn-sm btn-primary px-5 mt-2" type="submit" style="color:white;">Suivant <span class="bi bi-caret-right"></span></button>
                        </div>
                    <?php } ?>
                <?php } ?>
            </div>
            <?php } ?>
        </div>
        <div class="tab-pane show <?=$this->EtudesFormPreinscription->getOngletActif()=='etudes' ? 'active' : ''?>" id="etudes" role="tabpanel" aria-labelledby="Niveau">
            <?php if($this->Onglets['etudes']) { ?>
            <div class="row" style="padding-top: 20px;font-size: 12px;">
                <?php if(sizeof($this->EtudesFormPreinscription->getValidator()->getErrors())>0) { ?>
                <div class="col-md-12" style="text-align: left;">
                    <ul style="margin-bottom: 15px;"> <?php foreach ($this->EtudesFormPreinscription->getValidator()->getErrors() as $champ=>$errItem) { echo '<li style="color:red;"><i class="fa-solid fa-arrow-right"></i> '.$errItem.'</li>'; }?> </ul>
                </div>
                <?php } ?>
            </div>
            <div class="row" style="font-size:12px;">
                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                    <label for="anneebac">Année baccalauréat</label>
                    <select name="anneebac" class="form-control" style="height: 30px;padding-top: 2px;">
                        <option value="">Choisir</option>
                        <?php for ($i=(int)date('Y')-10; $i<=(int)date('Y')+5; $i++) {?>
                            <option value="<?=$i?>" <?=$i==$this->EtudesFormPreinscription->getAnneebac() ? 'selected':''?>><?=$i?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                    <label for="seriebac">Série baccalauréat</label>
                    <input type="text" name="seriebac"  class="form-control border-1" size="10" placeholder="Série" value="<?=$this->EtudesFormPreinscription->getSeriebac()?>" style="height: 30px;" required="true">
                </div>
                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                    <label for="nombrebac">Tentatives baccalauréat</label>
                    <input type="number" name="nombrebac"  class="form-control border-1" min="1" max="9" size="1" value="1" value="<?=$this->EtudesFormPreinscription->getNombrebac()?>" style="height: 30px;width:100%;">
                </div>
                
                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                    <label for="anneedernierdiplome">Année dernier diplôme</label>
                    <select name="anneedernierdiplome" class="form-control" style="height: 30px;padding-top: 2px;">
                        <option value="">Choisir</option>
                        <?php for ($i=(int)date('Y')-10; $i<=(int)date('Y')+5; $i++) {?>
                            <option value="<?=$i?>" <?=$i==$this->EtudesFormPreinscription->getAnneedernierdiplome() ? 'selected':''?>><?=$i?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                    <label for="paysdiplome">Pays d'obtension</label>
                    <select name="paysdiplome" class="form-control" style="height: 30px;padding-top: 2px;">
                        <option value="">Choisir</option>
                        <?php foreach ($this->Pays as $key=>$value) {?>
                            <option value="<?=$value->pay_ident?>" <?=$value->pay_ident==$this->EtudesFormPreinscription->getPaysdiplome() ? 'selected':''?>><?=$value->pay_libelle?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                    <label for="villediplome">Ville</label>
                    <input type="text" name="villediplome"  class="form-control border-1" placeholder="Ville" value="<?=$this->EtudesFormPreinscription->getVillediplome()?>" style="height: 30px;" required="true">
                </div>
                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                    <label for="nomdiplome">Nom du diplôme</label>
                    <input type="text" name="nomdiplome"  class="form-control border-1" placeholder="Nom diplome" value="<?=$this->EtudesFormPreinscription->getNomdiplome()?>" style="height: 30px;" required="true">
                </div>
                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                    <label for="specialitediplome">Spécialité</label>
                    <input type="text" name="specialitediplome"  class="form-control border-1" placeholder="spécialité" value="<?=$this->EtudesFormPreinscription->getSpecialitediplome()?>" style="height: 30px;" required="true">
                </div>
                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                    <label for="etablissementdiplome">Etablissement</label>
                    <input type="text" name="etablissementdiplome"  class="form-control border-1" placeholder="établissement" value="<?=$this->EtudesFormPreinscription->getEtablissementdiplome()?>" style="height: 30px;" required="true">
                </div>
                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                    <label for="niveauactuel">Niveau d'étude actuel</label>
                    <select name="niveauactuel" class="form-control" style="height: 30px;padding-top: 2px;">
                        <option value="">Choisir</option>
                        <?php foreach ($this->Niveaux as $key=>$value) {?>
                            <?php foreach ($value as $k=>$val) {?>
                                <option value="<?=$val->niv_ident?>" <?=$val->niv_ident==$this->EtudesFormPreinscription->getNiveauactuel() ? 'selected':''?>><?=$val->niv_libelle?></option>
                            <?php } ?>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                    <label for="domainediplome">Domaine d'étude</label>
                    <input type="text" name="domainediplome"  class="form-control border-1" placeholder="Domaine étude" value="<?=$this->EtudesFormPreinscription->getDomainediplome()?>" style="height: 30px;" required="true">
                </div>
                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                    <label for="activiteactuelle">Activité actuelle</label>
                    <input type="text" name="activiteactuelle"  class="form-control border-1" size="50" placeholder="Activité" value="<?=$this->EtudesFormPreinscription->getActiviteactuelle()?>" style="height: 30px;" required="true">
                </div>
                <div class="col-12" style="text-align: right;padding-top: 15px;">
                    <?php if($this->EtudesFormPreinscription->getTraite() || $this->EtudesFormPreinscription->getApprouver()){ ?>
                        <?php if($this->EtudesFormPreinscription->getTraite() && !$this->EtudesFormPreinscription->getApprouver()) { ?>
                            <div style="font-style: italic;color:#EBBB57;background: #F8F9FC;font-size:14px;text-align: left;padding: 3px;border: 1px dotted #EBBB57;">
                                <span class="fa fa-warning"></span> Cette demande ne peut plus être modifier car le paiement des 
                                frais à déja été recu, veuillez approuver maintenant le contrat d'engagement en cliquant sur le lien 
                                <a href="<?=$app->getLink($this->Application,'validation-engagement',array('PParam'=>array($app->InputGets()->get('operation'),$this->EtudesFormPreinscription->getDossier(),$this->EtudesFormPreinscription->getReference())))?>">
                                    <span class="bi bi-play-fill"></span> Approuver mon contrat d'engagement
                                </a>
                            </div>
                        <?php } else { ?>
                            <div style="font-style: italic;color:#EBBB57;background: #F8F9FC;font-size:14px;text-align: center;padding: 3px;border: 1px dotted #EBBB57;">
                                <span class="fa fa-warning"></span> Cette demande ne peut plus être modifier car elle est déja traitée et approuvée
                            </div>
                        <?php } ?>
                    <?php } else { ?>
                        <?php if((int)$app->InputGets()->get('xid')>0) { ?>
                            <span style="font-style: italic;color:#EBBB57;font-size:14px;float: left;padding-top: 15px;">
                                <span class="fa fa-warning"></span> Vous pouvez payer les frais de dossier par Wave, Orange Money ou RIA
                            </span>
                            <button class="btn btn btn-sm btn-primary px-5 mt-2" type="submit" style="color:white;">
                                <span class="fa fa-edit"></span> Modifier
                            </button>
                        <?php } else {?>
                            <button class="btn btn btn-sm btn-primary px-5 mt-2" type="submit" style="color:white;">
                                Suivant <span class="bi bi-caret-right"></span> 
                            </button>
                        <?php } ?>
                    <?php } ?>
                </div>
            </div>
            <?php } ?>
        </div>
        <div class="tab-pane show <?=$this->EtudesFormPreinscription->getOngletActif()=='destination' ? 'active' : ''?>" id="destination" role="tabpanel" aria-labelledby="Destination">
            <?php if($this->Onglets['destination']) { ?>
            <div class="row" style="padding-top: 20px;font-size: 12px;">
                <?php if(sizeof($this->EtudesFormPreinscription->getValidator()->getErrors())>0) { ?>
                <div class="col-md-12" style="text-align: left;">
                    <ul style="margin-bottom: 15px;"> <?php foreach ($this->EtudesFormPreinscription->getValidator()->getErrors() as $champ=>$errItem) { echo '<li style="color:red;"><i class="fa-solid fa-arrow-right"></i> '.$errItem.'</li>'; }?> </ul>
                </div>
                <?php } ?>
            </div>
            <div class="row" style="font-size:12px;">
                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                    <label for="paysdestination">Pays de destination 1</label>
                    <select name="paysdestination" class="form-control"  style="height: 30px;padding-top: 2px;">
                        <option value="">Choisir</option>
                        <?php foreach ($this->Pays as $key=>$value) {?>
                            <option value="<?=$value->pay_ident?>" <?=$value->pay_ident==$this->EtudesFormPreinscription->getPaysdestination() ? 'selected':''?>><?=$value->pay_libelle?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                    <label for="villedestination">Ville</label>
                    <input type="text" name="villedestination"  class="form-control border-1" placeholder="Ville" value="<?=$this->EtudesFormPreinscription->getVilledestination()?>"  required="true">
                </div>
                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 mt-2">
                    <label for="universitedestination">Université de préférence</label>
                    <input type="text" name="universitedestination"  class="form-control border-1" size="50" placeholder="Université" value="<?=$this->EtudesFormPreinscription->getUniversitedestination()?>"  required="true">
                </div>
                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                    <label for="paysdestination2">Pays de destination 2</label>
                    <select name="paysdestination2" class="form-control"  style="height: 30px;padding-top: 2px;">
                        <option value="">Choisir</option>
                        <?php foreach ($this->Pays as $key=>$value) {?>
                            <option value="<?=$value->pay_ident?>" <?=$value->pay_ident==$this->EtudesFormPreinscription->getPaysdestination2() ? 'selected':''?>><?=$value->pay_libelle?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                    <label for="villedestination2">Ville</label>
                    <input type="text" name="villedestination2"  class="form-control border-1" placeholder="Ville" value="<?=$this->EtudesFormPreinscription->getVilledestination2()?>" >
                </div>
                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 mt-2">
                    <label for="universitedestination2">Université</label>
                    <input type="text" name="universitedestination2"  class="form-control border-1" size="50" placeholder="Université" value="<?=$this->EtudesFormPreinscription->getUniversitedestination2()?>" >
                </div>
                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 mt-2">
                    <label for="niveauetude">Niveau choisit pour la préinscription</label>
                    <select name="niveauetude" class="form-control"  style="height: 30px;padding-top: 2px;">
                        <option value="">Choisir</option>
                        <?php foreach ($this->Niveaux as $key=>$value) {?>
                            <?php foreach ($value as $k=>$val) {?>
                                <option value="<?=$val->niv_ident?>" <?=$val->niv_ident==$this->EtudesFormPreinscription->getNiveauetude() ? 'selected':''?>><?=$val->niv_libelle?></option>
                            <?php } ?>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 mt-2">
                    <label for="specialiteetude">Spécialité souhaitée</label>
                    <input type="text" name="specialiteetude"  class="form-control border-1" size="50" placeholder="Spécialité" value="<?=$this->EtudesFormPreinscription->getSpecialiteetude()?>"  required="true">
                </div>
                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2" style="padding-left: 25px;">
                    <label style="color:var(--LookAndFeel);">Avez-vous déjà déposé pour ce pays ?</label>
                    <div class="row radioBox">
                        <div class="col-lg-6 col-md-6 col-sm-6"><input type="radio" name="multidepots" value="oui" <?=($this->EtudesFormPreinscription->getMultidepots()=='oui' ? 'checked' : '');?>/> Oui</div>
                        <div class="col-lg-6 col-md-6 col-sm-6"><input type="radio" name="multidepots" value="non" <?=($this->EtudesFormPreinscription->getMultidepots()=='non' ? 'checked' : '');?>/> Non</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 mt-2">
                    <label for="nbrmultidepots">combien de fois</label>
                    <input type="number" name="nbrmultidepots"  class="form-control border-1" min="0" max="9" size="1" placeholder="0" value="<?=$this->EtudesFormPreinscription->getNbrmultidepots()?>" style="height: 35px;width:100%;">
                </div>
                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 mt-2">
                    <label for="conclusiondepots">Si vous avez une fois déposé pour ce pays, quelle était la conclusion ?</label>
                    <input type="text" name="conclusiondepots"  class="form-control border-1" placeholder="conclusion demarches" value="<?=$this->EtudesFormPreinscription->getConclusiondepots()?>" style="height: 35px;width:100%;">
                </div>
                <div class="col-12" style="text-align: right;padding-top: 15px;">
                    <?php if($this->EtudesFormPreinscription->getTraite() || $this->EtudesFormPreinscription->getApprouver()){ ?>
                        <?php if($this->EtudesFormPreinscription->getTraite() && !$this->EtudesFormPreinscription->getApprouver()) { ?>
                            <div style="font-style: italic;color:#EBBB57;background: #F8F9FC;font-size:14px;text-align: left;padding: 3px;border: 1px dotted #EBBB57;">
                                <span class="fa fa-warning"></span> Cette demande ne peut plus être modifier car le paiement des 
                                frais à déja été recu, veuillez approuver maintenant le contrat d'engagement en cliquant sur le lien 
                                <a href="<?=$app->getLink($this->Application,'validation-engagement',array('PParam'=>array($app->InputGets()->get('operation'),$this->EtudesFormPreinscription->getDossier(),$this->EtudesFormPreinscription->getReference())))?>">
                                    <span class="bi bi-play-fill"></span> Approuver mon contrat d'engagement
                                </a>
                            </div>
                        <?php } else { ?>
                            <div style="font-style: italic;color:#EBBB57;background: #F8F9FC;font-size:14px;text-align: center;padding: 3px;border: 1px dotted #EBBB57;">
                                <span class="fa fa-warning"></span> Cette demande ne peut plus être modifier car elle est déja traitée et approuvée
                            </div>
                        <?php } ?>
                    <?php } else { ?>
                        <?php if((int)$app->InputGets()->get('xid')>0) { ?>
                            <span style="font-style: italic;color:#EBBB57;font-size:14px;float: left;padding-top: 15px;">
                                <span class="fa fa-warning"></span> Vous pouvez payer les frais de dossier par Wave, Orange Money ou RIA
                            </span>
                            <button class="btn btn btn-sm btn-primary px-5 mt-2" type="submit" style="color:white;">
                                <span class="fa fa-edit"></span> Modifier
                            </button>
                        <?php } else {?>
                            <button class="btn btn btn-sm btn-primary px-5 mt-2" type="submit" style="color:white;">
                                Suivant <span class="bi bi-caret-right"></span> 
                            </button>
                        <?php } ?>
                    <?php } ?>
                </div>
            </div>
            <?php } ?>
        </div>
        <div class="tab-pane show <?=$this->EtudesFormPreinscription->getOngletActif()=='complements' ? 'active' : ''?>" id="complements" role="tabpanel" aria-labelledby="complements">
            <?php if($this->Onglets['complements']) { ?>
            <div class="row" style="padding-top: 20px;font-size: 12px;">
                <?php if(sizeof($this->EtudesFormPreinscription->getValidator()->getErrors())>0) { ?>
                <div class="col-md-12" style="text-align: left;">
                    <ul style="margin-bottom: 15px;"> <?php foreach ($this->EtudesFormPreinscription->getValidator()->getErrors() as $champ=>$errItem) { echo '<li style="color:red;"><i class="fa-solid fa-arrow-right"></i> '.$errItem.'</li>'; }?> </ul>
                </div>
                <?php } ?>
            </div>
            <div class="row" style="font-size:12px;">
                <div class="col-lg-4">
                    <div class="row">
                        <div class="col-lg-12 mt-2" style="padding-left: 25px;">
                            <label for="garant" style="color:var(--LookAndFeel);">Avez-vous un garant ?</label>
                            <div class="row radioBox">
                                <div class="col-lg-6 col-md-6 col-sm-6">
                                    <input type="radio" name="garant" value="oui" <?=($this->EtudesFormPreinscription->getGarant()=='oui' ? 'checked' : '');?>/> Oui
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-6">
                                    <input type="radio" name="garant" value="non" <?=($this->EtudesFormPreinscription->getGarant()=='non' ? 'checked' : '');?>/> Non
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 mt-2">
                            <label for="garant">N° Tèl d'un parent</label>
                            <input type="text" name="parenttel"  class="form-control border-1" placeholder="+221000000000" value="<?=$this->EtudesFormPreinscription->getParenttel()?>" style="height: 30px;">
                        </div>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="row">
                        <div class="col-lg-12 mt-2" style="padding-left: 25px;padding-right: 25px;">
                            <label for="representant" style="color:var(--LookAndFeel);">Qui s'occupe de votre dossier ?</label>
                            <div class="row radioBox">
                                <div class="col-lg-3 col-md-3 col-sm-6">
                                    <input type="radio" name="representant" value="moi" <?=($this->EtudesFormPreinscription->getRepresentant()=='moi' ? 'checked' : '');?> onclick="document.getElementById('representantnom').value='';document.getElementById('representantnom').disabled = true;document.getElementById('representanttel').value='';document.getElementById('representanttel').disabled = true;"/> Moi même
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-6">
                                    <input type="radio" name="representant" value="representant" <?=($this->EtudesFormPreinscription->getRepresentant()=='representant' ? 'checked' : '');?> onclick="document.getElementById('representantnom').disabled = false;document.getElementById('representanttel').disabled = false;"/> Mon représentant
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 mt-2">
                            <label for="garant">Nom & prénom du représentant</label>
                            <input type="text" name="representantnom" id="representantnom" class="form-control" placeholder="Prenom & nom" value="<?=$this->EtudesFormPreinscription->getRepresentantnom()?>" <?=($this->EtudesFormPreinscription->getRepresentant()=='moi' ? 'disabled="true"' : 'false');?>>
                        </div>
                        <div class="col-lg-6 mt-2">
                            <label for="garant">N° Tèl du représentant</label>
                            <input type="text" name="representanttel" id="representanttel"  class="form-control" placeholder="+221000000000" value="<?=$this->EtudesFormPreinscription->getRepresentanttel()?>" <?=($this->EtudesFormPreinscription->getRepresentant()=='moi' ? 'disabled="true"' : '');?>>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-4 mt-2">
                    <label for="enquetebs">Comment avez-vous connu Boubane-Services ?</label>
                    <select name="enquetebs" class="form-control"  style="height: 30px;padding-top: 2px;">
                        <option value="">Choisir</option>
                        <option value="amis" <?=$this->EtudesFormPreinscription->getEnquetebs()=='amis' ? 'selected':''?>>Par un ami</option>
                        <option value="reseaux" <?=$this->EtudesFormPreinscription->getEnquetebs()=='reseaux' ? 'selected':''?>>Via les réseaux sociaux</option>
                        <option value="sites" <?=$this->EtudesFormPreinscription->getEnquetebs()=='sites' ? 'selected':''?>>Via site internet</option>
                        <option value="partenaires" <?=$this->EtudesFormPreinscription->getEnquetebs()=='partenaires' ? 'selected':''?>>Par un partenaire de Boubane Services</option>
                        <option value="autres" <?=$this->EtudesFormPreinscription->getEnquetebs()=='autres' ? 'selected':''?>>Autres</option>
                    </select> 
                </div>
                <div class="col-lg-8 col-md-8 mt-2">
                    <label for="connugracea">Donnez plus de détails (Nom, Prénom, Partenaire...)</label>
                    <input type="text" name="connugracea"  class="form-control border-1" placeholder="saisir le nom" value="<?=$this->EtudesFormPreinscription->getConnugracea()?>" style="height: 35px;width:100%;">
                </div>
                <div class="col-lg-4 col-md-4 mt-2" style="padding-left: 25px;padding-right: 25px;">
                    <label  for="dejasouscripteur" style="color:var(--LookAndFeel);">Avez-vous déja un dossier chez nous ?</label>
                    <div class="row radioBox">
                        <div class="col-lg-6 col-md-6 col-sm-6"><input type="radio" name="dejasouscripteur" value="oui" <?=($this->EtudesFormPreinscription->getDejasouscripteur()=='oui' ? 'checked' : '');?>/> Oui</div>
                        <div class="col-lg-6 col-md-6 col-sm-6"><input type="radio" name="dejasouscripteur" value="non" <?=($this->EtudesFormPreinscription->getDejasouscripteur()=='non' ? 'checked' : '');?>/> Non</div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-4 mt-2">
                    <label for="souscripteurannee">Si oui, quelle année ?</label>
                    <select name="souscripteurannee" class="form-control"  style="height: 30px;padding-top: 2px;">
                        <option value="">Choisir</option>
                        <?php for ($i=1990; $i<=2024; $i++) {?>
                            <option value="<?=$i?>" <?=$i==$this->EtudesFormPreinscription->getSouscripteurannee() ? 'selected':''?>><?=$i?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-lg-4 col-md-4 mt-2">
                    <label for="souscripteurpays">Si oui, pour quel pays ?</label>
                    <select name="souscripteurpays" class="form-control"  style="height: 30px;padding-top: 2px;">
                        <option value="">Choisir</option>
                        <?php foreach ($this->Pays as $key=>$value) {?>
                            <option value="<?=$value->pay_ident?>" <?=$value->pay_ident==$this->EtudesFormPreinscription->getSouscripteurpays() ? 'selected':''?>><?=$value->pay_libelle?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-lg-4 col-md-4 mt-2" style="padding-left: 25px;padding-right: 25px;">
                    <label  for="besoinorientation" style="color:var(--LookAndFeel);">Avez-vous besoin d'une orientation ?</label>
                    <div class="row radioBox">
                        <div class="col-lg-6 col-md-6 col-sm-6"><input type="radio" name="besoinorientation" value="oui" <?=($this->EtudesFormPreinscription->getBesoinorientation()=='oui' ? 'checked' : '');?>/> Oui</div>
                        <div class="col-lg-6 col-md-6 col-sm-6"><input type="radio" name="besoinorientation" value="non" <?=($this->EtudesFormPreinscription->getBesoinorientation()=='non' ? 'checked' : '');?>/> Non</div>
                    </div>
                </div>
                <div class="col-lg-8 col-md-8 mt-2" style="padding-left: 25px;padding-right: 25px;">
                    <label for="canalprefere">Si oui, quel canal préférez-vous ?</label>
                    <div class="row radioBox">
                        <div class="col-lg-3"><input type="radio" name="canalprefere" value="presentiel" <?=($this->EtudesFormPreinscription->getCanalprefere()=='presentiel' ? 'checked' : '');?>> Présentiel</div>
                        <div class="col-lg-3"><input type="radio" name="canalprefere" value="telephone" <?=($this->EtudesFormPreinscription->getCanalprefere()=='telephone' ? 'checked' : '');?>> Téléphonique</div>
                        <div class="col-lg-3"><input type="radio" name="canalprefere" value="whatsapp" <?=($this->EtudesFormPreinscription->getCanalprefere()=='whatsapp' ? 'checked' : '');?>> Whatsapp</div>
                        <div class="col-lg-3"><input type="radio" name="canalprefere" value="visio" <?=($this->EtudesFormPreinscription->getCanalprefere()=='visio' ? 'checked' : '');?>> Visioconférence</div>
                    </div>
                </div>
                <div class="col-12" style="text-align: right;padding-top: 15px;">
                    <?php if($this->EtudesFormPreinscription->getTraite() || $this->EtudesFormPreinscription->getApprouver()){ ?>
                        <?php if($this->EtudesFormPreinscription->getTraite() && !$this->EtudesFormPreinscription->getApprouver()) { ?>
                            <div style="font-style: italic;color:#EBBB57;background: #F8F9FC;font-size:14px;text-align: left;padding: 3px;border: 1px dotted #EBBB57;">
                                <span class="fa fa-warning"></span> Cette demande ne peut plus être modifier car le paiement des 
                                frais à déja été recu, veuillez approuver maintenant le contrat d'engagement en cliquant sur le lien 
                                <a href="<?=$app->getLink($this->Application,'validation-engagement',array('PParam'=>array($app->InputGets()->get('operation'),$this->EtudesFormPreinscription->getDossier(),$this->EtudesFormPreinscription->getReference())))?>">
                                    <span class="bi bi-play-fill"></span> Approuver mon contrat d'engagement
                                </a>
                            </div>
                        <?php } else { ?>
                            <div style="font-style: italic;color:#EBBB57;background: #F8F9FC;font-size:14px;text-align: center;padding: 3px;border: 1px dotted #EBBB57;">
                                <span class="fa fa-warning"></span> Cette demande ne peut plus être modifier car elle est déja traitée et approuvée
                            </div>
                        <?php } ?>
                    <?php } else { ?>
                        <?php if((int)$app->InputGets()->get('xid')>0) { ?>
                            <span style="font-style: italic;color:#EBBB57;font-size:14px;float: left;padding-top: 15px;">
                                <span class="fa fa-warning"></span> Vous pouvez payer les frais de dossier par Wave, Orange Money ou RIA
                            </span>
                            <button class="btn btn btn-sm btn-primary px-5 mt-2" type="submit" style="color:white;">
                                <span class="fa fa-edit"></span> Modifier
                            </button>
                        <?php } else {?>
                            <button class="btn btn btn-sm btn-primary px-5 mt-2" type="submit" style="color:white;">
                                Suivant <span class="bi bi-caret-right"></span> 
                            </button>
                        <?php } ?>
                    <?php } ?>
                </div>
            </div>
            <?php } ?>
        </div>
        <div class="tab-pane show <?=$this->EtudesFormPreinscription->getOngletActif()=='attachements' ? 'active' : ''?>" id="attachements" role="tabpanel" aria-labelledby="attachements">
            <?php if($this->Onglets['attachements']) { ?>
            <div class="row" style="padding-top: 20px;font-size: 12px;">
                <?php if(sizeof($this->EtudesFormPreinscription->getValidator()->getErrors())>0) { ?>
                <div class="col-md-12" style="text-align: left;">
                    <ul style="margin-bottom: 15px;"> <?php foreach ($this->EtudesFormPreinscription->getValidator()->getErrors() as $champ=>$errItem) { echo '<li style="color:red;"><i class="fa-solid fa-arrow-right"></i> '.$errItem.'</li>'; }?> </ul>
                </div>
                <?php } ?>
            </div>
            <div class="row" style="font-size:14px;">
                <div class="col-lg-12">
                    <label for="commentaires">Si vous avez des fichiers à partager, veuillez les attacher (jpg, png, jpeg, pdf)</label>
                    <input type="file"  id="fileToUpload" name="fileToUpload[]" class="file" data-show-preview="false" accept=".jpg,.jpeg,.png,.pdf" multiple>
                </div>
                <div class="col-lg-12" style="text-align: right;padding-top: 15px;">
                    <?php if($this->EtudesFormPreinscription->getTraite() || $this->EtudesFormPreinscription->getApprouver()){ ?>
                        <?php if($this->EtudesFormPreinscription->getTraite() && !$this->EtudesFormPreinscription->getApprouver()) { ?>
                            <div style="font-style: italic;color:#EBBB57;background: #F8F9FC;font-size:14px;margin-top: 15px;text-align: left;padding: 3px;border: 1px dotted #EBBB57;">
                                <span class="fa fa-warning"></span> Cette demande ne peut plus être modifier car le paiement des 
                                frais à déja été recu, veuillez approuver maintenant le contrat d'engagement en cliquant sur le lien 
                                <a href="<?=$app->getLink($this->Application,'validation-engagement',array('PParam'=>array($app->InputGets()->get('operation'),$this->EtudesFormPreinscription->getDossier(),$this->EtudesFormPreinscription->getReference())))?>">
                                    <span class="bi bi-play-fill"></span> Approuver mon contrat d'engagement
                                </a>
                            </div>
                        <?php } else { ?>
                            <div style="font-style: italic;color:#EBBB57;background: #F8F9FC;font-size:14px;text-align: center;padding: 3px;border: 1px dotted #EBBB57;">
                                <span class="fa fa-warning"></span> Cette demande ne peut plus être modifier car elle est déja traitée et approuvée
                            </div>
                        <?php } ?>
                    <?php } else { ?>
                        <?php if((int)$app->InputGets()->get('xid')>0) { ?>
                            <span style="font-style: italic;color:#EBBB57;font-size:14px;float: left;padding-top: 15px;">
                                <span class="fa fa-warning"></span> Vous pouvez payer les frais de dossier par Wave, Orange Money ou RIA
                            </span>
                            <button class="btn btn btn-sm btn-primary px-5 mt-2" type="submit" style="color:white;">
                                <span class="fa fa-edit"></span> Modifier
                            </button>
                        <?php } else {?>
                            <button class="btn btn btn-sm btn-primary px-5 mt-2" type="submit" style="color:white;">
                                Valider <span class="bi bi-caret-right"></span> 
                            </button>
                        <?php } ?>
                    <?php } ?>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
</form>
<?php } ?>