<form method="post" enctype="multipart/form-data">
    <input type="hidden" name="formName" value="ImmobiliersFormTerrains"/>
    <input type="hidden" name="ter_ident" vale="0"/>
    <?php include ($app->includeFile('immobiliers-annoncer-bailleurs')); ?>  
    
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding: 20px;padding-top: 10px;padding-bottom: 10px;border: 1px solid var(--LookAndFeel);border-top:0px;background: #EDF1FF;">
        <div class="row" style="background: #fff;border: 1px dotted var(--LookAndFeel)">
        
            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" style="margin-top: 10px;">
                <div class="row">
                    <label for="ter_nature" class="col-lg-6 col-md-6 col-sm-7 col-xs-12  col-form-label">Terrain</label>
                    <div class="col-lg-6 col-md-6 col-sm-5 col-xs-12">
                        <select class="chosen-select" name="ter_nature" id="ter_nature" style="height: 30px;width: 100%;">
                            <option value="0" <?=$this->ImmobiliersFormTerrains->getTer_nature()==0 ? 'selected' : ''?>>Choisir</option>
                            <?php foreach ($this->natureTer as $key=>$value) { ?>
                                <option value="<?=$value->itn_ident?>" <?=$this->ImmobiliersFormTerrains->getTer_nature()==$value->itn_ident ? 'selected' : ''?>><?=$value->itn_libelle?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <label for="ter_type_propriete" class="col-lg-6 col-md-6 col-sm-7 col-xs-12 col-form-label">Propriété</label>
                    <div class="col-lg-6 col-md-6 col-sm-5 col-xs-12">
                        <select class="chosen-select" name="ter_type_propriete" id="ter_type_propriete" style="height: 30px;width: 100%;">
                            <option value="00" <?=$this->ImmobiliersFormTerrains->getTer_type_propriete()==0 ? 'selected' : ''?>>Choisir</option>
                            <?php foreach ($this->proprieteTer as $key=>$value) { ?>
                                <option value="<?=$value->itp_ident?>" <?=$this->ImmobiliersFormTerrains->getTer_type_propriete()==$value->itp_ident ? 'selected' : ''?>><?=$value->itp_libelle?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <label for="ter_valeurs" class="col-lg-6 col-md-6 col-sm-7 col-xs-12 col-form-label">Valorisation</label>
                    <div class="col-lg-6 col-md-6 col-sm-5 col-xs-12">
                        <select class="chosen-select" name="ter_valeurs" id="ter_valeurs" style="height: 30px;width: 100%;">
                            <option value="0" <?=$this->ImmobiliersFormTerrains->getTer_valeurs()==0 ? 'selected' : ''?>>Choisir</option>
                            <?php foreach ($this->valeurTer as $key=>$value) { ?>
                                <option value="<?=$value->itv_ident?>" <?=$this->ImmobiliersFormTerrains->getTer_valeurs()==$value->itv_ident ? 'selected' : ''?>><?=$value->itv_libelle?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" style="margin-top: 10px;">
                <div class="row">
                    <label for="ter_superficie" class="col-lg-6 col-md-6 col-sm-7 col-xs-12 col-form-label">Superficie (m<sup>2</sup>)</label>
                    <div class="col-lg-6 col-md-6 col-sm-5 col-xs-12">
                        <input type="number" name="ter_superficie" id="ter_superficie" class="form-control"  min="0" value="<?=$this->ImmobiliersFormTerrains->getTer_superficie()?>" aria-describedby="Superficie" style="height: 33px;margin-bottom: 0px;width: 100%;">
                    </div>
                </div>
                <div class="form-check" style="padding-left: 0px;margin-top: 10px;">
                    <label class="form-check-label" for="ter_lottis" style="display:inline-block;">Terrain lotis</label>
                    <label class="switch" style="float: right;">
                        <input type="checkbox" value="1" name="ter_lottis" id="ter_lottis" <?=$this->ImmobiliersFormTerrains->getTer_lottis()==1 ? 'checked' : ''?> aria-describedby="Terrain lotis">
                        <span class="slider"></span>
                    </label>
                </div>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" style="margin-top: 10px;">
                <div class="form-check" style="padding-left: 0px;">
                    <label class="form-check-label" for="ter_route_proche_sign" style="display:inline-block;">proche d'une route</label>
                    <label class="switch" style="float: right;">
                        <input type="checkbox" value="1" name="ter_route_proche_sign" id="ter_route_proche_sign" <?=!empty($this->ImmobiliersFormTerrains->getTer_route_proche()) ? 'checked' : ''?> onclick="terrainCheck('ter_route_proche_sign');">
                        <span class="slider"></span>
                    </label>
                </div>
                <div class="form-check mb-2" style="padding-left: 0px;">
                    <input type="text" name="ter_route_proche" id="ter_route_proche" class="col form-control" value="<?=$this->ImmobiliersFormTerrains->getTer_route_proche()?>" <?=empty($this->ImmobiliersFormTerrains->getTer_route_proche()) ? 'disabled' : ''?> placeholder="Quelle route ?" style="height: 30px;">
                </div>
                <div class="form-check" style="padding-left: 0px;">
                    <label class="form-check-label" for="ter_institution_proche_sign" style="display:inline-block;">proche d'une institution</label>
                    <label class="switch" style="float: right;">
                        <input type="checkbox" value="1" name="ter_institution_proche_sign" id="ter_institution_proche_sign" <?=!empty($this->ImmobiliersFormTerrains->getTer_institution_proche()) ? 'checked' : ''?> onclick="terrainCheck('ter_institution_proche_sign');">
                        <span class="slider"></span>
                    </label>
                </div>
                <div class="form-check mb-2" style="padding-left: 0px;">
                    <input type="text" name="ter_institution_proche" id="ter_institution_proche" class="col form-control" value="<?=$this->ImmobiliersFormTerrains->getTer_institution_proche()?>" <?=empty($this->ImmobiliersFormTerrains->getTer_institution_proche()) ? 'disabled' : ''?> placeholder="Quelle institutions ?" style="height: 30px;">
                </div>
            </div>
            
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top: 10px;">
                <div class="mb-3">
                    <fieldset>
                        <legend style="color:var(--LookAndFeel);text-align: center;">Résumé</legend>
                        <textarea class="form-control" id="ter_resume" name="ter_resume" style="min-height: 157px;" placeholder="Entrez un résumé pour décrir votre bien" required><?=!empty($this->ImmobiliersFormTerrains->getTer_resume()) ? ltrim($this->ImmobiliersFormTerrains->getTer_resume()) : ''?></textarea>
                    </fieldset>
                </div>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="mb-3">
                    <fieldset>
                        <legend style="color:var(--LookAndFeel);text-align: center;">Description complète</legend>
                        <textarea class="form-control" id="ter_description" name="ter_description" style="min-height: 150px;" placeholder="Entrez une description pour votre bien"><?=!empty($this->ImmobiliersFormTerrains->getTer_description()) ? ltrim($this->ImmobiliersFormTerrains->getTer_description()) : ''?></textarea>
                    </fieldset>
                </div>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="text-align: right;margin-bottom: 5px;">
                <input type="submit" class="btn px-5 mt-3" style="background:var(--LookAndFeel);color:white;float: right;z-index:20000;" value="Publier l'annonce"/>
            </div>
            
        </div>
    </div>
</form>


<script type="importmap">
    {
        "imports": {
            "ckeditor5": "../../../../public/ckeditor5/ckeditor5.js",
            "ckeditor5/": "../../../../public/ckeditor5/"
        }
    }
</script>
<script type="module">
        import {
            ClassicEditor,
            Essentials,
            Paragraph,
            Bold,
            Italic,
            Font
        } from 'ckeditor5';
        ClassicEditor
                .create( document.querySelector('#ter_resume' ), {
                    plugins: [ Essentials, Paragraph, Bold, Italic, Font ],
                    toolbar: [
                            'undo', 'redo', '|', 'bold', 'italic', '|',
                            'fontSize', 'fontFamily', 'fontColor', 'fontBackgroundColor'
                    ]
                } )
                .then( editor => {
                    window.editor = editor;
                } )
                .catch( error => {
                    console.error( error );
                } );
        ClassicEditor
                .create( document.querySelector('#ter_description' ), {
                    plugins: [ Essentials, Paragraph, Bold, Italic, Font ],
                    toolbar: [
                            'undo', 'redo', '|', 'bold', 'italic', '|',
                            'fontSize', 'fontFamily', 'fontColor', 'fontBackgroundColor'
                    ]
                } )
                .then( editor => {
                    window.editor = editor;
                } )
                .catch( error => {
                    console.error( error );
                } );
</script>