<div style="border:1px solid var(--LookAndFeel);border-radius: 5px;padding:5px;">
    Cette page principal permet d'afficher l'ensemble des objets (tables) systèmes qui stoke vos données et qui permettent le bon fonctionnement de la plateforme.
    Les informations sont disposées par catégorie mais les liens logiques les unissant ne sont pas affichés, pour cela, veuillez vous adresser à votre administrateur de base de données.
</div>

<?php if(sizeof($this->Objets)>0){ ?>
<br/>
<div class="row">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-bottom: 10px;">
        <ul class="nav nav-tabs" id="myTab" role="tablist">
        <?php foreach ($this->Objets as $key=>$value){ ?>
            <li class="nav-item" role="presentation">
                <button class="nav-link <?=$key=='commun' ? 'active' : ''?>" id="<?=$key?>" data-bs-toggle="tab" data-bs-target="#<?=$key?>-pane" type="button" role="tab" aria-controls="<?=$key?>-pane" aria-selected="<?=$key=='commun' ? 'true' : 'false'?>">
                    <?php 
                        if($key=='immobiliers'){ 
                            echo '<span class="fa fa-home-user"></span>';
                        } elseif($key=='voyages'){ 
                            echo '<span class="fa fa-plane-departure"></span>';
                        } elseif($key=='emplois'){ 
                            echo '<span class="fa fa-search-plus"></span>';
                        } elseif($key=='etudes'){ 
                            echo '<span class="fa fa-graduation-cap"></span>';
                        } elseif($key=='contact'){ 
                            echo '<span class="fa fa-contact-card"></span>';
                        } elseif($key=='email'){ 
                            echo '<span class="fa fa-envelope"></span>';
                        } else {
                            echo '<span class="fa fa-gears"></span>';
                        }
                    ?> 
                    &nbsp;<?= ucfirst($key)?>
                </button> 
            </li>
        <?php } ?>
        </ul>
        <div class="tab-content" id="myTabContent">
            <?php foreach ($this->Objets as $key=>$value){ ?>
                <?php if(sizeof($value)==0){ ?> 
                    <div class="tab-pane fade show <?=$key=='commun' ? 'active' : ''?>" id="<?=$key?>-pane" role="tabpanel" aria-labelledby="<?=$key?>" tabindex="0">
                        <i> Aucune donnée à afficher </i>
                    </div>
                <?php } else { ?>
                    <div class="tab-pane fade show <?=$key=='commun' ? 'active' : ''?>" id="<?=$key?>-pane" role="tabpanel" aria-labelledby="<?=$key?>" tabindex="0" style="padding: 15px;">
                        <div class="row">
                        <?php foreach ($value as $k=>$v){ ?>
                            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12 card border-left-success shadow h-2" style="margin-bottom: 5px;">
                                <div class="card-body" style="padding:2px;">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col-auto">
                                            <i class="fa-solid fa-table-cells fa-1x text-gray-300"  style="color:#61C98B;"></i>
                                        </div>
                                        <div class="col mr-3">
                                            <div class="h6 mb-0 font-weight-bold text-gray-800" style="text-align: left;">
                                                <a href="#"><span style="color:rosybrown;font-size: 14px;">&nbsp;<?= ucfirst($v)?></span></a>
                                                <span class="badge bg-danger" style="border-radius: 18px;float: right;"><?=($key=='commun' ? $this->Compteurs[$v] : $this->Compteurs[$key.'_'.$v])?></span> 
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                        </div>
                    </div>
                <?php } ?>
            <?php } ?>
        </div>
    </div>
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-bottom: 10px;">
        
    </div>
</div>
<?php } ?>

<div style="border:1px solid var(--LookAndFeel);border-radius: 5px;padding:5px;text-align: center;vertical-align: bottom;">
    Soit un total de <span style="color:var(--LookAndFeel);"><?=$this->NBobjets?></span> objets trouvés dans la bases de données du système.
</div>