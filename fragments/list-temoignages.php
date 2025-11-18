
<?php if(sizeof($this->temoignages)>0){ ?>
    <!-- partenaires Start -->
    <div class="container-xxl py-3" style="background: #F0F8FF;">
        <div class="container">
            <div class="text-center mx-auto mb-0 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
                <h3 class="mb-2">
                    <i class="bi bi-chat-square-dots-fill"></i>
                    Avis clients 
                </h3>
            </div>
            <div class="owl-carousel testimonial-carousel wow fadeInUp" data-wow-delay="0.1s">
                
                <?php foreach ($this->temoignages as $k=>$v){ ?>
                    
                    <div class="testimonial-item bg-light rounded p-2">
                        <div class="bg-white border rounded p-3" style="text-align: justify;">
                            <div class="d-flex align-items-center" style="float:left;border: 1px dashed #B2EADD;background: #F8F9FA ;padding:2px;margin-right:10px;">
                                <img class="img-fluid flex-shrink-0 rounded" src="<?=$app->getImage('avatar.png');?>" alt="" style="width: 45px; height: 45px;"/>
                                <div class="ps-3">
                                    <h6 class="fw-bold mb-1"><?=$v->tem_prenom?></h6>
                                    <small>
                                        <?=($app->getRoute()->getRouteName()=='etudes' ? 'Etudiant(e)' : '')?>
                                    </small>
                                </div>
                            </div> 
                            <?=substr($v->tem_message, 0, 180).'...'?>
                        </div>
                    </div>
                    
                <?php } ?>
            </div>
        </div>
    </div>
    <!-- partenaires End -->
<?php } ?>
