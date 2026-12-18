<?php

session_start();
require_once 'db.php';

header('Content-Type: application/json; charset=utf-8');


/*
|--------------------------------------------------------------------------
| CHECK LOGIN
|--------------------------------------------------------------------------
*/

if (!isset($_SESSION['user_id'])) {

    echo json_encode([
        'status' => 'error',
        'message' => 'Session expired. Please log in again.'
    ]);

    exit();

}


$user_id = (int) $_SESSION['user_id'];


/*
|--------------------------------------------------------------------------
| GET OUTFIT ID
|--------------------------------------------------------------------------
*/

$outfit_id = isset($_POST['outfit_id'])
    ? (int) $_POST['outfit_id']
    : 0;


if ($outfit_id <= 0) {

    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid outfit.'
    ]);

    exit();

}


/*
|--------------------------------------------------------------------------
| CHECK OUTFIT EXISTS
|--------------------------------------------------------------------------
*/

$outfit_stmt = $conn->prepare("
    SELECT outfit_id
    FROM outfits
    WHERE outfit_id = ?
    LIMIT 1
");

if (!$outfit_stmt) {

    echo json_encode([
        'status' => 'error',
        'message' => 'Database error.'
    ]);

    exit();

}


$outfit_stmt->bind_param(
    "i",
    $outfit_id
);

$outfit_stmt->execute();

$outfit_result = $outfit_stmt->get_result();

$outfit_exists = $outfit_result->num_rows > 0;

$outfit_stmt->close();


if (!$outfit_exists) {

    echo json_encode([
        'status' => 'error',
        'message' => 'Outfit not found.'
    ]);

    exit();

}


/*
|--------------------------------------------------------------------------
| GET CURRENT USER BODY TYPE
|--------------------------------------------------------------------------
|
| This is the body type at the exact moment
| the user saves the outfit.
|
*/

$user_stmt = $conn->prepare("
    SELECT body_type
    FROM users
    WHERE user_id = ?
    LIMIT 1
");

if (!$user_stmt) {

    echo json_encode([
        'status' => 'error',
        'message' => 'Database error.'
    ]);

    exit();

}


$user_stmt->bind_param(
    "i",
    $user_id
);

$user_stmt->execute();

$user_result = $user_stmt->get_result();

$user = $user_result->fetch_assoc();

$user_stmt->close();


$body_type = trim(
    $user['body_type'] ?? ''
);


/*
|--------------------------------------------------------------------------
| CHECK BODY TYPE
|--------------------------------------------------------------------------
*/

if ($body_type === '') {

    echo json_encode([
        'status' => 'error',
        'message' => 'Please complete your body type assessment first.'
    ]);

    exit();

}


/*
|--------------------------------------------------------------------------
| CHECK WHETHER ALREADY FAVORITED
|--------------------------------------------------------------------------
*/

$check_stmt = $conn->prepare("
    SELECT favorite_id
    FROM favorites
    WHERE user_id = ?
      AND outfit_id = ?
    LIMIT 1
");

if (!$check_stmt) {

    echo json_encode([
        'status' => 'error',
        'message' => 'Database error.'
    ]);

    exit();

}


$check_stmt->bind_param(
    "ii",
    $user_id,
    $outfit_id
);

$check_stmt->execute();

$check_result = $check_stmt->get_result();

$is_favorite = $check_result->num_rows > 0;

$check_stmt->close();


/*
|--------------------------------------------------------------------------
| REMOVE FAVORITE
|--------------------------------------------------------------------------
*/

if ($is_favorite) {

    $delete_stmt = $conn->prepare("
        DELETE FROM favorites
        WHERE user_id = ?
          AND outfit_id = ?
        LIMIT 1
    ");

    if (!$delete_stmt) {

        echo json_encode([
            'status' => 'error',
            'message' => 'Database error.'
        ]);

        exit();

    }


    $delete_stmt->bind_param(
        "ii",
        $user_id,
        $outfit_id
    );


    if ($delete_stmt->execute()) {

        echo json_encode([
            'status' => 'removed',
            'message' => 'Removed from favorites.'
        ]);

    }
    else {

        echo json_encode([
            'status' => 'error',
            'message' => 'Could not remove favorite.'
        ]);

    }


    $delete_stmt->close();

    exit();

}


/*
|--------------------------------------------------------------------------
| ADD FAVORITE
|--------------------------------------------------------------------------
|
| IMPORTANT:
|
| body_type is saved here and will NOT be changed later
| when the user updates their body type.
|
*/

$insert_stmt = $conn->prepare("
    INSERT INTO favorites
        (user_id, outfit_id, body_type)
    VALUES
        (?, ?, ?)
");

if (!$insert_stmt) {

    echo json_encode([
        'status' => 'error',
        'message' => 'Database error.'
    ]);

    exit();

}


$insert_stmt->bind_param(
    "iis",
    $user_id,
    $outfit_id,
    $body_type
);


if ($insert_stmt->execute()) {

    echo json_encode([
        'status' => 'saved',
        'message' => 'Saved to favorites.',
        'body_type' => $body_type
    ]);

}
else {

    echo json_encode([
        'status' => 'error',
        'message' => 'Could not save favorite.'
    ]);

}


$insert_stmt->close();

?>