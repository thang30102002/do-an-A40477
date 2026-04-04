<?php
$this->render('blocks/header');
?>
<div class="hh-simple-page bg-light min-vh-100">
    <div class="header-spacer" style="height: 80px;"></div>
    <div class="container py-5 animate-up">
        <?php require _DIR_ROOT . '/app/views/' . $_layout_inner . '.php'; ?>
    </div>
</div>
<?php $this->render('blocks/footer'); ?>
