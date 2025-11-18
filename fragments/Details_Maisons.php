<div class="row">
    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12"  style="font-size: 14px;line-height: 25px;">
        <div style="border-bottom: 1px dashed #DBDEE1;">Type de maison<span class="badge rounded-pill text-white" style="float: right;background: #008000;margin-top: 3px;"><?=$this->Annonce->vill_type?></span></div>
        <div style="border-bottom: 1px dashed #DBDEE1;">Superficie<span class="badge rounded-pill text-white" style="float: right;background: #008000;margin-top: 3px;"><?=$this->Annonce->vill_dimensions_terrain?>m<sup>2</sup></span></div>
        <div style="border-bottom: 1px dashed #DBDEE1;">Chambres <span class="badge rounded-pill text-white" style="float: right;background: #008000;margin-top: 3px;"><?=$this->Annonce->vill_nombre_chambres?></span></div>
        <div style="border-bottom: 1px dashed #DBDEE1;">Salles <span class="badge rounded-pill text-white" style="float: right;background: #008000;margin-top: 3px;"><?=$this->Annonce->vill_nombre_salles?></span></div>
        <div style="border-bottom: 1px dashed #DBDEE1;">Magasins <span class="badge rounded-pill text-white" style="float: right;background: #008000;margin-top: 3px;"><?=$this->Annonce->vill_nombre_magazins?></span></div>
    </div>
    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12"  style="font-size: 14px;line-height: 25px;">
        <div style="border-bottom: 1px dashed #DBDEE1;">Disponibilité <span class="bi bi-<?=$this->Annonce->vill_disponibilite==0 ? 'x-circle-fill' : 'check-circle-fill'?>" style="float: right;color:<?=$this->Annonce->vill_disponibilite==0 ? 'red' : 'green'?>;"></span></div>
        <div style="border-bottom: 1px dashed #DBDEE1;">Garages <span class="badge rounded-pill text-white" style="float: right;background: #008000;margin-top: 3px;"><?=$this->Annonce->vill_nombre_garages?></span></div>
        <div style="border-bottom: 1px dashed #DBDEE1;">Cuisine <span class="badge rounded-pill text-white" style="float: right;background: #008000;margin-top: 3px;"><?=$this->Annonce->vill_nombre_cuisines?></span></div>
        <div style="border-bottom: 1px dashed #DBDEE1;">Toilettes <span class="badge rounded-pill text-white" style="float: right;background: #008000;margin-top: 3px;"><?=$this->Annonce->vill_nombre_toilettes?></span></div> 
        <div style="border-bottom: 1px dashed #DBDEE1;">Espace familial <span class="bi bi-<?=$this->Annonce->vill_espaces_vert==0 ? 'x-circle-fill' : 'check-circle-fill'?>" style="float: right;color:<?=$this->Annonce->vill_espaces_vert==0 ? 'red' : 'green'?>;"></span></div>       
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
