<div class="row">
    <div class="tab-content col-lg-12" id="v-pills-tabContent" style="border: 0px solid red;width:100%;">
        
        <?php if(!is_null($app->inputGets()->get('typeObjet')) && !empty($app->inputGets()->get('typeObjet'))) { ?>
        <div class="card shadow mb-4 accordion" id="accordionExample">
            <div class="accordion-item">
                <h2 class="card-header accordion-header" id="headingOne" style="padding: 0px;">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne" style="background: #F8F9FC;">
                        <span class="fa fa-edit" style="color:#E74A3B;"></span> &nbsp;Affichage / Création / Modification
                    </button>
                </h2>
                <div id="collapseOne" class="accordion-collapse" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                    <div class="card-body accordion-body">
                  
                        <form method="post" name="AdminOperationsForm" id="AdminOperationsForm">
                            <input type="hidden" name="formName" id="formName" value="AdminOperationsForm"/>
                            <input type="hidden" name="application" id="application" value="<?=$this->Application?>"/>
                            <input type="hidden" name="objet" id="objet" value="<?=$this->Tables[$app->inputGets()->get('typeObjet')]?>"/>
                            <input type="hidden" name="ident" id="ident" value="0"/>
                            <div class="row">
                                
                                <?php if($app->inputGets()->get('typeObjet')=='annees') { ?>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                        <input type="number" name="eaa_annee_prec" id="eaa_annee_prec" class="form-control" value="" placeholder="0000" aria-describedby="Année en cours" style="height: 33px;margin-bottom: 0px;width: 100%;">
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                        <input type="number" name="eaa_annee_suiv" id="eaa_annee_suiv" class="form-control" value="" placeholder="9999" aria-describedby="Année prochaine" style="height: 33px;margin-bottom: 0px;width: 100%;">
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12" style="text-align: right;">
                                        <button type="button" class="btn" onclick="AdmNewRecord()" style="background:var(--LookAndFeel);color:white;width: 100%;"> 
                                            <i class="fa-solid fa-edit"></i> Nouveau 
                                        </button>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12" style="text-align: right;">
                                        <button type="button" class="btn" onclick="AdmUpdateRecord()" style="background:var(--LookAndFeel);color:white;width: 100%;"> 
                                            <i class="fa-solid fa-envelope-circle-check"></i> Modifier 
                                        </button>
                                    </div>                              
                                <?php  } elseif($app->inputGets()->get('typeObjet')=='utilisateurs') { ?>
                                    <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                                        <div class="row">
                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                <input type="text" name="mem_prenom" id="mem_prenom" class="form-control" value="" placeholder="Prenom" aria-describedby="Prenom">
                                            </div>
                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                <input type="text" name="mem_nom" id="mem_nom" class="form-control" value="" placeholder="Nom" aria-describedby="Nom">
                                            </div>
                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" style="padding-top:10px;">
                                                <input type="text" name="mem_email" id="mem_email" class="form-control" value="" placeholder="exemple@test.com" aria-describedby="Courriel" style="width: 100%;">
                                            </div>
                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" style="padding-top:10px;">
                                                <input type="password" name="mem_password" id="mem_password" class="form-control" value="" placeholder="mot de passe" aria-describedby="Courriel" style="width: 100%;">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12" style="text-align: right;">
                                        <button type="button" class="btn" onclick="AdmNewRecord()" style="background:var(--LookAndFeel);color:white;width: 100%;"> 
                                            <i class="fa-solid fa-edit"></i> Nouveau 
                                        </button>
                                        <button type="button" class="btn" onclick="AdmUpdateRecord()" style="background:var(--LookAndFeel);color:white;width: 100%;margin-top: 10px;"> 
                                            <i class="fa-solid fa-envelope-circle-check"></i> Modifier 
                                        </button>
                                    </div>
                                <?php  } elseif($app->inputGets()->get('typeObjet')=='pays') { ?>
                                    <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                                            <input type="text" name="pay_libelle" id="pay_libelle" class="form-control" value="" placeholder="Nom du pays" aria-describedby="Pays" style="width: 100%;">
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12" style="text-align: right;">
                                        <button type="button" class="btn" onclick="AdmNewRecord()" style="background:var(--LookAndFeel);color:white;width: 100%;"> 
                                            <i class="fa-solid fa-edit"></i> Nouveau 
                                        </button>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12" style="text-align: right;">
                                        <button type="button" class="btn" onclick="AdmUpdateRecord()" style="background:var(--LookAndFeel);color:white;width: 100%;"> 
                                            <i class="fa-solid fa-envelope-circle-check"></i> Modifier 
                                        </button>
                                    </div>
                                <?php  } elseif($app->inputGets()->get('typeObjet')=='regions') { ?>
                                    <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                                        <input type="hidden" name="reg_pays" id="reg_pays" value="<?=$app->inputGets()->get('pid')?>"/>
                                        <input type="text" name="reg_libelle" id="reg_libelle" class="form-control" value="" placeholder="Nom de la région" aria-describedby="Région" style="width: 100%;">
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12" style="text-align: right;">
                                        <button type="button" class="btn" onclick="AdmNewRecord()" style="background:var(--LookAndFeel);color:white;width: 100%;"> 
                                            <i class="fa-solid fa-edit"></i> Nouveau 
                                        </button>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12" style="text-align: right;">
                                        <button type="button" class="btn" onclick="AdmUpdateRecord()" style="background:var(--LookAndFeel);color:white;width: 100%;"> 
                                            <i class="fa-solid fa-envelope-circle-check"></i> Modifier 
                                        </button>
                                    </div>
                                <?php  } elseif($app->inputGets()->get('typeObjet')=='villes') { ?>
                                    <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                                        <input type="hidden" name="vil_region" id="vil_region" value="<?=$app->inputGets()->get('rid')?>"/>
                                        <input type="text" name="vil_libelle" id="vil_libelle" class="form-control" value="" placeholder="Nom de la ville" aria-describedby="Ville" style="width: 100%;">
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12" style="text-align: right;">
                                        <button type="button" class="btn" onclick="AdmNewRecord()" style="background:var(--LookAndFeel);color:white;width: 100%;"> 
                                            <i class="fa-solid fa-edit"></i> Nouveau 
                                        </button>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12" style="text-align: right;">
                                        <button type="button" class="btn" onclick="AdmUpdateRecord()" style="background:var(--LookAndFeel);color:white;width: 100%;"> 
                                            <i class="fa-solid fa-envelope-circle-check"></i> Modifier 
                                        </button>
                                    </div>
                                <?php  } elseif($app->inputGets()->get('typeObjet')=='cycles') { ?>
                                    <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                                            <input type="text" name="etc_libelle" id="etc_libelle" class="form-control" value="" placeholder="Nom du pays" aria-describedby="Cycle" style="width: 100%;">
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12" style="text-align: right;">
                                        <button type="button" class="btn" onclick="AdmNewRecord()" style="background:var(--LookAndFeel);color:white;width: 100%;"> 
                                            <i class="fa-solid fa-edit"></i> Nouveau 
                                        </button>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12" style="text-align: right;">
                                        <button type="button" class="btn" onclick="AdmUpdateRecord()" style="background:var(--LookAndFeel);color:white;width: 100%;"> 
                                            <i class="fa-solid fa-envelope-circle-check"></i> Modifier 
                                        </button>
                                    </div>
                                <?php  } elseif($app->inputGets()->get('typeObjet')=='niveaux') { ?>
                                    <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                                        <div class="row">
                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                <input type="hidden" name="niv_cycle" id="niv_cycle" value="<?=$app->inputGets()->get('xid')?>"/>
                                                <input type="text" name="niv_libelle" id="niv_libelle" class="form-control" value="" placeholder="Libelle" aria-describedby="Libellé">
                                            </div>
                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                <input type="text" name="niv_code" id="niv_code" class="form-control" value="" placeholder="Code" aria-describedby="Code">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12" style="text-align: right;">
                                        <button type="button" class="btn" onclick="AdmNewRecord()" style="background:var(--LookAndFeel);color:white;width: 100%;"> 
                                            <i class="fa-solid fa-edit"></i> Nouveau 
                                        </button>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12" style="text-align: right;">
                                       <button type="button" class="btn" onclick="AdmUpdateRecord()" style="background:var(--LookAndFeel);color:white;width: 100%;"> 
                                            <i class="fa-solid fa-envelope-circle-check"></i> Modifier 
                                        </button>
                                    </div>
                                <?php  } elseif($app->inputGets()->get('typeObjet')=='demandes-bourses' && $this->Dossier != null) { ?>
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-left: 15px;padding-right: 15px;">
                                        <div class="row">
                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="border:1px solid #DEE2E6;font-size: 9pt;">
                                                <div class="row" style="padding: 5px;background: #F8F9FC;">
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12" style="text-align: left;">
                                                        Dossier N°: <label><?=$this->Dossier->etb_dossier?></label>
                                                    </div>
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12" style="text-align: right;">
                                                        Date souscription : <label><?=$this->Dossier->etb_date_creation?></label>
                                                    </div>
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12" style="text-align: right;">
                                                        Statut : <?=($this->Dossier->etb_traite==1 ? '<label style="color:green">Traité</label>' : '<label style="color:red">Non traité</label>')?>
                                                    </div>
                                                </div>
                                                <div class="row" style="padding: 5px;margin-bottom: 15px;font-size: 12pt;">
                                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="text-align: center;font-style: italic;border-top:1px solid black;border-bottom: 1px solid black;background: #DEE2E6;">
                                                        Données de la demande
                                                    </div>
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12" style="padding-top: 5px;line-height: 15px;text-align: left;font-size:12px;">
                                                        <div class="divLabel">Titre :</div>    <label><?=($this->Dossier->etb_titre=='homme' ? 'Mr' : 'Mrs')?></label><br/> 
                                                        <div class="divLabel">Prénom :</div>   <label><?=$this->Dossier->etb_prenom?></label><br/> 
                                                        <div class="divLabel">Nom :</div>      <label><?=$this->Dossier->etb_nom?></label><br/> 
                                                        <div class="divLabel">Email : </div> <label><?=$this->Dossier->etb_email?></label><br/>
                                                    </div>
                                                    
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12" style="padding-top: 5px;line-height: 15px;text-align: left;font-size:12px;">
                                                        <div class="divLabel">Tèléphone: </div> <label><?=$this->Dossier->etb_telephone?></label><br/>
                                                        <div class="divLabel">Cycle :</div>    <label><?=$this->Dossier->etc_libelle?></label><br/> 
                                                        <div class="divLabel">Niveau :</div>    <label><?=$this->Dossier->niv_libelle?></label><br/> 
                                                        <div class="divLabel">Spécialité :</div>   <label><?=$this->Dossier->etb_specialite?></label><br/> 
                                                    </div>
                                                    
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12" style="padding-top: 5px;line-height: 15px;text-align: left;font-size:12px;">
                                                        <div class="divLabel">Type de bourse :</div>    <label><?=$this->Dossier->etb_type_bourse?></label><br/> 
                                                        <div class="divLabel">Destination :</div>    <label><?=$this->Dossier->pay_libelle?></label><br/> 
                                                        <div class="divLabel">Ville :</div>   <label><?=$this->Dossier->etb_ville?></label><br/> 
                                                        <div class="divLabel">Etablissement :</div>      <label><?=$this->Dossier->etb_universite?></label><br/> 
                                                    </div>
                                                    
                                                    <?php if (!empty($this->Dossier->etb_commentaire)>0) { ?>
                                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-top: 15px;text-align: left;font-size:12px;">
                                                        <div class="divLabel" style="width: auto;display: block;"><u><span class="fa fa-edit fa-1x"></span> Message du client :</u></div>
                                                        <div style="padding: 3px;border: 0px solid #92DAFE;margin-top: 3px;">
                                                            <i> <label><?=$this->Dossier->etb_commentaire?></label></i>
                                                        </div>
                                                    </div>
                                                    <?php } ?>
                                                    
                                                    <?php if (sizeof($this->Dossier->fichiers)>0) { ?>
                                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-top: 15px;text-align: left;font-size:12px;">
                                                        <div class="divLabel" style="width: auto;display: block;"><u><span class="fa fa-upload fa-1x"></span> Fichiers attachés :</u></div>
                                                        <div class="row">
                                                            <?php foreach ($this->Dossier->fichiers as $k=>$val) { ?>
                                                            <a href="<?=$app->base().'/temp/Bourses/'.$this->Dossier->etb_dossier.'/'.$val?>"  target="_blank" class="btn btn-default" style="border:1px solid #e5b67f;width: auto;font-size:12px;margin-right: 5px;margin-top: 3px;">
                                                                <i class="bi bi-file-earmark-text"></i> <?=$val?>
                                                            </a>
                                                            <?php } ?>
                                                        </div>
                                                    </div>
                                                    <?php } ?>
                                                    
                                                    <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                                                        <input type="text" name="mail" id="mail" class="form-control" value="" placeholder="Adresse mail" aria-describedby="Adresse mail" style="width: 100%;">
                                                    </div>
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                                        <button type="button" onclick="" class="btn" style="background:var(--LookAndFeel);color:white;width: 100%;">
                                                            <i class="fa-regular fa-envelope"></i> Renvoyer l'accusé réception
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php  } elseif($app->inputGets()->get('typeObjet')=='demandes-orientations' && $this->Dossier != null) { ?>
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-left: 15px;padding-right: 15px;">
                                        <div class="row">
                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="border:1px solid #DEE2E6;font-size: 9pt;">
                                                <div class="row" style="padding: 5px;background: #F8F9FC;">
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12" style="text-align: left;">
                                                        Dossier N°: <label><?=$this->Dossier->eto_dossier?></label>
                                                    </div>
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12" style="text-align: right;">
                                                        Date souscription : <label><?=$this->Dossier->eto_date_creation?></label>
                                                    </div>
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12" style="text-align: right;">
                                                        Statut : <?=($this->Dossier->eto_traite==1 ? '<label style="color:green">Traité</label>' : '<label style="color:red">Non traité</label>')?>
                                                    </div>
                                                </div>
                                                <div class="row" style="padding: 5px;margin-bottom: 15px;font-size: 12pt;">
                                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="text-align: center;font-style: italic;border-top:1px solid black;border-bottom: 1px solid black;background: #DEE2E6;">
                                                        Données de la demande
                                                    </div>
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12" style="padding-top: 5px;line-height: 15px;text-align: left;font-size:12px;">
                                                        <div class="divLabel">Titre :</div>    <label><?=($this->Dossier->eto_titre=='homme' ? 'Mr' : 'Mrs')?></label><br/> 
                                                        <div class="divLabel">Prénom :</div>   <label><?=$this->Dossier->eto_prenom?></label><br/> 
                                                        <div class="divLabel">Nom :</div>      <label><?=$this->Dossier->eto_nom?></label><br/> 
                                                        <div class="divLabel">Email : </div> <label><?=$this->Dossier->eto_email?></label><br/>
                                                        <div class="divLabel">Tèléphone: </div> <label><?=$this->Dossier->eto_telephone?></label><br/>
                                                    </div>
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12" style="padding-top: 5px;line-height: 15px;text-align: left;font-size:12px;">
                                                        <div class="divLabel">Année BAC :</div>    <label><?=((int)$this->Dossier->eto_annee_bac > 0 ? $this->Dossier->eto_annee_bac : '-')?></label><br/> 
                                                        <div class="divLabel">Série BAC :</div>   <label><?=((int)$this->Dossier->eto_annee_bac > 0 ? $this->Dossier->eto_serie_bac : '-')?></label><br/> 
                                                        <div class="divLabel">Tentatives :</div>      <label><?=((int)$this->Dossier->eto_annee_bac > 0 ? $this->Dossier->eto_tentative_bac.' fois' : '-')?></label><br/> 

                                                        <div class="divLabel">Diplôme :</div>    <label><?=$this->Dossier->eto_diplome?></label><br/> 
                                                        <div class="divLabel">Spécialité :</div>   <label><?=$this->Dossier->eto_specialite?></label><br/> 
                                                        
                                                    </div>
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12" style="padding-top: 5px;line-height: 15px;text-align: left;font-size:12px;">
                                                        <div class="divLabel">Niveau actuel :</div>      <label><?=$this->Dossier->niv_libelle?></label><br/> 
                                                        <div class="divLabel">Pays de préférence :</div>     <label><?=$this->Dossier->pay_libelle?></label><br/>
                                                        <div class="divLabel">Canal de communication :</div>     <label><?=ucfirst($this->Dossier->eto_canal)?></label><br/>
                                                    </div>
                                                    
                                                    <?php if (!empty($this->Dossier->eto_commentaire)>0) { ?>
                                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-top: 15px;text-align: left;font-size:12px;">
                                                        <div class="divLabel" style="width: auto;display: block;"><u><span class="fa fa-edit fa-1x"></span> Message du client :</u></div>
                                                        <div style="padding: 3px;border: 0px solid #92DAFE;margin-top: 3px;">
                                                            <i> <label><?=$this->Dossier->eto_commentaire?></label></i>
                                                        </div>
                                                    </div>
                                                    <?php } ?>
                                                    
                                                    <?php if (sizeof($this->Dossier->fichiers)>0) { ?>
                                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-top: 15px;text-align: left;font-size:12px;">
                                                        <div class="divLabel" style="width: auto;display: block;"><u><span class="fa fa-upload fa-1x"></span> Fichiers attachés :</u></div>
                                                        <div class="row">
                                                            <?php foreach ($this->Dossier->fichiers as $k=>$val) { ?>
                                                            <a href="<?=$app->base().'/temp/Orientations/'.$this->Dossier->eto_dossier.'/'.$val?>"  target="_blank" class="btn btn-default" style="border:1px solid #e5b67f;width: auto;font-size:12px;margin-right: 5px;margin-top: 3px;">
                                                                <i class="bi bi-file-earmark-text"></i> <?=$val?>
                                                            </a>
                                                            <?php } ?>
                                                        </div>
                                                    </div>
                                                    <?php } ?>
                                                    <div>&nbsp;</div>
                                                    <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                                                        <input type="text" name="mail" id="mail" class="form-control" value="" placeholder="Adresse mail" aria-describedby="Adresse mail" style="width: 100%;">
                                                    </div>
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                                        <button type="button" onclick="" class="btn" style="background:var(--LookAndFeel);color:white;width: 100%;">
                                                            <i class="fa-regular fa-envelope"></i> Renvoyer l'accusé réception
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php  } elseif($app->inputGets()->get('typeObjet')=='demandes-logements' && $this->Dossier != null) { ?>
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-left: 15px;padding-right: 15px;">
                                        <div class="row">
                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="border:1px solid #DEE2E6;">
                                                <div class="row" style="padding: 5px;background: #F8F9FC;">
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12" style="text-align: left;">
                                                        Dossier N°: <label><?=$this->Dossier->etl_dossier?></label>
                                                    </div>
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12" style="text-align: right;">
                                                        Date souscription : <label><?=$this->Dossier->etl_date_creation?></label>
                                                    </div>
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12" style="text-align: right;">
                                                        Statut : <?=($this->Dossier->etl_traite==1 ? '<label style="color:green">Traité</label>' : '<label style="color:red">Non traité</label>')?>
                                                    </div>
                                                </div>
                                                <div class="row" style="padding: 5px;margin-bottom: 15px;font-size: 12pt;">
                                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="text-align: center;font-style: italic;border-top:1px solid black;border-bottom: 1px solid black;background: #DEE2E6;">
                                                        Données de la demande
                                                    </div>
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12" style="padding-top: 5px;line-height: 15px;text-align: left;font-size:12px;">
                                                        <div class="divLabel">Titre :</div>    <label><?=($this->Dossier->etl_titre=='homme' ? 'Mr' : 'Mrs')?></label><br/> 
                                                        <div class="divLabel">Prénom :</div>   <label><?=$this->Dossier->etl_prenom?></label><br/> 
                                                        <div class="divLabel">Nom :</div>      <label><?=$this->Dossier->etl_nom?></label><br/> 
                                                    </div>
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12" style="padding-top: 5px;line-height: 15px;text-align: left;font-size:12px;">
                                                        <div class="divLabel">Email : </div> <label><?=$this->Dossier->etl_email?></label><br/>
                                                        <div class="divLabel">Tèléphone: </div> <label><?=$this->Dossier->etl_telephone?></label><br/>
                                                        <div class="divLabel">Destination :</div>    <label><?=$this->Dossier->pay_libelle?></label><br/> 
                                                    </div>
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12" style="padding-top: 5px;line-height: 15px;text-align: left;font-size:12px;">
                                                        <div class="divLabel">Ville :</div>   <label><?=$this->Dossier->etl_ville?></label><br/> 
                                                        <div class="divLabel">Etablissement :</div>      <label><?=$this->Dossier->etl_universite?></label><br/> 
                                                        <div class="divLabel">Niveau :</div>      <label><?=$this->Dossier->niv_libelle?></label><br/> 
                                                    </div>

                                                    <?php if (!empty($this->Dossier->etl_commentaire)>0) { ?>
                                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-top: 15px;text-align: left;font-size:12px;">
                                                        <div class="divLabel" style="width: auto;display: block;"><u><span class="fa fa-edit fa-1x"></span> Message du client :</u></div>
                                                        <div style="padding: 3px;border: 0px solid #92DAFE;margin-top: 3px;">
                                                            <i> <label><?=$this->Dossier->etl_commentaire?></label></i>
                                                        </div>
                                                    </div>
                                                    <?php } ?>
                                                    
                                                    <?php if (sizeof($this->Dossier->fichiers)>0) { ?>
                                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-top: 15px;text-align: left;font-size:12px;">
                                                        <div class="divLabel" style="width: auto;display: block;"><u><span class="fa fa-upload fa-1x"></span> Fichiers attachés :</u></div>
                                                        <div class="row">
                                                            <?php foreach ($this->Dossier->fichiers as $k=>$val) { ?>
                                                            <a href="<?=$app->base().'/temp/Logements/'.$this->Dossier->etl_dossier.'/'.$val?>"  target="_blank" class="btn btn-default" style="border:1px solid #e5b67f;width: auto;font-size:12px;margin-right: 5px;margin-top: 3px;">
                                                                <i class="bi bi-file-earmark-text"></i> <?=$val?>
                                                            </a>
                                                            <?php } ?>
                                                        </div>
                                                    </div>
                                                    <?php } ?>
                                                    <div>&nbsp;</div>
                                                    <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                                                        <input type="text" name="mail" id="mail" class="form-control" value="" placeholder="Adresse mail" aria-describedby="Adresse mail" style="width: 100%;">
                                                    </div>
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                                        <button type="button" onclick="" class="btn" style="background:var(--LookAndFeel);color:white;width: 100%;">
                                                            <i class="fa-regular fa-envelope"></i> Renvoyer l'accusé réception
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php  } elseif($app->inputGets()->get('typeObjet')=='demandes-preinscriptions' && $this->Dossier != null) { ?>
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-left: 15px;padding-right: 15px;">
                                        <div class="row">
                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="border:1px solid #DEE2E6;font-size: 9pt;">
                                                <div class="row" style="padding: 5px;">
                                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" style="text-align: left;">
                                                        Dossier N°: <label><?=$this->Dossier->epc_dossier?></label>
                                                    </div>
                                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" style="text-align: right;">
                                                        Date souscription : <label><?=$this->Dossier->epc_date_creation?></label>
                                                    </div>
                                                    <!--div class="col-lg-4 col-md-4 col-sm-4 col-xs-12" style="text-align: right;">
                                                        Statut : <?//=($this->Dossier->etl_traite==1 ? '<label style="color:green">Traité</label>' : '<label style="color:red">Non traité</label>')?>
                                                    </div-->
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" style="border:1px solid #DEE2E6;">
                                                <div class="row" style="padding: 5px;margin-bottom: 15px;font-size: 9pt;">
                                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="text-align: center;font-style: italic;border-top:1px solid #DEE2E6;border-bottom: 1px solid #DEE2E6;background: #F8F9FC;">
                                                        Civilités
                                                    </div>
                                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" style="padding-top: 5px;line-height: 15px;text-align: left;font-size:12px;">
                                                        <div class="divLabel">Origine :</div>  <label><?=$this->Dossier->epc_origine?></label><br/>
                                                        <div class="divLabel">Titre :</div>    <label><?=($this->Dossier->epc_titre=='homme' ? 'Mr' : 'Mrs')?></label><br/> 
                                                        <div class="divLabel">Prénom :</div>   <label><?=$this->Dossier->epc_prenom?></label><br/> 
                                                        <div class="divLabel">Nom :</div>      <label><?=$this->Dossier->epc_nom?></label><br/> 
                                                        <div class="divLabel">Naissance :</div><label><?=$this->Dossier->epc_date_naissance?></label><br/> 
                                                        <div class="divLabel">Lieu : </div>    <label><?=$this->Dossier->epc_lieu_naissance?></label><br/> 
                                                        <div class="divLabel" style="width: 30%;">Email : </div> <label><?=$this->Dossier->epc_email?></label><br/>
                                                        <div class="divLabel">Tèl 1 : </div> <label><?=$this->Dossier->epc_telephone1?></label><br/>
                                                    </div>
                                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" style="padding-top: 5px;line-height: 15px;text-align: left;font-size:12px;">
                                                        <div class="divLabel">Résidence :</div>     <label><?=$this->Dossier->epc_pays?></label><br/>
                                                        <div class="divLabel">Ville :</div>         <label><?=$this->Dossier->epc_ville?></label><br/>
                                                        <div class="divLabel">Adresse :</div>       <label><?=$this->Dossier->epc_adresse?></label><br/>
                                                        <div class="divLabel">Document :</div>      <label><?=$this->Dossier->epc_type_papier?></label><br/>
                                                        <div class="divLabel">Numéro :</div>        <label><?=$this->Dossier->epc_numero?></label><br/>
                                                        <div class="divLabel">Date délivrance :</div>    <label><?=$this->Dossier->epc_date_delivrance?></label><br/>
                                                        <div class="divLabel">Date expiration :</div>    <label><?=$this->Dossier->epc_date_expiration?></label><br/>
                                                        <div class="divLabel">Pays de délivrance :</div>          <label><?=$this->Dossier->epc_delivre_par?></label><br/>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" style="border:1px solid #DEE2E6;">
                                                <div class="row" style="padding: 5px;margin-bottom: 15px;font-size: 9pt;">
                                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="text-align: center;font-style: italic;border-top:1px solid #DEE2E6;border-bottom: 1px solid #DEE2E6;background: #F8F9FC;">
                                                        Niveau actuel
                                                    </div>
                                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" style="padding-top: 5px;line-height: 15px;text-align: left;font-size:12px;">
                                                        <div class="divLabel">Année BAC :</div>  <label><?=$this->Dossier->epn_annee_bac?></label><br/>
                                                        <div class="divLabel">Série BAC :</div>    <label><?=$this->Dossier->epn_serie_bac?></label><br/> 
                                                        <div class="divLabel">Tentatives :</div>   <label><?=$this->Dossier->epn_nombre_bac?> foix</label><br/> 
                                                        <div class="divLabel">Dernier diplôme :</div>  <label><?=$this->Dossier->epn_nom_diplome?></label><br/>
                                                        <div class="divLabel">Année  :</div>    <label><?=$this->Dossier->epn_annee_dernier_diplome?></label><br/> 
                                                        <div class="divLabel">Domaine  :</div>   <label><?=$this->Dossier->epn_domaine_diplome?></label><br/> 
                                                        <div class="divLabel">Spécialité  :</div>   <label><?=$this->Dossier->epn_specialite_diplome?></label><br/>
                                                    </div>
                                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" style="padding-top: 5px;line-height: 15px;text-align: left;font-size:12px;">
                                                        <div class="divLabel">Pays diplôme  :</div>   <label><?=$this->Dossier->epn_pays_diplome?></label><br/> 
                                                        <div class="divLabel">Ville  :</div>   <label><?=$this->Dossier->epn_ville_diplome?></label><br/> 
                                                        <div class="divLabel">Etablissement  :</div>   <label><?=$this->Dossier->epn_etablissement_diplome?></label><br/> 
                                                        <div class="divLabel">Niveau actuel :</div>  <label><?=$this->Dossier->epn_niveau_actuel?></label><br/>
                                                        <div class="divLabel">Activité actuelle  :</div>    <label><?=$this->Dossier->epn_activite_actuelle?></label><br/> 
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" style="border:1px solid #DEE2E6;">
                                                <div class="row" style="padding: 5px;margin-bottom: 15px;font-size: 9pt;">
                                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="text-align: center;font-style: italic;border-top:1px solid #DEE2E6;border-bottom: 1px solid #DEE2E6;background: #F8F9FC;">
                                                        Destination
                                                    </div>
                                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-top: 5px;line-height: 15px;text-align: left;font-size:12px;">
                                                        <div class="divLabel">Choix 1 pays :</div>  <label><?=$this->Dossier->epd_pays_destination?></label><br/>
                                                        <div class="divLabel">Ville :</div>    <label><?=$this->Dossier->epd_ville_destination?></label><br/> 
                                                        <div class="divLabel">Université :</div>   <label><?=$this->Dossier->epd_universite_destination?></label><br/> 
                                                        <div class="divLabel">Choix 2 pays :</div>  <label><?=$this->Dossier->epd_pays_destination2?></label><br/>
                                                        <div class="divLabel">Ville :</div>    <label><?=$this->Dossier->epd_ville_destination2?></label><br/> 
                                                        <div class="divLabel">Université :</div>   <label><?=$this->Dossier->epd_universite_destination2?></label><br/> 
                                                        <div class="divLabel">Niveau études :</div>  <label><?=$this->Dossier->epd_niveau_etude?></label><br/>
                                                        <div class="divLabel">Spécialité :</div>    <label><?=$this->Dossier->epd_specialite_etude?></label><br/> 
                                                        <div class="divLabel">avez-vous déjà essayé :</div>  <label><?= ucfirst($this->Dossier->epd_multi_depots)?></label><br/>
                                                        <div class="divLabel">Nbre de fois :</div>    <label><?=$this->Dossier->epd_nbr_multi_depots?> fois</label><br/> 
                                                        <div class="divLabel">Raison(s) :</div>   <label><?=$this->Dossier->epd_conclusion_depots?></label><br/> 
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" style="border:1px solid #DEE2E6;">
                                                <div class="row" style="padding: 5px;margin-bottom: 15px;font-size: 9pt;">
                                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="text-align: center;font-style: italic;border-top:1px solid #DEE2E6;border-bottom: 1px solid #DEE2E6;background: #F8F9FC;">
                                                        Compléments
                                                    </div>
                                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-top: 5px;line-height: 15px;text-align: left;font-size:12px;">
                                                        <div class="divLabel">Avez-vous déja souscrit ? :</div>  <label><?=ucfirst($this->Dossier->epc_deja_souscripteur)?></label><br/>
                                                        <div class="divLabel">Si oui, quelle année ? :</div>    <label><?=($this->Dossier->epc_souscripteur_annee==0 ? '-' : $this->Dossier->epc_souscripteur_annee)?></label><br/> 
                                                        <div class="divLabel">Pour quel pays :</div>   <label><?=($this->Dossier->epc_souscripteur_pays==0 ? '-' : $this->Dossier->epc_souscripteur_pays)?></label><br/> 
                                                        <div class="divLabel">Besoin d'orientation ? :</div>  <label><?=ucfirst($this->Dossier->epc_besoin_orientation)?></label><br/>
                                                        <div class="divLabel">Votre canal préféré :</div>    <label><?=ucfirst($this->Dossier->epc_canal_prefere)?></label><br/> 
                                                        <div class="divLabel">Téléphone du parent :</div>    <label><?=$this->Dossier->epa_parent_tel?></label><br/> 
                                                        <div class="divLabel">Avez-vous un garant ? :</div>  <label><?=ucfirst($this->Dossier->epc_garant)?></label><br/>
                                                        <div class="divLabel">Nom représentant :</div>    <label><?=($this->Dossier->epa_representant_nom=='moi' ? 'Moi même' : $this->Dossier->epa_representant_nom)?></label><br/> 
                                                        <div class="divLabel">Tél. représentant :</div>    <label><?=((int)$this->Dossier->epa_representant_tel==0 ? '-' : $this->Dossier->epa_representant_tel)?></label><br/> 
                                                        <div class="divLabel" style="width: 60%;">Comment avez-vous connu Boubane services ?</div> :
                                                        <label>Via <?=$this->Dossier->epc_enquete_bs?></label><br/>
                                                        <div class="divLabel">Précision :</div>    <label><?=$this->Dossier->epc_connu_grace_a?></label><br/> 
                                                    </div>
                                                </div>
                                            </div>
                                            <?php if(sizeof($this->Dossier->fichiers)>0) {?>
                                            <div class="col-lg-2 col-md-2 col-sm-3 col-xs-12" style="border:1px solid #DEE2E6;">
                                                <div class="row" style="padding: 5px;margin-bottom: 15px;font-size: 9pt;">
                                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="text-align: center;font-style: italic;border-top:1px solid #DEE2E6;border-bottom: 1px solid #DEE2E6;background: #F8F9FC;">
                                                        Fichiers attachés
                                                    </div>
                                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-top: 15px;">
                                                        <div class="row">
                                                            <?php if (sizeof($this->Dossier->fichiers)==0) { ?>
                                                                <i>Aucun fichier</i>
                                                            <?php } ?>
                                                            <?php foreach ($this->Dossier->fichiers as $k=>$val) { ?>
                                                            <a href="<?=$app->base().'/temp/Preinscriptions/'.$this->Dossier->epc_dossier.'/'.$val?>" target="_blank" class="btn btn-default" style="border:1px solid #e5b67f;width: auto;font-size:12px;margin-right: 5px;margin-top: 3px;">
                                                                <i class="bi bi-file-earmark-text"></i> <?=$val?>
                                                            </a>
                                                            <?php } ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-10 col-md-10 col-sm-9 col-xs-12" style="border:1px solid #DEE2E6;">
                                            <?php } else { ?>
                                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="border:1px solid #DEE2E6;">
                                            <?php } ?>
                                                <div class="row" style="padding: 5px;margin-bottom: 15px;font-size: 9pt;">
                                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="text-align: center;font-style: italic;border-top:1px solid #DEE2E6;border-bottom: 1px solid #DEE2E6;background: #F8F9FC;">
                                                        Paiement / Engagement( <b>Edit:</b> <?=$this->Dossier->epa_code_edit?> )
                                                    </div>
                                                    <div class="col-lg-6 col-md-6 col-sm-7 col-xs-12" style="padding:5px;padding-top: 10px;">
                                                        <div style="background: #DEE2E6;padding: 5px;"><span class="bi bi-play-fill"></span>Paiement</div>
                                                        <fieldset style="border:1px solid #DEE2E6;padding: 6px;line-height: 20px;">
                                                            <?php if($this->Dossier->epa_montant >0 && $this->Dossier->epa_reference != '') { ?>
                                                                <table style="width: 100%;">
                                                                    <tr>
                                                                        <td>Moyen de paiement</td>
                                                                        <td style="text-align: right;">
                                                                            <label><?=$this->Dossier->epa_type_paiement=='wu' ? 'Western union' : ($this->Dossier->epa_type_paiement=='om' ? 'Orange money' : ($this->Dossier->epa_type_paiement=='wave' ? 'Wave' : 'Autre'))?></label>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>Montant payé</td>
                                                                        <td style="text-align: right;">
                                                                            <label><?=$this->Dossier->epa_montant?> FCFA</label>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>Référence</td>
                                                                        <td style="text-align: right;">
                                                                            <label><?=$this->Dossier->epa_reference?></label>
                                                                        </td>
                                                                    </tr>
                                                                </table>
                                                            <?php } else { ?>
                                                                <div class="row">
                                                                    <form method="post" id="TraitementDossierForm">
                                                                        <input type="hidden" name="formName" value="TraitementDossierForm"/>
                                                                        <input type="hidden" name="ident" value="<?=$this->Dossier->epa_ident?>"/>
                                                                        <input type="hidden" name="action" value="<?=((int)$this->Dossier->epa_montant==0 ? 'paiement' : 'enregistrement')?>"/>
                                                                        <input type="hidden" name="operation" value="Preinscriptions"/>
                                                                        <input type="hidden" name="dossier" value="<?=$this->Dossier->epc_dossier?>"/>
                                                                    
                                                                        <?php if(sizeof($this->TraitementDossierForm->getValidator()->getErrors())>0 && in_array($this->TraitementDossierForm->getAction(), array('paiement','enregistrement'))) { ?>
                                                                            <div class="col-md-12" style="text-align: center;">
                                                                                <ul style="margin-bottom: 15px;"> <?php foreach ($this->TraitementDossierForm->getValidator()->getErrors() as $champ=>$errItem) { echo '<li style="color:red;font-size: 11px;">'.$errItem.'</li>'; }?> </ul>
                                                                            </div>
                                                                        <?php } ?>
                                                                        <div class="col-lg-6 col-md-6">Moyen de paiement</div>
                                                                        <div class="col-lg-6 col-md-6">
                                                                            <select name="moyenpaiement" class="chosen-select" style="height: 30px;font-size: 11px;width: 100%;">
                                                                                <option value="wu">Western union</option>
                                                                                <option value="om">Orange money</option>
                                                                                <option value="wave">Wave</option>
                                                                                <option value="autre">Autre</option>
                                                                            </select>
                                                                        </div>
                                                                        <div class="col-lg-12 col-md-12" style="height: 6px;">&nbsp;</div>
                                                                        <div class="col-lg-6 col-md-6">Montant</div>
                                                                        <div class="col-lg-6 col-md-6">
                                                                            <input type="text" name="montant" value="<?=$this->Dossier->epa_montant?>" class="form-control border-1 bg-light px-4" size="20" placeholder="0" style="height: 23px;font-size: 11px;" required="true"/>
                                                                        </div>
                                                                        <div class="col-lg-12 col-md-12" style="height: 6px;">&nbsp;</div>
                                                                        <div class="col-lg-6 col-md-6">Référence</div>
                                                                        <div class="col-lg-6 col-md-6">
                                                                            <input type="text" name="reference" class="form-control border-1 bg-light px-4" size="20" placeholder="Référence" style="height: 23px;font-size: 11px;"/>
                                                                        </div>

                                                                        <div class="col-lg-12 col-md-12" style="line-height: 15px;margin-top: 15px;text-align: left;">
                                                                            <i class="bi bi-info-circle-fill" style="color:red;"></i> 
                                                                            <?php if((int)$this->Dossier->epa_montant==0){ ?>
                                                                                Cette demande n'a pas encore été payée, demandez le paiement en indiquant le montant dans le champ montant
                                                                            <?php } ?>
                                                                            <?php if((int)$this->Dossier->epa_montant>0 && empty($this->Dossier->epa_reference)){ ?>
                                                                                La demande de paiement à déja été envoyée, si vous avez recus le paiement, veuillez l'enregistrer en remplissant le champ référence pour clôturer
                                                                            <?php } ?>
                                                                        </div>

                                                                        <div class="col-lg-12 col-md-12" style="border-top:1px solid #DEE2E6;padding-top: 10px;margin-top: 10px;">
                                                                            <div class="row">
                                                                                <div class="col-lg-4 col-md-4" style="margin-bottom: 5px;">
                                                                                    <input type="text" name="codeedition" class="form-control border-1 bg-light px-4" size="20" placeholder="Code PIN" style="height: 33px;font-size: 11px;" required="true"/>
                                                                                </div>
                                                                                <div class="col-lg-8 col-md-8" style="margin-bottom: 5px;text-align: right;">
                                                                                    <input type="submit" class="btn" style="background:var(--LookAndFeel);color:white;font-size: 11px;width: 100%;" value="Demander paiement / Enregistremnt"/>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </form>
                                                                </div>
                                                            <?php }  ?>
                                                        </fieldset>
                                                    </div>
                                                    <div class="col-lg-6 col-md-6 col-sm-5 col-xs-12" style="padding: 5px;padding-top: 10px;">
                                                        <div style="background: #DEE2E6;padding: 5px;"><span class="bi bi-play-fill"></span>Engagement</div>
                                                        <fieldset style="border:1px solid #DEE2E6;padding: 10px;line-height: 25px;">
                                                            <?php if(sizeof($this->TraitementDossierForm->getValidator()->getErrors())>0 && in_array($this->TraitementDossierForm->getAction(), array('engagement'))) { ?>
                                                            <div class="row">
                                                                <div class="col-md-12" style="text-align: center;">
                                                                    <ul style="margin-bottom: 15px;"> <?php foreach ($this->TraitementDossierForm->getValidator()->getErrors() as $champ=>$errItem) { echo '<li style="color:red;font-size: 11px;">'.$errItem.'</li>'; }?> </ul>
                                                                </div>
                                                            </div>
                                                            <?php } ?>
                                                            <table style="width: 100%;">
                                                                <tr>
                                                                    <td>Engagment approuvé</td>
                                                                    <td style="text-align: right;">
                                                                        <span class="bi bi-check-square-fill" style="color:<?=$this->Dossier->epa_approuve==1 ? 'green' : '#DEE2E6'?>;"></span>
                                                                        <span class="bi bi-x-square-fill" style="color:<?=$this->Dossier->epa_approuve==0 ? 'red' : '#DEE2E6'?>;"></span>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Recus imprimé</td>
                                                                    <td style="text-align: right;">
                                                                        <span class="bi bi-check-square-fill" style="color:<?=$this->Dossier->epa_recu_imprime==1 ? 'green' : '#DEE2E6'?>;"></span>
                                                                        <span class="bi bi-x-square-fill" style="color:<?=$this->Dossier->epa_recu_imprime==0 ? 'red' : '#DEE2E6'?>;"></span>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Engagement imprimé</td>
                                                                    <td style="text-align: right;">
                                                                        <span class="bi bi-check-square-fill" style="color:<?=$this->Dossier->epa_engagement_imprime==1 ? 'green' : '#DEE2E6'?>;"></span> 
                                                                        <span class="bi bi-x-square-fill" style="color:<?=$this->Dossier->epa_engagement_imprime==0 ? 'red' : '#DEE2E6'?>;"></span>
                                                                    </td>
                                                                </tr>
                                                            </table>
                                                            <?php if($this->Dossier->epa_approuve==0) { ?>
                                                                <br/><i class="bi bi-info-circle-fill" style="color:red;"></i> Le contrat d'engagement ne peut être envoyé que si le paiement à été reçus
                                                                <div style="border-top:1px solid #DEE2E6;padding-top: 10px;margin-top: 10px;">
                                                                    <form method="post" id="TraitementDossierForm">
                                                                        <input type="hidden" name="formName" value="TraitementDossierForm"/>
                                                                        <input type="hidden" name="ident" value="<?=$this->Dossier->epa_ident?>"/>
                                                                        <input type="hidden" name="action" value="engagement"/>
                                                                        <div class="row">
                                                                            <div class="col-lg-6 col-md-6" style="margin-bottom: 5px;">
                                                                                <input type="text" name="codeedition" class="form-control border-1 bg-light px-4" size="20" placeholder="Code PIN" style="height: 33px;font-size: 11px;" required="true">
                                                                            </div>
                                                                            <div class="col-lg-6 col-md-6" style="text-align: right;margin-bottom: 5px;">
                                                                                <button class="btn" type="submit" style="background:var(--LookAndFeel);color:white;font-size: 11px;width: 100%;">Renvoyer le contrat</button>
                                                                            </div>
                                                                        </div>
                                                                    </form>
                                                                </div>
                                                            <?php } ?>
                                                        </fieldset>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php  } elseif($app->inputGets()->get('typeObjet')=='demandes-visas' && $this->Dossier != null) { ?>
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-left: 15px;padding-right: 15px;">
                                        <div class="row">
                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="border:1px solid #DEE2E6;">
                                                <div class="row" style="padding: 5px;background: #F8F9FC;">
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12" style="text-align: left;">
                                                        Dossier N°: <label><?=$this->Dossier->vov_dossier?></label>
                                                    </div>
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12" style="text-align: right;">
                                                        Date souscription : <label><?=$this->Dossier->vov_date_creation?></label>
                                                    </div>
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12" style="text-align: right;">
                                                        Statut : <?=($this->Dossier->vov_traite==1 ? '<label style="color:green">Traité</label>' : '<label style="color:red">Non traité</label>')?>
                                                    </div>
                                                </div>
                                                <div class="row" style="padding: 5px;margin-bottom: 15px;font-size: 12pt;">
                                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="text-align: center;font-style: italic;border-top:1px solid black;border-bottom: 1px solid black;background: #DEE2E6;">
                                                        Données de la demande
                                                    </div>
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12" style="padding-top: 5px;line-height: 15px;text-align: left;font-size:12px;">
                                                        <div class="divLabel">Titre :</div>    <label><?=($this->Dossier->vov_titre=='homme' ? 'Mr' : 'Mrs')?></label><br/> 
                                                        <div class="divLabel">Prénom :</div>   <label><?=$this->Dossier->vov_prenom?></label><br/> 
                                                        <div class="divLabel">Nom :</div>      <label><?=$this->Dossier->vov_nom?></label><br/> 
                                                        <div class="divLabel">Email : </div> <label><?=$this->Dossier->vov_email?></label><br/>
                                                    </div>
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12" style="padding-top: 5px;line-height: 15px;text-align: left;font-size:12px;">
                                                        <div class="divLabel">Tèléphone: </div> <label><?=$this->Dossier->vov_telephone?></label><br/>
                                                        <div class="divLabel">Pays de destination :</div>    <label><?=$this->Dossier->pay_libelle?></label><br/> 
                                                        <div class="divLabel">Ville :</div>   <label><?=$this->Dossier->vov_ville?></label><br/> 
                                                        <div class="divLabel">Etablissement :</div>      <label><?=$this->Dossier->vov_universite?></label><br/> 
                                                    </div>
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12" style="padding-top: 5px;line-height: 15px;text-align: left;font-size:12px;">
                                                        <div class="divLabel">Prise en charge ? :</div>     <label><?=($this->Dossier->vov_prise_encharge==1 ? 'Oui' : 'Non')?></label><br/>
                                                        <div class="divLabel">Logement ? :</div>     <label><?=($this->Dossier->vov_logement==1 ? 'Oui' : 'Non')?></label><br/>
                                                        <div class="divLabel">Passeport ? :</div>     <label><?=($this->Dossier->vov_passeport==1 ? 'Oui' : 'Non')?></label><br/>
                                                        <div class="divLabel">Expiration Passeport :</div>     <label><?=$this->Dossier->vov_expiration_passeport?></label><br/>
                                                    </div>

                                                    <?php if (!empty($this->Dossier->vov_commentaire)) { ?>
                                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-top: 15px;text-align: left;font-size:12px;">
                                                        <div class="divLabel" style="width: auto;display: block;"><u><span class="fa fa-edit fa-1x"></span> Message du client :</u></div>
                                                        <div style="padding: 3px;border: 0px solid #92DAFE;margin-top: 3px;">
                                                            <i> <label><?=$this->Dossier->vov_commentaire?></label></i>
                                                        </div>
                                                    </div>
                                                    <?php } ?>
                                                    
                                                    <?php if (sizeof($this->Dossier->fichiers)>0) { ?>
                                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-top: 15px;text-align: left;font-size:12px;">
                                                        <div class="divLabel" style="width: auto;display: block;"><u><span class="fa fa-upload fa-1x"></span> Fichiers attachés :</u></div>
                                                        <div class="row">
                                                            <?php foreach ($this->Dossier->fichiers as $k=>$val) { ?>
                                                            <a href="<?=$app->base().'/temp/Visas/'.$this->Dossier->vov_dossier.'/'.$val?>"  target="_blank" class="btn btn-default" style="border:1px solid #e5b67f;width: auto;font-size:12px;margin-right: 5px;margin-top: 3px;">
                                                                <i class="bi bi-file-earmark-text"></i> <?=$val?>
                                                            </a>
                                                            <?php } ?>
                                                        </div>
                                                    </div>
                                                    <?php } ?>
                                                    <div>&nbsp;</div>
                                                    <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                                                        <input type="text" name="mail" id="mail" class="form-control" value="" placeholder="Adresse mail" aria-describedby="Adresse mail" style="width: 100%;">
                                                    </div>
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                                        <button type="button" onclick="" class="btn" style="background:var(--LookAndFeel);color:white;width: 100%;">
                                                            <i class="fa-regular fa-envelope"></i> Renvoyer l'accusé réception
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php  } elseif($app->inputGets()->get('typeObjet')=='demandes-billets' && $this->Dossier != null) { ?>
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-left: 15px;padding-right: 15px;">
                                        <div class="row">
                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="border:1px solid #DEE2E6;font-size: 9pt;">
                                                <div class="row" style="padding: 5px;background: #F8F9FC;">
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12" style="text-align: left;">
                                                        Dossier N°: <label><?=$this->Dossier->vob_dossier?></label>
                                                    </div>
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12" style="text-align: right;">
                                                        Date souscription : <label><?=$this->Dossier->vob_date_creation?></label>
                                                    </div>
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12" style="text-align: right;">
                                                        Statut : <?=($this->Dossier->vob_traite==1 ? '<label style="color:green">Traité</label>' : '<label style="color:red">Non traité</label>')?>
                                                    </div>
                                                </div>
                                                <div class="row" style="padding: 5px;margin-bottom: 15px;font-size: 12pt;">
                                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="text-align: center;font-style: italic;border-top:1px solid black;border-bottom: 1px solid black;background: #DEE2E6;">
                                                        Données de la demande
                                                    </div>
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12" style="padding-top: 5px;line-height: 15px;text-align: left;font-size:12px;">
                                                        <div class="divLabel">Titre :</div>    <label><?=($this->Dossier->vob_titre=='homme' ? 'Mr' : 'Mrs')?></label><br/> 
                                                        <div class="divLabel">Prénom :</div>   <label><?=$this->Dossier->vob_prenom?></label><br/> 
                                                        <div class="divLabel">Nom :</div>      <label><?=$this->Dossier->vob_nom?></label><br/> 
                                                        <div class="divLabel">Email : </div> <label><?=$this->Dossier->vob_email?></label><br/>
                                                        <div class="divLabel">Tèléphone: </div> <label><?=$this->Dossier->vob_telephone?></label><br/>
                                                    </div>
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12" style="padding-top: 5px;line-height: 15px;text-align: left;font-size:12px;">
                                                        <div class="divLabel">Destination :</div>    <label><?=$this->Dossier->pay_libelle?></label><br/> 
                                                        <div class="divLabel">Ville :</div>   <label><?=$this->Dossier->vob_ville?></label><br/> 
                                                        <div class="divLabel">Type de voyage :</div>      <label><?=$this->Dossier->vob_type_voyage?></label><br/> 
                                                        <div class="divLabel">Date départ :</div>      <label><?=$this->Dossier->vob_date_voyage?></label><br/> 
                                                        <div class="divLabel">Date retour :</div>      <label><?=$this->Dossier->vob_date_retour?></label><br/> 
                                                    </div>
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12" style="padding-top: 5px;line-height: 15px;text-align: left;font-size:12px;">
                                                        <div class="divLabel">Compagnie préférée :</div>     <label><?=$this->Dossier->voc_libelle?></label><br/>
                                                        <div class="divLabel">Voyage avec escale ? :</div>     <label><?=($this->Dossier->vob_escale==1 ? 'Oui' : 'Non')?></label><br/>
                                                        <div class="divLabel">Avez-vous une Assurance ? :</div>     <label><?=$this->Dossier->vob_assurance?></label><br/>
                                                        <div class="divLabel" style="width: 60%;">Avez-vous fait la visite médicale ? :</div>     <label><?=$this->Dossier->vob_visite_medicale?></label><br/>
                                                        <div class="divLabel">Avez-vou un contact local ? :</div>     <label><?=($this->Dossier->vob_accueil==1 ? 'Oui' : 'Non')?></label><br/>
                                                    </div>
                                                    
                                                    <?php if (!empty($this->Dossier->vob_commentaire)) { ?>
                                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-top: 15px;text-align: left;font-size:12px;">
                                                        <div class="divLabel" style="width: auto;display: block;"><u><span class="fa fa-edit fa-1x"></span> Message du client :</u></div>
                                                        <div style="padding: 3px;border: 0px solid #92DAFE;margin-top: 3px;">
                                                            <i> <label><?=$this->Dossier->vob_commentaire?></label></i>
                                                        </div>
                                                    </div>
                                                    <?php } ?>
                                                    
                                                    <?php if (sizeof($this->Dossier->fichiers)>0) { ?>
                                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-top: 15px;text-align: left;font-size:12px;">
                                                        <div class="divLabel" style="width: auto;display: block;"><u><span class="fa fa-upload fa-1x"></span> Fichiers attachés :</u></div>
                                                        <div class="row">
                                                            <?php foreach ($this->Dossier->fichiers as $k=>$val) { ?>
                                                            <a href="<?=$app->base().'/temp/Billets/'.$this->Dossier->vob_dossier.'/'.$val?>"  target="_blank" class="btn btn-default" style="border:1px solid #e5b67f;width: auto;font-size:12px;margin-right: 5px;margin-top: 3px;">
                                                                <i class="bi bi-file-earmark-text"></i> <?=$val?>
                                                            </a>
                                                            <?php } ?>
                                                        </div>
                                                    </div>
                                                    <?php } ?>
                                                    <div>&nbsp;</div>
                                                    <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                                                        <input type="text" name="mail" id="mail" class="form-control" value="" placeholder="Adresse mail" aria-describedby="Adresse mail" style="width: 100%;">
                                                    </div>
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                                        <button type="button" onclick="" class="btn" style="background:var(--LookAndFeel);color:white;width: 100%;">
                                                            <i class="fa-regular fa-envelope"></i> Renvoyer l'accusé réception
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php  } elseif($app->inputGets()->get('typeObjet')=='demandes-partenaires' && $this->Dossier != null) { ?>
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-left: 15px;padding-right: 15px;">
                                        <div class="row">
                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="border:1px solid #DEE2E6;font-size: 9pt;">
                                                <div class="row" style="padding: 5px;margin-bottom: 15px;">
                                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                                        Annonce N°: <?=$this->Dossier->cpa_ident?>
                                                    </div>
                                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6" style="text-align: right;">
                                                        Date de création : <?=$this->Dossier->cpa_date?>
                                                    </div>
                                                </div>
                                                <div class="row" style="padding: 5px;margin-bottom: 15px;font-size: 9pt;">
                                                    <div class="col-6">
                                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="text-align: center;font-style: italic;border-top:1px solid black;border-bottom: 1px solid black;background: #DEE2E6;">
                                                            Informations auteur
                                                        </div>
                                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-top: 5px;margin-bottom: 10px">
                                                            <div class="row">
                                                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12"  style="padding-top: 5px;line-height: 15px;text-align: left;font-size:12px;">
                                                                    <div class="divLabel">Prénom & nom :</div>  <label><?=$this->Dossier->cpa_nom?></label>
                                                                    <div class="divLabel">Email :</div>  <label><?=$this->Dossier->cpa_email?></label>
                                                                    <div class="divLabel">Téléphones :</div>    <label><?=$this->Dossier->cpa_telephone?></label><br/> 
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="text-align: center;font-style: italic;border-top:1px solid black;border-bottom: 1px solid black;background: #DEE2E6;">
                                                            Informations société
                                                        </div>
                                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-top: 5px;margin-bottom: 10px">
                                                            <div class="row">
                                                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12"  style="padding-top: 5px;line-height: 15px;text-align: left;font-size:12px;">
                                                                    <div class="divLabel">Société :</div>     <label><?=$this->Dossier->cpa_societe?></label>
                                                                    <div class="divLabel">Poste :</div>  <label><?=$this->Dossier->cpa_poste?></label>
                                                                    <div class="divLabel">Secteur :</div>         <label><?=$this->Dossier->dom_libelle?></label>
                                                                    <div class="divLabel">Motif :</div>         <label><?=$this->Dossier->cpa_motif?></label><br/>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <?php if (!empty($this->Dossier->cpa_message)) { ?>
                                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="text-align: left;font-size:12px;">
                                                        <div class="divLabel" style="width: auto;display: block;"><u><span class="fa fa-edit fa-1x"></span> Message du demandeur :</u></div>
                                                        <div style="padding: 3px;border: 0px solid #92DAFE;margin-top: 3px;">
                                                            <i> <label><?=$this->Dossier->cpa_message?></label></i>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-top: 10px;text-align: left;">
                                                        <form>
                                                            <span class="fa fa-reply" style="color:red"></span> Répondre:
                                                            <textarea id="message" name="message" rows="10" style="width: 100%;line-height: 10px;"></textarea>
                                                            <div style="margin-top: 5px;">
                                                                <input type="email" name="destinataire" id="destinataire" class="form-control" value="<?=$this->Dossier->cpa_email?>" style="width: 40%;display: inline-block;"/>
                                                                <button type="button" onclick="AdmRenvoyerMail('<?=$this->Dossier->cpa_ident?>')" class="btn" style="background:var(--LookAndFeel);color:white;display: inline-block;float: right;">
                                                                    <i class="fa-regular fa-envelope"></i> Envoyer le message
                                                                </button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                    <?php } ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php  } elseif($app->inputGets()->get('typeObjet')=='mails-envoyes' && $this->Dossier != null) { ?>
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-left: 15px;padding-right: 15px;">
                                        <div class="row">
                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="border:1px solid #DEE2E6;font-size: 9pt;">
                                                <div class="row" style="padding: 5px;background: #F8F9FC;">
                                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6" style="text-align: left;">
                                                        <label>Mail N° :</label> <?=$this->Dossier->mai_ident?>
                                                    </div>
                                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6" style="text-align: right;">
                                                        <label>Date d'envoi :</label> <?=$this->Dossier->mai_date?>
                                                    </div>
                                                </div>
                                                <div class="row" style="padding: 5px;margin-bottom: 15px;font-size: 9pt;">
                                                    <div class="col-6">
                                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="text-align: center;font-style: italic;border-top:1px solid black;border-bottom: 1px solid black;background: #DEE2E6;">
                                                            Expéditeur
                                                        </div>
                                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                                            <div class="row">
                                                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12"  style="padding-top: 5px;line-height: 15px;text-align: left;font-size:12px;">
                                                                    <div class="divLabel">Email :</div>  <label><?=$this->Dossier->mai_expediteur?></label>
                                                                    <div class="divLabel">Opération :</div>  <label><?=$this->Dossier->mai_operation?></label>
                                                                    <div class="divLabel">Objet :</div>    <label><?=$this->Dossier->mai_objet?></label><br/> 
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="text-align: center;font-style: italic;border-top:1px solid black;border-bottom: 1px solid black;background: #DEE2E6;">
                                                            Destinataire
                                                        </div>
                                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                                            <div class="row">
                                                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12"  style="padding-top: 5px;line-height: 15px;text-align: left;font-size:12px;">
                                                                    <div class="divLabel">Email :</div>     <label><?=$this->Dossier->mai_destinataire?></label>
                                                                    <div class="divLabel">Prénom :</div>  <label><?=(isset($this->Dossier->mem_prenom) ? $this->Dossier->mem_prenom : '')?></label>
                                                                    <div class="divLabel">Nom :</div>         <label><?=(isset($this->Dossier->mem_nom) ? $this->Dossier->mem_nom : '')?></label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <?php if (!empty($this->Dossier->mai_contenu)) { ?>
                                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-top: 10px;text-align: left;">
                                                        <form>
                                                            <!--span class="fa fa-envelope" style="color:red"></span> Message:
                                                            <textarea id="OWAMessage" name="cpa_message" rows="10" style="width: 100%;line-height: 10px;"><?//=$this->Dossier->mai_contenu?></textarea-->
                                                            <div class="row" style="padding-top: 10px;">
                                                                <div class="col-lg-9 col-md-9 col-sm-9 col-xs-12">
                                                                    
                                                                    <input type="hidden" name="mai_objet" class="form-control" value="<?=$this->Dossier->mai_objet?>">
                                                                    <input type="email" name="mai_destinataire" id="mai_destinataire" class="form-control" value="" placeholder="Adresse mail" aria-describedby="Adresse mail" style="width: 100%;">
                                                                </div>
                                                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                                                    <button type="button" onclick="AdmRenvoyerMail('<?=$this->Dossier->mai_ident?>')" class="btn" style="background:var(--LookAndFeel);color:white;width: 100%;">
                                                                        <i class="fa-regular fa-envelope"></i> Renvoyer le message
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </form>
                                                    </div>
                                                    <?php } ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php } ?>
                                
                                <?php if (!in_array($app->inputGets()->get('typeObjet'), array('demandes-bourses','demandes-orientations','demandes-logements','demandes-preinscriptions','demandes-visas','demandes-billets','demandes-partenaires','mails-envoyes'))) { ?>
                                <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12" style="text-align: right;margin-top: 5px;">
                                    <button type="button" onclick="AdmSaveNewRecord()" class="btn px-5 mt-3" style="background:var(--LookAndFeel);color:white;width: 100%;">
                                        <i class="fa-regular fa-floppy-disk"></i> Enregistrer
                                    </button>
                                </div>
                                <?php } ?>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php } ?>
                
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <span class="fa fa-list" style="color:#E74A3B;"></span> <?=$this->Titre?>
                </h6>
            </div>
            <div class="card-body">
            <?php if(!empty($app->inputGets()->get('typeObjet'))) { ?>
                <table id="datatable" class="table table-striped table-bordered" style="width:100%">
                    <?php if($app->inputGets()->get('typeObjet')=='annees') { ?>
                    <thead>
                        <tr>
                            <th scope="col" style="text-align: center;width:5%;">N°</th>
                            <th scope="col">Année en cours</th>
                            <th scope="col">Année prochaine</th>
                            <th scope="col" style="text-align: center;width:8%;">Actions</th>
                            <th scope="col" style="text-align: center;width:5%;">Actif</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($this->ListAnnees as $key=>$value){ ?>
                            <tr>
                                <td style="text-align: center;width:5%;"><?=$value['eaa_ident']?></td>
                                <td><?=$value['eaa_annee_prec']?></td>
                                <td><?=$value['eaa_annee_suiv']?></td>
                                <td style="text-align: center;">
                                    <button type="button" class="btn btn-warning" id="displayUser" onclick="AdmLoadSingleRecord('<?=$value['eaa_ident']?>')" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Modifier">
                                        <i class="fa fa-edit"></i>
                                    </button>
                                    <button type="button" class="btn btn-danger" id="displayUser" onclick="AdmDeleteSingleRecord('<?=$value['eaa_ident']?>')" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Supprimer">
                                        <i class="fa fa-trash" style="color:white"></i>
                                    </button>
                                </td>
                                <td style="text-align: center;">
                                    <div class="form-check form-switch" data-bs-toggle="tooltip" data-bs-title="Activer / désactiver" style="display: inline-block;" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Activer / désactiver">
                                        <input type="checkbox" value="1" name="<?='statutActif'.$value['eaa_ident']?>" role="switch"  class="form-check-input" id="<?='statutActif'.$value['eaa_ident']?>" onChange="AdmChangeStatut('<?=$value['eaa_ident']?>','eaa_annee_actif')" <?=($value['eaa_annee_actif']==1 ? 'checked' : '')?> style="width: 40px;height: 20px;border-color: var(--LookAndFeel);"/>
                                    </div>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                    <?php } elseif($app->inputGets()->get('typeObjet')=='cycles'){ ?>
                    <thead>
                        <tr>
                            <th scope="col" style="text-align: center;width:5%;">N°</th>
                            <th scope="col" style="">Libelé</th>
                            <th scope="col" style="text-align: center;width:12%;">Actions</th>
                            <th scope="col" style="text-align: center;width:5%;">Actif</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($this->ListCycles as $key=>$value){ ?>
                            <tr>
                                <td style="text-align: center;"><?=$value['etc_ident']?></td>
                                <td><?=$value['etc_libelle']?></td>
                                <td style="text-align: center;">
                                    <a href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'niveaux'),'RParam'=>array('xid'=>$value['etc_ident'])))?>" class="btn btn-success" id="displayTypeImmobiliers" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Liste des niveaux éducatifs">
                                        <i class="fa fa-list-numeric" style="color:white"></i>
                                    </a>
                                    <button type="button" class="btn btn-warning" id="displayTypeImmobiliers" onclick="AdmLoadSingleRecord('<?=$value['etc_ident']?>')" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Modifier" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;">
                                        <i class="fa fa-edit" style="color:white"></i>
                                    </button>
                                    <button type="button" class="btn btn-danger" id="deleteTypeImmobiliers" onclick="AdmDeleteSingleRecord('<?=$value['etc_ident']?>')" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Supprimer" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;">
                                        <i class="fa fa-trash" style="color:white"></i>
                                    </button>
                                </td>
                                <td style="text-align: center;">
                                    <div class="form-check form-switch" style="display: inline-block;" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Activer / désactiver">
                                        <input type="checkbox" value="1" name="<?='statutActif'.$value['etc_ident']?>" role="switch"  class="form-check-input" id="<?='statutActif'.$value['etc_ident']?>" onChange="AdmChangeStatut('<?=$value['etc_ident']?>','etc_actif')" <?=($value['etc_actif']==1 ? 'checked' : '')?> style="width: 40px;height: 20px;border-color: var(--LookAndFeel);"/>
                                    </div>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                    <?php } elseif($app->inputGets()->get('typeObjet')=='niveaux'){ ?>
                    <thead>
                        <tr>
                            <th scope="col" style="text-align: center;width:5%;">N°</th>
                            <th scope="col">Cycle</th>
                            <th scope="col">Niveau</th>
                            <th scope="col" style="text-align: center;width:8%;">Actions</th>
                            <th scope="col" style="text-align: center;width:5%;">Actif</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (sizeof($this->ListNiveaux)>0){ ?>
                        <?php foreach ($this->ListNiveaux as $key=>$value){ ?>
                            <tr>
                                <td style="text-align: center;"><?=$value['niv_ident']?></td>
                                <td><?=$value['etc_libelle']?></td>
                                <td><?=$value['niv_libelle']?></td>
                                <td style="text-align: center;">
                                    <button type="button" class="btn btn-warning" id="displayTypeImmobiliers" onclick="AdmLoadSingleRecord('<?=$value['niv_ident']?>')" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Modifier" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;">
                                        <i class="fa fa-edit" style="color:white"></i>
                                    </button>
                                    <button type="button" class="btn btn-danger" id="deleteTypeImmobiliers" onclick="AdmDeleteSingleRecord('<?=$value['niv_ident']?>')" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Supprimer" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;">
                                        <i class="fa fa-trash" style="color:white"></i>
                                    </button>
                                </td>
                                <td style="text-align: center;">
                                    <div class="form-check form-switch" style="display: inline-block;" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Activer / désactiver">
                                        <input type="checkbox" value="1" name="<?='statutActif'.$value['niv_ident']?>" role="switch"  class="form-check-input" id="<?='statutActif'.$value['niv_ident']?>" onChange="AdmChangeStatut('<?=$value['niv_ident']?>','niv_actif')" <?=($value['niv_actif']==1 ? 'checked' : '')?> style="width: 40px;height: 20px;border-color: var(--LookAndFeel);"/>
                                    </div>
                                </td>
                            </tr>
                        <?php }} ?>
                    </tbody>
                    <?php } elseif($app->inputGets()->get('typeObjet')=='demandes-bourses'){ ?>
                    <thead>
                        <tr>
                            <th scope="col"  style="text-align: center;width:5%;">N°</th>
                            <th scope="col"  style="width:12%;">Candidat</th>
                            <th scope="col">Email</th>
                            <th scope="col"  style="width:12%;">Telephone</th>
                            <th scope="col"  style="width:12%;">Niveau</th>
                            <th scope="col"  style="width:10%;">Pays cible</th>
                            <th scope="col"  style="width:11%;">Date</th>
                            <th scope="col"  style="text-align: center;width:8%;">Actions</th>
                            <th scope="col"  style="width:5%;">Traité</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($this->demandesBourses as $key=>$value){ ?>
                            <tr>
                                <td style="text-align: center;width:5%;"><?=$value['etb_ident']?></td>
                                <td><?=$value['etb_prenom'].' '.$value['etb_nom']?></td>
                                <td><?=$value['etb_email']?></td>
                                <td><?=$value['etb_telephone']?></td>
                                <td><?=$value['niv_libelle']?></td>
                                <td><?=$value['pay_libelle']?></td>
                                <td><?=date_format(date_create($value['etb_date_creation']),'d-m-Y')?></td>
                                <td style="text-align: center;">
                                    <a href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'demandes-bourses'),'RParam'=>array('xid'=>$value['etb_ident'])))?>" class="btn btn-success" id="" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Détails de la demande">
                                        <i class="fa fa-eye" style="color:white"></i>
                                    </a>
                                    <button type="button" class="btn btn-danger" id="deleteTypeImmobiliers" onclick="AdmDeleteSingleRecord('<?=$value['etb_ident']?>')" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Supprimer la demande" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;">
                                        <i class="fa fa-trash" style="color:white"></i>
                                    </button>
                                </td>
                                <td style="text-align: center;">
                                    <div class="form-check form-switch" style="display: inline-block;" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Activer / désactiver">
                                        <input type="checkbox" value="1" name="<?='statutActif'.$value['etb_ident']?>" role="switch"  class="form-check-input" id="<?='statutActif'.$value['etb_ident']?>" onChange="AdmChangeStatut('<?=$value['etb_ident']?>','etb_traite')" <?=($value['etb_traite']==1 ? 'checked' : '')?> style="width: 40px;height: 20px;border-color: var(--LookAndFeel);"/>
                                    </div>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                    <?php } elseif($app->inputGets()->get('typeObjet')=='demandes-orientations'){ ?>
                    <thead>
                        <tr>
                            <th scope="col" style="text-align: center;width:5%;">N°</th>
                            <th scope="col" style="width:12%;">Candidat</th>
                            <th scope="col" style="width:15%;">E-mail</th>
                            <th scope="col" style="width:12%;">Téléphone</th>
                            <th scope="col">Niveau</th>
                            <th scope="col" style="width:10%;">Pays</th>
                            <th scope="col" style="width:10%;">Date</th>
                            <th scope="col" style="text-align: center;width:8%;">Actions</th>
                            <th scope="col" style="text-align: center;width:5%;">Traité</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($this->demandesOrientations as $key=>$value){ ?>
                            <tr>
                                <td style="text-align: center;width:5%;"><?=$value['eto_ident']?></td>
                                <td><?=$value['eto_prenom'].' '.$value['eto_nom']?></td>
                                <td><?=$value['eto_email']?></td>
                                <td><?=$value['eto_telephone']?></td>
                                <td><?=$value['niv_libelle']?></td>
                                <td><?=$value['pay_libelle']?></td>
                                <td><?=date_format(date_create($value['eto_date_creation']),'d-m-Y')?></td>
                                <td style="text-align: center;">
                                    <a href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'demandes-orientations'),'RParam'=>array('xid'=>$value['eto_ident'])))?>" class="btn btn-success" id="" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Détails de la demande">
                                        <i class="fa fa-eye" style="color:white"></i>
                                    </a>
                                    <button type="button" class="btn btn-danger" id="" onclick="AdmDeleteSingleRecord('<?=$value['eto_ident']?>')" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Supprimer la demande" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;">
                                        <i class="fa fa-trash" style="color:white"></i>
                                    </button>
                                </td>
                                <td style="text-align: center;">
                                    <div class="form-check form-switch" style="display: inline-block;" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Activer / désactiver">
                                        <input type="checkbox" value="1" name="<?='statutActif'.$value['eto_ident']?>" role="switch"  class="form-check-input" id="<?='statutActif'.$value['eto_ident']?>" onChange="AdmChangeStatut('<?=$value['eto_ident']?>','eto_traite')" <?=($value['eto_traite']==1 ? 'checked' : '')?> style="width: 40px;height: 20px;border-color: var(--LookAndFeel);"/>
                                    </div>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                    <?php } elseif($app->inputGets()->get('typeObjet')=='demandes-logements'){ ?>
                    <thead>
                        <tr>
                            <th scope="col"  style="text-align: center;width:5%;">N°</th>
                            <th scope="col"  style="width:12%;">Candidat</th>
                            <th scope="col">Email</th>
                            <th scope="col"  style="width:12%;">Telephone</th>
                            <th scope="col"  style="width:12%;">Niveau</th>
                            <th scope="col"  style="width:10%;">Pays</th>
                            <th scope="col"  style="width:11%;">Date</th>
                            <th scope="col" style="text-align: center;width:8%;">Actions</th>
                            <th scope="col" style="text-align: center;width:5%;">Traité</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($this->demandesLogements as $key=>$value){ ?>
                            <tr>
                                <td style="text-align: center;width:5%;"><?=$value['etl_ident']?></td>
                                <td><?=$value['etl_prenom'].' '.$value['etl_nom']?></td>
                                <td><?=$value['etl_email']?></td>
                                <td><?=$value['etl_telephone']?></td>
                                <td><?=$value['niv_libelle']?></td>
                                <td><?=$value['pay_libelle'].' / '.$value['etl_ville']?></td>
                                <td><?=date_format(date_create($value['etl_date_creation']),'d-m-Y')?></td>
                                <td style="text-align: center;">
                                    <a href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'demandes-logements'),'RParam'=>array('xid'=>$value['etl_ident'])))?>" class="btn btn-success" id="" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Détails de la demande">
                                        <i class="fa fa-eye" style="color:white"></i>
                                    </a>
                                    <button type="button" class="btn btn-danger" id="" onclick="AdmDeleteSingleRecord('<?=$value['etl_ident']?>')" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Supprimer la demande" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;">
                                        <i class="fa fa-trash" style="color:white"></i>
                                    </button>
                                </td>
                                <td style="text-align: center;">
                                    <div class="form-check form-switch" style="display: inline-block;" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Activer / désactiver">
                                        <input type="checkbox" value="1" name="<?='statutActif'.$value['etl_ident']?>" role="switch"  class="form-check-input" id="<?='statutActif'.$value['etl_ident']?>" onChange="AdmChangeStatut('<?=$value['etl_ident']?>','etl_traite')" <?=($value['etl_traite']==1 ? 'checked' : '')?> style="width: 40px;height: 20px;border-color: var(--LookAndFeel);"/>
                                    </div>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                    <?php } elseif($app->inputGets()->get('typeObjet')=='demandes-preinscriptions'){ ?>
                    <thead>
                        <tr>
                            <th scope="col"  style="text-align: center;width:5%;">N°</th>
                            <th scope="col"  style="width:12%;">Candidat</th>
                            <th scope="col">Email</th>
                            <th scope="col"  style="width:12%;">Telephone</th>
                            <!--th scope="col"  style="width:10%;">Niveau actuel</th-->
                            <th scope="col"  style="width:12%;">Destination</th>
                            <!--th scope="col"  style="width:11%;">Université</th-->
                            <th scope="col"  style="">Niveau</th>
                            <th scope="col"  style="width:10%;">Date</th>
                            <th scope="col" style="text-align: center;width:8%;">Actions</th>
                            <th scope="col" style="text-align: center;width:5%;">Payé</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($this->demandesPreinscriptions as $key=>$value){ ?>
                            <tr>
                                <td style="text-align: center;width:5%;"><?=$value['epc_ident']?></td>
                                <td><?=$value['epc_prenom'].' '.$value['epc_nom']?></td>
                                <td><?=$value['epc_email']?></td>
                                <td><?=$value['epc_telephone1']?></td>
                                <!--td><?//=$value['epn_niveau_actuel']?></td-->
                                <td><?=$value['epd_pays_arrivee'].' / '.$value['epd_ville_destination']?></td>
                                <!--td><?//=$value['epd_universite_destination']?></td-->
                                <td><?=$value['epd_niveau_arrivee']?></td>
                                <td><?=date_format(date_create($value['epc_date_creation']),'d-m-Y')?></td>
                                
                                <td style="text-align: center;">
                                    <a href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'demandes-preinscriptions'),'RParam'=>array('xid'=>$value['epc_ident'])))?>" class="btn btn-success" id="" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Détails de la demande">
                                        <i class="fa fa-eye" style="color:white"></i>
                                    </a>
                                    <button type="button" class="btn btn-danger" id="" onclick="AdmDeleteSingleRecord('<?=$value['epc_ident']?>')" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Supprimer la demande" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;">
                                        <i class="fa fa-trash" style="color:white"></i>
                                    </button>
                                </td>
                                <td style="text-align: center;">
                                    <div class="form-check form-switch" style="display: inline-block;"  onclick="return false;" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Activer / désactiver">
                                        <input type="checkbox" value="1" name="<?='statutActif'.$value['epc_ident']?>" role="switch"  class="form-check-input" id="<?='statutActif'.$value['epc_ident']?>" <?=(!empty($value['epa_reference']) ? 'checked' : '')?> style="width: 40px;height: 20px;border-color: var(--LookAndFeel);"/>
                                    </div>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                    <?php } elseif($app->inputGets()->get('typeObjet')=='demandes-visas'){ ?>
                    <thead>
                        <tr>
                            <th scope="col"  style="text-align: center;width:5%;">N°</th>
                            <th scope="col"  style="width:12%;">Candidat</th>
                            <th scope="col">Email</th>
                            <th scope="col"  style="width:12%;">Telephone</th>
                            <th scope="col"  style="">Destination</th>
                            <th scope="col"  style="width:10%;">Date</th>
                            <th scope="col"  style="text-align: center;width:8%;">Actions</th>
                            <th scope="col"  style="width:5%;">Traité</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($this->demandesVisas as $key=>$value){ ?>
                            <tr>
                                <td style="text-align: center;width:5%;"><?=$value['vov_ident']?></td>
                                <td><?=$value['vov_prenom'].' '.$value['vov_nom']?></td>
                                <td><?=$value['vov_email']?></td>
                                <td><?=$value['vov_telephone']?></td>
                                <td><?=$value['pay_libelle'].' / '.$value['vov_ville']?></td>
                                <td><?=date_format(date_create($value['vov_date_creation']),'d-m-Y')?></td>
                                
                                <td style="text-align: center;">
                                    <a href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'demandes-visas'),'RParam'=>array('xid'=>$value['vov_ident'])))?>" class="btn btn-success" id="" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Détails de la demande">
                                        <i class="fa fa-eye" style="color:white"></i>
                                    </a>
                                    <button type="button" class="btn btn-danger" id="" onclick="AdmDeleteSingleRecord('<?=$value['vov_ident']?>')" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Supprimer la demande" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;">
                                        <i class="fa fa-trash" style="color:white"></i>
                                    </button>
                                </td>
                                <td style="text-align: center;">
                                    <div class="form-check form-switch" style="display: inline-block;" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Activer / désactiver">
                                        <input type="checkbox" value="1" name="<?='statutActif'.$value['vov_ident']?>" role="switch"  class="form-check-input" id="<?='statutActif'.$value['vov_ident']?>" onChange="AdmChangeStatut('<?=$value['vov_ident']?>','vov_traite')" <?=($value['vov_traite']==1 ? 'checked' : '')?> style="width: 40px;height: 20px;border-color: var(--LookAndFeel);"/>
                                    </div>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                    <?php } elseif($app->inputGets()->get('typeObjet')=='demandes-billets'){ ?>
                    <thead>
                        <tr>
                            <th scope="col"  style="text-align: center;width:5%;">N°</th>
                            <th scope="col"  style="width:12%;">Candidat</th>
                            <th scope="col">Email</th>
                            <th scope="col"  style="width:12%;">Telephone</th>
                            <th scope="col"  style="">Destination</th>
                            <th scope="col"  style="">Compagnie</th>
                            <th scope="col"  style="width:10%;">Date</th>
                            <th scope="col"  style="text-align: center;width:8%;">Actions</th>
                            <th scope="col"  style="width:5%;">Traité</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($this->demandesBillets as $key=>$value){ ?>
                            <tr>
                                <td style="text-align: center;width:5%;"><?=$value['vob_ident']?></td>
                                <td><?=$value['vob_prenom'].' '.$value['vob_nom']?></td>
                                <td><?=$value['vob_email']?></td>
                                <td><?=$value['vob_telephone']?></td>
                                <td><?=$value['pay_libelle'].' / '.$value['vob_ville']?></td>
                                <td><?=$value['voc_libelle']?></td>
                                <td><?=date_format(date_create($value['vob_date_creation']),'d-m-Y')?></td>
                                
                                <td style="text-align: center;">
                                    <a href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'demandes-billets'),'RParam'=>array('xid'=>$value['vob_ident'])))?>" class="btn btn-success" id="" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Détails de la demande">
                                        <i class="fa fa-eye" style="color:white"></i>
                                    </a>
                                    <button type="button" class="btn btn-danger" id="" onclick="AdmDeleteSingleRecord('<?=$value['vob_ident']?>')" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Supprimer la demande" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;">
                                        <i class="fa fa-trash" style="color:white"></i>
                                    </button>
                                </td>
                                <td style="text-align: center;">
                                    <div class="form-check form-switch" style="display: inline-block;" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Activer / désactiver">
                                        <input type="checkbox" value="1" name="<?='statutActif'.$value['vob_ident']?>" role="switch"  class="form-check-input" id="<?='statutActif'.$value['vob_ident']?>" onChange="AdmChangeStatut('<?=$value['vob_ident']?>','vob_traite')" <?=($value['vob_traite']==1 ? 'checked' : '')?> style="width: 40px;height: 20px;border-color: var(--LookAndFeel);"/>
                                    </div>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                    <?php } elseif($app->inputGets()->get('typeObjet')=='utilisateurs') { ?>
                    <thead>
                        <tr>
                            <th scope="col" style="text-align: center;width:5%;">N°</th>
                            <th scope="col">Prénom</th>
                            <th scope="col">Nom</th>
                            <th scope="col">Inscription</th>
                            <th scope="col">E-mail</th>
                            <th scope="col" style="text-align: center;width:8%;">Activités</th>
                            <th scope="col" style="text-align: center;width:8%;">Actions</th>
                            <th scope="col" style="text-align: center;width:5%;">Actif</th>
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
                                <td style="text-align: center;"><?=($value['activity']==1 ? '<i class="fa fa-check fa-2x" style="color:green"></i>' : '<i class="fa fa-remove fa-2x" style="color:red"></i>')?></td>
                                <td style="text-align: center;">
                                    <button type="button" class="btn btn-warning" id="displayTypeImmobiliers" onclick="AdmLoadSingleRecord('<?=$value['mem_ident']?>')" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Modifier" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;">
                                        <i class="fa fa-edit" style="color:white"></i>
                                    </button>
                                    <button type="button" class="btn btn-danger" id="displayUser" onclick="AdmDeleteSingleRecord('<?=$value['mem_ident']?>')" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Supprimer" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;">
                                        <i class="fa fa-trash" style="color:white"></i>
                                    </button>
                                </td>
                                <td style="text-align: center;">
                                    <div class="form-check form-switch" style="display: inline-block;" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Activer / désactiver">
                                        <input type="checkbox" value="1" name="<?='statutActif'.$value['mem_ident']?>" role="switch"  class="form-check-input" id="<?='statutActif'.$value['mem_ident']?>" onChange="AdmChangeStatut('<?=$value['mem_ident']?>','mem_actif')" <?=(!empty($value['mem_actif']) ? 'checked' : '')?> style="width: 40px;height: 20px;border-color: var(--LookAndFeel);"/>
                                    </div>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                    <?php } elseif($app->inputGets()->get('typeObjet')=='pays'){ ?>
                    <thead>
                        <tr>
                            <th scope="col" style="text-align: center;width:5%;">N°</th>
                            <th scope="col">Libellé</th>
                            <th scope="col" style="text-align: center;width:12%;">Actions</th>
                            <th scope="col" style="text-align: center;width:7%;">Actif</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($this->Pays as $key=>$value){ ?>
                            <tr>
                                <td style="text-align: center;"><?=$value['pay_ident']?></td>
                                <td><?=$value['pay_libelle']?></td>
                                <td style="text-align: center;">
                                    <a href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'regions'),'RParam'=>array($value['pay_ident'])))?>" class="btn btn-success" id="displayTypeImmobiliers" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Liste des régions">
                                        <i class="fa fa-list-numeric" style="color:white"></i>
                                    </a>
                                    <button type="button" class="btn btn-warning" id="displayTypeImmobiliers" onclick="AdmLoadSingleRecord('<?=$value['pay_ident']?>')" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Modifier" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;">
                                        <i class="fa fa-edit" style="color:white"></i>
                                    </button>
                                    <button type="button" class="btn btn-danger" id="displayUser" onclick="AdmDeleteSingleRecord('<?=$value['pay_ident']?>')" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Supprimer">
                                        <i class="fa fa-trash" style="color:white"></i>
                                    </button>
                                </td>
                                <td style="text-align: center;">
                                    <div class="form-check form-switch" style="display: inline-block;" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Activer / désactiver">
                                        <input type="checkbox" value="1" name="<?='statutActif'.$value['pay_ident']?>" role="switch"  class="form-check-input" id="<?='statutActif'.$value['pay_ident']?>" onChange="AdmChangeStatut('<?=$value['pay_ident']?>','pay_etudes')" <?=(!empty($value['pay_etudes']) ? 'checked' : '')?> style="width: 40px;height: 20px;border-color: var(--LookAndFeel);"/>
                                    </div>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                    <?php } elseif($app->inputGets()->get('typeObjet')=='regions'){ ?>
                    <thead>
                        <tr>
                            <th scope="col" style="text-align: center;width:5%;">N°</th>
                            <th scope="col">Libellé</th>
                            <th scope="col">Latitude</th>
                            <th scope="col">Logitude</th>
                            <th scope="col" style="text-align: center;width:12%;">Actions</th>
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
                                    <a href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'villes'),'RParam'=>array($value['pay_ident'],$value['reg_ident'])))?>" class="btn btn-success" id="" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Liste des villes" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;">
                                        <i class="fa fa-list-numeric" style="color:white"></i>
                                    </a>
                                    <button type="button" class="btn btn-warning" id="" onclick="AdmLoadSingleRecord('<?=$value['reg_ident']?>')" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Modifier" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;">
                                        <i class="fa fa-edit" style="color:white"></i>
                                    </button>
                                    <button type="button" class="btn btn-danger" id="displayUser" onclick="AdmDeleteSingleRecord('<?=$value['reg_ident']?>')" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Supprimer">
                                        <i class="fa fa-trash" style="color:white"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                    <?php } elseif($app->inputGets()->get('typeObjet')=='villes'){ ?>
                    <thead>
                        <tr>
                            <th scope="col" style="text-align: center;width:5%;">N°</th>
                            <th scope="col">Libellé</th>
                            <th scope="col">Latitude</th>
                            <th scope="col">Logitude</th>
                            <th scope="col" style="text-align: center;width:10%;">Actions</th>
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
                                    <button type="button" class="btn btn-warning" id="" onclick="AdmLoadSingleRecord('<?=$value['vil_ident']?>')" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Modifier" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;">
                                        <i class="fa fa-edit" style="color:white"></i>
                                    </button>
                                    <button type="button" class="btn btn-danger" id="displayUser" onclick="AdmDeleteSingleRecord('<?=$value['vil_ident']?>')" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Supprimer">
                                        <i class="fa fa-trash" style="color:white"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                    <?php } elseif($app->inputGets()->get('typeObjet')=='mails-envoyes'){ ?>
                    <thead>
                        <tr>
                            <th scope="col" style="text-align: center;width:5%;">N°</th>
                            <th scope="col">Opération</th>
                            <th scope="col">Objet</th>
                            <th scope="col" style="width:10%;">Date</th>
                            <th scope="col" style="width:5%;">Heure</th>
                            <th scope="col" style="width:15%;">Expéditeur</th>
                            <th scope="col" style="width:15%;">Destinataire</th>
                            <th scope="col" style="text-align: center;width:8%;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($this->Mails as $key=>$value){ ?>
                            <tr>
                                <td style="text-align: center;"><?=$value['mai_ident']?></td>
                                <td><?=$value['mai_operation']?></td>
                                <td><?=$value['mai_objet']?></td>
                                <td><?=date_format(date_create($value['mai_date']),"d-m-Y")?></td>
                                <td><?=date_format(date_create($value['mai_date']),"H:i")?></td>
                                <td><?=$value['mai_expediteur']?></td>
                                <td><?=$value['mai_destinataire']?></td>
                                <td style="text-align: center;">
                                    <a href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'mails-envoyes'),'RParam'=>array('xid'=>$value['mai_ident'])))?>" class="btn btn-success" id="" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Détails de la demande">
                                        <i class="fa fa-eye" style="color:white"></i>
                                    </a>
                                    <button type="button" class="btn btn-danger" id="deleteTypeImmobiliers" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;">
                                        <i class="fa fa-trash" style="color:white"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                    <?php } elseif($app->inputGets()->get('typeObjet')=='alertes-utilisateurs'){ ?>
                    <thead>
                        <tr>
                            <th scope="col" style="text-align: center;width:5%;">N°</th>
                            <th scope="col">Pseudo</th>
                            <th scope="col">E-mail</th>
                            <th scope="col">Nature</th>
                            <th scope="col">Type</th>
                            <th scope="col">Région</th>
                            <th scope="col">Ville</th>
                            <th scope="col">Quartier</th>
                            <th scope="col" style="text-align: center;width:10%;">Actions</th>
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
                    <?php } elseif($app->inputGets()->get('typeObjet')=='contact-utilisateurs'){ ?>
                        <thead>
                            <tr>
                                <th scope="col" style="text-align: center;width:5%;">N°</th>
                                <th scope="col">Pseudo</th>
                                <th scope="col">E-mail</th>
                                <th scope="col">Date</th>
                                <th scope="col">Objet</th>
                                <th scope="col" style="text-align: center;width:10%;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($this->ContactUtilisateurs as $key=>$value){ ?>
                                <tr>
                                    <td style="text-align: center;"><?=$value['ident']?></td>
                                    <td><?=$value['pseudo']?></td>
                                    <td><?=$value['email']?></td>
                                    <td><?=$value['datecontact']?></td>
                                    <td><?=$value['sujet']?></td>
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
                        <?php } elseif($app->inputGets()->get('typeObjet')=='demandes-partenaires'){ ?>
                        <thead>
                            <tr>
                                <th scope="col" style="text-align: center;width:5%;">N°</th>
                                <th scope="col" style="width:15%;">Société</th>
                                <th scope="col">Représentant</th>
                                <th scope="col">Motif</th>
                                <th scope="col">Téléphone</th>
                                <th scope="col">Email</th>
                                <th scope="col" style="width:10%;">Date</th>
                                <th scope="col" style="text-align: center;width:8%;">Actions</th>
                                <th scope="col" style="width:8%;text-align: center;">Statuts</th>
                                <!--th scope="col" style="text-align: center;width:6%;">Accepter</th-->
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($this->DemandesPartenariat as $key=>$value){ ?>
                                <tr>
                                    <td style="text-align: center;"><?=$value['cpa_ident']?></td>
                                    <td><?=$value['cpa_societe']?></td>
                                    <td><?=$value['cpa_nom']?></td>
                                    <td><?=$value['cpa_motif']?></td>
                                    <td><?=$value['cpa_telephone']?></td>
                                    <td><?=$value['cpa_email']?></td>
                                    <td><?=$value['cpa_date']?></td>
                                    <td style="text-align: center;">
                                        <a href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'demandes-partenaires'),'RParam'=>array('xid'=>$value['cpa_ident'])))?>" class="btn btn-success" id="" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Détails de la demande">
                                            <i class="fa fa-eye" style="color:white"></i>
                                        </a>
                                        <button type="button" class="btn btn-danger" id="" onclick="AdmDeleteSingleRecord('<?=$value['cpa_ident']?>')" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Supprimer la demande" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;">
                                            <i class="fa fa-trash" style="color:white"></i>
                                        </button>
                                    </td>
                                    <td style="text-align: center;">
                                        <button type="button" class="btn btn-default" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="<?=$value['cpa_lu']==1 ? 'Message lu' : 'Message non lu'?>" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;border:1px solid gray;">
                                            <?=($value['cpa_lu']==1 ? '<span class="fa fa-envelope-open" style="color:green"></span>' : '<span class="fa fa-envelope" style="color:gray"></span>')?>
                                        </button>
                                        <button type="button" class="btn btn-default" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="<?=$value['cpa_repondu']==1 ? 'Répondu' : 'Non répondu'?>" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;border:1px solid gray;">
                                            <?=($value['cpa_repondu']==1 ? '<span class="fa fa-reply" style="color:green"></span>' : '<span class="fa fa-remove" style="color:red"></span>')?>
                                        </button>
                                    </td>
                                    <!--td style="text-align: center;">
                                        <div class="form-check form-switch" style="display: inline-block;" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" title="Activer / désactiver">
                                            <input type="checkbox" value="1" name="<?//='statutActif'.$value['cpa_ident']?>" role="switch"  class="form-check-input" id="<?//='statutActif'.$value['cpa_ident']?>" onChange="AdmChangeStatut('<?//=$value['cpa_ident']?>','cpa_actif')" <?//=(!empty($value['cpa_ident']) ? 'checked' : '')?> style="width: 40px;height: 20px;border-color: var(--LookAndFeel);"/>
                                        </div>
                                    </td-->
                                </tr>
                            <?php } ?>
                        </tbody>
                    <?php } else { ?>
                    <?php } ?>
                </table>
            <?php } else { ?>
                <div class="row">
                    <div class="col-xl-3 col-md-6 mb-2" style="margin-top: 10px;">
                        <div class="card border-left-success shadow h-5 py-2">
                            <div class="card-body" style="padding:5px;">
                                <div class="row no-gutters align-items-center">
                                    <div class="col-auto">
                                        <i class="fa-solid fa-location-dot fa-2x text-gray-300"  style="color:#61C98B;"></i>
                                    </div>
                                    <div class="col mr-2 ml-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase" style="text-align: left;"><?=strtoupper($this->Application)?></div>
                                        <div class="h6 mb-0 font-weight-bold text-gray-800" style="text-align: left;">
                                            <a href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'pays')));?>">
                                                <span style="color:rosybrown;font-size: 16px;">Pays</span>
                                            </a>
                                            <span class="badge bg-danger" style="float: right;">0</span> 
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-2" style="margin-top: 10px;">
                        <div class="card border-left-success shadow h-5 py-2">
                            <div class="card-body" style="padding:5px;">
                                <div class="row no-gutters align-items-center">
                                    <div class="col-auto">
                                        <i class="fa-solid fa-calendar-days fa-2x text-gray-300"  style="color:#61C98B;"></i>
                                    </div>
                                    <div class="col mr-2 ml-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase" style="text-align: left;"><?=strtoupper($this->Application)?></div>
                                        <div class="h6 mb-0 font-weight-bold text-gray-800" style="text-align: left;">
                                            <a href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'annees')));?>">
                                                <span style="color:rosybrown;font-size: 16px;">Années</span>
                                            </a>
                                            <span class="badge bg-danger" style="float: right;">0</span> 
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-2" style="margin-top: 10px;">
                        <div class="card border-left-success shadow h-5 py-2">
                            <div class="card-body" style="padding:5px;">
                                <div class="row no-gutters align-items-center">
                                    <div class="col-auto">
                                        <i class="fa-solid fa-building-columns fa-2x text-gray-300"  style="color:#61C98B;"></i>
                                    </div>
                                    <div class="col mr-2 ml-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase" style="text-align: left;"><?=strtoupper($this->Application)?></div>
                                        <div class="h6 mb-0 font-weight-bold text-gray-800" style="text-align: left;">
                                            <a href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'cycles')));?>">
                                                <span style="color:rosybrown;">Cycles</span>
                                            </a>
                                            <span class="badge bg-danger" style="float: right;">0</span> 
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-2" style="margin-top: 10px;">
                        <div class="card border-left-success shadow h-5 py-2">
                            <div class="card-body" style="padding:5px;">
                                <div class="row no-gutters align-items-center">
                                    <div class="col-auto">
                                        <i class="fa-solid fa-ticket fa-2x text-gray-300"  style="color:#61C98B;"></i>
                                    </div>
                                    <div class="col mr-2 ml-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase" style="text-align: left;"><?=strtoupper($this->Application)?></div>
                                        <div class="h6 mb-0 font-weight-bold text-gray-800" style="text-align: left;">
                                            <span class="badge bg-danger" style="float: right;">0</span> 
                                            <a href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'niveaux')));?>">
                                                <span style="color:rosybrown;">Niveaux</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-2" style="margin-top: 10px;">
                        <div class="card border-left-success shadow h-5 py-2">
                            <div class="card-body" style="padding:5px;">
                                <div class="row no-gutters align-items-center">
                                    <div class="col-auto">
                                        <i class="fa-solid fa-file-pen fa-2x text-gray-300"  style="color:#61C98B;"></i>
                                    </div>
                                    <div class="col mr-2 ml-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase" style="text-align: left;"><?=strtoupper($this->Application)?></div>
                                        <div class="h6 mb-0 font-weight-bold text-gray-800" style="text-align: left;">
                                            <span class="badge bg-danger" style="float: right;">0</span> 
                                            <a href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'demandes-bourses')));?>">
                                                <span style="color:rosybrown;">Bourses & aides</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-2" style="margin-top: 10px;">
                        <div class="card border-left-success shadow h-5 py-2">
                            <div class="card-body" style="padding:5px;">
                                <div class="row no-gutters align-items-center">
                                    <div class="col-auto">
                                        <i class="fa-solid fa-exchange fa-2x text-gray-300"  style="color:#61C98B;"></i>
                                    </div>
                                    <div class="col mr-2 ml-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase" style="text-align: left;"><?=strtoupper($this->Application)?></div>
                                        <div class="h6 mb-0 font-weight-bold text-gray-800" style="text-align: left;">
                                            <span class="badge bg-danger" style="float: right;">0</span> 
                                            <a href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'demandes-orientations')));?>">
                                                <span style="color:rosybrown;">Orientations</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-2" style="margin-top: 10px;">
                        <div class="card border-left-success shadow h-5 py-2">
                            <div class="card-body" style="padding:5px;">
                                <div class="row no-gutters align-items-center">
                                    <div class="col-auto">
                                        <i class="fa-solid fa-bed-pulse fa-2x text-gray-300"  style="color:#61C98B;"></i>
                                    </div>
                                    <div class="col mr-2 ml-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase" style="text-align: left;"><?=strtoupper($this->Application)?></div>
                                        <div class="h6 mb-0 font-weight-bold text-gray-800" style="text-align: left;">
                                            <span class="badge bg-danger" style="float: right;">0</span> 
                                            <a href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'demandes-logements')));?>">
                                                <span style="color:rosybrown;">Logements</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-2" style="margin-top: 10px;">
                        <div class="card border-left-success shadow h-5 py-2">
                            <div class="card-body" style="padding:5px;">
                                <div class="row no-gutters align-items-center">
                                    <div class="col-auto">
                                        <i class="fa-solid fa-vcard fa-2x text-gray-300"  style="color:#61C98B;"></i>
                                    </div>
                                    <div class="col mr-2 ml-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase" style="text-align: left;"><?=strtoupper($this->Application)?></div>
                                        <div class="h6 mb-0 font-weight-bold text-gray-800" style="text-align: left;">
                                            <span class="badge bg-danger" style="float: right;">0</span> 
                                            <a href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'demandes-visas')));?>">
                                                <span style="color:rosybrown;font-size: 16px;">Visas</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-2" style="margin-top: 10px;">
                        <div class="card border-left-success shadow h-5 py-2">
                            <div class="card-body" style="padding:5px;">
                                <div class="row no-gutters align-items-center">
                                    <div class="col-auto">
                                        <i class="fa-solid fa-plane-departure fa-2x text-gray-300"  style="color:#61C98B;"></i>
                                    </div>
                                    <div class="col mr-2 ml-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase" style="text-align: left;"><?=strtoupper($this->Application)?></div>
                                        <div class="h6 mb-0 font-weight-bold text-gray-800" style="text-align: left;">
                                            <span class="badge bg-danger" style="float: right;">0</span> 
                                            <a href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'demandes-billets')));?>">
                                                <span style="color:rosybrown;font-size: 16px;">Billets d'avion</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-2" style="margin-top: 10px;">
                        <div class="card border-left-success shadow h-5 py-2">
                            <div class="card-body" style="padding:5px;">
                                <div class="row no-gutters align-items-center">
                                    <div class="col-auto">
                                        <i class="fa-solid fa-graduation-cap fa-2x text-gray-300"  style="color:#61C98B;"></i>
                                    </div>
                                    <div class="col mr-2 ml-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase" style="text-align: left;"><?=strtoupper($this->Application)?></div>
                                        <div class="h6 mb-0 font-weight-bold text-gray-800" style="text-align: left;">
                                            <span class="badge bg-danger" style="float: right;">0</span> 
                                            <a href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'demandes-preinscriptions')));?>">
                                                <span style="color:rosybrown;font-size: 16px;">Préinscriptions</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-2" style="margin-top: 10px;">
                        <div class="card border-left-success shadow h-5 py-2">
                            <div class="card-body" style="padding:5px;">
                                <div class="row no-gutters align-items-center">
                                    <div class="col-auto">
                                        <i class="fa-solid fa-handshake fa-2x text-gray-300"  style="color:#61C98B;"></i>
                                    </div>
                                    <div class="col mr-2 ml-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase" style="text-align: left;"><?=strtoupper($this->Application)?></div>
                                        <div class="h6 mb-0 font-weight-bold text-gray-800" style="text-align: left;">
                                            <span class="badge bg-danger" style="float: right;">0</span> 
                                            <a href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'contrats-engagement')));?>">
                                                <span style="color:rosybrown;font-size: 16px;">Engagements</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-2" style="margin-top: 10px;">
                        <div class="card border-left-success shadow h-5 py-2">
                            <div class="card-body" style="padding:5px;">
                                <div class="row no-gutters align-items-center">
                                    <div class="col-auto">
                                        <i class="fa-solid fa-dollar-sign fa-2x text-gray-300"  style="color:#61C98B;"></i>
                                    </div>
                                    <div class="col mr-2 ml-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase" style="text-align: left;"><?=strtoupper($this->Application)?></div>
                                        <div class="h6 mb-0 font-weight-bold text-gray-800" style="text-align: left;">
                                            <span class="badge bg-danger" style="float: right;">0</span> 
                                            <a href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'demandes-paiement')));?>">
                                                <span style="color:rosybrown;font-size: 16px;">Paiements</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-2" style="margin-top: 10px;">
                        <div class="card border-left-success shadow h-5 py-2">
                            <div class="card-body" style="padding:5px;">
                                <div class="row no-gutters align-items-center">
                                    <div class="col-auto">
                                        <i class="fa-solid fa-envelope-circle-check fa-2x text-gray-300"  style="color:#61C98B;"></i>
                                    </div>
                                    <div class="col mr-2 ml-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase" style="text-align: left;">Communications</div>
                                        <div class="h6 mb-0 font-weight-bold text-gray-800" style="text-align: left;">
                                            <span class="badge bg-danger" style="float: right;">0</span> 
                                            <a href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'mails-envoyes')));?>">
                                                <span style="color:rosybrown;font-size: 16px;">Mails envoyés</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-2" style="margin-top: 10px;">
                        <div class="card border-left-success shadow h-5 py-2">
                            <div class="card-body" style="padding:5px;">
                                <div class="row no-gutters align-items-center">
                                    <div class="col-auto">
                                        <i class="fa-solid fa-edit fa-2x text-gray-300"  style="color:#61C98B;"></i>
                                    </div>
                                    <div class="col mr-2 ml-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase" style="text-align: left;">Communications</div>
                                        <div class="h6 mb-0 font-weight-bold text-gray-800" style="text-align: left;">
                                            <span class="badge bg-danger" style="float: right;">0</span> 
                                            <a href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'contact-utilisateurs')));?>">
                                                <span style="color:rosybrown;font-size: 16px;">Mails utilisateurs</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-2" style="margin-top: 10px;">
                        <div class="card border-left-success shadow h-5 py-2">
                            <div class="card-body" style="padding:5px;">
                                <div class="row no-gutters align-items-center">
                                    <div class="col-auto">
                                        <i class="fa-solid fa-business-time fa-2x text-gray-300"  style="color:#61C98B;"></i>
                                    </div>
                                    <div class="col mr-2 ml-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase" style="text-align: left;">Communications</div>
                                        <div class="h6 mb-0 font-weight-bold text-gray-800" style="text-align: left;">
                                            <span class="badge bg-danger" style="float: right;">0</span> 
                                            <a href="<?=$app->getLink('admin','espace-admin',array('PParam'=>array($this->Application,'demandes-partenaires')));?>">
                                                <span style="color:rosybrown;font-size: 16px;">Mails partenariat</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </div>
            <?php } ?>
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
    /*tinymce.init({
        selector: '#OWAMessage',
        inline: true,
        content_style: "body { line-height: 1; }"
    });*/
    /*import {
        ClassicEditor,
        Essentials,
        Paragraph,
        Bold,
        Italic,
        Font
    } from 'ckeditor5';
    ClassicEditor
        .create( document.querySelector('#OWAMessage' ), {
            plugins: [ Essentials, Paragraph, Bold, Italic, Font ],
            toolbar: [
                    'undo', 'redo', '|', 'bold', 'italic', '|',
                    'fontSize', 'fontFamily', 'fontColor', 'fontBackgroundColor', 'lineheightselect'
            ]
        } )
        .then( editor => {
            window.editor = editor;
        } )
        .catch( error => {
            console.error( error );
        } );*/
</script>