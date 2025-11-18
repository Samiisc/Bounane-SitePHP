<!DOCTYPE HTML>
<html lang="en">
    <head>
        <title><?=$this->Headers->Titre.' : '.$this->title?></title>
        <meta charset="<?=$this->Headers->Charset?>"/>
        <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
        <meta name="Content-Type" content="<?=$this->Headers->Encodage?>"/>
        <meta name="description" content="<?=$this->Headers->Description?>"/>
        <meta name="keywords" content="<?=$this->Headers->Motcles?>"/>
        <meta name="author" content="<?=$this->Headers->Auteur?>"/>
        <meta name="identifier-URL" content="<?=$this->Headers->Base?>"/>
        <meta name="revisit-after" content="<?=$this->Headers->Revisit?>"/>
        <meta name="robots" content="<?=$this->Headers->Robots?>"/>
        <meta http-equiv="Content-type" content="text/html; charset=utf-8" />
        <!--meta http-equiv="refresh" content="<//=$this->Headers->Refresh?>"-->
        <meta http-equiv="content-language" content="<?=$this->Headers->Languages?>"/>
        <meta name="viewport" content="<?=$this->Headers->Viewport?>"/>
        <link rel="sitemap" type="application/xml" title="Sitemap" href="<?=$this->Headers->SiteMap?>" />
        
        <!-- Google Web Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Inter:wght@700;800&display=swap" rel="stylesheet">
        
        <!-- Chargement des styles de la page en cours -->
        <?php foreach($this->JsAndCssFiles['styles'] as $key=>$value){?>
            <link href="<?=$app->getPathLevel().$value?>" rel="stylesheet" type="text/css"/>
        <?php } ?>
        <!-- maint style color-->
        <style type="text/css">
            :root {
                --LookAndFeel: #<?=$this->domaine[0]['dom_couleur']?>;
                --FontStyle : <?=$this->domaine[0]['dom_style']?>;
            }
            .custom-tooltip {
                --bs-tooltip-bg: var(--bd-violet-bg);
                --bs-tooltip-color: var(--bs-white);
            }
        </style>
        <!-- Chargement des script de la page en cours -->
        <?php foreach($this->JsAndCssFiles['scripts'] as $key=>$value){?>
            <script src="<?=$app->getPathLevel().$value?>"></script>
        <?php } ?>
    </head>
    <body>
        <!-- Chargement du fichier écran -->
        <?php include ($this->includeFile);?>
    </body>
    <!-- Chargement des scripts en bas de page -->
    <?php foreach($this->JsAndCssFiles['footer'] as $key=>$value){?>
        <script src="<?=$app->getPathLevel().$value?>"></script>
    <?php } ?>
        
    <?php include ($app->includeFile('jquery')); ?>
</html>