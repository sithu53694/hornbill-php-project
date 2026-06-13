<?php

$conn=new PDO("mysql:host=localhost;dbname=hornbill-blog","root","");

if(!$conn){
    echo "fail";
};

// new PDO("mysql:host-name",'port',db name,sername,password)