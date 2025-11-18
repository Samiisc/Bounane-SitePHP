<div id="loginbox" class="mainbox">                    
    <div class="panel panel-info shadow-sm p-3 mb-5 bg-body-tertiary" style="width:100%;border: 1px solid var(--primary);">
        <div class="panel-heading" style="height: 40px;background: var(--primary);padding:5px;color:white;line-height: 30px;">
            <div class="panel-title" style="">
                <i class="fa fa-edit"></i> Inscription
                <a href="<?=$app->getLink('authentification','password-membres',array('PParam'=>array(strtolower($this->Application))))?>" style="float: right;color:white;"> <i class="fa fa-search-plus"></i> Mot de passe oublié ?</a>
            </div>
        </div>     
        <div style="padding-top:20px" class="panel-body" >
            <form id="MemberInscriptionForm" class="form-horizontal" role="form" name="MemberInscriptionForm" method="post">
                <div class="row" style="padding: 10px;">
                    <input type="hidden" name="formName" value="MemberInscriptionForm"/>
                    
                    <div class="col-lg-12 col-md-12" style="text-align: justify;">
                        Bienvenu dans notre centre de services pour les activités du domaine <b>«<?= ucfirst($this->Application)?>» </b>, pour bénéficier d'une meilleure 
                        prise en charge, veuillez créer votre compte membre en remplissant le formulaire ci-dessous.
                    </div>
                    
                    <div class="clearfix col-lg-12" style="line-height: 20px;">&nbsp;</div>
                    <?php if(sizeof($this->MemberInscriptionForm->getValidator()->getErrors())>0) { ?>
                        <div class="col-lg-12 col-md-12" style="color:red;">
                            Des erreurs existent, veuillez corriger : <br/>
                                <?php foreach ($this->MemberInscriptionForm->getValidator()->getErrors() as $champ=>$errItem) { echo $champ.': '.$errItem.' <br/>'; }?>
                        </div>
                    <?php } ?>
                    <div class="clearfix col-lg-12" style="line-height: 15px;">&nbsp;</div>
                    <div class="col-lg-6 col-md-6">
                        <div class="input-group mb-3">
                            <span class="input-group-text" id="inputGroup-sizing-default">Prénom</span>
                            <input type="text" size="30" class="form-control" name="prenom" value="<?=$this->MemberInscriptionForm->getPrenom()?>" placeholder="Votre prénom" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default">
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6">
                        <div class="input-group mb-3">
                            <span class="input-group-text" id="inputGroup-sizing-default">Nom</span>
                            <input type="text" size="20" class="form-control" name="nom" value="<?=$this->MemberInscriptionForm->getNom()?>" placeholder="Votre nom" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default">
                        </div>
                    </div>
                    <div class="input-group mb-3">
                        <span class="input-group-text" id="inputGroup-sizing-default">@ Email&nbsp;&nbsp;</span>
                        <input type="text" class="form-control" name="login" value="<?=$this->MemberInscriptionForm->getLogin()?>" placeholder="Votre email" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default">
                    </div>
                    <div class="input-group mb-3">
                        <span class="input-group-text" id="inputGroup-sizing-default">Password</span>
                        <input type="password" class="form-control" name="passwd1" value="<?=$this->MemberInscriptionForm->getPasswd1()?>" placeholder="Mot de passe" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default">
                    </div>
                    <div class="input-group mb-3">
                        <span class="input-group-text" id="inputGroup-sizing-default">Confirmer</span>
                        <input type="password" class="form-control" name="passwd2" value="<?=$this->MemberInscriptionForm->getPasswd2()?>" placeholder="retaper le mot de passe" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default">
                    </div>
                    <div class="clearfix col-lg-12" style="line-height: 20px;">&nbsp;</div>
                    <div class="col-lg-6 col-md-6">
                        <div class="checkbox">
                            <label><input id="login-remember" type="checkbox" name="remember" value="1"> Se souvenir de moi</label>
                        </div>
                    </div>
                    <div class="form-group col-lg-6 col-md-6">
                        <div class="col-sm-12 controls" style="text-align: right;">
                            <input type="submit" class="btn btn-success" value="S'inscrire" />
                        </div>
                    </div>
                    <div class="clearfix col-lg-12" style="line-height: 20px;">&nbsp;</div>
                    <!--div class="col-lg-12 col-md-12" style="">
                        <?php //include ($app->includeFile('user-social-login')); ?>
                    </div-->
                    <div class="form-group col-lg-12 col-md-12">
                        <div class="col-md-12 control">
                            <div style="padding-top:15px;text-align: center;" >
                                Déjà inscrit ? <a href="<?=$app->getLink('authentification','acces-membres',array('PParam'=>array($this->Application)))?>">S'identifier</a>
                            </div>
                        </div>
                    </div>
                </div>
            </form> 
        </div>                     
    </div>  
</div>