<div class="row">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="font-size: 14px;line-height: 25px;">
        <div style="border-bottom: 1px dashed #DBDEE1;">Superfucie<span class="badge rounded-pill text-white" style="float: right;background: #008000;margin-top: 3px;"><?=$this->Annonce->ter_superficie?>m<sup>2</sup></span></div>
        <div style="border-bottom: 1px dashed #DBDEE1;">Caractéristiques<span class="badge rounded-pill " style="float: right;color:var(--LookAndFeel)"><?=$this->Annonce->ter_nature_libelle?></span></div>
        <div style="border-bottom: 1px dashed #DBDEE1;">Titre de propriété <span class="badge rounded-pill " style="float: right;color:var(--LookAndFeel)"><?=$this->Annonce->ter_type_propriete_libelle?></span></div>
        <div style="border-bottom: 1px dashed #DBDEE1;">Valorisation <span class="badge rounded-pill " style="float: right;color:var(--LookAndFeel)"><?=$this->Annonce->ter_valeurs_libelle?></span></div>
        <div style="border-bottom: 1px dashed #DBDEE1;">Route proche <span class="badge rounded-pill " style="float: right;color:var(--LookAndFeel)"><?=$this->Annonce->ter_route_proche?></span></div>
        <div style="border-bottom: 1px dashed #DBDEE1;">Institution proche <span class="badge rounded-pill " style="float: right;color:var(--LookAndFeel)"><?=$this->Annonce->ter_institution_proche?></span></div>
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
