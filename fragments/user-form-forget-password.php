<div id="loginbox" class="mainbox">                    
    <div class="panel panel-info shadow-sm p-3 mb-5 bg-body-tertiary" style="width:100%;border: 1px solid var(--primary);">
        <div class="panel-heading" style="height: 40px;background: var(--primary);padding:5px;color:white;line-height: 30px;">
            <div class="panel-title" style="text-align: center;">
                Mot de passe perdu
            </div>
        </div>     
        <div style="padding-top:20px" class="panel-body" >
            <form id="MemberPasswordForm" class="form-horizontal" role="form" name="MemberPasswordForm" method="post">
                <div class="row" style="padding: 10px;">
                    <input type="hidden" name="formName" value="MemberPasswordForm"/>
                    <input type="hidden" class="form-control" name="passwd1" value="Fack2Password"/>
                    <input type="hidden" class="form-control" name="passwd2" value="Fack2Password"/>
                    <div class="col-lg-12 col-md-12" style="">
                        Si vous avez oublié votre mot de passe, veuillez saisir l'email que vous avez utilisé durant votre inscription
                    </div>
                    <div class="clearfix col-lg-12" style="line-height: 40px;">&nbsp;</div>
                    <?php if(sizeof($this->MemberPasswordForm->getValidator()->getErrors())>0) { ?>
                    <ul style="margin-bottom: 15px;"> <?php foreach ($this->MemberPasswordForm->getValidator()->getErrors() as $champ=>$errItem) { echo '<li style="color:red;">'.$errItem.'</li>'; }?> </ul>
                    <?php } ?>
                    <div class="col-lg-12 col-md-12" style="margin-bottom: 20px">
                        <div class="input-group mb-1">
                            <span class="input-group-text" id="inputGroup-sizing-default">Adresse mail</span>
                            <input type="text" size="40" class="form-control" name="email" id="email" value="" placeholder="votre email" required="true">
                        </div>                                
                    </div>
                    
                    <div class="form-group col-lg-7 col-md-7">
                        <div class="col-md-12 control">
                            <div style="padding-top:15px;text-align: center;" >
                                Pas encore inscrit ? <a href="<?=$app->getLink('authentification','inscription-membres',array('PParam'=>array($this->Application)))?>">inscrivez-vous</a>
                            </div>
                        </div>
                    </div>
                    <div class="form-group col-lg-5 col-md-5">
                        <div class="col-sm-12 controls" style="text-align: right;">
                            <input type="submit" class="btn btn-success" value="Me le rappeler" />
                        </div>
                    </div>
                </div>
            </form> 
        </div>                     
    </div>  
</div>