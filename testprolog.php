<?php

$prolog = 'C:\Program Files\swipl\bin\swipl.exe';
$file = 'C:\xampp\htdocs\final_project\prolog\fashion.pl';

$command = '"' . $prolog . '" -q -s "' . $file .
           '" -g "findall(ID,recommend(pear,ID),IDs),write(IDs),nl" -t halt 2>&1';

$output = shell_exec($command);

echo "<pre>";
echo $output;
echo "</pre>";

?>