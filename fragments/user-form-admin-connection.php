<div id="loginbox" class="mainbox" style="padding: 10px;">                    
    <div class="panel panel-info" style="width:100%;border: 1px solid var(--LookAndFeel);">
        <div class="panel-heading" style="height: 45px;line-height: 45px;text-align: center;background: var(--LookAndFeel);">
            <div class="panel-title" style="color:white;">Accès administrateur</div>
        </div>     
        <div style="padding:20px" class="panel-body" >
            <form id="Connexion" class="form-horizontal" role="form" name="MemberAdminForm" method="post">
                <input type="hidden" name="formName" value="MemberAdminForm"/>
                <?php if(sizeof($this->MemberAdminForm->getValidator()->getErrors())>0) { ?>
                    <div id="login-alert" class="alert alert-danger col-sm-12" >
                        <ul> <?php foreach ($this->MemberAdminForm->getValidator()->getErrors() as $champ=>$errItem) { echo '<li style="color:black">'.$champ.' : '.$errItem.'</li>'; }?> </ul>
                    </div>
                <?php } ?>
                <div style="margin-bottom: 20px" class="input-group">
                    <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
                    <input id="login-username" type="text" class="form-control" name="code" value="" placeholder="Code" required="true">                                        
                </div>
                <div style="margin-bottom: 20px" class="input-group">
                    <span class="input-group-addon"><i class="glyphicon glyphicon-lock"></i></span>
                    <input id="login-password" type="password" class="form-control" name="password" value="" placeholder="mot de passe" required="true">
                </div>   
                <div class="form-group col-lg-12 col-md-12">
                    <div class="col-sm-12 controls" style="text-align: center;">
                        <input type="submit" class="btn btn-success" value="Connexion" style="background: var(--LookAndFeel);border-color:  var(--LookAndFeel);"/>
                    </div>
                </div>

            </form> 
        </div>                     
    </div>
</div>