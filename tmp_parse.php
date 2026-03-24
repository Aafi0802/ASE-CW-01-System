<?php
$x = simplexml_load_file('full_results_4.xml');
$res = '';
foreach($x->xpath('//testcase') as $tc) {
    if(isset($tc->error) || isset($tc->failure)) {
        $msg = isset($tc->error) ? (string)$tc->error : (string)$tc->failure;
        $res .= (string)$tc['file'] . ':' . (string)$tc['name'] . " => " . strtok($msg, "\n") . "\n";
    }
}
file_put_contents('failures.txt', $res);
