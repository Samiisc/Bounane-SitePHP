<style type="text/css">
    .divLabel{
        font-size: 11px;
        width: 50%;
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
                                Traitement de la déclaration de bien N° <?=$app->InputGets()->get('record')?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-12" style="padding-left: 15px;padding-right: 15px;margin-top: 15px;">
                <div class="row">
                    <?php if(is_null($this->Declaration)) {?>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding: 15px;text-align: center;color:red;">
                            Auncune déclaration de bien portant ce numéro n'a été trouvée
                        </div>
                    <?php } else { ?>
                    
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-left: 15px;padding-right: 15px;">
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="border:1px solid #DEE2E6;font-size: 9pt;">
                                <div class="row" style="padding: 5px;margin-bottom: 15px;">
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        Déclaration N°: <?=$this->Declaration->dec_ident?>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6" style="text-align: right;">
                                        Date de création : <?=$this->Declaration->dec_creation?>
                                    </div>
                                </div>
                                <div class="row" style="padding: 5px;margin-bottom: 15px;font-size: 9pt;">
                                    <div class="col-12">
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="text-align: center;font-style: italic;border-top:1px solid black;border-bottom: 1px solid black;background: #DEE2E6;">
                                            Auteur
                                        </div>
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-top: 5px;margin-bottom: 10px">
                                            <div class="row">
                                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" style="padding-top: 5px;">
                                                    <div class="divLabel">Prénom :</div>  <label><?=$this->Declaration->dec_bailleur_prenom?></label><br/>
                                                    <div class="divLabel">Nom :</div>    <label><?=$this->Declaration->dec_bailleur_nom?></label><br/> 
                                                    <div class="divLabel">Né le :</div>    <label><?=$this->Declaration->dec_bailleur_date_naissance?></label><br/> 
                                                    <div class="divLabel">A :</div>    <label><?=$this->Declaration->dec_bailleur_lieu_naissance?></label><br/> 
                                                </div>
                                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" style="padding-top: 5px;">
                                                    <div class="divLabel">N° identité :</div>  <label><?=$this->Declaration->dec_bailleur_numero_identite?></label><br/>
                                                    <div class="divLabel">Email :</div>  <label><?=$this->Declaration->dec_bailleur_adresse_email?></label><br/>
                                                    <div class="divLabel">Téléphones :</div>    <label><?=$this->Declaration->dec_bailleur_telephone?></label><br/> 
                                                    <div class="divLabel">Adresse :</div>    <label><?=$this->Declaration->dec_bailleur_telephone?></label><br/> 
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="text-align: center;font-style: italic;border-top:1px solid black;border-bottom: 1px solid black;background: #DEE2E6;">
                                            Autre contact 1
                                        </div>
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-top: 5px;margin-bottom: 10px">
                                            <div class="row">
                                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" style="padding-top: 5px;">
                                                    <div class="divLabel">Prénom & nom :</div>  <label><?=$this->Declaration->dec_bailleur_contact1_prenom?></label><br/>
                                                    <div class="divLabel">Parenté :</div>    <label><?=$this->Declaration->dec_bailleur_contact1_parente?></label><br/> 
                                                    <div class="divLabel">Téléphones :</div>    <label><?=$this->Declaration->dec_bailleur_contact1_telephone?></label><br/> 
                                                    <div class="divLabel">Adresse :</div>    <label><?=$this->Declaration->dec_bailleur_contact1_adresse?></label><br/> 
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="text-align: center;font-style: italic;border-top:1px solid black;border-bottom: 1px solid black;background: #DEE2E6;">
                                            Autre contact 2
                                        </div>
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-top: 5px;margin-bottom: 10px">
                                            <div class="row">
                                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" style="padding-top: 5px;">
                                                    <div class="divLabel">Prénom & nom :</div>  <label><?=$this->Declaration->dec_bailleur_contact2_prenom?></label><br/>
                                                    <div class="divLabel">Parenté :</div>    <label><?=$this->Declaration->dec_bailleur_contact2_parente?></label><br/> 
                                                    <div class="divLabel">Téléphones :</div>    <label><?=$this->Declaration->dec_bailleur_contact2_telephone?></label><br/> 
                                                    <div class="divLabel">Adresse :</div>    <label><?=$this->Declaration->dec_bailleur_contact2_adresse?></label><br/> 
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="text-align: center;font-style: italic;border-top:1px solid black;border-bottom: 1px solid black;background: #DEE2E6;">
                                            Information immobilières
                                        </div>
                                        <div class="row">
                                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" style="padding-top: 5px;margin-bottom: 10px">
                                                <div class="divLabel">Type déclaration</div>  <label><?=$this->Declaration->nat_libelle?></label><br/>
                                                <div class="divLabel">Type de bien :</div>  <label><?=$this->Declaration->typ_libelle?></label><br/>
                                                <div class="divLabel">Localisation :</div>  <label><?=$this->Declaration->dec_immobilier_lieu?></label><br/>
                                                <div class="divLabel">Superfucies :</div>  <label><?=$this->Declaration->dec_immobilier_dimension?>m<sup>2</sup></label><br/>
                                                <div class="divLabel">Etat actuel :</div>  <label><?=$this->Declaration->dec_immobilier_etat?></label><br/>
                                                <div class="divLabel">Autre informations :</div>  <label><?=$this->Declaration->dec_immobilier_autre_pieces?></label><br/>
                                                <div class="divLabel">Usage du bien :</div>  <label><?=$this->Declaration->dec_immobilier_habitation?> <?=(!empty($this->Declaration->dec_immobilier_condition) ? '('.$this->Declaration->dec_immobilier_condition.')' : '')?> </label><br/>
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12" style="padding-top: 5px;margin-bottom: 10px">
                                                <div class="divLabel">Chambres</div>  <label><?=$this->Declaration->dec_immobilier_nbr_chambre?></label><br/>
                                                <div class="divLabel">Salons :</div>  <label><?=$this->Declaration->dec_immobilier_nbr_salons?></label><br/>
                                                <div class="divLabel">Toilettes :</div>  <label><?=$this->Declaration->dec_immobilier_nbr_toilettes?></label><br/>
                                                <div class="divLabel">Cuisines :</div>  <label><?=$this->Declaration->dec_immobilier_nbr_cuisines?></label><br/>
                                                <div class="divLabel">Balcons :</div>  <label><?=$this->Declaration->dec_immobilier_nbr_balcons?></label><br/>
                                                <div class="divLabel">Cours :</div>  <label><?=$this->Declaration->dec_immobilier_nbr_cours?></label><br/>
                                                <div class="divLabel">Piscine :</div>  <label><?=$this->Declaration->dec_immobilier_nbr_piscines?> </label><br/>
                                                <div class="divLabel">Jardins :</div>  <label><?=$this->Declaration->dec_immobilier_nbr_jardins?> </label><br/>
                                                <div class="divLabel">Terrasses :</div>  <label><?=$this->Declaration->dec_immobilier_nbr_terrasses?> </label><br/>
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12" style="padding-top: 5px;margin-bottom: 10px">
                                                <div class="divLabel">Garages :</div>  <label><?=$this->Declaration->dec_immobilier_nbr_garages?> </label><br/>
                                                <div class="divLabel">Parkings :</div>  <label><?=$this->Declaration->dec_immobilier_nbr_parkins?> </label><br/>
                                                <div class="divLabel">Caves :</div>  <label><?=$this->Declaration->dec_immobilier_nbr_caves?> </label><br/>
                                            </div>
                                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" style="padding-top: 5px;margin-bottom: 10px">
                                                <div class="divLabel">Chauffage en commun</div>  <label><?=($this->Declaration->dec_immobilier_chauffage==1) ? '<i class="fa fa-check" style="color:green;"></i>' : '<i class="fa fa-remove" style="color:red;"></i>'?></label><br/>
                                                <div class="divLabel">Compteurs eau en commun :</div>  <label><?=($this->Declaration->dec_immobilier_eau==1) ? '<i class="fa fa-check" style="color:green;"></i>' : '<i class="fa fa-remove" style="color:red;"></i>'?></label><br/>
                                                <div class="divLabel">Compteurs courant en commun  :</div>  <label><?=($this->Declaration->dec_immobilier_electricite==1) ? '<i class="fa fa-check" style="color:green;"></i>' : '<i class="fa fa-remove" style="color:red;"></i>'?></label><br/>
                                                <div class="divLabel">Antennes TV en commun :</div>  <label><?=($this->Declaration->dec_immobilier_antenne==1) ? '<i class="fa fa-check" style="color:green;"></i>' : '<i class="fa fa-remove" style="color:red;"></i>'?></label><br/>
                                                <div class="divLabel">Interphones en commun :</div>  <label><?=($this->Declaration->dec_immobilier_interphone==1) ? '<i class="fa fa-check" style="color:green;"></i>' : '<i class="fa fa-remove" style="color:red;"></i>'?></label><br/>
                                                <div class="divLabel">Ascenseurs en commun :</div>  <label><?=($this->Declaration->dec_immobilier_ascenseur==1) ? '<i class="fa fa-check" style="color:green;"></i>' : '<i class="fa fa-remove" style="color:red;"></i>'?></label><br/>
                                                <div class="divLabel">Garages en commun :</div>  <label><?=($this->Declaration->dec_immobilier_garage==1) ? '<i class="fa fa-check" style="color:green;"></i>' : '<i class="fa fa-remove" style="color:red;"></i>'?> </label><br/>
                                                <div class="divLabel">Parkings en commun :</div>  <label><?=($this->Declaration->dec_immobilier_parking==1) ? '<i class="fa fa-check" style="color:green;"></i>' : '<i class="fa fa-remove" style="color:red;"></i>'?> </label><br/>
                                                <div class="divLabel">Gardins en commun :</div>  <label><?=($this->Declaration->dec_immobilier_gardien==1) ? '<i class="fa fa-check" style="color:green;"></i>' : '<i class="fa fa-remove" style="color:red;"></i>'?> </label><br/>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="text-align: center;font-style: italic;border-top:1px solid black;border-bottom: 1px solid black;">
                                            <strong>Montant :</strong> <?=$this->Declaration->dec_immobilier_cout?> FCFA par mois <?=(!empty($this->Declaration->dec_immobilier_cout_lettre) ? ' ('.$this->Declaration->dec_immobilier_cout_lettre.') ' : '')?>, 
                                            <strong>Représentant légal :</strong>  <?=$this->Declaration->dec_immobilier_nom_representant?>, 
                                            <strong>Bailleur :</strong>  <?=$this->Declaration->dec_immobilier_nom_bailleur?>, 
                                            <strong>Lieu déclaration :</strong>  <?=$this->Declaration->reg_libelle?>, 
                                            <strong>Date :</strong>  <?=$this->Declaration->dec_bailleur_date_op?><br/>
                                            <?=($this->Declaration->dec_bailleur_approbation==1) ? '<input type="checkbox" checked="true" disabled="true"/> Lu et approuvé' : 'Non approuvé'?>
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