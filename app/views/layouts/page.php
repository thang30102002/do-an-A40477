<?php
$this->render('blocks/header');
?>
<div class="hh-page bg-light min-vh-100">
    <!-- Header is already sticky-top, no spacer needed if we want to connect with Hero -->
    <div class="hh-page-content">
        <?php require _DIR_ROOT . '/app/views/' . $_layout_inner . '.php'; ?>
    </div>
</div>
<?php $this->render('blocks/footer'); ?>
</body>
</html>
