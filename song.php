

<?php
// BAUTISTA, MARK ANTHONY A.
// 6DWEB - CYB201 - 2091
// 20/11/2025
$title = "I Look in People's Windows";
$artist = "Taylor Swift";
$mood = "Melancholic Curiosity";

// MY NUMERIC VARS FOR MATH OPERATIONS
$verseCount = 4;
$repeatChorus = 2;

// WORDS THAT REPEAT A LOT IN THE SONG
$nounOut = "out";
$adjectiveSouth = "south";
$adverbNow = "now";
$nounDowntown = "downtown";

// WORD LISTS I EXTRACTED FROM SONG LYRICS
// ALL THE NOUNS
$nouns = ["death", "breath", "train", "feather", "wind", "windows", "glows", "wine", "table", "eyes", "head", "faces", "streets", "chances", "parties", "knowing"];
// ALL THE VERBS 
$verbs = ["died", "spied", "carried", "boarded", "taken", "blowing", "look", "drink", "stopped", "tilted", "ponder", "tried", "searching", "attend", "afflicted", "addicted"];
// ALL THE ADJECTIVES
$adjectives = ["tiniest", "north", "south", "golden", "nice", "deranged", "downtown", "transfixed"];
$adverbs = ["only"];
$repeatedWords = [$nounOut, $adjectiveSouth, $adverbNow, $nounDowntown];

// SONG PARTS BUILT WITH ARRAYS
$verse1 = [
    "I had " . $verbs[0] . " the " . $adjectives[0] . " " . $nouns[0],
    "I " . $verbs[1] . " the catch in your " . $nouns[1],
    ucfirst($nounOut) . ", " . $nounOut . ", " . $nounOut . ", " . $nounOut . ", " . $nounOut . ", " . $nounOut,
    ucfirst($adjectives[1]) . " bound I got " . $verbs[2] . " away",
    "As you " . $verbs[3] . " your " . $nouns[2],
    ucfirst($adjectiveSouth) . ", " . $adjectiveSouth . ", " . $adjectiveSouth . ", " . $adjectiveSouth . ", " . $adjectiveSouth . ", " . $adjectiveSouth
];

$preChorus1 = [
    "A " . $nouns[3] . " " . $verbs[4] . " by the " . $nouns[4] . " " . $verbs[5],
    "I'm " . $verbs[14] . " by the not " . $nouns[15] . ", so"
];

$chorus = [
    "I " . $verbs[6] . " in people's " . $nouns[5],
    ucfirst($adjectives[7]) . " by rose " . $adjectives[3] . " " . $nouns[6],
    "They have their friends over to " . $verbs[7] . " " . $adjectives[4] . " " . $nouns[7],
    "I " . $verbs[6] . " in people's " . $nouns[5],
    "In case you're at their " . $nouns[8],
    "What if your " . $nouns[9] . " looked up and met mine",
    "One more time"
];
// SECOND VERSE 
$verse2 = [
    "You had " . $verbs[8] . " and " . $verbs[9] . " your " . $nouns[10],
    "I still " . $verbs[10] . " what it meant",
    ucfirst($adverbNow) . ", " . $adverbNow . ", " . $adverbNow . ", " . $adverbNow . ", " . $adverbNow . ", " . $adverbNow,
    "I " . $verbs[11] . " " . $verbs[12] . " " . $nouns[11] . " on " . $nouns[12],
    "What are the " . $nouns[13] . " you'd be ",
    ucfirst($nounDowntown) . ", " . $nounDowntown . ", " . $nounDowntown . ", " . $nounDowntown
];

$preChorus2 = [
    "Does it feel alright to not know me?",
    "I'm " . $verbs[15] . " to the \"if " . $adverbs[0] . "\""
];

// CONCATENATION USING DOT OPERATOR
$fullTitle = $title . " by " . $artist;
$moodDescription = "Mood: " . $mood;

echo '<div class="container">';

// EXAMPLE 1 OF TYPE JUGGLING
$totalVersesFloat = 2.0; // FLOAT DATA TYPE
$totalVersesInt = 2; // INTEGER DATA TYPE
// MATH OPERATION WITH DIFFERENT TYPES
$totalVersesResult = $totalVersesFloat + $totalVersesInt; // FLOAT + INT = FLOAT

// EXAMPLE 2 OF TYPE JUGGLING  
$totalWordsString = "100"; // STRING DATA TYPE
$extraWords = 83; // INTEGER DATA TYPE
$totalWordsResult = $totalWordsString + $extraWords; // STRING + INT = INT

echo '<div class="header">';
echo '<div class="song-title">' . $title . '</div>';
echo '<div class="artist">by ' . $artist . '</div>';
echo '<div style="margin-top: 10px; font-style: italic;">' . $moodDescription . '</div>';

echo '<div style="margin-top: 15px; font-size: 14px;"><strong>Type Juggling Examples 1 and 2</strong><br>Song Parts: ' . $totalVersesResult . ' | Word Count: ' . $totalWordsResult . '</div>';
echo '<div style="margin-top: 10px; font-size: 12px; color: #666;">Made by: Bautista, Mark Anthony A. | CYB-201</div>';
echo '</div>';

// DISPLAY SECTION
echo '<h2 style="text-align: center; margin: 30px 0;">Song Lyrics</h2>';

// Show Verse 1
echo '<div class="verse">';
echo '<h3>Verse 1:</h3>';
foreach ($verse1 as $line) {
    echo $line . '<br>';
}
echo '</div>';

// Display Pre-Chorus 1
echo '<div class="verse" style="background-color: rgba(228, 228, 228, 0.62);">';
echo '<h3>Pre-Chorus 1:</h3>';
foreach ($preChorus1 as $line) {
    echo $line . '<br>';
}
echo '</div>';

// Display Chorus
echo '<div class="chorus">';
echo '<h3>Chorus:</h3>';
foreach ($chorus as $line) {
    echo $line . '<br>';
}
echo '</div>';

// Display Verse 2
echo '<div class="verse">';
echo '<h3>Verse 2:</h3>';
foreach ($verse2 as $line) {
    echo $line . '<br>';
}
echo '</div>';

// Display Pre-Chorus 2
echo '<div class="verse" style="background-color: rgba(228, 228, 228, 0.62);">';
echo '<h3>Pre-Chorus 2:</h3>';
foreach ($preChorus2 as $line) {
    echo $line . '<br>';
}
echo '</div>';

// Display Final Chorus
echo '<div class="chorus">';
echo '<h3>Final Chorus:</h3>';
foreach ($chorus as $line) {
    echo $line . '<br>';
}
echo '</div>';

// MY WORD ARRAYS DISPLAY
echo '<div class="stats">';
echo '<h3>WORDS I PULLED FROM THE SONG:</h3>';
echo '<strong>Things (Nouns):</strong> ' . implode(', ', $nouns) . '<br>';
echo '<strong>Actions (Verbs):</strong> ' . implode(', ', $verbs) . '<br>';
echo '<strong>Descriptors (Adjectives):</strong> ' . implode(', ', $adjectives) . '<br>';
echo '<strong>Repeat Words:</strong> ' . implode(', ', $repeatedWords) . '<br>';
echo '</div>';

echo '</div>'; 
?>

</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Lyric Remix</title>
    <style>
        body {
            background-color: #f5f5f0;
            background-image: url('https://wallpapercave.com/wp/wp13995031.jpg');
            background-size: cover;
            background-attachment: fixed;
            font-family: 'Courier New', monospace;
            color: #2c2c2c;
            margin: 0;
            padding: 20px;
            line-height: 1.6;
        }
        .container {
            background-color: rgba(245, 245, 240, 0.95);
            max-width: 800px;
            margin: 0 auto;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.3);
        }
        .header {
            text-align: center;
            border-bottom: 3px solid #2c2c2c;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .song-title {
            font-size: 2.5em;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .artist {
            font-size: 1.5em;
            font-style: italic;
        }
        .verse {
            margin: 20px 0;
            padding: 15px;
            background-color: rgba(255,255,255,0.7);
            border-left: 5px solid #2c2c2c;
            text-align: center;
        }
        .chorus {
            margin: 20px 0;
            padding: 15px;
            background-color: rgba(255, 255, 255, 0.52);
            border: 1px dashed #2c2c2c;
            text-align: center;
        }
        .stats {
            background-color: #2c2c2c;
            color: #f5f5f0;
            padding: 15px;
            margin: 20px 0;
            font-family: monospace;
            border-radius: 5px;
        }
        .highlight {
            background-color: yellow;
            padding: 2px;
        }
    </style>
</head>
<body>

