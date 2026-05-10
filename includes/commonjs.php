<script type="text/javascript" src="<?= $baseurl ?>assets/js/commonJs.js"></script>
<script type="text/javascript" src="<?= $baseurl ?>assets/js/lightgallery-all.min.js"></script>

<script type="text/javascript" src="<?= $baseurl ?>assets/js/main.js?v=0.2"></script>
<script type="text/javascript">
    $(document).ready(function() {
        $('.gallery-grid').lightGallery({
            thumbnail: true
        });
    });
</script>

<script type="text/javascript">
    $(document).ready(function() {
        $('.pdf-grid').lightGallery({
          selector: '.gallery-item',
    thumbnail: true,
        });
    });
</script>