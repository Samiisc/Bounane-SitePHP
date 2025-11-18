<!-- Contact Start -->
<div class="container-fluid py-5" data-wow-delay="" style="padding-top:0px !important;">
    <div class="container py-5" style="padding-top:0px !important;">
        <div class="section-title text-center position-relative pb-3 mb-5 mx-auto" style="max-width: 600px;">
            <h1 class="mb-0">Nous contacter</h1>
        </div>
        <div class="row g-5 mb-2">
            <div class="col-lg-2">
                <div class="d-flex align-items-start" data-wow-delay="0s">
                    <div class="bg-primary d-flex align-items-center justify-content-center rounded" style="width: 30px; height: 30px;background: var(--LookAndFeel) !important;">
                        <i class="fa fa-phone-alt text-white"></i>
                    </div>
                    <div class="ps-2">
                        <h6 class="mb-0" style="font-size: 10pt;">Ligne directe</h6>
                        <h6 class="text-primary mb-0" style="font-size: 10pt;">+<?=$this->FContacts->Mobile?></h6>
                    </div>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="d-flex align-items-start" data-wow-delay="0s">
                    <div class="bg-primary d-flex align-items-center justify-content-center rounded" style="width: 30px; height: 30px;background: var(--LookAndFeel) !important;">
                        <a href="https://wa.me/<?=$this->FContacts->Whatsapp?>?text=test" target="_blank">
                            <i class="bi bi-whatsapp text-white"></i>
                        </a>
                    </div>
                    <div class="ps-2">
                        <h6 class="mb-0" style="font-size: 10pt;">Whatsapp</h6>
                        <h6 class="text-primary mb-0" style="font-size: 10pt;">+<?=$this->FContacts->Whatsapp?></h6>
                    </div>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="d-flex align-items-start" data-wow-delay="0s">
                    <div class="bg-primary d-flex align-items-center justify-content-center rounded" style="width: 30px; height: 30px;background: var(--LookAndFeel) !important;">
                        <i class="fa fa-envelope-open text-white"></i>
                    </div>
                    <div class="ps-2">
                        <h6 class="mb-0" style="font-size: 10pt;">Notre courriel</h6>
                        <h6 class="text-primary mb-0" style="font-size: 10pt;"><?=$this->FContacts->Email?></h6>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="d-flex align-items-start" data-wow-delay="0s">
                    <div class="bg-primary d-flex align-items-center justify-content-center rounded" style="width: 30px; height: 30px;background: var(--LookAndFeel) !important;">
                        <i class="fa fa-map-marker-alt text-white"></i>
                    </div>
                    <div class="ps-2">
                        <h6 class="mb-0" style="font-size: 10pt;">Notre localisation</h6>
                        <h6 class="text-primary mb-0" style="font-size: 10pt;"><?=$this->FContacts->Adresse?></h6>
                    </div>
                </div>
            </div>
        </div>
        <div class="row g-5 mb-2">
            <div class="col-lg-12">
                <hr  style="color:var(--LookAndFeel);"/>
                <h4 style="text-align: center;">Veuillez remplir le formulaire ci-dessous.</h4>
                <hr  style="color:var(--LookAndFeel);"/>
            </div>
        </div>
        <div class="row g-5">
            <div class="col-lg-6" data-wow-delay="">
                <form method="post">
                    <input type="hidden" name="formName" value="PartenaireContactForm"/>
                    <div class="row g-3">
                        <?php if(sizeof($this->PartenaireContactForm->getValidator()->getErrors())>0) { ?>
                        <div class="col-md-12">
                            <ul style="margin-bottom: 15px;"> <?php foreach ($this->PartenaireContactForm->getValidator()->getErrors() as $champ=>$errItem) { echo '<li style="color:red;">'.$errItem.'</li>'; }?> </ul>
                        </div>
                        <?php } ?>
                        <div class="col-md-6">
                            <input type="text" name="nom" size="30" class="form-control border-1 bg-light px-4" placeholder="Nom & prénom" value="<?=$this->PartenaireContactForm->getNom();?>" style="height: 40px;" required="true">
                        </div>
                        <div class="col-md-6">
                            <input type="text" name="societe" size="50"  class="form-control border-1 bg-light px-4" placeholder="Nom de la société" value="<?=$this->PartenaireContactForm->getSociete();?>" style="height: 40px;" required="false">
                        </div>
                        <div class="col-md-6">
                            <label for="secteur" style="font-weight: bold;color:var(--LookAndFeel);">Secteur d'activité</label>
                            <select name="secteur" class="form-control chosen-select">
                                <option value="">Choisir</option>
                                <?php foreach ($this->secteurs as $key=>$value) {?>
                                    <option value="<?=$value->dom_ident?>" <?=$value->dom_ident==$this->PartenaireContactForm->getSecteur() ? 'selected':''?>><?=$value->dom_route?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="motif" style="font-weight: bold;color:var(--LookAndFeel);">Objet du partenariat</label>
                            <select name="motif" class="form-control chosen-select">
                                <option value="">Choisir</option>
                                <option value="Partenariat">Partenariat</option>
                                <option value="Representation">Représentation</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <input type="text" name="poste" size="40"  class="form-control border-1 bg-light px-4" placeholder="votre poste dans la société" value="<?=$this->PartenaireContactForm->getPoste();?>" style="height: 40px;" required="true">
                        </div>
                        <div class="col-6">
                            <input type="tel" name="telephone" size="20"  class="form-control border-1 bg-light px-4" placeholder="numéro téléphonique" value="<?=$this->PartenaireContactForm->getTelephone();?>" style="height: 40px;" required="true">
                        </div>
                        <div class="col-6">
                            <input type="text" name="email" size="40"  class="form-control border-1 bg-light px-4" placeholder="adresse mail" value="<?=$this->PartenaireContactForm->getEmail();?>" style="height: 40px;" required="true">
                        </div>
                        <div class="col-12">
                            <textarea  name="message"  class="form-control border-1 px-4 py-3" rows="7" placeholder="Message" style="height: auto;" required="false"><?=$this->PartenaireContactForm->getMessage();?></textarea>
                        </div>
                        <div class="col-12">
                            <button class="btn px-5 mt-2" type="submit" style="background:var(--LookAndFeel);color:white;width: 100%;">Envoyer la demande</button>
                        </div>
                    </div>
                </form>
            </div>
            <div class="col-lg-6 " data-wow-delay="">
                    <h3 style="margin-bottom: 15px;text-align: center;color:var(--LookAndFeel);">Où sommes-nous ?</h3>
                    <div class="side-bar-map">
                        <div class="row">
                            <div class="col-lg-12">
                                <div id="map">
                                    <iframe src="<?=$this->Headers->Map?>" width="100%" height="450" frameborder="0" style="border:0;margin: 0 auto;" allowfullscreen></iframe>
                                </div>
                            </div>
                        </div>
                    </div>
            </div>
        </div>
    </div>
</div>
<!-- Contact End -->