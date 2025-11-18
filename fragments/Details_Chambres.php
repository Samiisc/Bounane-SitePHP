<div class="row">
    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" style="font-size: 14px;line-height: 25px;">
        <div style="border-bottom: 1px dashed #DBDEE1;">Niveau étage<span class="badge rounded-pill text-white" style="float: right;background: #008000;margin-top: 3px;"><?=$this->Annonce->cha_niveau_etage?></span></div>
        <div style="border-bottom: 1px dashed #DBDEE1;">Nombre autorisé<span class="badge rounded-pill text-white" style="float: right;background: #008000;margin-top: 3px;"><?=$this->Annonce->cha_nombre_personnes?></span></div>
        <div style="border-bottom: 1px dashed #DBDEE1;">Largeur(m) <span class="badge rounded-pill text-white" style="float: right;background: #008000;margin-top: 3px;"><?=$this->Annonce->cha_largeur?></span></div>
        <div style="border-bottom: 1px dashed #DBDEE1;">Longeur(m) <span class="badge rounded-pill text-white" style="float: right;background: #008000;margin-top: 3px;"><?=$this->Annonce->cha_longueur?></span></div>
    </div>
    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" style="font-size: 14px;line-height: 25px;">
        <div style="border-bottom: 1px dashed #DBDEE1;">Disponibilité <span class="bi bi-<?=$this->Annonce->cha_disponibilite==0 ? 'x-circle-fill' : 'check-circle-fill'?>" style="float: right;color:<?=$this->Annonce->cha_disponibilite==0 ? 'red' : 'green'?>;"></span></div>
        <div style="border-bottom: 1px dashed #DBDEE1;">Chambre meublée <span class="bi bi-<?=$this->Annonce->cha_meuble==0 ? 'x-circle-fill' : 'check-circle-fill'?>" style="float: right;color:<?=$this->Annonce->cha_meuble==0 ? 'red' : 'green'?>;"></span></div>
        <div style="border-bottom: 1px dashed #DBDEE1;">Douche interne <span class="bi bi-<?=$this->Annonce->cha_douche_interne==0 ? 'x-circle-fill' : 'check-circle-fill'?>" style="float: right;color:<?=$this->Annonce->cha_douche_interne==0 ? 'red' : 'green'?>;"></span></div>
        <div style="border-bottom: 1px dashed #DBDEE1;">Toilette interne <span class="bi bi-<?=$this->Annonce->cha_toilette_interne==0 ? 'x-circle-fill' : 'check-circle-fill'?>" style="float: right;color:<?=$this->Annonce->cha_toilette_interne==0 ? 'red' : 'green'?>;"></span></div>
        <div style="border-bottom: 1px dashed #DBDEE1;">Avec balcon <span class="bi bi-<?=$this->Annonce->cha_balcon==0 ? 'x-circle-fill' : 'check-circle-fill'?>" style="float: right;color:<?=$this->Annonce->cha_balcon==0 ? 'red' : 'green'?>;"></span></div>       
    </div>
    <div class="col-12" style="margin-top: 20px;">
        <div class="row">
            <div class="col-sm-4">
                <div style="font-weight: bold;">Ligne fixe</div>
                <h6 class="text-primary mb-0" style="font-size: 14px;">
                    <span class="bi bi-telephone-forward-fill" style="color:var(--LookAndFeel);"></span> +<?=$this->FContacts->Fixe?>
                </h6>
            </div>
            <div class="col-sm-4">
                <div style="font-weight: bold;">Ligne mobile</div>
                <h6 class="text-primary mb-0" style="font-size: 14px;">
                    <span class="bi bi-phone-fill" style="color:var(--LookAndFeel);"></span> +<?=$this->FContacts->Mobile?>
                </h6>
            </div>
            <div class="col-sm-4">
                <!--a class="btn py-2" href="https://wa.me/<?//=$this->FContacts->Whatsapp?>?text=test" target="_blank" style="background:var(--LookAndFeel);color:white;width: 100%;font-size: 12px;">
                    <span class="bi bi-whatsapp"> Whatsapp</span>
                </a-->
                <div style="font-weight: bold;">Whatsapp</div>
                <h6 class="text-primary mb-0" style="font-size: 14px;">
                    <span class="bi bi-whatsapp" style="color:var(--LookAndFeel);"></span> +<?=$this->FContacts->Whatsapp?>
                </h6>
            </div>
        </div>
    </div>
    <?php if($this->Annonce->cha_nombre_personnes>0){ ?>
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-top: 10px;color:var(--LookAndFeel);margin-top: 20px;">
            <i>
                <span style="color:red;font-weight: bold;">Information :</span> 
                le bailleur souhaite un nombre maximum de 
                <span style="color:red;font-weight: bold;"><?=$this->Annonce->cha_nombre_personnes?></span> 
                occupants pour ce bien 
            </i>
        </div>
    <?php } ?>
</div>
