<div id="loginbox" class="mainbox">                    
    <div class="panel panel-info shadow-sm p-3 mb-5 bg-body-tertiary" style="width:100%;border: 1px solid var(--primary);">
        <div class="panel-heading" style="height: 40px;background: var(--primary);padding:5px;color:white;line-height: 30px;">
            <div class="panel-title" style="">
                <i class="fa fa-sign-in"></i> Connexion
                <a href="<?=$app->getLink('authentification','forget-password',array('PParam'=>array(strtolower($this->Application))))?>" style="float: right;color:white;"> <i class="fa fa-search-plus"></i> Mot de passe oublié ?</a>
            </div>
        </div>     
        <div style="padding-top:20px" class="panel-body" >
            <form id="MemberUserForm" class="form-horizontal" role="form" name="MemberUserForm" method="post">
                <div class="row" style="padding: 10px;">
                    <input type="hidden" name="formName" value="MemberUserForm"/>
                    <div class="col-lg-12 col-md-12" style="text-align: center;">
                        Veuillez vous identifier pour accéder au domaine <strong>«<?=ucfirst($this->Application)?>»</strong>
                    </div>
                    <div class="clearfix col-lg-12" style="line-height: 20px;">&nbsp;</div>
                    <?php if(sizeof($this->MemberUserForm->getValidator()->getErrors())>0) { ?>
                    <ul style="margin-bottom: 15px;text-align: center;"> <?php foreach ($this->MemberUserForm->getValidator()->getErrors() as $champ=>$errItem) { echo '<li style="color:red;">'.$errItem.'</li>'; }?> </ul>
                    <?php } ?>
                    <div class="col-lg-12 col-md-12" style="margin-bottom: 20px">
                        <div class="input-group mb-1">
                            <span class="input-group-text" id="inputGroup-sizing-default">Adresse mail</span>
                            <input id="login-username" type="text" class="form-control" name="login" value="<?=$this->MemberUserForm->getLogin()?>" placeholder="votre email" required="true">
                        </div>                                
                    </div>
                    <div class="col-lg-12 col-md-12" style="margin-bottom: 20px">
                        <div class="input-group mb-1">
                            <span class="input-group-text" id="inputGroup-sizing-default">Mot de passe</span>
                            <input id="login-password" type="password" class="form-control" name="password" value="<?=$this->MemberUserForm->getPassword()?>" placeholder="mot de passe" required="true">
                        </div>
                    </div>   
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
                    <!--div class="col-lg-12 col-md-12" style="">
                        <?php //include ($app->includeFile('user-social-login')); ?>
                    </div-->
                    <div class="form-group col-lg-12 col-md-12">
                        <div class="col-md-12 control">
                            <div style="padding-top:15px;text-align: center;" >
                                Pas encore inscrit ? <a href="<?=$app->getLink('authentification','inscription-membres',array('PParam'=>array($this->Application)))?>">inscrivez-vous</a>
                            </div>
                        </div>
                    </div>
                </div>
            </form> 
        </div>                     
    </div>  
</div>