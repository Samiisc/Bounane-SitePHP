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
                                Demande de partenariat N° <?=$app->InputGets()->get('record')?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-12" style="padding-left: 15px;padding-right: 15px;margin-top: 15px;">
                <div class="row">
                    <?php if(is_null($this->MessagePartenaire)) {?>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding: 15px;text-align: center;color:red;">
                            Aucun partenaire n'a été trouvée
                        </div>
                    <?php } else { ?>
                    
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-left: 15px;padding-right: 15px;">
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="border:1px solid #DEE2E6;font-size: 9pt;">
                                <div class="row" style="padding: 5px;margin-bottom: 15px;">
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        Annonce N°: <?=$this->MessagePartenaire->cpa_ident?>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6" style="text-align: right;">
                                        Date de création : <?=$this->MessagePartenaire->cpa_date?>
                                    </div>
                                </div>
                                <div class="row" style="padding: 5px;margin-bottom: 15px;font-size: 9pt;">
                                    <div class="col-6">
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="text-align: center;font-style: italic;border-top:1px solid black;border-bottom: 1px solid black;background: #DEE2E6;">
                                            Informations auteur
                                        </div>
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-top: 5px;margin-bottom: 10px">
                                            <div class="row">
                                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-top: 5px;">
                                                    <div class="divLabel">Prénom & nom :</div>  <label><?=$this->MessagePartenaire->cpa_nom?></label>
                                                    <hr style="color: gray;margin-top: 2px;margin-bottom: 2px;"/>
                                                    <div class="divLabel">Email :</div>  <label><?=$this->MessagePartenaire->cpa_email?></label>
                                                    <hr style="color: gray;margin-top: 2px;margin-bottom: 2px;"/>
                                                    <div class="divLabel">Téléphones :</div>    <label><?=$this->MessagePartenaire->cpa_telephone?></label><br/> 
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
                                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-top: 5px;">
                                                    <div class="divLabel">Société :</div>     <label><?=$this->MessagePartenaire->cpa_societe?></label>
                                                    <hr style="color: gray;margin-top: 2px;margin-bottom: 2px;"/>
                                                    <div class="divLabel">Poste :</div>  <label><?=$this->MessagePartenaire->cpa_poste?></label>
                                                    <hr style="color: gray;margin-top: 2px;margin-bottom: 2px;"/>
                                                    <div class="divLabel">Secteur :</div>         <label><?=$this->MessagePartenaire->cpa_secteur?></label>
                                                    <hr style="color: gray;margin-top: 2px;margin-bottom: 2px;"/>
                                                    <div class="divLabel">Motif :</div>         <label><?=$this->MessagePartenaire->cpa_motif?></label><br/>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <form method="post">
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="text-align: center;font-style: italic;border-top:1px solid black;border-bottom: 1px solid black;background: #DEE2E6;margin-top: 15px;">
                                            Message du partenaire
                                        </div>
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-top: 5px; ">
                                            <i><?=$this->MessagePartenaire->cpa_message?></i>
                                        </div>
                                        <!--div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top: 20px">
                                            <div class="row">
                                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="line-height: 70px;">
                                                    <button class="btn" type="submit" style="background:var(--LookAndFeel);color:white;font-size: 11px;width: 100%;" onclick="">Valider et publier l'annonce</button>
                                                </div>
                                            </div>
                                        </div-->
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