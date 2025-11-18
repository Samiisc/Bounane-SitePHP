<div class="divSep" style="margin-bottom: 10px;">
    <fieldset>
        <legend>Expire avant le</legend>
        <div class="form-check">
            <input type="date" name="expiration" id="expiration" class="form-control" value="<?=!is_null($this->ImmobiliersFiltreTerrains->getExpiration()) ? $this->ImmobiliersFiltreTerrains->getExpiration() : '' ?>"/>
        </div>
    </fieldset>
</div>
<div class="divSep">
    <fieldset>
        <legend>Type de terrain</legend>
        <div class="form-check" style="line-height: 15px;">
            <input type="radio" name="nature" id="nu" value="nu" <?=$this->ImmobiliersFiltreTerrains->getNature()=='nu' ? 'checked' : '' ?> style="float: left;margin-right: 5px;"/>
            <label class="form-label" for="nature" style="border: none;"> Nu</label>
        </div>
        <div class="form-check" style="line-height: 15px;">
            <input type="radio" name="nature" id="champ" value="champ" <?=$this->ImmobiliersFiltreTerrains->getNature()=='champ' ? 'checked' : '' ?> style="float: left;margin-right: 5px;"/>
            <label class="form-label" for="nature" style="border: none;">Champ</label>
        </div>
        <div class="form-check" style="line-height: 15px;">
            <input type="radio" name="nature" id="verger" value="verger" <?=$this->ImmobiliersFiltreTerrains->getNature()=='verger' ? 'checked' : '' ?> style="float: left;margin-right: 5px;"/>
            <label class="form-label" for="nature" style="border: none;">Verger</label>
        </div>
    </fieldset>
</div>
<div class="divSep">
    <fieldset>
        <legend>Type de propriété</legend>
        <div class="form-check" style="line-height: 15px;">
            <input type="radio" name="typePropriete" id="bail" value="bail" <?=$this->ImmobiliersFiltreTerrains->getTypePropriete()=='bail' ? 'checked' : '' ?> style="float: left;margin-right: 5px;"/>
            <label class="form-label" for="typePropriete" style="border: none;">Bail</label>
        </div>
        <div class="form-check" style="line-height: 15px;">
            <input type="radio" name="typePropriete" id="titre" value="titre" <?=$this->ImmobiliersFiltreTerrains->getTypePropriete()=='titre' ? 'checked' : '' ?> style="float: left;margin-right: 5px;"/>
            <label class="form-label" for="typePropriete" style="border: none;">Titre foncier</label>
        </div>
    </fieldset>
</div>
<div class="divSep">
    <fieldset>
        <legend>Caractéristiques</legend>
        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 form-check">
                <label class="form-label" for="dimensions">Superficie</label>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                <input type="number" name="dimensions" id="dimensions" value="<?=$this->ImmobiliersFiltreTerrains->getSuperficie()?>" style="float: left;margin-right: 5px;max-width: 60px;"/> m<sup>2</sup>
            </div> 
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 form-check">
                <label class="form-check-label" for="lottis">Lottis</label>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                <label class="switch">
                    <input type="checkbox" value="0" name="lottis" id="lottis"  <?=$this->ImmobiliersFiltreTerrains->getLottis()==1 ? 'checked' : '' ?>>
                    <span class="slider"></span>
                </label>
            </div>            
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 form-check">
                <label class="form-check-label" for="valeurs">Valorisé</label>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                <label class="switch">
                    <input type="checkbox" value="0" name="valeurs" id="valeurs"  <?=$this->ImmobiliersFiltreTerrains->getValeurs()==1 ? 'checked' : '' ?>>
                    <span class="slider"></span>
                </label>
            </div>            
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 form-check">
                <label class="form-check-label" for="routeProche">Proche d'une route</label><br/>
                <label class="switch">
                    <input type="checkbox" value="0" name="routeProche" id="routeProche"  <?=$this->ImmobiliersFiltreTerrains->getRouteProche()==1 ? 'checked' : '' ?>>
                    <span class="slider"></span>
                </label>
            </div>           
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 form-check">
                <label class="form-check-label" for="institutionProche">Proche d'une institution</label><br/>
                <label class="switch">
                    <input type="checkbox" value="0" name="institutionProche" id="institutionProche"  <?=$this->ImmobiliersFiltreTerrains->getInstitutionProche()==1 ? 'checked' : '' ?>>
                    <span class="slider"></span>
                </label>
            </div>           
        </div>
    </fieldset>   
</div>













