<div class="container-xxl py-5" style="margin-top: 15px !important;">
    <div class="container">
        <div class="row"> 
            <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12"></div>
            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12" style="padding: 20px;">
                <?php if($this->uriError) {?>
                    <?php include ($app->includeFile('system-error-collector')); ?>
                <?php } else {?>
                    <?php include ($app->includeFile('user-form-forget-password')); ?>
                <?php } ?>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12"></div>
        </div>
    </div>
</div>