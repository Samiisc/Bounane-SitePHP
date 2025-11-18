<style type="text/css">
    .animate-charcter
{
   text-transform: uppercase;
  background-image: linear-gradient(
    -225deg,
    #231557 0%,
    #44107a 29%,
    #ff1361 67%,
    #fff800 100%
  );
  background-size: auto auto;
  background-clip: border-box;
  background-size: 200% auto;
  color: #fff;
  background-clip: text;
  text-fill-color: transparent;
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  animation: textclip 2s linear infinite;
  display: inline-block;
      font-size: 190px;
}

@keyframes textclip {
  to {
    background-position: 200% center;
  }
}
</style>
<?php if(sizeof($this->Slider)>0){?>
    <div id="header-carousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
        <div class="carousel-inner" style="">
            <?php if ($app->getRoute()->isRouteNameEquals('home')){?>
                <?php for ($i=1; $i<14; $i++){?>
                    <div class="carousel-item <?=$i==1 ? 'active' : ''?>">
                        <img class="w-100" src="<?=$app->getImage('bs_main_page'.$i.'.jpg')?>" alt="Image" style="height: 500px;">
                        <div class="carousel-caption">
                            <div class="container">
                                <div class="row justify-content-center">
                                    <div class="col-lg-7 text-center">
                                        <!--p class="fs-4 text-white animated zoomIn" style="font-size: 5rem;"><?//=$value->sli_titre?></p>
                                        <h1 class="display-1 text-white mb-4 " style="font-size: 3rem;"><?//=$value->sli_description?></h1-->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            <?php } else { ?>
                <?php foreach ($this->Slider as $key=>$value){?>
                    <div class="carousel-item <?=$key==0 ? 'active' : ''?>">
                        <img class="w-100" src="<?=$app->getImage($value->sli_image)?>" alt="Image" style="height: 500px;">
                        <div class="carousel-caption">
                            <div class="container">
                                <div class="row justify-content-center">
                                    <div class="col-lg-7 text-center">
                                        <p class="fs-4 text-white animated zoomIn" style="font-size: 5rem;"><?=$value->sli_titre?></p>
                                        <h1 class="display-1 text-white mb-4 " style="font-size: 3rem;"><?=$value->sli_description?></h1>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            <?php } ?>
            
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#header-carousel"
            data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#header-carousel"
            data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
<?php } ?>