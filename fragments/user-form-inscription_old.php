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
                    <?php if($this->Application=='immobiliers'){ ?>
                        <div class="col-lg-6 col-md-6" style="">
                            <button class="btn <?=$this->Application=='immobiliers' ? 'btn-success' : '' ?>" style="<?=$this->Application!='immobiliers' ? 'background: gainsboro;' : '' ?> width: 100%;text-align: left;color:white;">
                                <a href="<?=$app->getLink('authentification',$app->getRoute()->getViewName(),array('PParam'=>array('immobiliers')));?>">
                                    <div style="display: inline-block;border-right: 1px solid var(--primary);text-align: left;width: 30px;margin-right: 5px;color:var(--primary);">
                                        <i class="bi bi-building-gear"></i>
                                    </div> 
                                    Immobiliers
                                </a>
                            </button>
                        </div>
                    <?php } ?>
                    <?php if($this->Application=='voyages'){ ?>
                        <div class="col-lg-6 col-md-6" style="">
                            <button class="btn <?=$this->Application=='voyages' ? 'btn-success' : '' ?>" style="<?=$this->Application!='voyages' ? 'background: gainsboro;' : '' ?> width: 100%;text-align: left;color:white;">
                                <a href="<?=$app->getLink('authentification',$app->getRoute()->getViewName(),array('PParam'=>array('voyages')));?>">
                                    <div style="display: inline-block;border-right: 1px solid var(--primary);text-align: left;width: 30px;margin-right: 5px;color:var(--primary);">
                                        <i class="fa fa-plane-departure"></i>
                                    </div> 
                                    Voyages
                                </a>
                            </button>
                        </div>
                    <?php } ?>
                    <?php if($this->Application=='etudes'){ ?>
                        <div class="col-lg-6 col-md-6" style="text-align: center;">
                            <button class="btn <?=$this->Application=='etudes' ? 'btn-success' : '' ?>" style="<?=$this->Application!='etudes' ? 'background: gainsboro;' : '' ?> width: 100%;text-align: left;color:white;">
                                <a href="<?=$app->getLink('authentification',$app->getRoute()->getViewName(),array('PParam'=>array('etudes')));?>">
                                    <div style="display: inline-block;border-right: 1px solid var(--primary);text-align: left;width: 30px;margin-right: 5px;color:var(--primary);">
                                        <i class="bi bi-mortarboard-fill"></i>
                                    </div> 
                                    Etudes
                                </a>
                            </button>
                        </div>
                    <?php } ?>
                    <?php if($this->Application=='emplois'){ ?>
                        <div class="col-lg-12 col-md-12" style="text-align: center;">
                            Bienvenu dans notre plateforme consacré à tous nos services concernant le domaine <?= ucfirst($this->Application)?>, pour bénéficier d'une meilleure 
                            prise en charge, veuillez créer votre compte membre en remplissant le formulaire ci-dessous.
                        </div>
                    <?php } ?>
                    <div class="clearfix col-lg-12" style="line-height: 20px;">&nbsp;</div>
                    <?php if(sizeof($this->MemberInscriptionForm->getValidator()->getErrors())>0) { ?>
                    <ul style="margin-bottom: 15px;text-align: center;"> <?php foreach ($this->MemberInscriptionForm->getValidator()->getErrors() as $champ=>$errItem) { echo '<li style="color:red;">'.$errItem.'</li>'; }?> </ul>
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
                        <span class="input-group-text" id="inputGroup-sizing-default">@</span>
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
                            <input type="submit" class="btn btn-success" value="Connexion" />
                        </div>
                    </div>
                    <div class="clearfix col-lg-12" style="line-height: 20px;">&nbsp;</div>
                    <!--div class="col-lg-12 col-md-12" style="">
                        <?php //include ($app->includeFile('user-social-login')); ?>
                    </div-->
                    <div class="form-group col-lg-12 col-md-12">
                        <div class="col-md-12 control">
                            <div style="padding-top:15px;text-align: center;" >
                                Déjà inscrit ? <a href="<?=$app->getLink('authentification','acces-membres',array('PParam'=>array($this->Application)))?>">S'inscrire</a>
                            </div>
                        </div>
                    </div>
                </div>
            </form> 
        </div>                     
    </div>  
</div>