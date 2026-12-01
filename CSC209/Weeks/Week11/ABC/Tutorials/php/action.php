<?php
function writeOutput($uname, $psw) {    
    $output = fopen("output/users.txt","a");
    fwrite($output, $uname);
    fwrite($output, "/");
    fwrite($output, $psw);
    fwrite($output, "\n");
    fclose($output);
}
?>