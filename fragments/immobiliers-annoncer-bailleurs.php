<style type="text/css">
    .holder {
        width: 100%;
        height: 145px;
        border: 1px solid black;
    }
    
    .imgAnn{
        width: 100%;
        height: 125px;
    }

    input[type="file"] {
        margin-top: 5px;
    }

</style>
<div class="col-12" style="padding: 20px;padding-top: 10px;padding-bottom: 10px;border: 1px solid var(--LookAndFeel);border-bottom:0px;background: #EDF1FF;">
    <div class="row" style="background: #fff;border: 1px dotted var(--LookAndFeel);padding-top: 10px;">
        <input type="hidden" name="nom_image" id="nom_image" value="<?=!empty($this->annonceForm->getImage()) ? $this->annonceForm->getImage() : ''?>"/>
        <div class="col-lg-8 col-md-8 col-sm-6 col-xs-12">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <fieldset>
                        <legend>Titre de l'annonce</legend>
                        <div class="mb-3">
                            <input type="text" name="ann_libelle" class="form-control" id="ann_libelle" placeholder="Libellé de votre annonce" value="<?=!empty($this->annonceForm->getAnn_libelle()) ? $this->annonceForm->getAnn_libelle() : ''?>" required>
                        </div>
                    </fieldset>
                </div>
                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="padding-top: 10px;">
                    <fieldset>
                        <legend>Nature annonce</legend>
                        <?php if($this->typeAnn=='location'){ ?>
                        <div class="form-check mb-2" style="line-height: 1.6rem;">
                            <input class="form-check-input" type="radio" name="ann_nature" id="natureLocation" value="1" checked>
                            <label class="form-check-label" for="natureLocation" style="border:none;"> Location </label>
                        </div>
                        <?php } if($this->typeAnn=='vente'){ ?>
                        <div class="form-check mb-2" style="line-height: 1.6rem;">
                            <input class="form-check-input" type="radio" name="ann_nature" id="natureVente" value="2" checked>
                            <label class="form-check-label" for="natureVente" style="border:none;"> Vente </label>
                        </div>
                        <?php } ?>
                    </fieldset>
                </div>
                <div class="col-lg-9 col-md-9 col-sm-9 col-xs-12" style="padding-top: 10px;">
                    <fieldset>
                        <legend>Localisation</legend>
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="height: 2.3rem;line-height: 1.6rem;">
                                <select name="ann_region" id="region" class="chosen-select px-4 mb-2" style="background: #fff;width: 100%;" requiered="true">
                                    <option value="0">--Régions--</option>
                                    <?php foreach ($this->Regions as $key=>$value){ ?>
                                        <option value="<?=$value->reg_ident?>" <?=($value->reg_ident==$this->annonceForm->getAnn_region()) ? 'selected' : ''?>><?=$value->reg_libelle?></option>
                                    <?php } ?>
                                </select>
                            </div>

                            <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12" style="height: 2.3rem;line-height: 1.6rem;">
                                <select name="ann_ville" id="ville" class="chosen-select px-4 mb-2" style="background: #fff;width: 100%;" onchange="document.getElementById('nouvelle_ville').value='';">
                                    <option value="0" selected>--Villes--</option>
                                </select>
                            </div>
                            <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12" style="height: 2.3rem;line-height: 1.6rem;">
                                <input type="text" name="ann_nouvelle_ville" id="nouvelle_ville" class="col form-control" value="<?=$this->annonceForm->getAnn_nouvelle_ville()?>" placeholder="Nouvelle villle" style="height: 30px;width: 100%;" onchange="document.getElementById('ville').selectedIndex = 0;document.getElementById('quartier').selectedIndex = 0;">
                            </div>


                            <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12" style="height: 2.3rem;line-height: 1.6rem;">
                                <select name="ann_quartier" id="quartier" class="chosen-select px-4 mb-2" style="background: #fff;width: 100%;" onchange="document.getElementById('nouveau_quartier').value='';">
                                    <option value="0" selected>--Quartiers--</option>
                                </select>
                            </div>
                            <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12" style="height: 2.3rem;line-height: 1.6rem;">
                                <input type="text" name="ann_nouveau_quartier" id="nouveau_quartier" class="col-6 form-control" value="<?=$this->annonceForm->getAnn_nouveau_quartier()?>" placeholder="Nouveau quartier" style="height: 30px;" onchange="document.getElementById('quartier').selectedIndex = 0;">
                            </div>
                        </div>
                    </fieldset>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-top: 10px;">
                    <fieldset>
                        <legend>Autres informations</legend>
                        <!--div class="mb-0 row">
                            <label for="ann_montant_min" class="col-sm-7 col-form-label">Montant minimum</label>
                            <div class="col-sm-5">
                                <input type="hidden" name="ann_montant_min" id="ann_montant_min" class="form-control"  value="<?//=$this->annonceForm->getAnn_montant_min()?>" required aria-describedby="Montnt minimum" style="height: 30px;width: 100%;margin-bottom: 0px;">
                            </div>
                        </div-->
                        <div class="mb-0 row">
                            <label for="ann_montant_max" class="col-sm-7 col-form-label">Montant</label>
                            <div class="col-sm-5">
                                <input type="number" name="ann_montant_max" id="ann_montant_max" class="form-control"  value="<?=$this->annonceForm->getAnn_montant_max()?>" required aria-describedby="Montnt maximum" style="height: 30px;width: 100%;margin-bottom: 0px;">
                            </div>
                        </div>
                        <div class="mb-0 row">
                            <label for="ann_montant_max" class="col-sm-7 col-form-label">Date publication</label>
                            <div class="col-sm-5">
                                <input type="date" name="ann_publication" id="ann_publication" class="form-control"  aria-describedby="date de publication" value="<?=!empty($this->annonceForm->getAnn_publication()) ? $this->annonceForm->getAnn_publication() : date('Y-m-d')?>" style="height: 30px;">
                            </div>
                        </div>
                    </fieldset>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-top: 10px;">
                    <fieldset>
                        <legend>Numéros de contact</legend>
                        <div class="mb-0 row">
                            <label for="ann_numero1" class="col-lg-5 col-md-5 col-sm-5 col-xs-5 col-form-label">N° Téléphone 1</label>
                            <div class="col-lg-7 col-md-7 col-sm-7 col-xs-7">
                                <input type="tel" name="ann_numero1" id="ann_numero1" class="form-control"  value="<?=$this->annonceForm->getAnn_numero1()?>" required aria-describedby="Téléphone 1" style="height: 30px;width: 100%;margin-bottom: 0px;">
                            </div>
                        </div>
                        <div class="mb-0 row">
                            <label for="ann_numero2" class="col-lg-5 col-md-5 col-sm-5 col-xs-5 col-form-label">N° Téléphone 2</label>
                            <div class="col-lg-7 col-md-7 col-sm-7 col-xs-7">
                                <input type="tel" name="ann_numero2" id="ann_numero2" class="form-control"  value="<?=$this->annonceForm->getAnn_numero2()?>" required aria-describedby="Téléphone 2" style="height: 30px;width: 100%;margin-bottom: 0px;">
                            </div>
                        </div>
                    </fieldset>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="form-group" style="width: 100%;line-height: 1.6rem;">
                        <label for="description" style="display: block;color:var(--LookAndFeel);">Images principale de l'annonce</label>
                        <div class="upload-btn-wrapper" style="width: 100%;">
                            <!--button class="btne" style="background:var(--LookAndFeel);color:white;float: right;width: 100%;font-size: 12px;" data-bs-toggle="modal" data-bs-target="#bibliotheque">Cliquez pour charger</button-->
                            <button class="btne" id="imgAnnBtn" style="width: 100%;background:var(--LookAndFeel);color:white;font-size: 12px;">Cliquez pour charger</button>
                            <input id="fileToUpload" name="fileToUpload[]" type="file" class="file" data-show-preview="ture" accept="image/*" required="true"/>
                        </div>
                    </div>
                    <div class="mainImage" style="max-height: 130px;min-height: 130px;text-align: center;font-size: 12px;font-style: italic;border:1px #e9ecef inset;padding: 2px">
                        <!--vous charger l'image d'ullistration pour créer l'annonce-->
                        <img class="imgAnn img-thumbnail" id="imgPreview" src="<?=empty($this->imagesAnnonces['m-image']) ? '#' : $this->imagesAnnonces['m-image']?>" alt="Pour créer l'annonce, vous devez charger une image d'illustration"/>
                    </div>
                </div>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="form-group" style="width: 100%;line-height: 1.6rem;">
                    <label for="descriptionx">Autres images de l'annonce</label>
                    <div class="upload-btn-wrapper" style="width: 100%;">
                        <button class="btne" class="vignette" style="width: 100%;background:var(--LookAndFeel);color:white;font-size: 12px;">Cliquez pour charger</button>
                        <input id="vignetteToUpload" name="vignetteToUpload[]" type="file" class="file" data-show-preview="false" accept="image/*"  required="true" multiple/>
                    </div>
                    <div id="preview-container" style="max-height: 130px;min-height: 130px;text-align: center;font-size: 12px;font-style: italic;border:1px #e9ecef inset;padding: 2px;vertical-align: middle;overflow: auto;">
                        <?php if(sizeof($this->imagesAnnonces['v-image'])>0) { ?>
                            <?php foreach($this->imagesAnnonces['v-image'] as $k=>$v){ ?>
                                <img src="<?=$v?>" class="img-thumbnail" style="height: 145px;"/>
                            <?php } ?>
                        <?php } else { ?>
                            Vous devez charger des images pour permettre aux utilisateurs de se faire une idée de votre bien immobilier
                        <?php } ?>
                    </div>
                    
                </div>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="form-group" style="width: 100%;line-height: 1.6rem;">
                    <label for="descriptionx">Documents liés au bien immobilier</label>
                    <div class="upload-btn-wrapper" style="width: 100%;">
                        <button class="btne" class="vignette" style="width: 100%;background:var(--LookAndFeel);color:white;font-size: 12px;"><?=sizeof($this->imagesAnnonces['d-image'])>0 ? 'Documments déja chargés, ciquez pour changer' : 'Cliquez pour charger'?></button>
                        <input id="documentToUpload" name="documentToUpload[]" type="file" class="file" data-show-preview="false" accept=".pdf,.png,.jpeg,.jpg" multiple/>
                    </div>
                </div>
            </div>
        </div>
        
        
        

        
        
        
    </div>
</div>
  <script>
$(document).ready(() => {
            const photoInp = $("#fileToUpload");
            //const photoVig = $("#vignetteToUpload");
            let file;

            $('#imgAnnBtn').click((e)=>{
                e.preventDefault();
                if(file){
                    alert("The image is uploaded successfully!!");
                }
                else{
                    alert("Please select a Image first!!");
                }
            });

            photoInp.change(function (e) {
                file = this.files[0];
                if (file) {
                    let reader = new FileReader();
                    reader.onload = function (event) {
                        $("#imgPreview")
                            .attr("src", event.target.result);
                    };
                    reader.readAsDataURL(file);
                }
            });
            
            $("#vignetteToUpload").on("change", function(){
                var files = $(this)[0].files;
                $("#preview-container").empty();
                if(files.length > 0){
                    for(var i = 0; i < files.length; i++){
                        var reader = new FileReader();
                        reader.onload = function(e){
                            $("<div class='preview'><img src='" + e.target.result + "' class='img-thumbnail' style='height: 250px;'></div>").appendTo("#preview-container");
                        };
                        reader.readAsDataURL(files[i]);
                    }
                }
            });
            $("#preview-container").on("click", ".delete", function(){
                    $(this).parent(".preview").remove();
                    $("#vignetteToUpload").val(""); // Clear input value if needed
                });
            });
    </script>