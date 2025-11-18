<!-- Alert annonces -->
<div class="row g-5">
    <?php if(sizeof($this->ImmobiliersAlerteForm->getValidator()->getErrors())>0) { ?>
        <div class="col-lg-12" style="text-align: center;">
            <ul style="margin-bottom: 5px;"> 
                <?php foreach ($this->ImmobiliersAlerteForm->getValidator()->getErrors() as $champ=>$errItem) { echo '<li style="color:red;">'.$errItem.'</li>'; }?> 
            </ul>
        </div>
    <?php } ?>
    <div class="col-lg-6 wow fadeInUp" data-wow-delay="0s">
        <div class="position-relative overflow-hidden rounded ps-5 pt-5 h-100" style="min-height: 400px;">
            <img class="position-absolute w-100" src="<?=$app->getImage('icon-immo-immeuble.jpg')?>" alt="" style="object-fit: cover;height: 240px;">
            <div class="position-absolute top-0 start-0 rounded pe-3 pb-3" style="width: 200px; height: 200px;background: var(--LookAndFeel);">
                <div class="d-flex flex-column justify-content-center text-center rounded h-100 p-3" style="color:var(--LookAndFeel);background: #FFF;border-top: 1px solid var(--LookAndFeel);border-left: 1px solid var(--LookAndFeel)">
                    <img src="<?=$app->getImage('AlerteInfo.jpg')?>" alt="" style="width:100%;height: 100px;">
                    <h2 >Alertes</h2>
                    <h5 class="mb-0">Annonces</h5>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-6 wow fadeInUp" data-wow-delay="0s" style="background:#edf1ff;">
        <div class="h-50">
            <h5 class="mb-3" style="color:var(--LookAndFeel);">Pour rester informer de nos prochaines annonces, activez l'alerte email</h5>
            <div class="row g-4 mb-3" style="margin-top: 15px;">
                <form class="row gy-2 gx-3 align-items-center" method="post">
                <input type="hidden" name="formName" value="ImmobiliersAlerteForm"/>
                <div class="col-sm-6">
                    <fieldset>
                        <legend>Prénom & nom</legend>
                        <input type="text" name="alertPseudo" class="form-control" id="pseudo" placeholder="votre nom" style="width: 100%;" required>
                    </fieldset>
                </div>
                <div class="col-sm-6">
                    <fieldset>
                        <legend>Email</legend>
                        <input type="email" name="alertEmail" class="form-control" id="exampleFormControlInput1" placeholder="name@example.com" style="width: 100%;" required>
                    </fieldset>
                </div>
                <div class="col-12" style="color:var(--LookAndFeel);margin-top: 25px;">
                    <i class="fa fa-chevron-circle-right me-2"></i> <strong>Options d'alerte</strong>
                    <hr style="margin-bottom: 5px;margin-top: 10px;"/>
                </div>
                <div class="col-sm-4">
                    <fieldset>
                        <select name="alertOperation" id="alertOperation" class="chosen-select px-4">
                            <option value="0" selected>--opérations--</option>
                            <?php foreach ($this->Operations as $key=>$value){ ?>
                                <option value="<?=$value->nat_ident?>" <?=($value->nat_ident==$this->ImmobiliersSearchForm->getOperation()) ? 'selected' : ''?>><?=$value->nat_libelle?></option>
                            <?php } ?>
                        </select>
                    </fieldset>
                </div>
                <div class="col-sm-4">
                    <fieldset>
                        <select name="alertImmobilier" id="alertImmobilier" class="chosen-select px-4">
                            <option value="0" selected>--immobiliers--</option>
                            <?php foreach ($this->Immobiliers as $key=>$value){ ?>
                                <option value="<?=$value->typ_ident?>" <?=($value->typ_ident==$this->ImmobiliersSearchForm->getImmobilier()) ? 'selected' : ''?>><?=$value->typ_libelle?></option>
                            <?php } ?>
                        </select>
                    </fieldset>
                </div>
                <div class="col-sm-4">
                    <fieldset>
                        <select name="alertRegion" id="alertRegion" class="chosen-select px-4">
                            <option value="0">--Régions--</option>
                            <?php foreach ($this->Regions as $key=>$value){ ?>
                                <option value="<?=$value->reg_ident?>" <?=($value->reg_ident==$this->ImmobiliersSearchForm->getRegion()) ? 'selected' : ''?>><?=$value->reg_libelle?></option>
                            <?php } ?>
                        </select>
                    </fieldset>
                </div>
                <div class="col-sm-4">
                    <fieldset>
                        <select name="alertVille" id="alertVille" class="chosen-select px-4">
                            <option value="0" selected>--Villes--</option>
                        </select>
                    </fieldset>
                </div>
                <div class="col-sm-4">
                    <fieldset>
                        <select name="alertQuartier" id="alertQuartier" class="chosen-select px-4">
                            <option value="0" selected>--Quartiers--</option>
                        </select>
                    </fieldset>
                </div>
                <div class="col-sm-4">
                    <fieldset>
                        <button type="submit" class="btn btn-primary btn-outline-primary" style="width: 100%;text-align: center;">
                            <img src="<?=$app->getImage('notify-but.png')?>" alt="" style="width: 20px; height: 20px;display: inline-block;">
                            M'avertir
                        </button>
                    </fieldset>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>