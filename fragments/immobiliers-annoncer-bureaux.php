<form method="post" enctype="multipart/form-data">
    <input type="hidden" name="formName" value="ImmobiliersFormBureau"/>
    <input type="hidden" name="bur_ident" vale="0"/>
    <?php include ($app->includeFile('immobiliers-annoncer-bailleurs')); ?>  
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding: 20px;padding-top: 10px;padding-bottom: 10px;border: 1px solid var(--LookAndFeel);border-top:0px;background: #EDF1FF;">
        <div class="row" style="background: #fff;border: 1px dotted var(--LookAndFeel)">
        
            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" style="margin-top: 10px;">
                <div class="row">
                    <label for="bur_superficie" class="col-lg-6 col-md-6 col-sm-7 col-xs-12 col-form-label">Etages</label>
                    <div class="col-lg-6 col-md-6 col-sm-5 col-xs-12">
                        <select class="chosen-select" name="bur_niveau_etage" id="bur_niveau_etage" style="height: 30px;width: 100%;">
                            <option value="0" <?=$this->ImmobiliersFormBureau->getBur_niveau_etage()==0 ? 'selected' : ''?>>RDC</option>
                            <option value="1" <?=$this->ImmobiliersFormBureau->getBur_niveau_etage()==1 ? 'selected' : ''?>>1 er</option>
                            <option value="2" <?=$this->ImmobiliersFormBureau->getBur_niveau_etage()==2 ? 'selected' : ''?>>2 ème</option>
                            <option value="3" <?=$this->ImmobiliersFormBureau->getBur_niveau_etage()==3 ? 'selected' : ''?>>3 ème</option>
                            <option value="4" <?=$this->ImmobiliersFormBureau->getBur_niveau_etage()==4 ? 'selected' : ''?>>4 ème</option>
                            <option value="5" <?=$this->ImmobiliersFormBureau->getBur_niveau_etage()==5 ? 'selected' : ''?>>5 ème</option>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <label for="bur_superficie" class="col-lg-6 col-md-6 col-sm-7 col-xs-12 col-form-label">Superficie (m<sup>2</sup>)</label>
                    <div class="col-lg-6 col-md-6 col-sm-5 col-xs-12">
                        <input type="number" name="bur_superficie" id="bur_superficie" class="form-control"  min="0" value="<?=$this->ImmobiliersFormBureau->getBur_superficie()?>" aria-describedby="Superficie" style="height: 33px;margin-bottom: 0px;width: 100%;">
                    </div>
                </div>
                <div class="row">
                    <label for="bur_nombre_pieces" class="col-lg-6 col-md-6 col-sm-7 col-xs-12 col-form-label">Nb pièces</label>
                    <div class="col-lg-6 col-md-6 col-sm-5 col-xs-12">
                        <input type="number" name="bur_nombre_pieces" id="bur_nombre_pieces" class="form-control" min="0"  value="<?=$this->ImmobiliersFormBureau->getBur_nbr_pieces()?>" aria-describedby="Nbr pièces" style="height: 33px;margin-bottom: 0px;width: 100%;">
                    </div>
                </div>
                
            </div>
            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" style="margin-top: 10px;">
                <div class="form-check" style="padding-left: 0px;">
                    <label class="form-check-label" for="bur_disponibilite" style="display:inline-block;">Dispoibilité</label>
                    <label class="switch" style="float: right;">
                        <input type="checkbox" value="1" name="bur_disponibilite" id="bur_disponibilite" <?=$this->ImmobiliersFormBureau->getBur_disponibilite()==1 ? 'checked' : ''?>>
                        <span class="slider"></span>
                    </label>
                </div>
                <div class="form-check mb-2" style="padding-left: 0px;">
                    <label class="form-check-label" for="bur_customisable" style="display:inline-block;">Modifiable</label>
                    <label class="switch" style="float: right;">
                        <input type="checkbox" value="1" name="bur_customisable" id="bur_customisable" <?=$this->ImmobiliersFormBureau->getBur_customisable()==1 ? 'checked' : ''?>>
                        <span class="slider"></span>
                    </label>
                </div>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" style="margin-top: 10px;">
                <div class="row">
                    <label for="bur_salles_reunion" class="col-lg-6 col-md-6 col-sm-7 col-xs-12 col-form-label">Salles Réun.</label>
                    <div class="col-lg-6 col-md-6 col-sm-5 col-xs-12">
                        <input type="number" name="bur_salles_reunion" id="bur_salles_reunion" class="form-control"  min="0" value="<?=$this->ImmobiliersFormBureau->getBur_salles_reunion()?>" aria-describedby="nombre de salles de réunions" style="height: 33px;margin-bottom: 0px;width: 100%;">
                    </div>
                </div>
                <div class="row">
                    <label for="bur_salles_conference" class="col-lg-6 col-md-6 col-sm-7 col-xs-12 col-form-label">Salles Conf.</label>
                    <div class="col-lg-6 col-md-6 col-sm-5 col-xs-12">
                        <input type="number" name="bur_salles_conference" id="bur_salles_conference" class="form-control"  min="0" value="<?=$this->ImmobiliersFormBureau->getBur_salles_conference()?>" aria-describedby="nombre de salles de conférences" style="height: 33px;margin-bottom: 0px;width: 100%;">
                    </div>
                </div>
                <div class="row">
                    <label for="bur_nombre_cuisines" class="col-lg-6 col-md-6 col-sm-7 col-xs-12 col-form-label">Nbr cuisines</label>
                    <div class="col-lg-6 col-md-6 col-sm-5 col-xs-12">
                        <input type="number" name="bur_nombre_cuisines" id="bur_nombre_cuisines" class="form-control"  min="0" value="<?=$this->ImmobiliersFormBureau->getBur_nombre_cuisines()?>" aria-describedby="nombre de cuisines" style="height: 33px;margin-bottom: 0px;width: 100%;">
                    </div>
                </div>
                <div class="row">
                    <label for="bur_nombre_toilettes" class="col-lg-6 col-md-6 col-sm-7 col-xs-12 col-form-label">Nbr toilettes</label>
                    <div class="col-lg-6 col-md-6 col-sm-5 col-xs-12">
                        <input type="number" name="bur_nombre_toilettes" id="bur_nombre_toilettes" class="form-control"  min="0" value="<?=$this->ImmobiliersFormBureau->getBur_nombre_toilettes()?>" aria-describedby="nombre de toilettes" style="height: 33px;margin-bottom: 0px;width: 100%;">
                    </div>
                </div>
            </div>
            
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top: 10px;">
                <div class="mb-3">
                    <fieldset>
                        <legend style="color:var(--LookAndFeel);text-align: center;">Résumé</legend>
                        <textarea class="form-control" id="bur_resume" name="bur_resume" style="min-height: 128px;" placeholder="Entrez un résumé pour décrir votre bien" required><?=!empty($this->ImmobiliersFormBureau->getBur_resume()) ? ltrim($this->ImmobiliersFormBureau->getBur_resume()) : ''?></textarea>
                    </fieldset>
                </div>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <fieldset>
                    <legend style="color:var(--LookAndFeel);text-align: center;">Description complète</legend>
                    <textarea class="form-control" id="bur_description" name="bur_description" style="min-height: 150px;" placeholder="Entrez une description pour votre bien"><?=!empty($this->ImmobiliersFormBureau->getBur_description()) ? ltrim($this->ImmobiliersFormBureau->getBur_description()) : ''?></textarea>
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
                .create( document.querySelector('#bur_resume' ), {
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
                .create( document.querySelector('#bur_description' ), {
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