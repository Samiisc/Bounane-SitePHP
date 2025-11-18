<?php
    if($app->getRoute()->isViewNameEquals('resultas-recherches'))
        echo '<div class="col-lg-4 col-md-6 col-sm-12 col-xs-12" data-wow-delay="0.1s">';
    else
        echo '<div class="col-lg-3 col-md-4 col-sm-6 col-sm-12" data-wow-delay="0.1s">';
?>
    <div class="property-item rounded overflow-hidden" style="box-shadow: 0 1px 4px 0 rgba(0, 0, 0, 0.05);">
        <div class="position-relative overflow-hidden">
            <a href="<?=$app->getLink('immobiliers','details-annonce',array('RParam'=>array($value->ann_ident)))?>">
                <img class="img-fluid" src="<?=file_exists($app->InputConfigs()->get('directories')['uploads'].'MEM'.$value->ann_member.'/'.$value->ann_image) ? '../'.$app->InputConfigs()->get('directories')['uploads'].'/MEM'.$value->ann_member.'/'.$value->ann_image : $app->getImage($value->typ_image)?>" alt="" style="height: 150px;border:1px solid #f7dbcd;">
            </a>
            <!--div class="rounded-top position-absolute start-0 bottom-0 px-3" style="color:var(--LookAndFeel);background: whitesmoke;border:1px solid var(--LookAndFeel);width:100%;border-bottom-color: white;font-size:14px;text-align: center;">
                <?=$value->typ_libelle?>
            </div-->
        </div>
        <div class="p-2 pb-0 align-items-end" style="border: 0px solid #f7dbcd;border-top:none;font-size: 10pt !important;min-height: 150px;background: whitesmoke;">
            <div>
                <strong>Annonce :</strong> 
                <span style="color:var(--LookAndFeel);float: right;"><?=$value->typ_libelle?> </span>
            </div>  
            <div>
                <strong>Montant : </strong>
                <span style="color:var(--LookAndFeel);float: right;"> <?=number_format($value->ann_montant_max, 2, ",", " ")?> FCFA  </span>
            </div>
            <div style="height: 50px;">
                <a href="<?=$app->getLink('immobiliers','details-annonce',array('RParam'=>array($value->ann_ident)))?>" style="width: 100%;font-style: italic;"> <?=$value->ann_libelle?> </a>
            </div>
            <p style="font-size: 10pt !important;line-height: 20px;">
                <i class="fa fa-map-marker-alt me-2" style="color:var(--LookAndFeel);"></i>
                <a href="<?=$app->getLink('immobiliers','resultas-recherches',array('RParam'=>array('regionId'=>$value->ann_region)))?>"><?=$value->reg_libelle?></a> <i class="bi bi-chevron-right" style="color:var(--LookAndFeel);"></i> 
                <a href="<?=$app->getLink('immobiliers','resultas-recherches',array('RParam'=>array('villeId'=>$value->ann_ville)))?>"><?=$value->vil_libelle?></a> <i class="bi bi-chevron-right" style="color:var(--LookAndFeel);"></i> 
                <a href="<?=$app->getLink('immobiliers','resultas-recherches',array('RParam'=>array('quartierId'=>$value->ann_quartier)))?>"><?=$value->qua_libelle?></a>
            </p>
        </div>
        <div class="d-flex" style="border:1px solid #f7dbcd;border-top:none;background: #f7dbcd;">
            <small class="flex-fill text-center py-2">
                <?php if(is_null($app->InputCookies()->get('bsrv-k-immo')) || !in_array($value->ann_ident, explode('-',$app->InputCookies()->get('bsrv-k-immo')))) { ?>
                    <a class="btn btn-default btn-outline-light" style="border:0px solid var(--LookAndFeel);text-align: center;height: 25px;padding-top:2px;" data-bs-toggle="tooltip" data-bs-placement="top" title="Ajouter aux favoris">
                        <i class="bi bi-heart fw-normal" style="color:var(--LookAndFeel);" onclick="addFavorite('bsrv-k-immo','<?=$value->ann_ident?>')"></i>
                    </a>
                <?php } else { ?>
                    <a class="btn btn-default btn-outline-light" style="border:0px solid var(--LookAndFeel);background: var(--LookAndFeel);text-align: center;height: 25px;padding-top:2px;" data-bs-toggle="tooltip" data-bs-placement="top" title="Retirer de vos favoris">
                        <i class="bi bi-trash-fill fw-normal" style="color:white;" onclick="removeFavorite('bsrv-k-immo','<?=$value->ann_ident?>')"></i>
                    </a>
                <?php } ?>
            </small>
            <small class="flex-fill text-center py-2"> 
                <a href="<?=$app->getLink('immobiliers','envoyer-message-whatsapp',array('PParam'=>array($value->ann_ident)));?>" class="btn btn-default btn-outline-light" style="border:0px solid var(--LookAndFeel);text-align: center;height: 25px;padding-top:0px;" data-bs-toggle="tooltip" data-bs-placement="top" title="Discuter via whatsapp">
                    <i class="bi bi-whatsapp fw-normal" style="color:var(--LookAndFeel);"></i> 
                </a> 
            </small>
            <small class="flex-fill text-center py-2"> 
                <a href="tel:+<?=$this->FContacts->Mobile?>" class="btn btn-default btn-outline-light" id="telAnnonceur" style="border:0px solid var(--LookAndFeel);text-align: center;height: 25px;padding-top:1px;" data-bs-toggle="tooltip" data-bs-placement="top" title="Appeler l'annonceur">
                    <i class="bi bi-telephone-forward fw-normal" style="color:var(--LookAndFeel);"></i>
                </a>
            </small>
            <small class="flex-fill text-center py-2" style="margin-right: 5px;"> 
                <a href="skype:<?=$this->FContacts->Skype?>?chat&amp;topic=<?=$app->getLink('immobiliers','details-annonce',array('RParam'=>array($value->ann_ident)));?>" class="btn btn-default btn-outline-light"  id="" style="border:0px solid var(--LookAndFeel);text-align: center;height: 25px;padding-top:0px;width: 100%;" data-bs-toggle="tooltip" data-contact-id="<?=$this->FContacts->Skype?>" data-bs-placement="top" title="Contact via Skype"> 
                    <i class="bi bi-skype fw-normal" style="color:var(--LookAndFeel);"></i> 
                </a> 
            </small>
            <small class="flex-fill text-center py-2"> 
                <a href="<?=$app->getLink('immobiliers','emvoyer-message-email',array('PParam'=>array($value->ann_ident)));?>" class="btn btn-default btn-outline-light" style="border:0px solid var(--LookAndFeel);text-align: center;height: 25px;padding-top:0px;" data-bs-toggle="tooltip" data-bs-placement="top" title="Envoyer un message"> 
                    <i class="bi bi-envelope" style="color:var(--LookAndFeel);"></i> 
                </a> 
            </small>
        </div>
    </div>
</div>