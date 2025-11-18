<div style="border: 0px solid #DBDEE1;font-size: 12px;">
    <?php foreach ($this->listePays as $key=>$value){ ?>
        <?php if($value->pay_garantie==1){ ?>
            <div style="border-bottom: 1px solid #DBDEE1;padding: 5px;line-height: 20px;"> 
                <a href="<?=$app->getLink($app->getRoute()->getRouteName(),'pre-inscription',array('PParam'=>array(strtolower(urlencode($value->pay_libelle)))))?>">
                    <?=$value->pay_libelle?>  
                </a>
                <img src="<?=$app->getImage($value->pay_drapeau)?>" alt="" style="width: 12%;height: 15px;border-radius: 10px;float: right;"/> 
            </div>
        <?php } ?>
    <?php } ?>
</div>