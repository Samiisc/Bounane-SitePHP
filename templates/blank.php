<?php if(sizeof($app->getAppMessage ())>0) {?>
    <script type="text/javascript">
        alertify.set('notifier','position', 'top-center');
        <?php if($app->getAppMessage ()['level']=='success') {?>
            alertify.success('<?=$app->getAppMessage ()['message']?>');
        <?php } ?>
        <?php if($app->getAppMessage ()['level']=='warning') {?>
            alertify.warning('<?=$app->getAppMessage ()['message']?>');
        <?php } ?>
        <?php if($app->getAppMessage ()['level']=='danger') {?>
            alertify.error('<?=$app->getAppMessage ()['message']?>');
        <?php } ?>
    </script>
<?php } ?>
<?php
include ($this->getFile());