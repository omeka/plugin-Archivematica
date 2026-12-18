<?php echo head(['title' => __('Import DIP'), 'bodyclass' => 'archivematica add']); ?>
<?php echo $this->partial('archivematica-navigation.php'); ?>
<?php echo flash(); ?>

<form method="post" enctype="multipart/form-data">
<section class="seven columns alpha">
    <?php echo $form->getElement('dip_file'); ?>
    <?php echo $form->getElement('collection_id'); ?>
    <?php echo $form->getElement('public'); ?>
    <?php echo $form->getElement('comment'); ?>
    <?php echo $csrf; ?>
</section>
<section class="three columns omega">
    <div id="save" class="panel">
        <input type="submit" class="submit full-width green button" value="<?php echo __('Import'); ?>">
    </div>
</section>
</form>

<script type="text/javascript">
jQuery(document).ready(function () {
    // Reject a chosen DIP file that exceeds the maximum file size
    jQuery('#dip_file').on('change', function () {
        var input = jQuery(this);
        var maxSize = parseInt(input.data('max-file-size'), 10);
        input.siblings('ul.error').remove();
        input.removeAttr('aria-invalid aria-describedby');
        if (!this.files[0] || !maxSize || this.files[0].size <= maxSize) {
            return;
        }
        input.val('');
        input.attr({'aria-invalid': 'true', 'aria-describedby': 'dip_file-error'});
        jQuery('<ul class="error" id="dip_file-error" role="alert">')
            .append(jQuery('<li>').text(input.data('size-error')))
            .insertAfter(input);
    });
});
</script>
<?php echo foot(); ?>
