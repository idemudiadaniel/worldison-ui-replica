<?php

session_start();

require_once "inc/db.php";

header('Content-Type: application/json');


$data = json_decode(file_get_contents("php://input"), true);


if (!$data) {

    echo json_encode([
        "status"=>"error",
        "message"=>"No data received"
    ]);

    exit;

}



try {


    $pdo->beginTransaction();


    $stmt = $pdo->prepare("
        UPDATE lessons
        SET lesson_order = ?
        WHERE id = ?
    ");



    foreach($data as $lesson){


        $stmt->execute([

            $lesson['order'],

            $lesson['id']

        ]);


    }



    $pdo->commit();



    echo json_encode([

        "status"=>"success",

        "received"=>$data

    ]);



} catch(Exception $e){


    $pdo->rollBack();


    echo json_encode([

        "status"=>"error",

        "message"=>$e->getMessage()

    ]);

}