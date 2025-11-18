<!-- Search Start -->
<div class="container-fluid booking mt-5 pb-5" id="" style="padding-bottom: 0px !important;">
    <div class="container pb-5" style="">

        <div class="row align-items-start">
            <div class="col-lg-5 col-md-5 col-sm-12 col-xs-12">
                <h2>Les <span style="color: var(--LookAndFeel);">avantages</span> d'avoir un compte <span style="color: var(--LookAndFeel);">membre</span></h2>
                <hr style="border-color: var(--LookAndFeel);"/>
                <p><i class="fa fa-check me-3"></i>Régions (42)</p>
                <p><i class="fa fa-check me-3"></i>Villes (82)</p>
                <p><i class="fa fa-check me-3"></i>Quartiers (245)</p>
            </div>
            
            <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                
                <div id="loginbox" class="mainbox" style="padding: 10px;max-width: 350px;">                    
                    <div class="panel panel-info" style="width:100%;border: 1px solid var(--LookAndFeel);">
                        <div class="panel-heading" style="height: 45px;line-height: 45px;text-align: center;background: var(--LookAndFeel);">
                            <div class="panel-title">Connexion membres</div>
                        </div>     
                        <div style="padding:20px" class="panel-body" >
                            <form id="Connexion" class="form-horizontal" role="form" name="Connexion" method="post">
                                <input type="hidden" name="formName" value="Connexion"/>
                                <?php if(sizeof($this->Connexion->getValidator()->getErrors())>0) { ?>
                                    <div id="login-alert" class="alert alert-danger col-sm-12">
                                        <ul> <?php foreach ($this->Connexion->getValidator()->getErrors() as $champ=>$errItem) { echo '<li>'.$champ.' : '.$errItem.'</li>'; }?> </ul>
                                    </div>
                                <?php } ?>
                                <div style="margin-bottom: 20px" class="input-group">
                                    <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
                                    <input id="login-username" type="email" class="form-control" name="login" value="<?=$this->Connexion->getLogin()?>" placeholder="votre email" required="true">                                        
                                </div>
                                <div style="margin-bottom: 20px" class="input-group">
                                    <span class="input-group-addon"><i class="glyphicon glyphicon-lock"></i></span>
                                    <input id="login-password" type="password" class="form-control" name="password" value="<?=$this->Connexion->getPassword()?>" placeholder="mot de passe" required="true">
                                </div>   
                                <div class="col-lg-12 col-md-12" style="text-align: center;">
                                    <div class="switch_box box_1" style="line-height: 20px;">
                                        <div class="pretty p-default p-default">
                                            <input type="checkbox" name="vente"/>
                                            <div class="state p-success">
                                                <label>&nbsp;Se souvenir de moi</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group col-lg-12 col-md-12">
                                    <div class="col-sm-12 controls" style="text-align: center;">
                                        <input type="submit" class="btn btn-success" value="Connexion" style="background: var(--LookAndFeel);border-color:  var(--LookAndFeel);"/>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="col-md-12 control">
                                        <div style="padding-top:15px;text-align: center;" >
                                            Pas encore inscrit ? <a href="<?=$app->getLink('authent','inscription')?>">inscrivez-vous</a>
                                        </div>
                                    </div>
                                    <div class="col-md-12 control">
                                        <div style="padding-top:15px;text-align: center;" >
                                            <a href=""> <i class="fa fa-warning"></i> Mot de passe oublié ?</a>
                                        </div>
                                    </div>                                    
                                </div>    
                            </form> 
                        </div>                     
                    </div>
                    
                    
                    
                </div>
                
                
                
            </div>
            
            <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12" style="vertical-align: top;">
                <div class="form-group"> 
                        
                        <div style="width: 100%;text-align: center;margin-top: 10px;text-align: justify;">
                            <div style="border-top: 1px solid var(--LookAndFeel);border-bottom: 1px solid var(--LookAndFeel);">
                                <i>
                                    Si vous disposez d'un compte membre, vous pouvez utiliser les réseaux sociaux pour vous connecter.
                                </i>
                            </div>
                            <div class="login-box">
                                <div class="col-lg-12 col-md-12" style="padding-left: 0px;"><a href="#" class="social-button" id="facebook-connect"> <span>Connection avec Facebook</span></a></div>
                                <div class="col-lg-12 col-md-12" style="padding-right: 0px;"><a href="#" class="social-button" id="google-connect"> <span>Connection avec Google</span></a></div>
                                <div class="col-lg-12 col-md-12" style="padding-left: 0px;"><a href="#" class="social-button" id="twitter-connect"> <span>Connection avec Twitter</span></a></div>
                                <div class="col-lg-12 col-md-12" style="padding-right: 0px;"><a href="#" class="social-button" id="linkedin-connect"> <span>Connection avec LinkedIn</span></a></div>
                            </div>
                        </div>
                    </div>
            </div>
        </div>
        
    </div>
</div>