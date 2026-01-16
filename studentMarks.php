<?php
$name = "Sam";
$marks = array(98,88,75,77,85);
echo"Marks:[";
foreach($marks as $mark){
    echo $mark.",";
}
echo"]";
print"<br>";

$total = 0;
foreach($marks as $value){
    $total = $total + $value;
}
echo "Total marks:".$total;
print"<br>";

$average = $total/5;
echo"Average: ".$average;
print"<br>";
print"<br>";

function findGrade($average){
    $grade = "";
    if($average >=90)
        $grade = "A";
    elseif($average>=70)
        $grade = "B";
    elseif($average>=60)
        $grade = "C";
    elseif($average>=50)
        $grade = "S";
    else
        $grade = "F";
    return $grade;
}
echo"Grade: ".findGrade($average);
?>