<style type="text/css">
    label{
        display: inline-block;
        font-family: cursive;
    }
</style>
<!-- Carousel Start -->
<div class="container-fluid px-0 mb-5">
    <?php include ($app->includeFile('falcon-slider')); ?>
</div>
<!-- Carousel End -->

<!-- About Start -->
<div class="container-xxl py-5" style="padding-top: 5px !important;">
    <div class="container">
        <div class="row g-5 align-items-start">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top: 5px;">
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <strong><i class="bi bi-info-circle-fill"></i> Confidentialité</strong> : Certaines de vos données sur cette page sont masquées, elles vous seront affichées en clair dans le fichier PDF qui vous sera envoyé par mail une fois que vous aurez cliquer sur imprimer.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="border:0px solid #000;margin-top: 10px;font-family: cursive;">
                <div style="border:1px solid var(--LookAndFeel);text-align: center;">
                    <img src="<?=$app->getImage('logo.jpg')?>" alt="Logo" style="max-height: 50px;width: 150px;border-radius: 10px;margin-top: 5px;"/>
                    <div style="text-align: center;"><i class="bi bi-star-fill"></i> <i class="bi bi-star-fill"></i> <i class="bi bi-star-fill"></i></div>
                    <div style="font-size: 10pt;margin-top:10px; margin-bottom: 10px;font-weight: bold;">RECU DE PAIEMENT</div>
                    
                    <?php if(!is_null($this->Recu)) { ?>
                        <div style="text-align: left;padding-left: 10px;margin-bottom: 10px;font-size: 12px;">
                            <label for="" style="color:black;">Client</label>
                            <hr style="margin-top: 0px;"/>
                            Nom:......<?=substr($this->Recu->epc_nom, 0,1).'****'.substr(trim($this->Recu->epc_nom), -1)?><br/>
                            Prénom:......<?=$this->Recu->epc_prenom?><br/>
                            Téléphone:......<?='*********'. substr($this->Recu->epc_telephone1, -2)?><br/>
                            Adresse:......<?=$this->Recu->epc_adresse?><br/><br/>
                            <label for="" style="color:black;">Paiement</label>
                            <hr style="margin-top: 0px;"/>
                            Motif:......<?=$this->Recu->epa_operation?><br/>
                            Mode:......<?=($this->Recu->epa_type_paiement=='om' ? 'Orange money' : $this->Recu->epa_type_paiement)?><br/>
                            Montant:......<?=$this->Recu->epa_montant?> FCFA<br/>
                            Référence:......<?= strtolower($this->Recu->epa_reference)?><br/>
                            Date:......<?=$this->Recu->epa_date?>
                        </div>
                        <img src="<?=$app->getImage('paye.jpg')?>" alt="Logo" style="height: 30px;width: 90px;margin-bottom: 10px;margin-top: 20px;"/><br/>
                        <img src="<?=$app->getImage('signature.png')?>" alt="Logo" style="height: 40px;width: 90px;"/>
                        <hr/>
                        <?php if($this->Recu->epa_recu_imprime==0) { ?>
                            <span style="padding:5px;background: var(--LookAndFeel);border-radius:5px;border: 1px solid red;">
                                <i class="bi bi-file-earmark-pdf-fill" style="color:red;"></i>
                                <a href="<?=$app->getLink('etudes','impression-recus',array('PParam'=>array($this->Recu->epa_operation,$this->Recu->epc_dossier,$this->Recu->epa_reference),'RParam'=>array(md5(2))))?>" target="_blank" style="color:white;">
                                    Imprimer en version PDF
                                </a>
                            </span>
                        <?php } else { ?>
                            <span style="padding:5px;font-size:14px;color:red;line-height: 15px;">
                                <i class="bi bi-file-earmark-pdf-fill" style="color:red;"></i> La version PDF a déja été envoyée par mail
                            </span>
                        <?php }  ?>
                    <?php } else { ?>
                        <div style="text-align: left;padding-left: 10px;padding-right: 10px;font-size: 12px;color:red;min-height: 400px">
                            <div style="border:1px solid #dee2e6;text-align: center;padding: 5px;">
                                <img src="<?=$app->getImage('stop1.jpg')?>" alt="stop" style="height: 30px;width: 30px;"/><br/>
                                Le reçus que vous essayez de charger est inconnu du système.
                            </div>
                            <div style="border:1px solid #dee2e6;padding: 5px;color:black;text-align: left;margin-top: 15px;font-size: 14px;">
                                <i>Cette erreur n'indique pas que votre préinscription n'a pas été recue, elle indique le plus souvent que le paiement de vos frais de dossier n'a 
                                    pas été enregistré dans le système. Si vous avez déja payez et que vous optenez cette page, veuillez nous le signalez aux numéros ci-contre.</i>
                            </div>
                        </div>
                    <?php }  ?>
                    <br/>&nbsp;
                    
                </div>
            </div>
            <div class="col-lg-9 col-md-9 col-sm-9 col-xs-12" style="margin-top: 10px;">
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
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <hr style="border: 2px ridge gray;"/>
                        </div>
                        
                        <?php if(!is_null($this->Recu)) { ?>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="font-weight: bold;text-align: center;font-size: 22px;text-transform: uppercase;">
                                Fiche d'engagement N°<?=$this->Recu->epc_dossier?>
                            </div>
                            <form method="post" id="EtudesFormEngagement">
                                <input type="hidden" name="formName" value="EtudesFormEngagement"/>
                                <input type="hidden" name="recordId" value="<?=$this->Recu->epa_ident?>"/>
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-top: 20px;line-height: 30px;font-size: 12px;">
                                    <p style="font-size: 12px;line-height: 20px;">
                                        Par la présente, Nom : <label><?=substr($this->Recu->epc_nom, 0,1).'****'.substr(trim($this->Recu->epc_nom), -1)?></label>&nbsp;
                                        Prénoms : <label><?=$this->Recu->epc_prenom?></label>&nbsp;
                                        Né(e) le : <label><?=substr(date('d/m/Y', strtotime($this->Recu->epc_date_naissance)), 0,5)?></label> 
                                        à <label><?=$this->Recu->epc_lieu_naissance?></label><br/>
                                        Adresse : <label><?=$this->Recu->epc_adresse?></label>&nbsp;
                                        Pays : <label><?=$this->Recu->pays_libelle?></label>&nbsp;
                                        E-mail : <label><?=substr($this->Recu->epc_email, 0,2).'**********'.substr($this->Recu->epc_email, -4)?></label>&nbsp;
                                        Tel : <label><?=((empty($this->Recu->epc_telephone1) || $this->Recu->epc_telephone1=='0') ? $this->Recu->epc_telephone1 : '*********'. substr($this->Recu->epc_telephone1, -2))?></label>
                                    </p>
                                    <div class="row">
                                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">  Représentant(e) légal : 
                                            <?php if($this->Recu->epa_representant_nom !=''){?>
                                                <input type="hidden" name="representantnom" value="<?=$this->EtudesFormEngagement->getRepresentantnom()?>"/>
                                                <label><?=$this->Recu->epa_representant_nom?></label>
                                            <?php } else{ ?>
                                                <input type="text" name="representantnom"  class="form-control border-1 bg-light px-4" value="<?=$this->EtudesFormEngagement->getRepresentantnom()?>" size="50" placeholder="Prénom & nom"/>
                                            <?php } ?>
                                        </div>
                                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                            &nbsp;/ Tel. garant:  
                                            <?php if($this->Recu->epa_representant_tel !='' && $this->Recu->epa_representant_tel != 0){?>
                                                <input type="hidden" name="representanttel" value="<?=$this->EtudesFormEngagement->getRepresentanttel()?>"/>
                                                <label><?=((empty($this->Recu->epc_telephone1) || $this->Recu->epa_representant_tel=='0') ? $this->Recu->epa_representant_tel : '*********'. substr($this->Recu->epa_representant_tel, -2))?></label>
                                            <?php } else{ ?>
                                                <input type="tel" name="representanttel"  class="form-control border-1 bg-light px-4" value="<?=$this->EtudesFormEngagement->getRepresentanttel()?>" size="50" placeholder="0"/>
                                            <?php } ?>
                                        </div>
                                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                            Tel. parent :  
                                            <?php if($this->Recu->epa_parent_tel !='' && $this->Recu->epa_parent_tel != 0){?>
                                                <input type="hidden" name="parenttel" value="<?=$this->EtudesFormEngagement->getParenttel()?>"/>
                                                <label><?=((empty($this->Recu->epa_parent_tel) || $this->Recu->epa_parent_tel=='0') ? $this->Recu->epa_parent_tel : '*********'. substr($this->Recu->epa_parent_tel, -2))?></label>
                                            <?php } else{ ?>
                                                <input type="tel" name="parenttel"  class="form-control border-1 bg-light px-4" value="<?=$this->EtudesFormEngagement->getParenttel()?>" size="50" placeholder="0"/>
                                            <?php } ?>
                                        </div>
                                    </div>
                                    <p style="margin-top: 10px;font-size: 12px;line-height: 20px;">
                                        m’engage à la procédure de la demande de  préinscription pour la rentrée académique 
                                        <label style="display: inline-block;"><?=$this->Recu->eaa_annee_prec?>-<?=$this->Recu->eaa_annee_suiv?></label><br/>
                                        1<sup>ier</sup> choix Pays d’accueil : <label><?=$this->Recu->epd_pays_destination?></label>&nbsp; 
                                        Universités/villes choisies : <label><?=$this->Recu->epd_universite_destination.'('.$this->Recu->epd_ville_destination.')'?></label><br/>
                                        Niveau demandé : <label><?=$this->Recu->epd_niveau_etude?></label>&nbsp;
                                        Filières choisies : <label><?=$this->Recu->epd_specialite_etude?></label><br/>
                                        <?php if($this->Recu->epd_pays_destination2 != '') { ?>
                                            2<sup>ieme</sup> choix Pays d’accueil : <label><?=$this->Recu->epd_pays_destination2?></label>&nbsp;
                                            Universités/villes choisies : <label><?=$this->Recu->epd_universite_destination2.'('.$this->Recu->epd_ville_destination2.')'?></label><br/>
                                            Niveau demandé : <label><?=$this->Recu->epd_niveau_etude?></label>&nbsp;
                                            Filières choisies : <label><?=$this->Recu->epd_specialite_etude?></label><br/>
                                        <?php } ?>
                                    </p>
                                    <p style="margin-top: 10px;font-size: 12px;line-height: 20px;">
                                        Je confirme avoir versé <label><?=$this->Recu->epa_montant?></label> FCFA, par 
                                        <input type="radio" name="modePaiement" value="wave" <?=(strtolower($this->Recu->epa_type_paiement)=='wave' ? 'checked' : 'disabled="true"')?> onclick="return false;"/> <b>Wave</b>,
                                        <input type="radio" name="modePaiement" value="om" <?=(strtolower($this->Recu->epa_type_paiement)=='om' ? 'checked' : 'disabled="true"')?> onclick="return false;"/> <b>Orange money</b>,
                                        <input type="radio" name="modePaiement" value="wu" <?=(strtolower($this->Recu->epa_type_paiement)=='wu' ? 'checked' : 'disabled="true"')?> onclick="return false;"/> <b>Western union</b>,
                                        <input type="radio" name="modePaiement" value="autre" <?=(!in_array($this->Recu->epa_type_paiement, array('wave','om','wu')) ? 'checked' : 'disabled="true"')?> onclick="return false;"/> <b>Autre (préciser)</b> 
                                        <?php if(!in_array($this->Recu->epa_type_paiement, array('wave','om','wu'))){?>
                                            <label><?=$this->Recu->epa_type_paiement?></label>
                                        <?php } ?>
                                        Ref : <label style="display: inline-block;"><?=$this->Recu->epa_reference?></label> 
                                        à Boubane-services pour les démarches de la demande d’admission universitaire et  ou écoles de formations. Je reconnais que ces frais ne sont pas remboursables.<br/>
                                    </p>
                                    <p style="margin-top: 10px;">
                                        <div style="margin-top: 10px;line-height: 20px;">
                                            <b>Article 1 :</b> J’autorise à Boubane-services et ses partenaires d’agir à ma place, pour  toutes démarches liées à la demande jusqu’aux 
                                            réponses des établissements. Je tiendrai aucun acte ou parole déplacé en vers Boubane-Services et ses partenaires. Par conséquent ; le 
                                            non-respect de ces consignes,  l’article 6 sera appliqué.
                                        </div>
                                        <div style="margin-top: 10px;line-height: 20px;">
                                            <b>Article 2 :</b> Je reconnais que l’acceptation de ma demande de préinscription, dépendra de mes notes, du nombre de places et de la décision 
                                            de la commission pédagogique des établissements demandés. 
                                        </div>
                                        <div style="margin-top: 10px;line-height: 20px;">
                                            <b>Article 3 :</b> Je reconnais que Boubane-services ne s’occupe pas des recours gracieux auprès des Universités et consulats. Je confirme que 
                                            je vais respecter l’assemblent des règles de cet engagement.
                                        </div>
                                        <div style="margin-top: 10px;line-height: 20px;">
                                            <b>Article 4 :</b> Je reconnais que les frais supplémentaires suivants sont à ma charge: frais de transfert d’argent, d’études de dossier à 
                                            l’établissement  demandé, caution de logement, bourse d’études, prise en charge, visa et billet d’avion.
                                        </div>
                                        <div style="margin-top: 10px;line-height: 20px;">
                                            <b>Article 5 :</b> Ce dossier ne doit pas être remis à une tierce personne par Boubane-Services et ses partenaires. Par contre seule la personne 
                                            déclarée sur cet engagement a droit à l'information sur ce dossier tout en respectant les règles de cet engagement. Boubane-Services ne peut pas 
                                            intervenir sur les décisions des établissements et consultas.
                                        </div>
                                        <div style="margin-top: 10px;line-height: 20px;">
                                            <b>Article 6 :</b> Je reconnais que l’accès au compte du dossier m’est interdit. Par conséquent le changement de code d’accès ou autres acte 
                                            similaire entraine un retrait définitif du dossier de Boubane-services et ses partenaires. <strong>En outre sa reconduction est facturée à 35 000F CFA 
                                                et aucun arrangement ne sera accepté</strong>.
                                        </div>
                                        <div style="margin-top: 10px;line-height: 30px;">
                                            <b>Article 7 :</b> Je reconnais que toute communication sur les questions du dossier se fait sur Facebook : <a class="btn btn-sm btn-outline-dark btn-sm-square rounded-circle me-2" href="https://www.facebook.com/<?=$this->FContacts->Facebook?>" style="display: inline-block;line-height: 30px;" target="_blank"><i class="bi bi-facebook fw-normal"></i></a><b><?=$this->FContacts->Facebook?></b>.
                                        </div>
                                        <div style="margin-top: 10px;">
                                            <b>Comment vous avez connu  BOUBANE-SERVICES ? :</b>  
                                            <input type="radio" name="connuPar" value="amis" <?=(strtolower($this->Recu->epc_enquete_bs)=='amis' ? 'checked onclick="return false;"' : 'disabled="true"')?>/> Par un(e) ami(e), 
                                            <input type="radio" name="connuPar" value="reseaux" <?=(strtolower($this->Recu->epc_enquete_bs)=='reseaux' ? 'checked onclick="return false;"' : 'disabled="true"')?>/> Via les réseaux sociaux, 
                                            <input type="radio" name="connuPar" value="sites" <?=(strtolower($this->Recu->epc_enquete_bs)=='sites' ? 'checked onclick="return false;"' : 'disabled="true"')?>/> Via site internet, 
                                            <input type="radio" name="connuPar" value="partenaires" <?=(strtolower($this->Recu->epc_enquete_bs)=='partenaires' ? 'checked onclick="return false;"' : 'disabled="true"')?>/> Via un partenaire à Boubane Services, 
                                            <input type="radio" name="connuPar" value="autres" <?=(!in_array($this->Recu->epc_enquete_bs, array('amis','reseaux','sites','partenaires')) ? 'checked onclick="return false;"' : 'disabled="true"')?>/> Autres. 
                                            <b>Précision :</b> <label style="display: inline-block;">
                                                <?php if(!is_null($this->Recu->epc_connu_grace_a) && $this->Recu->epc_connu_grace_a != ''){?>
                                                <input type="text" name="detailconnuPar"  class="form-control border-1 bg-light px-4" value="<?=$this->Recu->epc_connu_grace_a?>" placeholder="précisez.." style="display: inline-block;height: 25px;width: 300px;border-radius:10px;font-size: 12px;" readonly="true"/>
                                                <?php } else {?>
                                                <input type="text" name="detailconnuPar"  class="form-control border-1 bg-light px-4" placeholder="précisez.." style="display: inline-block;height: 25px;width: 300px;border-radius:10px;font-size: 12px;"/>
                                                <?php } ?>
                                            </label>
                                        </div>
                                    </p>
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-top: 20px;line-height: 30px;">
                                    <div class="row">
                                        <?php if($this->EtudesFormEngagement->getApprouve()==1) { ?>
                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="text-align: center;">
                                                <img src="<?=$app->getImage('signature.png')?>" class="img-thumbnail" alt="Logo" style="height: 50px;width: 150px;"/>
                                            </div>
                                        <?php } ?>
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" style="line-height: 20px; font-size: 12px;">
                                            <input type="checkbox" name="approuve" value="1" <?=($this->EtudesFormEngagement->getApprouve()==1) ? 'checked onclick="return false;"' : ''?>/> <b>Lu et approuvé</b> <br/>
                                            Date : <?=$this->Recu->epa_date?>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                            <div style="text-align: right;line-height: 15px;">
                                                <?php if($this->EtudesFormEngagement->getApprouve()==0 || $this->Recu->epa_representant_nom =='' || $this->Recu->epa_representant_tel =='') { ?>
                                                    <button class="btn px-5 mt-2" type="submit" style="background:var(--LookAndFeel);color:white;">Valider l'engagement</button>
                                                <?php } else { ?>
                                                    <?php if($this->Recu->epa_engagement_imprime==1) { ?>
                                                        <div style="font-size:13px;line-height: 20px;text-align: center;width: 80%;color:red;" class="align-items-endi">
                                                            <i class="bi bi-file-earmark-pdf-fill" style="color:red;"></i>
                                                            Vous ne pouvez plus imprimer de version PDF car elle vous a déja été envoyée par mail
                                                        </div>
                                                    <?php } else { ?>
                                                        <span style="padding:5px;background: var(--LookAndFeel);border-radius:5px;border: 1px solid red;">
                                                            <i class="bi bi-file-earmark-pdf-fill" style="color:red;"></i>
                                                            <a href="<?=$app->getLink('etudes','impression-recus',array('PParam'=>array($this->Recu->epa_operation,$this->Recu->epc_dossier,$this->Recu->epa_reference),'RParam'=>array(md5(1))))?>" target="_blank" style="color:white;">
                                                                Version PDF
                                                            </a>
                                                        </span>
                                                    <?php }  ?>
                                                <?php }  ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        <?php } else { ?>
                            <div style="padding-left: 10px;margin-bottom: 10px;font-size: 12px;color:red;min-height: 315px;text-align: center;">
                                <div style="border:1px solid #dee2e6;font-size: 14pt;padding: 5px;">
                                    <img src="<?=$app->getImage('stop1.jpg')?>" alt="stop" style="height: 30px;width: 30px;"/>
                                    Le contrat d'engagement que vous essayez de charger est inconnu du système.
                                </div>
                                <div style="margin-top: 30px;text-align: left;">
                                    <?php include ($app->includeFile('system-contact-bandeau')); ?>
                                </div>
                                <div style="border:1px solid #dee2e6;padding: 5px;color:black;text-align: left;margin-top: 30px;font-size: 16px;">
                                    <i>Cette erreur n'indique pas que votre préinscription n'a pas été recue, elle indique le plus souvent que le paiement de vos frais de dossier n'a 
                                        pas été enregistré dans le système. Si vous avez déja payez et que vous optenez cette page, <b>veuillez nous le signalez aux numéros ci-dessus</b>.</i>
                                </div>
                            </div>
                        <?php }  ?>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top: 10px;">
                            <hr style="border: 2px ridge gray;"/>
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
<!-- About End -->

<!-- Temoignage client Start -->
<?php //include ($app->includeFile('list-temoignages')); ?>
<!-- Temoignage client End -->