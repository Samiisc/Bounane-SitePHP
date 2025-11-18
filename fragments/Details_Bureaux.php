<div class="row">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12"  style="font-size: 14px;line-height: 25px;">
        <div style="border-bottom: 1px dashed #DBDEE1;">Niveau (étage)<span class="badge rounded-pill text-white" style="float: right;background: #008000;">
                <?php if($this->Annonce->bur_niveau_etage==0){?>
                    Rez-de-chaussée
                <?php } else {?>
                    Etage <?=$this->Annonce->bur_niveau_etage?>
                <?php } ?>
            </span></div>
        <div style="border-bottom: 1px dashed #DBDEE1;">Superfucie<span class="badge rounded-pill text-white" style="float: right;background: #008000;margin-top: 3px;"><?=$this->Annonce->bur_superficie?><sup>2</sup></span></div>
        <div style="border-bottom: 1px dashed #DBDEE1;">Toilettes <span class="badge rounded-pill text-white" style="float: right;background: #008000;margin-top: 3px;"><?=$this->Annonce->bur_nombre_toilettes?></span></div>
        <div style="border-bottom: 1px dashed #DBDEE1;">Cuisines <span class="badge rounded-pill text-white" style="float: right;background: #008000;margin-top: 3px;"><?=$this->Annonce->bur_nombre_cuisines?></span></div>
        <div style="border-bottom: 1px dashed #DBDEE1;">Salles de réunions <span class="badge rounded-pill text-white" style="float: right;background: #008000;margin-top: 3px;"><?=$this->Annonce->bur_salles_reunion?></span></div>
        <div style="border-bottom: 1px dashed #DBDEE1;">Salles de conférences<span class="badge rounded-pill text-white" style="float: right;background: #008000;margin-top: 3px;"><?=$this->Annonce->bur_salles_conference?></span></div>
        <div>Modulable<span class="badge rounded-pill text-white" style="float: right;background: #008000;margin-top: 3px;"><?=$this->Annonce->bur_customisable==0 ? 'Non' : 'Oui'?></span></div>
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
</div>
