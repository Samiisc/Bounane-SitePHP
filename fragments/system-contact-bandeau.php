                                
<div class="row">
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
        <div class="d-flex align-items-center mb-4" data-wow-delay="0s">
            <div class="bg-primary d-flex align-items-center justify-content-center rounded" style="width: 30px; height: 30px;">
                <i class="fa fa-phone-alt text-white"></i>
            </div>
            <div class="ps-2">
                <h6 class="mb-0" style="font-size: 10pt;">Mobile</h6>
                <h6 class="text-primary mb-0" style="font-size: 10pt;">+<?=$this->FContacts->Mobile?></h6>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
        <div class="d-flex align-items-center mb-4" data-wow-delay="0s">
            <div class="bg-primary d-flex align-items-center justify-content-center rounded" style="width: 30px; height: 30px;background: var(--LookAndFeel) !important;">
                <a href="https://wa.me/<?=$this->FContacts->Whatsapp?>?text=test" target="_blank"><i class="bi bi-whatsapp text-white"></i></a>
            </div>
            <div class="ps-2">
                <h6 class="mb-0" style="font-size: 10pt;">Whatsapp</h6>
                <h6 class="text-primary mb-0" style="font-size: 10pt;">+<?=$this->FContacts->Whatsapp?></h6>
            </div>
        </div>
    </div>
    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
        <div class="d-flex align-items-center mb-4" data-wow-delay="0.6s">
            <div class="bg-primary d-flex align-items-center justify-content-center rounded" style="width: 30px; height: 30px;">
                <i class="fa fa-envelope text-white"></i>
            </div>
            <div class="ps-2">
                <h6 class="mb-0" style="font-size: 10pt;">Email</h6>
                <h6 class="text-primary mb-0" style="font-size: 10pt;"><?=$this->FContacts->Email?></h6>
            </div>
        </div>
    </div>

    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
        <div class="d-flex align-items-center mb-2" data-wow-delay="0.6s">
            <div class="ps-2">
                <a class="btn py-2" href="<?=$app->getLink('home','nous-contacter')?>" target="_blank" style="background:var(--LookAndFeel);color:white;width: 100%;font-size: 12px;">
                    <span class="bi bi-envelope"> Message</span>
                </a>
            </div>
        </div>
    </div>
</div>