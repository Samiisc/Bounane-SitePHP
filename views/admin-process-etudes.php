<style type="text/css">
    .divLabel{
        font-size: 11px;
        width: 70px;
        display: inline-block;
    }
    label{
        display: inline-block;
        font-size: 11px;
    }
    .chosen-container-single .chosen-single {
        height: 30px !important;
    }
</style>
<!-- About Start -->
<div class="container-xxl py-5" style="padding-top: 5px !important;">
    <div class="container">
        <div class="row g-5 align-items-start">
            <div class="col-lg-12" style="padding-left: 15px;padding-right: 15px;"">
                <div class="row">
                    <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12" style="text-align: left;padding-left: 0px;padding-right: 0px;">
                        <img src="<?=$app->getImage('logo.jpg')?>" style="width: 150px;height: 50px;" class="img-thumbnail"/>
                    </div>
                    <div class="col-lg-10 col-md-10 col-sm-8 col-xs-12" style="padding: 2px;padding-left: 15px;padding-right: 15px;">
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="vertical-align: middle;border:1px solid #DEE2E6;font-size: 14pt;text-align: center;min-height: 47px;line-height: 45px;">
                                Traitement des demandes pour <?=$this->Dossier->operation?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-12" style="padding-left: 15px;padding-right: 15px;margin-top: 15px;">
                <div class="row">
                    <?php if($this->Dossier->operation=='preinscriptions') {?>
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-left: 15px;padding-right: 15px;">
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="border:1px solid #DEE2E6;font-size: 9pt;">
                                <div class="row" style="padding: 5px;margin-bottom: 15px;">
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        Dossier N°: <?=$this->Dossier->epc_dossier?>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6" style="text-align: right;">
                                        Date souscription : <?=$this->Dossier->epc_date_creation?>
                                    </div>
                                </div>
                                <div class="row" style="padding: 5px;margin-bottom: 15px;font-size: 9pt;">
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="text-align: center;font-style: italic;border-top:1px solid black;border-bottom: 1px solid black;background: #DEE2E6;">
                                        Civilités
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="padding-top: 5px;">
                                        <div class="divLabel">Origine :</div>  <label><?=$this->Dossier->epc_origine?></label><br/>
                                        <div class="divLabel">Titre :</div>    <label><?=($this->Dossier->epc_titre=='homme' ? 'Mr' : 'Mrs')?></label><br/> 
                                        <div class="divLabel">Prénom :</div>   <label><?=$this->Dossier->epc_prenom?></label><br/> 
                                        <div class="divLabel">Nom :</div>      <label><?=$this->Dossier->epc_nom?></label><br/> 
                                        <div class="divLabel">Naissance :</div><label><?=$this->Dossier->epc_date_naissance?></label><br/> 
                                        <div class="divLabel">Lieu : </div>    <label><?=$this->Dossier->epc_lieu_naissance?></label><br/> 
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="padding-top: 5px;">
                                        <div class="divLabel">Email : </div> <label><?=$this->Dossier->epc_email?></label><br/>
                                        <div class="divLabel">Tèl 1 : </div> <label><?=$this->Dossier->epc_telephone1?></label><br/>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="padding-top: 5px;">
                                        <div class="divLabel">Résidence :</div>     <label><?=$this->Dossier->epc_pays?></label><br/>
                                        <div class="divLabel">Ville :</div>         <label><?=$this->Dossier->epc_ville?></label><br/>
                                        <div class="divLabel">Adresse :</div>       <label><?=$this->Dossier->epc_adresse?></label><br/>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="padding-top: 5px;">
                                        <div class="divLabel">Document :</div>      <label><?=$this->Dossier->epc_type_papier?></label><br/>
                                        <div class="divLabel">Numéro :</div>        <label><?=$this->Dossier->epc_numero?></label><br/>
                                        <div class="divLabel" style="width: 110px;">Date délivrance :</div>    <label><?=$this->Dossier->epc_date_delivrance?></label><br/>
                                        <div class="divLabel" style="width: 110px;">Date expiration :</div>    <label><?=$this->Dossier->epc_date_expiration?></label><br/>
                                        <div class="divLabel" style="width: 110px;">Pays de délivrance :</div>          <label><?=$this->Dossier->epc_delivre_par?></label><br/>
                                    </div>
                                </div>
                                <div class="row" style="padding: 5px;margin-bottom: 15px;font-size: 9pt;">
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="text-align: center;font-style: italic;border-top:1px solid black;border-bottom: 1px solid black;background: #DEE2E6;">
                                        Niveau actuel
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="padding-top: 5px;">
                                        <div class="divLabel">Année BAC :</div>  <label><?=$this->Dossier->epn_annee_bac?></label><br/>
                                        <div class="divLabel">Série BAC :</div>    <label><?=$this->Dossier->epn_serie_bac?></label><br/> 
                                        <div class="divLabel">Tentatives :</div>   <label><?=$this->Dossier->epn_nombre_bac?> foix</label><br/> 
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="padding-top: 5px;">
                                        <div class="divLabel" style="width: 85px;">Dernier diplôme :</div>  <label><?=$this->Dossier->epn_annee_dernier_diplome?></label><br/>
                                        <div class="divLabel" style="width: 85px;">Nom diplôme  :</div>    <label><?=$this->Dossier->epn_nom_diplome?></label><br/> 
                                        <div class="divLabel" style="width: 85px;">Domaine  :</div>   <label><?=$this->Dossier->epn_domaine_diplome?></label><br/> 
                                        <div class="divLabel" style="width: 85px;">Spécialité  :</div>   <label><?=$this->Dossier->epn_specialite_diplome?></label><br/>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="padding-top: 5px;">
                                        <div class="divLabel" style="width: 85px;">Pays diplôme  :</div>   <label><?=$this->Dossier->epn_pays_diplome?></label><br/> 
                                        <div class="divLabel" style="width: 85px;">Ville  :</div>   <label><?=$this->Dossier->epn_ville_diplome?></label><br/> 
                                        <div class="divLabel" style="width: 85px;">Etablissement  :</div>   <label><?=$this->Dossier->epn_etablissement_diplome?></label><br/> 
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="padding-top: 5px;">
                                        <div class="divLabel" style="width: 85px;">Niveau actuel :</div>  <label><?=$this->Dossier->epn_niveau_actuel?></label><br/>
                                        <div class="divLabel" style="width: 85px;">Activité actuelle  :</div>    <label><?=$this->Dossier->epn_activite_actuelle?></label><br/> 
                                    </div>
                                </div>
                                <div class="row" style="padding: 5px;margin-bottom: 15px;font-size: 9pt;">
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="text-align: center;font-style: italic;border-top:1px solid black;border-bottom: 1px solid black;background: #DEE2E6;">
                                        Destination
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="padding-top: 5px;">
                                        <div class="divLabel">Choix 1 pays :</div>  <label><?=$this->Dossier->epd_pays_destination?></label><br/>
                                        <div class="divLabel">Ville :</div>    <label><?=$this->Dossier->epd_ville_destination?></label><br/> 
                                        <div class="divLabel">Université :</div>   <label><?=$this->Dossier->epd_universite_destination?></label><br/> 
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="padding-top: 5px;">
                                        <div class="divLabel">Choix 2 pays :</div>  <label><?=$this->Dossier->epd_pays_destination2?></label><br/>
                                        <div class="divLabel">Ville :</div>    <label><?=$this->Dossier->epd_ville_destination2?></label><br/> 
                                        <div class="divLabel">Université :</div>   <label><?=$this->Dossier->epd_universite_destination2?></label><br/> 
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="padding-top: 5px;">
                                        <div class="divLabel" style="width: 85px;">Niveau études :</div>  <label><?=$this->Dossier->epd_niveau_etude?></label><br/>
                                        <div class="divLabel" style="width: 85px;">Spécialité :</div>    <label><?=$this->Dossier->epd_specialite_etude?></label><br/> 
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="padding-top: 5px;">
                                        <div class="divLabel" style="width: 140px;">avez-vous déjà essayé :</div>  <label><?= ucfirst($this->Dossier->epd_multi_depots)?></label><br/>
                                        <div class="divLabel" style="width: 140px;">Nbre de fois :</div>    <label><?=$this->Dossier->epd_nbr_multi_depots?> fois</label><br/> 
                                        <div class="divLabel" style="width: 85px;">Raison(s) :</div>   <label><?=$this->Dossier->epd_conclusion_depots?></label><br/> 
                                    </div>
                                </div>
                                <div class="row" style="padding: 5px;margin-bottom: 15px;font-size: 9pt;">
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="text-align: center;font-style: italic;border-top:1px solid black;border-bottom: 1px solid black;background: #DEE2E6;">
                                        Compléments
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="padding-top: 5px;">
                                        <div class="divLabel" style="width: 140px;">Avez-vous 1 fois souscrit ? :</div>  <label><?=ucfirst($this->Dossier->epc_deja_souscripteur)?></label><br/>
                                        <div class="divLabel" style="width: 140px;">Si oui, quelle année ? :</div>    <label><?=($this->Dossier->epc_souscripteur_annee==0 ? '-' : $this->Dossier->epc_souscripteur_annee)?></label><br/> 
                                        <div class="divLabel" style="width: 140px;">Pour quel pays :</div>   <label><?=($this->Dossier->epc_souscripteur_pays==0 ? '-' : $this->Dossier->epc_souscripteur_pays)?></label><br/> 
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="padding-top: 5px;">
                                        <div class="divLabel" style="width: 140px;">Besoin d'orientation ? :</div>  <label><?=ucfirst($this->Dossier->epc_besoin_orientation)?></label><br/>
                                        <div class="divLabel" style="width: 140px;">Votre canal préféré :</div>    <label><?=ucfirst($this->Dossier->epc_canal_prefere)?></label><br/> 
                                        <div class="divLabel" style="width: 140px;">Téléphone du parent :</div>    <label><?=$this->Dossier->epa_parent_tel?></label><br/> 
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="padding-top: 5px;">
                                        <div class="divLabel" style="width: 140px;">Avez-vous un garant ? :</div>  <label><?=ucfirst($this->Dossier->epc_garant)?></label><br/>
                                        <div class="divLabel" style="width: 140px;">Nom de votre représentant :</div>    <label><?=($this->Dossier->epa_representant_nom=='moi' ? 'Moi même' : $this->Dossier->epa_representant_nom)?></label><br/> 
                                        <div class="divLabel" style="width: 140px;">Téléphone du représentant :</div>    <label><?=((int)$this->Dossier->epa_representant_tel==0 ? '-' : $this->Dossier->epa_representant_tel)?></label><br/> 
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="padding-top: 5px;">
                                        <div class="divLabel" style="width: auto;">Comment avez-vous connu Boubane services ?</div> <br/>
                                        <label>Via <?=$this->Dossier->epc_enquete_bs?></label><br/>
                                        <div class="divLabel">Précision :</div>    <label><?=$this->Dossier->epc_connu_grace_a?></label><br/> 
                                    </div>
                                    <?php if(sizeof($this->Dossier->fichiers)>0) {?>
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-top: 15px;">
                                        <div class="divLabel" style="width: auto;display: block;margin-bottom: 5px;"><u><span class="bi bi-play-fill">Fichiers attachés :</span></u></div>
                                        <div class="row">
                                            <?php foreach ($this->Dossier->fichiers as $k=>$val) { ?>
                                            <a href="?dwl=<?=$val?>" class="btn btn-default" style="border:1px solid #e5b67f;width: auto;font-size:12px;margin-right: 5px;margin-top: 3px;">
                                                <i class="bi bi-file-earmark-text"></i> <?=$val?>
                                            </a>
                                            <?php } ?>
                                        </div>
                                    </div>
                                    <?php } ?>
                                </div>
                                <div class="row" style="padding: 5px;margin-bottom: 15px;font-size: 9pt;">
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="text-align: center;font-style: italic;border-top:1px solid black;border-bottom: 1px solid black;background: #DEE2E6;">
                                        Paiement / Engagement
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" style="padding: 5px;padding-top: 10px;">
                                        <div style="background: #DEE2E6;padding: 5px;"><span class="bi bi-play-fill"></span>Paiement</div>
                                        <fieldset style="border:1px solid #DEE2E6;padding: 10px;line-height: 25px;">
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
                                                <form method="post" id="TraitementDossierForm">
                                                    <input type="hidden" name="formName" value="TraitementDossierForm"/>
                                                    <input type="hidden" name="ident" value="<?=$this->Dossier->epa_ident?>"/>
                                                    <input type="hidden" name="action" value=""/>
                                                    <div class="row">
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
                                                            <input type="text" name="montant" class="form-control border-1 bg-light px-4" size="20" placeholder="Montant" style="height: 23px;font-size: 11px;" required="true">
                                                        </div>
                                                        <div class="col-lg-6 col-md-6">Référnce</div>
                                                        <div class="col-lg-6 col-md-6">
                                                            <input type="text" name="reference" class="form-control border-1 bg-light px-4" size="20" placeholder="Référence" style="height: 23px;font-size: 11px;" required="true">
                                                        </div>

                                                        <div class="col-lg-12 col-md-12" style="line-height: 15px;margin-top: 15px;">
                                                            <i class="bi bi-info-circle-fill" style="color:red;"></i> 
                                                            Pour une demande de paiement renseignez juste le montant, pour un enregistrement, renseignez tous les champs (<span style="color:red;">Attention, l'enregistrement doit se faire aprés réception du paiement</span>.)
                                                        </div>

                                                        <div style="border-top:1px solid #DEE2E6;padding-top: 10px;margin-top: 10px;">
                                                            <div class="row">
                                                                <div class="col-lg-4 col-md-4" style="margin-bottom: 5px;">
                                                                    <input type="text" name="codeedition" class="form-control border-1 bg-light px-4" size="20" placeholder="Code PIN" style="height: 33px;font-size: 11px;" required="true">
                                                                </div>
                                                                <div class="col-lg-4 col-md-4" style="margin-bottom: 5px;text-align: right;">
                                                                    <button class="btn" type="button" style="background:var(--LookAndFeel);color:white;font-size: 11px;width: 100%;" onclick="document.forms.TraitementDossierForm.action.value='paiement';document.forms.TraitementDossierForm.submit()">Demander le paiement</button>
                                                                </div>
                                                                <div class="col-lg-4 col-md-4" style="margin-bottom: 5px;text-align: right;">
                                                                    <button class="btn" type="button" style="background:var(--LookAndFeel);color:white;font-size: 11px;width: 100%;" onclick="document.forms.TraitementDossierForm.action.value='enregistrement';document.forms.TraitementDossierForm.submit();">Enregistrer le paiement</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            <?php }  ?>
                                        </fieldset>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" style="padding: 5px;padding-top: 10px;">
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
                    <?php } ?>
                    <?php if($this->Dossier->operation=='accueil-et-orientation') {?>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-left: 15px;padding-right: 15px;">
                            <div class="row">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="border:1px solid #DEE2E6;font-size: 9pt;">
                                    <div class="row" style="padding: 5px;margin-bottom: 15px;">
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                            Dossier N°: <?=$this->Dossier->eto_dossier?>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6" style="text-align: right;">
                                            Date souscription : <?=$this->Dossier->eto_date_creation?>
                                        </div>
                                    </div>
                                    <div class="row" style="padding: 5px;margin-bottom: 15px;font-size: 12pt;">
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="text-align: center;font-style: italic;border-top:1px solid black;border-bottom: 1px solid black;background: #DEE2E6;">
                                            Données de la demande
                                        </div>
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12" style="padding-top: 5px;line-height: 20px;">
                                            <div class="divLabel">Titre :</div>    <label><?=($this->Dossier->eto_titre=='homme' ? 'Mr' : 'Mrs')?></label><br/> 
                                            <div class="divLabel">Prénom :</div>   <label><?=$this->Dossier->eto_prenom?></label><br/> 
                                            <div class="divLabel">Nom :</div>      <label><?=$this->Dossier->eto_nom?></label><br/> 
                                            <div class="divLabel">Email : </div> <label><?=$this->Dossier->eto_email?></label><br/>
                                            <div class="divLabel">Tèléphone: </div> <label><?=$this->Dossier->eto_telephone?></label><br/>
                                        </div>
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12" style="padding-top: 5px;line-height: 20px;">
                                            <div class="divLabel" style="width: 90px;">Année BAC :</div>    <label><?=((int)$this->Dossier->eto_annee_bac > 0 ? $this->Dossier->eto_annee_bac : '-')?></label><br/> 
                                            <div class="divLabel" style="width: 90px;">Série BAC :</div>   <label><?=((int)$this->Dossier->eto_annee_bac > 0 ? $this->Dossier->eto_serie_bac : '-')?></label><br/> 
                                            <div class="divLabel" style="width: 90px;">Tentatives :</div>      <label><?=((int)$this->Dossier->eto_annee_bac > 0 ? $this->Dossier->eto_tentative_bac.' fois' : '-')?></label><br/> 
                                            
                                            <div class="divLabel" style="width: 90px;">Diplôme obtenu :</div>    <label><?=$this->Dossier->eto_diplome?></label><br/> 
                                            <div class="divLabel" style="width: 90px;">Spécialité :</div>   <label><?=$this->Dossier->eto_specialite?></label><br/> 
                                            <div class="divLabel" style="width: 90px;">Niveau actuel :</div>      <label><?=$this->Dossier->niv_libelle?></label><br/> 
                                        </div>
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12" style="padding-top: 5px;line-height: 20px;">
                                            <div class="divLabel" style="width: 140px;">Pays de préférence :</div>     <label><?=$this->Dossier->pay_libelle?></label><br/>
                                            <div class="divLabel" style="width: 140px;">Canal de communication :</div>     <label><?=ucfirst($this->Dossier->eto_canal)?></label><br/>
                                        </div>
                                        
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-top: 15px;">
                                            <div class="divLabel" style="width: auto;display: block;"><u><span class="bi bi-play-fill">Message du client :</span></u></div>
                                            <div style="padding: 3px;border: 0px solid #92DAFE;margin-top: 3px;">
                                                 <label><i><?=$this->Dossier->eto_commentaire?></i></label>
                                            </div>
                                        </div>
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-top: 15px;">
                                            <div class="divLabel" style="width: auto;display: block;"><u><span class="bi bi-play-fill">Fichiers attachés :</span></u></div>
                                            <div class="row">
                                                <?php foreach ($this->Dossier->fichiers as $k=>$val) { ?>
                                                <a href="?dwl=<?=$val?>" class="btn btn-default" style="border:1px solid #e5b67f;width: auto;font-size:12px;margin-right: 5px;margin-top: 3px;">
                                                    <i class="bi bi-file-earmark-text"></i> <?=$val?>
                                                </a>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                    <?php if($this->Dossier->operation=='demande-de-visa') {?>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-left: 15px;padding-right: 15px;">
                            <div class="row">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="border:1px solid #DEE2E6;font-size: 9pt;">
                                    <div class="row" style="padding: 5px;margin-bottom: 15px;">
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                            Dossier N°: <?=$this->Dossier->vov_dossier?>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6" style="text-align: right;">
                                            Date souscription : <?=$this->Dossier->vov_date_creation?>
                                        </div>
                                    </div>
                                    <div class="row" style="padding: 5px;margin-bottom: 15px;font-size: 12pt;">
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="text-align: center;font-style: italic;border-top:1px solid black;border-bottom: 1px solid black;background: #DEE2E6;">
                                            Données de la demande
                                        </div>
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12" style="padding-top: 5px;line-height: 20px;">
                                            <div class="divLabel">Titre :</div>    <label><?=($this->Dossier->vov_titre=='homme' ? 'Mr' : 'Mrs')?></label><br/> 
                                            <div class="divLabel">Prénom :</div>   <label><?=$this->Dossier->vov_prenom?></label><br/> 
                                            <div class="divLabel">Nom :</div>      <label><?=$this->Dossier->vov_nom?></label><br/> 
                                            <div class="divLabel">Email : </div> <label><?=$this->Dossier->vov_email?></label><br/>
                                            <div class="divLabel">Tèléphone: </div> <label><?=$this->Dossier->vov_telephone?></label><br/>
                                        </div>
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12" style="padding-top: 5px;line-height: 20px;">
                                            <div class="divLabel" style="width: 140px;">Pays de destination :</div>    <label><?=$this->Dossier->pay_libelle?></label><br/> 
                                            <div class="divLabel" style="width: 140px;">Ville :</div>   <label><?=$this->Dossier->vov_ville?></label><br/> 
                                            <div class="divLabel" style="width: 140px;">Etablissement :</div>      <label><?=$this->Dossier->vov_universite?></label><br/> 
                                        </div>
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12" style="padding-top: 5px;line-height: 20px;">
                                            <div class="divLabel" style="width: 140px;">Prise en charge ? :</div>     <label><?=$this->Dossier->vov_prise_encharge?></label><br/>
                                            <div class="divLabel" style="width: 140px;">Logement ? :</div>     <label><?=$this->Dossier->vov_logement?></label><br/>
                                            <div class="divLabel" style="width: 140px;">Passeport ? :</div>     <label><?=$this->Dossier->vov_passeport?></label><br/>
                                            <div class="divLabel" style="width: 140px;">Expiration Passeport :</div>     <label><?=$this->Dossier->vov_expiration_passeport?></label><br/>
                                        </div>
                                        
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-top: 15px;">
                                            <div class="divLabel" style="width: auto;display: block;"><u><span class="bi bi-play-fill">Message du client :</span></u></div>
                                            <div style="padding: 3px;border: 0px solid #92DAFE;margin-top: 3px;">
                                                <i> <label><?=$this->Dossier->vov_commentaire?></label></i>
                                            </div>
                                        </div>
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-top: 15px;">
                                            <div class="divLabel" style="width: auto;display: block;"><u><span class="bi bi-play-fill">Fichiers attachés :</span></u></div>
                                            <div class="row">
                                                <?php foreach ($this->Dossier->fichiers as $k=>$val) { ?>
                                                <a href="?dwl=<?=$val?>" class="btn btn-default" style="border:1px solid #e5b67f;width: auto;font-size:12px;margin-right: 5px;margin-top: 3px;">
                                                    <i class="bi bi-file-earmark-text"></i> <?=$val?>
                                                </a>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                    <?php if($this->Dossier->operation=='achat-billet-avion') {?>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-left: 15px;padding-right: 15px;">
                            <div class="row">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="border:1px solid #DEE2E6;font-size: 9pt;">
                                    <div class="row" style="padding: 5px;margin-bottom: 15px;">
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                            Dossier N°: <?=$this->Dossier->vob_dossier?>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6" style="text-align: right;">
                                            Date souscription : <?=$this->Dossier->vob_date_creation?>
                                        </div>
                                    </div>
                                    <div class="row" style="padding: 5px;margin-bottom: 15px;font-size: 12pt;">
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="text-align: center;font-style: italic;border-top:1px solid black;border-bottom: 1px solid black;background: #DEE2E6;">
                                            Données de la demande
                                        </div>
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12" style="padding-top: 5px;line-height: 20px;">
                                            <div class="divLabel">Titre :</div>    <label><?=($this->Dossier->vob_titre=='homme' ? 'Mr' : 'Mrs')?></label><br/> 
                                            <div class="divLabel">Prénom :</div>   <label><?=$this->Dossier->vob_prenom?></label><br/> 
                                            <div class="divLabel">Nom :</div>      <label><?=$this->Dossier->vob_nom?></label><br/> 
                                            <div class="divLabel">Email : </div> <label><?=$this->Dossier->vob_email?></label><br/>
                                            <div class="divLabel">Tèléphone: </div> <label><?=$this->Dossier->vob_telephone?></label><br/>
                                        </div>
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12" style="padding-top: 5px;line-height: 20px;">
                                            <div class="divLabel" style="width: 90px;">Destination :</div>    <label><?=$this->Dossier->pay_libelle?></label><br/> 
                                            <div class="divLabel" style="width: 90px;">Ville :</div>   <label><?=$this->Dossier->vob_ville?></label><br/> 
                                            <div class="divLabel" style="width: 90px;">Type de voyage :</div>      <label><?=$this->Dossier->vob_type_voyage?></label><br/> 
                                            <div class="divLabel" style="width: 90px;">Date départ :</div>      <label><?=$this->Dossier->vob_date_voyage?></label><br/> 
                                            <div class="divLabel" style="width: 90px;">Date retour :</div>      <label><?=$this->Dossier->vob_date_retour?></label><br/> 
                                        </div>
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12" style="padding-top: 5px;line-height: 20px;">
                                            <div class="divLabel" style="width: 180px;">Compagnie préférée :</div>     <label><?=$this->Dossier->voc_libelle?></label><br/>
                                            <div class="divLabel" style="width: 180px;">Voyage avec escale ? :</div>     <label><?=$this->Dossier->vob_escale?></label><br/>
                                            <div class="divLabel" style="width: 180px;">Avez-vous une Assurance ? :</div>     <label><?=$this->Dossier->vob_assurance?></label><br/>
                                            <div class="divLabel" style="width: 180px;">Avez-vous fait la visite médicale ? :</div>     <label><?=$this->Dossier->vob_visite_medicale?></label><br/>
                                            <div class="divLabel" style="width: 180px;">Avez-vou un contact local ? :</div>     <label><?=$this->Dossier->vob_accueil?></label><br/>
                                        </div>
                                        
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-top: 15px;">
                                            <div class="divLabel" style="width: auto;display: block;"><u><span class="bi bi-play-fill">Message du client :</span></u></div>
                                            <div style="padding: 3px;border: 0px solid #92DAFE;margin-top: 3px;">
                                                <i> <label><?=$this->Dossier->vob_commentaire?></label></i>
                                            </div>
                                        </div>
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-top: 15px;">
                                            <div class="divLabel" style="width: auto;display: block;"><u><span class="bi bi-play-fill">Fichiers attachés :</span></u></div>
                                            <div class="row">
                                                <?php foreach ($this->Dossier->fichiers as $k=>$val) { ?>
                                                <a href="?dwl=<?=$val?>" class="btn btn-default" style="border:1px solid #e5b67f;width: auto;font-size:12px;margin-right: 5px;margin-top: 3px;">
                                                    <i class="bi bi-file-earmark-text"></i> <?=$val?>
                                                </a>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                    <?php if($this->Dossier->operation=='logement') {?>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-left: 15px;padding-right: 15px;">
                            <div class="row">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="border:1px solid #DEE2E6;font-size: 9pt;">
                                    <div class="row" style="padding: 5px;margin-bottom: 15px;">
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                            Dossier N°: <?=$this->Dossier->etl_dossier?>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6" style="text-align: right;">
                                            Date souscription : <?=$this->Dossier->etl_date_creation?>
                                        </div>
                                    </div>
                                    <div class="row" style="padding: 5px;margin-bottom: 15px;font-size: 12pt;">
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="text-align: center;font-style: italic;border-top:1px solid black;border-bottom: 1px solid black;background: #DEE2E6;">
                                            Données de la demande
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" style="padding-top: 5px;line-height: 20px;">
                                            <div class="divLabel">Titre :</div>    <label><?=($this->Dossier->etl_titre=='homme' ? 'Mr' : 'Mrs')?></label><br/> 
                                            <div class="divLabel">Prénom :</div>   <label><?=$this->Dossier->etl_prenom?></label><br/> 
                                            <div class="divLabel">Nom :</div>      <label><?=$this->Dossier->etl_nom?></label><br/> 
                                            <div class="divLabel">Email : </div> <label><?=$this->Dossier->etl_email?></label><br/>
                                            <div class="divLabel">Tèléphone: </div> <label><?=$this->Dossier->etl_telephone?></label><br/>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" style="padding-top: 5px;line-height: 20px;">
                                            <div class="divLabel" style="width: 90px;">Destination :</div>    <label><?=$this->Dossier->pay_libelle?></label><br/> 
                                            <div class="divLabel" style="width: 90px;">Ville :</div>   <label><?=$this->Dossier->etl_ville?></label><br/> 
                                            <div class="divLabel" style="width: 90px;">Etablissement :</div>      <label><?=$this->Dossier->etl_universite?></label><br/> 
                                            <div class="divLabel" style="width: 90px;">Niveau :</div>      <label><?=$this->Dossier->niv_libelle?></label><br/> 
                                        </div>
                                        
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-top: 15px;">
                                            <div class="divLabel" style="width: auto;display: block;"><u><span class="bi bi-play-fill">Message du client :</span></u></div>
                                            <div style="padding: 3px;border: 0px solid #92DAFE;margin-top: 3px;">
                                                <i> <label><?=$this->Dossier->etl_commentaire?></label></i>
                                            </div>
                                        </div>
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-top: 15px;">
                                            <div class="divLabel" style="width: auto;display: block;"><u><span class="bi bi-play-fill">Fichiers attachés :</span></u></div>
                                            <div class="row">
                                                <?php foreach ($this->Dossier->fichiers as $k=>$val) { ?>
                                                <a href="?dwl=<?=$val?>" class="btn btn-default" style="border:1px solid #e5b67f;width: auto;font-size:12px;margin-right: 5px;margin-top: 3px;">
                                                    <i class="bi bi-file-earmark-text"></i> <?=$val?>
                                                </a>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                    <?php if($this->Dossier->operation=='bourses-et-aides') {?>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-left: 15px;padding-right: 15px;">
                            <div class="row">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="border:1px solid #DEE2E6;font-size: 9pt;">
                                    <div class="row" style="padding: 5px;margin-bottom: 15px;">
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                            Dossier N°: <?=$this->Dossier->etb_dossier?>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6" style="text-align: right;">
                                            Date souscription : <?=$this->Dossier->etb_date_creation?>
                                        </div>
                                    </div>
                                    <div class="row" style="padding: 5px;margin-bottom: 15px;font-size: 12pt;">
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="text-align: center;font-style: italic;border-top:1px solid black;border-bottom: 1px solid black;background: #DEE2E6;">
                                            Données de la demande
                                        </div>
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12" style="padding-top: 5px;line-height: 20px;">
                                            <div class="divLabel">Titre :</div>    <label><?=($this->Dossier->etb_titre=='homme' ? 'Mr' : 'Mrs')?></label><br/> 
                                            <div class="divLabel">Prénom :</div>   <label><?=$this->Dossier->etb_prenom?></label><br/> 
                                            <div class="divLabel">Nom :</div>      <label><?=$this->Dossier->etb_nom?></label><br/> 
                                            <div class="divLabel">Email : </div> <label><?=$this->Dossier->etb_email?></label><br/>
                                            <div class="divLabel">Tèléphone: </div> <label><?=$this->Dossier->etb_telephone?></label><br/>
                                        </div>
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12" style="padding-top: 5px;line-height: 20px;">
                                            <div class="divLabel" style="width: 90px;">Destination :</div>    <label><?=$this->Dossier->pay_libelle?></label><br/> 
                                            <div class="divLabel" style="width: 90px;">Ville :</div>   <label><?=$this->Dossier->etb_ville?></label><br/> 
                                            <div class="divLabel" style="width: 90px;">Etablissement :</div>      <label><?=$this->Dossier->etb_universite?></label><br/> 
                                            <div class="divLabel" style="width: 90px;">Niveau actuel :</div>      <label><?=$this->Dossier->niv_libelle?></label><br/> 
                                            <div class="divLabel" style="width: 90px;">Spéialité :</div>      <label><?=$this->Dossier->etb_specialite?></label><br/> 
                                        </div>
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12" style="padding-top: 5px;line-height: 20px;">
                                            <div class="divLabel" style="width: 90px;">Type de bourse :</div>     <label><?=$this->Dossier->etb_type_bourse?></label><br/>
                                        </div>
                                        
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-top: 15px;">
                                            <div class="divLabel" style="width: auto;display: block;"><u><span class="bi bi-play-fill">Message du client :</span></u></div>
                                            <div style="padding: 3px;border: 0px solid #92DAFE;margin-top: 3px;">
                                                <i> <label><?=$this->Dossier->etb_commentaire?></label></i>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-top: 15px;">
                                            <div class="divLabel" style="width: auto;display: block;margin-bottom: 10px;"><u><span class="bi bi-play-fill">Fichiers attachés :</span></u></div>
                                            <div class="row">
                                                <?php foreach ($this->Dossier->fichiers as $k=>$val) { ?>
                                                <a href="?dwl=<?=$val?>" class="btn btn-default" style="border:1px solid #e5b67f;width: auto;font-size:12px;margin-right: 5px;margin-top: 3px;">
                                                    <i class="bi bi-file-earmark-text"></i> <?=$val?>
                                                </a>
                                                <?php } ?>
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
</div>
<script type="text/javascript">
    
</script>