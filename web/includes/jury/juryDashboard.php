<?php 
$activeSection = $_GET['section'] ?? '';
?>

<?php if ($activeSection == ''): ?>
    <?php include "juryQuickAction.php"; ?>
<?php endif; ?>

<?php if ($activeSection == 'eval-assitant'): ?>
    <?php include "juryEval.php"; ?>
<?php endif; ?>