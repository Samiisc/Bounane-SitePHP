<?php $properties = $this->Filtre[$value->typ_libelle]; ?>

<div class="divSep" style="margin-bottom: 10px;">
    <fieldset>
        <legend>Expire avant le</legend>
        <div class="form-check">
            <input type="date" name="expiration" id="expiration" class="form-control" value="<?=!is_null($this->ImmobiliersFiltreChambres->getExpiration()) ? $this->ImmobiliersFiltreChambres->getExpiration() : '' ?>"/>
        </div>
    </fieldset>
</div>
<div class="divSep">
    <fieldset>
        <legend>Disponibilité</legend>
        <div class="form-check" style="line-height: 15px;">
            <input type="radio" name="disponibilite" id="disponibilite" value="0" <?=$this->ImmobiliersFiltreChambres->getDisponibilite()==0 ? 'checked' : '' ?> style="float: left;margin-right: 5px;"/>
            <label class="form-label" for="disponibilite" style="border: none;"> Immédiate</label>
        </div>
        <div class="form-check" style="line-height: 15px;">
            <input type="radio" name="disponibilite" id="disponibilite" value="1" <?=$this->ImmobiliersFiltreChambres->getDisponibilite()==1 ? 'checked' : '' ?> style="float: left;margin-right: 5px;"/>
            <label class="form-label" for="disponibilite" style="border: none;">Dans 1 mois</label>
        </div>
    </fieldset>
</div>
<div class="divSep">
    <fieldset>
        <legend>Chambre</legend>
        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 form-check">
                <label class="form-check-label" for="meuble">Meublés</label>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                <label class="switch">
                    <input type="checkbox" value="1" name="meuble" id="meuble"  <?=$this->ImmobiliersFiltreChambres->getMeuble()==1 ? 'checked' : '' ?>>
                    <span class="slider"></span>
                </label>
            </div>
            
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="height: 5px;line-height: 5px;">&nbsp;</div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 form-check">
                <label class="form-check-label" for="balcon">Avec balcon</label>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                <label class="switch">
                    <input type="checkbox" value="1" name="balcon" id="balcon"  <?=$this->ImmobiliersFiltreChambres->getBalcon()==1 ? 'checked' : '' ?>>
                    <span class="slider"></span>
                </label>
            </div> 
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="height: 5px;line-height: 5px;">&nbsp;</div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 form-check">
                <label class="form-label" for="niveauEtage"> Etage(s)</label>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                <input type="number" name="niveauEtage" id="niveauEtage" min="0" max="99" value="<?=$this->ImmobiliersFiltreChambres->getNiveauEtage()?>" style="float: left;margin-right: 5px;"/>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="height: 5px;line-height: 5px;">&nbsp;</div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 form-check">
                <label class="form-label" for="nombrePersonnes">Occupant(s)</label>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                <input type="number" name="nombrePersonnes" id="nombrePersonnes" min="0" max="99" value="<?=$this->ImmobiliersFiltreChambres->getNombrePersonnes()?>" style="float: left;margin-right: 5px;"/>
            </div>
        </div>
    </fieldset>   
</div>

<div class="divSep">
    <fieldset>
        <legend>Dimensions</legend>
        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 form-check">
                <label class="form-label" for="longueur">Longeur(m)</label> 
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                <input type="number" name="longueur" id="longueur" min="0" max="99" value="<?=$this->ImmobiliersFiltreChambres->getLongueur()?>" style="float: left;margin-right: 5px;"/>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="height: 5px;line-height: 5px;">&nbsp;</div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 form-check">
                <label class="form-label" for="largeur">Largeur(m)</label>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                <input type="number" name="largeur" id="largeur" min="0" max="99" value="<?=$this->ImmobiliersFiltreChambres->getLargeur()?>" style="float: left;margin-right: 5px;"/>
            </div>
        </div>
    </fieldset>
</div>

<div class="divSep">
    <fieldset>
        <legend>Autres</legend>
        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 form-check">
                <label class="form-check-label" for="doucheInterne">Douches</label> 
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                <label class="switch">
                    <input type="checkbox" value="1" name="doucheInterne" id="doucheInterne"  <?=$this->ImmobiliersFiltreChambres->getDoucheInterne()==1 ? 'checked' : '' ?>/>
                    <span class="slider"></span>
                </label>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="height: 5px;line-height: 5px;">&nbsp;</div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 form-check">
                <label class="form-check-label" for="toiletteInterne">Toilettes</label> 
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                <label class="switch">
                    <input type="checkbox" value="1" name="toiletteInterne" id="toiletteInterne"  <?=$this->ImmobiliersFiltreChambres->getToiletteInterne()==1 ? 'checked' : '' ?>/>
                    <span class="slider"></span>
                </label>
            </div>
        </div>
    </fieldset>
</div>










