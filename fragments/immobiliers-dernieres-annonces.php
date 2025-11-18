<div class="row g-0 gx-5 wow fadeInUp" data-wow-delay="0.3s">
    <!-- section title -->
    <div class="col-md-12" >
        <div class="section-title" style="margin-bottom: 15px;text-align: center;">
            <h5 class="title" style="color:var(--LookAndFeel);display: block;">Annonces</h5>
            <h5 class="title" style="color:var(--LookAndFeel);font-size: 12px;">Nos 8 dernieres publications</h5>
        </div>
    </div>
    <div class="tab-content" id="pills-tabContent">
        <div id="pills-locations" class="tab-pane fade show active" role="tabpanel" aria-labelledby="pills-locations-tab" style="background: #fff;padding: 5px;border-radius: 5px;">
            <div class="row g-4">
                <?php if (sizeof($this->lastAnnonces)>0){ ?>
                    <?php foreach ($this->lastAnnonces as $key=>$value){ ?>
                        <?php include ($app->includeFile('immobiliers-annonce')); ?>
                    <?php } ?>
                <?php } else { ?>
                    <div class="col-lg-12" style="color:gray;line-height: 15px;text-align: center;">
                        <i>Aunne annonnce n'est disponible en ce moment.</i>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
</div>