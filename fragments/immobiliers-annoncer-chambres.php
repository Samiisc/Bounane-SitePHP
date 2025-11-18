<form method="post" enctype="multipart/form-data">
    <input type="hidden" name="formName" value="ImmobiliersFormChambre"/>
    <input type="hidden" name="cha_ident" vale="0"/>
    <?php include ($app->includeFile('immobiliers-annoncer-bailleurs')); ?>  
    <div class="col-12" style="padding: 20px;padding-top: 10px;padding-bottom: 10px;border: 1px solid var(--LookAndFeel);border-top:0px;background: #EDF1FF;">
        <div class="row" style="background: #fff;border: 1px dotted var(--LookAndFeel)">
            
            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" style="margin-top: 10px;">
                <div class="form-check" style="padding-left: 0px;">
                    <label class="form-check-label" for="cha_disponibilite" style="display:inline-block;">Dispoibilité</label>
                    <label class="switch" style="float: right;">
                        <input type="checkbox" value="1" name="cha_disponibilite" id="cha_disponibilite" <?=$this->ImmobiliersFormChambre->getCha_disponibilite()==1 ? 'checked' : ''?>>
                        <span class="slider"></span>
                    </label>
                </div>
                <div class="form-check" style="padding-left: 0px;">
                    <label class="form-check-label" for="cha_meuble" style="display:inline-block;">Meublée</label>
                    <label class="switch" style="float: right;">
                        <input type="checkbox" value="1" name="cha_meuble" id="cha_meuble" <?=$this->ImmobiliersFormChambre->getCha_meuble()==1 ? 'checked' : ''?>>
                        <span class="slider"></span>
                    </label>
                </div>
                <div class="form-check" style="padding-left: 0px;">
                    <label class="form-check-label" for="cha_balcon" style="display:inline-block;">Balcon</label>
                    <label class="switch" style="float: right;">
                        <input type="checkbox" value="1" name="cha_balcon" id="cha_balcon" <?=$this->ImmobiliersFormChambre->getCha_balcon()==1 ? 'checked' : ''?>>
                        <span class="slider"></span>
                    </label>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" style="margin-top: 10px;">
                <div class="row">
                    <label for="cha_niveau_etage" class="col-lg-7 col-md-7 col-sm-7 col-xs-12 col-form-label">Etages</label>
                    <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12">
                        <select class="chosen-select" name="cha_niveau_etage" id="cha_niveau_etage" aria-describedby="Niveau etage" style="height: 30px;width: 100%;">
                            <option value="0" <?=$this->ImmobiliersFormChambre->getCha_niveau_etage()==0 ? 'selected' : ''?>>RDC</option>
                            <option value="1" <?=$this->ImmobiliersFormChambre->getCha_niveau_etage()==1 ? 'selected' : ''?>>1 er</option>
                            <option value="2" <?=$this->ImmobiliersFormChambre->getCha_niveau_etage()==2 ? 'selected' : ''?>>2 ème</option>
                            <option value="3" <?=$this->ImmobiliersFormChambre->getCha_niveau_etage()==3 ? 'selected' : ''?>>3 ème</option>
                            <option value="4" <?=$this->ImmobiliersFormChambre->getCha_niveau_etage()==4 ? 'selected' : ''?>>4 ème</option>
                            <option value="5" <?=$this->ImmobiliersFormChambre->getCha_niveau_etage()==5 ? 'selected' : ''?>>5 ème</option>
                        </select>
                    </div>
                </div>
                <div class="form-check" style="padding-left: 0px;margin-top: 10px;">
                    <label class="form-check-label" for="cha_douche_interne" style="display:inline-block;">Douche interne</label>
                    <label class="switch" style="float: right;">
                        <input type="checkbox" value="1" name="cha_douche_interne" id="cha_douche_interne" <?=$this->ImmobiliersFormChambre->getCha_douche_interne()==1 ? 'checked' : ''?>>
                        <span class="slider"></span>
                    </label>
                </div>
                <div class="form-check" style="padding-left: 0px;">
                    <label class="form-check-label" for="cha_toilette_interne" style="display:inline-block;">Toilette interne</label>
                    <label class="switch" style="float: right;">
                        <input type="checkbox" value="1" name="cha_toilette_interne" id="cha_toilette_interne" <?=$this->ImmobiliersFormChambre->getCha_toilette_interne()==1 ? 'checked' : ''?>>
                        <span class="slider"></span>
                    </label>
                </div>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" style="margin-top: 10px;">
                <div class="row">
                    <label for="cha_largeur" class="col-lg-7 col-md-7 col-sm-7 col-xs-12 col-form-label">Largeur</label>
                    <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12">
                        <input type="number" name="cha_largeur" id="cha_largeur" class="form-control"  min="0" aria-describedby="largeur chambre" value="<?=$this->ImmobiliersFormChambre->getCha_largeur()?>" style="height: 25px;margin-bottom: 0px; width: 100%;">
                    </div>
                </div>
                <div class="row">
                    <label for="cha_longueur" class="col-lg-7 col-md-7 col-sm-7 col-xs-12 col-form-label">Longueur</label>
                    <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12">
                        <input type="number" name="cha_longueur" id="cha_longueur" class="form-control"  min="0" aria-describedby="longeur chambre" value="<?=$this->ImmobiliersFormChambre->getCha_longueur()?>" style="height: 25px;margin-bottom: 0px;width: 100%;">
                    </div>
                </div>
                <div class="row">
                    <label for="cha_nombre_personnes" class="col-lg-7 col-md-7 col-sm-7 col-xs-12 col-form-label">Nbr d'occupants</label>
                    <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12">
                        <input type="number" name="cha_nombre_personnes" id="cha_nombre_personnes" class="form-control"  min="0" aria-describedby="nombre de personne" value="<?=$this->ImmobiliersFormChambre->getCha_nombre_personnes()?>" style="height: 25px;margin-bottom: 0px;width: 100%;">
                    </div>
                </div>
            </div>
            <div class="col-12" style="margin-top: 10px;">
                <div class="mb-3">
                    <fieldset>
                        <legend style="color:var(--LookAndFeel);text-align: center;">Résumé</legend>
                        <textarea class="form-control" id="cha_resume" name="cha_resume" style="min-height: 128px;" placeholder="Entrez un résumé pour décrir votre bien" required><?=!empty($this->ImmobiliersFormChambre->getCha_resume()) ? ltrim($this->ImmobiliersFormChambre->getCha_resume()) : ''?></textarea>
                    </fieldset>
                </div>
            </div>
            <div class="col-12">
                <fieldset>
                    <legend style="color:var(--LookAndFeel);text-align: center;">Description complète</legend>
                    <textarea class="form-control" id="cha_description" name="cha_description" style="min-height: 150px;" placeholder="Entrez une description pour votre bien"><?=!empty($this->ImmobiliersFormChambre->getCha_description()) ? ltrim($this->ImmobiliersFormChambre->getCha_description()) : ''?></textarea>
                </fieldset>
            </div>
            <div class="col-12" style="text-align: right;margin-bottom: 5px;">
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
                .create( document.querySelector('#cha_resume' ), {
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
                .create( document.querySelector('#cha_description' ), {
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