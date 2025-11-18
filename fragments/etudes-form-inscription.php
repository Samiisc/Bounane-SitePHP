<form method="post" id="MemberInscriptionForm" class="form-horizontal" role="form" name="MemberInscriptionForm">
    <input type="hidden" name="formName" value="MemberInscriptionForm"/>
   
    <div class="row g-3">
        
        <?php if(sizeof($this->MemberInscriptionForm->getValidator()->getErrors())>0) { ?>
        <div class="col-lg-12">
            <div id="login-alert" class="alert alert-danger col-sm-12" style="font-weight: lighter;font-size: 12pt;">
                <ul style="line-height: 20px;"> <?php foreach ($this->MemberInscriptionForm->getValidator()->getErrors() as $champ=>$errItem) { echo '<li style="color:#D10024 !important;">'.$champ.' : '.$errItem.'</li>'; }?> </ul>
            </div>
        </div>
        <?php } ?>
        
        <div class="col-xl-6">
            <input type="text" class="form-control bg-light border-1" name="prenom" value="<?=$this->MemberInscriptionForm->getPrenom()?>" placeholder="Votre prénom" style="height: 45px;" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default" required="true">
        </div>
        <div class="col-6">
            <input type="text" class="form-control bg-light border-1" name="nom" value="<?=$this->MemberInscriptionForm->getNom()?>" placeholder="Votre nom" style="height: 45px;" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default" required="true">
        </div>
        <div class="col-12">
            <input type="text" class="form-control bg-light border-1" name="login" value="<?=$this->MemberInscriptionForm->getLogin()?>" placeholder="Votre email" style="height: 45px;" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default" required="true">
        </div>
        <div class="col-12">
            <label for="passwd1">Mot de passe</label>
            <input type="password" class="form-control bg-light border-1" name="passwd1" value="<?=$this->MemberInscriptionForm->getPasswd1()?>" placeholder="Mot de passe" style="height: 40px;" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default" required="true">
        </div>
        <div class="col-12">
            <label for="passwd2">Resaisir le mot de passe</label>
            <input type="password" class="form-control bg-light border-1" name="passwd2" value="<?=$this->MemberInscriptionForm->getPasswd2()?>" placeholder="resaisir le mot de passe" style="height: 40px;" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default" required="true">
        </div>
        <div class="col-12">
            <button class="btn btn-primary w-100 py-3" type="submit">Créer mon compte</button>
        </div>
    </div>
</form>