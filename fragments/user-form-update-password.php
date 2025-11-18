<div id="loginbox" class="mainbox">                    
    <div class="panel panel-info shadow-sm p-3 mb-5 bg-body-tertiary" style="width:100%;border: 1px solid var(--primary);">
        <div class="panel-heading" style="height: 40px;background: var(--primary);padding:5px;color:white;line-height: 30px;">
            <div class="panel-title" style="text-align: center">
                <i class="fa fa-edit"></i> Mettre à jour votre mot de passe
            </div>
        </div>     
        <div style="padding-top:20px" class="panel-body" >
            <form id="MemberPasswordForm" class="form-horizontal" role="form" name="MemberPasswordForm" method="post">
                <div class="row" style="padding: 10px;">
                    <input type="hidden" name="formName" value="MemberPasswordForm"/>
                    <input type="hidden" name="email" value="<?=$this->MemberPasswordForm->getEmail()?>" readonly="true">
                    <div class="clearfix col-lg-12" style="line-height: 10px;">&nbsp;</div>
                    <?php if(sizeof($this->MemberPasswordForm->getValidator()->getErrors())>0) { ?>
                    <ul style="margin-bottom: 15px;text-align: center;"> <?php foreach ($this->MemberPasswordForm->getValidator()->getErrors() as $champ=>$errItem) { echo '<li style="color:red;">'.$errItem.'</li>'; }?> </ul>
                    <?php } ?>
                    <div class="clearfix col-lg-12" style="line-height: 10px;">&nbsp;</div>
                    <div class="input-group mb-3">
                        <span class="input-group-text" id="inputGroup-sizing-default">Password</span>
                        <input type="password" class="form-control" name="passwd1" value="<?=$this->MemberPasswordForm->getPasswd1()?>" placeholder="Mot de passe" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default" required="true">
                    </div>
                    <div class="input-group mb-3">
                        <span class="input-group-text" id="inputGroup-sizing-default">Confirmer</span>
                        <input type="password" class="form-control" name="passwd2" value="<?=$this->MemberPasswordForm->getPasswd2()?>" placeholder="Resaisir le mot de passe" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default" required="true">
                    </div>
                    <div class="clearfix col-lg-12" style="line-height: 20px;">&nbsp;</div>
                    <div class="form-group col-lg-6 col-md-6">
                        Vous vous souvenez de votre mot de passe ? <a href="<?=$app->getLink('authentification','acces-membres',array('PParam'=>array($this->Application)))?>">connectez-vous</a>
                    </div>
                    <div class="form-group col-lg-6 col-md-6">
                        <div class="col-sm-12 controls" style="text-align: right;">
                            <input type="submit" class="btn btn-success" value="Mettre à jour" />
                        </div>
                    </div>
                </div>
            </form> 
        </div>                     
    </div>  
</div>