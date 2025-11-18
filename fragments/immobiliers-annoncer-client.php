<div class="row" style="background: #fff;border: 1px dotted var(--LookAndFeel);padding-top: 10px;">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                <fieldset>
                    <legend>Titre de l'annonce</legend>
                    <div class="mb-3">
                        <input type="text" name="ann_libelle" class="form-control" id="ann_libelle" placeholder="Libellé de votre annonce" value="<?=!empty($this->annonceForm->getAnn_libelle()) ? $this->annonceForm->getAnn_libelle() : ''?>" required>
                    </div>
                </fieldset>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                <fieldset>
                    <legend>Type de bien (nom court)</legend>
                    <div class="mb-3">
                        <?php if($this->typeBien=='autres') { ?>
                            <input type="text" name="cli_libelle" class="form-control" id="cli_libelle" maxlength="20" placeholder="Saisir le type de bien" value="" required="true"/>
                        <?php } else { ?>    
                            <?php foreach ($this->typeImmobiliers as $key=>$val) { ?>
                                <?php if(ucfirst($val->typ_libelle)== ucfirst($this->typeBien)){ ?>
                                    <input type="text" name="cli_libelle" class="form-control" id="cli_libelle" maxlength="20" placeholder="Saisir le type de bien" value="<?=ucfirst($this->typeBien)?>" readonly="true"/>
                                <?php break;
                                } ?>
                            <?php } ?>
                        <?php } ?>
                    </div>
                </fieldset>
            </div>
        </div>
    </div>
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="row">
            <div class="col-lg-3 col-md-3 col-sm-4 col-xs-12" style="padding-top: 10px;">
                <fieldset>
                    <legend>Nature annonce</legend>
                    <?php if($this->typeAnn=='location'){ ?>
                    <div class="form-check mb-2" style="line-height: 1.6rem;">
                        <input class="form-check-input" type="radio" name="ann_nature" id="natureLocation" value="1" checked />
                        <label class="form-check-label" for="natureLocation" style="border:none;"> Location </label>
                    </div>
                    <?php } if($this->typeAnn=='achat'){ ?>
                    <div class="form-check mb-2" style="line-height: 1.6rem;">
                        <input class="form-check-input" type="radio" name="ann_nature" id="natureAchat" value="3" checked />
                        <label class="form-check-label" for="natureAchat" style="border:none;"> Achat </label>
                    </div>
                    <?php } ?>
                </fieldset>
            </div>
            <div class="col-lg-9 col-md-9 col-sm-8 col-xs-12" style="padding-top: 10px;">
                <fieldset>
                    <legend>Localisation</legend>
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="height: 2.3rem;line-height: 1.6rem;">
                            <select name="ann_region" id="region" class="chosen-select px-4 mb-2" style="background: #fff;width: 100%;" requiered="true">
                                <option value="0">--Régions--</option>
                                <?php foreach ($this->Regions as $key=>$value){ ?>
                                    <option value="<?=$value->reg_ident?>" <?=($value->reg_ident==$this->annonceForm->getAnn_region()) ? 'selected' : ''?>><?=$value->reg_libelle?></option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12" style="height: 2.3rem;line-height: 1.6rem;">
                            <select name="ann_ville" id="ville" class="chosen-select px-4 mb-2" style="background: #fff;width: 100%;" onchange="document.getElementById('nouvelle_ville').value='';">
                                <option value="0" selected>--Villes--</option>
                            </select>
                        </div>
                        <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12" style="height: 2.3rem;line-height: 1.6rem;">
                            <input type="text" name="ann_nouvelle_ville" id="nouvelle_ville" class="col form-control" value="<?=$this->annonceForm->getAnn_nouvelle_ville()?>" placeholder="Nouvelle villle" style="height: 30px;width: 100%;" onchange="document.getElementById('ville').selectedIndex = 0;document.getElementById('quartier').selectedIndex = 0;">
                        </div>


                        <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12" style="height: 2.3rem;line-height: 1.6rem;">
                            <select name="ann_quartier" id="quartier" class="chosen-select px-4 mb-2" style="background: #fff;width: 100%;" onchange="document.getElementById('nouveau_quartier').value='';">
                                <option value="0" selected>--Quartiers--</option>
                            </select>
                        </div>
                        <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12" style="height: 2.3rem;line-height: 1.6rem;">
                            <input type="text" name="ann_nouveau_quartier" id="nouveau_quartier" class="col-6 form-control" value="<?=$this->annonceForm->getAnn_nouveau_quartier()?>" placeholder="Nouveau quartier" style="height: 30px;" onchange="document.getElementById('quartier').selectedIndex = 0;">
                        </div>
                    </div>
                </fieldset>
            </div>
        </div>
    </div>
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" style="padding-top: 10px;">
                <fieldset>
                    <legend>Informations financières</legend>
                    <div class="mb-0 row">
                        <label for="ann_montant_min" class="col-sm-7 col-form-label">Budjet minimum</label>
                        <div class="col-sm-5">
                            <input type="number" name="ann_montant_min" id="ann_montant_min" class="form-control"  value="<?=$this->annonceForm->getAnn_montant_min()?>" aria-describedby="Montnt minimum" style="height: 30px;width: 100%;margin-bottom: 0px;">
                        </div>
                    </div>
                    <div class="mb-0 row">
                        <label for="ann_montant_max" class="col-sm-7 col-form-label">Budjet maximum</label>
                        <div class="col-sm-5">
                            <input type="number" name="ann_montant_max" id="ann_montant_max" class="form-control"  value="<?=$this->annonceForm->getAnn_montant_max()?>" required aria-describedby="Montnt maximum" style="height: 30px;width: 100%;margin-bottom: 0px;">
                        </div>
                    </div>
                </fieldset>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6col-xs-12" style="padding-top: 10px;">
                <fieldset>
                    <legend>Numéros de contact</legend>
                    <div class="mb-0 row">
                        <label for="ann_numero1" class="col-lg-5 col-md-5 col-sm-5 col-xs-5 col-form-label">N° Téléphone 1</label>
                        <div class="col-lg-7 col-md-7 col-sm-7 col-xs-7">
                            <input type="tel" name="ann_numero1" id="ann_numero1" class="form-control"  value="<?=$this->annonceForm->getAnn_numero1()?>" required aria-describedby="Téléphone 1" style="height: 30px;width: 100%;margin-bottom: 0px;">
                        </div>
                    </div>
                    <div class="mb-0 row">
                        <label for="ann_numero2" class="col-lg-5 col-md-5 col-sm-5 col-xs-5 col-form-label">N° Téléphone 2</label>
                        <div class="col-lg-7 col-md-7 col-sm-7 col-xs-7">
                            <input type="tel" name="ann_numero2" id="ann_numero2" class="form-control"  value="<?=$this->annonceForm->getAnn_numero2()?>" required aria-describedby="Téléphone 2" style="height: 30px;width: 100%;margin-bottom: 0px;">
                        </div>
                    </div>
                </fieldset>
            </div>
        </div>
    </div>
</div>
