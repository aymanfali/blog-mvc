<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body> 
    <p>Here is your posts:</p>
    <ul>
    <?php
        
        foreach($posts as $post){
            echo "<li>".$post['title']."</li>";
        }
    ?>
    </ul>
</body>
</html>
