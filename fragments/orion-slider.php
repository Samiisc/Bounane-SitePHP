<?php if(sizeof($this->Slider)>0){?>
    <div class="content-slider">
        <?php foreach ($this->Slider as $key=>$value){?>
            <input type="radio" id="banner<?=($key+1)?>" class="sec-1-input" name="banner" checked>
        <?php } ?>
        <div class="slider">
            <?php foreach ($this->Slider as $key=>$value){?>
                <div id="top-banner-<?=($key+1)?>" class="banner" style="background: url('<?=$app->getImage($value->sli_image)?>') no-repeat center center;background-size: cover;">
                    <div class="banner-inner-wrapper header-text">
                        <div class="main-caption">
                            <h1 class="neon"><?=$value->sli_titre?></h1>
                            <h2 class="neon" style="font-size: 1.5rem;">
                                <span class="transbox text2"><?=$value->sli_description?></span>
                            </h2>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
        <nav>
            <div class="controls" style="background: gray;border-radius: 10px;">
                <?php foreach ($this->Slider as $key=>$value){?>
                    <label for="banner<?=($key+1)?>">
                        <span class="progressbar"><span class="progressbar-fill"></span></span>
                        <span class="text"><i class="<?=$value->sli_icon?>"></i> <a href="<?=$app->getLink(strtolower($value->sli_titre))?>" style="color:white;"> <?=$value->sli_titre?> </a></span>
                    </label>
                <?php } ?>
            </div>
        </nav>
    </div>
<?php } ?>