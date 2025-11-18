<div class="divSep" style="margin-bottom: 10px;">
    <fieldset>
        <legend>Expire avant le</legend>
        <div class="form-check">
            <input type="date" name="expiration" id="expiration" class="form-control" value="<?=!is_null($this->ImmobiliersFiltreStudios->getExpiration()) ? $this->ImmobiliersFiltreStudios->getExpiration() : '' ?>"/>
        </div>
    </fieldset>
</div>
<div class="divSep">
    <fieldset>
        <legend>Disponibilité</legend>
        <div class="form-check" style="line-height: 15px;">
            <input type="radio" name="disponibilite" id="disponibilite" value="0" <?=$this->ImmobiliersFiltreStudios->getDisponibilite()==0 ? 'checked' : '' ?> style="float: left;margin-right: 5px;"/>
            <label class="form-label" for="disponibilite" style="border: none;"> Immédiate</label>
        </div>
        <div class="form-check" style="line-height: 15px;">
            <input type="radio" name="disponibilite" id="disponibilite" value="1" <?=$this->ImmobiliersFiltreStudios->getDisponibilite()==1 ? 'checked' : '' ?> style="float: left;margin-right: 5px;"/>
            <label class="form-label" for="disponibilite" style="border: none;">Dans 1 mois</label>
        </div>
    </fieldset>
</div>
<div class="divSep">
    <fieldset>
        <legend>Caractéristiques</legend>
        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 form-check">
                <label class="form-check-label" for="meuble">Meublés</label>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                <label class="switch">
                    <input type="checkbox" value="1" name="meuble" id="meuble"  <?=$this->ImmobiliersFiltreStudios->getMeuble()==1 ? 'checked' : '' ?>>
                    <span class="slider"></span>
                </label>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="height: 5px;line-height: 5px;">&nbsp;</div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 form-check">
                <label class="form-check-label" for="balcon">Avec balcon</label>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                <label class="switch">
                    <input type="checkbox" value="1" name="balcon" id="balcon"  <?=$this->ImmobiliersFiltreStudios->getBalcon()==1 ? 'checked' : '' ?>>
                    <span class="slider"></span>
                </label>
            </div> 
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="height: 5px;line-height: 5px;">&nbsp;</div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 form-check">
                <label class="form-label" for="nombreSalons">Salon(s)</label>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                <input type="number" name="nombreSalons" id="nombreSalons" min="0" max="99" value="<?=$this->ImmobiliersFiltreStudios->getNombreSalons()?>" style="float: left;margin-right: 5px;"/>
            </div>
            
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="height: 5px;line-height: 5px;">&nbsp;</div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 form-check">
                <label class="form-label" for="niveauEtage"> Etage(s)</label>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                <input type="number" name="niveauEtage" id="niveauEtage" min="0" max="99" value="<?=$this->ImmobiliersFiltreStudios->getNiveauEtage()?>" style="float: left;margin-right: 5px;"/>
            </div>
            
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="height: 5px;line-height: 5px;">&nbsp;</div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 form-check">
                <label class="form-label" for="nombreChambres">Chambre(s)</label>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                <input type="number" name="nombreChambres" id="nombreChambres" min="0" max="99" value="<?=$this->ImmobiliersFiltreStudios->getNombreChambres()?>" style="float: left;margin-right: 5px;"/>
            </div> 
            
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="height: 5px;line-height: 5px;">&nbsp;</div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 form-check">
                <label class="form-label" for="nombrePersonnes">Occupant(s)</label>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                <input type="number" name="nombrePersonnes" id="nombrePersonnes" min="0" max="99" value="<?=$this->ImmobiliersFiltreStudios->getNombrePersonnes()?>" style="float: left;margin-right: 5px;"/>
            </div>
            
        </div>
    </fieldset>   
</div>

<div class="divSep">
    <fieldset>
        <legend>Cuisines</legend>
        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 form-check">
                <label class="form-check-label" for="cuisineEquipee">Equipée(s)</label>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                <label class="switch">
                    <input type="checkbox" value="1" name="cuisineEquipee" id="cuisineEquipee"  <?=$this->ImmobiliersFiltreStudios->getCuisineEquipee()==1 ? 'checked' : '' ?>>
                    <span class="slider" style="height: 20px;"></span>
                </label>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="height: 5px;line-height: 5px;">&nbsp;</div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 form-check">
                <label class="form-label" for="nombreCuisines">Nombre</label>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                <input type="number" name="nombreCuisines" id="nombreCuisines" min="0" max="99" value="<?=$this->ImmobiliersFiltreStudios->getNombreCuisines()?>" style="float: left;margin-right: 5px;"/>
            </div>
        </div>
    </fieldset>
</div>

<div class="divSep">
    <fieldset>
        <legend>Autres</legend>
        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 form-check">
                <label class="form-label" for="nombreDouches">Douche(s)</label>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                <input type="number" name="nombreDouches" id="nombreDouches" min="0" max="99" value="<?=$this->ImmobiliersFiltreStudios->getNombreDouches()?>" style="float: left;margin-right: 5px;"/>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="height: 5px;line-height: 5px;">&nbsp;</div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 form-check">
                <label class="form-label" for="nombreToilettes">Toilette(s)</label>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                <input type="number" name="nombreToilettes" id="nombreToilettes" min="0" max="99" value="<?=$this->ImmobiliersFiltreStudios->getNombreToilettes()?>" style="float: left;margin-right: 5px;"/>
            </div>
            
        </div>
    </fieldset>
</div>













