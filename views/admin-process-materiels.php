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
                                Demande de location N° <?=$app->InputGets()->get('record')?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-12" style="padding-left: 15px;padding-right: 15px;margin-top: 15px;">
                <div class="row">
                    <?php if(is_null($this->DemandeLocation)) {?>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding: 15px;text-align: center;color:red;">
                            Aucune demande n'a été trouvée
                        </div>
                    <?php } else { ?>
                    
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-left: 15px;padding-right: 15px;">
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="border:1px solid #DEE2E6;font-size: 9pt;">
                                <div class="row" style="padding: 5px;margin-bottom: 15px;">
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        Annonce N°: <?=$this->DemandeLocation->loc_ident?>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6" style="text-align: right;">
                                        Date de création : <?=$this->DemandeLocation->loc_creation?>
                                    </div>
                                </div>
                                <div class="row" style="padding: 5px;margin-bottom: 15px;font-size: 9pt;">
                                    <div class="col-6">
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="text-align: center;font-style: italic;border-top:1px solid black;border-bottom: 1px solid black;background: #DEE2E6;">
                                            Informations sur l'entreprise
                                        </div>
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-top: 5px;margin-bottom: 10px">
                                            <div class="row">
                                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-top: 5px;">
                                                    <div class="divLabel">Société :</div>  <label><?=$this->DemandeLocation->loc_societe?></label>
                                                    <hr style="color: gray;margin-top: 2px;margin-bottom: 2px;"/>
                                                    <div class="divLabel">Email :</div>  <label><?=$this->DemandeLocation->loc_societe_email?></label>
                                                    <hr style="color: gray;margin-top: 2px;margin-bottom: 2px;"/>
                                                    <div class="divLabel">N° téléphones :</div>    <label><?=$this->DemandeLocation->loc_societe_telephone?></label><br/> 
                                                    <hr style="color: gray;margin-top: 2px;margin-bottom: 2px;"/>
                                                    <div class="divLabel">Adresse :</div>    <label><?=$this->DemandeLocation->loc_societe_adresse?></label><br/> 
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="text-align: center;font-style: italic;border-top:1px solid black;border-bottom: 1px solid black;background: #DEE2E6;">
                                            Personne contact
                                        </div>
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-top: 5px;margin-bottom: 10px">
                                            <div class="row">
                                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-top: 5px;">
                                                    <div class="divLabel">Prénom & nom :</div>     <label><?=$this->DemandeLocation->loc_personne?></label>
                                                    <hr style="color: gray;margin-top: 2px;margin-bottom: 2px;"/>
                                                    <div class="divLabel">N° de téléphone :</div>  <label><?=$this->DemandeLocation->loc_personne_telephone?></label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="text-align: center;font-style: italic;border-top:1px solid black;border-bottom: 1px solid black;background: #DEE2E6;">
                                            Informations sur la demande
                                        </div>
                                        <div class="row">
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" style="padding-top: 5px;margin-bottom: 10px">
                                            <div class="row">
                                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-top: 5px;">
                                                    <div class="divLabel">Matériel :</div>     <label><?=$this->DemandeLocation->loc_libelle_materiel?></label>
                                                    <hr style="color: gray;margin-top: 2px;margin-bottom: 2px;"/>
                                                    <div class="divLabel">Région :</div>  <label><?=$this->DemandeLocation->reg_libelle?></label>
                                                    <hr style="color: gray;margin-top: 2px;margin-bottom: 2px;"/>
                                                    <div class="divLabel">Ville :</div>  <label><?=$this->DemandeLocation->vil_libelle?></label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" style="padding-top: 5px;margin-bottom: 10px">
                                            <div class="row">
                                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-top: 5px;">
                                                    <div class="divLabel">Date début :</div>     <label><?=$this->DemandeLocation->loc_debut?></label>
                                                    <hr style="color: gray;margin-top: 2px;margin-bottom: 2px;"/>
                                                    <div class="divLabel">Date fin :</div>  <label><?=$this->DemandeLocation->loc_fin?></label>
                                                </div>
                                            </div>
                                        </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <form method="post">
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="text-align: center;font-style: italic;border-top:1px solid black;border-bottom: 1px solid black;background: #DEE2E6;margin-top: 15px;">
                                            Précisions du demandeur
                                        </div>
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-top: 5px; ">
                                            <i><?=$this->DemandeLocation->loc_commentaires?></i>
                                        </div>
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top: 20px">
                                            <div class="row">
                                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="line-height: 50px;">
                                                    <!--button class="btn" type="submit" style="background:var(--LookAndFeel);color:white;font-size: 11px;width: 100%;" onclick="">Imprimer</button-->
                                                    <a class="btn" href="<?=$app->getLink('admin','location-materiels',array('PParam'=>array('immobiliers',$this->DemandeLocation->loc_ident),'RParam'=>array('yes')))?>" style="background:var(--LookAndFeel);color:white;width: 100%;">
                                                        <i class="fa fa-print"></i> Imprimer
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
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