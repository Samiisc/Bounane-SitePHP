<div class="row">
    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12"  style="font-size: 14px;line-height: 25px;">
        <div style="border-bottom: 1px dashed #DBDEE1;">Niveau (étage)<span class="badge rounded-pill text-white" style="float: right;background: #008000;margin-top: 3px;"><?=$this->Annonce->app_niveau_etage?></span></div>
        <div style="border-bottom: 1px dashed #DBDEE1;">Salons <span class="badge rounded-pill text-white" style="float: right;background: #008000;margin-top: 3px;"><?=$this->Annonce->app_nombre_salons?></span></div>
        <div style="border-bottom: 1px dashed #DBDEE1;">Chambres <span class="badge rounded-pill text-white" style="float: right;background: #008000;margin-top: 3px;"><?=$this->Annonce->app_nombre_chambres?></span></div>
        <div style="border-bottom: 1px dashed #DBDEE1;">Cuisine <span class="badge rounded-pill text-white" style="float: right;background: #008000;margin-top: 3px;"><?=$this->Annonce->app_nombre_cuisines?></span></div>
        <div style="border-bottom: 1px dashed #DBDEE1;">Douches<span class="badge rounded-pill text-white" style="float: right;background: #008000;margin-top: 3px;"><?=$this->Annonce->app_nombre_douches?></span></div>
        <div style="border-bottom: 1px dashed #DBDEE1;">Toilettes <span class="badge rounded-pill text-white" style="float: right;background: #008000;margin-top: 3px;"><?=$this->Annonce->app_nombre_toilettes?></span></div> 
    </div>
    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12"  style="font-size: 14px;line-height: 25px;">
        <div style="border-bottom: 1px dashed #DBDEE1;">Disponibilité <span class="bi bi-<?=$this->Annonce->app_disponibilite==0 ? 'x-circle-fill' : 'check-circle-fill'?>" style="float: right;color:<?=$this->Annonce->app_disponibilite==0 ? 'red' : 'green'?>;"></span></div>
        <div style="border-bottom: 1px dashed #DBDEE1;">Appart. meublé <span class="bi bi-<?=$this->Annonce->app_meuble==0 ? 'x-circle-fill' : 'check-circle-fill'?>" style="float: right;color:<?=$this->Annonce->app_meuble==0 ? 'red' : 'green'?>;"></span></div>
        <div style="border-bottom: 1px dashed #DBDEE1;">Salle de bain <span class="bi bi-<?=$this->Annonce->app_salle_bain==0 ? 'x-circle-fill' : 'check-circle-fill'?>" style="float: right;color:<?=$this->Annonce->app_salle_bain==0 ? 'red' : 'green'?>;"></span></div>
        <div style="border-bottom: 1px dashed #DBDEE1;">Cuisine équipée <span class="bi bi-<?=$this->Annonce->app_cuisine_equipee==0 ? 'x-circle-fill' : 'check-circle-fill'?>" style="float: right;color:<?=$this->Annonce->app_cuisine_equipee==0 ? 'red' : 'green'?>;"></span></div>
        <div style="border-bottom: 1px dashed #DBDEE1;">Avec balcon <span class="bi bi-<?=$this->Annonce->app_balcon==0 ? 'x-circle-fill' : 'check-circle-fill'?>" style="float: right;color:<?=$this->Annonce->app_balcon==0 ? 'red' : 'green'?>;"></span></div>       
        <div style="border-bottom: 1px dashed #DBDEE1;">Espace familial <span class="bi bi-<?=$this->Annonce->app_espace_familial==0 ? 'x-circle-fill' : 'check-circle-fill'?>" style="float: right;color:<?=$this->Annonce->app_espace_familial==0 ? 'red' : 'green'?>;"></span></div>       
    </div>
    <div class="col-12" style="margin-top: 20px;font-size: 14px;">
        <div class="row">
            <div class="col-sm-4">
                <div style="font-weight: bold;">Ligne fixe</div>
                <h6 class="text-primary mb-0">
                    <span class="bi bi-telephone-forward-fill" style="color:var(--LookAndFeel);"></span> +<?=$this->FContacts->Fixe?>
                </h6>
            </div>
            <div class="col-sm-4">
                <div style="font-weight: bold;">Ligne mobile</div>
                <h6 class="text-primary mb-0">
                    <span class="bi bi-phone-fill" style="color:var(--LookAndFeel);"></span> +<?=$this->FContacts->Mobile?>
                </h6>
            </div>
            <div class="col-sm-4">
                <!--a class="btn py-2" href="https://wa.me/<?//=$this->FContacts->Whatsapp?>?text=test" target="_blank" style="background:var(--LookAndFeel);color:white;width: 100%;font-size: 12px;">
                    <span class="bi bi-whatsapp"> Whatsapp</span>
                </a-->
                <div style="font-weight: bold;">Whatsapp</div>
                <h6 class="text-primary mb-0">
                    <span class="bi bi-whatsapp" style="color:var(--LookAndFeel);"></span> +<?=$this->FContacts->Whatsapp?>
                </h6>
            </div>
        </div>
    </div>
    <?php if($this->Annonce->app_nombre_personnes>0){ ?>
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-top: 10px;color:var(--LookAndFeel);margin-top: 20px;font-size: 14px;">
            <i>
                <span  class="bi bi-info-circle-fill" style="color:red;"></span> 
                le bailleur souhaite un nombre maximum de 
                <span style="color:red;font-weight: bold;"><?=$this->Annonce->app_nombre_personnes?></span> 
                occupants pour ce bien 
            </i>
        </div>
    <?php } ?>
</div>
