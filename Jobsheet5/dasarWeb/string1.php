<?php
$loremIpsum = "Lorem ipsum dolor sit amet consectetur adipisicing elit. Cumque maiores, corporis odit, 
                eligendi nesciunt dolorum fugit distinctio similique accusamus voluptatibus repellat autem
                expedita aperiam sapiente hic dolorem? Asperiores assumenda repellendus quis unde quibusdam veniam";

echo "<p>{$loremIpsum}</p>";
echo "Panjang karakter: " . strlen($loremIpsum) . "<br>";
echo "Panjang kata: " . str_word_count($loremIpsum) ."<br>";
echo "<p>" . strtoupper($loremIpsum) . "</p>";
echo "<p>". strtoupper($loremIpsum) ."</p>";

?>