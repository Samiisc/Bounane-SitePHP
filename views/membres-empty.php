<!-- Search Start -->
<div class="container-fluid booking mt-5 pb-5" id="searchBar" style="padding-bottom: 0px !important;">
    <div class="container pb-5" style="padding-bottom: 0px !important;min-height: 300px;padding-top: 50px;">
        <div class="row">
            <div class="col-lg-3"></div>
            <div class="col-lg-6" style="text-align: justify;">
                Si vous voyez cette page c'est que l'opération que vous essayer de réaliser à échouée.
                Aidez-nous à identifier les dysfonctionnements pour améliorer la qualité de service en complétant et en nous envoyant le formulaire ci-dessous. 
                Dès réception de votre message, nous nous occuperons de le traiter et de vous faire un retour par mail.<br/>
                
                <div id="loginbox" class="mainbox" style="margin-top: 20px;">                    
                    <div class="panel panel-info shadow-sm p-3 mb-5 bg-body-tertiary" style="width:100%;border: 1px solid var(--primary);">
                        <div class="panel-heading" style="height: 40px;background: var(--primary);padding:5px;color:white;line-height: 30px;">
                            <div class="panel-title" style="text-align: center;">
                                Déclarer un dysfonctionnement
                            </div>
                        </div>     
                        <div style="padding-top:20px" class="panel-body" >
                            <form id="MemberDysfonctionnementForm" class="form-horizontal" role="form" name="MemberDysfonctionnementForm" method="post">
                                <div class="row" style="padding: 10px;">
                                    <input type="hidden" name="formName" value="MemberDysfonctionnementForm"/>
                                    <?php if(sizeof($this->MemberDysfonctionnementForm->getValidator()->getErrors())>0) { ?>
                                    <ul style="margin-bottom: 15px;"> <?php foreach ($this->MemberDysfonctionnementForm->getValidator()->getErrors() as $champ=>$errItem) { echo '<li style="color:red;">'.$errItem.'</li>'; }?> </ul>
                                    <div class="clearfix col-lg-12" style="line-height: 15px;">&nbsp;</div>
                                    <?php } ?>
                                    <div class="mb-3">
                                        <label for="exampleFormControlInput1" class="form-label">Votre email</label>
                                        <input type="email" class="form-control" id=email" name="email" value="<?=$this->MemberDysfonctionnementForm->getDys_expediteur()?>" placeholder="name@example.com" required="true">
                                    </div>
                                    <div class="mb-3">
                                        <label for="exampleFormControlTextarea1" class="form-label">Message</label>
                                        <textarea class="form-control" id="message" name="message" rows="3" readonly="true"><?=$app->InputServers()->get('REQUEST_URI');?></textarea>
                                    </div>
                                    
                                    <div class="col-lg-6 col-md-6">
                                        <div class="input-group mb-3">
                                            <span class="input-group-text" id="inputGroup-sizing-default">3 + 2</span>
                                            <input type="text" class="form-control" name="resultat" value="" aria-label="calcul de verification antibot" aria-describedby="verification antibot" required="true">
                                        </div>
                                    </div>
                                    <div class="form-group col-lg-6 col-md-6">
                                        <div class="col-sm-12 controls" style="text-align: right;">
                                            <input type="submit" class="btn btn-success" value="Connexion" />
                                        </div>
                                    </div>
                                    
                                </div>
                            </form> 
                        </div>                     
                    </div>  
                </div>
            </div>
            <div class="col-lg-3"></div>
        </div>
    </div>
</div>
&nbsp;
<!-- Search End -->