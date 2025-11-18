<!-- Slider Start -->
<div class="container-fluid px-0 mb-5" style="margin-bottom: 0px !important;">
    <?php include ($app->includeFile('falcon-slider')); ?>
</div>
<!-- Slider End -->

<!-- Search Start -->
<div class="container-fluid booking mt-5 pb-5" id="searchBar" style="margin-top: 0px !important;padding-bottom: 0px !important;">
    <div class="container pb-5" style="padding-bottom: 0px !important;">
          <?php include ($app->includeFile('immobiliers-search')); ?>  
    </div>
</div>
<style type="text/css">
    fieldset > legend{
        margin-bottom: 0px;
        margin-top: 0.5rem;
        color:var(--LookAndFeel);
    }
</style>
<div class="container-xxl py-5">
    <div class="container">
        <div class="row g-0 gx-5 wow fadeInUp" data-wow-delay="0.3s">
            <?php if(is_array($this->Materiel) && sizeof($this->Materiel)==0) { ?>
                Le matériel choissi n'est plus disponible dans le système
            <?php } else { ?>
                <form method="post">
                    <input type="hidden" name="formName" value="ImmobiliersFormMateriels"/>
                    <input type="hidden" name="materiel_ident" value="<?=$this->Materiel->mat_ident;?>"/>
                    <div class="row">
                        <?php if(sizeof($this->ImmobiliersFormMateriels->getValidator()->getErrors())>0) { ?>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div class="row"> 
                                    <div class="col-lg-12">
                                        <div id="login-alert" class="alert alert-danger col-sm-12" style="font-weight: lighter;font-size: 12pt;">
                                            <ul style="line-height: 20px;"> <?php foreach ($this->ImmobiliersFormMateriels->getValidator()->getErrors() as $champ=>$errItem) { echo '<li style="color:#D10024 !important;">'.$champ.' : '.$errItem.'</li>'; }?> </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <img class="img-thumbnail" src="<?=$app->getImage($this->Materiel->mat_image)?>" alt="" style="max-height: 302px;">
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" style="vertical-align: top;">
                            <h1 class="display-6 mb-2" style="font-size: 18pt;">Vous souhaitez <span class="" style="color:var(--LookAndFeel);">louer</span> ce type de matériel pour vos travaux, veuillez <span class="" style="color:var(--LookAndFeel);">remplir</span> le <span class="" style="color:var(--LookAndFeel);">formulaire</span> ci-dessous</h1>
                            <div class="row">
                                <div class="col-sm-6">
                                    <fieldset>
                                        <legend>Société</legend>
                                        <input type="text" name="location_societe" value="<?=$this->ImmobiliersFormMateriels->getLocation_societe()?>" class="form-control" id="exampleFormControlInput1" placeholder="name@example.com" style="width: 100%;" required>
                                    </fieldset>
                                </div>
                                <div class="col-sm-6">
                                    <fieldset>
                                        <legend>Email</legend>
                                        <input type="email" name="location_societe_email" value="<?=$this->ImmobiliersFormMateriels->getLocation_societe_email()?>" class="form-control" id="exampleFormControlInput1" placeholder="name@example.com" style="width: 100%;" required>
                                    </fieldset>
                                </div>
                                <div class="col-sm-6">
                                    <fieldset>
                                        <legend>Téléphone</legend>
                                        <input type="tel" name="location_societe_telephone" value="<?=$this->ImmobiliersFormMateriels->getLocation_societe_telephone()?>" class="form-control" id="exampleFormControlInput1" placeholder="name@example.com" style="width: 100%;" required>
                                    </fieldset>
                                </div>
                                <div class="col-sm-6">
                                    <fieldset>
                                        <legend>Adresse</legend>
                                        <input type="text" name="location_societe_adresse" value="<?=$this->ImmobiliersFormMateriels->getLocation_societe_adresse()?>" class="form-control" id="exampleFormControlInput1" placeholder="name@example.com" style="width: 100%;" required>
                                    </fieldset>
                                </div>
                                <div class="col-sm-6">
                                    <fieldset>
                                        <legend>Personne contact</legend>
                                        <input type="text" name="location_personne_contact" value="<?=$this->ImmobiliersFormMateriels->getLocation_personne_contact()?>" class="form-control" id="exampleFormControlInput1" placeholder="name@example.com" style="width: 100%;" required>
                                    </fieldset>
                                </div>
                                <div class="col-sm-6">
                                    <fieldset>
                                        <legend>Téléphone</legend>
                                        <input type="tel" name="location_personne_contact_telephone" value="<?=$this->ImmobiliersFormMateriels->getLocation_personne_contact_telephone()?>" class="form-control" id="exampleFormControlInput1" placeholder="name@example.com" style="width: 100%;" required>
                                    </fieldset>
                                </div>
                                <div class="col-sm-12">
                                    <fieldset>
                                        <legend>Article à louer</legend>
                                        <input type="text" name="location_materiel" value="<?=$this->ImmobiliersFormMateriels->getLocation_materiel()?>" class="form-control" id="exampleFormControlInput1" placeholder="name@example.com" style="width: 100%;" required>
                                    </fieldset>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="vertical-align: top;">
                            <div class="row">
                                <div class="col-sm-3">
                                    <fieldset>
                                        <legend>Votre région</legend>
                                        <select name="location_region" id="location_region" class="chosen-select px-4 mb-2" style="background: #fff;width: 100%;">
                                            <option value="0">--Régions--</option>
                                            <?php foreach ($this->Regions as $key=>$value){ ?>
                                                <option value="<?=$value->reg_ident?>" <?=($value->reg_ident==$this->ImmobiliersFormMateriels->getLocation_region()) ? 'selected' : ''?>><?=$value->reg_libelle?></option>
                                            <?php } ?>
                                        </select>
                                    </fieldset>
                                </div>
                                <div class="col-sm-3">
                                    <fieldset>
                                        <legend>Votre ville</legend>
                                        <input type="text" name="location_ville" value="<?=$this->ImmobiliersFormMateriels->getLocation_ville()?>" class="form-control" id="exampleFormControlInput1" placeholder="name@example.com" style="width: 100%;" required>
                                    </fieldset>
                                </div>
                                <div class="col-sm-3">
                                    <fieldset>
                                        <legend>Date début</legend>
                                        <input type="date" name="location_date_debut" value="<?=$this->ImmobiliersFormMateriels->getLocation_date_debut()?>" class="form-control" id="exampleFormControlInput1" placeholder="name@example.com" style="width: 100%;" required>
                                    </fieldset>
                                </div>
                                <div class="col-sm-3">
                                    <fieldset>
                                        <legend>Date fin</legend>
                                        <input type="date" name="location_date_fin" value="<?=$this->ImmobiliersFormMateriels->getLocation_date_fin()?>" class="form-control" id="exampleFormControlInput1" placeholder="name@example.com" style="width: 100%;" required>
                                    </fieldset>
                                </div>
                                <div class="col-sm-9">
                                    <fieldset>
                                        <legend>Autre précisions</legend>
                                        <textarea name="location_commentaires" rows="5" class="form-text" id="exampleFormControlInput1" placeholder="vos commentaires ici" style="width: 100%;"><?=$this->ImmobiliersFormMateriels->getLocation_commentaires()?></textarea>
                                    </fieldset>
                                </div>
                                <div class="col-sm-3 align-content-end" style="vertical-align: bottom;padding-bottom: 10px;">
                                    <input type="submit" class="btn" style="background:var(--LookAndFeel);color:white;float: right;" value="Envoyer la demande"/>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            <?php } ?>
        </div>
    </div>
</div>
<!-- Section location de matériels -->
<?php $sous_titre='Autres materiels dans la même catégorie'?>
<div class="container-xxl py-5" style="padding-top: 15px !important;padding-bottom: 20px !important;background: #edf1ff;margin-bottom: 30px;">
    <div class="container">
        <?php include ($app->includeFile('immobiliers-services-materiels')); ?>
    </div>
</div>
