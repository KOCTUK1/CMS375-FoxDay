<!DOCTYPE html>
<html>
<head>
    <title>Fox Day Events</title>
</head>
<body>
    <h1>Fox Day Events</h1>

    <?php
        $Events = [
            ["title" => "Fox Day Scavenger Hunt","time" => "11:00am-1:00pm","location" => "Mills Lawn","description" => "First to find all 10 items around campus wins $50 gift card"],
            ["title" => "Dance Battle With The Fox","time" => "3:00pm-3:30pm","location" => "Tiedke Center for Theater and Dance","description" => "Come see students try to beat the ultimate dance master, The Fox"],
            ["title" => "Water Balloon Fight With Professors","time" => "3:30pm-5:00pm","location" => "Mills Lawn","description" => "Come release some finals stress by battleing it out with your professor"],
            ["title" => "Album signing with Sabrina Carpenter","time" => "5:30pm-7:30pm","location" => "KWR Galloway Room","description" => "Come buy Sabrina Carpenters new album and get it signed"]
        ];

          foreach ($Events as $Event) {
	    echo "<div>";
            echo "<h2>" . $Event["title"] . "</h2>";
            echo "<p>Time: " . $Event["time"] . "</p>";
            echo "<p>Location: " . $Event["location"] . "</p>";
            echo "<p>Description: " . $Event["description"] . "</p>";
            echo "</div>";
          }

        echo "<a href='index.html'>Go back</a>";
    ?>

</body>
</html>