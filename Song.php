<?php
$title = "Bulong";
$artist = "December Avenue";
$mood = "Sad";
$verseCount = 2;
$repeatChorus = 2;

$nouns = ["nararamdaman", "kamay", "mata", "pagibig", "puso", "ilaw", "dilim", "liwanag", "bituin", "tabi", "kagandahan", "isip"];
$verbs = ["masabi", "makalapit", "nanginginig", "sabik", "walang mintis", "pagtigil", "ibigin", "malilinlang", "mapakali", "tingin", "bumubulong", "inuukit"];
$adjectives = ["sabik", "walang mintis", "mapakali", "sadyang", "kagandahang"];

$verse1 = [
    "Hindi masabi ang nararamdaman",
    "Di makalapit sadyang nanginginig na lang",
    "Mga kamay na sabik sa piling mo",
    "Ang 'yong matang walang mintis sa pagtigil ng aking mundo"
];

$chorus = [
    "Ako'y alipin ng pag-ibig mo",
    "Handang ibigin ang 'sang tulad mo",
    "Hangga't ang puso mo'y sa akin lang",
    "Hindi ka na malilinlang",
    "Ikaw ang ilaw sa dilim",
    "At ang liwanag ng mga bituin"
];

$verse2 = [
    "Hindi mapakali hanggang tingin na lang",
    "Bumubulong sa'yong tabi",
    "Sadyang walang makapantay",
    "Sa kagandahang inuukit mo sa isip ko"

];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $title; ?></title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(to bottom,rgb(197, 211, 185),rgb(118, 132, 133));
            color:rgb(5, 5, 5);
            padding: 40px;
            max-width: 800px;
            margin: auto;
            line-height: 1.6;
        }
        h1 {
            font-size: 2.5em;
            color:rgb(9, 10, 10);
            margin-bottom: 0;
        }
        h2 {
            font-size: 1.5em;
            color:rgb(13, 13, 14);
            margin-top: 5px;
            margin-bottom: 20px;
        }
        p:first-of-type {
            font-style: italic;
            color:rgb(20, 22, 22);
            margin-bottom: 30px;
        }
        h3 {
            color: #c0392b;
            border-bottom: 2px solid #e74c3c;
            padding-bottom: 5px;
            margin-top: 40px;
        }

    </style>
</head>
<body>

    <h1><?php echo $title; ?></h1>
    <h2><?php echo $artist; ?></h2>
    <p>Mood: <?php echo $mood; ?></p>
    
    <h3>Verse 1</h3>
    <?php foreach ($verse1 as $line) {
        echo "<p>$line</p>";
    } ?>

    <?php for ($i = 0; $i < $repeatChorus; $i++) { ?>
        <h3>Chorus</h3>
        <?php foreach ($chorus as $line) {
            echo "<p>$line</p>";
        } ?>
    <?php } ?>

    <h3>Verse 2</h3>
    <?php foreach ($verse2 as $line) {
        echo "<p>$line</p>";
    } ?>

    <h3>Final Chorus</h3>
    <?php foreach ($chorus as $line) {
        echo "<p>$line</p>";
    } ?>

</body>
</html>