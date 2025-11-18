<div class="divSep" style="margin-bottom: 10px;">
    <fieldset>
        <legend>Expire avant le</legend>
        <div class="form-check">
            <input type="date" name="expiration" id="expiration" class="form-control" value="<?=!is_null($this->ImmobiliersFiltreVillas->getExpiration()) ? $this->ImmobiliersFiltreVillas->getExpiration() : '' ?>"/>
        </div>
    </fieldset>
</div>
<div class="divSep">
    <fieldset>
        <legend>Disponibilité</legend>
        <div class="form-check" style="line-height: 15px;">
            <input type="radio" name="disponibilite" id="disponibilite" value="0" <?=$this->ImmobiliersFiltreVillas->getDisponibilite()==0 ? 'checked' : '' ?> style="float: left;margin-right: 5px;"/>
            <label class="form-label" for="disponibilite" style="border: none;"> Immédiate</label>
        </div>
        <div class="form-check" style="line-height: 15px;">
            <input type="radio" name="disponibilite" id="disponibilite" value="1" <?=$this->ImmobiliersFiltreVillas->getDisponibilite()==1 ? 'checked' : '' ?> style="float: left;margin-right: 5px;"/>
            <label class="form-label" for="disponibilite" style="border: none;">Dans 1 mois</label>
        </div>
    </fieldset>
</div>
<div class="divSep">
    <fieldset>
        <legend>Type</legend>
        <div class="form-check" style="line-height: 15px;">
            <input type="radio" name="typevillas" id="typevillas" value="immeuble" <?=$this->ImmobiliersFiltreVillas->getTypevillas()=='immeuble' ? 'checked' : '' ?> style="float: left;margin-right: 5px;"/>
            <label class="form-label" for="typevillas" style="border: none;"> Immeuble</label>
        </div>
        <div class="form-check" style="line-height: 15px;">
            <input type="radio" name="typevillas" id="typevillas" value="maison" <?=$this->ImmobiliersFiltreVillas->getTypevillas()=='maison' ? 'checked' : '' ?> style="float: left;margin-right: 5px;"/>
            <label class="form-label" for="typevillas" style="border: none;">Maison</label>
        </div>
    </fieldset>
</div>
<div class="divSep">
    <fieldset>
        <legend>Caractéristiques</legend>
        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 form-check">
                <label class="form-label" for="dimensions">Dimensions</label>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                <input type="number" name="dimensions" id="dimensions" value="<?=$this->ImmobiliersFiltreVillas->getDimensions()?>" style="float: left;margin-right: 5px;max-width: 60px;"/> m<sup>2</sup>
            </div> 
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="height: 5px;line-height: 5px;">&nbsp;</div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 form-check">
                <label class="form-label" for="nombreChambres">Chambres</label>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                <input type="number" name="nombreChambres" id="nombreChambres" min="1" max="99" value="<?=$this->ImmobiliersFiltreVillas->getNombreChambres()?>" style="float: left;margin-right: 5px;"/>
            </div> 
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="height: 5px;line-height: 5px;">&nbsp;</div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 form-check">
                <label class="form-label" for="nombreSalles">Salles</label>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                <input type="number" name="nombreSalles" id="nombreSalles" min="1" max="99" value="<?=$this->ImmobiliersFiltreVillas->getNombreSalles()?>" style="float: left;margin-right: 5px;"/>
            </div> 
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="height: 5px;line-height: 5px;">&nbsp;</div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 form-check">
                <label class="form-label" for="nombreCuisines">Cuisines</label>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                <input type="number" name="nombreCuisines" id="nombreCuisines" min="1" max="99" value="<?=$this->ImmobiliersFiltreVillas->getNombreCuisines()?>" style="float: left;margin-right: 5px;"/>
            </div> 
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="height: 5px;line-height: 5px;">&nbsp;</div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 form-check">
                <label class="form-label" for="nombreGarages">Garage(s)</label>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                <input type="number" name="nombreGarages" id="nombreGarages" min="0" max="99" value="<?=$this->ImmobiliersFiltreVillas->getNombreGarages()?>" style="float: left;margin-right: 5px;"/>
            </div> 
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="height: 5px;line-height: 5px;">&nbsp;</div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 form-check">
                <label class="form-label" for="nombreMagasins">Magasin(s)</label>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                <input type="number" name="nombreMagasins" id="nombreMagasins" min="0" max="99" value="<?=$this->ImmobiliersFiltreVillas->getNombreMagasins()?>" style="float: left;margin-right: 5px;"/>
            </div> 
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="height: 5px;line-height: 5px;">&nbsp;</div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 form-check">
                <label class="form-label" for="nombreToilettes">Toilettes</label>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                <input type="number" name="nombreToilettes" id="nombreToilettes" min="1" max="99" value="<?=$this->ImmobiliersFiltreVillas->getNombreToilettes()?>" style="float: left;margin-right: 5px;"/>
            </div> 
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="height: 5px;line-height: 5px;">&nbsp;</div>            
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 form-check">
                <label class="form-check-label" for="espaceVert">Espace vert</label>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                <label class="switch">
                    <input type="checkbox" value="1" name="espaceVert" id="espaceVert"  <?=$this->ImmobiliersFiltreVillas->getEspaceVert()==1 ? 'checked' : '' ?>>
                    <span class="slider"></span>
                </label>
            </div>            
        </div>
    </fieldset>   
</div>













