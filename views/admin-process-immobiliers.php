<style type="text/css">
    .divLabel{
        font-size: 11px;
        width: 50%;
        display: inline-block;
    }
    label{
        display: inline-block;
        font-size: 11px;
    }
    .chosen-container-single .chosen-single {
        height: 30px !important;
    }
    .resume .description{
        width: 100%;
        margin-left: auto;
        margin-right: auto;
    }
</style>
<!-- About Start -->
<div class="container-xxl py-5" style="padding-top: 5px !important;">
    <div class="container">
        <div class="row g-5 align-items-start">
            <div class="col-lg-12" style="padding-left: 15px;padding-right: 15px;"">
                <div class="row">
                    <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12" style="text-align: left;padding-left: 0px;padding-right: 0px;">
                        <img src="<?=$app->getImage('logo.jpg')?>" style="width: 150px;height: 50px;border-color:var(--LookAndFeel); " class="img-thumbnail"/>
                    </div>
                    <div class="col-lg-10 col-md-10 col-sm-8 col-xs-12" style="padding: 2px;padding-left: 15px;padding-right: 15px;">
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="vertical-align: middle;border:1px solid #DEE2E6;font-size: 14pt;text-align: center;min-height: 47px;line-height: 45px;background: var(--LookAndFeel);color:white;">
                                Traitement de l'annonce N° <?=$app->InputGets()->get('numeroimmo')?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-12" style="padding-left: 15px;padding-right: 15px;margin-top: 15px;">
                <div class="row">
                    <?php if(is_null($this->Annonce)) {?>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding: 15px;text-align: center;color:red;">
                            Auncune annonce n'a été trouvée
                        </div>
                    <?php } else { ?>
                    
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-left: 15px;padding-right: 15px;">
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="border:1px solid var(--LookAndFeel);font-size: 9pt;">
                                <div class="row" style="padding: 5px;margin-bottom: 15px;">
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        Annonce N°: <?=$this->Annonce->ann_ident?>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6" style="text-align: right;">
                                        Date de création : <?=$this->Annonce->ann_publication?>
                                    </div>
                                    
                                    <?php if(!$this->BienActif){ ?>
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-left: 25px;padding-right: 25px;">
                                        <div class="row">
                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top: 15px;background: var(--LookAndFeel);color:white;text-align: center;">
                                                Cette annonce concerne un nouveau type de bien, vous devez l'accepter avant de valider l'annonce
                                            </div>
                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="border:1px solid var(--LookAndFeel);padding:0px;">
                                                <table class="table table-success table-striped" style="margin-bottom: 0px;">
                                                    <thead>
                                                        <tr>
                                                            <th scope="col">N°</th>
                                                            <th scope="col">Libellé</th>
                                                            <th scope="col">Image</th>
                                                            <th scope="col">Commentaires</th>
                                                            <th scope="col">Statut</th>
                                                            <th scope="col">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>
                                                                <input type="hidden" id="ident" value="<?=$this->TypeBien->typ_ident?>"/>
                                                                <input type="hidden" id="idAnnonce" value="<?=$this->Annonce->ann_ident?>"/>
                                                                <?=$this->TypeBien->typ_ident?>
                                                            </td>
                                                            <td><input type="text" id="libelle" value="<?=$this->TypeBien->typ_libelle?>"/></td>
                                                            <td><?=$this->TypeBien->typ_image?></td>
                                                            <td style="width: 45%;"><input type="text" id="commentaires" value="<?=$this->TypeBien->typ_commentaires?>" style="width: 100%;"/></td>
                                                            <td>
                                                                <div class="form-check form-switch">
                                                                    <input type="checkbox" value="1" name="statut" role="switch"  class="form-check-input" id="statut" <?=($this->TypeBien->typ_actif==1 ? 'checked' : '')?> style="width: 40px;height: 20px;"/>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <button type="button" class="btn btn-danger mb-3" id="updateTypImmo" style="height: 25px;line-height: 10px;padding: 5px;font-size: 12px;">Valider</button>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <?php } ?>
                                </div>
                                <div class="row" style="padding: 5px;margin-bottom: 15px;font-size: 9pt;">
                                    <div class="col-6">
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="text-align: center;font-style: italic;border-top:1px solid black;border-bottom: 1px solid black;background: #DEE2E6;">
                                            Auteur
                                        </div>
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-top: 5px;margin-bottom: 10px">
                                            <div class="row">
                                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12" style="padding-top: 5px;">
                                                    <div class="divLabel">Prénom :</div>  <label><?=$this->Annonce->mem_prenom?></label><br/>
                                                    <div class="divLabel">Nom :</div>    <label><?=$this->Annonce->mem_nom?></label><br/> 
                                                </div>
                                                <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12" style="padding-top: 5px;">
                                                    <div class="divLabel">Email :</div>  <label><?=$this->Annonce->mem_email?></label><br/>
                                                    <div class="divLabel">Téléphones :</div>    <label><?=$this->Annonce->ann_numero1. (!empty($this->Annonce->ann_numero2) ? ' / '.$this->Annonce->ann_numero1 : '')?></label><br/> 
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="text-align: center;font-style: italic;border-top:1px solid black;border-bottom: 1px solid black;background: #DEE2E6;">
                                            Annonce
                                        </div>
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-top: 5px;">
                                            <div class="divLabel">Nature de l'annonce : </div> <label><?=$this->Annonce->nat_libelle?></label><br/>
                                            <div class="divLabel">Type de bien : </div> <label><?=$this->Annonce->typ_libelle?></label><br/>
                                            <div class="divLabel">Titre de l'annonce : </div> <label><?=$this->Annonce->ann_libelle?></label><br/>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="text-align: center;font-style: italic;border-top:1px solid black;border-bottom: 1px solid black;background: #DEE2E6;">
                                            Prix
                                        </div>
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-top: 5px;margin-bottom: 10px">
                                            <div class="row">
                                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-top: 5px;">
                                                    <div class="divLabel">Montant minimum :</div>     <label><?=$this->Annonce->ann_montant_min?></label><br/>
                                                    <div class="divLabel">Montant maximum :</div>         <label><?=$this->Annonce->ann_montant_max?></label><br/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="text-align: center;font-style: italic;border-top:1px solid black;border-bottom: 1px solid black;background: #DEE2E6;">
                                            Localisation
                                        </div>
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-top: 5px;">
                                            <div class="divLabel">Région :</div>      <label><?=$this->Annonce->reg_libelle?></label><br/>
                                            <div class="divLabel">Ville :</div>        <label><?=$this->Annonce->vil_libelle?></label><br/>
                                            <div class="divLabel">Quartier :</div>         <label><?=$this->Annonce->qua_libelle?></label><br/>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <form method="post">
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="text-align: center;font-style: italic;border-top:1px solid black;border-bottom: 1px solid black;background: #DEE2E6;">
                                            Résumé de l'annonce
                                        </div>
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-top: 5px;">
                                            <textarea name="resume" class="resume" id="resume" style="width: 100%;"><?=$this->Annonce->resume?></textarea>
                                        </div>
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="text-align: center;font-style: italic;border-top:1px solid black;border-bottom: 1px solid black;background: #DEE2E6;margin-top: 15px;">
                                            Description de l'annonce
                                        </div>
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-top: 5px;">
                                            <textarea name="description" class="description" id="description" style="width: 100%;"><?=$this->Annonce->description?></textarea>
                                        </div>
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top: 20px;padding-left: 10px;padding-right: 10px;">
                                            <div class="row">
                                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3" style="line-height: 30px;">
                                                    <div class="divLabel" style="color:red;font-size: 13px;">Annonce active</div>
                                                    <div class="form-switch">
                                                        <input type="checkbox" value="1" name="statut"  class="form-check-input" id="statut" <?=($this->Annonce->ann_actif==1 ? 'checked' : '')?> style="width: 40px;height: 20px;"/>
                                                    </div>
                                                </div>
                                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3" style="line-height: 25px;">
                                                    <div class="divLabel" style="width: 100%;color:red;font-size: 13px;">Date d'expiration calculée :</div><br/>      
                                                    <label><ul><li><?=$this->Annonce->expiration?></li></ul></label>
                                                </div>
                                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                                    <div class="divLabel" style="width: 100%;color:red;font-size: 13px;">Modifier la date d'expiration :</div> 
                                                    <input type="date" name="expiration" id="expiration"  class="form-control border-1 bg-light px-4" value="<?=$this->Annonce->expiration?>" style="height: 35px;">
                                                </div>
                                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3" style="line-height: 70px;">
                                                    <button class="btn" type="submit" style="background:var(--LookAndFeel);color:white;font-size: 11px;width: 100%;" onclick="">Valider et publier l'annonce</button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="importmap">
    {
        "imports": {
            "ckeditor5": "../../../public/ckeditor5/ckeditor5.js",
            "ckeditor5/": "../../../public/ckeditor5/"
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
                .create( document.querySelector('#resume' ), {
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
                .create( document.querySelector('#description' ), {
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