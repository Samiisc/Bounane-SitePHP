<?php $properties = $this->Filtre[$value->typ_libelle]; ?>

<div class="divSep" style="margin-bottom: 10px;">
    <fieldset>
        <legend>Expire avant le</legend>
        <div class="row">
            <div class="form-check col-12">
                <input type="date" name="expiration" id="expiration" class="form-control" value="<?=!is_null($this->ImmobiliersFiltreAppartements->getExpiration()) ? $this->ImmobiliersFiltreAppartements->getExpiration() : '' ?>"/>
            </div>
        </div>
    </fieldset>
</div>

<div class="divSep">
    <fieldset>
        <legend>Disponibilité</legend>
        <div class="row">
            <div class="form-check col-12" style="line-height: 15px;">
                <input type="radio" name="disponibilite" id="disponibilite" value="0" <?=$this->ImmobiliersFiltreAppartements->getDisponibilite()==0 ? 'checked' : '' ?> style="float: left;margin-right: 5px;"/>
                <label class="form-label" for="disponibilite" style="border: none;"> Immédiate</label>
            </div>
            <div class="form-check col-12" style="line-height: 15px;">
                <input type="radio" name="disponibilite" id="disponibilite" value="1" <?=$this->ImmobiliersFiltreAppartements->getDisponibilite()==1 ? 'checked' : '' ?> style="float: left;margin-right: 5px;"/>
                <label class="form-label" for="disponibilite" style="border: none;">Dans 1 mois</label>
            </div>
        </div>
    </fieldset>
</div>

<div class="divSep">
    <fieldset>
        <legend>Appartement</legend>
        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 form-check">
                <label class="form-check-label" for="meuble">Meublés</label>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                <label class="switch">
                    <input type="checkbox" value="1" name="meuble" id="meuble"  <?=$this->ImmobiliersFiltreAppartements->getMeuble()==1 ? 'checked' : '' ?>>
                    <span class="slider"></span>
                </label>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="height: 5px;line-height: 5px;">&nbsp;</div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 form-check">
                <label class="form-check-label" for="espaceFamilial">Espace familial</label>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                <label class="switch">
                    <input type="checkbox" value="1" name="espaceFamilial" id="espaceFamilial"  <?=$this->ImmobiliersFiltreAppartements->getEspaceFamilial()==1 ? 'checked' : '' ?>>
                    <span class="slider"></span>
                </label>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="height: 5px;line-height: 5px;">&nbsp;</div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 form-check">
                <label class="form-label" for="niveauEtage"> Etage(s)</label>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                <input type="number" name="niveauEtage" id="niveauEtage" min="0" max="99" value="<?=$this->ImmobiliersFiltreAppartements->getNiveauEtage()?>" style="float: left;margin-right: 5px;"/>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="height: 5px;line-height: 5px;">&nbsp;</div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 form-check">
                <label class="form-label" for="nombreChambres">Chambre(s)</label>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                <input type="number" name="nombreChambres" id="nombreChambres" min="0" max="99" value="<?=$this->ImmobiliersFiltreAppartements->getNombreChambres()?>" style="float: left;margin-right: 5px;"/>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="height: 5px;line-height: 5px;">&nbsp;</div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 form-check">
                <label class="form-label" for="nombreSalons">Salon(s)</label>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                <input type="number" name="nombreSalons" id="nombreSalons" min="0" max="99" value="<?=$this->ImmobiliersFiltreAppartements->getNombreSalons()?>" style="float: left;margin-right: 5px;"/>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="height: 5px;line-height: 5px;">&nbsp;</div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 form-check">
                <label class="form-label" for="nombrePersonnes">Occupant(s)</label>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                <input type="number" name="nombrePersonnes" id="nombrePersonnes" min="0" max="99" value="<?=$this->ImmobiliersFiltreAppartements->getNombrePersonnes()?>" style="float: left;margin-right: 5px;"/>
            </div>
        </div>
    </fieldset>   
</div>

<div class="divSep">
    <fieldset>
        <legend>Cuisines</legend>
        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 form-check">
                <label class="form-label" for="nombreCuisines">Nombre</label>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 ">
                <input type="number" name="nombreCuisines" id="nombreCuisines" min="0" max="99" value="<?=$this->ImmobiliersFiltreAppartements->getNombreCuisines()?>" style="float: left;margin-right: 5px;"/>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="height: 5px;line-height: 5px;">&nbsp;</div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 form-check">
                <label class="form-check-label" for="cuisineEquipee">Equipée(s)</label>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 ">
                <label class="switch">
                    <input type="checkbox" value="1" name="cuisineEquipee" id="cuisineEquipee"  <?=$this->ImmobiliersFiltreAppartements->getCuisineEquipee()==1 ? 'checked' : '' ?>>
                    <span class="slider"></span>
                </label>
            </div>
        </div>
    </fieldset>
</div>


<div class="divSep">
    <fieldset>
        <legend>Toilettes</legend>
        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 form-check">
                <label class="form-label" for="nombreToilettesInternes">Internes</label>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 ">
                <input type="number" name="nombreToilettesInternes" id="nombreToilettesInternes" min="0" max="99" value="<?=$this->ImmobiliersFiltreAppartements->getNombreToilettesInternes()?>" style="float: left;margin-right: 5px;"/>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="height: 5px;line-height: 5px;">&nbsp;</div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 form-check">
                <label class="form-label" for="nombreToilettesPubliques">Publique(s)</label>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                <input type="number" name="nombreToilettesPubliques" id="nombreToilettesPubliques" min="0" max="99" value="<?=$this->ImmobiliersFiltreAppartements->getNombreToilettesPubliques()?>" style="float: left;margin-right: 5px;"/>
            </div>
        </div>
    </fieldset>
</div>












