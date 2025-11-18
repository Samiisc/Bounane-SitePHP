<div class="row g-5" style="">
    
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 wow fadeInUp" data-wow-delay="0.5s">
        <div class="h-50">
            
            <div class="row g-4 mb-2">

                <div class="col-lg-4 col-md-6 mb-2">
                    <div class="destination-item position-relative overflow-hidden mb-2" style="border:1px solid var(--LookAndFeel);">
                        <img class="img-fluid" src="<?=$app->getImage('cle_en_main.jpg')?>" alt="" style="height: 120px !important;">
                        <a class="destination-overlay text-white text-decoration-none" href="<?=$app->getLink('immobiliers','demande-de-services',array('PParam'=>array('location')))?>" style="text-align: center;font-size:12px;">
                            <h6 class="text-white" style="margin-bottom: 0px;">Location</h6>
                            <span>Contrat de location</span>
                        </a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-2">
                    <div class="destination-item position-relative overflow-hidden mb-2" style="border:1px solid var(--LookAndFeel);">
                        <img class="img-fluid" src="<?=$app->getImage('contrat_gerance.jpg')?>" alt="" style="height: 120px !important;">
                        <a class="destination-overlay text-white text-decoration-none" href="<?=$app->getLink('immobiliers','demande-de-services',array('PParam'=>array('gerance')))?>" style="text-align: center;font-size:12px;">
                            <h6 class="text-white" style="margin-bottom: 0px;">Gérance</h6>
                            <span>Contrat de gestion</span>
                        </a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-2">
                    <div class="destination-item position-relative overflow-hidden mb-2" style="border:1px solid var(--LookAndFeel);">
                        <img class="img-fluid" src="<?=$app->getImage('contrat_gerance.jpg')?>" alt="" style="height: 120px !important;">
                        <a class="destination-overlay text-white text-decoration-none" href="<?=$app->getLink('immobiliers','demande-de-services',array('PParam'=>array('transaction')))?>" style="text-align: center;font-size:12px;">
                            <h6 class="text-white" style="margin-bottom: 0px;">Transaction</h6>
                            <span>Services de notaire</span>
                        </a>
                    </div>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top: 0px;">
                    <div class="row">
                        <div class="col-sm-4">
                            <div style="font-weight: bold;">Ligne fixe</div>
                            <h6 class="text-primary mb-0" style="font-size: 14px;">
                                <span class="bi bi-telephone-forward-fill" style="color:var(--LookAndFeel);"></span> +<?=$this->FContacts->Fixe?>
                            </h6>
                        </div>
                        <div class="col-sm-4">
                            <div style="font-weight: bold;">Ligne mobile</div>
                            <h6 class="text-primary mb-0" style="font-size: 14px;">
                                <span class="bi bi-phone-fill" style="color:var(--LookAndFeel);"></span> +<?=$this->FContacts->Mobile?>
                            </h6>
                        </div>
                        <div class="col-sm-4">
                            <div style="font-weight: bold;">Whatsapp</div>
                            <h6 class="text-primary mb-0" style="font-size: 14px;">
                                <span class="bi bi-whatsapp" style="color:var(--LookAndFeel);"></span> +<?=$this->FContacts->Whatsapp?>
                            </h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top: 10px;">
                        <div style="border:1px solid var(--LookAndFeel);padding: 20px;text-align: justify;">
                            <div class="row">
                                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" style="">
                                    <img src="<?=$app->getImage('logo.jpg')?>" alt="Logo" style="max-height: 68px;width: 100%;border-radius: 10px;margin-top: 5px;"/>
                                </div>
                                <div class="col-lg-8 col-md-8 col-sm-6 col-xs-12" style="text-align: center;font-size: 10px;">
                                    CABINET DE PRESTATION DE SERVICES <br/>
                                    ----------------------- <br/>
                                    PREINSCRIPTIONS DANS LES ECOLES ET UNIVERSITES <br/>
                                    TRANSACTION IMMOBILIERE -  GENIE CIVIL – TRANSPORT ROUTIER – TRANSFERT D’ARGENT <br/>
                                    AUBERGE – HOTELLERIE – RESTAURATION – AVICULTURE – COMMERCE IMPORT-EXPORT <br/>
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-left: 0px;padding-right: 0px;">
                                    <hr style="color: gray;"/>
                                </div>

                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="line-height: 50px;font-weight: bold;text-align: center;font-size: 22px;text-transform: uppercase;border:1px ridge #e5e5e5;">
                                    Fiche de déclaration de biens immobiliers en vente ou à louer
                                </div>
                                <form method="post" id="ImmobiliersFormFicheDeclaration">
                                    <input type="hidden" name="formName" value="ImmobiliersFormFicheDeclaration"/>
                                    <?php if(sizeof($this->ImmobiliersFormFicheDeclaration->getValidator()->getErrors())>0) { ?>
                                        <div class="col-lg-12" style="margin-top: 15px;">
                                            <div class="row"> 
                                                <div class="col-lg-12">
                                                    <div id="login-alert" class="alert alert-danger col-sm-12" style="font-weight: lighter;font-size: 12pt;">
                                                        <ul style="line-height: 20px;"> <?php foreach ($this->ImmobiliersFormFicheDeclaration->getValidator()->getErrors() as $champ=>$errItem) { echo '<li style="color:#D10024 !important;">'.$champ.' : '.$errItem.'</li>'; }?> </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php } ?>
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-top: 20px;line-height: 30px;font-size: 12px;">
                                        <fieldset>
                                            <legend>Civilité bailleur</legend>
                                            <div class="row">
                                                <div class="col-lg-4">
                                                    <div class="row">
                                                        <label for="bailleur_prenom" class="col-lg-4 col-md-4 col-sm-5 col-xs-12 col-form-label">Prénom</label>
                                                        <div class="col-lg-8 col-md-8 col-sm-7 col-xs-12">
                                                            <input type="text" name="bailleur_prenom" id="bailleur_prenom" class="form-control"  value="<?=$this->ImmobiliersFormFicheDeclaration->getDec_bailleur_prenom()?>" required aria-describedby="Prénom" style="height: 33px;margin-bottom: 0px;width: 100%;">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4">
                                                    <div class="row">
                                                        <label for="bailleur_nom" class="col-lg-4 col-md-4 col-sm-5 col-xs-12 col-form-label">Nom</label>
                                                        <div class="col-lg-8 col-md-8 col-sm-7 col-xs-12">
                                                            <input type="text" name="bailleur_nom" id="bailleur_nom" class="form-control"  value="<?=$this->ImmobiliersFormFicheDeclaration->getDec_bailleur_nom()?>" required aria-describedby="Nom" style="height: 33px;margin-bottom: 0px;width: 100%;">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4">&nbsp;</div>
                                                <div class="col-lg-4">
                                                    <div class="row">
                                                        <label for="bailleur_date_naissance" class="col-lg-4 col-md-4 col-sm-5 col-xs-12 col-form-label">Né le</label>
                                                        <div class="col-lg-8 col-md-8 col-sm-7 col-xs-12">
                                                            <input type="date" name="bailleur_date_naissance" id="bailleur_date_naissance" class="form-control"  value="<?=$this->ImmobiliersFormFicheDeclaration->getDec_bailleur_date_naissance()?>" required aria-describedby="Date naissance" style="height: 33px;margin-bottom: 0px;width: 100%;">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4">
                                                    <div class="row">
                                                        <label for="bailleur_lieu_naissance" class="col-lg-4 col-md-4 col-sm-5 col-xs-12 col-form-label">Lieu</label>
                                                        <div class="col-lg-8 col-md-8 col-sm-7 col-xs-12">
                                                            <input type="text" name="bailleur_lieu_naissance" id="bailleur_lieu_naissance" class="form-control"  value="<?=$this->ImmobiliersFormFicheDeclaration->getDec_bailleur_lieu_naissance()?>" required aria-describedby="Lieu naissance" style="height: 33px;margin-bottom: 0px;width: 100%;">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4">
                                                    <div class="row">
                                                        <label for="bailleur_numero_identite" class="col-lg-4 col-md-4 col-sm-5 col-xs-12 col-form-label">Numéro d'identité</label>
                                                        <div class="col-lg-8 col-md-8 col-sm-7 col-xs-12">
                                                            <input type="text" name="bailleur_numero_identite" id="bailleur_numero_identite" class="form-control"  value="<?=$this->ImmobiliersFormFicheDeclaration->getDec_bailleur_numero_identite()?>" required aria-describedby="Numéro identité" style="height: 33px;margin-bottom: 0px;width: 100%;">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </fieldset>
                                        <fieldset>
                                            <legend>Adresses bailleur</legend>
                                            <div class="row">
                                                <div class="col-lg-4">
                                                    <div class="row">
                                                        <label for="bailleur_adresse" class="col-lg-4 col-md-4 col-sm-5 col-xs-12 col-form-label">Adresse</label>
                                                        <div class="col-lg-8 col-md-8 col-sm-7 col-xs-12">
                                                            <input type="text" name="bailleur_adresse" id="bailleur_adresse" class="form-control"  value="<?=$this->ImmobiliersFormFicheDeclaration->getDec_bailleur_adresse()?>" required aria-describedby="Adresse" style="height: 33px;margin-bottom: 0px;width: 100%;">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4">
                                                    <div class="row">
                                                        <label for="bailleur_adresse_email" class="col-lg-4 col-md-4 col-sm-5 col-xs-12 col-form-label">E-mail</label>
                                                        <div class="col-lg-8 col-md-8 col-sm-7 col-xs-12">
                                                            <input type="email" name="bailleur_adresse_email" id="bailleur_adresse_email" class="form-control"  value="<?=$this->ImmobiliersFormFicheDeclaration->getDec_bailleur_adresse_email()?>" required aria-describedby="Adresse email" style="height: 33px;margin-bottom: 0px;width: 100%;">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4">
                                                    <div class="row">
                                                        <label for="bailleur_telephone" class="col-lg-4 col-md-4 col-sm-5 col-xs-12 col-form-label">Téléphone</label>
                                                        <div class="col-lg-8 col-md-8 col-sm-7 col-xs-12">
                                                            <input type="tel" name="bailleur_telephone" id="bailleur_telephone" class="form-control"  value="<?=$this->ImmobiliersFormFicheDeclaration->getDec_bailleur_telephone()?>" required aria-describedby="Numéro téléphone" style="height: 33px;margin-bottom: 0px;width: 100%;">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </fieldset>
                                        <fieldset>
                                            <legend>Autres contacts bailleur (Personne contac 1)</legend>
                                            <div class="row">
                                                <div class="col-lg-4">
                                                    <div class="row">
                                                        <label for="bailleur_contact1_prenom" class="col-lg-4 col-md-4 col-sm-5 col-xs-12 col-form-label">Prénom & nom</label>
                                                        <div class="col-lg-8 col-md-8 col-sm-7 col-xs-12">
                                                            <input type="text" name="bailleur_contact1_prenom" id="bailleur_contact1_prenom" class="form-control"  value="<?=$this->ImmobiliersFormFicheDeclaration->getDec_bailleur_contact1_prenom()?>" aria-describedby="Nom et prénom" style="height: 33px;margin-bottom: 0px;width: 100%;">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4">
                                                    <div class="row">
                                                        <label for="bailleur_contact1_telephone" class="col-lg-4 col-md-4 col-sm-5 col-xs-12 col-form-label">Téléphone</label>
                                                        <div class="col-lg-8 col-md-8 col-sm-7 col-xs-12">
                                                            <input type="tel" name="bailleur_contact1_telephone" id="bailleur_contact1_telephone" class="form-control"  value="<?=$this->ImmobiliersFormFicheDeclaration->getDec_bailleur_contact1_telephone()?>" aria-describedby="Téléphone" style="height: 33px;margin-bottom: 0px;width: 100%;">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4">
                                                    <div class="row">
                                                        <label for="bailleur_contact1_parente" class="col-lg-4 col-md-4 col-sm-5 col-xs-12 col-form-label">Lien parenté</label>
                                                        <div class="col-lg-8 col-md-8 col-sm-7 col-xs-12">
                                                            <input type="text" name="bailleur_contact1_parente" id="bailleur_contact1_parente" class="form-control"  value="<?=$this->ImmobiliersFormFicheDeclaration->getDec_bailleur_contact1_parente()?>" aria-describedby="Lien parenté" style="height: 33px;margin-bottom: 0px;width: 100%;">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4">
                                                    <div class="row">
                                                        <label for="bailleur_contact1_adresse" class="col-lg-4 col-md-4 col-sm-5 col-xs-12 col-form-label">Adresse</label>
                                                        <div class="col-lg-8 col-md-8 col-sm-7 col-xs-12">
                                                            <input type="text" name="bailleur_contact1_adresse" id="bailleur_contact1_adresse" class="form-control"  value="<?=$this->ImmobiliersFormFicheDeclaration->getDec_bailleur_contact1_adresse()?>" aria-describedby="Adresse" style="height: 33px;margin-bottom: 0px;width: 100%;"/>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </fieldset>
                                        <fieldset>
                                            <legend>Autres contacts bailleur (Personne contac 2)</legend>
                                            <div class="row">
                                                <div class="col-lg-4">
                                                    <div class="row">
                                                        <label for="bailleur_contact2_prenom" class="col-lg-4 col-md-4 col-sm-5 col-xs-12 col-form-label">Prénom & nom</label>
                                                        <div class="col-lg-8 col-md-8 col-sm-7 col-xs-12">
                                                            <input type="text" name="bailleur_contact2_prenom" id="bailleur_contact2_prenom" class="form-control"  value="<?=$this->ImmobiliersFormFicheDeclaration->getDec_bailleur_contact2_prenom()?>" aria-describedby="Nom et prénom" style="height: 33px;margin-bottom: 0px;width: 100%;"/>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4">
                                                    <div class="row">
                                                        <label for="bailleur_contact2_telephone" class="col-lg-4 col-md-4 col-sm-5 col-xs-12 col-form-label">Téléphone</label>
                                                        <div class="col-lg-8 col-md-8 col-sm-7 col-xs-12">
                                                            <input type="tel" name="bailleur_contact2_telephone" id="bailleur_contact2_telephone" class="form-control"  value="<?=$this->ImmobiliersFormFicheDeclaration->getDec_bailleur_contact2_telephone()?>" aria-describedby="Téléphone" style="height: 33px;margin-bottom: 0px;width: 100%;"/>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4">
                                                    <div class="row">
                                                        <label for="bailleur_contact2_parente" class="col-lg-4 col-md-4 col-sm-5 col-xs-12 col-form-label">Lien parenté</label>
                                                        <div class="col-lg-8 col-md-8 col-sm-7 col-xs-12">
                                                            <input type="text" name="bailleur_contact2_parente" id="bailleur_contact2_parente" class="form-control"  value="<?=$this->ImmobiliersFormFicheDeclaration->getDec_bailleur_contact2_parente()?>" aria-describedby="Lien parenté" style="height: 33px;margin-bottom: 0px;width: 100%;"/>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4">
                                                    <div class="row">
                                                        <label for="bailleur_contact2_adresse" class="col-lg-4 col-md-4 col-sm-5 col-xs-12 col-form-label">Adresse</label>
                                                        <div class="col-lg-8 col-md-8 col-sm-7 col-xs-12">
                                                            <input type="text" name="bailleur_contact2_adresse" id="bailleur_contact2_adresse" class="form-control"  value="<?=$this->ImmobiliersFormFicheDeclaration->getDec_bailleur_contact2_adresse()?>" aria-describedby="Adresse" style="height: 33px;margin-bottom: 0px;width: 100%;"/>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </fieldset>
                                        <fieldset>
                                            <legend>Informations immobilières</legend>
                                            <div class="row">
                                                <div class="col-lg-2">
                                                    <label for="operation_type" class="col-form-label">Opération</label>
                                                    <select class="chosen-select" name="operation_type" id="operation_type" style="height: 30px;width: 100%;">
                                                        <?php foreach ($this->Operations as $k=>$v) {?>
                                                            <option value="<?=$v->nat_ident?>" <?=($v->nat_ident==$this->ImmobiliersFormFicheDeclaration->getDec_operation_type()) ? 'selected' : ''?>><?=$v->nat_libelle?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                                <div class="col-lg-2">
                                                    <label for="immobilier_type" class="col-form-label">Type de bien</label>
                                                    <select class="chosen-select" name="immobilier_type" id="immobilier_type" style="height: 30px;width: 100%;">
                                                        <?php foreach ($this->Immobiliers as $k=>$v) {?>
                                                            <option value="<?=$v->typ_ident?>" <?=($v->typ_ident==$this->ImmobiliersFormFicheDeclaration->getDec_immobilier_type()) ? 'selected' : ''?>><?=$v->typ_libelle?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                                <div class="col-lg-2">
                                                    <label for="immobilier_dimension" class="col-form-label">Dimensions</label>
                                                    <input type="number" name="immobilier_dimension" id="immobilier_dimension" class="form-control" value="<?=$this->ImmobiliersFormFicheDeclaration->getDec_immobilier_dimension()?>"  min="0" value="0" required aria-describedby="Superficie" style="height: 30px;margin-bottom: 0px;width:80%;display: inline-block;"/> m<sup>2</sup>
                                                </div>
                                                <div class="col-lg-2">
                                                    <label for="immobilier_etat" class="col-form-label">Etat du bien</label>
                                                    <select class="chosen-select" name="immobilier_etat" id="immobilier_etat" aria-describedby="état du bien"  style="height: 30px;width: 100%;">
                                                        <option value="Vide" <?=($this->ImmobiliersFormFicheDeclaration->getDec_immobilier_etat()=='Vide') ? 'selected' : ''?>>Vide</option>
                                                        <option value="Finition" <?=($this->ImmobiliersFormFicheDeclaration->getDec_immobilier_type()=='Finition') ? 'selected' : ''?>>En finition</option>
                                                        <option value="Construction" <?=($this->ImmobiliersFormFicheDeclaration->getDec_immobilier_type()=='Construction') ? 'selected' : ''?>>En construction</option>
                                                    </select>
                                                </div>
                                                <div class="col-lg-4">
                                                    <label for="immobilier_autre_pieces" class="col-form-label">Autres pièces du bien</label>
                                                    <input type="text" name="immobilier_autre_pieces" id="immobilier_autre_pieces" class="form-control"  value="<?=$this->ImmobiliersFormFicheDeclaration->getDec_immobilier_autre_pieces()?>" aria-describedby="Autres pièces" style="height: 33px;margin-bottom: 0px;width: 100%;"/>
                                                </div>
                                                <div class="col-lg-1 col-md-2 col-sm-3 col-xs-12">
                                                    <label for="immobilier_nbr_chambre" class="col-form-label">Chambres</label>
                                                    <input type="number" name="immobilier_nbr_chambre" id="immobilier_nbr_chambre" value="<?=$this->ImmobiliersFormFicheDeclaration->getDec_immobilier_nbr_chambre()?>" class="form-control"  min="0" value="0" aria-describedby="Nombre de chambres" style="height: 30px;margin-bottom: 0px;width:80%;display: inline-block;"/>
                                                </div>
                                                <div class="col-lg-1 col-md-2 col-sm-3 col-xs-12">
                                                    <label for="immobilier_nbr_salons" class="col-form-label">Salons</label>
                                                    <input type="number" name="immobilier_nbr_salons" id="immobilier_nbr_salons" value="<?=$this->ImmobiliersFormFicheDeclaration->getDec_immobilier_nbr_salons()?>" class="form-control"  min="0" value="0" aria-describedby="Nombre de salons" style="height: 30px;margin-bottom: 0px;width:80%;display: inline-block;"/>
                                                </div>
                                                <div class="col-lg-1 col-md-2 col-sm-3 col-xs-12">
                                                    <label for="immobilier_nbr_toilettes" class="col-form-label">Toilettes</label>
                                                    <input type="number" name="immobilier_nbr_toilettes" id="immobilier_nbr_toilettes" value="<?=$this->ImmobiliersFormFicheDeclaration->getDec_immobilier_nbr_toilettes()?>" class="form-control"  min="0" value="0" aria-describedby="Nombre de toilettes" style="height: 30px;margin-bottom: 0px;width:80%;display: inline-block;"/>
                                                </div>
                                                <div class="col-lg-1 col-md-2 col-sm-3 col-xs-12">
                                                    <label for="immobilier_nbr_cuisines" class="col-form-label">Cuisines</label>
                                                    <input type="number" name="immobilier_nbr_cuisines" id="immobilier_nbr_cuisines" value="<?=$this->ImmobiliersFormFicheDeclaration->getDec_immobilier_nbr_cuisines()?>" class="form-control"  min="0" value="0" aria-describedby="Nombre de toilettes" style="height: 30px;margin-bottom: 0px;width:80%;display: inline-block;"/>
                                                </div>
                                                <div class="col-lg-1 col-md-2 col-sm-3 col-xs-12">
                                                    <label for="immobilier_nbr_balcons" class="col-form-label">Balcons</label>
                                                    <input type="number" name="immobilier_nbr_balcons" id="immobilier_nbr_balcons" value="<?=$this->ImmobiliersFormFicheDeclaration->getDec_immobilier_nbr_balcons()?>" class="form-control"  min="0" value="0" aria-describedby="Nombre de toilettes" style="height: 30px;margin-bottom: 0px;width:80%;display: inline-block;"/>
                                                </div>
                                                <div class="col-lg-1 col-md-2 col-sm-3 col-xs-12">
                                                    <label for="immobilier_nbr_cours" class="col-form-label">Cours</label>
                                                    <input type="number" name="immobilier_nbr_cours" id="immobilier_nbr_cours" value="<?=$this->ImmobiliersFormFicheDeclaration->getDec_immobilier_nbr_cours()?>" class="form-control"  min="0" value="0" aria-describedby="Nombre de cours" style="height: 30px;margin-bottom: 0px;width:80%;display: inline-block;"/>
                                                </div>
                                                <div class="col-lg-1 col-md-2 col-sm-3 col-xs-12">
                                                    <label for="immobilier_nbr_piscines" class="col-form-label">Piscines</label>
                                                    <input type="number" name="immobilier_nbr_piscines" id="immobilier_nbr_piscines" value="<?=$this->ImmobiliersFormFicheDeclaration->getDec_immobilier_nbr_piscines()?>" class="form-control"  min="0" value="0" aria-describedby="Nombre de piscines" style="height: 30px;margin-bottom: 0px;width:80%;display: inline-block;"/>
                                                </div>
                                                <div class="col-lg-1 col-md-2 col-sm-3 col-xs-12">
                                                    <label for="immobilier_nbr_jardins" class="col-form-label">Jardins</label>
                                                    <input type="number" name="immobilier_nbr_jardins" id="immobilier_nbr_jardins" value="<?=$this->ImmobiliersFormFicheDeclaration->getDec_immobilier_nbr_jardins()?>" class="form-control"  min="0" value="0" aria-describedby="Nombre de jardins" style="height: 30px;margin-bottom: 0px;width:80%;display: inline-block;"/>
                                                </div>
                                                <div class="col-lg-1 col-md-2 col-sm-3 col-xs-12">
                                                    <label for="immobilier_nbr_terrasses" class="col-form-label">Terrasses</label>
                                                    <input type="number" name="immobilier_nbr_terrasses" id="immobilier_nbr_terrasses" value="<?=$this->ImmobiliersFormFicheDeclaration->getDec_immobilier_nbr_terrasses()?>" class="form-control"  min="0" value="0" aria-describedby="Nombre de terrasses" style="height: 30px;margin-bottom: 0px;width:80%;display: inline-block;">
                                                </div>
                                                <div class="col-lg-1 col-md-2 col-sm-3 col-xs-12">
                                                    <label for="immobilier_nbr_garages" class="col-form-label">Garages</label>
                                                    <input type="number" name="immobilier_nbr_garages" id="immobilier_nbr_garages" value="<?=$this->ImmobiliersFormFicheDeclaration->getDec_immobilier_nbr_garages()?>" class="form-control"  min="0" value="0" aria-describedby="Nombre de garages" style="height: 30px;margin-bottom: 0px;width:80%;display: inline-block;"/>
                                                </div>
                                                <div class="col-lg-1 col-md-2 col-sm-3 col-xs-12">
                                                    <label for="immobilier_nbr_parkins" class="col-form-label">Parkings</label>
                                                    <input type="number" name="immobilier_nbr_parkins" id="immobilier_nbr_parkins" value="<?=$this->ImmobiliersFormFicheDeclaration->getDec_immobilier_nbr_parkins()?>" class="form-control"  min="0" value="0" aria-describedby="Nombre de parkins" style="height: 30px;margin-bottom: 0px;width:80%;display: inline-block;"/>
                                                </div>
                                                <div class="col-lg-1 col-md-2 col-sm-3 col-xs-12">
                                                    <label for="immobilier_nbr_caves" class="col-form-label">Caves</label>
                                                    <input type="number" name="immobilier_nbr_caves" id="immobilier_nbr_caves" value="<?=$this->ImmobiliersFormFicheDeclaration->getDec_immobilier_nbr_caves()?>" class="form-control"  min="0" value="0" aria-describedby="Nombre de caves" style="height: 30px;margin-bottom: 0px;width:80%;display: inline-block;"/>
                                                </div>
                                                <div class="col-lg-12">
                                                    <label for="immobilier_lieu" class="col-form-label">Localisation du bien</label>
                                                    <input type="text" name="immobilier_lieu" id="immobilier_lieu" class="form-control"  value="<?=$this->ImmobiliersFormFicheDeclaration->getDec_immobilier_lieu()?>" required aria-describedby="Localisation" style="height: 33px;margin-bottom: 0px;width: 100%;"/>
                                                </div>
                                            </div>
                                        </fieldset>
                                        <fieldset>
                                            <legend>Equipements en commun</legend>
                                            <div class="row">
                                                <div class="col-lg-2 form-check" style="border: 0px solid gray;">
                                                    <label for="immobilier_chauffage" class="col-form-label" style="display: inline-block;">Chauffage</label>
                                                    <label class="switch" style="float: right;margin-top: 7px;">
                                                        <input type="checkbox" value="1" name="immobilier_chauffage" id="immobilier_chauffage" <?=($this->ImmobiliersFormFicheDeclaration->getDec_immobilier_chauffage()==1) ? 'checked' : ''?>/>
                                                        <span class="slider"></span>
                                                    </label>
                                                </div>
                                                <div class="col-lg-2 form-check" style="border: 0px solid gray;">
                                                    <label for="immobilier_eau" class="col-form-label" style="display: inline-block;">Eau</label>
                                                    <label class="switch" style="float: right;margin-top: 7px;">
                                                        <input type="checkbox" value="1" name="immobilier_eau" id="immobilier_eau" <?=($this->ImmobiliersFormFicheDeclaration->getDec_immobilier_eau()==1) ? 'checked' : ''?>/>
                                                        <span class="slider"></span>
                                                    </label>
                                                </div>
                                                <div class="col-lg-2 form-check" style="border: 0px solid gray;">
                                                    <label for="immobilier_electricite" class="col-form-label" style="display: inline-block;">Electricité</label>
                                                    <label class="switch" style="float: right;margin-top: 7px;">
                                                        <input type="checkbox" value="1" name="immobilier_electricite" id="immobilier_electricite" <?=($this->ImmobiliersFormFicheDeclaration->getDec_immobilier_electricite()==1) ? 'checked' : ''?>/>
                                                        <span class="slider"></span>
                                                    </label>
                                                </div>
                                                <div class="col-lg-2 form-check" style="border: 0px solid gray;">
                                                    <label for="immobilier_antenne" class="col-form-label" style="display: inline-block;">Antenne TV</label>
                                                    <label class="switch" style="float: right;margin-top: 7px;">
                                                        <input type="checkbox" value="1" name="immobilier_antenne" id="immobilier_antenne" <?=($this->ImmobiliersFormFicheDeclaration->getDec_immobilier_antenne()==1) ? 'checked' : ''?>/>
                                                        <span class="slider"></span>
                                                    </label>
                                                </div>
                                                <div class="col-lg-2 form-check" style="border: 0px solid gray;">
                                                    <label for="immobilier_interphone" class="col-form-label" style="display: inline-block;">Interphone</label>
                                                    <label class="switch" style="float: right;margin-top: 7px;">
                                                        <input type="checkbox" value="1" name="immobilier_interphone" id="immobilier_interphone" <?=($this->ImmobiliersFormFicheDeclaration->getDec_immobilier_interphone()==1) ? 'checked' : ''?>/>
                                                        <span class="slider"></span>
                                                    </label>
                                                </div>
                                                <div class="col-lg-2 form-check" style="border: 0px solid gray;">
                                                    <label for="immobilier_ascenseur" class="col-form-label" style="display: inline-block;">Ascenseur</label>
                                                    <label class="switch" style="float: right;margin-top: 7px;">
                                                        <input type="checkbox" value="1" name="immobilier_ascenseur" id="immobilier_ascenseur" <?=($this->ImmobiliersFormFicheDeclaration->getDec_immobilier_ascenseur()==1) ? 'checked' : ''?>/>
                                                        <span class="slider"></span>
                                                    </label>
                                                </div>
                                                <div class="col-lg-2 form-check" style="border: 0px solid gray;">
                                                    <label for="immobilier_garage" class="col-form-label" style="display: inline-block;">Garage</label>
                                                    <label class="switch" style="float: right;margin-top: 7px;">
                                                        <input type="checkbox" value="1" name="immobilier_garage" id="immobilier_garage" <?=($this->ImmobiliersFormFicheDeclaration->getDec_immobilier_garage()==1) ? 'checked' : ''?>/>
                                                        <span class="slider"></span>
                                                    </label>
                                                </div>
                                                <div class="col-lg-2 form-check" style="border: 0px solid gray;">
                                                    <label for="immobilier_parking" class="col-form-label" style="display: inline-block;">Parking</label>
                                                    <label class="switch" style="float: right;margin-top: 7px;">
                                                        <input type="checkbox" value="1" name="immobilier_parking" id="immobilier_parking" <?=($this->ImmobiliersFormFicheDeclaration->getDec_immobilier_parking()==1) ? 'checked' : ''?>/>
                                                        <span class="slider"></span>
                                                    </label>
                                                </div>
                                                <div class="col-lg-2 form-check" style="border: 0px solid gray;">
                                                    <label for="immobilier_gardien" class="col-form-label" style="display: inline-block;">Gardien</label>
                                                    <label class="switch" style="float: right;margin-top: 7px;">
                                                        <input type="checkbox" value="1" name="immobilier_gardien" id="immobilier_gardien" <?=($this->ImmobiliersFormFicheDeclaration->getDec_immobilier_gardien()==1) ? 'checked' : ''?>/>
                                                        <span class="slider"></span>
                                                    </label>
                                                </div>
                                            </div>
                                        </fieldset>
                                        <fieldset>
                                            <legend>Destination des locaux</legend>
                                            <div class="row">
                                                <div class="col-lg-3">
                                                    <input type="radio" name="immobilier_habitation" value="Habitation" id="immobilier_habitation" <?=($this->ImmobiliersFormFicheDeclaration->getDec_immobilier_habitation()=='Habitation') ? 'checked' : ''?> /> Habitation exclusivement
                                                </div>
                                                <div class="col-lg-2">
                                                    <input type="radio" name="immobilier_habitation" value="Vente" <?=($this->ImmobiliersFormFicheDeclaration->getDec_immobilier_habitation()=='Vente') ? 'checked' : ''?> id="immobilier_vente"/> En vente
                                                </div>
                                                <div class="col-lg-12">
                                                    <input type="radio" name="immobilier_habitation" value="Modulable" <?=($this->ImmobiliersFormFicheDeclaration->getDec_immobilier_habitation()=='Modulable') ? 'checked' : ''?> id="immobilier_vente"/> Habitation et exercice de la profession de 
                                                    <input type="text" name="immobilier_condition" value="<?=$this->ImmobiliersFormFicheDeclaration->getDec_immobilier_condition()?>" id="immobilier_condition" style="height: 20px;"/>
                                                    sous réserve de l'obtention par le locataire des autorisations administratives nécessaires et celui-ci s'interdisant 
                                                    d'exercer dans les lieux une activité industrielle ou commerciale.
                                                </div>
                                                <div class="col-lg-2">
                                                    <label for="immobilier_cout" class="col-form-label">Coût mensuel (FCFA)</label>
                                                    <input type="number" name="immobilier_cout" id="immobilier_cout" class="form-control"  min="0" value="<?=$this->ImmobiliersFormFicheDeclaration->getDec_immobilier_cout()?>" aria-describedby="Coût" style="height: 30px;margin-bottom: 0px;width:80%;display: inline-block;">
                                                </div>
                                                <div class="col-lg-4">
                                                    <label for="immobilier_cout_lettre" class="col-form-label">Montant en lettre </label>
                                                    <input type="text" name="immobilier_cout_lettre" id="immobilier_cout_lettre" class="form-control"  value="<?=$this->ImmobiliersFormFicheDeclaration->getDec_immobilier_cout_lettre()?>" aria-describedby="En lettre" style="height: 33px;margin-bottom: 0px;width: 100%;">
                                                </div>
                                                <div class="col-lg-3">
                                                    <label for="immobilier_nom_representant" class="col-form-label">Nom du représentant légal</label> 
                                                    <input type="text" name="immobilier_nom_representant" id="immobilier_nom_representant" class="form-control"  value="<?=$this->ImmobiliersFormFicheDeclaration->getDec_immobilier_nom_representant()?>" required aria-describedby="Nom du représentant" style="height: 33px;margin-bottom: 0px;width: 100%;">
                                                </div>
                                                <div class="col-lg-3">
                                                    <label for="immobilier_nom_bailleur" class="col-form-label">Nom du bailleur</label> 
                                                    <input type="text" name="immobilier_nom_bailleur" id="immobilier_nom_bailleur" class="form-control"  value="<?=$this->ImmobiliersFormFicheDeclaration->getDec_immobilier_nom_bailleur()?>" required aria-describedby="Nom du bailleur" style="height: 33px;margin-bottom: 0px;width: 100%;">
                                                </div>
                                            </div>
                                        </fieldset>
                                        <fieldset>
                                            <legend>Approbation</legend>
                                            <div class="row">
                                                <div class="col-lg-2">
                                                    <label for="operation_lieu" class="col-form-label">Fait à</label>
                                                    <select class="chosen-select" name="operation_lieu" id="operation_lieu" style="height: 30px;width: 100%;">
                                                        <?php foreach ($this->Regions as $k=>$v) {?>
                                                            <option value="<?=$v->reg_ident?>" <?=($this->ImmobiliersFormFicheDeclaration->getDec_operation_lieu()==$v->reg_ident) ? 'selected' : ''?>><?=$v->reg_libelle?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                                <div class="col-lg-2">
                                                    <label for="bailleur_date_op" class="col-form-label">Date</label>
                                                    <input type="date" name="bailleur_date_op" id="bailleur_date_op" class="form-control"  value="<?=$this->ImmobiliersFormFicheDeclaration->getDec_bailleur_date_op()?>" required aria-describedby="Date signature" style="height: 33px;margin-bottom: 0px;width: 100%;">
                                                </div>
                                                <div class="col-lg-2">
                                                    <div class="form-check" style="border: 0px solid gray;line-height: 20px;">
                                                        <label for="bailleur_approbation" class="col-form-label">Approbation</label><br/>
                                                        <label class="switch" style="margin-top: 7px;display: inline-block;">
                                                            <input type="checkbox" value="1" name="bailleur_approbation" id="bailleur_approbation" required aria-describedby="Approbation" <?=($this->ImmobiliersFormFicheDeclaration->getDec_bailleur_approbation()==1) ? 'checked' : ''?>>
                                                            <span class="slider"></span> 
                                                        </label> Lu et approuvé
                                                    </div>
                                                </div>
                                                <div class="col-lg-6" style="text-align: right;">
                                                    <input type="submit" class="btn px-5 mt-3" style="background:var(--LookAndFeel);color:white;float: right;" value="Envoyer la fiche"/>
                                                </div>
                                            </div>
                                        </fieldset>
                                    </div>
                                </form>
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top: 10px;padding-left: 0px;padding-right: 0px;">
                                    <hr style="color: gray;"/>
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="text-align: center;font-size: 12px;">
                                    NINEA 004569044 du 12/05/2012 - RCCM SN DKR 2012 A 3208 du 13/03/2012<br/>
                                    <?=$this->FContacts->Adresse?> Médina  - Boite postale : 16725 Fann Dakar - Sénégal<br/>
                                    Tél/Fax: (+221) <?=$this->FContacts->Fixe?>  -  <a href="<?=$app->base()?>"><?=$app->base()?></a> - Email : <a href="mailto:<?=$this->FContacts->Email?>"><?=$this->FContacts->Email?></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
</div>