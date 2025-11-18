<div class="divSep" style="margin-bottom: 10px;">
    <fieldset>
        <legend>Expire avant le</legend>
        <div class="form-check">
            <input type="date" name="expiration" id="expiration" class="form-control" value="<?=!is_null($this->ImmobiliersFiltreBureaux->getExpiration()) ? $this->ImmobiliersFiltreBureaux->getExpiration() : '' ?>"/>
        </div>
    </fieldset>
</div>
<div class="divSep">
    <fieldset>
        <legend>Disponibilité</legend>
        <div class="form-check" style="line-height: 15px;">
            <input type="radio" name="disponibilite" id="disponibilite" value="0" <?=$this->ImmobiliersFiltreBureaux->getDisponibilite()==0 ? 'checked' : '' ?> style="float: left;margin-right: 5px;"/>
            <label class="form-label" for="disponibilite" style="border: none;"> Immédiate</label>
        </div>
        <div class="form-check" style="line-height: 15px;">
            <input type="radio" name="disponibilite" id="disponibilite" value="1" <?=$this->ImmobiliersFiltreBureaux->getDisponibilite()==1 ? 'checked' : '' ?> style="float: left;margin-right: 5px;"/>
            <label class="form-label" for="disponibilite" style="border: none;">Dans 1 mois</label>
        </div>
    </fieldset>
</div>
<div class="divSep">
    <fieldset>
        <legend>Caractéristiques</legend>
        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 form-check">
                <label class="form-label" for="superficie">Superfucie</label>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                <input type="number" name="superficie" id="superficie" value="<?=$this->ImmobiliersFiltreBureaux->getSuperficie()?>" style="float: left;margin-right: 5px;max-width: 60px;"/> m<sup>2</sup>
            </div> 
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="height: 5px;line-height: 5px;">&nbsp;</div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 form-check">
                <label class="form-label" for="nombrePieces">Pièce(s)</label>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                <input type="number" name="nombrePieces" id="nombrePieces" min="1" max="99" value="<?=$this->ImmobiliersFiltreBureaux->getNombrePieces()?>" style="float: left;margin-right: 5px;"/>
            </div> 
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="height: 5px;line-height: 5px;">&nbsp;</div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 form-check">
                <label class="form-label" for="nombreSalles">Etage(s)</label>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                <input type="number" name="niveauEtage" id="niveauEtage" min="0" max="99" value="<?=$this->ImmobiliersFiltreBureaux->getNiveauEtage()?>" style="float: left;margin-right: 5px;"/>
            </div> 
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="height: 5px;line-height: 5px;">&nbsp;</div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 form-check">
                <label class="form-label" for="nombreToilettes">Toilette(s)</label>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                <input type="number" name="nombreToilettes" id="nombreToilettes" min="1" max="99" value="<?=$this->ImmobiliersFiltreBureaux->getNombreToilettes()?>" style="float: left;margin-right: 5px;"/>
            </div> 
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="height: 5px;line-height: 5px;">&nbsp;</div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 form-check">
                <label class="form-label" for="nombreCuisines">Cuisine(s)</label>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                <input type="number" name="nombreCuisines" id="nombreCuisines" min="0" max="99" value="<?=$this->ImmobiliersFiltreBureaux->getNombreCuisines()?>" style="float: left;margin-right: 5px;"/>
            </div> 
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="height: 5px;line-height: 5px;">&nbsp;</div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 form-check">
                <label class="form-label" for="sallesReunion">Salles de réunions</label>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                <input type="number" name="sallesReunion" id="sallesReunion" min="0" max="99" value="<?=$this->ImmobiliersFiltreBureaux->getSallesReunion()?>" style="float: left;margin-right: 5px;"/>
            </div> 
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="height: 5px;line-height: 5px;">&nbsp;</div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 form-check">
                <label class="form-label" for="sallesConference">Salles de conférence</label>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                <input type="number" name="sallesConference" id="sallesConference" min="0" max="99" value="<?=$this->ImmobiliersFiltreBureaux->getSallesConference()?>" style="float: left;margin-right: 5px;"/>
            </div> 
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="height: 5px;line-height: 5px;">&nbsp;</div>            
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 form-check">
                <label class="form-check-label" for="customisable">Modulable</label>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                <label class="switch">
                    <input type="checkbox" value="1" name="customisable" id="customisable"  <?=$this->ImmobiliersFiltreBureaux->getCustomisable()==1 ? 'checked' : '' ?>>
                    <span class="slider"></span>
                </label>
            </div>            
        </div>
    </fieldset>   
</div>













