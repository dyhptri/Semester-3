<?php
$pattern = '/[a-z]/'; //Cocokan huruf kecil
$text = 'This is a Sample text\.';
if (preg_match ($pattern, $text)) {
    echo "Huruf kecil ditemukan";
} else {
    echo "Tidak ada huruf kecil";
}

echo "<br>";
$pattern = '/[0-9]+/';//Cocokkan satu atau lebih digit
$text = 'There are 123 apples';
if (preg_match ($pattern, $text, $matches)) {
    echo "Cocockan: " . $matches[0];
} else {
    echo "Tidak ada yang cocok!";
}

echo "<br>";
$pattern = '/apple/';
$replacement = 'banana';
$text = 'I like apple pie.';
$new_text = preg_replace($pattern, $replacement, $text);
echo $new_text; //Output: "I like banana pie"

echo '<br>';
$pattern = '/go*d/';
$text = 'god is good.';
if(preg_match ($pattern, $text, $matches)) {
    echo "Cocokan:  " . $matches[0];
} else {
    echo "Tidak ada yang cocok!";
}

echo '<br>';
$pattern = '/go?d/';
$text = 'god is good.';
if(preg_match ($pattern, $text, $matches)) {
    echo "Cocokan:  " . $matches[0];
} else {
    echo "Tidak ada yang cocok!";
}

echo '<br>';
$pattern = '/go{n,m}d/';
$text = 'god is good.';
if (preg_match($pattern, $text, $matches)) {
    echo "Cocokan: " . $matches[0];
} else {
    echo "Tidak ada yang cocok!";
}
