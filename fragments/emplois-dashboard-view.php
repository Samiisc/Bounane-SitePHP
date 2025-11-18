<style type="text/css">
    tbody{
        font-size:13px;
    }
    tr{
        text-align: left;
    }
    td{
        padding:0px;
    }
    label{
        margin-bottom: 0px;
    }
</style>

<div class="row">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="text-align: center;background: #fff;">
        <img src="<?=$app->getImage('maintenance.jpg')?>" alt="Maintenance" style="max-height: 400px;width: 60%;"/>
    </div>
</div>

<script type="text/javascript">
    new DataTable('#example', {
        responsive: true,
        pageLength: 10,
        language: {
            info: 'Affichage de _PAGE_ sur _PAGES_ pages',
            infoEmpty: 'Auncun enregistrement',
            infoFiltered: '(Affichage de _MAX_ lignes)',
            lengthMenu: 'Affichage de _MENU_ enregistrements par page',
            zeroRecords: 'Aucune information - désolé',
            search: 'Recherche'
        }
    });
</script>