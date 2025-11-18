<form id="spoiler_id" name="ImmobiliersSearchForm"  method="post" action="<?=$app->getLink('immobiliers','resultas-recherches')?>">
    <input type="hidden" name="formName" value="ImmobiliersSearchForm"/>
    <div class="bg-light-form shadow" style="padding: 30px;border-radius: 5;">
        <div class="row align-items-center">
            <div class="col-md-12">
                <div class="row">
                    <div class="col-md-2">
                        <div class="mb-2 mb-md-0">
                            <select name="operation" id="operation" class="form-select px-4">
                                <option value="" selected>--opérations--</option>
                                <?php foreach ($this->Operations as $key=>$value){ ?>
                                    <option value="<?=$value->nat_ident?>" <?=($value->nat_ident==$this->ImmobiliersSearchForm->getOperation()) ? 'selected' : ''?>><?=$value->nat_libelle?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3 mb-md-0">
                            <select name="immobilier" id="immobilier" class="form-select px-4">
                                <option value="" selected>--immobiliers--</option>
                                <?php foreach ($this->Immobiliers as $key=>$value){ ?>
                                    <option value="<?=$value->typ_ident?>" <?=($value->typ_ident==$this->ImmobiliersSearchForm->getImmobilier()) ? 'selected' : ''?>><?=$value->typ_libelle?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3 mb-md-0">
                            <input type="hidden" name="idRegion" id="idRegion" value="<?=empty($this->ImmobiliersSearchForm->getRegion()) ? 0 : $this->ImmobiliersSearchForm->getRegion()?>"/>
                            <select name="region" id="region" class="form-select px-4">
                                <option value="">--Régions--</option>
                                <?php foreach ($this->Regions as $key=>$value){ ?>
                                    <option value="<?=$value->reg_ident?>" <?=($value->reg_ident==$this->ImmobiliersSearchForm->getRegion()) ? 'selected' : ''?>><?=$value->reg_libelle?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-2 mb-md-0">
                            <input type="hidden" name="idVille" id="idVille" value="<?=empty($this->ImmobiliersSearchForm->getVille()) ? 0 : $this->ImmobiliersSearchForm->getVille()?>"/>
                            <select name="ville" id="ville" class="form-select px-4">
                                <option value="" selected>--Villes--</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-2 mb-md-0">
                            <input type="hidden" name="idQuartier" id="idQuartier" value="<?=empty($this->ImmobiliersSearchForm->getQuartier()) ? 0 : $this->ImmobiliersSearchForm->getQuartier()?>"/>
                            <select name="quartier" id="quartier" class="form-select">
                                <option value="" selected>--Quartiers--</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-12" style="margin-top: 10px;">
                <div class="row align-items-end">
                    <div class="col-md-10">
                        <div class="mb-10 mb-md-0">
                            <div class="price-slider">
                                <span>
                                    <input type="number" value="<?=$this->ImmobiliersSearchForm->getMntMin()?>" min="0" max="1000000" name="mntMin" style="float: left;min-width: 100px;"/>  Montants
                                    <input type="number" value="<?=$this->ImmobiliersSearchForm->getMntMax()?>" min="0" max="2000000" name="mntMax" style="float: right;min-width: 100px"/>
                                </span>
                                <input value="<?=$this->ImmobiliersSearchForm->getMntMin()?>" min="0" max="1000000" step="5000" type="range"/>
                                <input value="<?=$this->ImmobiliersSearchForm->getMntMax()?>" min="0" max="2000000" step="5000" type="range"/>
                                <svg width="100%" height="24">
                                  <line x1="4" y1="0" x2="1000" y2="0" stroke="#212121" stroke-width="12" stroke-dasharray="1 28"></line>
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-2 mb-md-0">
                            <button id="btn-search" type="submit">
                                <span class="bi bi-search mb-5"></span> Rechercher
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php if(!$app->getRoute()->isViewNameEquals('resultas-recherches')){?>
        <div class="row align-items-center">
            <div class="col-md-12">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <div class="mb-12 mb-md-0" style="display: flex;justify-content: center;">
                            <div class="" id="hide_show" style="background-image: url(<?=$app->getImage('hide_show.png')?>);">
                                <a onclick="document.getElementById('spoiler_id').style.display='none'; document.getElementById('show_id').style.display='';" class="text">
                                    <h1 style="">Cacher <span class="fa fa-eye-slash"></span></h1> 
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>
</form> 

<div class="row align-items-center">
    <div class="col-md-12">
        <div class="row align-items-center">
            <div class="col-md-12">
                <div class="mb-12 mb-md-0"  style="display: flex;justify-content: center;">
                    <a id="show_id" onclick="document.getElementById('spoiler_id').style.display=''; document.getElementById('show_id').style.display='none';" class="text" style="display:none;">
                        <div id="hide_show" style="background-image: url(<?=$app->getImage('hide_show.png')?>);"  >
                            <h1>Recherches <span class="bi bi-search"></span></h1>  
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>