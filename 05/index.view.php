<!DOCTYPE html>
<html>
<head>
    <title>Zadanie 5</title>
</head>
<body>
<nav>
    <ul>
       <?php function generateMenu($items): string {
           $menuString = '';
           foreach ($items as $item) {
             $elementString =  '<li><a href="' . $item['url'].'">'.$item['label'] . '</a></li>';
             $menuString = $menuString  .  $elementString  ;
           }

        return $menuString;
       }

      echo generateMenu($menu); ?>

    </ul>
</nav>
</body>
</html>