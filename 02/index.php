<!DOCTYPE html>
<html>
<head>
    <title>Data</title>
</head>
<body>
<?php

function showTime(): string
{
    return date("Y-m-d H:i");
}

?>
<H1>
    <?= showTime(); ?>
</H1>

</body>
</html>