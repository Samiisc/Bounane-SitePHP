<?php
    // Include the main TCPDF library (search for installation path).
    require_once('tcpdf/tcpdf.php');

    // create new PDF document
    $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

    // set document information
    $pdf->SetCreator(PDF_CREATOR);
    $pdf->SetAuthor('Boubane-services');
    $pdf->SetTitle('Recus de paiement');
    $pdf->SetSubject('Recus de paiement');
    $pdf->SetKeywords('etude, voyage, immobilier, emplois');

    // set default header data
    //$pdf->SetHeaderData(__DIR__ . '/../public/images/logo.jpg', PDF_HEADER_LOGO_WIDTH, PDF_HEADER_TITLE.' 006', PDF_HEADER_STRING);

    // set header and footer fonts
    $pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
    $pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

    // set default monospaced font
    $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

    // set margins
    $pdf->SetMargins(20, 20, 20);
    $pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
    $pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

    // set auto page breaks
    $pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

    // set image scale factor
    $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
    
    //set font
    $pdf->SetFont('helvetica', '', 16);

    // add a page
    $pdf->AddPage();
    $html = '';
    $prefix='';
    if($this->frm==md5(2)) {
        $prefix='Recus';
        $html = '<table style="width:100%"><tr><td style="width:30%">
                    <img src="'.__DIR__ . '/../public/images/logo.jpg" alt="Logo" style="max-height: 30px;width: 150px;border-radius: 10px;margin-top: 5px;"/>
                </td><td style="text-align: center;font-size: 9px;width:70%;">
                    CABINET DE PRESTATION DE SERVICES <br/>
                    ----------------------- <br/>
                    PREINSCRIPTIONS DANS LES ECOLES ET UNIVERSITES <br/>
                    TRANSACTION IMMOBILIERE -  GENIE CIVIL – TRANSPORT ROUTIER – TRANSFERT D’ARGENT <br/>
                    AUBERGE – HOTELLERIE – RESTAURATION – AVICULTURE – COMMERCE IMPORT-EXPORT
                </td></tr></table>
                <hr style="border: 1px ridge gray;"/>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="font-weight: bold;text-align: center;font-size: 18px;text-transform: uppercase;width:100%;">
                    Reçus de paiement
                </div>
                
                    <div style="text-align: center;padding-left: 10px;margin-bottom: 10px;font-size: 10px;">
                        <p>
                            <label for="" style="color:green;">N° dossier</label><br/>
                            '.$this->Recu->epc_dossier.'
                        </p>
                        <p>
                            <label for="" style="color:green;">Client</label><br/>
                            Nom:<span style="font-family: cursive;">......'.$this->Recu->epc_nom.'</span><br/>
                            Prénom:<span style="font-family: cursive;">......'.$this->Recu->epc_prenom.'</span><br/>
                            Téléphone:<span style="font-family: cursive;">......*********.'. substr($this->Recu->epc_telephone1, -2).'</span><br/>
                            Adresse:<span style="font-family: cursive;">......'.$this->Recu->epc_adresse.'</span><br/>
                        </p>
                        <p>
                            <label for="" style="color:green;">Paiement</label><br/>
                            Mode:<span style="font-family: cursive;">......'.$this->Recu->epa_type_paiement.'</span><br/>
                            Montant:<span style="font-family: cursive;">......'.$this->Recu->epa_montant.'</span> FCFA<br/>
                            Motif:<span style="font-family: cursive;">......'.$this->Recu->epa_operation.'</span><br/>
                            Référence:<span style="font-family: cursive;">......'. strtolower($this->Recu->epa_reference).'</span><br/>
                            Date:<span style="font-family: cursive;">......'.$this->Recu->epa_date.'</span>
                        </p>
                        <br/>
                        <img src="'.__DIR__ . '/../public/images/paye.jpg" alt="Logo" style="height: 30px;width: 90px;margin-bottom: 10px;margin-top: 20px;"/>
                    </div><br/>
                
                    <table style="width:100%;">
                        <tr>
                            <td style="text-align:center;">
                                <img src="'.__DIR__ . '/../public/images/signature.png" alt="Logo" style="height: 40px;width: 90px;"/>
                            </td>
                        </tr>
                        <tr><td><hr style="border: 1px ridge gray;margin-bottom:10px;"/></td></tr>
                        <tr>
                            <td style="text-align: center;font-size: 9px;">
                                NINEA 004569044 du 12/05/2012 - RCCM SN DKR 2012 A 3208 du 13/03/2012<br/>
                                '.$this->FContacts->Adresse.' Médina  - Boite postale : 16725 Fann Dakar - Sénégal<br/>
                                Tél/Fax: (+221) '.$this->FContacts->Fixe.'  -  '.$app->base().' - Email : '.$this->FContacts->Email.'
                            </td>
                        </tr>
                    </table>';
        
    }
    if($this->frm==md5(1)){
        $prefix='Engagement';
        $html = '<table style="width:100%"><tr><td style="width:30%">
                    <img src="'.__DIR__ . '/../public/images/logo.jpg" alt="Logo" style="max-height: 30px;width: 150px;border-radius: 10px;margin-top: 5px;"/>
                </td><td style="text-align: center;font-size: 9px;width:70%;">
                    CABINET DE PRESTATION DE SERVICES <br/>
                    ----------------------- <br/>
                    PREINSCRIPTIONS DANS LES ECOLES ET UNIVERSITES <br/>
                    TRANSACTION IMMOBILIERE -  GENIE CIVIL – TRANSPORT ROUTIER – TRANSFERT D’ARGENT <br/>
                    AUBERGE – HOTELLERIE – RESTAURATION – AVICULTURE – COMMERCE IMPORT-EXPORT
                </td></tr></table>
                <hr style="border: 1px ridge gray;"/>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="font-weight: bold;text-align: center;font-size: 14px;text-transform: uppercase;width:100%;">
                    Fiche d\'engagement N°'.$this->Recu->epc_dossier.'
                </div>
                <p style="font-size: 12px;line-height: 15px;margin-top:0px;padding-top:5px;">
                    Par la présente, Nom : <span style="font-family: cursive;">...'.$this->Recu->epc_nom.'...</span>&nbsp;
                    Prénoms : <span style="font-family: cursive;">...'.$this->Recu->epc_prenom.'...</span>&nbsp;
                    Né(e) le : <span style="font-family: cursive;">...'.$this->Recu->epc_date_naissance.'...</span> 
                    à <span style="font-family: cursive;">...'.$this->Recu->epc_lieu_naissance.'...</span><br/>
                    Adresse : <span style="font-family: cursive;">...'.$this->Recu->epc_adresse.'...</span>&nbsp;
                    Pays : <span style="font-family: cursive;">...'.$this->Recu->pays_libelle.'...</span>&nbsp;
                    E-mail : <span style="font-family: cursive;">...'.$this->Recu->epc_email.'...</span>&nbsp;
                    Tel : <span style="font-family: cursive;">...'.$this->Recu->epc_telephone1.'&nbsp;</span>
                </p>
                <p style="font-size: 12px;line-height: 15px;margin-top:0px;">
                    Représentant(e) légal : <span style="font-family: cursive;">...'.$this->Recu->epa_representant_nom.'...</span> &nbsp; Tel. garant:  <span style="font-family: cursive;">...'.$this->Recu->epa_representant_tel.'...</span>
                        Tel. parent:  <span style="font-family: cursive;">...'.$this->Recu->epa_parent_tel.'...</span>
                </p>
                <p style="margin-top: 0px;font-size: 12px;line-height: 15px;">
                    m’engage à la procédure de la demande de  préinscription pour la rentrée académique 
                    <span style="font-family: cursive;">...'.$this->Recu->eaa_annee_prec.'-'.$this->Recu->eaa_annee_suiv.'...</span><br/>
                    <b>1<sup>ier</sup> choix</b>: Pays d’accueil : <span style="font-family: cursive;">...'.$this->Recu->epd_pays_destination.'...</span>&nbsp; 
                    Universités/villes choisies : <span style="font-family: cursive;">...'.$this->Recu->epd_universite_destination.'('.$this->Recu->epd_ville_destination.')...</span><br/>
                    Niveau demandé : <span style="font-family: cursive;">..'.$this->Recu->epd_niveau_etude.'..</span>&nbsp;
                    Filières choisies : <span style="font-family: cursive;">...'.$this->Recu->epd_specialite_etude.'...</span><br/>
                    <b>2<sup>ieme</sup> choix</b>: Pays d’accueil : <span style="font-family: cursive;">...'.$this->Recu->epd_pays_destination2.'...</span>&nbsp;
                    Universités/villes choisies : <span style="font-family: cursive;">...'.$this->Recu->epd_universite_destination2.'('.$this->Recu->epd_ville_destination2.')...</span><br/>
                    Niveau demandé : <span style="font-family: cursive;">...'.$this->Recu->epd_niveau_etude.'...</span>&nbsp;
                    Filières choisies : <span style="font-family: cursive;">...'.$this->Recu->epd_specialite_etude.'...</span>
                </p>
                <p style="margin-top: 0px;font-size: 12px;line-height: 15px;text-align:justify;">
                    Je confirme avoir versé <span style="font-family: cursive;">...'.$this->Recu->epa_montant.'...</span> FCFA, par <span style="font-family: cursive;">...'.$this->Recu->epa_type_paiement.'...</span>
                    Ref : <span style="display: inline-block;font-family: cursive;">...'.$this->Recu->epa_reference.'...</span> 
                    à Boubane-services pour les démarches de la demande &nbsp;d’admission universitaire et ou écoles de formations. Je reconnais que ces frais ne sont pas remboursables.
                </p>
                <div style="margin-top: 2px;line-height: 15px;font-size: 12px;">
                    <b>Article 1 :</b> J’autorise à Boubane-services et ses partenaires d’agir à ma place, pour  toutes démarches liées à la demande jusqu’aux réponses des 
                    établissements. Je tiendrai aucun acte ou parole déplacé en vers Boubane-Services et ses partenaires. Par conséquent ; le non-respect de ces consignes,  
                    l’article 6 sera appliqué.<br/>
                    <b>Article 2 :</b> Je reconnais que l’acceptation de ma demande de préinscription, dépendra de mes notes, du nombre de places et de la décision de la 
                    commission pédagogique des établissements demandés. <br/>
                    <b>Article 3 :</b> Je reconnais que Boubane-services ne s’occupe pas des recours gracieux auprès des Universités et consulats. Je confirme que je vais 
                    respecter l’assemblent des règles de cet engagement.<br/>
                    <b>Article 4 :</b> Je reconnais que les frais supplémentaires suivants sont à ma charge: frais de transfert d’argent, d’études de dossier à l’établissement  
                    demandé, caution de logement, bourse d’études, prise en charge, visa et billet d’avion. <br/>
                    <b>Article 5 :</b> Ce dossier ne doit pas être remis à une tierce personne par Boubane-Services et ses partenaires. Par contre seule la personne déclarée 
                    sur cet engagement a droit à l\'information sur ce dossier tout en respectant les règles de cet engagement. Boubane-Services ne peut pas intervenir sur les 
                    décisions des établissements et consultas.<br/>
                    <b>Article 6 :</b> Je reconnais que l’accès au compte du dossier m’est interdit. Par conséquent le changement de code d’accès ou autres acte similaire 
                    entraine un retrait définitif du dossier de Boubane-services et ses partenaires. <b>En outre sa reconduction est facturée à 35 000F CFA et aucun arrangement 
                    ne sera accepté</b>.
                    <div><b>Article 7 :</b> Je reconnais que toute communication sur les questions du dossier se fait sur Facebook : <a class="btn btn-sm btn-outline-dark btn-sm-square rounded-circle me-2" href="https://www.facebook.com/'.$this->FContacts->Facebook.'" style="display: inline-block;line-height: 30px;" target="_blank"><i class="bi bi-facebook fw-normal"></i></a><b>'.$this->FContacts->Facebook.'</b></div>.
                    <div style="margin-top: 0px;font-size: 12px;">
                        <b>Comment vous avez connu  BOUBANE-SERVICES ? :</b><span style="font-family: cursive;">...'.$this->Recu->epc_enquete_bs.'...</span>. 
                        <b>Précision :</b> <span style="display: inline-block;font-family: cursive;">...'.$this->Recu->epc_connu_grace_a.'...</span>
                    </div>
                    <div style="margin-top: 0px;font-size: 10px;">
                        <table style="width:100%;">
                            <tr>
                                <td style="text-align:left;"><input type="checkbox" name="approuve" value="1" checked/> <b> Lu et approuvé</b></td>
                                <td style="text-align:center;font-size:8px;">
                                    <b>Service clients</b><br/>
                                    <img src="'.__DIR__ . '/../public/images/signature.png" alt="Logo" style="height: 40px;width: 90px;"/>
                                </td>
                                <td style="text-align:right;">Date : <span style="font-family: cursive;">'.$this->Recu->epa_date.'</span></td>
                            </tr>
                        </table>
                    </div>
                    <table style="width:100%;margin-top: 20px;">
                        <tr>
                            <td style="text-align: center;font-size: 10px;border-top:1px solid #000;padding-top:20px;">
                                <div style="margin-top:15px">NINEA 004569044 du 12/05/2012 - RCCM SN DKR 2012 A 3208 du 13/03/2012<br/>
                                '.$this->FContacts->Adresse.' Médina  - Boite postale : 16725 Fann Dakar - Sénégal<br/>
                                Tél/Fax: (+221) '.$this->FContacts->Fixe.'  -  '.$app->base().' - Email : '.$this->FContacts->Email.'
                                </div>
                            </td>
                        </tr>
                    </table>
                </div>';
    }
    
    $rs = md5('KO');
    if(!empty($html) && $html != '') {
        if (!is_dir(__DIR__ . '/../temp/'.$this->Recu->epa_operation.'/'.$this->Recu->epc_dossier)) {
            mkdir(__DIR__ . '/../temp/'.$this->Recu->epa_operation.'/'.$this->Recu->epc_dossier, 0777, true);
        }
        $pdf->SetFont('helvetica', '', 18);
        $pdf->writeHTML($html, true, false, true, false, '');
        $pdf->lastPage();
        $pdf->Output(__DIR__ . '/../temp/'.$this->Recu->epa_operation.'/'.$this->Recu->epc_dossier.'/'.$prefix.'-'.$this->Recu->epc_dossier.'.pdf', 'F');
        $rs = md5('OK');
    }
    echo '<p style="text-align:center;left:60%;">';
    echo '<img src="'.$app->getImage('ajax-loader.gif').'" style="width:20px;height:20px;"/> Redirection en cours...<br/>';
    echo 'Si cela ne marche pas, <a href="'.$app->getLink($app->getRoute()->getRouteName(),'validation-engagement',array('PParam'=>array($this->Recu->epa_operation,$this->Recu->epc_dossier,$this->Recu->epa_reference),'RParam'=>array($this->frm,$rs))).'" id="ImprimerRecu">CLIQUEZ-ICI</a>';
    echo '</p>';
    
?>
<script  type="text/javascript">
    document.getElementById("ImprimerRecu").click();
</script>