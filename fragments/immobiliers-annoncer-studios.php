<form method="post" enctype="multipart/form-data">
    <input type="hidden" name="formName" value="ImmobiliersFormStudio"/>
    <input type="hidden" name="stu_ident" vale="0"/>
    <?php include ($app->includeFile('immobiliers-annoncer-bailleurs')); ?>  
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding: 20px;padding-top: 10px;padding-bottom: 10px;border: 1px solid var(--LookAndFeel);border-top:0px;background: #EDF1FF;">
        <div class="row" style="background: #fff;border: 1px dotted var(--LookAndFeel)">
        
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" style="margin-top: 10px;">
                <div class="row">
                    <label for="stu_niveau_etage" class="col-lg-7 col-md-7 col-sm-7 col-xs-12 col-form-label">Etages</label>
                    <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12">
                        <select class="chosen-select" name="stu_niveau_etage" id="stu_niveau_etage" style="height: 30px;width: 100%;" aria-describedby="Niveau étage">
                            <option value="0" <?=$this->ImmobiliersFormStudio->getStu_niveau_etage()==0 ? 'selected' : ''?>>RDC</option>
                            <option value="1" <?=$this->ImmobiliersFormStudio->getStu_niveau_etage()==1 ? 'selected' : ''?>>1 er</option>
                            <option value="2" <?=$this->ImmobiliersFormStudio->getStu_niveau_etage()==2 ? 'selected' : ''?>>2 ème</option>
                            <option value="3" <?=$this->ImmobiliersFormStudio->getStu_niveau_etage()==3 ? 'selected' : ''?>>3 ème</option>
                            <option value="4" <?=$this->ImmobiliersFormStudio->getStu_niveau_etage()==4 ? 'selected' : ''?>>4 ème</option>
                            <option value="5" <?=$this->ImmobiliersFormStudio->getStu_niveau_etage()==5 ? 'selected' : ''?>>5 ème</option>
                        </select>
                    </div>
                </div>
                <div class="form-check" style="padding-left: 0px;margin-top: 10px;">
                    <label class="form-check-label" for="stu_disponibilite" style="display:inline-block;">Dispoibilité</label>
                    <label class="switch" style="float: right;">
                        <input type="checkbox" value="1" name="stu_disponibilite" id="stu_disponibilite" <?=$this->ImmobiliersFormStudio->getStu_disponibilite()==1 ? 'checked' : ''?> aria-describedby="Dispoibilité">
                        <span class="slider"></span>
                    </label>
                </div>
                <div class="form-check" style="padding-left: 0px;">
                    <label class="form-check-label" for="stu_meuble" style="display:inline-block;">Studio meublé</label>
                    <label class="switch" style="float: right;">
                        <input type="checkbox" value="1" name="stu_meuble" id="stu_meuble" <?=$this->ImmobiliersFormStudio->getStu_meuble()==1 ? 'checked' : ''?>  aria-describedby="Studio meublé"/>
                        <span class="slider"></span>
                    </label>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" style="margin-top: 10px;">
                <div class="row">
                    <label for="stu_nombre_cuisines" class="col-lg-7 col-md-7 col-sm-7 col-xs-12 col-form-label">Nbr de cuisines</label>
                    <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12">
                        <input type="number" name="stu_nombre_cuisines" id="stu_nombre_cuisines" class="form-control"  min="0" value="<?=$this->ImmobiliersFormStudio->getStu_nombre_cuisines()?>" aria-describedby="nombre de cuisine" style="height: 33px;margin-bottom: 0px;width: 100%;">
                    </div>
                </div>
                
                <div class="form-check" style="padding-left: 0px;margin-top: 10px;">
                    <label class="form-check-label" for="stu_cuisine_equipee" style="display:inline-block;">Cuisine équipée</label>
                    <label class="switch" style="float: right;">
                        <input type="checkbox" value="1" name="stu_cuisine_equipee" id="stu_cuisine_equipee" <?=$this->ImmobiliersFormStudio->getStu_cuisine_equipee()==1 ? 'checked' : ''?>  aria-describedby="Cuisine équipée"/>
                        <span class="slider"></span>
                    </label>
                </div>
                <div class="form-check" style="padding-left: 0px;">
                    <label class="form-check-label" for="stu_balcon" style="display:inline-block;">Avec balcon</label>
                    <label class="switch" style="float: right;">
                        <input type="checkbox" value="1" name="stu_balcon" id="stu_balcon" <?=$this->ImmobiliersFormStudio->getStu_balcon()==1 ? 'checked' : ''?>  aria-describedby="Avec balcon"/>
                        <span class="slider"></span>
                    </label>
                </div>
                
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" style="margin-top: 10px;">
                <div class="row">
                    <label for="stu_nombre_personnes" class="col-lg-7 col-md-7 col-sm-7 col-xs-12 col-form-label">Occupants</label>
                    <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12">
                        <input type="number" name="stu_nombre_personnes" id="stu_nombre_personnes" class="form-control"  min="0" value="<?=$this->ImmobiliersFormStudio->getStu_nombre_personnes()?>" aria-describedby="nombre d'occupants" style="height: 30px;margin-bottom: 0px;width: 100%;">
                    </div>
                </div>
                <div class="row">
                    <label for="stu_nombre_salons" class="col-lg-7 col-md-7 col-sm-7 col-xs-12 col-form-label">Nbr de salons</label>
                    <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12">
                        <input type="number" name="stu_nombre_salons" id="stu_nombre_salons" class="form-control"  min="0" value="<?=$this->ImmobiliersFormStudio->getStu_nombre_personnes()?>" aria-describedby="nombre de salons" style="height: 30px;margin-bottom: 0px;width: 100%;">
                    </div>
                </div>
                <div class="row">
                    <label for="stu_nombre_chambres" class="col-lg-7 col-md-7 col-sm-7 col-xs-12 col-form-label">Nbr de chambres</label>
                    <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12">
                        <input type="number" name="stu_nombre_chambres" id="stu_nombre_chambres" class="form-control"  min="0" value="<?=$this->ImmobiliersFormStudio->getStu_nombre_salons()?>" aria-describedby="nombre de chambres" style="height: 30px;margin-bottom: 0px;width: 100%;">
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" style="margin-top: 10px;">
                <div class="row">
                    <label for="stu_nombre_douches" class="col-lg-7 col-md-7 col-sm-7 col-xs-12 col-form-label">Nbr de douches</label>
                    <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12">
                        <input type="number" name="stu_nombre_douches" id="stu_nombre_douches" class="form-control"  min="0" value="<?=$this->ImmobiliersFormStudio->getStu_nombre_douches()?>" aria-describedby="nombre de douches" style="height: 33px;margin-bottom: 0px;width: 100%;">
                    </div>
                </div>
                <div class="row">
                    <label for="stu_nombre_toilettes" class="col-lg-7 col-md-7 col-sm-7 col-xs-12 col-form-label">Nbr de toilettes</label>
                    <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12">
                        <input type="number" name="stu_nombre_toilettes" id="stu_nombre_toilettes" class="form-control"  min="0" value="<?=$this->ImmobiliersFormStudio->getStu_nombre_toilettes()?>" aria-describedby="nombre de toilettes" style="height: 33px;margin-bottom: 0px;width: 100%;">
                    </div>
                </div>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top: 10px;">
                <div class="mb-3">
                    <fieldset>
                        <legend style="color:var(--LookAndFeel);text-align: center;">Résumé</legend>
                        <textarea class="form-control" id="stu_resume" name="stu_resume" style="min-height: 175px;" placeholder="Entrez un résumé pour décrir votre bien" required><?=!empty($this->ImmobiliersFormStudio->getStu_resume()) ? ltrim($this->ImmobiliersFormStudio->getStu_resume()) : ''?></textarea>
                    </fieldset>
                </div>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <fieldset>
                    <legend style="color:var(--LookAndFeel);text-align: center;">Description complète</legend>
                    <textarea class="form-control" id="stu_description" name="stu_description" style="min-height: 150px;" placeholder="Entrez une description pour votre bien"><?=!empty($this->ImmobiliersFormStudio->getStu_description()) ? ltrim($this->ImmobiliersFormStudio->getStu_description()) : ''?></textarea>
                </fieldset>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="text-align: right;margin-bottom: 5px;">
                <input type="submit" class="btn px-5 mt-3" style="background:var(--LookAndFeel);color:white;float: right;" value="Publier l'annonce"/>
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
                .create( document.querySelector('#stu_resume' ), {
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
                .create( document.querySelector('#stu_description' ), {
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