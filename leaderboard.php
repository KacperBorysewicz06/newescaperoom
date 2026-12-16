<?php
require 'connectdb.php';

if (isset($_POST['verzenden'])) { 
    $teamId = $_POST['team_id'];
    $leader = $_POST['leider'];
}