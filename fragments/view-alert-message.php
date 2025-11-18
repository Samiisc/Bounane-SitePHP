<?php if(sizeof($this->viewMsg)>0) { ?>
    <div class="container-xxl py-5" id="alert-message" style="padding-top: 5px !important;padding-bottom: 20px !important;">
        <div class="container">
            <div class="row g-5 align-items-start">
                <div class="col-lg-12 col-md-12 col-sm-12 col-md-12" style="margin-top:0px;">
                    <div class="alert alert-<?=$this->viewMsg['level']?> alert-dismissible fade show" role="alert">
                        <?=$this->viewMsg['message']?>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close" id="view-alert" style="float: right;">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php } ?>