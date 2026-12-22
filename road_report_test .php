<?php

$roadName = "Main Road";
$riskLevel = "High";

function displayRisk($level) {

    if ($level == "High") {
        echo "High Risk";
    } else {
        echo "Low Risk";
    }
}

function calculateRisk($number) {
    return $number;
}

displayRisk($riskLevel);

?>