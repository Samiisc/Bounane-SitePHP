<style type="text/css">
    .holder {
        width: 100%;
        height: 145px;
        border: 1px solid black;
    }
    
    .imgAnn{
        width: 100%;
        height: 145px;
    }

    input[type="file"] {
        margin-top: 5px;
    }

</style>
<form method="post" enctype="multipart/form-data">
    <input type="hidden" name="formName" value="ImmobiliersFormClients"/>
    <input type="hidden" name="cli_ident" vale="0"/>
    <div class="row">
        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12" style="padding: 20px;padding-top: 10px;padding-bottom: 10px;border: 1px solid var(--LookAndFeel);background: #EDF1FF;">
            <?php include ($app->includeFile('immobiliers-annoncer-client')); ?>  
        </div>
        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12" style="padding: 20px;padding-top: 10px;padding-bottom: 10px;border: 1px solid var(--LookAndFeel);background: #EDF1FF;">
            <div class="row" style="background: #fff;border: 1px dotted var(--LookAndFeel)">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top: 10px;">
                    <div class="mb-3">
                        <fieldset>
                            <legend style="color:var(--LookAndFeel);">&nbsp;Résumé</legend>
                            <textarea class="form-control" id="cli_resume" name="cli_resume" style="height: 250px;" placeholder="Entrez un résumé pour décrir votre bien" required><?=!empty($this->ImmobiliersFormClients->getCli_resume()) ? ltrim($this->ImmobiliersFormClients->getCli_resume()) : ''?></textarea>
                        </fieldset>
                    </div>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <fieldset>
                        <legend style="color:var(--LookAndFeel);">&nbsp;Description complète</legend>
                        <textarea class="form-control" id="cli_description" name="cli_description" style="height: 250px;" placeholder="Entrez une description plus complète pour votre bien"><?=!empty($this->ImmobiliersFormClients->getCli_description()) ? ltrim($this->ImmobiliersFormClients->getCli_description()) : ''?></textarea>
                    </fieldset>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="text-align: right;margin-bottom: 5px;margin-top: 10px;">
                    <input type="submit" class="btn px-5 mt-3" style="background:var(--LookAndFeel);color:white;float: right;" value="Publier l'annonce"/>
                </div>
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
                .create( document.querySelector('#cli_resume' ), {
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
                .create( document.querySelector('#cli_description' ), {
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