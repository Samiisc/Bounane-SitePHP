<form method="post" enctype="multipart/form-data" id="ImmobiliersFormVillas">
    <input type="hidden" name="formName" value="ImmobiliersFormVillas"/>
    <input type="hidden" name="vill_ident" vale="0"/>
    <?php include ($app->includeFile('immobiliers-annoncer-bailleurs')); ?>  
    
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding: 20px;padding-top: 10px;padding-bottom: 10px;border: 1px solid var(--LookAndFeel);border-top:0px;background: #EDF1FF;">
        <div class="row" style="background: #fff;border: 1px dotted var(--LookAndFeel)">
        
            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" style="padding-top: 10px;">
                <div class="mb-2 row">
                    <label for="vill_dimensions_terrain" class="col-sm-6 col-form-label">Superficie (m<sup>2</sup>)</label>
                    <div class="col-sm-6">
                        <input type="number" name="vill_dimensions_terrain" id="vill_dimensions_terrain" class="form-control"  min="0" value="<?=$this->ImmobiliersFormVillas->getVill_dimensions_terrain()?>" aria-describedby="Superficie" style="height: 33px;margin-bottom: 0px;width: 100%;">
                    </div>
                </div>
                <div class="mb-2 row">
                    <label for="vill_nombre_garages" class="col-sm-6 col-form-label">Nb garages</label>
                    <div class="col-sm-6">
                        <input type="number" name="vill_nombre_garages" id="vill_nombre_garages" class="form-control"  min="0" value="<?=$this->ImmobiliersFormVillas->getVill_nombre_garages()?>" aria-describedby="Nbr de garages" style="height: 33px;margin-bottom: 0px;width: 100%;">
                    </div>
                </div>
                <div class="mb-2 row">
                    <label for="vill_nombre_magazins" class="col-sm-6 col-form-label">Nb magazins</label>
                    <div class="col-sm-6">
                        <input type="number" name="vill_nombre_magazins" id="vill_nombre_magazins" class="form-control"  min="0" value="<?=$this->ImmobiliersFormVillas->getVill_nombre_magazins()?>" aria-describedby="Nbr de magazins" style="height: 33px;margin-bottom: 0px;width: 100%;">
                    </div>
                </div>
                <div class="form-check mb-2" style="padding-left: 0px;">
                    <label class="form-check-label" for="vill_espaces_vert" style="display:inline-block;">Espace vert</label>
                    <label class="switch" style="float: right;">
                        <input type="checkbox" value="1" name="vill_espaces_vert" id="vill_espaces_vert" <?=$this->ImmobiliersFormVillas->getVill_espaces_vert()==1 ? 'checked' : ''?>  aria-describedby="Espace vert">
                        <span class="slider"></span>
                    </label>
                </div>
                <div class="form-check mb-2" style="padding-left: 0px;">
                    <label class="form-check-label" for="vill_disponibilite" style="display:inline-block;">Dispoibilité</label>
                    <label class="switch" style="float: right;">
                        <input type="checkbox" value="1" name="vill_disponibilite" id="vill_disponibilite" <?=$this->ImmobiliersFormVillas->getVill_disponibilite()==1 ? 'checked' : ''?>>
                        <span class="slider"></span>
                    </label>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" style="padding-top: 10px;">
                
                <div class="mb-1 row">
                    <div class="mb-3">
                        <fieldset>
                            <legend>Type de maison</legend>
                        </fieldset>
                    </div>
                    <div class="col-sm-6">
                        <input type="radio" name="vill_nature" value="Maison" <?=$this->ImmobiliersFormVillas->getVill_nature()=='Maison' ? 'checked' : ''?>/> Maison
                    </div>
                    <div class="col-sm-6">
                        <select class="chosen-select" name="vill_type_maison" id="vill_type_maison" style="height: 30px;width: 100%;">
                            <option value="R1" <?=is_null($this->ImmobiliersFormVillas->getVill_type()) ? 'selected' : ($this->ImmobiliersFormVillas->getVill_type()=="R1" ? 'selected' : '')?>>R1</option>
                            <option value="R2" <?=$this->ImmobiliersFormVillas->getVill_type()=="R2" ? 'selected' : ''?>>R2</option>
                            <option value="R3" <?=$this->ImmobiliersFormVillas->getVill_type()=="R3" ? 'selected' : ''?>>R3</option>
                        </select>
                    </div>
                    <div style="height: 10px;">&nbsp;</div>
                    <div class="col-sm-6">
                        <input type="radio" name="vill_nature" value="Villa" <?=$this->ImmobiliersFormVillas->getVill_nature()=='Villa' ? 'checked' : ''?>/> Villa
                    </div>
                    <div class="col-sm-6">
                        <select class="chosen-select" name="vill_type_villa" id="vill_type_villa" style="height: 30px;width: 100%;">
                            <option value="F1" <?=is_null($this->ImmobiliersFormVillas->getVill_type()) ? 'selected' : ($this->ImmobiliersFormVillas->getVill_type()=="F1" ? 'selected' : '')?>>F1</option>
                            <option value="F2" <?=$this->ImmobiliersFormVillas->getVill_type()=="F2" ? 'selected' : ''?>>F2</option>
                            <option value="F3" <?=$this->ImmobiliersFormVillas->getVill_type()=="F3" ? 'selected' : ''?>>F3</option>
                        </select>
                    </div>
                    <div style="height: 10px;">&nbsp;</div>
                    <div class="col-sm-6">
                        <input type="radio" name="vill_nature" value="Immeuble" <?=$this->ImmobiliersFormVillas->getVill_nature()=='Immeuble' ? 'checked' : ''?>/> Immeuble
                    </div>
                    <div class="col-sm-6">
                        <select class="chosen-select" name="vill_type_immeuble" id="vill_type_immeuble" style="height: 30px;width: 100%;">
                            <option value="E4" <?=is_null($this->ImmobiliersFormVillas->getVill_type()) ? 'selected' : ($this->ImmobiliersFormVillas->getVill_type()=="E4" ? 'selected' : '')?>>Etage 4</option>
                            <option value="E5" <?=$this->ImmobiliersFormVillas->getVill_type()=="E5" ? 'selected' : ''?>>Etage 5</option>
                            <option value="E6" <?=$this->ImmobiliersFormVillas->getVill_type()=="E6" ? 'selected' : ''?>>Etage 6</option>
                            <option value="E7" <?=$this->ImmobiliersFormVillas->getVill_type()=="E7" ? 'selected' : ''?>>Etage 7</option>
                            <option value="E8" <?=$this->ImmobiliersFormVillas->getVill_type()=="E8" ? 'selected' : ''?>>Etage 8</option>
                            <option value="E9" <?=$this->ImmobiliersFormVillas->getVill_type()=="E9" ? 'selected' : ''?>>Etage 9</option>
                            <option value="E10" <?=$this->ImmobiliersFormVillas->getVill_type()=="E10" ? 'selected' : ''?>>Etage 10</option>
                        </select>
                    </div>
                </div>
                
            </div>
            
            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" style="padding-top: 10px;">
                <div class="mb-1 row">
                    <label for="vill_nombre_chambres" class="col-sm-6 col-form-label">Nb chambres</label>
                    <div class="col-sm-6">
                        <input type="number" name="vill_nombre_chambres" id="vill_nombre_chambres" class="form-control"  min="0" value="<?=$this->ImmobiliersFormVillas->getVill_nombre_chambres()?>" aria-describedby="nombre chambres" style="height: 33px;margin-bottom: 0px;width: 100%;">
                    </div>
                </div>
                <div class="mb-1 row">
                    <label for="vill_nombre_salles" class="col-sm-6 col-form-label">Nb Salles</label>
                    <div class="col-sm-6">
                        <input type="number" name="vill_nombre_salles" id="vill_nombre_salles" class="form-control"  min="0" value="<?=$this->ImmobiliersFormVillas->getVill_nombre_salles()?>" aria-describedby="nombre de salles" style="height: 33px;margin-bottom: 0px;width: 100%;">
                    </div>
                </div>
                <div class="mb-1 row">
                    <label for="vill_nombre_cuisines" class="col-sm-6 col-form-label">Nbr cuisines</label>
                    <div class="col-sm-6">
                        <input type="number" name="vill_nombre_cuisines" id="vill_nombre_cuisines" class="form-control"  min="0" value="<?=$this->ImmobiliersFormVillas->getVill_nombre_cuisines()?>" aria-describedby="nombre de cuisines" style="height: 33px;margin-bottom: 0px;width: 100%;">
                    </div>
                </div>
                <div class="mb-1 row">
                    <label for="vill_nombre_toilettes" class="col-sm-6 col-form-label">Nbr toilettes</label>
                    <div class="col-sm-6">
                        <input type="number" name="vill_nombre_toilettes" id="vill_nombre_toilettes" class="form-control"  min="0" value="<?=$this->ImmobiliersFormVillas->getVill_nombre_toilettes()?>" aria-describedby="nombre de toilettes" style="height: 33px;margin-bottom: 0px;width: 100%;">
                    </div>
                </div>
            </div>
            
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-top: 10px;">
                <div class="mb-3">
                    <fieldset>
                        <legend style="color:var(--LookAndFeel);text-align: center;">Résumé</legend>
                        <textarea class="form-control" id="vill_resume" name="vill_resume" style="min-height: 165px;" placeholder="Entrez un résumé pour décrir votre bien" required><?=!empty($this->ImmobiliersFormVillas->getVill_resume()) ? ltrim($this->ImmobiliersFormVillas->getVill_resume()) : ''?></textarea>
                    </fieldset>
                </div>
            </div>
            <div class="col-lg-12">
                <div class="mb-3">
                    <fieldset>
                        <legend style="color:var(--LookAndFeel);text-align: center;">Description complète</legend>
                        <textarea class="form-control" id="vill_description" name="vill_description" style="min-height: 150px;" placeholder="Entrez une description pour votre bien"><?=!empty($this->ImmobiliersFormVillas->getVill_description()) ? ltrim($this->ImmobiliersFormVillas->getVill_description()) : ''?></textarea>
                    </fieldset>
                </div>
            </div>
            <div class="col-12" style="text-align: right;margin-bottom: 5px;">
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
                .create( document.querySelector('#vill_resume' ), {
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
                .create( document.querySelector('#vill_description' ), {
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