<form method="post" enctype="multipart/form-data">
    <input type="hidden" name="formName" value="ImmobiliersFormAppartement"/>
    <input type="hidden" name="app_ident" vale="0"/>
    <?php include ($app->includeFile('immobiliers-annoncer-bailleurs')); ?>  
    
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding: 20px;padding-top: 10px;padding-bottom: 10px;border: 1px solid var(--LookAndFeel);border-top:0px;background: #EDF1FF;">
        <div class="row" style="background: #fff;border: 1px dotted var(--LookAndFeel)">
            
            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" style="padding-top: 10px;">
                <div class="form-check" style="padding-left: 0px">
                    <label class="form-check-label" for="app_disponibilite" style="display:inline-block;">Dispoibilité</label>
                    <label class="switch" style="float: right;">
                        <input type="checkbox" value="1" name="app_disponibilite" id="app_disponibilite" <?=$this->ImmobiliersFormAppartement->getApp_disponibilite()==1 ? 'checked' : ''?>  aria-describedby="Disponibilité"/>
                        <span class="slider"></span>
                    </label>
                </div>
                <!--div class="row" style="line-height: 35px;">
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12"> 
                        <label class="form-check-label" for="app_disponibilite" style="display:inline-block;">Dispoibilité</label> 
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" style="text-align: right;">
                        <div class="input-group align-items-end" style="display: inline-block;">
                            <div id="radioBtn" class="btn-group">
                                <a class="btn btn-primary btn-sm notActive" data-toggle="app_disponibilite" data-title="1">Oui</a>
                                <a class="btn btn-primary btn-sm active" data-toggle="app_disponibilite" data-title="0">Non</a>
                            </div>
                            <input type="hidden" name="app_disponibilite" value="0" id="app_disponibilite">
                        </div>
                    </div>
                </div-->
                
                <div class="form-check" style="padding-left: 0px;">
                    <label class="form-check-label" for="app_meuble" style="display:inline-block;">Appart. meublé</label>
                    <label class="switch" style="float: right;">
                        <input type="checkbox" value="1" name="app_meuble" id="app_meuble" <?=$this->ImmobiliersFormAppartement->getApp_meuble()==1 ? 'checked' : ''?>  aria-describedby="Apprt meublé"/>
                        <span class="slider"></span>
                    </label>
                </div>
                <div class="form-check" style="padding-left: 0px;">
                    <label class="form-check-label" for="app_salle_bain" style="display:inline-block;">Salle de bain</label>
                    <label class="switch" style="float: right;">
                        <input type="checkbox" value="1" name="app_salle_bain" id="app_salle_bain" <?=$this->ImmobiliersFormAppartement->getApp_salle_bain()==1 ? 'checked' : ''?>  aria-describedby="Apprt meublé"/>
                        <span class="slider"></span>
                    </label>
                </div>
                <div class="form-check" style="padding-left: 0px;">
                    <label class="form-check-label" for="app_balcon" style="display:inline-block;">Avec balcon</label>
                    <label class="switch" style="float: right;">
                        <input type="checkbox" value="1" name="app_balcon" id="app_balcon" <?=$this->ImmobiliersFormAppartement->getApp_balcon()==1 ? 'checked' : ''?>  aria-describedby="Apprt meublé"/>
                        <span class="slider"></span>
                    </label>
                </div>
                <div class="form-check" style="padding-left: 0px;">
                    <label class="form-check-label" for="app_espace_familial" style="display:inline-block;">Espace familial</label>
                    <label class="switch" style="float: right;">
                        <input type="checkbox" value="1" name="app_espace_familial" id="app_espace_familial" <?=$this->ImmobiliersFormAppartement->getApp_espace_familial()==1 ? 'checked' : ''?>  aria-describedby="Apprt meublé"/>
                        <span class="slider"></span>
                    </label>
                </div>
                
                
            </div>
            
            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" style="padding-top: 10px;">
                <div class="row">
                    <label for="app_niveau_etage" class="col-lg-7 col-md-7 col-sm-7 col-xs-12 col-form-label">Etages</label>
                    <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12">
                        <select class="chosen-select" name="app_niveau_etage" id="app_niveau_etage" style="height: 30px;width: 100%;">
                            <option value="0" <?=$this->ImmobiliersFormAppartement->getApp_niveau_etage()==0 ? 'selected' : ''?>>RDC</option>
                            <option value="1" <?=$this->ImmobiliersFormAppartement->getApp_niveau_etage()==1 ? 'selected' : ''?>>1 er</option>
                            <option value="2" <?=$this->ImmobiliersFormAppartement->getApp_niveau_etage()==2 ? 'selected' : ''?>>2 ème</option>
                            <option value="3" <?=$this->ImmobiliersFormAppartement->getApp_niveau_etage()==3 ? 'selected' : ''?>>3 ème</option>
                            <option value="4" <?=$this->ImmobiliersFormAppartement->getApp_niveau_etage()==4 ? 'selected' : ''?>>4 ème</option>
                            <option value="5" <?=$this->ImmobiliersFormAppartement->getApp_niveau_etage()==5 ? 'selected' : ''?>>5 ème</option>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <label for="app_nombre_chambres" class="col-lg-7 col-md-7 col-sm-7 col-xs-6 col-form-label">Nbr de chambres</label>
                    <div class="col-lg-5 col-md-5 col-sm-5 col-xs-6">
                        <input type="number" name="app_nombre_chambres" id="app_nombre_chambres" class="form-control"  min="0" value="<?=$this->ImmobiliersFormAppartement->getApp_nombre_chambres()?>" aria-describedby="Nombre de chambres" style="height: 33px;margin-bottom: 0px;width: 100%;">
                    </div>
                </div>
                <div class="row">
                    <label for="app_nombre_salons" class="col-lg-7 col-md-7 col-sm-7 col-xs-12 col-form-label">Nbr de salons</label>
                    <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12">
                        <input type="number" name="app_nombre_salons" id="app_nombre_salons" class="form-control"  min="0" value="<?=$this->ImmobiliersFormAppartement->getApp_nombre_salons()?>" aria-describedby="Nombre de salons" style="height: 33px;margin-bottom: 0px;width: 100%;">
                    </div>
                </div>
                <div class="row">
                    <label for="app_nombre_personnes" class="col-lg-7 col-md-7 col-sm-7 col-xs-12 col-form-label">Nbr d'occupants</label>
                    <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12">
                        <input type="number" name="app_nombre_personnes" id="app_nombre_personnes" class="form-control"  min="0" value="<?=$this->ImmobiliersFormAppartement->getApp_nombre_personnes()?>" aria-describedby="Nombre d'occupants" style="height: 33px;margin-bottom: 0px;width: 100%;">
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12" style="margin-top: 10px;">
                <div class="row">
                    <label for="app_nombre_cuisines" class="col-lg-7 col-md-7 col-sm-7 col-xs-12 col-form-label">Nbr de cuisines</label>
                    <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 col-xs-12">
                        <input type="number" name="app_nombre_cuisines" id="app_nombre_cuisines" class="form-control"  min="0" value="<?=$this->ImmobiliersFormAppartement->getApp_nombre_cuisines()?>" aria-describedby="Nombre de cuisines" style="height: 33px;margin-bottom: 0px;width: 100%;">
                    </div>
                </div>
                <div class="form-check" style="padding-left: 0px;">
                    <label class="form-check-label" for="app_cuisine_equipee" style="display:inline-block;">Cuisine équipée</label>
                    <label class="switch" style="float: right;">
                        <input type="checkbox" value="1" name="app_cuisine_equipee" id="app_cuisine_equipee" <?=$this->ImmobiliersFormAppartement->getApp_cuisine_equipee()==1 ? 'checked' : ''?>  aria-describedby="Apprt meublé"/>
                        <span class="slider"></span>
                    </label>
                </div>
                <div class="row">
                    <label for="app_nombre_douches" class="col-lg-7 col-md-7 col-sm-7 col-xs-12 col-form-label">Nbr de douches</label>
                    <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12">
                        <input type="number" name="app_nombre_douches" id="app_nombre_douches" class="form-control"  min="0" value="<?=$this->ImmobiliersFormAppartement->getApp_nombre_douches()?>" aria-describedby="Nombre de douches" style="height: 33px;margin-bottom: 0px;width: 100%;">
                    </div>
                </div>
                <div class="row">
                    <label for="app_nombre_toilettes" class="col-lg-7 col-md-7 col-sm-7 col-xs-12 col-form-label">Nbr de Toilettes</label>
                    <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12">
                        <input type="number" name="app_nombre_toilettes" id="app_nombre_toilettes" class="form-control"  min="0" value="<?=$this->ImmobiliersFormAppartement->getApp_nombre_toilettes()?>" aria-describedby="Nombre de toilettes" style="height: 33px;margin-bottom: 0px;width: 100%;">
                    </div>
                </div>
            </div>
            
            <div class="col-12" style="margin-top: 10px;">
                <div class="mb-3">
                    <fieldset>
                        <legend style="color:var(--LookAndFeel);text-align: center;">Résumé</legend>
                        <textarea class="form-control" id="app_resume" name="app_resume" style="min-height: 150px;" placeholder="Entrez un résumé pour décrir votre bien" required><?=!empty($this->ImmobiliersFormAppartement->getApp_resume()) ? ltrim($this->ImmobiliersFormAppartement->getApp_resume()) : ''?></textarea>
                    </fieldset>
                </div>
            </div>
            <div class="col-12">
                <fieldset>
                    <legend style="color:var(--LookAndFeel);text-align: center;">Description complète</legend>
                    <textarea class="form-control" id="app_description" name="app_description" style="min-height: 150px;" placeholder="Entrez une description pour votre bien"><?=!empty($this->ImmobiliersFormAppartement->getApp_description()) ? ltrim($this->ImmobiliersFormAppartement->getApp_description()) : ''?></textarea>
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
                .create( document.querySelector('#app_resume' ), {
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
                .create( document.querySelector('#app_description' ), {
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